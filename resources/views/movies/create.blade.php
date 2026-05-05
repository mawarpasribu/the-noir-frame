@extends('template.header')

@section('content')
<div style="display: flex;">
    @include('template.sidebar')

    <div style="flex: 1; padding: 40px;">
        <h1 style="color: white; font-size: 28px; font-weight: bold; margin-bottom: 30px;">Add New Movie</h1>

        <div style="background-color: #18181b; padding: 30px; border-radius: 12px; border: 1px solid #27272a; max-width: 800px;">
            <form action="{{ route('movies.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div style="margin-bottom: 20px;">
                    <label style="color: #a1a1aa; display: block; margin-bottom: 8px;">Movie Title</label>
                    <input type="text" name="title" style="width: 100%; padding: 12px; border-radius: 6px; background: #09090b; border: 1px solid #333; color: white;" required>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="color: #a1a1aa; display: block; margin-bottom: 8px;">Release Year</label>
                    <input type="number" name="release_year" style="width: 100%; padding: 12px; border-radius: 6px; background: #09090b; border: 1px solid #333; color: white;" required>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="color: #a1a1aa; display: block; margin-bottom: 8px;">Cover Image</label>
                    <input type="file" name="cover_file" style="color: white;">
                </div>

                <div style="margin-top: 20px; display: flex; gap: 10px;">
                    <button type="submit" style="background-color: #e50914; color: white; padding: 12px 25px; border: none; border-radius: 6px; font-weight: bold; cursor: pointer;">Save Movie</button>
                    <a href="{{ route('movies.index') }}" style="background-color: #3f3f46; color: white; padding: 12px 25px; border-radius: 6px; text-decoration: none;">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection