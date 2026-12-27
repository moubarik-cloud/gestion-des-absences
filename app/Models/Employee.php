<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    protected $fillable = [
        'matricule',
        'nom',
        'prenom',
        'poste',
        'department_id',
        'telephone',
        'email',
        'date_embauche',
        'solde_conges_annuel',
        'shift_id',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'solde_conges_annuel' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class);
    }

    public function absences(): HasMany
    {
        return $this->hasMany(Absence::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function usedLeaveDays(?int $year = null): int
    {
        $year ??= now()->year;
        $yearStart = Carbon::create($year, 1, 1)->startOfDay();
        $yearEnd = Carbon::create($year, 12, 31)->startOfDay();

        return (int) $this->absences()
            ->with('absenceType')
            ->where('statut', 'approuve')
            ->whereDate('date_debut', '<=', $yearEnd->toDateString())
            ->whereDate('date_fin', '>=', $yearStart->toDateString())
            ->get()
            ->sum(function (Absence $absence) use ($yearStart, $yearEnd): int {
                if ($absence->absenceType && ! $absence->absenceType->deduit_du_solde) {
                    return 0;
                }

                $start = Carbon::parse($absence->date_debut)->max($yearStart);
                $end = Carbon::parse($absence->date_fin)->min($yearEnd);

                return (int) $start->diffInDays($end) + 1;
            });
    }

    public function remainingLeaveDays(?int $year = null): int
    {
        $allowance = (int) ($this->solde_conges_annuel ?? 25);

        return max(0, $allowance - $this->usedLeaveDays($year));
    }
}
