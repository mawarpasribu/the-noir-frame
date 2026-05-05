@extends('template.header')

@section('content')
<div style="display: flex; background-color: #09090b; min-height: 100vh;">
    @include('template.sidebar')

    <div style="flex: 1; padding: 40px;">
        <!-- Header Section -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; margin-top: 50px;">
            <div>
                <h1 style="color: white; font-size: 28px; font-weight: bold; margin: 0;">Actors</h1>
                <p style="color: #a1a1aa; margin: 5px 0 0 0;">Daftar aktor dalam database The Noir Frame</p>
            </div>
            <a href="{{ route('actors.create') }}" style="background-color: #e50914; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: bold;">
                + Add Actor
            </a>
        </div>

        <!-- Table Section -->
        <div style="background-color: #18181b; border-radius: 12px; border: 1px solid #27272a; overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse; color: white; text-align: left;">
                <thead style="background-color: #27272a;">
                    <tr>
                        <th style="padding: 15px; border-bottom: 1px solid #333; width: 50px;">No</th>
                        <th style="padding: 15px; border-bottom: 1px solid #333;">Name</th>
                        <th style="padding: 15px; border-bottom: 1px solid #333;">Popular Film</th>
                        <th style="padding: 15px; border-bottom: 1px solid #333;">Year</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($actors as $key => $actor)
                    <tr style="border-bottom: 1px solid #27272a;">
                        <td style="padding: 15px;">{{ $key + 1 }}</td>
                        <td style="padding: 15px; font-weight: bold; color: #fff;">{{ $actor->name }}</td>
                        <td style="padding: 15px; color: #a1a1aa;">{{ $actor->popular_film }}</td>
                        <td style="padding: 15px; color: #a1a1aa;">{{ $actor->year }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="padding: 40px; text-align: center; color: #555;">Belum ada data aktor.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection