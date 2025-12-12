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

    public function commentaires(): HasMany
    {
        return $this->hasMany(Commentaire::class);
    }

    public function medias(): HasMany
    {
        return $this->hasMany(Media::class, 'film_id', 'id');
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

    // --- NOUVEAUX ACCESSEURS DE MÉDIAS (CORRIGÉS) ---

    /**
     * Helper pour trouver un média par son type (ex: 'image/', 'video/').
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
     */
    public function getAfficheAttribute(): ?Media
    {
        // Cherche le premier type qui commence par 'image/'
        return $this->getMediaByType('image/');
    }

    /**
     * Accesseur pour obtenir la bande annonce (le premier média qui est une vidéo).
     */
    public function getBandeAnnonceAttribute(): ?Media
    {
        // Cherche le premier type qui commence par 'video/'
        return $this->getMediaByType('video/');
    }
}
