@extends('layouts.app')

@section('content')
<section class="glass-card p-8 interactive-hologram-card theme-{{ $subject }}">
    <div class="space-y-6 relative z-10">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-blue-600 font-bold">{{ ucfirst($subject) }} • Lesson {{ $index }}</p>
                <h1 class="text-4xl font-black text-blue-950 mt-2">{{ $lesson['title'] }}</h1>
                <p id="lessonDesc" class="mt-3 max-w-2xl text-slate-600">{{ $lesson['desc'] }}</p>
            </div>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_0.45fr]">
            <article class="panel-card p-6">
                <h2 class="text-2xl font-bold text-blue-950">Key learning points</h2>
                @php
                    $lessonPoints = $lesson['points'] ?? (isset($lesson['detail']) ? [$lesson['detail']] : []);
                    // Ensure we always have 15 points (pad by repeating the last point if necessary)
                    $requiredPoints = 15;
                    if (count($lessonPoints) < $requiredPoints) {
                        $last = end($lessonPoints) ?: '';
                        while (count($lessonPoints) < $requiredPoints) {
                            $lessonPoints[] = $last;
                        }
                    }
                @endphp
                <ul id="lessonPoints" class="mt-6 space-y-4 text-slate-600 list-decimal list-inside">
                    @foreach($lessonPoints as $point)
                        <li class="leading-7">{{ $point }}</li>
                    @endforeach
                </ul>

                <div class="mt-10 rounded-3xl border border-blue-100 bg-blue-50/50 p-6 shadow-sm">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm uppercase tracking-[0.2em] text-blue-600 font-bold">Translate Languages</p>
                            <h3 class="mt-2 text-xl font-bold text-blue-950">Instant lesson localization</h3>
                            <p class="mt-2 max-w-2xl text-slate-500">Switch the lesson into Telugu, Hindi, or English without reloading the page.</p>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            <button id="btnTelugu" data-lang="telugu" class="button-primary translate-btn">Telugu</button>
                            <button id="btnHindi" data-lang="hindi" class="button-primary translate-btn">Hindi</button>
                            <button id="btnEnglish" data-lang="english" class="button-primary translate-btn">English</button>
 
                            <button id="btnArView" type="button" class="button-primary">AR View</button>
                            <button id="btnQuiz" type="button" class="button-primary">Quiz</button>
                            @auth
                                <button id="btnMarkComplete" type="button" style="color: #ffffff; background: linear-gradient(to right, #10b981, #059669); border: none;" class="button-primary">Mark as Completed</button>
                            @endauth
                        </div>
                    </div>
                    <p id="translationStatus" class="mt-4 text-sm text-slate-600 font-bold">Current language: English.</p>
                </div>
            </article>

            <aside class="panel-card p-6">
                <h3 class="text-lg font-bold text-blue-950">Lesson overview</h3>
                <p id="lessonOverview" class="mt-3 text-slate-600">This lesson is part of the {{ ucfirst($subject) }} course, presenting focused AR-ready learning points for a streamlined student experience.</p>
                <div class="mt-6 space-y-4">
                    <div class="rounded-3xl border border-blue-100/60 bg-blue-50/50 p-4">
                        <p class="text-sm uppercase tracking-[0.2em] text-blue-600 font-bold">Topic</p>
                        <p class="mt-2 text-blue-950" id="lessonTopic">{{ $lesson['title'] }}</p>
                    </div>
                    <div class="rounded-3xl border border-blue-100/60 bg-blue-50/50 p-4">
                        <p class="text-sm uppercase tracking-[0.2em] text-blue-600 font-bold">Lesson</p>
                        <p class="mt-2 text-blue-950">{{ $index }} of 12</p>
                    </div>
                </div>

                <div class="mt-8 rounded-3xl border border-blue-200 bg-gradient-to-br from-blue-50 to-sky-50/40 p-5 shadow-sm">
                    <p class="text-sm uppercase tracking-[0.15em] text-blue-600 font-bold">Explore courses</p>
                    <p class="mt-3 text-slate-600">Jump back to the full subject course page in a premium AR STEM experience.</p>
                    <a href="{{ route('subjects.show', $subject) }}" class="button-course button-course-{{ strtolower($subject) }} w-full mt-6">View Course</a>
                </div>
            </aside>
        </div>
    </div>
</section>

