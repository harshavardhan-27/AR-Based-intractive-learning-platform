@extends('layouts.app')

@section('content')
<section class="rounded-[1.6rem] border border-blue-100 bg-white/70 p-8 shadow-md shadow-blue-200/10 interactive-hologram-card theme-chemistry">
    <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between relative z-10">
        <div class="max-w-2xl">
            <p class="text-sm uppercase tracking-[0.3em] text-amber-600 font-bold">Chemistry</p>
            <h1 class="text-4xl font-black text-blue-950 mt-2">Interactive Chemistry AR Lessons</h1>
            <p class="mt-4 text-slate-600">Visualize atoms, molecules, and reactions with immersive AR models and guided lab simulations.</p>
            <div class="mt-4 inline-flex items-center gap-4">
                <span class="rounded-full bg-blue-50/50 border border-blue-100/50 px-3.5 py-1 text-sm text-blue-700 font-bold">12 Lessons</span>
            </div>
        </div>
        <div class="hidden lg:block w-96 hologram-float">
            <img src="{{ asset('Images/chemistry.png') }}" alt="Chemistry" class="rounded-[1.2rem] object-cover w-full shadow-md" />
        </div>
    </div>
</section>

<section id="lessons" class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
    @php
        $lessons = [
            ['title' => 'Atomic Structure Visualization ⚛️','desc' => 'Inspect protons, neutrons and electron shells in 3D.'],
            ['title' => 'Periodic Table Interactive AR 🧪','desc' => 'Explore element properties and relationships visually.'],
            ['title' => 'Chemical Bonding Simulation 🔗','desc' => 'Animate ionic and covalent bonds with interactive models.'],
            ['title' => 'Molecule Structure Explorer 🧬','desc' => 'Rotate and dissect molecular geometry in AR.'],
            ['title' => 'Acids and Bases Reactions 🧫','desc' => 'Visual lab for titration and pH dynamics.'],
            ['title' => 'States of Matter Demonstration ❄️','desc' => 'See phase changes with energy overlays and particle motion.'],
            ['title' => 'Electrolysis Process ⚡','desc' => 'Simulate electrolysis with visual electrodes and ions.'],
            ['title' => 'Chemical Reaction Laboratory 🧪','desc' => 'Run controlled reaction simulations with step-by-step guidance.'],
            ['title' => 'Carbon and Its Compounds 🖤','desc' => 'Explore organic structures and bonding patterns.'],
            ['title' => 'Crystal Structure Visualization 💎','desc' => 'Inspect lattice arrangements and symmetry in 3D.'],
            ['title' => 'Water Purification Process 💧','desc' => 'Trace filtration and purification steps with models.'],
            ['title' => 'DNA & Biochemical Molecules 🧬','desc' => 'Study biomolecules and their interactions in context.' ],
        ];
    @endphp

    @foreach($lessons as $lesson)
        <div class="group block rounded-2xl border border-blue-100 bg-white/95 p-6 transition hover:shadow-md hover:shadow-blue-200/20 hover:border-blue-400/50 hover:-translate-y-0.5 tilt-card">
            <a href="{{ route('subjects.lessons.show', ['subject' => 'chemistry', 'index' => $loop->iteration]) }}" class="block">
                <h3 class="lesson-card-title group-hover:text-indigo-600 transition">{{ $lesson['title'] }}</h3>
                <p class="lesson-card-desc">{{ $lesson['desc'] }}</p>
            </a>
        </div>
    @endforeach
</section>
@endsection
