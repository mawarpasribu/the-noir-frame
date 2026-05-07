@extends('template.header')

@section('content')
<div style="display: flex;">
    @include('template.sidebar')

    <div style="flex: 1; display: flex; flex-direction: column;">

        <div style="padding: 40px;">
            <h1 style="color: white; font-size: 28px; font-weight: bold; margin-bottom: 5px;">Dashboard</h1>
            <p style="color: #a1a1aa; margin-bottom: 30px;">Selamat datang kembali,  Berikut ringkasan data hari ini.</p>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                
                <div style="background: #18181b; padding: 25px; border-radius: 12px; border: 1px solid #27272a;">
                    <p style="color: #a1a1aa; margin: 0; font-size: 14px;">Total Movies</p>
                    <h2 style="color: white; font-size: 32px; margin: 10px 0 0 0;">{{ $totalMovies }}</h2>
                </div>

                <div style="background: #18181b; padding: 25px; border-radius: 12px; border: 1px solid #27272a;">
                    <p style="color: #a1a1aa; margin: 0; font-size: 14px;">Total Genres</p>
                    <h2 style="color: white; font-size: 32px; margin: 10px 0 0 0;">{{ $totalGenres }}</h2>
                </div>

                <div style="background: #18181b; padding: 25px; border-radius: 12px; border: 1px solid #27272a;">
                    <p style="color: #a1a1aa; margin: 0; font-size: 14px;">Total Actors</p>
                    <h2 style="color: white; font-size: 32px; margin: 10px 0 0 0;">{{ $totalActors }}</h2>
                </div>

                <div style="background: #18181b; padding: 25px; border-radius: 12px; border: 1px solid #27272a;">
                    <p style="color: #a1a1aa; margin: 0; font-size: 14px;">Admin Users</p>
                    <h2 style="color: white; font-size: 32px; margin: 10px 0 0 0;">{{ $totalUsers }}</h2>
                </div>

            </div>

            <div style="margin-top: 30px; padding: 20px; background: linear-gradient(to right, #e50914, #800000); border-radius: 9px; color: white;">
                <h3 style="margin: 0;">Siap Menambah Film Baru?</h3>
                <p style="opacity: 0.8;">Pastikan data actor dan genre sudah lengkap sebelum mengunggah film.</p>
            </div>
        </div>
    </div>
</div>
@endsection