@extends('layouts.app')

@section('content')
<div class="relative overflow-hidden rounded-[2rem] border border-white/10 bg-[#060b17]/80 p-8 shadow-[0_40px_100px_-40px_rgba(58,183,255,0.35)]">
    <!-- Neon back-glowing ambient spheres -->
    <div class="absolute left-1/3 top-0 h-64 w-64 -translate-x-1/2 rounded-full bg-cyan-500/10 blur-3xl pointer-events-none"></div>
    <div class="absolute right-12 bottom-12 h-72 w-72 rounded-full bg-violet-500/10 blur-3xl pointer-events-none"></div>

    <div class="relative grid gap-10 lg:grid-cols-[0.9fr_1.1fr] lg:items-stretch">
        <!-- Left Side: Immersive Connect Showcase -->
        <div class="flex flex-col justify-between space-y-8 rounded-[1.8rem] bg-slate-950/40 p-8 border border-white/5 shadow-inner">
            <div class="space-y-6">
                <span class="inline-flex items-center gap-2 rounded-full border border-cyan-400/20 bg-white/5 px-4 py-2 text-xs uppercase tracking-[0.3em] text-cyan-300 backdrop-blur-xl">
                    Get in touch
                </span>
                <h1 class="text-4xl font-semibold tracking-tight text-white sm:text-5xl">Connect with HPM AR Studio</h1>
                <p class="text-slate-300 leading-relaxed text-base">
                    Have questions about spatial learning models, curriculum partnerships, or customized AR features? Our immersive education team is here to assist you.
                </p>
            </div>

            <!-- Glowing Cybernetic Information Cards -->
            <div class="space-y-4">
                <div class="flex items-center gap-4 rounded-2xl border border-white/10 bg-white/5 p-4 transition duration-300 hover:border-cyan-400/30 hover:bg-white/10">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-r from-cyan-500/20 to-violet-500/20 text-cyan-300 shadow-md">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-[0.2em] text-cyan-300">Email us</p>
                        <p class="mt-1 text-white font-medium text-sm">support@hpmarstudio.com</p>
                    </div>
                </div>

                <div class="flex items-center gap-4 rounded-2xl border border-white/10 bg-white/5 p-4 transition duration-300 hover:border-violet-400/30 hover:bg-white/10">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-r from-violet-500/20 to-fuchsia-500/20 text-violet-300 shadow-md">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-[0.2em] text-violet-300">Response time</p>
                        <p class="mt-1 text-white font-medium text-sm">Within 24 Hours</p>
                    </div>
                </div>

                <div class="flex items-center gap-4 rounded-2xl border border-white/10 bg-white/5 p-4 transition duration-300 hover:border-fuchsia-400/30 hover:bg-white/10">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-r from-fuchsia-500/20 to-cyan-500/20 text-fuchsia-300 shadow-md">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-[0.2em] text-fuchsia-300">Studio location</p>
                        <p class="mt-1 text-white font-medium text-sm">Holographic Space, Digital Hub</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side: Glowing Glassmorphic Form -->
        <div class="form-card flex flex-col justify-center animate-fade-up">
            <h2 class="text-3xl font-bold text-white tracking-wide">Send a Secure Message</h2>
            <p class="mt-3 text-slate-300 text-sm">Fill out the fields below to initiate spatial collaboration with our studio.</p>

            @if(session('success'))
                <div class="mt-6 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 p-4 text-emerald-300 text-sm shadow-md">
                    {{ session('success') }}
                </div>
            @endif

            <form id="contact-form" method="POST" action="{{ route('contact.store') }}" class="mt-8 space-y-8">
                @csrf
                <div class="space-y-3">
                    <label class="text-sm font-semibold tracking-wide text-slate-300">Full Name</label>
                    <input type="text" name="name" placeholder="Your full name" 
                           class="input-glass" 
                           required />
                </div>

                <div class="space-y-3">
                    <label class="text-sm font-semibold tracking-wide text-slate-300">Email Address</label>
                    <input type="email" name="email" placeholder="example@email.com" 
                           class="input-glass" 
                           required />
                </div>

                <div class="space-y-3">
                    <label class="text-sm font-semibold tracking-wide text-slate-300">Your Message</label>
                    <textarea name="message" rows="5" placeholder="Describe your inquiry or study goals..." 
                              class="input-glass resize-none min-h-[140px]" 
                              required></textarea>
                </div>

                <button class="button-primary w-full py-4.5 text-base font-bold shadow-[0_20px_50px_-25px_rgba(6,182,212,0.5)] cursor-pointer" type="submit">
                    Send Message
                </button>
            </form>
        </div>
    </div>
</div>

<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>
<script type="text/javascript">
    (function() {
        emailjs.init({
          publicKey: "wN5w_FqHbP-2MyyYn",
        });
    })();

    document.getElementById('contact-form').addEventListener('submit', function(event) {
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
            Sending Message...
        `;
        
        // Remove any existing success or error messages
        const existingAlert = form.querySelector('.form-alert');
        if (existingAlert) {
            existingAlert.remove();
        }
        
        emailjs.sendForm('VijayHarsha@27', 'template_nbam68f', form)
            .then(function() {
                button.innerHTML = originalText;
                button.disabled = false;
                
                // Show gorgeous success alert inside card
                const alertDiv = document.createElement('div');
                alertDiv.className = 'form-alert mt-6 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 p-4 text-emerald-300 text-sm shadow-md animate-fade-up';
                alertDiv.innerHTML = 'Thank you! Your message has been sent successfully. We will get back to you soon.';
                form.prepend(alertDiv);
                
                // Reset form fields
                form.reset();
            }, function(error) {
                button.innerHTML = originalText;
                button.disabled = false;
                
                // Show gorgeous error alert
                const alertDiv = document.createElement('div');
                alertDiv.className = 'form-alert mt-6 rounded-2xl border border-rose-500/30 bg-rose-500/10 p-4 text-rose-300 text-sm shadow-md animate-fade-up';
                alertDiv.innerHTML = 'Failed to send message: ' + (error.text || error.message || 'Unknown error') + '. Please try again.';
                form.prepend(alertDiv);
            });
    });
</script>
@endsection

