@extends('layouts.app')

@section('content')
<section class="rounded-[1.6rem] border border-white/10 bg-[#071026]/80 p-8 shadow-glow">
    <h1 class="text-2xl font-semibold text-white">Settings</h1>
    <p class="mt-3 text-slate-300">Manage your profile, preferences, and account settings.</p>

    <div class="mt-6 grid gap-4 sm:grid-cols-2">
        <div class="panel-card">
            <h3 class="text-lg font-semibold text-white">Profile</h3>
            <p class="mt-2 text-slate-300">Update your display name, avatar, and basic information.</p>
        </div>
        <div class="panel-card">
            <h3 class="text-lg font-semibold text-white">Preferences</h3>
            <p class="mt-2 text-slate-300">Toggle UI preferences and notification settings.</p>
        </div>
    </div>
</section>
@endsection
