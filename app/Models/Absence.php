<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Absence extends Model
{
    protected $fillable = [
        'employee_id',
        'absence_type_id',
        'date_debut',
        'date_fin',
        'motif',
        'description',
        'justificatif_path',
        'justificatif_nom',
        'statut',
        'motif_refus',
        'validated_by',
        'validated_at',
    ];

    protected function casts(): array
    {
        return [
            'validated_at' => 'datetime',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function absenceType(): BelongsTo
    {
        return $this->belongsTo(AbsenceType::class);
    }

    public function validator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function durationDays(): int
    {
        return (int) Carbon::parse($this->date_debut)->diffInDays(Carbon::parse($this->date_fin)) + 1;
    }

    public function statusLabel(): string
    {
        return match ($this->statut) {
            'approuve' => 'Approuvée',
            'refuse' => 'Refusée',
            default => 'En attente',
        };
    }

    public static function overlapsForEmployee(
        int $employeeId,
        string $dateDebut,
        string $dateFin,
        ?int $ignoreId = null
    ): bool {
        return static::query()
            ->where('employee_id', $employeeId)
            ->where('statut', '!=', 'refuse')
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->whereDate('date_debut', '<=', $dateFin)
            ->whereDate('date_fin', '>=', $dateDebut)
            ->exists();
    }
}
