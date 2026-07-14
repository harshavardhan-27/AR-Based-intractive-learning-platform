@extends('layouts.app')

@section('content')
<section class="rounded-[1.6rem] border border-blue-100 bg-white/70 p-8 shadow-md shadow-blue-200/10 interactive-hologram-card theme-mathematics">
    <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between relative z-10">
        <div class="max-w-2xl">
            <p class="text-sm uppercase tracking-[0.3em] text-sky-600 font-bold">Mathematics</p>
            <h1 class="text-4xl font-black text-blue-950 mt-2">Mathematics AR Visualization</h1>
            <p class="mt-4 text-slate-600">Master geometry, calculus, and algebra with spatial visualizations and interactive problem-solving tools.</p>
            <div class="mt-4 inline-flex items-center gap-4">
                <span class="rounded-full bg-blue-50/50 border border-blue-100/50 px-3.5 py-1 text-sm text-blue-700 font-bold">12 Lessons</span>
            </div>
        </div>
        <div class="hidden lg:block w-96 hologram-float">
            <img src="{{ asset('Images/maths.png') }}" alt="Mathematics" class="rounded-[1.2rem] object-cover w-full shadow-md" />
        </div>
    </div>
</section>

<section id="lessons" class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
    @php
        $lessons = [
            ['title' => 'Geometry Visualization 📐','desc' => 'Explore shapes, theorems and spatial reasoning with 3D models.'],
            ['title' => '3D Shapes Explorer 🔷','desc' => 'Manipulate solids, cross-sections and projections in AR.'],
            ['title' => 'Trigonometry Interactive AR 📏','desc' => 'Visualize sine, cosine and angle relationships on bodies.'],
            ['title' => 'Algebraic Equations ✖️','desc' => 'Solve equations with step-by-step interactive guides.'],
            ['title' => 'Coordinate Geometry 📊','desc' => 'Plot points and functions with spatial overlays.'],
            ['title' => 'Calculus Fundamentals 📈','desc' => 'Animate limits, derivatives and integrals for intuition.'],
            ['title' => 'Graph Plotting System 📉','desc' => 'Dynamic graphing with multiple variables and transforms.'],
            ['title' => 'Probability Simulations 🎲','desc' => 'Run experiments and visualize distributions and outcomes.'],
            ['title' => 'Statistics Visualization 📋','desc' => 'Explore datasets with AR charts and summaries.'],
            ['title' => 'Matrix Operations 🔢','desc' => 'Visualize matrix transforms and linear maps.'],
            ['title' => 'Vector Mathematics ➡️','desc' => 'Explore vectors, magnitude and directional operations.' ],
            ['title' => 'Mathematical Transformations 🔄','desc' => 'Animate transformations and symmetry in 3D.'],
        ];
    @endphp

    @foreach($lessons as $lesson)
        <div class="group block rounded-2xl border border-blue-100 bg-white/95 p-6 transition hover:shadow-md hover:shadow-blue-200/20 hover:border-blue-400/50 hover:-translate-y-0.5 tilt-card">
            <a href="{{ route('subjects.lessons.show', ['subject' => 'mathematics', 'index' => $loop->iteration]) }}" class="block">
                <h3 class="lesson-card-title group-hover:text-indigo-600 transition">{{ $lesson['title'] }}</h3>
                <p class="lesson-card-desc">{{ $lesson['desc'] }}</p>
            </a>
        </div>
    @endforeach
</section>
@endsection
