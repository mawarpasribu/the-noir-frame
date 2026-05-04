@extends('template.header')

@section('content')
<div style="padding: 100px 50px; background: #fff; min-height: 100vh; display: flex; justify-content: center;">
    <div style="width: 100%; max-width: 600px;">
        <h2 style="border-bottom: 1px solid #eee; padding-bottom: 10px;">Add Actor</h2>

        <form action="{{ route('actors.store') }}" method="POST" enctype="multipart/form-data" style="margin-top: 20px;">
            @csrf
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: bold;">Name</label>
                <input type="text" name="name" placeholder="Enter actor name" style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px;" required>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: bold;">Photo</label>
                <div style="border: 2px dashed #ccc; padding: 40px; text-align: center; border-radius: 4px; position: relative;">
                    <input type="file" name="photo" style="position: absolute; width: 100%; height: 100%; top: 0; left: 0; opacity: 0; cursor: pointer;" required>
                    <div style="color: gray;">
                        <span style="font-size: 24px;">🖼️</span><br>
                        Click to upload<br>
                        <small>JPG, PNG</small>
                    </div>
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: bold;">Popular Film</label>
                <input type="text" name="popular_film" placeholder="Enter popular film" style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px;">
            </div>

            <div style="margin-bottom: 30px;">
                <label style="display: block; margin-bottom: 8px; font-weight: bold;">Years</label>
                <input type="date" name="year" style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px;">
            </div>

            <div style="display: flex; gap: 20px;">
                <a href="{{ route('actors.index') }}" style="flex: 1; text-align: center; background: #e0e0e0; color: black; padding: 15px; text-decoration: none; border-radius: 4px; font-weight: bold;">Cancel</a>
                <button type="submit" style="flex: 1; background: #1a0a0a; color: white; padding: 15px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">Save</button>
            </div>
        </form>
    </div>
</div>
@endsection