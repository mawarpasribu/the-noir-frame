@extends('template.header')

@section('content')
<div style="height: 100vh; display: flex; align-items: center; justify-content: center; background-color: #000;">
    <div style="width: 450px; background-color: #09090b; padding: 40px; border-radius: 12px; border: 1px solid #18181b;">
        
        <div style="text-align: center; margin-bottom: 30px;">
            <h1 style="color: #e50914; font-size: 24px; font-weight: bold; text-transform: uppercase; letter-spacing: 2px; margin: 0;">Join The Noir</h1>
            <p style="color: #a1a1aa; font-size: 14px; margin-top: 10px;">Buat akun administrator baru</p>
        </div>

        <form action="#" method="POST">
            @csrf
            <div style="margin-bottom: 15px;">
                <label style="color: #a1a1aa; display: block; margin-bottom: 8px; font-size: 13px;">Full Name</label>
                <input type="text" name="name" style="width: 100%; padding: 12px; border-radius: 6px; background: #18181b; border: 1px solid #27272a; color: white; outline: none; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="color: #a1a1aa; display: block; margin-bottom: 8px; font-size: 13px;">Email</label>
                <input type="email" name="email" style="width: 100%; padding: 12px; border-radius: 6px; background: #18181b; border: 1px solid #27272a; color: white; outline: none; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 25px;">
                <label style="color: #a1a1aa; display: block; margin-bottom: 8px; font-size: 13px;">Password</label>
                <input type="password" name="password" style="width: 100%; padding: 12px; border-radius: 6px; background: #18181b; border: 1px solid #27272a; color: white; outline: none; box-sizing: border-box;">
            </div>

            <button type="submit" style="width: 100%; padding: 14px; background-color: #e50914; color: white; border: none; border-radius: 6px; font-weight: bold; cursor: pointer;">Create Account</button>
        </form>

        <p style="color: #52525b; text-align: center; margin-top: 25px; font-size: 13px;">
            Sudah punya akun? <a href="{{ route('login') }}" style="color: white; text-decoration: none; font-weight: bold;">Masuk</a>
        </p>
    </div>
</div>
@endsection