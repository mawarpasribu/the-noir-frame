<!DOCTYPE html>
<html lang="en" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'THE NOIR FRAME | Cinema Hub')</title>

    <!-- Tailwind CSS (Harus tetap ada di sini untuk konfigurasi runtime) -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <!-- Link ke External CSS yang sudah dipisah -->
    <link rel="stylesheet" href="{{ asset('css/header.style.css') }}">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;600;800&family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400&display=swap" rel="stylesheet">

    <!-- Material Symbols -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />

    <!-- Konfigurasi Tailwind (Script ini harus di file HTML) -->
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#DC2626",
                        primaryHover: "#EF4444",
                        background: "#09090b",
                        surface: "#18181b",
                        surfaceHighlight: "#27272a",
                        onSurface: "#FAFAFA",
                        onSurfaceVariant: "#A1A1AA",
                    },
                    fontFamily: {
                        headline: ["Playfair Display", "serif"],
                        body: ["Manrope", "sans-serif"],
                    },
                    boxShadow: {
                        'glow': '0 0 15px rgba(220, 38, 38, 0.3)',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-background text-onSurface font-body min-h-screen selection:bg-primary selection:text-white">

    <!-- ================= NAVBAR ================= -->
    <nav id="mainNavbar" class="glass-nav fixed top-0 left-0 right-0 z-50 py-4 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 flex items-center justify-between">

            <!-- Logo -->
            <a href="{{ url('/') }}" class="flex items-center gap-3 group z-50 relative">
                <span class="material-symbols-outlined text-primary text-4xl group-hover:scale-110 transition-transform duration-300">movie_filter</span>
                <span class="text-2xl font-bold tracking-tighter text-white font-headline hidden sm:block">
                    THE NOIR FRAME
                </span>
            </a>

            <!-- Menu Desktop -->
            <div class="hidden md:flex items-center gap-8">
                <a href="{{ url('/') }}"
                   class="nav-link font-medium tracking-wide text-sm transition-colors {{ request()->is('/') ? 'text-white active' : 'text-white/60 hover:text-white' }}">
                   Home
                </a>
                <a href="{{ url('/movie') }}"
                   class="nav-link font-medium tracking-wide text-sm transition-colors {{ request()->is('movie') ? 'text-white active' : 'text-white/60 hover:text-white' }}">
                   Movies
                </a>
                <a href="{{ url('/movie-spesifik') }}"
                   class="nav-link font-medium tracking-wide text-sm transition-colors {{ request()->is('movie-spesifik') ? 'text-white active' : 'text-white/60 hover:text-white' }}">
                   Specifications
                </a>
                <a href="{{ url('/actor') }}"
                   class="nav-link font-medium tracking-wide text-sm transition-colors {{ request()->is('actor') ? 'text-white active' : 'text-white/60 hover:text-white' }}">
                   Actor
                </a>
            </div>

            <!-- Right Side -->
            <div class="flex items-center gap-4 sm:gap-6">

                <!-- Profile -->
                <div class="relative group cursor-pointer pl-2 border-l border-white/10 hidden sm:block">
                    <div class="w-9 h-9 rounded-full overflow-hidden ring-2 ring-transparent group-hover:ring-primary transition-all duration-300 shadow-lg">
                        <img src="https://i.pravatar.cc/128?img=33" alt="Profile" class="w-full h-full object-cover">
                    </div>
                    <!-- Dropdown Profile -->
                    <div class="absolute right-0 top-full mt-2 w-48 bg-surface border border-white/10 rounded-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform translate-y-2 group-hover:translate-y-0 shadow-2xl overflow-hidden">
                        <a href="#" class="block px-4 py-3 text-sm hover:bg-surfaceHighlight text-white">Profile</a>
                        <a href="#" class="block px-4 py-3 text-sm hover:bg-surfaceHighlight text-white">Login</a>
                        <div class="h-px bg-white/10"></div>
                        <a href="#" class="block px-4 py-3 text-sm hover:bg-surfaceHighlight text-primary font-medium">Sign Out</a>
                    </div>
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobileMenuBtn" class="md:hidden text-white p-1 focus:outline-none">
                    <span class="material-symbols-outlined text-3xl transition-transform duration-300" id="menuIcon">menu</span>
                </button>
            </div>
        </div>
    </nav>

    <!-- Spacer -->
    <div class="h-20"></div>

    <!-- ================= MOBILE MENU ================= -->
    <div id="mobileMenu" class="fixed inset-y-0 right-0 w-64 bg-surface/95 backdrop-blur-xl z-50 transform translate-x-full transition-transform duration-300 ease-in-out border-l border-white/10 shadow-2xl">
        <div class="flex flex-col h-full">
            <div class="flex items-center justify-between p-6 border-b border-white/5">
                <span class="text-lg font-headline text-white">Menu</span>
                <button id="closeMenuBtn" class="text-white/70 hover:text-white">
                    <span class="material-symbols-outlined text-3xl">close</span>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto py-6 px-4 space-y-2">
                <a href="{{ url('/') }}"
                   class="block px-4 py-3 rounded-xl font-medium transition-colors {{ request()->is('/') ? 'bg-primary/10 text-primary' : 'hover:bg-white/5 text-white' }}">
                   Home
                </a>
                <a href="{{ url('/movie') }}"
                   class="block px-4 py-3 rounded-xl font-medium transition-colors {{ request()->is('movie') ? 'bg-primary/10 text-primary' : 'hover:bg-white/5 text-white' }}">
                   Movies
                </a>
                <a href="{{ url('/movie-spesifik') }}"
                   class="block px-4 py-3 rounded-xl font-medium transition-colors {{ request()->is('movie-spesifik') ? 'bg-primary/10 text-primary' : 'hover:bg-white/5 text-white' }}">
                   Specifications
                </a>
                <a href="{{ url('/actor') }}"
                   class="block px-4 py-3 rounded-xl font-medium transition-colors {{ request()->is('actor') ? 'bg-primary/10 text-primary' : 'hover:bg-white/5 text-white' }}">
                   Actor
                </a>

                <div class="h-px bg-white/10 my-4"></div>

                <a href="#" class="flex items-center gap-3 px-4 py-3 text-onSurfaceVariant hover:text-primary transition-colors">
                    <span class="material-symbols-outlined">login</span> Login
                </a>
            </div>

            <div class="p-6 text-center border-t border-white/5">
                <span class="text-xs text-white/30">THE NOIR FRAME © 2025</span>
            </div>
        </div>
    </div>

    <!-- Overlay Backdrop -->
    <div id="menuOverlay" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-40 hidden transition-opacity duration-300 opacity-0"></div>

    <!-- Content Section (Yield dari Laravel Blade) -->
    @yield('content')

    <!-- Script Javascript (Logika Navigasi) -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const navbar = document.getElementById('mainNavbar');
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const closeMenuBtn = document.getElementById('closeMenuBtn');
            const mobileMenu = document.getElementById('mobileMenu');
            const menuOverlay = document.getElementById('menuOverlay');
            const menuIcon = document.getElementById('menuIcon');

            let isMenuOpen = false;

            // Efek Scroll Navbar
            window.addEventListener('scroll', () => {
                navbar.classList.toggle('scrolled', window.scrollY > 20);
            });

            // Fungsi Toggle Menu Mobile
            function toggleMenu() {
                isMenuOpen = !isMenuOpen;
                if (isMenuOpen) {
                    mobileMenu.classList.remove('translate-x-full');
                    menuOverlay.classList.remove('hidden');
                    setTimeout(() => menuOverlay.classList.remove('opacity-0'), 10);
                    menuIcon.textContent = 'close';
                    document.body.style.overflow = 'hidden';
                } else {
                    mobileMenu.classList.add('translate-x-full');
                    menuOverlay.classList.add('opacity-0');
                    setTimeout(() => menuOverlay.classList.add('hidden'), 300);
                    menuIcon.textContent = 'menu';
                    document.body.style.overflow = '';
                }
            }

            mobileMenuBtn.addEventListener('click', toggleMenu);
            closeMenuBtn.addEventListener('click', toggleMenu);
            menuOverlay.addEventListener('click', toggleMenu);
        });
    </script>
</body>
</html>