@extends('layouts.app')

@section('content')
<style>
    /* Premium Futuristic Animations & Styling */
    @keyframes float-slow {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-15px) rotate(2deg); }
    }
    @keyframes pulse-glow {
        0%, 100% { opacity: 0.2; box-shadow: 0 0 15px rgba(99, 102, 241, 0.05); }
        50% { opacity: 0.5; box-shadow: 0 0 35px rgba(99, 102, 241, 0.2); }
    }
    @keyframes gradient-shift {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }
    .animate-gradient-shift {
        background-size: 200% 200%;
        animation: gradient-shift 4s ease infinite;
    }
    .tilt-card {
        transition: transform 0.2s cubic-bezier(0.25, 1, 0.5, 1), box-shadow 0.3s ease, border-color 0.3s ease;
        will-change: transform;
    }
    @keyframes scanline {
        0% { transform: translateY(-100%); }
        100% { transform: translateY(100%); }
    }
    @keyframes spin-slow {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .animate-float-slow {
        animation: float-slow 7s ease-in-out infinite;
    }
    .animate-pulse-glow {
        animation: pulse-glow 3s ease-in-out infinite;
    }
    .animate-spin-slow {
        animation: spin-slow 20s linear infinite;
    }
    .hologram-scanline::after {
        content: '';
        position: absolute;
        width: 100%;
        height: 6px;
        background: linear-gradient(to bottom, rgba(14, 165, 233, 0) 0%, rgba(14, 165, 233, 0.5) 50%, rgba(14, 165, 233, 0) 100%);
        animation: scanline 4s linear infinite;
        pointer-events: none;
        left: 0;
        top: 0;
    }

    /* Scroll Trigger CSS Classes */
    .reveal {
        position: relative;
        opacity: 0;
        transform: translateY(40px);
        transition: all 0.9s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .reveal.active {
        opacity: 1;
        transform: translateY(0);
    }
</style>

<!-- Hero Section -->
<section id="home" class="relative overflow-hidden rounded-[2.5rem] border border-white/[0.08] bg-white/[0.02] p-6 pb-12 pt-10 shadow-2xl lg:p-12 lg:pt-16 animate-fade-up">
    <!-- Neon Glowing Backdrops -->
    <div class="absolute left-1/2 top-0 h-96 w-96 -translate-x-1/2 rounded-full bg-indigo-500/10 blur-3xl pointer-events-none"></div>
    <div class="absolute -right-16 top-24 h-96 w-96 rounded-full bg-cyan-500/10 blur-3xl pointer-events-none"></div>
    
    <!-- Grid Overlay -->
    <div class="absolute inset-0 bg-[radial-gradient(rgba(255,255,255,0.015)_1px,transparent_1px)] [background-size:24px_24px] pointer-events-none"></div>

    <!-- Interactive Mouse Spotlight Aura -->
    <div id="hero-glow-spot" class="pointer-events-none absolute h-[500px] w-[500px] rounded-full bg-gradient-to-r from-indigo-500/10 via-cyan-500/5 to-transparent blur-[100px] transition-opacity duration-700 opacity-0 z-0"></div>

    <!-- Interactive Floating Cyber Particles Backdrop -->
    <canvas id="particles-canvas" class="absolute inset-0 w-full h-full pointer-events-none z-0 opacity-40"></canvas>

    <div class="relative mx-auto grid gap-12 lg:grid-cols-[1.1fr_0.9fr] lg:items-center">
        <!-- Text Intro Column -->
        <div class="max-w-2xl space-y-6">
            <span class="inline-flex items-center gap-2 rounded-full border border-indigo-500/20 bg-indigo-500/10 px-4 py-2 text-xs uppercase tracking-[0.25em] text-indigo-400 backdrop-blur-xl shadow-sm animate-pulse">
                Premium AR Learning Platform
            </span>
            <h1 class="text-4xl font-black tracking-tight text-white sm:text-5xl lg:text-6xl leading-[1.1]">
                Immersive <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 via-cyan-400 to-indigo-500 animate-gradient-shift">AR STEM</span> Studio
            </h1>
            <p class="max-w-xl text-base sm:text-lg leading-relaxed text-slate-400">
                Discover a futuristic education platform featuring holographic visual labs, real-time chemical reactions, and fully interactive science simulations built to simplify advanced learning.
            </p>

            <div class="flex flex-wrap gap-4 pt-2">
                <a href="{{ route('courses.index') }}" class="button-primary px-8 py-3.5">Start Learning</a>
                <a href="#subjects" class="button-secondary px-8 py-3.5 hover:border-indigo-500/50 transition duration-300">Explore Subjects</a>
            </div>
        </div>

        <!-- Premium Holographic Visual Showcase Column -->
        <div class="relative overflow-hidden rounded-[2.5rem] border border-white/[0.08] bg-white/[0.02] p-3 shadow-md group hover:border-indigo-500/30 transition-all duration-500">
            <!-- Glassmorphic Decorative Frame -->
            <div class="absolute inset-0 bg-gradient-to-tr from-indigo-500/5 via-cyan-500/5 to-transparent pointer-events-none"></div>
            
            <div class="relative aspect-[16/10] w-full rounded-[2rem] bg-white/[0.01] border border-white/[0.06] overflow-hidden flex items-center justify-center">
                <!-- Pulsing Outer Neon Ring -->
                <div class="absolute h-[90%] w-[90%] rounded-[1.8rem] border border-dashed border-indigo-500/20 animate-spin-slow pointer-events-none"></div>
                <div class="absolute h-[80%] w-[80%] rounded-[1.6rem] border border-white/[0.04] pointer-events-none"></div>
                
                <!-- Main Image Asset with hover scale -->
                <img src="{{ asset('Images/hero_ar.png') }}" alt="Immersive AR Experience" class="relative z-10 h-[92%] w-[92%] rounded-[1.6rem] object-cover filter drop-shadow-[0_0_30px_rgba(255,255,255,0.06)] transition duration-700 group-hover:scale-[1.03]" />
                
                <!-- Floating futuristic badge -->
                <div class="absolute bottom-6 left-6 right-6 z-20 flex items-center justify-between bg-black/85 border border-white/[0.08] rounded-2xl px-5 py-3 backdrop-blur-md shadow-sm">
                    <span class="text-[10px] uppercase tracking-wider text-slate-400 font-bold flex items-center gap-2 select-none">
                        <span class="h-2 w-2 rounded-full bg-indigo-500 animate-ping"></span>
                        AR Spatial Engine Active
                    </span>
                    <span class="text-[10px] font-bold text-indigo-400 uppercase tracking-widest">HPM Studio 🚀</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Grid -->
<section id="features" class="mt-16 rounded-[2rem] border border-white/[0.08] bg-white/[0.02] p-6 shadow-sm lg:p-8 reveal">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-sm uppercase tracking-[0.3em] text-indigo-400">Futuristic Features</p>
            <h2 class="text-3xl font-semibold text-white">Premium AR Learning Innovations</h2>
        </div>
        <span class="text-sm uppercase tracking-[0.3em] text-slate-500">Scroll horizontally to explore</span>
    </div>

    <!-- Horizontal Drag/Scroll Slider -->
    <div class="mt-8 flex gap-6 overflow-x-auto pb-4 pr-4 snap-x snap-mandatory scroll-smooth scrollbar-hide">
        @foreach([
            ['icon' => '🪐','title' => 'Holographic Learning Space','image' => 'Holographic Learning Space.png','description' => 'Enter a holographic study environment where every concept appears as a responsive AR layer.'],
            ['icon' => '🤖','title' => 'AI-Powered Exploration','image' => 'AI-Powered Exploration.png','description' => 'Let intelligent assistants guide your journey through science with adaptive insights and visual cues.'],
            ['icon' => '📚','title' => 'Virtual Knowledge Hub','image' => 'Virtual Knowledge Hub.png','description' => 'Access a centralized hub with curated AR lessons, science libraries, and immersive reference tools.'],
            ['icon' => '🧬','title' => '3D Interactive Models','image' => '3D Interactive Models.png','description' => 'Inspect rich 3D structures with tactile controls, animated overlays, and deep conceptual clarity.'],
            ['icon' => '⚡','title' => 'Real-Time Simulations','image' => 'Real-Time Simulations.png','description' => 'Run live simulations that reveal energy, motion, and reaction mechanics on every science topic.'],
            ['icon' => '🌐','title' => 'Augmented Reality Learning','image' => 'Agumented reality Learning.png','description' => 'Anchor dynamic experiments to the physical world with spatial overlays and immersive guidance.'],
        ] as $feature)
            <article class="group snap-center w-[18rem] h-[24.5rem] flex-shrink-0 overflow-hidden rounded-[2rem] border border-white/[0.08] bg-white/[0.02] shadow-md transition duration-500 hover:-translate-y-1 hover:border-indigo-500/30 hover:shadow-lg">
                <div class="relative overflow-hidden rounded-[1.8rem] bg-white/[0.01] p-3">
                    <img src="{{ asset('Images/' . $feature['image']) }}" alt="{{ $feature['title'] }}" class="h-36 w-full rounded-[1rem] object-cover transition duration-700 group-hover:scale-105" />
                </div>
                <div class="flex h-full flex-col justify-between p-6">
                    <div>
                        <div class="inline-flex items-center justify-center rounded-2xl bg-indigo-500/10 border border-indigo-500/20 px-3.5 py-1.5 text-indigo-400">{{ $feature['icon'] }}</div>
                        <h3 class="mt-4 text-xl font-bold text-white">{{ $feature['title'] }}</h3>
                        <p class="mt-3 text-slate-400 text-xs sm:text-sm leading-relaxed">{{ $feature['description'] }}</p>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>

<!-- Subject Domains Panel -->
<section id="subjects" class="mt-16 reveal">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between mb-8">
        <div>
            <p class="text-sm uppercase tracking-[0.3em] text-indigo-400">Explore Subjects</p>
            <h2 class="text-3xl font-semibold text-white">Core Science Domains for Immersive Study</h2>
        </div>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-5">
        @foreach([
            ['name' => 'Physics','image' => 'Physics.png','description' => 'Explore motion, force, and energy through AR-driven labs and interactive science simulations.'],
            ['name' => 'Chemistry','image' => 'chemistry.png','description' => 'Visualize atoms, reactions, and molecular structure with immersive chemical models and experiments.'],
            ['name' => 'Biology','image' => 'biology.png','description' => 'Discover anatomy, cells, and human systems with dynamic biology pathways and 3D visualizations.'],
            ['name' => 'Astronomy','image' => 'astronomy.png','description' => 'Navigate planets, galaxies, and cosmic systems with universe-scale AR journeys and stellar content.'],
            ['name' => 'Mathematics','image' => 'maths.png','description' => 'Master formulas, geometry, and calculation logic with spatial math concepts and precision tools.'],
        ] as $subject)
            @php $subjectSlug = strtolower($subject['name']); @endphp
            <div onclick="window.location.href='{{ route('subjects.show', $subjectSlug) }}'" class="group overflow-hidden rounded-[2rem] border border-white/[0.08] bg-white/[0.02] shadow-sm hover:shadow-md transition duration-500 hover:-translate-y-1 cursor-pointer subject-card-{{ $subjectSlug }} tilt-card">
                <div class="rounded-[1.8rem] bg-white/[0.01] p-6 h-full flex flex-col justify-between transition duration-500">
                    <div>
                        <div class="relative overflow-hidden rounded-[1.6rem] bg-white/[0.02] border border-white/[0.04] p-3">
                            <img src="{{ asset('Images/' . $subject['image']) }}" alt="{{ $subject['name'] }}" class="h-32 w-full object-cover rounded-xl transition duration-700 group-hover:scale-105" />
                        </div>
                        <div class="mt-6 space-y-3">
                            <h3 class="text-xl font-bold text-white group-hover:text-indigo-400 transition">{{ $subject['name'] }}</h3>
                            <p class="text-xs text-slate-400 leading-relaxed">{{ $subject['description'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

<!-- About Section -->
<section id="about" class="reveal">
    <div class="rounded-[2.5rem] border border-white/[0.08] bg-white/[0.02] p-6 sm:p-10 shadow-sm">
        <div class="grid gap-10 lg:grid-cols-[1.1fr_0.9fr] items-center">
            <div class="space-y-6">
                <p class="text-sm uppercase tracking-[0.3em] text-indigo-400">About HPM AR Studio</p>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-white leading-tight">A Premium Immersive Classroom for Future-Ready Learning</h2>
                <p class="text-slate-400 leading-relaxed text-sm sm:text-base">
                    HPM AR Studio integrates high-fidelity holographic lesson logs, direct hands-on virtual laboratory exercises, and personalized dashboards to establish an ultimate conceptual ecosystem for active learners.
                </p>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="panel-card bg-white/[0.02] border border-white/[0.06] p-5">
                        <h3 class="text-base font-bold text-white">Advanced AR Tools</h3>
                        <p class="mt-2 text-xs text-slate-400">Launch 3D assets, dynamic animations, and coordinate systems at the physical desktop.</p>
                    </div>
                    <div class="panel-card bg-white/[0.02] border border-white/[0.06] p-5">
                        <h3 class="text-base font-bold text-white">Smart Course Analytics</h3>
                        <p class="mt-2 text-xs text-slate-400">Evaluate lesson checkpoints, quizzes attempted, and achievements portfolios.</p>
                    </div>
                </div>
            </div>
            
            <div class="rounded-[2rem] bg-white/[0.02] border border-white/[0.08] p-6 sm:p-8 shadow-md backdrop-blur-xl">
                <h3 class="text-xl font-bold text-white">Simplified Workflow</h3>
                <div class="mt-6 space-y-4">
                    <div class="rounded-2xl border border-white/[0.06] bg-white/[0.02] p-5">
                        <p class="text-[10px] uppercase tracking-[0.25em] text-indigo-400 font-bold">1. Select Subject</p>
                        <p class="mt-1.5 text-xs text-slate-400">Pick any physics, chemistry, biology, or astronomy module.</p>
                    </div>
                    <div class="rounded-2xl border border-white/[0.06] bg-white/[0.02] p-5">
                        <p class="text-[10px] uppercase tracking-[0.25em] text-indigo-400 font-bold">2. Run Dynamic Labs</p>
                        <p class="mt-1.5 text-xs text-slate-400">Animate particles, refract lasers, and verify laws safely.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form Section -->
<section id="contact" class="mt-16 rounded-[2.5rem] border border-white/[0.08] bg-white/[0.02] p-6 sm:p-10 shadow-lg reveal">
    <div class="grid gap-10 lg:grid-cols-2 items-center">
        <div class="space-y-4">
            <p class="text-sm uppercase tracking-[0.3em] text-indigo-400">Get in Touch</p>
            <h2 class="text-3xl font-extrabold text-white">Connect with the HPM AR Studio Team</h2>
            <p class="text-slate-400 text-sm leading-relaxed">Have questions about specific AR integrations, database syllabus tracking, or custom curriculum expansion? Drop us a line and we’ll reply shortly.</p>
        </div>
        <form id="contact-form-home" action="{{ route('contact.store') }}" method="POST" class="space-y-4">
            @csrf
            <input name="name" type="text" placeholder="Full name" class="input-glass w-full" required />
            <input name="email" type="email" placeholder="Email address" class="input-glass w-full" required />
            <textarea name="message" rows="5" placeholder="Your message" class="input-glass w-full" required></textarea>
            <button type="submit" class="button-primary cursor-pointer w-full py-3">Send Message</button>
        </form>
    </div>
</section>

<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>
<script type="text/javascript">
    // 1. EmailJS Contact Handler
    (function() {
        emailjs.init({
          publicKey: "wN5w_FqHbP-2MyyYn",
        });
    })();

    document.getElementById('contact-form-home').addEventListener('submit', function(event) {
        event.preventDefault();
        
        const form = this;
        const button = form.querySelector('button[type="submit"]');
        const originalText = button.innerHTML;
        
        button.disabled = true;
        button.innerHTML = `
            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Sending...
        `;
        
        const existingAlert = form.querySelector('.form-alert');
        if (existingAlert) {
            existingAlert.remove();
        }
        
        emailjs.sendForm('VijayHarsha@27', 'template_nbam68f', form)
            .then(function() {
                button.innerHTML = originalText;
                button.disabled = false;
                
                const alertDiv = document.createElement('div');
                alertDiv.className = 'form-alert mt-4 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 p-4 text-emerald-400 text-sm shadow-md animate-fade-up';
                alertDiv.innerHTML = 'Thank you! Your message has been sent successfully.';
                form.prepend(alertDiv);
                
                form.reset();
            }, function(error) {
                button.innerHTML = originalText;
                button.disabled = false;
                
                const alertDiv = document.createElement('div');
                alertDiv.className = 'form-alert mt-4 rounded-2xl border border-rose-500/30 bg-rose-500/10 p-4 text-rose-700 text-sm shadow-md animate-fade-up';
                alertDiv.innerHTML = 'Error: ' + (error.text || error.message || 'Failed to send.');
                form.prepend(alertDiv);
            });
    });

    document.addEventListener('DOMContentLoaded', () => {
        // A. Interactive Mouse Spotlight Aura
        const hero = document.getElementById('home');
        const glowSpot = document.getElementById('hero-glow-spot');
        
        if (hero && glowSpot) {
            hero.addEventListener('mousemove', (e) => {
                const rect = hero.getBoundingClientRect();
                const x = e.clientX - rect.left - 250;
                const y = e.clientY - rect.top - 250;
                
                glowSpot.style.left = `${x}px`;
                glowSpot.style.top = `${y}px`;
                glowSpot.style.opacity = '1';
            });
            
            hero.addEventListener('mouseleave', () => {
                glowSpot.style.opacity = '0';
            });
        }

        // B. Interactive Floating Cyber Particles Backdrop
        const canvas = document.getElementById('particles-canvas');
        if (canvas && hero) {
            const ctx = canvas.getContext('2d');
            let width = (canvas.width = hero.offsetWidth);
            let height = (canvas.height = hero.offsetHeight);

            window.addEventListener('resize', () => {
                if (canvas && hero) {
                    width = canvas.width = hero.offsetWidth;
                    height = canvas.height = hero.offsetHeight;
                }
            });

            const particles = [];
            for (let i = 0; i < 45; i++) {
                particles.push({
                    x: Math.random() * width,
                    y: Math.random() * height,
                    r: Math.random() * 2 + 1,
                    vx: (Math.random() - 0.5) * 0.4,
                    vy: -Math.random() * 0.6 - 0.2,
                    alpha: Math.random() * 0.5 + 0.3,
                });
            }

            let mouseX = 0, mouseY = 0, isHover = false;
            hero.addEventListener('mousemove', (e) => {
                const rect = hero.getBoundingClientRect();
                mouseX = e.clientX - rect.left;
                mouseY = e.clientY - rect.top;
                isHover = true;
            });
            hero.addEventListener('mouseleave', () => {
                isHover = false;
            });

            function animateParticles() {
                if (!canvas) return;
                ctx.clearRect(0, 0, width, height);
                particles.forEach((p) => {
                    p.x += p.vx;
                    p.y += p.vy;

                    if (isHover) {
                        const dx = p.x - mouseX;
                        const dy = p.y - mouseY;
                        const dist = Math.sqrt(dx * dx + dy * dy);
                        if (dist < 150) {
                            const force = (150 - dist) / 150;
                            p.x += (dx / dist) * force * 2;
                            p.y += (dy / dist) * force * 2;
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
                    ctx.fillStyle = `rgba(99, 102, 241, ${p.alpha})`;
                    ctx.fill();
                });
                requestAnimationFrame(animateParticles);
            }
            animateParticles();
        }

        // C. Card 3D Perspective Tilt on Hover
        const tiltCards = document.querySelectorAll('.tilt-card');
        tiltCards.forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left - rect.width / 2;
                const y = e.clientY - rect.top - rect.height / 2;
                
                const rX = -(y / (rect.height / 2)) * 8;
                const rY = (x / (rect.width / 2)) * 8;
                
                card.style.transform = `perspective(1000px) rotateX(${rX}deg) rotateY(${rY}deg) translateY(-4px)`;
                card.style.borderColor = 'rgba(99, 102, 241, 0.3)';
                card.style.boxShadow = '0 20px 40px rgba(99, 102, 241, 0.08)';
            });
            
            card.addEventListener('mouseleave', () => {
                card.style.transform = '';
                card.style.borderColor = '';
                card.style.boxShadow = '';
            });
        });

        // D. Scroll Reveal Intersection Observer
        const revealElements = document.querySelectorAll('.reveal');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        revealElements.forEach(el => {
            observer.observe(el);
        });
    });
</script>
@endsection
