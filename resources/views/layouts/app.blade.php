<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'AR Learn') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="scroll-smooth bg-dark min-h-screen text-slate-300">
    <div class="bg-hero absolute inset-0 pointer-events-none opacity-70"></div>

    <div class="relative z-10 flex flex-col min-h-screen">
        <nav class="sticky top-0 z-50 border-b border-white/[0.06] bg-black/40 backdrop-blur-xl shadow-2xl">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-6 py-4 lg:px-8">
                <a href="{{ route('home') }}" class="text-xl font-extrabold tracking-tight text-white hover:opacity-90 transition">HPM AR Studio</a>

                <button id="menuToggle" type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/[0.08] bg-white/[0.02] text-slate-300 transition hover:border-indigo-500/50 hover:bg-white/[0.05] lg:hidden">
                    <span class="sr-only">Toggle navigation</span>
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>

                <div id="mobileMenu" class="hidden w-full flex-col gap-3 rounded-2xl border border-white/[0.08] bg-black/90 p-5 shadow-2xl lg:hidden mt-3">
                    <nav class="flex flex-col gap-3">
                        <a href="{{ route('home') }}#home" class="nav-link">Home</a>
                        <a href="{{ route('home') }}#features" class="nav-link">Features</a>
                        <a href="{{ route('home') }}#subjects" class="nav-link">Subjects</a>
                        <a href="{{ route('home') }}#about" class="nav-link">About</a>
                        <a href="{{ route('home') }}#contact" class="nav-link">Contact</a>
                        <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="nav-link">Dashboard</a>
                    </nav>
                    <div class="mt-4 border-t border-white/5 pt-4">
                        @auth
                            <div class="flex flex-col gap-3">
                                <a href="{{ route('dashboard') }}?tab=tab-identity" class="nav-link">👤 Profile</a>
                                <form method="POST" action="{{ route('logout') }}" onsubmit="localStorage.clear(); sessionStorage.clear();" class="flex w-full">
                                    @csrf
                                    <button type="submit" style="color: #ffffff;" class="button-auth w-full">Logout</button>
                                </form>
                            </div>
                        @endauth
                        @guest
                            <a href="{{ route('login') }}" style="color: #ffffff;" class="button-auth w-full inline-flex justify-center">Login</a>
                        @endguest
                    </div>
                </div>

                <div class="hidden lg:flex items-center gap-6">
                    <a href="{{ route('home') }}#home" class="nav-link">Home</a>
                    <a href="{{ route('home') }}#features" class="nav-link">Features</a>
                    <a href="{{ route('home') }}#subjects" class="nav-link">Subjects</a>
                    <a href="{{ route('home') }}#about" class="nav-link">About</a>
                    <a href="{{ route('home') }}#contact" class="nav-link">Contact</a>
                    <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="nav-link">Dashboard</a>
                </div>

                <div class="hidden lg:flex items-center gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}?tab=tab-identity" class="nav-link">👤 Profile</a>
                        <form method="POST" action="{{ route('logout') }}" onsubmit="localStorage.clear(); sessionStorage.clear();">
                            @csrf
                            <button type="submit" style="color: #ffffff;" class="button-auth py-2 px-5">Logout</button>
                        </form>
                    @endauth
                    @guest
                        <a href="{{ route('login') }}" style="color: #ffffff;" class="button-auth py-2 px-5">Login</a>
                    @endguest
                </div>
            </div>
        </nav>

        <main class="mx-auto max-w-7xl px-6 pb-20 pt-10 lg:px-8 w-full flex-grow">
            @if(session('success'))
                <div class="toast success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="toast error">{{ session('error') }}</div>
            @endif
            @yield('content')
        </main>

        <footer class="mt-20 border-t border-white/[0.06] py-12 text-center text-slate-500 text-sm max-w-7xl mx-auto px-6 lg:px-8 w-full">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <span class="font-bold text-white tracking-wide">HPM AR Studio</span>
                <span class="hover:text-slate-400 transition select-none">© {{ date('Y') }} HPM AR Studio — Premium Immersive Learning.</span>
            </div>
        </footer>
    </div>

    <style>
        /* Global Subject & Anatomy Hologram Float Animations */
        @keyframes hologram-float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        .hologram-float {
            animation: hologram-float 6s ease-in-out infinite;
        }
    </style>

    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', () => {
            // 1. Dynamic 3D Perspective Tilt on hover for all .tilt-card items
            const bindTiltEffects = () => {
                const tiltCards = document.querySelectorAll('.tilt-card');
                tiltCards.forEach(card => {
                    if (card.dataset.tiltBound) return;
                    card.dataset.tiltBound = 'true';
                    
                    card.style.transition = 'transform 0.2s cubic-bezier(0.25, 1, 0.5, 1), box-shadow 0.3s ease, border-color 0.3s ease';
                    card.style.willChange = 'transform';
                    
                    card.addEventListener('mousemove', (e) => {
                        const rect = card.getBoundingClientRect();
                        const x = e.clientX - rect.left - rect.width / 2;
                        const y = e.clientY - rect.top - rect.height / 2;
                        const rX = -(y / (rect.height / 2)) * 8;
                        const rY = (x / (rect.width / 2)) * 8;
                        
                        card.style.transform = `perspective(1000px) rotateX(${rX}deg) rotateY(${rY}deg) translateY(-4px)`;
                        card.style.borderColor = 'rgba(6, 182, 212, 0.4)';
                        card.style.boxShadow = '0 20px 40px rgba(6, 182, 212, 0.15)';
                    });
                    
                    card.addEventListener('mouseleave', () => {
                        card.style.transform = '';
                        card.style.borderColor = '';
                        card.style.boxShadow = '';
                    });
                });
            };
            bindTiltEffects();

            // 2. Dynamic Spotlight & Particle Engine inside .interactive-hologram-card items
            const holoCards = document.querySelectorAll('.interactive-hologram-card');
            holoCards.forEach(card => {
                card.style.position = 'relative';
                card.style.overflow = 'hidden';
                
                let glowColorFrom = 'rgba(6, 182, 212, 0.08)';
                let particleRGB = '34, 211, 238';

                if (card.classList.contains('theme-biology')) {
                    glowColorFrom = 'rgba(16, 185, 129, 0.08)';
                    particleRGB = '16, 185, 129';
                } else if (card.classList.contains('theme-chemistry')) {
                    glowColorFrom = 'rgba(245, 158, 11, 0.08)';
                    particleRGB = '245, 158, 11';
                } else if (card.classList.contains('theme-physics')) {
                    glowColorFrom = 'rgba(6, 182, 212, 0.08)';
                    particleRGB = '6, 182, 212';
                } else if (card.classList.contains('theme-astronomy')) {
                    glowColorFrom = 'rgba(139, 92, 246, 0.08)';
                    particleRGB = '139, 92, 246';
                } else if (card.classList.contains('theme-mathematics')) {
                    glowColorFrom = 'rgba(14, 165, 233, 0.08)';
                    particleRGB = '14, 165, 233';
                }

                // A. Create spotlight element
                const glowSpot = document.createElement('div');
                glowSpot.className = 'pointer-events-none absolute h-[500px] w-[500px] rounded-full blur-[100px] transition-opacity duration-700 opacity-0';
                glowSpot.style.background = `radial-gradient(circle, ${glowColorFrom} 0%, transparent 70%)`;
                glowSpot.style.left = '-250px';
                glowSpot.style.top = '-250px';
                glowSpot.style.zIndex = '0';
                card.prepend(glowSpot);

                card.addEventListener('mousemove', (e) => {
                    const rect = card.getBoundingClientRect();
                    const x = e.clientX - rect.left - 250;
                    const y = e.clientY - rect.top - 250;
                    glowSpot.style.left = `${x}px`;
                    glowSpot.style.top = `${y}px`;
                    glowSpot.style.opacity = '1';
                });

                card.addEventListener('mouseleave', () => {
                    glowSpot.style.opacity = '0';
                });

                // B. Create Canvas particles background
                const canvas = document.createElement('canvas');
                canvas.className = 'pointer-events-none absolute inset-0 w-full h-full opacity-35';
                canvas.style.zIndex = '0';
                card.prepend(canvas);

                const ctx = canvas.getContext('2d');
                let width = (canvas.width = card.offsetWidth);
                let height = (canvas.height = card.offsetHeight);

                const resizeObserver = new ResizeObserver(entries => {
                    for (let entry of entries) {
                        width = canvas.width = entry.contentRect.width;
                        height = canvas.height = entry.contentRect.height;
                    }
                });
                resizeObserver.observe(card);

                const particles = [];
                const particleCount = Math.min(40, Math.floor(width / 20));
                for (let i = 0; i < particleCount; i++) {
                    particles.push({
                        x: Math.random() * width,
                        y: Math.random() * height,
                        r: Math.random() * 2 + 0.8,
                        vx: (Math.random() - 0.5) * 0.3,
                        vy: -Math.random() * 0.5 - 0.15,
                        alpha: Math.random() * 0.4 + 0.2,
                    });
                }

                let mouseX = 0, mouseY = 0, isHover = false;
                card.addEventListener('mousemove', (e) => {
                    const rect = card.getBoundingClientRect();
                    mouseX = e.clientX - rect.left;
                    mouseY = e.clientY - rect.top;
                    isHover = true;
                });
                card.addEventListener('mouseleave', () => {
                    isHover = false;
                });

                function animateParticles() {
                    if (!canvas.isConnected) return;
                    ctx.clearRect(0, 0, width, height);
                    particles.forEach((p) => {
                        p.x += p.vx;
                        p.y += p.vy;

                        if (isHover) {
                            const dx = p.x - mouseX;
                            const dy = p.y - mouseY;
                            const dist = Math.sqrt(dx * dx + dy * dy);
                            if (dist < 130) {
                                const force = (130 - dist) / 130;
                                p.x += (dx / dist) * force * 1.5;
                                p.y += (dy / dist) * force * 1.5;
                            }
                        }

                        if (p.y < 0) {
                            p.y = height;
                            p.x = Math.random() * width;
                        }
                        if (p.x < 0 || p.x > width) {
                            p.x = p.x < 0 ? width : 0;
                        }

                        ctx.beginPath();
                        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                        ctx.fillStyle = `rgba(${particleRGB}, ${p.alpha})`;
                        ctx.fill();
                    });
                    requestAnimationFrame(animateParticles);
                }
                animateParticles();
            });
        });
    </script>
</body>
</html>

