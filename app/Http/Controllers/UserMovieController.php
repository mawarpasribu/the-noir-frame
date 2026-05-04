<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserMovieCreateRequest;
use App\Http\Requests\UserMovieUpdateRequest;
use App\Http\Resources\UserMovieCollection;
use App\Models\UserMovie;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserMovieController extends Controller
{
    public function all()
    {
        $movies = UserMovie::where('user_id', Auth::id())->with('movie')->get();
        return (new UserMovieCollection($movies))->setProperties('User Movie retrieved successfully', 200);
    }

    public function create(UserMovieCreateRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();
        $userMovie = UserMovie::create($data);
        
        return response()->json([
            'message' => 'User Movie created successfully',
            'data' => $userMovie
        ], 201);
    }

    public function update(UserMovieUpdateRequest $request, int $id)
    {
        $data = $request->validated();
        $userMovie = UserMovie::where('id', $id)->where('user_id', Auth::id())->first();

        if (!$userMovie) {
            throw new HttpResponseException(response()->json([
                'message' => 'User Movie not found'
            ], 404));
        }

        $userMovie->update($data);
        
        return response()->json([
            'message' => 'User Movie updated successfully',
            'data' => $userMovie
        ], 200);
    }

    public function delete(int $id)
    {
        $userMovie = UserMovie::where('movie_id', $id)->where('user_id', Auth::id())->first();

        if (!$userMovie) {
            throw new HttpResponseException(response()->json([
                'message' => 'User Movie not found'
            ], 404));
        }
        
        $userMovie->delete();
        
        return response()->json([
            'message' => 'User Movie deleted successfully'
        ], 200);
    }
}
