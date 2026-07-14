@extends('layouts.app')

@section('content')
<section class="glass-card p-8">
    <div class="space-y-6">
        <span class="text-sm uppercase tracking-[0.3em] text-cyan-300">Quiz Arena</span>
        <h1 class="text-4xl font-semibold text-white">Level up with curated challenge rounds</h1>
        <p class="max-w-2xl text-slate-300">Jump into fast-paced quizzes across Biology, Physics, Chemistry, Astronomy, and Mathematics. Track your progress, reinforce key concepts, and stay ahead with immersive study practice.</p>
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
            <a href="{{ route('courses.index') }}" class="button-primary">Browse course quizzes</a>
            <span class="rounded-full border border-cyan-400/20 bg-white/5 px-4 py-3 text-sm text-slate-300">Coming soon: live challenge rooms and streak rewards.</span>
        </div>
    </div>
</section>
@endsection
