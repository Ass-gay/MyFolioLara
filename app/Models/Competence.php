<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Competence extends Model
{
    use HasFactory;

    // Les attributs qui sont autorises pour l'assignation de masse
    protected $fillable = [
        'nom',
        'niveau',
        'type',
        'description',
        'etat',
    ];

    // Les attributs qui doivent etre castes a type specifique
    protected $casts = [
        'niveau' => 'integer',
        'etat' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // belongsToMany (Many To Many)
    public function projets()
    {
        return $this->belongsToMany(Projet::class, 'competence_projets');
    }
}
