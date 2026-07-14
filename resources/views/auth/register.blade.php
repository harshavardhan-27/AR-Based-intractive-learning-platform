@extends('layouts.app')

@section('content')
<div class="relative overflow-hidden">
    <!-- Ambient Neon Glowing Spheres -->
    <div class="absolute -left-16 -top-16 h-96 w-96 rounded-full bg-violet-500/10 blur-3xl pointer-events-none"></div>
    <div class="absolute -right-16 -bottom-16 h-96 w-96 rounded-full bg-cyan-500/10 blur-3xl pointer-events-none"></div>

    <div class="grid gap-10 lg:grid-cols-[1.1fr_0.9fr] items-stretch relative z-10">
        <!-- Form Section -->
        <div class="form-card animate-fade-up">
            <div class="mb-10 space-y-4">
                <span class="glass-badge">
                    Join the Future
                </span>
                <h1 class="text-4xl font-bold tracking-tight text-white sm:text-5xl mt-2">Create your HPM AR Studio account</h1>
                <p class="text-slate-300 text-base leading-relaxed">Register now to start immersive science lessons, AR experiences, and intelligent course paths.</p>
            </div>

            <form method="POST" action="{{ route('register.post') }}" autocomplete="off" class="space-y-8">
                @csrf
                <div class="space-y-3">
                    <label class="block text-sm font-semibold tracking-wide text-slate-300">Your Name</label>
                    <input type="text" name="name" id="name" value="" required 
                           placeholder="John Doe" autocomplete="off"
                           class="input-glass" />
                    @error('name')<p class="text-sm text-rose-400 font-medium">{{ $message }}</p>@enderror
                    <div id="name-error-client" class="text-sm text-rose-400 font-medium hidden mt-2 transition-all duration-300 opacity-0 scale-95"></div>
                </div>

                <div class="space-y-3">
                    <label class="block text-sm font-semibold tracking-wide text-slate-300">Email Address</label>
                    <input type="email" name="email" value="" required 
                           placeholder="john@example.com" autocomplete="off"
                           class="input-glass" />
                    @error('email')<p class="text-sm text-rose-400 font-medium">{{ $message }}</p>@enderror
                </div>

                <div class="grid gap-6 sm:grid-cols-2">
                    <div class="space-y-3">
                        <label class="block text-sm font-semibold tracking-wide text-slate-300">Password</label>
                        <input type="password" name="password" required autocomplete="new-password"
                               placeholder="••••••••"
                               class="input-glass" />
                        @error('password')<p class="text-sm text-rose-400 font-medium">{{ $message }}</p>@enderror
                    </div>
                    <div class="space-y-3">
                        <label class="block text-sm font-semibold tracking-wide text-slate-300">Confirm Password</label>
                        <input type="password" name="password_confirmation" required autocomplete="new-password"
                               placeholder="••••••••"
                               class="input-glass" />
                    </div>
                </div>

                <button type="submit" class="button-primary w-full py-4.5 text-base font-bold shadow-[0_20px_50px_-25px_rgba(124,58,237,0.5)] cursor-pointer">
                    Create Account
                </button>
            </form>

            <div class="mt-8 pt-8 border-t border-white/5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <p class="text-sm text-slate-400 font-medium">Already have an account?</p>
                <a href="{{ route('login') }}" class="button-secondary inline-flex items-center gap-2 py-3 px-6 cursor-pointer">
                    Log in here
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14"/>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Visual Showcase Column -->
        <div class="hidden rounded-[2.5rem] border border-white/10 bg-slate-950/40 p-8 shadow-2xl lg:flex flex-col justify-between items-stretch">
            <div class="rounded-[2rem] bg-gradient-to-br from-violet-500/10 via-cyan-500/5 to-slate-950/90 p-8 border border-white/5">
                <h2 class="text-2xl font-bold text-white tracking-wide">Immersive Onboarding</h2>
                <p class="mt-3 text-slate-300 leading-relaxed text-sm">Begin your premium journey with futuristic learning tools, AR-ready paths, and smart education workflows.</p>
            </div>
            <div class="relative overflow-hidden rounded-[2rem] flex-grow mt-6 min-h-[300px]">
                <img src="{{ asset('Images/Immersive onboarding.png') }}" alt="Immersive onboarding" class="absolute inset-0 h-full w-full object-cover shadow-xl transition duration-700 hover:scale-[1.04]" />
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.getElementById('name');
    const form = nameInput ? nameInput.closest('form') : null;
    const clientError = document.getElementById('name-error-client');

    if (!nameInput || !form || !clientError) return;

    function validateNameInput() {
        const val = nameInput.value.trim();
        const isNumericOnly = /^\d+$/.test(val);

        if (isNumericOnly && val !== '') {
            clientError.textContent = 'Name consisting of only numbers is invalid.';
            clientError.classList.remove('hidden');
            setTimeout(() => {
                clientError.classList.remove('opacity-0', 'scale-95');
                clientError.classList.add('opacity-100', 'scale-100');
            }, 10);
            nameInput.classList.add('border-rose-500', 'shadow-[0_0_15px_rgba(244,63,94,0.4)]');
            nameInput.classList.remove('border-white/10');
            return false;
        } else {
            clientError.classList.remove('opacity-100', 'scale-100');
            clientError.classList.add('opacity-0', 'scale-95');
            // Remove border warning styles
            nameInput.classList.remove('border-rose-500', 'shadow-[0_0_15px_rgba(244,63,94,0.4)]');
            return true;
        }
    }

    nameInput.addEventListener('input', validateNameInput);
    nameInput.addEventListener('blur', validateNameInput);

    form.addEventListener('submit', function(e) {
        if (!validateNameInput()) {
            e.preventDefault();
            nameInput.classList.add('animate-shake');
            setTimeout(() => {
                nameInput.classList.remove('animate-shake');
            }, 400);
        }
    });
});
</script>
@endsection

