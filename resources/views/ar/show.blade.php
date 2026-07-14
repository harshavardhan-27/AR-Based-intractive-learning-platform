@extends('layouts.app')

@section('content')
<section class="glass-card p-8 interactive-hologram-card theme-{{ strtolower($lesson->course->subject) }}">
    <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between relative z-10">
        <div>
            <span class="inline-flex items-center rounded-full bg-cyan/10 px-3 py-1 text-xs uppercase tracking-[0.24em] text-cyan">AR Experience</span>
            <h1 class="mt-4 text-4xl font-semibold text-white">{{ $lesson->arModel?->name ?? 'AR Model' }}</h1>
            <p class="mt-4 max-w-2xl text-slate-300">{{ $lesson->arModel?->description ?? 'Interact with the augmented reality placeholder and visualize core concepts in science.' }}</p>
        </div>
        <div class="flex items-center gap-3">
            @if($lesson->exists)
                <a href="{{ route('courses.show', $lesson->course) }}" style="color: #ffffff;" class="button-course button-course-{{ strtolower($lesson->course->subject) }} text-white border-none">Back to Course</a>
                <a href="{{ route('lesson.show', ['course' => $lesson->course->slug, 'lesson' => $lesson->slug]) }}" style="color: #ffffff;" class="button-primary">Open Lesson</a>
            @else
                <a href="{{ route('subjects.show', strtolower($lesson->course->slug)) }}" style="color: #ffffff;" class="button-course button-course-{{ strtolower($lesson->course->subject) }} text-white border-none">Back to Course</a>
                <a href="{{ route('subjects.lessons.show', ['subject' => strtolower($lesson->course->slug), 'index' => $lesson->slug]) }}" style="color: #ffffff;" class="button-primary">Open Lesson</a>
            @endif
        </div>
    </div>

    @php
        $subject = strtolower($lesson->course->subject);
        $title = strtolower($lesson->title);
        
        $arImageMap = [
            'biology' => [
                'human heart anatomy' => 'Images/Human Heart2.jpeg',
                'human digestive system' => 'Images/Human Digestive System.jpeg',
                'human respiratory system' => 'Images/Human Respiratory system.jpeg',
                'human brain structure' => 'Images/Human Brain2.jpeg',
                'human skeletal system' => 'Images/Human Skeltal System.jpeg',
                'human nervous system' => 'Images/Human Nervous system.jpeg',
                'plant cell structure' => 'Images/Plantcell.jpeg',
                'animal cell structure' => 'Images/Animal Cell.jpeg',
                'parts of a flower' => 'Images/Partof a flower.jpeg',
                'dna double helix structure' => 'Images/DNA Double Helix Structure.jpeg',
                'seed germination process' => 'Images/Seed Germination Process.jpeg',
                'photosynthesis process' => 'Images/Photosynthesis Process.jpeg',
            ],
            'chemistry' => [
                'atomic structure visualization' => 'Images/Atomic Structure Visualization.jpeg',
                'periodic table interactive ar' => 'Images/Periodic Table.jpeg',
                'molecule structure explorer' => 'Images/Molecule Structure.jpeg',
                'carbon and its compounds' => 'Images/Carbon and And its compounds.jpeg',
                'dna & biochemical molecules' => 'Images/DNA and Bio Molecules.jpeg',
                'chemical bonding simulation' => 'Images/Chemical Bonding Simulation Exploration.jpeg',
                'chemical bonding simulation exploration' => 'Images/Chemical Bonding Simulation Exploration.jpeg',
                'acids and bases reactions' => 'Images/Acids and Bases.jpeg',
                'acids and bases' => 'Images/Acids and Bases.jpeg',
                'acid and bases' => 'Images/Acids and Bases.jpeg',
                'states of matter demonstration' => 'Images/States of Matter.jpeg',
                'states of matter' => 'Images/States of Matter.jpeg',
                'electrolysis process' => 'Images/Electroytic Process simulation.jpeg',
                'electrlytic process simulation' => 'Images/Electroytic Process simulation.jpeg',
                'chemical reaction laboratory' => 'Images/Chemical Reaction Laboratory.jpeg',
                'crystal structure visualization' => 'Images/Crystal Structure Visualization.jpeg',
                'crystal structure visulaization' => 'Images/Crystal Structure Visualization.jpeg',
                'water purification process' => 'Images/Water Treatment Process.jpeg',
                'water treatment process' => 'Images/Water Treatment Process.jpeg',
            ],
            'astronomy' => [
                'solar system exploration' => 'Images/ANtomy of Inner Solar System.jpeg',
                'structure of the sun' => 'Images/Strucutre of Sun.jpeg',
                'moon phases simulation' => 'Images/Simulation of Moon Phases.jpeg',
                'earth’s rotation and revolution' => 'Images/Earth\'s Rotation and revolution.jpeg',
                'earth\'s rotation and revolution' => 'Images/Earth\'s Rotation and revolution.jpeg',
                'constellations and star patterns' => 'Images/Constelations of star patterns.jpeg',
                'black hole visualization' => 'Images/Black Holes.jpeg',
                'space shuttle and rocket systems' => 'Images/Space Shuttle and Rocket System.jpeg',
                'international space station (iss)' => 'Images/International Space System.jpeg',
                'asteroids and comets' => 'Images/Astrodies and comets.jpeg',
                'explanets and habitable worlds' => 'Images/Exoplanets and Habitable Worlds.jpeg',
                'exoplanets and habitable worlds' => 'Images/Exoplanets and Habitable Worlds.jpeg',
                'life cycle of stars' => 'Images/Life Cycle of Stars.jpeg',
                'galaxy structure exploration' => 'Images/Galaxy Structure Exploration.jpeg',
            ],
            'physics' => [
                'reflection and refraction' => 'Images/Reflection and Refraction.jpeg',
                'sound propagation' => 'Images/Sound Propagration explorer.jpeg',
                'nuclear energy' => 'Images/Nuclear Energy Application.jpeg',
                'thermodynamics' => 'Images/Thermodynalics Fundamentals.jpeg',
                'projectile motion' => 'Images/Projectile Motion Basics.jpeg',
                'quantum physics basics' => 'Images/Quantum Physics Basics.jpeg',
                'human eye visualization' => 'Images/Human Eye Structure.jpeg',
                'electromagnetic fields' => 'Images/Electromagnatic Fields.jpeg',
                'laws of motion' => 'Images/Laws of Motion.jpeg',
                'gravitational force' => 'Images/Gravitational Force.jpeg',
                'electric circuit simulation' => 'Images/Electric Circuit Simulation.jpeg',
            ],
            'mathematics' => [
                'geometry visualization' => 'Images/Geometry Visualization.jpeg',
                '3d shapes explorer' => 'Images/3D Shapes Explorer.jpeg',
                'trigonometry interactive ar' => 'Images/Trigonomerty Intractive AR.jpeg',
                'algebraic equations' => 'Images/Algebric Equations.jpeg',
                'coordinate geometry' => 'Images/Coordinate Geometry.jpeg',
                'coordinate fundamentals geometry & trigonometry tool kit' => 'Images/Geomerty & Trigonometry Tool Kit.jpeg',
                'calculus fundamentals' => 'Images/Calculus Fundamentals.jpeg',
                'probability simulations' => 'Images/Probability Stimulations.jpeg',
                'statistics visualization' => 'Images/Statistics Visualization System.jpeg',
                'vector mathematics' => 'Images/Vector Mathmatics System.jpeg',
                'graph plotting system' => 'Images/Graph Plotting System.jpeg',
                'matrix operations' => 'Images/Matrix Operations & Linear operation System.jpeg',
                'mathematical transformations' => 'Images/Mathematical Transformation System.jpeg',
            ]
        ];

        $mappedImage = null;
        if (isset($arImageMap[$subject][$title])) {
            $mappedImage = $arImageMap[$subject][$title];
        }
    @endphp

    <div class="mt-10 rounded-[2rem] border border-white/10 bg-[#111827]/95 p-6 shadow-glow">
        <div class="relative overflow-hidden rounded-[2rem] bg-[#0f172a] p-6">
            <div id="ar-canvas-container" class="relative aspect-[16/9] w-full rounded-[1.75rem] bg-[#050816]/80">
                @if($mappedImage)
                    <img src="{{ asset($mappedImage) }}" class="h-full w-full rounded-[1.75rem] object-contain bg-[#050816]/80" alt="{{ $lesson->title }} AR View" />
                @else
                    <canvas id="ar-canvas" class="h-full w-full rounded-[1.75rem]"></canvas>
                @endif
            </div>
            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(6,182,212,0.12),transparent_35%)]"></div>
        </div>

        <div class="mt-8 grid gap-4 sm:grid-cols-2">
            <div class="panel-card">
                <h2 class="text-lg font-semibold text-white">AR Placeholder</h2>
                <p class="mt-2 text-slate-300">This page includes a Three.js AR-ready scene structure that can be extended into WebXR experiences.</p>
            </div>
            <div class="panel-card">
                <h2 class="text-lg font-semibold text-white">Model type</h2>
                <p class="mt-2 text-slate-300">{{ $lesson->arModel?->model_key ?? 'generic-science' }}</p>
            </div>
        </div>
    </div>
</section>
@endsection
