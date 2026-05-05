@extends('template.header')

@section('content')
<div style="display: flex; min-height: 100vh; background-color: #09090b;">
    
    <div style="width: 260px; background-color: #18181b; border-right: 1px solid #333; padding: 20px;">
        @include('template.sidebar')
    </div>

    <div style="flex: 1; padding: 40px; background-color: #09090b;">
        <h1 style="color: white;">Add New Movie</h1>
        
        <div style="background-color: #18181b; padding: 20px; border-radius: 10px; border: 1px solid #333;">
            <form action="{{ route('movies.store') }}" method="POST">
                @csrf
                <input type="text" name="title" placeholder="Movie Title" style="width: 100%; padding: 10px; background: #09090b; color: white; border: 1px solid #333;">
                <button type="submit" style="margin-top: 10px; background: #e50914; color: white; padding: 10px 20px; border: none;">Save Movie</button>
            </form>
        </div>
    </div>
</div>
@endsection