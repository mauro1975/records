<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artist;
use App\Models\Image;
use Illuminate\Http\Request;

class AdminArtistsController extends Controller
{
    public function index()
    {
        $artists = Artist::with('images')->withCount('images')->orderBy('name')->get();
        return view('admin.artists.index', compact('artists'));
    }

    public function create()
    {
        return view('admin.artists.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'bio'          => 'nullable|string',
            'genre'        => 'nullable|string|max:100',
            'images'        => 'nullable|array',
            'images.*'      => 'image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'facebook_url'  => 'nullable|url|max:500',
            'instagram_url' => 'nullable|url|max:500',
            'youtube_url'   => 'nullable|url|max:500',
            'spotify_url'   => 'nullable|url|max:500',
        ]);

        $folder = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $validated['name']);
        $destination = public_path('images/' . $folder);
        if (!is_dir($destination)) {
            mkdir($destination, 0755, true);
        }

        // Salva l'artista (la prima immagine diventa la copertina)
        $artistData = collect($validated)->except('images')->toArray();
        $artist = Artist::create($artistData);

        // Salva ogni immagine nella tabella images
        if ($request->hasFile('images')) {
            $coverIndex = (int) $request->input('cover_image_index', 0);
            foreach ($request->file('images') as $index => $file) {
                $filename = time() . '_' . $index . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
                $file->move($destination, $filename);
                Image::create([
                    'artist_id' => $artist->id,
                    'img_url'   => 'images/' . $folder . '/' . $filename,
                    'is_cover'  => ($index === $coverIndex),
                ]);
            }
        }

        return redirect()->route('admin.artists.create')
                         ->with('success', 'Artista aggiunto con successo!');
    }

    public function edit($id)
    {
        $artist = Artist::with('images')->findOrFail($id);
        return view('admin.artists.edit', compact('artist'));
    }

    public function update(Request $request, $id)
    {
        $artist = Artist::findOrFail($id);

        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'bio'          => 'nullable|string',
            'genre'        => 'nullable|string|max:100',
            'images'        => 'nullable|array',
            'images.*'      => 'image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'facebook_url'  => 'nullable|url|max:500',
            'instagram_url' => 'nullable|url|max:500',
            'youtube_url'   => 'nullable|url|max:500',
            'spotify_url'   => 'nullable|url|max:500',
            'tiktok_url'    => 'nullable|url|max:500',
            'delete_images' => 'nullable|array',
            'delete_images.*' => 'integer|exists:images,id',
        ]);

        $artist->update(collect($validated)->except(['images', 'delete_images'])->toArray());

        // Elimina immagini selezionate
        if (!empty($validated['delete_images'])) {
            $toDelete = Image::whereIn('id', $validated['delete_images'])
                             ->where('artist_id', $artist->id)
                             ->get();
            foreach ($toDelete as $img) {
                $fullPath = public_path($img->img_url);
                if (file_exists($fullPath)) {
                    unlink($fullPath);
                }
                $img->delete();
            }
        }

        // Cambia immagine di copertina tra quelle esistenti
        if ($request->filled('cover_image_id')) {
            Image::where('artist_id', $artist->id)->update(['is_cover' => false]);
            Image::where('id', $request->input('cover_image_id'))
                 ->where('artist_id', $artist->id)
                 ->update(['is_cover' => true]);
        }

        // Salva nuove immagini
        if ($request->hasFile('images')) {
            $folder = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $artist->name);
            $destination = public_path('images/' . $folder);
            if (!is_dir($destination)) {
                mkdir($destination, 0755, true);
            }
            $newCoverIndex = $request->input('new_cover_image_index', null);
            foreach ($request->file('images') as $index => $file) {
                $filename = time() . '_' . $index . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
                $file->move($destination, $filename);
                $isCover = ($newCoverIndex !== null && (int)$newCoverIndex === $index);
                // Se è copertina, rimuovi il flag dalle altre
                if ($isCover) {
                    Image::where('artist_id', $artist->id)->update(['is_cover' => false]);
                }
                Image::create([
                    'artist_id' => $artist->id,
                    'img_url'   => 'images/' . $folder . '/' . $filename,
                    'is_cover'  => $isCover,
                ]);
            }
        }

        return redirect()->route('admin.artists.edit', $artist->id)
                         ->with('success', 'Artista aggiornato con successo!');
    }

    public function destroy($id)
    {
        $artist = Artist::with('images')->findOrFail($id);

        // Elimina file fisici
        foreach ($artist->images as $img) {
            $fullPath = public_path($img->img_url);
            if (file_exists($fullPath)) {
                unlink($fullPath);
            }
        }

        $artist->delete(); // cascade elimina anche le images via FK

        return redirect()->route('admin.artists.index')
                         ->with('success', 'Artista eliminato.');
    }
}
