@extends('template.header')

@section('content')
<div style="padding: 100px 50px; background: #f4f4f4; min-height: 100vh;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h2 style="margin: 0;">Actors</h2>
            <p style="color: gray; margin: 5px 0 0 0;">Manage actors data</p>
        </div>
        <a href="{{ route('actors.create') }}" style="background: #4a3f3f; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;">+ Add Actor</a>
    </div>

    <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <div style="margin-bottom: 15px; text-align: right;">
            <input type="text" placeholder="Search..." style="padding: 8px; border: 1px solid #ccc; border-radius: 4px; width: 250px;">
        </div>

        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background: #e0e0e0;">
                    <th style="padding: 12px; border: 1px solid #ccc;">No</th>
                    <th style="padding: 12px; border: 1px solid #ccc;">Photo</th>
                    <th style="padding: 12px; border: 1px solid #ccc;">Name</th>
                    <th style="padding: 12px; border: 1px solid #ccc;">Popular Film</th>
                    <th style="padding: 12px; border: 1px solid #ccc;">Years</th>
                    <th style="padding: 12px; border: 1px solid #ccc;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($actors as $index => $actor)
                <tr>
                    <td style="padding: 12px; border: 1px solid #ccc;">{{ $index + 1 }}</td>
                    <td style="padding: 12px; border: 1px solid #ccc;">
                        <img src="{{ asset('storage/' . $actor->photo) }}" width="50" height="50" style="object-fit: cover; border-radius: 4px;">
                    </td>
                    <td style="padding: 12px; border: 1px solid #ccc;">{{ $actor->name }}</td>
                    <td style="padding: 12px; border: 1px solid #ccc;">{{ $actor->popular_film }}</td>
                    <td style="padding: 12px; border: 1px solid #ccc;">{{ $actor->year }}</td>
                    <td style="padding: 12px; border: 1px solid #ccc;">
                        <a href="{{ route('actors.edit', $actor->id) }}" style="text-decoration: none; margin-right: 10px;">✏️</a>
                        <form action="{{ route('actors.destroy', $actor->id) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" style="background: none; border: none; cursor: pointer;">🗑️</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection