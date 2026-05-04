@extends('template.header')

@section('title', 'THE NOIR FRAME')

@section('content')

<!-- Link to the External CSS -->
<link rel="stylesheet" href="{{ asset('css/home.style.css') }}">

<!-- Toast Notification -->
<div id="toast">
    <span class="material-symbols-outlined text-green-400">check_circle</span>
    <span id="toast-message">Action Successful</span>
</div>

<!-- Hero Section -->
<header class="hero">
    <div class="hero-bg">
        <!-- HD Cinematic Image -->
        <img src="https://i.pinimg.com/736x/8a/2c/51/8a2c51f070c5825ef06760712f8eeafd.jpg" 
             alt="Featured Movie Background" 
             loading="eager">
    </div>
    <div class="hero-overlay"></div>
    
    <div class="hero-content">
        <div class="badge">
            <span class="material-symbols-outlined" style="font-size: 16px;">fiber_manual_record</span>
            #1 Film Today
        </div>
        
        <h1 class="font-headline">INSIDIOUS <br>CHAMPTER 3</h1>
        
        <p>
            Some truths were never meant to surface. But a dead detective's last case has a way of coming back to life.
        </p>

        <div class="btn-group">
            <button class="btn btn-primary" onclick="showToast('Playing Movie...')">
                <span class="material-symbols-outlined">star</span>
                Rating Now
            </button>
            <button class="btn btn-secondary" onclick="showToast('Added to My List')">
                <span class="material-symbols-outlined">info</span>
                More Info
            </button>
        </div>
    </div>
</header>

<main>
    <!-- Trending Section -->
    <section class="section-container">
        <div class="section-header">
            <div>
                <h2 class="section-title">Trending Now</h2>
                <p class="section-subtitle">Most viewed in your country</p>
            </div>
            <a href="#" class="link-all hidden-mobile">
                View All <span class="material-symbols-outlined">arrow_forward</span>
            </a>
        </div>

        <div class="scroller">
            <!-- Movie 1 -->
            <div class="movie-card" onclick="showToast('Opening Shadow Protocol...')">
                <div class="poster-wrapper">
                    <img src="https://i.pinimg.com/1200x/b3/64/71/b36471519fbddde3346067c1d7ad0127.jpg" alt="Poster 1" loading="lazy">
                </div>
                <h3 class="movie-title">Spiderman No Way Home</h3>
                <p class="movie-meta">Action • 2021</p>
            </div>

            <!-- Movie 2 -->
            <div class="movie-card" onclick="showToast('Opening Neon Nights...')">
                <div class="poster-wrapper">
                    <img src="https://i.pinimg.com/1200x/42/8c/f5/428cf5e838ef59fec64fa15d1741b80a.jpg" alt="Poster 2" loading="lazy">
                </div>
                <h3 class="movie-title">Ipar Adalah Maut</h3>
                <p class="movie-meta">Drama • 2024</p>
            </div>

            <!-- Movie 3 -->
            <div class="movie-card" onclick="showToast('Opening The Silent Sea...')">
                <div class="poster-wrapper">
                    <img src="https://i.pinimg.com/1200x/7a/5a/ac/7a5aacd939faa5d11cdd0288ca9db6d0.jpg" alt="Poster 3" loading="lazy">
                </div>
                <h3 class="movie-title">Agak Laen</h3>
                <p class="movie-meta">Horor-Komedi • 2024</p>
            </div>

            <!-- Movie 4 -->
            <div class="movie-card" onclick="showToast('Opening Crimson Peak...')">
                <div class="poster-wrapper">
                    <img src="https://i.pinimg.com/736x/9e/ce/d5/9eced513422f5d59c76a09ad3caa54fa.jpg" alt="Poster 4" loading="lazy">
                </div>
                <h3 class="movie-title">Siksa Kubur</h3>
                <p class="movie-meta">Horor • 2024</p>
            </div>

            <!-- Movie 5 -->
            <div class="movie-card" onclick="showToast('Opening Cyber Void...')">
                <div class="poster-wrapper">
                    <img src="https://i.pinimg.com/736x/a0/bf/eb/a0bfebcc8b0532bfe616e66b709a04be.jpg" alt="Poster 5" loading="lazy">
                </div>
                <h3 class="movie-title">Inside Out 2</h3>
                <p class="movie-meta">Animasi• 2024</p>
            </div>

            <!-- Movie 6 -->
            <div class="movie-card" onclick="showToast('Opening Lost Signal...')">
                <div class="poster-wrapper">
                    <img src="https://i.pinimg.com/1200x/bf/ae/22/bfae22fe32ee81e45f95e4990a7dd023.jpg" alt="Poster 6" loading="lazy">
                </div>
                <h3 class="movie-title">Imaginary</h3>
                <p class="movie-meta">Horor • 2024</p>
            </div>
        </div>
    </section>
    
</main>

<!-- Script for Interactivity -->
<script>
    // Custom Toast Notification Logic
    function showToast(message) {
        const toast = document.getElementById('toast');
        const msgSpan = document.getElementById('toast-message');
        
        msgSpan.innerText = message;
        toast.classList.add('show');
        
        setTimeout(() => {
            toast.classList.remove('show');
        }, 3000);
    }

    // Mobile Nav Active State
    function setActiveNav(element) {
        document.querySelectorAll('.nav-item').forEach(btn => btn.classList.remove('active'));
        element.classList.add('active');
    }

    // Desktop Navbar Background on Scroll
    window.addEventListener('scroll', () => {
        const nav = document.getElementById('desktopNav');
        if (nav) {
            if (window.scrollY > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        }
    });
</script>

@endsection