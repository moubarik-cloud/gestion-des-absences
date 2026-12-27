<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    public const STATUT_PRESENT = 'present';

    public const STATUT_ABSENT = 'absent';

    public const STATUT_RETARD = 'retard';

    public const STATUT_EN_CONGE = 'en_conge';

    public const STATUTS = [
        self::STATUT_PRESENT => 'Présent',
        self::STATUT_RETARD => 'Retard',
        self::STATUT_ABSENT => 'Absent',
        self::STATUT_EN_CONGE => 'En congé / Justifié',
    ];

    protected $fillable = [
        'employee_id',
        'date',
        'statut',
        'heure_arrivee',
        'heure_depart',
        'note',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function statutLabel(): string
    {
        return self::STATUTS[$this->statut] ?? ucfirst((string) $this->statut);
    }
}
