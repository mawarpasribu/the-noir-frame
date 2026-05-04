<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Actor;

class ActorController extends Controller
{
    // Fungsi untuk halaman daftar Actor publik
    public function publicIndex()
    {
        return view('actor');
    }

    // Fungsi untuk halaman daftar aktor di ADMIN
    
    public function index()
    {
        $actors = Actor::all();
        return view('admin.actors.index');
    }

    // Fungsi create untuk admin
    public function create()
    {
        return view('admin.actors.create');
    }
}