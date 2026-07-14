@extends('layouts.app')

@section('content')
<section class="rounded-[1.6rem] border border-blue-100 bg-white/70 p-8 shadow-md shadow-blue-200/10 interactive-hologram-card theme-physics">
    <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between relative z-10">
        <div class="max-w-2xl">
            <p class="text-sm uppercase tracking-[0.3em] text-blue-600 font-bold">Physics</p>
            <h1 class="text-4xl font-black text-blue-950 mt-2">Advanced Physics AR Lessons</h1>
            <p class="mt-4 text-slate-600">Dive into motion, forces, energy, and quantum basics with interactive AR simulations and real-time experimentation.</p>
            <div class="mt-4 inline-flex items-center gap-4">
                <span class="rounded-full bg-blue-50/50 border border-blue-100/50 px-3.5 py-1 text-sm text-blue-700 font-bold">12 Lessons</span>
            </div>
        </div>
        <div class="hidden lg:block w-96 hologram-float">
            <img src="{{ asset('Images/Physics.png') }}" alt="Physics" class="rounded-[1.2rem] object-cover w-full shadow-md" />
        </div>
    </div>
</section>

<section id="lessons" class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
    @php
        $lessons = [
            ['title' => 'Laws of Motion 🚗','desc' => 'Interactive scenarios demonstrating Newtonian mechanics.'],
            ['title' => 'Gravitational Force 🌍','desc' => 'Visualize gravity fields and orbital motion.'],
            ['title' => 'Electromagnetic Fields 🧲','desc' => 'Study field lines and force interactions in 3D.'],
            ['title' => 'Electric Circuit Simulation 🔌','desc' => 'Assemble circuits and observe real-time current flow.'],
            ['title' => 'Reflection and Refraction 💡','desc' => 'Trace light rays and learn optical behaviors.'],
            ['title' => 'Human Eye Visualization 👁️','desc' => 'Explore optics and anatomy of the eye with models.'],
            ['title' => 'Wave Motion 🌊','desc' => 'Animate waves and study interference and superposition.'],
            ['title' => 'Sound Propagation 🔊','desc' => 'Visualize sound waves and frequency impacts.'],
            ['title' => 'Nuclear Energy ☢️','desc' => 'Study fission/fusion processes with safe AR demonstrations.'],
            ['title' => 'Thermodynamics 🔥','desc' => 'Understand heat transfer, entropy, and energy flow.'],
            ['title' => 'Projectile Motion 🎯','desc' => 'Simulate trajectories with velocity and angle controls.'],
            ['title' => 'Quantum Physics Basics ⚛️','desc' => 'Intro to quantum ideas with approachable visualizations.' ],
        ];
    @endphp

    @foreach($lessons as $lesson)
        <div class="group block rounded-2xl border border-blue-100 bg-white/95 p-6 transition hover:shadow-md hover:shadow-blue-200/20 hover:border-blue-400/50 hover:-translate-y-0.5 tilt-card">
            <a href="{{ route('subjects.lessons.show', ['subject' => 'physics', 'index' => $loop->iteration]) }}" class="block">
                <h3 class="lesson-card-title group-hover:text-indigo-600 transition">{{ $lesson['title'] }}</h3>
                <p class="lesson-card-desc">{{ $lesson['desc'] }}</p>
            </a>
        </div>
    @endforeach
</section>
@endsection
