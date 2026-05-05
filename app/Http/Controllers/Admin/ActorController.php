<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Actor;

class ActorController extends Controller
{
    public function index()
    {
        // Gunakan try-catch agar jika tabel belum ada di database 'laraveltrpl', tidak error 500
        try {
            $actors = Actor::all();
        } catch (\Exception $e) {
            $actors = collect(); // Kirim koleksi kosong jika database bermasalah
        }
        
        return view('actors.index', compact('actors'));
    }

    public function create()
    {
        return view('actors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'popular_film' => 'required',
            'born' => 'required',
        ]);

        Actor::create($request->all());
        return redirect()->route('actors.index');
    }
}