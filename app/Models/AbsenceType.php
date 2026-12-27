<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AbsenceType extends Model
{
    public const COLORS = [
        'indigo' => 'Indigo',
        'emerald' => 'Émeraude',
        'amber' => 'Ambre',
        'rose' => 'Rose',
        'sky' => 'Bleu ciel',
        'fuchsia' => 'Fuchsia',
    ];

    protected $fillable = [
        'nom',
        'couleur',
        'justificatif_requis',
        'deduit_du_solde',
    ];

    protected function casts(): array
    {
        return [
            'justificatif_requis' => 'boolean',
            'deduit_du_solde' => 'boolean',
        ];
    }

    public function absences(): HasMany
    {
        return $this->hasMany(Absence::class);
    }

    public function badgeClasses(): string
    {
        return match ($this->couleur) {
            'emerald' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-500/10 dark:text-emerald-300 dark:ring-emerald-400/20',
            'amber' => 'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20',
            'rose' => 'bg-rose-50 text-rose-700 ring-rose-600/20 dark:bg-rose-500/10 dark:text-rose-300 dark:ring-rose-400/20',
            'sky' => 'bg-sky-50 text-sky-700 ring-sky-600/20 dark:bg-sky-500/10 dark:text-sky-300 dark:ring-sky-400/20',
            'fuchsia' => 'bg-fuchsia-50 text-fuchsia-700 ring-fuchsia-600/20 dark:bg-fuchsia-500/10 dark:text-fuchsia-300 dark:ring-fuchsia-400/20',
            default => 'bg-indigo-50 text-indigo-700 ring-indigo-600/20 dark:bg-indigo-500/10 dark:text-indigo-300 dark:ring-indigo-400/20',
        };
    }

    public function calendarClasses(): string
    {
        return match ($this->couleur) {
            'emerald' => 'bg-emerald-500/15 text-emerald-700 border-emerald-500/30 dark:text-emerald-300',
            'amber' => 'bg-amber-500/15 text-amber-700 border-amber-500/30 dark:text-amber-300',
            'rose' => 'bg-rose-500/15 text-rose-700 border-rose-500/30 dark:text-rose-300',
            'sky' => 'bg-sky-500/15 text-sky-700 border-sky-500/30 dark:text-sky-300',
            'fuchsia' => 'bg-fuchsia-500/15 text-fuchsia-700 border-fuchsia-500/30 dark:text-fuchsia-300',
            default => 'bg-indigo-500/15 text-indigo-700 border-indigo-500/30 dark:text-indigo-300',
        };
    }
}
