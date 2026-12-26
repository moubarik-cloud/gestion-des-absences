<?php

namespace App\Models;
use App\Models\Shift;
use App\Models\Absence;
use App\Models\Attendance;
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
        'telephone',
        'email',
        'date_embauche',
        'shift_id',
        'user_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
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
}