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
        // J'ai besoin de spécifier 'media' au singulier ici, car ta table s'appelle 'media' car elle s'appelle pas medias donc laravel est lourd
        return $this->hasMany(Media::class, 'film_id', 'id');

        // CORRECTION PLUS SIMPLE :
        return $this->hasMany(Media::class, 'film_id');

        // MAIS LA VRAIE CAUSE EST SOUVENT LA PIVOT TABLE DANS LE BELONGS-TO, ASSURONS-NOUS QUE MEDIA.PHP EST AUSSI CORRECT
        // Si tu as utilisé le Modèle que je t'ai donné, c'est déjà bon.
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
