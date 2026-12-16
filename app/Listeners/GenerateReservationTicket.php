<?php

namespace App\Listeners;

use App\Events\ReservationPaid;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class GenerateReservationTicket
{
    public function handle(ReservationPaid $event): void
    {
        $reservation = $event->reservation->fresh([
            'user',
            'seance.film',
            'seance.salle',
        ]);

        if (!$reservation || $reservation->statut !== 'payee') {
            return;
        }

        $disk = Storage::disk('local');

        if ($reservation->ticket_path && $disk->exists($reservation->ticket_path)) {
            return;
        }

        $path = 'tickets/billet-reservation-' . $reservation->id . '.pdf';

        $pdf = Pdf::loadView('tickets.reservation', [
            'reservation' => $reservation,
        ])->setPaper('a5', 'portrait');

        $saved = $disk->put($path, $pdf->output());

        if (!$saved) {
            throw new RuntimeException('Impossible d’enregistrer le billet PDF.');
        }

        $reservation->update([
            'ticket_path' => $path,
        ]);
    }
}