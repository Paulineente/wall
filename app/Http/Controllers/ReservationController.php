<?php

namespace App\Http\Controllers;

use App\Events\ReservationPaid;
use App\Models\Reservation;
use App\Models\Seance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Stripe\StripeClient;
use Stripe\Webhook;
use Stripe\Exception\SignatureVerificationException;
use UnexpectedValueException;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = auth()->user()
            ->reservations()
            ->with(['seance.film', 'seance.salle'])
            ->latest()
            ->get();

        return view('reservation', compact('reservations'));
    }

    public function create(Seance $seance)
    {
        $seance->load(['film', 'salle']);

        $placesReservees = Reservation::where('seance_id', $seance->id)
            ->whereIn('statut', ['en_attente', 'payee'])
            ->sum('nombre_places');

        $placesDisponibles = max(0, $seance->salle->places - $placesReservees);

        return view('reservation-create', compact('seance', 'placesDisponibles'));
    }

    public function store(Request $request, Seance $seance)
    {
        $validated = $request->validate([
            'nombre_places' => ['required', 'integer', 'min:1'],
        ]);

        $reservation = DB::transaction(function () use ($validated, $seance) {
            $seance->load('salle');

            $placesReservees = Reservation::where('seance_id', $seance->id)
                ->whereIn('statut', ['en_attente', 'payee'])
                ->sum('nombre_places');

            $placesDisponibles = $seance->salle->places - $placesReservees;

            if ($validated['nombre_places'] > $placesDisponibles) {
                return null;
            }

            return Reservation::create([
                'user_id' => auth()->id(),
                'seance_id' => $seance->id,
                'nombre_places' => $validated['nombre_places'],
                'montant_total' => $validated['nombre_places'] * 8,
                'statut' => 'en_attente',
            ]);
        });

        if (!$reservation) {
            return back()->withErrors([
                'nombre_places' => 'Il ne reste pas assez de places pour cette séance.',
            ])->withInput();
        }

        return redirect()->route('reservations.checkout', $reservation);
    }

    public function checkout(Reservation $reservation)
    {
        abort_unless($reservation->user_id === auth()->id(), 403);

        if ($reservation->statut !== 'en_attente') {
            return redirect()->route('reservations.index')
                ->with('status', 'Cette réservation ne peut plus être payée.');
        }

        $stripe = new StripeClient(config('services.stripe.secret'));

        $session = $stripe->checkout->sessions->create([
            'mode' => 'payment',
            'allowed_payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'eur',
                    'product_data' => [
                        'name' => 'Réservation cinéma',
                    ],
                    'unit_amount' => 800,
                ],
                'quantity' => $reservation->nombre_places,
            ]],
            'success_url' => route('reservations.success', $reservation) . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('reservations.cancel', $reservation),
            'metadata' => [
                'reservation_id' => (string) $reservation->id,
                'user_id' => (string) $reservation->user_id,
            ],
        ]);

        $reservation->update([
            'stripe_checkout_session_id' => $session->id,
        ]);

        return redirect()->away($session->url);
    }

    public function success(Reservation $reservation)
    {
        abort_unless($reservation->user_id === auth()->id(), 403);

        return redirect()->route('reservations.index')
            ->with('status', 'Retour de Stripe reçu. Le paiement est en cours de vérification.');
    }

    public function cancel(Reservation $reservation)
    {
        abort_unless($reservation->user_id === auth()->id(), 403);

        return redirect()->route('reservations.index')
            ->with('status', 'Paiement annulé. Ta réservation reste en attente.');
    }

    public function ticket(Reservation $reservation)
    {
        abort_unless($reservation->user_id === auth()->id(), 403);

        abort_unless(
            $reservation->statut === 'payee' &&
            $reservation->ticket_path &&
            Storage::disk('local')->exists($reservation->ticket_path),
            404
        );

        return Storage::disk('local')->response(
            $reservation->ticket_path,
            'billet-reservation-' . $reservation->id . '.pdf',
            ['Content-Type' => 'application/pdf'],
            'inline'
        );
    }

    public function webhook(Request $request)
    {
        try {
            $event = Webhook::constructEvent(
                $request->getContent(),
                $request->header('Stripe-Signature'),
                config('services.stripe.webhook_secret')
            );
        } catch (UnexpectedValueException | SignatureVerificationException $exception) {
            return response()->json(['error' => 'Signature invalide'], 400);
        }

        if ($event->type === 'checkout.session.completed') {
            $session = $event->data->object;

            if ($session->payment_status === 'paid') {
                $reservation = Reservation::where(
                    'stripe_checkout_session_id',
                    $session->id
                )->first();

                if (
                    $reservation &&
                    (string) ($session->metadata->reservation_id ?? '') === (string) $reservation->id &&
                    (string) ($session->metadata->user_id ?? '') === (string) $reservation->user_id &&
                    (int) $session->amount_total === (int) round($reservation->montant_total * 100) &&
                    $session->currency === 'eur'
                ) {
                    if ($reservation->statut === 'en_attente') {
                        $paymentIntent = $session->payment_intent;

                        $reservation->update([
                            'statut' => 'payee',
                            'stripe_payment_intent_id' => is_string($paymentIntent)
                                ? $paymentIntent
                                : ($paymentIntent->id ?? null),
                            'paid_at' => now(),
                        ]);
                    }

                    $reservation->refresh();

                    if (
                        $reservation->statut === 'payee' &&
                        (
                            !$reservation->ticket_path ||
                            !Storage::disk('local')->exists($reservation->ticket_path)
                        )
                    ) {
                        ReservationPaid::dispatch($reservation);
                    }
                }
            }
        }

        return response()->json(['received' => true]);
    }
}