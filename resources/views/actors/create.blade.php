@extends('template.header')

@section('content')
<div style="display: flex;">
    @include('template.sidebar')

    <div style="flex: 1; padding: 40px; position: relative;">
        <!-- Profil Administrator -->
        <div style="position: absolute; top: 20px; right: 40px; display: flex; align-items: center; gap: 12px; background: #18181b; padding: 8px 15px; border-radius: 50px; border: 1px solid #333;">
            <div style="text-align: right;">
                <p style="margin: 0; font-size: 13px; font-weight: bold; color: white;">Mawar Pasaribu</p>
                <p style="margin: 0; font-size: 10px; color: #a1a1aa;">Administrator</p>
            </div>
            <img src="https://i.pravatar.cc/128?img=33" style="width: 38px; height: 38px; border-radius: 50%; border: 2px solid #e50914;">
        </div>

        <h1 style="color: white; font-size: 28px; font-weight: bold; margin-bottom: 30px; margin-top: 60px;">Add New Actor</h1>

        <div style="background-color: #18181b; padding: 30px; border-radius: 12px; border: 1px solid #27272a; max-width: 800px;">
            <form action="{{ route('actors.store') }}" method="POST">
                @csrf
                <div style="margin-bottom: 20px;">
                    <label style="color: #a1a1aa; display: block; margin-bottom: 8px;">Actor Name</label>
                    <input type="text" name="name" style="width: 100%; padding: 12px; border-radius: 6px; background: #09090b; border: 1px solid #333; color: white;" placeholder="Masukkan nama aktor..." required>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="color: #a1a1aa; display: block; margin-bottom: 8px;">Popular Film</label>
                    <input type="text" name="popular_film" style="width: 100%; padding: 12px; border-radius: 6px; background: #09090b; border: 1px solid #333; color: white;" placeholder="Film paling populer..." required>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="color: #a1a1aa; display: block; margin-bottom: 8px;">Born</label>
                    <input type="date" name="born" style="width: 100%; padding: 12px; border-radius: 6px; background: #09090b; border: 1px solid #333; color: white;" required>
                </div>

                <div style="margin-top: 20px; display: flex; gap: 10px;">
                    <button type="submit" style="background-color: #e50914; color: white; padding: 12px 25px; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;">Save Actor</button>
                    <a href="{{ route('actors.index') }}" style="background-color: #3f3f46; color: white; padding: 12px 25px; border-radius: 6px; text-decoration: none; font-size: 14px;">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection