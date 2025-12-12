<?php

namespace App\Http\Controllers;

use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    const MEDIA_PATH = 'medias';

    /**
     * Gère le téléchargement d'un nouveau média et l'associe à un film.
     */
    public function upload(Request $request)
    {
        // 1. Validation des données
        $request->validate([
            // Taille max 20MB et au niveau des types de fichiers autorisés : images, vidéos, pdf
            'file' => 'required|file|mimes:jpg,jpeg,png,gif,mp4,mp3,mov,avi,pdf|max:20480',
            'description' => 'nullable|string',
            'film_id' => 'required|exists:films,id',
        ], [
            'file.mimes' => 'Le fichier doit être une image, une vidéo, un audio ou un PDF.',
            'file.max' => 'Le fichier ne doit pas dépasser 20MB.',
            'film_id.exists' => 'Le film sélectionné est invalide.',
        ]);

        $file = $request->file('file');

        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs(self::MEDIA_PATH, $filename, 'public');

        // 3. Enregistrement dans la base de données
        $media = new Media();
        $media->type = $file->getMimeType();
        $media->url = $path; // Le chemin relatif est stocké
        $media->description = $request->input('description', '');
        $media->film_id = $request->input('film_id');
        $media->save();

        return redirect()
            ->back()
            ->with('success', 'Media uploaded successfully.');
    }

    /**
     * Supprime un média de la base de données et du système de fichiers.
     */
    public function delete($id)
    {
        $media = Media::findOrFail($id);

        // Si l'URL ne commence pas par http ou https (média local)
        if (!Str::startsWith($media->url, ['http://', 'https://'])) {
            // Tentative de suppression du fichier physique sur le disque 'public'
            if (Storage::disk('public')->exists($media->url)) {
                Storage::disk('public')->delete($media->url);
            }
        }

        // Suppression de l'enregistrement dans la base de données
        $media->delete();

        return redirect()
            ->back()
            ->with('alert.type', 'success')
            ->with('alert.message', 'Le fichier a été supprimé avec succès.');
    }
}
