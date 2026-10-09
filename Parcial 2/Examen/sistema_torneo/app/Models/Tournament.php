<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tournament extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'sport_or_game',
        'event_date',
        'capacity',
        'description',
        'status',
    ];

    // Un torneo puede tener muchas inscripciones de usuaroos
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    // Un torneo puede tener muchos usuarios inscritos
    public function users()
    {
        return $this->belongsToMany(User::class, 'enrollments');
    }

    // esto es para verificar si está lleno o cerrado
    public function isClosedOrFull()
    {
        return $this->status === 'closed' 
            || $this->event_date <= now() 
            || $this->enrollments()->count() >= $this->capacity;
    }
}