<script>
    @php
        $originalLessonForJs = [
            'title' => $lesson['title'],
            'desc' => $lesson['desc'],
            'overview' => 'This lesson is part of ' . ucfirst($subject) . ' course, presenting focused AR-ready learning points for a streamlined student experience.',
            'points' => $lessonPoints,
        ];
    @endphp

    const originalLesson = {!! json_encode($originalLessonForJs, JSON_UNESCAPED_UNICODE) !!};

    const lessonTitle = document.querySelector('h1');
    const lessonDesc = document.getElementById('lessonDesc');
    const lessonTopic = document.getElementById('lessonTopic');
    const lessonOverview = document.getElementById('lessonOverview');
    const lessonPointsList = document.getElementById('lessonPoints');
    const translationStatus = document.getElementById('translationStatus');
    const translateButtons = document.querySelectorAll('.translate-btn');
    const csrfToken = "{{ csrf_token() }}";
    const lessonSubject = "{{ $subject }}";
    const lessonIndex = {{ $index }};

    function renderPoints(points) {
    lessonPointsList.innerHTML = points
        .map(point => `<li class="leading-7">${point}</li>`)
        .join('');
}

    function updateLessonContent(content) {
        lessonTitle.textContent = content.title;
        lessonDesc.textContent = content.desc;
        lessonTopic.textContent = content.title;
        lessonOverview.textContent = content.overview;
        renderPoints(content.points);
    }

    function setActiveButton(active) {
        translateButtons.forEach(button => {
            if (button.dataset.lang === active) {
                button.classList.add('scale-[1.03]', 'ring-2', 'ring-blue-900/10');
            } else {
                button.classList.remove('scale-[1.03]', 'ring-2', 'ring-blue-900/10');
            }
        });
    }

    let currentTranslateToken = 0;

    async function translateLesson(lang) {
        const token = ++currentTranslateToken;

        if (lang === 'english') {
            updateLessonContent(originalLesson);
            translationStatus.textContent = 'Current language: English.';
            setActiveButton('english');
            localStorage.setItem('selected_language', 'english');
            return;
        }

        translationStatus.textContent = 'Translating lesson content...';
        setActiveButton(lang);

        try {
            const response = await fetch('{{ route('translate.lesson') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ locale: lang, content: originalLesson, subject: lessonSubject, index: lessonIndex }),
            });

            if (!response.ok) throw new Error('Translation failed');

            const data = await response.json();

            // If user clicked another language while request was in-flight, ignore stale response
            if (token !== currentTranslateToken) return;

            updateLessonContent(data);
            translationStatus.textContent = `Current language: ${lang.charAt(0).toUpperCase() + lang.slice(1)}.`;
            localStorage.setItem('selected_language', lang);
        } catch (error) {
            if (token !== currentTranslateToken) return;
            updateLessonContent(originalLesson);
            translationStatus.textContent = 'Translation currently unavailable. Showing English content.';
        }
    }


    document.getElementById('btnTelugu').addEventListener('click', () => translateLesson('telugu'));
    document.getElementById('btnHindi').addEventListener('click', () => translateLesson('hindi'));
    document.getElementById('btnEnglish').addEventListener('click', () => translateLesson('english'));
    document.getElementById('btnArView').addEventListener('click', () => {
        window.location.href = '{{ route('ar.lesson.show', ['lessonId' => ($subject . '-' . $index)]) }}';
    });
    document.getElementById('btnQuiz').addEventListener('click', () => {
        window.location.href = '{{ route('subjects.lessons.quiz', ['subject' => $subject, 'index' => $index]) }}';
    });

    // Auto-load selected language across all pages
    const savedLang = localStorage.getItem('selected_language');
    if (savedLang && savedLang !== 'english') {
        translateLesson(savedLang);
    } else {
        setActiveButton('english');
    }

    // Record view progress automatically
    async function recordViewProgress() {
        try {
            await fetch('{{ route('lessons.progress') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    lesson_key: 'static-{{ $subject }}-{{ $index }}',
                    course_key: 'static-{{ $subject }}',
                    lesson_title: {!! json_encode($lesson['title']) !!},
                    subject: '{{ ucfirst($subject) }}'
                })
            });
        } catch (e) {}
    }
    @auth recordViewProgress(); @endauth

    // Mark as Completed handler
    const btnMarkComplete = document.getElementById('btnMarkComplete');
    if (btnMarkComplete) {
        @php
            $isCompleted = false;
            if(auth()->check()) {
                $isCompleted = \App\Models\UserProgress::where('user_id', auth()->id())
                    ->where('lesson_key', 'static-' . $subject . '-' . $index)
                    ->where('completed', true)
                    ->exists();
            }
        @endphp
        
        let completed = @json($isCompleted);
        
        if (completed) {
            btnMarkComplete.innerHTML = '✓ Completed';
            btnMarkComplete.style.background = 'linear-gradient(to right, #059669, #047857)';
            btnMarkComplete.disabled = true;
            btnMarkComplete.style.opacity = '0.7';
        }

        btnMarkComplete.addEventListener('click', async () => {
            if (completed) return;
            btnMarkComplete.disabled = true;
            btnMarkComplete.innerHTML = 'Updating...';
            
            try {
                const response = await fetch('{{ route('lessons.progress') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        lesson_key: 'static-{{ $subject }}-{{ $index }}',
                        course_key: 'static-{{ $subject }}',
                        lesson_title: {!! json_encode($lesson['title']) !!},
                        subject: '{{ ucfirst($subject) }}',
                        completed: true
                    })
                });
                
                if (response.ok) {
                    completed = true;
                    btnMarkComplete.innerHTML = '✓ Completed';
                    btnMarkComplete.style.background = 'linear-gradient(to right, #059669, #047857)';
                    btnMarkComplete.style.opacity = '0.7';
                    
                    const toast = document.createElement('div');
                    toast.className = 'toast success';
                    toast.textContent = 'Lesson progress marked as completed successfully!';
                    document.querySelector('main').prepend(toast);
                    setTimeout(() => toast.remove(), 4000);
                } else {
                    btnMarkComplete.disabled = false;
                    btnMarkComplete.innerHTML = 'Mark as Completed';
                }
            } catch (error) {
                btnMarkComplete.disabled = false;
                btnMarkComplete.innerHTML = 'Mark as Completed';
            }
        });
    }
</script>
@endsection
