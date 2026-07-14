@extends('layouts.app')

@section('content')
<section class="rounded-[1.6rem] border border-blue-100 bg-white/70 p-8 shadow-md shadow-blue-200/10 interactive-hologram-card theme-biology">
    <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between relative z-10">
        <div class="max-w-2xl">
            <p class="text-sm uppercase tracking-[0.3em] text-emerald-600 font-bold">Biology</p>
            <h1 class="text-4xl font-black text-blue-950 mt-2">Immersive Biology Learning Experience</h1>
            <p class="mt-4 text-slate-600">Discover the wonders of human anatomy, plant biology, cellular structures, and life processes through interactive 3D models and real-time Augmented Reality exploration.</p>
            <div class="mt-4 inline-flex items-center gap-4">
                <span class="rounded-full bg-blue-50/50 border border-blue-100/50 px-3.5 py-1 text-sm text-blue-700 font-bold">12 Lessons</span>
            </div>
            <p class="mt-4 text-slate-500 text-sm">Experience highly detailed biological systems with engaging visual simulations and immersive educational content.</p>
        </div>
        <div class="hidden lg:block w-96 hologram-float">
            <img src="{{ asset('Images/biology.png') }}" alt="Biology" class="rounded-[1.2rem] object-cover w-full shadow-md" />
        </div>
    </div>
</section>

<section id="lessons" class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
    @php
        $lessons = [
            ['title' => 'Human Heart Anatomy ❤️','desc' => 'Explore chambers, valves, and blood flow with detailed 3D overlays.'],
            ['title' => 'Human Digestive System 🍽️','desc' => 'Trace digestion from mouth to intestines with interactive simulations.'],
            ['title' => 'Human Respiratory System 🫁','desc' => 'Visualize lungs, airflow, and gas exchange in real time.'],
            ['title' => 'Human Brain Structure 🧠','desc' => 'Inspect lobes, neural pathways, and functional areas with 3D models.'],
            ['title' => 'Human Skeletal System 🦴','desc' => 'Examine bones, joints, and movement mechanics with part-by-part views.'],
            ['title' => 'Human Nervous System ⚡','desc' => 'Follow neural signals and synaptic interactions with animated diagrams.'],
            ['title' => 'Photosynthesis Process 🌿','desc' => 'Animate chloroplast function and energy conversion in plant cells.'],
            ['title' => 'Plant Cell Structure 🔬','desc' => 'Zoom into organelles and cellular architecture with labeled overlays.'],
            ['title' => 'Animal Cell Structure 🧫','desc' => 'Compare animal cells to plant cells with interactive highlights.'],
            ['title' => 'Parts of a Flower 🌸','desc' => 'Explore anatomy of flowers and pollination mechanisms with 3D models.'],
            ['title' => 'Seed Germination Process 🌱','desc' => 'Watch germination stages with time-lapse AR visualizations.'],
            ['title' => 'DNA Double Helix Structure 🧬','desc' => 'Rotate and dissect the DNA helix to study base pairing and structure.'],
        ];
    @endphp

    @foreach($lessons as $lesson)
        <div class="group block rounded-2xl border border-blue-100 bg-white/95 p-6 transition hover:shadow-md hover:shadow-blue-200/20 hover:border-blue-400/50 hover:-translate-y-0.5 tilt-card">
            <a href="{{ route('subjects.lessons.show', ['subject' => 'biology', 'index' => $loop->iteration]) }}" class="block">
                <h3 class="lesson-card-title group-hover:text-indigo-600 transition">{{ $lesson['title'] }}</h3>
                <p class="lesson-card-desc">{{ $lesson['desc'] }}</p>
            </a>
        </div>
    @endforeach
</section>
@endsection
