<?php

namespace App\Http\Controllers;

use App\Http\Requests\GenreCreateRequest;
use App\Http\Requests\GenreUpdateRequest;
use App\Http\Resources\GenreCollection;
use App\Http\Resources\GenreResource;
use App\Models\Genre;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GenreController extends Controller
{
    public function index()
    {
        $genres = Genre::all();
        
        return (new GenreCollection($genres))->setProperties('Genres retrieved successfully', 200);
    }

    public function create(GenreCreateRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);        
        $genre = Genre::create($data);
        
        return (new GenreResource($genre))->response()->setStatusCode(201);
    }

    public function update(GenreUpdateRequest $request, string $slug)
    {
        $data = $request->validated();
        $genre = Genre::where('slug', $slug)->first();

        if (!$genre) {
            throw new HttpResponseException(response()->json([
                'message' => 'Genre not found'
            ], 404));
        }

        $data['slug'] = Str::slug($data['name']);
        $genre->update($data);
        
        return (new GenreResource($genre))->response()->setStatusCode(200);
    }

    public function delete(string $slug)
    {
        $genre = Genre::where('slug', $slug)->first();

        if (!$genre) {
            throw new HttpResponseException(response()->json([
                'message' => 'Genre not found'
            ], 404));
        }

        $genre->delete();

        return response()->json([
            'message' => 'Genre deleted successfully'
        ])->setStatusCode(200);

    }
}
