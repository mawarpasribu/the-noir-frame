@extends('template.header')

@section('title', 'Edit Movie')

@section('content')
<link rel="stylesheet" href="{{ asset('css/home.style.css') }}">

<div class="section-container" style="margin-top: 100px; color: white;">
    <div class="section-header">
        <h2 class="section-title">Edit Movie: {{ $movie->title }}</h2>
    </div>

    <form action="{{ route('movies.update', $movie->slug) }}" method="POST" enctype="multipart/form-data" style="max-width: 600px;">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 15px;">
            <label>Title</label>
            <input type="text" name="title" class="btn-secondary" style="width: 100%; text-align: left; padding: 10px;" value="{{ $movie->title }}" required>
        </div>

        <div style="margin-bottom: 15px;">
            <label>Release Year</label>
            <input type="number" name="release_year" class="btn-secondary" style="width: 100%; text-align: left; padding: 10px;" value="{{ $movie->release_year }}" required>
        </div>

        <div style="margin-bottom: 15px;">
            <label>Genres</label>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; background: rgba(255,255,255,0.05); padding: 15px; border-radius: 8px;">
                @foreach($genres as $genre)
                    <label>
                        <input type="checkbox" name="genres[]" value="{{ $genre->id }}" 
                            {{ $movie->genres->contains($genre->id) ? 'checked' : '' }}> 
                        {{ $genre->name }}
                    </label>
                @endforeach
            </div>
        </div>

        <div style="margin-bottom: 25px;">
            <label>Current Cover</label><br>
            <img src="{{ asset('storage/' . $movie->cover_file) }}" width="150" style="border-radius: 8px; margin: 10px 0;"><br>
            <label>Replace Cover (Optional)</label>
            <input type="file" name="cover_file" class="btn-secondary" style="width: 100%; padding: 10px;">
        </div>

        <div class="btn-group">
            <button type="submit" class="btn btn-primary">Update Movie</button>
            <a href="{{ route('movies.index') }}" class="btn btn-secondary" style="text-decoration: none;">Back</a>
        </div>
    </form>
</div>
@endsection