@extends('template.header')

@section('content')
<div style="display: flex;">
    @include('template.sidebar')

    <div style="flex: 1; padding: 40px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 50px;">
            <div>
                <h1 style="color: white; font-size: 28px; font-weight: bold; margin: 0;">Genres</h1>
                <p style="color: #a1a1aa; margin-top: 5px;">Manajemen kategori film</p>
            </div>
            <a href="{{ route('genres.create') }}" style="background-color: #e50914; color: white; padding: 12px 20px; border-radius: 6px; text-decoration: none; font-weight: bold;">+ Add Genre</a>
        </div>

        <div style="background-color: #18181b; border-radius: 12px; border: 1px solid #27272a; margin-top: 30px; overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse; color: white; text-align: left;">
                <thead style="background-color: #27272a; color: #a1a1aa;">
                    <tr>
                        <th style="padding: 15px; width: 80px;">No</th>
                        <th style="padding: 15px;">Genre Name</th>
                        <th style="padding: 15px;">Slug</th>
                        <th style="padding: 15px; width: 150px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($genres as $key => $genre)
                    <tr style="border-bottom: 1px solid #27272a;">
                        <td style="padding: 15px;">{{ $key + 1 }}</td>
                        <td style="padding: 15px; font-weight: bold;">{{ $genre->name }}</td>
                        <td style="padding: 15px; color: #71717a;">{{ $genre->slug }}</td>
                        <td style="padding: 15px; display: flex; gap: 10px;">
                            <a href="{{ route('genres.edit', $genre->id) }}" 
                               style="color: #3b82f6; text-decoration: none; font-size: 14px; font-weight: bold;">
                               Edit
                            </a>

                            <form action="{{ route('genres.destroy', $genre->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus genre ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="color: #ef4444; background: none; border: none; cursor: pointer; font-size: 14px; font-weight: bold; padding: 0;">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="padding: 40px; text-align: center; color: #52525b;">Belum ada data genre.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection