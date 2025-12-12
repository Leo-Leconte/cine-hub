<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Film extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'date_sortie',
        'synopsis',
        'duree',
        'note',
    ];

    /**
     * Relation OneToMany : un film peut avoir plusieurs commentaires
     */
    public function commentaires(): HasMany
    {
        return $this->hasMany(Commentaire::class);
    }

    /**
     * Relation OneToMany : un film peut avoir plusieurs médias
     */
    public function medias(): HasMany
    {
        return $this->hasMany(Media::class, 'film_id', 'id');
    }

    /**
     * Accesseur pour obtenir l'affiche (le premier média associé)
     */
    public function getAfficheAttribute(): ?Media
    {
        return $this->medias()->first();
    }

    public function genres()
    {
        return $this->belongsToMany(Genre::class, 'film_genre');
    }

    public function acteurs()
    {
        return $this->belongsToMany(Acteur::class, 'participe')
            ->withPivot('role', 'note');
    }
}
