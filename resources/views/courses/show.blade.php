@extends('layouts.app')

@section('content')
<div class="grid gap-8 xl:grid-cols-[1fr_0.8fr]">
    <section class="glass-card p-8">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <span class="inline-flex items-center rounded-full bg-cyan/10 px-3 py-1 text-xs uppercase tracking-[0.24em] text-cyan">{{ $course->subject }}</span>
                <h1 class="mt-4 text-4xl font-semibold text-white">{{ $course->title }}</h1>
                <p class="mt-4 text-slate-300">{{ $course->description }}</p>
            </div>
            <a href="{{ route('courses.index') }}" class="button-primary">Browse Courses</a>
        </div>

        @php
    $subjectLessons = [
        'Physics' => [
            ['title' => 'Laws of Motion', 'summary' => 'Interactive scenarios demonstrating Newtonian mechanics.'],
            ['title' => 'Gravitational Force', 'summary' => 'Visualize gravity fields and orbital motion.'],
            ['title' => 'Electromagnetic Fields', 'summary' => 'Study field lines and force interactions in 3D.'],
            ['title' => 'Electric Circuit Simulation', 'summary' => 'Assemble circuits and observe real-time current flow.'],
            ['title' => 'Reflection and Refraction', 'summary' => 'Trace light rays and learn optical behaviors.'],
            ['title' => 'Human Eye Visualization', 'summary' => 'Explore optics and anatomy of the eye with models.'],
            ['title' => 'Wave Motion', 'summary' => 'Animate waves and study interference and superposition.'],
            ['title' => 'Sound Propagation', 'summary' => 'Visualize sound waves and frequency impacts.'],
            ['title' => 'Nuclear Energy', 'summary' => 'Study fission and fusion processes with AR demonstrations.'],
            ['title' => 'Thermodynamics', 'summary' => 'Understand heat transfer, entropy, and energy flow.'],
            ['title' => 'Projectile Motion', 'summary' => 'Simulate trajectories with velocity and angle controls.'],
            ['title' => 'Quantum Physics Basics', 'summary' => 'Intro to quantum ideas with approachable visualizations.'],
        ],
        'Chemistry' => [
            ['title' => 'Atomic Structure', 'summary' => 'Inspect protons, neutrons and electron shells in 3D.'],
            ['title' => 'Periodic Table', 'summary' => 'Explore element properties and relationships visually.'],
            ['title' => 'Chemical Bonding', 'summary' => 'Animate ionic and covalent bonds with interactive models.'],
            ['title' => 'Molecule Explorer', 'summary' => 'Rotate and dissect molecular geometry in AR.'],
            ['title' => 'Acids and Bases', 'summary' => 'Visual titration and pH dynamics.'],
            ['title' => 'States of Matter', 'summary' => 'See phase changes with energy overlays and particle motion.'],
            ['title' => 'Electrolysis', 'summary' => 'Simulate electrolysis with visual electrodes and ions.'],
            ['title' => 'Reaction Lab', 'summary' => 'Run controlled chemical reactions step-by-step.'],
            ['title' => 'Carbon Compounds', 'summary' => 'Explore organic structures and bonding patterns.'],
            ['title' => 'Crystal Structures', 'summary' => 'Inspect lattice arrangements and symmetry.'],
            ['title' => 'Water Purification', 'summary' => 'Trace filtration and purification steps visually.'],
            ['title' => 'Biochemical Molecules', 'summary' => 'Study DNA and biomolecules in context.'],
        ],
        'Biology' => array_map(fn($index) => ['title' => "Biology Lesson {$index}", 'summary' => 'Core biology fundamentals with interactive visuals.'], range(1, 12)),
        'Astronomy' => array_map(fn($index) => ['title' => "Astronomy Lesson {$index}", 'summary' => 'Cosmic concepts shown through immersive AR scenes.'], range(1, 12)),
        'Mathematics' => array_map(fn($index) => ['title' => "Mathematics Lesson {$index}", 'summary' => 'Math principles explained with dynamic visual aids.'], range(1, 12)),
    ];

    $lessonCount = in_array($course->subject, array_keys($subjectLessons)) ? 12 : $course->lessons->count();
    $displayLessons = $course->lessons->count() >= $lessonCount
        ? $course->lessons
        : collect($subjectLessons[$course->subject] ?? [])->map(fn($lesson) => (object) $lesson);
@endphp

        <div class="mt-10 grid gap-5">
            @foreach($displayLessons as $lesson)
                <article class="panel-card">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h2 class="text-xl font-semibold text-white">{{ $lesson->title }}</h2>
                            <p class="mt-2 text-slate-300">{{ $lesson->summary }}</p>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            @php
                                $lessonHref = isset($lesson->slug)
                                    ? route('lesson.show', ['course' => $course->slug, 'lesson' => $lesson->slug])
                                    : route('subjects.lessons.show', ['subject' => strtolower($course->subject), 'index' => $loop->iteration]);
                                    
                                $quizHref = isset($lesson->slug)
                                    ? route('courses.lessons.quiz', ['course' => $course->slug, 'lesson' => $lesson->slug])
                                    : route('subjects.lessons.quiz', ['subject' => strtolower($course->subject), 'index' => $loop->iteration]);
                            @endphp
                            <a href="{{ $lessonHref }}" style="color: #ffffff;" class="button-course button-course-{{ strtolower($course->subject) }} text-white border-none">Open lesson</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <aside class="glass-card p-8">
        <h2 class="text-2xl font-semibold text-white">Course details</h2>
        <p class="mt-4 text-slate-300">This course includes interactive lessons, AR placeholders, and quizzes to reinforce learning.</p>
        <div class="mt-8 space-y-4">
            <div class="panel-card">
                <h3 class="text-sm uppercase tracking-[0.22em] text-slate-400">Lessons</h3>
                <p class="mt-2 text-white">{{ $lessonCount }}</p>
            </div>
            <div class="panel-card">
                <h3 class="text-sm uppercase tracking-[0.22em] text-slate-400">Subject</h3>
                <p class="mt-2 text-white">{{ $course->subject }}</p>
            </div>
        </div>
    </aside>
</div>
@endsection
