<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Model categorie
class Categorie extends Model
{
    use HasFactory;

    // Les attributs qui sont autorises pour l'assignation de masse
    protected $fillable = [
        'nom',
    ];

    // Les attributs qui doivent etre castes a type specifique
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // HasMany (One To Many)
    public function projets()
    {
        return $this->hasMany(Projet::class);
    }
}
