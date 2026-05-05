@extends('template.header')

@section('content')
<div style="display: flex; background-color: #09090b; min-height: 100vh;">
    @include('template.sidebar')

    <div style="flex: 1; padding: 40px; position: relative;">
        <div style="position: absolute; top: 20px; right: 40px; display: flex; align-items: center; gap: 12px; background: #18181b; padding: 8px 15px; border-radius: 50px; border: 1px solid #333; z-index: 10;">
             <div style="text-align: right;">
                <p style="margin: 0; font-size: 13px; font-weight: bold; color: white;">Mawar Pasaribu</p>
                <p style="margin: 0; font-size: 10px; color: #a1a1aa;">Administrator</p>
            </div>
            <img src="https://i.pravatar.cc/128?img=33" style="width: 38px; height: 38px; border-radius: 50%; border: 2px solid #e50914;">
        </div>
        
        <h1 style="color: white; margin-top: 60px;">Manage Movies</h1>
        </div>
</div>
@endsection