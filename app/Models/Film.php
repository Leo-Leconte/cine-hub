<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être remplis via un formulaire (mass assignment)
     */
    protected $fillable = [
        'titre',
        'date_sortie',
        'synopsis',
        'duree',
        'note',
        'media',
    ];
}
