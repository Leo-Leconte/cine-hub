<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Media extends Model
{
    use HasFactory;
    protected $table = 'medias'; // OBLIGE DE LAJOUTER SINON IL RECONNAIT PAS, NE PAS TOUCHER SINON CONSéQUENCES !!!!!
    protected $fillable = [
        'film_id',
        'type',
        'url',
        'description',
    ];

    // --- RELATIONS ---

    /**
     * Un média appartient à un seul Film (Relation BelongsTo).
     */
    public function film(): BelongsTo
    {
        return $this->belongsTo(Film::class);
    }

    // --- ACCESSEURS (Helpers pour les Vues) ---

    /**
     * Accesseur : Obtient l'URL complète du média (utilisation dans les vues : $media->full_url).
     */
    public function getFullUrlAttribute(): string
    {
        // 1. Je vérifie si c'est une URL externe.
        if (str_starts_with($this->url, 'http://') || str_starts_with($this->url, 'https://')) {
            return $this->url;
        }

        // 2. Sinon, c'est un média stocké localement.
        return asset('storage/' . $this->url);
    }

    /**
     * Helper : Je vérifie si le média est une image.
     */
    public function isImage(): bool
    {
        return str_starts_with($this->type, 'image/');
    }

    /**
     * Helper : Je vérifie si le média est une vidéo.
     */
    public function isVideo(): bool
    {
        return str_starts_with($this->type, 'video/');
    }
}
