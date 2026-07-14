@extends('layouts.app')

@section('content')
<div class="relative overflow-hidden">
    <!-- Ambient Neon Glowing Spheres -->
    <div class="absolute -left-16 -top-16 h-96 w-96 rounded-full bg-cyan-500/10 blur-3xl pointer-events-none"></div>
    <div class="absolute -right-16 -bottom-16 h-96 w-96 rounded-full bg-violet-500/10 blur-3xl pointer-events-none"></div>

    <div class="grid gap-10 lg:grid-cols-[1.1fr_0.9fr] items-stretch relative z-10">
        <!-- Form Section -->
        <div class="form-card animate-fade-up">
            <div class="mb-10 space-y-4">
                <span class="glass-badge">
                    Reset Password
                </span>
                <h1 class="text-4xl font-bold tracking-tight text-white sm:text-5xl mt-2">Recover your AR Studio access</h1>
                <p class="text-slate-300 text-base leading-relaxed">Enter your email address and we’ll send a secure reset link for your account.</p>
            </div>

            @if(session('success'))
                <div class="mb-6 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 p-4 text-emerald-300 text-sm shadow-md">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-8">
                @csrf
                <div class="space-y-3">
                    <label class="block text-sm font-semibold tracking-wide text-slate-300">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required 
                           placeholder="yourname@example.com"
                           class="input-glass" />
                    @error('email')<p class="text-sm text-rose-400 font-medium">{{ $message }}</p>@enderror
                </div>
                
                <button type="submit" class="button-primary w-full py-4.5 text-base font-bold shadow-[0_20px_50px_-25px_rgba(6,182,212,0.5)] cursor-pointer">
                    Send Reset Link
                </button>
            </form>

            <div class="mt-8 pt-8 border-t border-white/5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <p class="text-sm text-slate-400 font-medium">Remembered your password?</p>
                <a href="{{ route('login') }}" class="button-secondary inline-flex items-center gap-2 py-3 px-6 cursor-pointer">
                    Sign in here
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Visual Showcase Column -->
        <div class="hidden rounded-[2.5rem] border border-white/10 bg-slate-950/40 p-8 shadow-2xl lg:flex flex-col justify-between items-stretch">
            <div class="rounded-[2rem] bg-gradient-to-br from-cyan-500/10 via-violet-500/5 to-slate-950/90 p-8 border border-white/5">
                <h2 class="text-2xl font-bold text-white tracking-wide">Secure Access</h2>
                <p class="mt-3 text-slate-300 leading-relaxed text-sm">Reset your credentials quickly and return to immersive science learning without interruption.</p>
            </div>
            <div class="relative overflow-hidden rounded-[2rem] flex-grow mt-6 min-h-[300px]">
                <img src="{{ asset('Images/AI-Powered Exploration.png') }}" alt="Password recovery" class="absolute inset-0 h-full w-full object-cover shadow-xl transition duration-700 hover:scale-[1.04]" />
            </div>
        </div>
    </div>
</div>
@endsection

