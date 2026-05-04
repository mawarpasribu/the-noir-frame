@extends('template.header')

@section('title', 'Movie Management')

@section('content')
<link rel="stylesheet" href="{{ asset('css/home.style.css') }}">

<div class="section-container" style="margin-top: 100px; color: white;">
    <div class="section-header">
        <h2 class="section-title">Manage Movies</h2>
        <a href="{{ route('movies.create') }}" class="btn btn-primary" style="text-decoration: none;">+ Add Movie</a>
    </div>

    @if(session('success'))
        <div style="background: rgba(0,255,0,0.1); border: 1px solid green; padding: 10px; border-radius: 8px; margin-bottom: 20px; color: #4ade80;">
            {{ session('success') }}
        </div>
    @endif

    <div style="overflow-x: auto; background: rgba(255,255,255,0.02); border-radius: 12px; padding: 20px;">
        <table style="width: 100%; border-collapse: collapse; color: white;">
            <thead>
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.1); text-align: left;">
                    <th style="padding: 15px;">Cover</th>
                    <th>Title</th>
                    <th>Year</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($movies as $movie)
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                    <td style="padding: 15px;">
                        <img src="{{ asset('storage/' . $movie->cover_file) }}" width="60" style="border-radius: 4px;">
                    </td>
                    <td>{{ $movie->title }}</td>
                    <td>{{ $movie->release_year }}</td>
                    <td>
                        <div style="display: flex; gap: 10px;">
                            <a href="{{ route('movies.edit', $movie->slug) }}" class="btn-secondary" style="padding: 5px 15px; border-radius: 4px; text-decoration: none; font-size: 14px;">Edit</a>
                            
                            <form action="{{ route('movies.destroy', $movie->slug) }}" method="POST" onsubmit="return confirm('Delete this movie?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: #ef4444; color: white; border: none; padding: 5px 15px; border-radius: 4px; cursor: pointer; font-size: 14px;">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection