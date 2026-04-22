<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entreprise extends Model
{
    use HasFactory;

    // Les attributs qui sont autorises pour l'assignation de masse
    protected $fillable = [
        'nom',
        'adresse',
        'tel1',
        'tel2',
        'site',
        'email',
        'type',
        'etat',
    ];

    // Les attributs qui doivent etre castes a type specifique
    protected $casts = [
        'etat' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // HasMany (One To Many)
    public function experiences()
    {
        return $this->hasMany(Experience::class);
    }

    // HasMany (One To Many)
    public function formations()
    {
        return $this->hasMany(Formation::class);
    }
}
