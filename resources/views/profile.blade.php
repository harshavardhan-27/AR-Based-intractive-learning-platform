@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-3xl rounded-[1.6rem] glass-card p-8 flex flex-col items-center text-center space-y-6">
    <!-- Profile Photo -->
    <div class="h-28 w-28 rounded-full overflow-hidden bg-white/[0.04] border-2 border-white/[0.1] flex items-center justify-center relative">
        <img id="profile-photo-img" class="global-profile-photo h-full w-full object-cover hidden" src="" alt="Avatar" />
        <span id="profile-photo-emoji" class="global-profile-emoji text-5xl">👨‍🎓</span>
    </div>
    
    <div>
        <h1 id="profile-fullname" class="text-3xl font-black text-white global-profile-fullname">Loading...</h1>
        <p id="profile-email" class="text-slate-400 mt-1">Please wait...</p>
        <span class="mt-3 inline-flex items-center gap-1.5 rounded-full border border-indigo-500/20 bg-indigo-500/10 px-3 py-1 text-xs font-bold text-indigo-400 tracking-wider">
            Student Account
        </span>
    </div>
    
    <div class="w-full border-t border-white/[0.06] pt-6 space-y-5 text-left text-sm">
        <div class="space-y-1">
            <span class="text-slate-500 font-bold uppercase tracking-wider text-[10px] block">School Name</span> 
            <p id="profile-school" class="text-slate-200 font-semibold">-</p>
        </div>
        <div class="space-y-1">
            <span class="text-slate-500 font-bold uppercase tracking-wider text-[10px] block">Class / Section</span> 
            <p id="profile-section" class="text-slate-200 font-semibold">-</p>
        </div>
        <div class="space-y-1">
            <span class="text-slate-500 font-bold uppercase tracking-wider text-[10px] block">Registration Number</span> 
            <p id="profile-reg" class="text-slate-200 font-semibold">-</p>
        </div>
        <div class="space-y-1">
            <span class="text-slate-500 font-bold uppercase tracking-wider text-[10px] block">Address</span> 
            <p id="profile-address" class="text-slate-200 font-semibold">-</p>
        </div>
        <div class="space-y-1">
            <span class="text-slate-500 font-bold uppercase tracking-wider text-[10px] block">Mobile Number</span> 
            <p id="profile-phone" class="text-slate-200 font-semibold">-</p>
        </div>
    </div>
    
    <div class="mt-6 w-full border-t border-white/[0.06] pt-6 flex justify-start">
        <a href="{{ route('dashboard') }}" style="color: #ffffff;" class="button-primary">Back to Dashboard</a>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        fetch("{{ route('api.auth.me') }}", {
            headers: {
                "X-Requested-With": "XMLHttpRequest",
                "Accept": "application/json"
            }
        })
        .then(res => {
            if (!res.ok) throw new Error('Unauthorized');
            return res.json();
        })
        .then(data => {
            document.getElementById('profile-fullname').textContent = data.name || 'Student';
            document.getElementById('profile-email').textContent = data.email || '';
            document.getElementById('profile-school').textContent = data.school_department || 'Not set';
            document.getElementById('profile-section').textContent = data.section || 'Not set';
            document.getElementById('profile-reg').textContent = data.registration_number || 'Not set';
            document.getElementById('profile-address').textContent = data.address || 'Not set';
            document.getElementById('profile-phone').textContent = data.phone_number || 'Not set';
            
            const photoImg = document.getElementById('profile-photo-img');
            const photoEmoji = document.getElementById('profile-photo-emoji');
            
            if (data.profile_photo) {
                photoImg.src = data.profile_photo;
                photoImg.classList.remove('hidden');
                photoEmoji.classList.add('hidden');
            } else {
                photoImg.classList.add('hidden');
                photoEmoji.classList.remove('hidden');
            }
        })
        .catch(err => {
            console.error('Error loading profile:', err);
            document.getElementById('profile-fullname').textContent = 'Unauthorized';
            document.getElementById('profile-email').textContent = 'Please log in to view details.';
        });
    });
</script>
@endsection
