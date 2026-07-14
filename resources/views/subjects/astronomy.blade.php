@extends('layouts.app')

@section('content')
<section class="rounded-[1.6rem] border border-blue-100 bg-white/70 p-8 shadow-md shadow-blue-200/10 interactive-hologram-card theme-astronomy">
    <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between relative z-10">
        <div class="max-w-2xl">
            <p class="text-sm uppercase tracking-[0.3em] text-violet-600 font-bold">Astronomy</p>
            <h1 class="text-4xl font-black text-blue-950 mt-2">Explore the Cosmos with AR</h1>
            <p class="mt-4 text-slate-600">Navigate planets, stars, and galaxies with immersive AR journeys and space-scale simulations.</p>
            <div class="mt-4 inline-flex items-center gap-4">
                <span class="rounded-full bg-blue-50/50 border border-blue-100/50 px-3.5 py-1 text-sm text-blue-700 font-bold">12 Lessons</span>
            </div>
        </div>
        <div class="hidden lg:block w-96 hologram-float">
            <img src="{{ asset('Images/astronomy.png') }}" alt="Astronomy" class="rounded-[1.2rem] object-cover w-full shadow-md" />
        </div>
    </div>
</section>

<section id="lessons" class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
    @php
        $lessons = [
            ['title' => 'Solar System Exploration ☀️','desc' => 'Tour planets and their orbits with scaled AR models.'],
            ['title' => 'Structure of the Sun 🔥','desc' => 'Inspect solar layers, fusion core, and active regions.'],
            ['title' => 'Moon Phases Simulation 🌙','desc' => 'Visualize lunar phases and orbital mechanics.'],
            ['title' => 'Earth’s Rotation and Revolution 🌍','desc' => 'Simulate seasons, day/night cycles and axial tilt.'],
            ['title' => 'Constellations and Star Patterns ⭐','desc' => 'Map constellations and their mythological backgrounds.'],
            ['title' => 'Black Hole Visualization 🕳️','desc' => 'Explore event horizons, accretion discs and spacetime effects.'],
            ['title' => 'Galaxy Structure Exploration 🌌','desc' => 'Study spiral vs elliptical galaxies with 3D structure models.'],
            ['title' => 'Space Shuttle and Rocket Systems 🚀','desc' => 'Inspect launch systems, stages, and orbital insertion.'],
            ['title' => 'International Space Station (ISS) 🛰️','desc' => 'Tour the ISS modules and experiment setups in AR.'],
            ['title' => 'Asteroids and Comets ☄️','desc' => 'Analyze trajectories and composition with interactive tools.'],
            ['title' => 'Exoplanets and Habitable Worlds 🌎','desc' => 'Explore methods to detect exoplanets and habitability factors.'],
            ['title' => 'Life Cycle of Stars ✨','desc' => 'Follow stellar evolution from protostar to supernova.' ],
        ];
    @endphp

    @foreach($lessons as $lesson)
        <div class="group block rounded-2xl border border-blue-100 bg-white/95 p-6 transition hover:shadow-md hover:shadow-blue-200/20 hover:border-blue-400/50 hover:-translate-y-0.5 tilt-card">
            <a href="{{ route('subjects.lessons.show', ['subject' => 'astronomy', 'index' => $loop->iteration]) }}" class="block">
                <h3 class="lesson-card-title group-hover:text-indigo-600 transition">{{ $lesson['title'] }}</h3>
                <p class="lesson-card-desc">{{ $lesson['desc'] }}</p>
            </a>
        </div>
    @endforeach
</section>
@endsection
