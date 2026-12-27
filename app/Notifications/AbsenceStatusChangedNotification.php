<?php

namespace App\Notifications;

use App\Models\Absence;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AbsenceStatusChangedNotification extends Notification
{
    use Queueable;

    public function __construct(public Absence $absence) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $statusText = $this->absence->statut === 'approuve' ? 'approuvée' : 'refusée';
        $message = "Votre demande du {$this->absence->date_debut} au {$this->absence->date_fin} a été {$statusText}.";

        if ($this->absence->statut === 'refuse' && $this->absence->motif_refus) {
            $message .= " Motif : {$this->absence->motif_refus}";
        }

        return [
            'absence_id' => $this->absence->id,
            'title' => "Demande {$statusText}",
            'message' => $message,
            'url' => route('absences.index'),
        ];
    }
}
