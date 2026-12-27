<?php

namespace App\Notifications;

use App\Models\Absence;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewAbsenceRequestNotification extends Notification
{
    use Queueable;

    public function __construct(public Absence $absence) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $employee = $this->absence->employee;
        $name = $employee ? trim($employee->prenom.' '.$employee->nom) : 'Employé';

        return [
            'absence_id' => $this->absence->id,
            'title' => 'Nouvelle demande d\'absence',
            'message' => "{$name} a soumis une demande du {$this->absence->date_debut} au {$this->absence->date_fin} ({$this->absence->motif}).",
            'url' => route('absences.index', ['statut' => 'en_attente']),
        ];
    }
}
