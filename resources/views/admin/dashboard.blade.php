@extends('layouts.app')

@section('content')
<div class="grid gap-8 xl:grid-cols-[1.2fr_0.8fr]">
    <section class="glass-card p-8">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-semibold text-white">Admin Control Center</h1>
                <p class="mt-2 text-slate-400">Manage courses, lessons, AR models, and quiz questions from one console.</p>
            </div>
            <span class="rounded-full bg-purple/10 px-4 py-2 text-sm text-purple">Admin</span>
        </div>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
            @foreach($courses as $course)
                <div class="panel-card">
                    <h3 class="text-lg font-semibold text-white">{{ $course->title }}</h3>
                    <p class="mt-2 text-slate-300">{{ $course->lessons_count }} lessons</p>
                </div>
            @endforeach
            <a href="{{ route('admin.quizzes.index') }}" class="panel-card flex items-center justify-between gap-4 border-cyan/20 bg-[#0f172a]/90 hover:border-cyan">
                <div>
                    <h3 class="text-lg font-semibold text-white">Quiz Manager</h3>
                    <p class="mt-2 text-slate-300">Review and add quiz questions for lessons.</p>
                </div>
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-cyan/10 text-cyan">→</span>
            </a>
        </div>

        <div class="mt-10 grid gap-8 lg:grid-cols-2">
            <div class="glass-card rounded-[1.8rem] border border-white/10 p-6">
                <h2 class="text-2xl font-semibold text-white">Create New Course</h2>
                <form method="POST" action="{{ route('admin.courses.store') }}" class="mt-6 space-y-4">
                    @csrf
                    <input name="title" placeholder="Course title" class="input-glass w-full" required />
                    <input name="slug" placeholder="course-slug" class="input-glass w-full" required />
                    <input name="subject" placeholder="Subject name" class="input-glass w-full" required />
                    <input name="hero_color" placeholder="Hero color (#6d28d9)" class="input-glass w-full" />
                    <textarea name="description" rows="4" placeholder="Course description" class="input-glass w-full" required></textarea>
                    <button class="button-primary w-full" type="submit">Create Course</button>
                </form>
            </div>

            <div class="glass-card rounded-[1.8rem] border border-white/10 p-6">
                <h2 class="text-2xl font-semibold text-white">Add Lesson + AR Model</h2>
                <form method="POST" action="{{ route('admin.lessons.store') }}" class="mt-6 space-y-4">
                    @csrf
                    <select name="course_id" class="input-glass w-full" required>
                        <option value="">Choose a course</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->title }}</option>
                        @endforeach
                    </select>
                    <input name="title" placeholder="Lesson title" class="input-glass w-full" required />
                    <input name="slug" placeholder="lesson-slug" class="input-glass w-full" required />
                    <textarea name="summary" rows="2" placeholder="Lesson summary" class="input-glass w-full" required></textarea>
                    <textarea name="content" rows="4" placeholder="Lesson content" class="input-glass w-full" required></textarea>
                    <input name="ar_name" placeholder="AR model label" class="input-glass w-full" />
                    <input name="ar_model_key" placeholder="AR model key (heart, atom, solar, machine)" class="input-glass w-full" />
                    <textarea name="ar_description" rows="2" placeholder="AR description" class="input-glass w-full"></textarea>
                    <button class="button-primary w-full" type="submit">Save Lesson</button>
                </form>
            </div>
        </div>
    </section>

    <aside class="glass-card p-8">
        <h2 class="text-2xl font-semibold text-white">Latest Lessons</h2>
        <div class="mt-6 space-y-4">
            @foreach($lessons as $lesson)
                <div class="panel-card">
                    <p class="text-sm uppercase tracking-[0.18em] text-slate-400">{{ $lesson->course->subject }}</p>
                    <h3 class="mt-2 text-lg font-semibold text-white">{{ $lesson->title }}</h3>
                </div>
            @endforeach
        </div>

        <div class="mt-10 rounded-[1.8rem] border border-white/10 bg-[#111827]/80 p-6">
            <h2 class="text-2xl font-semibold text-white">Recent Quizzes</h2>
            <div class="mt-4 space-y-3">
                @foreach($quizzes as $quiz)
                    <div class="panel-card">
                        <h3 class="text-lg font-semibold text-white">{{ $quiz->title }}</h3>
                        <p class="mt-1 text-slate-300">Lesson: {{ $quiz->lesson->title }} • {{ $quiz->lesson->course->subject }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </aside>
</div>
@endsection
