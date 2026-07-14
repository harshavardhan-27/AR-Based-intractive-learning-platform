@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <header class="glass-card p-8 relative overflow-hidden">
        <div class="absolute -right-16 -top-16 h-40 w-40 rounded-full bg-indigo-500/10 blur-3xl pointer-events-none"></div>
        <h1 class="text-4xl font-extrabold tracking-tight text-white">Explore Courses</h1>
        <p class="mt-3 text-slate-400 text-sm max-w-xl leading-relaxed">Choose a subject and launch your AR-enabled lesson journey. Practice interactive 3D simulations and challenge your understanding.</p>
    </header>

    @php
        $progress = auth()->check() 
            ? \App\Models\UserProgress::where('user_id', auth()->id())->get() 
            : collect();

        $subjects = [
            [
                'title' => 'Biology Course',
                'subject' => 'Biology',
                'slug' => 'biology',
                'desc' => 'Explore human anatomy, digestive processes, and DNA double helix with immersive AR models.',
                'difficulty' => 'Beginner',
                'icon' => '🧠',
                'hero_color' => 'from-purple-900 to-indigo-950/80'
            ],
            [
                'title' => 'Chemistry Atom Explorer',
                'subject' => 'Chemistry',
                'slug' => 'chemistry',
                'desc' => 'Discover atomic structures, chemical bonding, state transitions, and electrolysis in 3D.',
                'difficulty' => 'Intermediate',
                'icon' => '🧪',
                'hero_color' => 'from-teal-900 to-emerald-950/80'
            ],
            [
                'title' => 'Advanced Physics AR',
                'subject' => 'Physics',
                'slug' => 'physics',
                'desc' => 'Visualize gravitational fields, electromagnetism, wave propagation, and nuclear energy laws.',
                'difficulty' => 'Advanced',
                'icon' => '🖲️',
                'hero_color' => 'from-cyan-900 to-blue-950/80'
            ],
            [
                'title' => 'Astronomy: Solar System',
                'subject' => 'Astronomy',
                'slug' => 'astronomy',
                'desc' => 'Tour orbital motions of planets, stellar cycles, black holes, and space shuttles in AR.',
                'difficulty' => 'Beginner',
                'icon' => '🌌',
                'hero_color' => 'from-fuchsia-900 to-pink-950/80'
            ],
            [
                'title' => 'Interactive Mathematics',
                'subject' => 'Mathematics',
                'slug' => 'mathematics',
                'desc' => 'Explore coordinate graphing, probability theory, derivatives, and 3D geometric transformations.',
                'difficulty' => 'Intermediate',
                'icon' => '📐',
                'hero_color' => 'from-amber-900 to-orange-950/80'
            ]
        ];
    @endphp

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($subjects as $subj)
            @php
                $completed = $progress->where('subject', $subj['subject'])->where('completed', true)->count();
                $percent = round(($completed / 12) * 100);
                
                $diffColor = match($subj['difficulty']) {
                    'Beginner' => 'text-emerald-400 border-emerald-500/20 bg-emerald-500/10',
                    'Intermediate' => 'text-amber-400 border-amber-500/20 bg-amber-500/10',
                    'Advanced' => 'text-rose-400 border-rose-500/20 bg-rose-500/10',
                    default => 'text-slate-400 border-slate-500/20 bg-slate-500/10'
                };
            @endphp
            <article class="panel-card bg-white/[0.01] border border-white/[0.06] p-0 flex flex-col justify-between group hover:border-indigo-500/20 transition duration-300 shadow-sm relative overflow-hidden">
                <!-- Cover Image Design -->
                <div class="h-36 w-full bg-gradient-to-br {{ $subj['hero_color'] }} relative flex items-center justify-center overflow-hidden border-b border-white/[0.06]">
                    <div class="absolute inset-0 opacity-10 bg-grid-pattern"></div>
                    <span class="text-7xl absolute right-4 bottom-2 opacity-15 select-none transform rotate-12 group-hover:scale-110 transition-transform duration-500">{{ $subj['icon'] }}</span>
                    <span class="text-5xl select-none filter drop-shadow-glow z-10">{{ $subj['icon'] }}</span>
                </div>

                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="inline-flex items-center border rounded-full px-2 py-0.5 text-[9px] font-black tracking-wider uppercase {{ $diffColor }}">{{ $subj['difficulty'] }}</span>
                            <span class="text-[10px] text-slate-500 font-bold">12 Lessons • 6 Hours</span>
                        </div>
                        <h2 class="text-xl font-extrabold text-white group-hover:text-indigo-400 transition duration-300">{{ $subj['title'] }}</h2>
                        <p class="text-xs text-slate-400 leading-relaxed line-clamp-3">{{ $subj['desc'] }}</p>
                    </div>
                    
                    <div class="mt-6 space-y-4">
                        @auth
                            <!-- Progress bar -->
                            <div class="space-y-1">
                                <div class="flex items-center justify-between text-[10px]">
                                    <span class="text-slate-500 font-medium">Progress Rate</span>
                                    <span class="text-slate-300 font-bold">{{ $percent }}%</span>
                                </div>
                                <div class="h-1.5 w-full bg-white/[0.04] rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-indigo-500 to-cyan-500 transition-all duration-1000" style="style: width: {{ $percent }}%; width: {{ $percent }}%"></div>
                                </div>
                            </div>
                        @endauth
                        
                        <a href="{{ route('subjects.show', ['subject' => $subj['slug']]) }}" class="button-primary w-full text-center py-2.5 text-xs font-bold transition flex justify-center items-center gap-1.5 border-none">
                            {{ $completed > 0 ? 'Continue Course' : 'Start Course' }}
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</div>
@endsection
