<div style="width: 260px; height: 100vh; background-color: #000; border-right: 1px solid #18181b; padding: 20px; box-sizing: border-box; display: flex; flex-direction: column;">
    <h2 style="color: #e50914; font-size: 20px; font-weight: bold; text-transform: uppercase; margin-bottom: 50px;">
        The Noir Frame
    </h2>

    <div style="flex-grow: 1;">
        <a href="{{ route('admin.dashboard') }}" style="display: block; text-decoration: none; padding: 12px; border-radius: 8px; margin-bottom: 8px; color: {{ Request::is('admin/dashboard') ? 'white' : '#a1a1aa' }}; background: {{ Request::is('admin/dashboard') ? '#18181b' : 'transparent' }};">Dashboard</a>
        
        <a href="{{ route('movies.index') }}" style="display: block; text-decoration: none; padding: 12px; border-radius: 8px; margin-bottom: 8px; color: {{ Request::is('admin/movies*') ? 'white' : '#a1a1aa' }}; background: {{ Request::is('admin/movies*') ? '#18181b' : 'transparent' }};">Movies</a>
        
        <a href="{{ route('genres.index') }}" style="display: block; text-decoration: none; padding: 12px; border-radius: 8px; margin-bottom: 8px; color: {{ Request::is('admin/genres*') ? 'white' : '#a1a1aa' }}; background: {{ Request::is('admin/genres*') ? '#18181b' : 'transparent' }};">Genres</a>
        
        <a href="{{ route('actors.index') }}" style="display: block; text-decoration: none; padding: 12px; border-radius: 8px; margin-bottom: 8px; color: {{ Request::is('admin/actors*') ? 'white' : '#a1a1aa' }}; background: {{ Request::is('admin/actors*') ? '#18181b' : 'transparent' }};">Actors</a>

        <p style="color: #52525b; font-size: 11px; font-weight: bold; text-transform: uppercase; margin-top: 30px; margin-bottom: 15px; letter-spacing: 1px;">
            
        </p>

        <a href="{{ route('admin.users') }}" style="display: block; text-decoration: none; padding: 12px; border-radius: 8px; margin-bottom: 8px; color: {{ Request::is('admin/users*') ? 'white' : '#a1a1aa' }}; background: {{ Request::is('admin/users*') ? '#18181b' : 'transparent' }};">Users</a>
        
        <a href="{{ route('admin.settings') }}" style="display: block; text-decoration: none; padding: 12px; border-radius: 8px; margin-bottom: 8px; color: {{ Request::is('admin/settings*') ? 'white' : '#a1a1aa' }}; background: {{ Request::is('admin/settings*') ? '#18181b' : 'transparent' }};">Settings</a>
    </div>

    <div style="border-top: 1px solid #18181b; padding-top: 20px;">
        <a href="/" style="color: #e50914; text-decoration: none; font-size: 14px; font-weight: bold;">← Back to Home</a>
    </div>
</div>