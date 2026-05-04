@extends('template.header')

@section('title', 'Add New Movie - Admin')

@section('content')
<link rel="stylesheet" href="{{ asset('css/home.style.css') }}">

<div class="section-container" style="margin-top: 100px; color: white;">
    <div class="section-header">
        <h2 class="section-title">Add New Movie</h2>
    </div>

    @if($errors->any())
        <div style="background: rgba(255,0,0,0.2); border: 1px solid red; padding: 10px; border-radius: 8px; margin-bottom: 20px;">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('movies.store') }}" method="POST" enctype="multipart/form-data" style="max-width: 600px;">
        @csrf
        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px;">Movie Title</label>
            <input type="text" name="title" class="btn-secondary" style="width: 100%; text-align: left; padding: 10px; cursor: text;" required>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px;">Release Year</label>
            <input type="number" name="release_year" class="btn-secondary" style="width: 100%; text-align: left; padding: 10px; cursor: text;" required>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px;">Genres</label>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; background: rgba(255,255,255,0.05); padding: 15px; border-radius: 8px;">
                @foreach($genres as $genre)
                    <label style="cursor: pointer;">
                        <input type="checkbox" name="genres[]" value="{{ $genre->id }}"> {{ $genre->name }}
                    </label>
                @endforeach
            </div>
        </div>

        <div style="margin-bottom: 25px;">
            <label style="display: block; margin-bottom: 5px;">Cover Image</label>
            <input type="file" name="cover_file" class="btn-secondary" style="width: 100%; padding: 10px;" required>
        </div>

        <div class="btn-group">
            <button type="submit" class="btn btn-primary">Save Movie</button>
            <a href="{{ route('movies.index') }}" class="btn btn-secondary" style="text-decoration: none;">Cancel</a>
        </div>
    </form>
</div>
@endsection