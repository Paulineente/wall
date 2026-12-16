<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Billet de cinéma</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #222;
            font-size: 12px;
        }

        .ticket {
            border: 2px solid #222;
            padding: 25px;
        }

        .header {
            text-align: center;
            border-bottom: 1px dashed #777;
            padding-bottom: 18px;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }

        .reference {
            text-align: center;
            font-size: 15px;
            font-weight: bold;
            margin: 20px 0;
        }

        .detail {
            margin: 13px 0;
        }

        .label {
            color: #666;
            font-size: 10px;
            text-transform: uppercase;
        }

        .value {
            font-size: 13px;
            font-weight: bold;
            margin-top: 4px;
        }

        .footer {
            border-top: 1px dashed #777;
            margin-top: 25px;
            padding-top: 15px;
            text-align: center;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="ticket">
        <div class="header">
            <h1>BILLET DE CINÉMA</h1>
            <p>Confirmation de réservation</p>
        </div>

        <div class="reference">
            Référence : RES-{{ str_pad($reservation->id, 6, '0', STR_PAD_LEFT) }}
        </div>

        <div class="detail">
            <div class="label">Film</div>
            <div class="value">
                {{ $reservation->seance?->film?->titre ?? 'Film indisponible' }}
            </div>
        </div>

        <div class="detail">
            <div class="label">Date et heure</div>
            <div class="value">
                @if ($reservation->seance?->debut_seance)
                    {{ \Carbon\Carbon::parse($reservation->seance->debut_seance)->format('d/m/Y à H:i') }}
                @else
                    Non renseignées
                @endif
            </div>
        </div>

        <div class="detail">
            <div class="label">Salle</div>
            <div class="value">
                {{ $reservation->seance?->salle?->nom_salle ?? 'Non renseignée' }}
            </div>
        </div>

        <div class="detail">
            <div class="label">Nombre de places</div>
            <div class="value">{{ $reservation->nombre_places }}</div>
        </div>

        <div class="detail">
            <div class="label">Montant payé</div>
            <div class="value">
                {{ number_format($reservation->montant_total, 2, ',', ' ') }} €
            </div>
        </div>

        <div class="detail">
            <div class="label">Titulaire</div>
            <div class="value">
                {{ $reservation->user?->name ?? 'Client' }}
            </div>
        </div>

        <div class="footer">
            Paiement confirmé — Merci de votre visite !
            <br>
            Présentez ce billet à l'entrée du cinéma.
        </div>
    </div>
</body>
</html>