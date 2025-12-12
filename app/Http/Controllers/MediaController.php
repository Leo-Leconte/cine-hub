<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Media;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    const  MEDIA_PATH = 'medias';
    public function upload(Request $request) {
        $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,gif,mp4,mp3,mov,avi,pdf|max:20480', // 20MB max
            'description' => 'nullable|string',
            'film_id' => 'required|exists:films,id',
        ], [
            'file.mimes' => 'Le fichier doit être une image, une vidéo, un audio ou un PDF.',
            'file.max' => 'Le fichier ne doit pas dépasser 20MB.',
            'film_id.exists' => 'Le film sélectionné est invalide.',
        ]);
        $file = $request->file('file');
        // Générer un nom unique
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

        // Stocker le fichier
        $path = $file->storeAs(self::MEDIA_PATH, $filename);


        $media = new Media();
        $media->type = $file->getMimeType();
        $media->url = $path;
        $media->description = $request->input('description', '');
        $media->film_id = $request->input('film_id');
        $media->save();

        return redirect()->back()->with('success', 'Media uploaded successfully.');
    }

    public function delete($id) {
        $media = Media::findOrFail($id);
        $filename = $media->filename;
        $path = $media->url;
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
        $media->delete();

        return redirect()->back()
            ->with('alert.type', 'success')
            ->with('alert.message', 'Le fichier a été supprimé avec succès.');
    }
}
