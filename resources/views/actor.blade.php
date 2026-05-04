@extends('template.header')

@section('title', 'THE NOIR FRAME - ACTORS')

@section('content')

<!-- Link ke CSS External -->
<link rel="stylesheet" href="{{ asset('css/home.style.css') }}">

<!-- Tambahan CSS agar wajah aktor selalu terlihat rapi di Grid -->
<style>
    .bento-bg {
        object-position: top center !important; /* Fokus gambar di bagian atas (wajah) */
    }
</style>

<!-- Toast Notification -->
<div id="toast">
    <span class="material-symbols-outlined text-green-400">check_circle</span>
    <span id="toast-message">Action Successful</span>
</div>

<!-- Hero Section -->
<header class="hero">
    <div class="hero-bg">
        <!-- Background Aktor Utama -->
        <img src="https://i.pinimg.com/1200x/e8/94/46/e89446d5f09c539c3cfe9eb599cf4ad2.jpg" 
             alt="Featured Actor Background" 
             loading="eager">
    </div>
    <div class="hero-overlay"></div>
    
    <div class="hero-content">
        <div class="badge">
            <span class="material-symbols-outlined" style="font-size: 16px;">fiber_manual_record</span>
            #1 Actor This Week
        </div>
        
        <h1 class="font-headline">Timothée Chalamet <br>Hollywood Star</h1>
        
        <p>
            Timothée Chalamet is a French-American actor celebrated for his emotionally nuanced performances across independent films and major studio productions. Rising to prominence in late 2010s, he became one of Hollywood’s most acclaimed and influential young stars.
        </p>

        <div class="btn-group">
            <button class="btn btn-primary" onclick="showToast('Viewing Profile...')">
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
    <section class="section-container" id="actors-section">
        <div class="section-header">
            <div>
                <h2 class="section-title">Trending Actors</h2>
                <p class="section-subtitle">Most popular in your country</p>
            </div>
            <a href="#" class="link-all hidden-mobile">
                View All <span class="material-symbols-outlined">arrow_forward</span>
            </a>
        </div>

        <!-- Container Horizontal Scroll -->
        <!-- Aktor sudah diisi manual di sini agar langsung muncul -->
        <div class="scroller" id="trending-scroller">
            
            <!-- Actor 1 -->
            <div class="movie-card" onclick="showToast('Viewing Tom Cruise...')">
                <div class="poster-wrapper">
                    <img src="https://i.pinimg.com/736x/4d/86/c5/4d86c53fbc4f611d6246208abeece210.jpg" alt="Tom Cruise" loading="lazy">
                </div>
                <h3 class="movie-title">Tom Cruise</h3>
                <p class="movie-meta">Action Legend • Top Gun</p>
            </div>

            <!-- Actor 2 -->
            <div class="movie-card" onclick="showToast('Viewing Margot Robbie...')">
                <div class="poster-wrapper">
                    <img src="https://i.pinimg.com/1200x/94/5c/2a/945c2a44642bd1952df432939b6c3c06.jpg" alt="Margot Robbie" loading="lazy">
                </div>
                <h3 class="movie-title">Davina Karamoy</h3>
                <p class="movie-meta">Favorite Couple Actors • Ipar Adalah Maut</p>
            </div>

            <!-- Actor 3 -->
            <div class="movie-card" onclick="showToast('Viewing Dwayne Johnson...')">
                <div class="poster-wrapper">
                    <img src="https://i.pinimg.com/736x/23/63/8b/23638b49c92091e125c75c44354a6ebe.jpg" alt="Dwayne Johnson" loading="lazy">
                </div>
                <h3 class="movie-title">Christopher Briney</h3>
                <p class="movie-meta">Tstip Icon • The Summer I Turned Pretty</p>
            </div>

            <!-- Actor 4 -->
            <div class="movie-card" onclick="showToast('Viewing Jennifer Lawrence...')">
                <div class="poster-wrapper">
                    <img src="https://i.pinimg.com/736x/b3/0b/08/b30b08bc04c97ce8ca14d5bf9e5fc469.jpg" alt="Jennifer Lawrence" loading="lazy">
                </div>
                <h3 class="movie-title">Jennifer Lawrence</h3>
                <p class="movie-meta">Oscar Winner • Hunger Games</p>
            </div>

            <!-- Actor 5 -->
            <div class="movie-card" onclick="showToast('Viewing Henry Cavill...')">
                <div class="poster-wrapper">
                    <img src="https://i.pinimg.com/webp70/1200x/84/20/e7/8420e7f4adbc261445a7ab4c410de25b.webp" alt="Henry Cavill" loading="lazy">
                </div>
                <h3 class="movie-title">Andrew Garfield</h3>
                <p class="movie-meta">Spider-Man • The Amazing Spider-Man</p>
            </div>

            <!-- Actor 6 -->
            <div class="movie-card" onclick="showToast('Viewing Ana de Armas...')">
                <div class="poster-wrapper">
                    <img src="https://i.pinimg.com/736x/eb/93/56/eb9356d1b79f5ae0f9878653326c0f8d.jpg" alt="Ana de Armas" loading="lazy">
                </div>
                <h3 class="movie-title">Paul Walker</h3>
                <p class="movie-meta"> Actor Action Favorite • Fast & Furious</p>
            </div>

        </div>
    </section>

    <!-- Featured Section (Bento Grid) -->
    <section class="grid-section">
        <div class="section-header">
            <div>
                <h2 class="section-title">Bintang Unggulan</h2>
                <p class="section-subtitle">Editor's Choice</p>
            </div>
        </div>

        <div class="bento-grid" id="featured-grid">
            <!-- Data Grid akan di-inject lewat JavaScript -->
        </div>
    </section>
</main>

<!-- Script Section -->
@section('scripts')
<script>
    // --- DATA AKTOR (Sama dengan yang di Trending agar konsisten) ---
    const actors = [
        { id: 1, name: 'Tom Cruise', gender: 'Male', role: 'Action Legend', img: 'https://upload.wikimedia.org/wikipedia/commons/thumb/3/33/Tom_Cruise_by_Gage_Skidmore_2.jpg/800px-Tom_Cruise_by_Gage_Skidmore_2.jpg' },
        { id: 2, name: 'Margot Robbie', gender: 'Female', role: 'Oscar Nominee', img: 'https://upload.wikimedia.org/wikipedia/commons/thumb/e/e1/Margot_Robbie_%2848515260537%29_%28cropped%29.jpg/800px-Margot_Robbie_%2848515260537%29_%28cropped%29.jpg' },
        { id: 3, name: 'Dwayne Johnson', gender: 'Male', role: 'Hollywood Icon', img: 'https://upload.wikimedia.org/wikipedia/commons/thumb/f/f1/The_Rock_2014.jpg/800px-The_Rock_2014.jpg' },
        { id: 4, name: 'Jennifer Lawrence', gender: 'Female', role: 'Oscar Winner', img: 'https://upload.wikimedia.org/wikipedia/commons/thumb/5/5d/Jennifer_Lawrence_at_San_Diego_Comic-Con_2015.jpg/800px-Jennifer_Lawrence_at_San_Diego_Comic-Con_2015.jpg' },
        { id: 5, name: 'Henry Cavill', gender: 'Male', role: 'Superman', img: 'https://upload.wikimedia.org/wikipedia/commons/thumb/9/9a/Henry_Cavill_by_Gage_Skidmore.jpg/800px-Henry_Cavill_by_Gage_Skidmore.jpg' },
        { id: 6, name: 'Ana de Armas', gender: 'Female', role: 'Rising Star', img: 'https://upload.wikimedia.org/wikipedia/commons/thumb/e/ef/Ana_de_Armas_at_the_Sundance_Film_Festival_in_2018.jpg/800px-Ana_de_Armas_at_the_Sundance_Film_Festival_in_2018.jpg' }
    ];

    // --- FUNGSI RENDER (Khusus untuk Grid Bento) ---
    function renderFeatured() {
        const container = document.getElementById('featured-grid');
        // Ambil 4 aktor pertama
        const featured = actors.slice(0, 4);
        
        let html = '';
        
        featured.forEach((actor, index) => {
            // Logika layout grid:
            // Item pertama (index 0) besar (span 2, row 2)
            // Item lainnya ukuran standar
            const layoutClass = index === 0 ? 'span-2 row-2' : ''; 
            
            html += `
                <div class="bento-item ${layoutClass}" onclick="showToast('Featured: ${actor.name}')">
                    <img src="${actor.img}" class="bento-bg" alt="${actor.name}">
                    <div class="bento-overlay">
                        <div class="bento-tag">Featured Star</div>
                        <div class="bento-title">${actor.name}</div>
                        <div class="movie-meta">${actor.gender} • ${actor.role}</div>
                    </div>
                </div>
            `;
        });

        container.innerHTML = html;
    }

    // --- CUSTOM TOAST NOTIFICATION LOGIC ---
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

    // Jalankan saat halaman dimuat (Hanya render Grid, karena Trending sudah manual)
    document.addEventListener('DOMContentLoaded', () => {
        renderFeatured();
    });
</script>
@endsection