<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Artist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ArtistController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $artists = Artist::with('coverImage')->get()->map(function ($artist) {
            $artist->cover_image_url = $artist->coverImage
                ? asset($artist->coverImage->img_url)
                : null;
            return $artist;
        });
        return response()->json(['data' => $artists], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'info' => 'nullable|string',
            'genre' => 'nullable|string|max:100',
            'image' => 'nullable|string|max:255',
            'social_links' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $artist = Artist::create($request->all());

        return response()->json(['data' => $artist, 'message' => 'Artist created successfully'], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $artist = Artist::find($id);

        if (!$artist) {
            return response()->json(['message' => 'Artist not found'], 404);
        }

        return response()->json(['data' => $artist], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $artist = Artist::find($id);

        if (!$artist) {
            return response()->json(['message' => 'Artist not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'bio' => 'nullable|string',
            'info' => 'nullable|string',
            'genre' => 'nullable|string|max:100',
            'image' => 'nullable|string|max:255',
            'social_links' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $artist->update($request->all());

        return response()->json(['data' => $artist, 'message' => 'Artist updated successfully'], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $artist = Artist::find($id);

        if (!$artist) {
            return response()->json(['message' => 'Artist not found'], 404);
        }

        $artist->delete();

        return response()->json(['message' => 'Artist deleted successfully'], 200);
    }
}
