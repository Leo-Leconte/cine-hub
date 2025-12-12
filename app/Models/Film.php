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
    protected function getMediaByType(string $prefixeType): ?Media
    {
        // On cherche le premier média dont le 'type' commence par la chaîne donnée
        return $this->medias()
            ->where('type', 'like', $prefixeType . '%')
            ->first();
    }

    /**
     * Accesseur pour obtenir l'affiche (le premier média qui est une image).
     * Utilisation dans les vues: $film->affiche
     */
    public function getAfficheAttribute(): ?Media
    {
        // On cherche le premier type qui commence par 'image/'
        return $this->getMediaByType('image/');
    }

    /**
     * Accesseur pour obtenir la bande annonce (le premier média qui est une vidéo).
     * Utilisation dans les vues: $film->bande_annonce
     * C'est cette méthode que votre vue 'details' cherche !
     */
    public function getBandeAnnonceAttribute(): ?Media
    {
        // On cherche le premier type qui commence par 'video/'
        return $this->getMediaByType('video/');
    }
}
