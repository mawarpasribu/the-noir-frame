@extends('template.header')

@section('content')
<div style="display: flex;">
    @include('template.sidebar')

    <div style="flex: 1; padding: 40px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; margin-top: 50px;">
            <h1 style="color: white; font-size: 28px; font-weight: bold; margin: 0;">Movies</h1>
            <a href="{{ route('movies.create') }}" style="background-color: #e50914; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: bold;">+ Add Movie</a>
        </div>

        <div style="background-color: #18181b; border-radius: 12px; border: 1px solid #27272a; overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse; color: white; text-align: left;">
                <thead style="background-color: #27272a;">
                    <tr>
                        <th style="padding: 15px;">No</th>
                        <th style="padding: 15px;">Cover</th>
                        <th style="padding: 15px;">Title</th>
                        <th style="padding: 15px;">Year</th>
                        <th style="padding: 15px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movies as $key => $movie)
                    <tr style="border-bottom: 1px solid #27272a;">
                        <td style="padding: 15px;">{{ $key + 1 }}</td>
                        <td style="padding: 15px;">{{ $movie->title }}</td>
                        <td style="padding: 15px;">{{ $movie->release_year }}</td>
                        <td style="padding: 15px;"><button style="color: #3b82f6; background: none; border: none; cursor: pointer;">Edit</button></td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="padding: 40px; text-align: center; color: #555;">Belum ada film.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection