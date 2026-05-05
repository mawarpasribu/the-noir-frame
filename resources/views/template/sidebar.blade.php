<div style="width: 260px; background-color: #18181b; border-right: 1px solid #27272a; padding: 30px 20px; min-height: 100vh; box-sizing: border-box;">
    <!-- Logo -->
    <h2 style="color: #e50914; font-size: 20px; font-weight: bold; margin-bottom: 40px; letter-spacing: 1px;">
        THE NOIR FRAME
    </h2>
    
    <nav>
        <!-- Main Menu Section -->
        <p style="color: #52525b; font-size: 11px; font-weight: bold; text-transform: uppercase; margin-bottom: 15px; letter-spacing: 1px;"></p>
        
        <!-- Dashboard -->
        <a href="{{ route('admin.dashboard') }}" 
           style="display: block; text-decoration: none; padding: 12px; border-radius: 8px; margin-bottom: 8px; font-size: 14px;
                  color: {{ Request::is('admin/dashboard') ? 'white' : '#a1a1aa' }}; 
                  background: {{ Request::is('admin/dashboard') ? '#27272a' : 'transparent' }};">
            Dashboard
        </a>

        <!-- Content Management Section -->
        <p style="color: #52525b; font-size: 11px; font-weight: bold; text-transform: uppercase; margin-top: 25px; margin-bottom: 15px; letter-spacing: 1px;"></p>
        
        <!-- Movies -->
        <a href="{{ route('movies.index') }}" 
           style="display: block; text-decoration: none; padding: 12px; border-radius: 8px; margin-bottom: 8px; font-size: 14px;
                  color: {{ Request::is('admin/movies*') ? 'white' : '#a1a1aa' }}; 
                  background: {{ Request::is('admin/movies*') ? '#27272a' : 'transparent' }};">
            Movies
        </a>
        
        <!-- Genres -->
        <a href="{{ route('genres.index') }}" 
           style="display: block; text-decoration: none; padding: 12px; border-radius: 8px; margin-bottom: 8px; font-size: 14px;
                  color: {{ Request::is('admin/genres*') ? 'white' : '#a1a1aa' }}; 
                  background: {{ Request::is('admin/genres*') ? '#27272a' : 'transparent' }};">
            Genres
        </a>

        <!-- Actors -->
        <a href="{{ route('actors.index') }}" 
           style="display: block; text-decoration: none; padding: 12px; border-radius: 8px; margin-bottom: 8px; font-size: 14px;
                  color: {{ Request::is('admin/actors*') ? 'white' : '#a1a1aa' }}; 
                  background: {{ Request::is('admin/actors*') ? '#27272a' : 'transparent' }};">
            Actors
        </a>

        <!-- System Section -->
        <p style="color: #52525b; font-size: 11px; font-weight: bold; text-transform: uppercase; margin-top: 25px; margin-bottom: 15px; letter-spacing: 1px;">System</p>

        <!-- Users -->
        <a href="{{ route('admin.users') }}" 
           style="display: block; text-decoration: none; padding: 12px; border-radius: 8px; margin-bottom: 8px; font-size: 14px;
                  color: {{ Request::is('admin/users*') ? 'white' : '#a1a1aa' }}; 
                  background: {{ Request::is('admin/users*') ? '#27272a' : 'transparent' }};">
            Users
        </a>

        <!-- Settings -->
        <a href="{{ route('admin.settings') }}" 
           style="display: block; text-decoration: none; padding: 12px; border-radius: 8px; margin-bottom: 8px; font-size: 14px;
                  color: {{ Request::is('admin/settings*') ? 'white' : '#a1a1aa' }}; 
                  background: {{ Request::is('admin/settings*') ? '#27272a' : 'transparent' }};">
            Settings
        </a>
    </nav>

    <!-- Logout / Back to Home -->
    <div style="margin-top: 50px; border-top: 1px solid #27272a; padding-top: 20px;">
        <a href="/" style="display: block; color: #ef4444; text-decoration: none; padding: 12px; font-size: 14px; font-weight: bold;">
            ← Back to Home
        </a>
    </div>
</div>