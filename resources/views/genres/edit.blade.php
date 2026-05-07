@extends('template.header')

@section('content')
<div style="display: flex;">
    @include('template.sidebar')

    <div style="flex: 1; padding: 40px;">
        <h1 style="color: white; font-size: 28px; font-weight: bold; margin-top: 50px; margin-bottom: 30px;">Edit Genre</h1>

        <div style="background-color: #18181b; padding: 30px; border-radius: 12px; border: 1px solid #27272a; max-width: 600px;">
            <form action="{{ route('genres.update', $genre->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div style="margin-bottom: 25px;">
                    <label style="color: #a1a1aa; display: block; margin-bottom: 8px; font-size: 14px;">Genre Name</label>
                    <input type="text" name="name" value="{{ $genre->name }}" 
                           style="width: 100%; padding: 12px; border-radius: 6px; background: #09090b; border: 1px solid #333; color: white; outline: none;" required>
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="submit" style="background-color: #3b82f6; color: white; padding: 12px 25px; border: none; border-radius: 6px; font-weight: bold; cursor: pointer;">
                        Update Genre
                    </button>
                    <a href="{{ route('genres.index') }}" style="background-color: #3f3f46; color: white; padding: 12px 25px; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 14px; display: flex; align-items: center;">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection