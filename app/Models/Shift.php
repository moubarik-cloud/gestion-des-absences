<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shift extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'nom',
        'heure_debut',
        'heure_fin',
    ];

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }
}