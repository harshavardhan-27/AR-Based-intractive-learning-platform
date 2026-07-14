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
                    Welcome Back
                </span>
                <h1 class="text-4xl font-bold tracking-tight text-white sm:text-5xl mt-2">Sign in to HPM AR Studio</h1>
                <p class="text-slate-300 text-base leading-relaxed">Access immersive lessons, AI-driven exploration, and your AR learning progress.</p>
            </div>

            <form method="POST" action="{{ route('login.post') }}" autocomplete="off" class="space-y-8">
                @csrf
                <div class="space-y-3">
                    <label class="block text-sm font-semibold tracking-wide text-slate-300">Email Address</label>
                    <input type="text" name="email" id="email" required autocomplete="off" 
                           placeholder="yourname@example.com"
                           class="input-glass" />
                    @error('email')<p class="text-sm text-rose-400 font-medium">{{ $message }}</p>@enderror
                    <div id="email-error-client" class="text-sm text-rose-400 font-medium hidden mt-2 transition-all duration-300 opacity-0 scale-95"></div>
                </div>
                
                <div class="space-y-3">
                    <label class="block text-sm font-semibold tracking-wide text-slate-300">Password</label>
                    <input type="password" name="password" required autocomplete="new-password" 
                           placeholder="••••••••"
                           class="input-glass" />
                    @error('password')<p class="text-sm text-rose-400 font-medium">{{ $message }}</p>@enderror
                </div>
                
                <div class="flex items-center justify-between text-sm text-slate-400 font-medium">
                    <a href="{{ route('password.request') }}" class="text-cyan hover:text-white hover:underline transition duration-200">Forgot password?</a>
                    <span class="inline-flex items-center gap-1.5 text-slate-500">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        Secure login
                    </span>
                </div>
                
                <button type="submit" class="button-primary w-full py-4.5 text-base font-bold shadow-[0_20px_50px_-25px_rgba(6,182,212,0.5)] cursor-pointer">
                    Sign in to Studio
                </button>
            </form>

            <div class="mt-8 pt-8 border-t border-white/5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <p class="text-sm text-slate-400 font-medium">New to HPM AR Studio?</p>
                <a href="{{ route('register') }}" class="button-secondary inline-flex items-center gap-2 py-3 px-6 cursor-pointer">
                    Create an account
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Visual Showcase Column -->
        <div class="hidden rounded-[2.5rem] border border-white/10 bg-slate-950/40 p-8 shadow-2xl lg:flex flex-col justify-between items-stretch">
            <div class="rounded-[2rem] bg-gradient-to-br from-cyan-500/10 via-violet-500/5 to-slate-950/90 p-8 border border-white/5">
                <h2 class="text-2xl font-bold text-white tracking-wide">Immersive AR Entry</h2>
                <p class="mt-3 text-slate-300 leading-relaxed text-sm">Step into a premium onboarding space with futuristic visuals, holographic motion, and responsive access control.</p>
            </div>
            <div class="relative overflow-hidden rounded-[2rem] flex-grow mt-6 min-h-[300px]">
                <img src="{{ asset('Images/Immersive AR Entry.png') }}" alt="Immersive AR Entry" class="absolute inset-0 h-full w-full object-cover shadow-xl transition duration-700 hover:scale-[1.04]" />
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Clear all auth/session data on login page load
    localStorage.clear();
    sessionStorage.clear();

    const emailInput = document.getElementById('email');
    const form = emailInput ? emailInput.closest('form') : null;
    const clientError = document.getElementById('email-error-client');

    if (!emailInput || !form || !clientError) return;

    function validateEmailInput() {
        const val = emailInput.value.trim();
        const isNumericOnly = /^\d+$/.test(val);

        if (isNumericOnly && val !== '') {
            clientError.textContent = 'Email/Username consisting of only numbers is invalid.';
            clientError.classList.remove('hidden');
            setTimeout(() => {
                clientError.classList.remove('opacity-0', 'scale-95');
                clientError.classList.add('opacity-100', 'scale-100');
            }, 10);
            emailInput.classList.add('border-rose-500', 'shadow-[0_0_15px_rgba(244,63,94,0.4)]');
            emailInput.classList.remove('border-white/10');
            return false;
        } else {
            clientError.classList.remove('opacity-100', 'scale-100');
            clientError.classList.add('opacity-0', 'scale-95');
            // Remove border warning styles
            emailInput.classList.remove('border-rose-500', 'shadow-[0_0_15px_rgba(244,63,94,0.4)]');
            return true;
        }
    }

    emailInput.addEventListener('input', validateEmailInput);
    emailInput.addEventListener('blur', validateEmailInput);

    form.addEventListener('submit', function(e) {
        if (!validateEmailInput()) {
            e.preventDefault();
            emailInput.classList.add('animate-shake');
            setTimeout(() => {
                emailInput.classList.remove('animate-shake');
            }, 400);
        }
    });
});
</script>
@endsection

