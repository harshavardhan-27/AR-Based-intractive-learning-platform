@extends('layouts.app')

@section('content')
<div class="grid gap-8 lg:grid-cols-[1.2fr_0.8fr]">
    <section class="glass-card p-8">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-semibold text-white">Quiz Manager</h1>
                <p class="mt-2 text-slate-400">Create quizzes, add questions, and review existing assessments.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="button-secondary">Back to Admin</a>
        </div>

        <div class="mt-10 space-y-6">
            @foreach($quizzes as $quiz)
                <div class="panel-card">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h2 class="text-xl font-semibold text-white">{{ $quiz->title }}</h2>
                            <p class="mt-1 text-slate-400">Lesson: {{ $quiz->lesson->title }} • {{ $quiz->lesson->course->subject }}</p>
                        </div>
                        <span class="rounded-full bg-cyan/10 px-3 py-1 text-sm text-cyan">{{ $quiz->questions->count() }} questions</span>
                    </div>
                    <p class="mt-4 text-slate-300">{{ $quiz->instructions }}</p>

                    <div class="mt-5 divide-y divide-white/10">
                        @foreach($quiz->questions as $question)
                            <div class="py-4">
                                <p class="font-semibold text-white">{{ $question->question }}</p>
                                <div class="mt-3 grid gap-2 sm:grid-cols-2">
                                    @foreach($question->options as $option)
                                        <span class="rounded-3xl border border-white/10 bg-white/5 px-4 py-2 text-sm text-slate-300">{{ $option }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <aside class="glass-card p-8">
        <h2 class="text-2xl font-semibold text-white">Add Quiz Question</h2>
        <form method="POST" action="{{ route('admin.quizzes.store') }}" class="mt-6 space-y-4">
            @csrf
            <label class="block text-sm text-slate-300">Select Lesson</label>
            <select name="lesson_id" class="input-glass w-full" required>
                <option value="">Choose lesson</option>
                @foreach($lessons as $lesson)
                    <option value="{{ $lesson->id }}">{{ $lesson->course->subject }} • {{ $lesson->title }}</option>
                @endforeach
            </select>

            <label class="block text-sm text-slate-300">Quiz Title</label>
            <input name="title" placeholder="Quiz title" class="input-glass w-full" required />

            <label class="block text-sm text-slate-300">Instructions</label>
            <textarea name="instructions" rows="3" placeholder="Quiz instructions" class="input-glass w-full"></textarea>

            <label class="block text-sm text-slate-300">Question</label>
            <textarea name="question" rows="2" placeholder="Quiz question" class="input-glass w-full" required></textarea>

            <div class="grid gap-3">
                <input name="options[]" placeholder="Option 1" class="input-glass w-full" required />
                <input name="options[]" placeholder="Option 2" class="input-glass w-full" required />
                <input name="options[]" placeholder="Option 3" class="input-glass w-full" />
                <input name="options[]" placeholder="Option 4" class="input-glass w-full" />
            </div>

            <label class="block text-sm text-slate-300">Correct Answer</label>
            <input name="answer" placeholder="Correct answer text" class="input-glass w-full" required />

            <button type="submit" class="button-primary w-full">Save Quiz Question</button>
        </form>
    </aside>
</div>
@endsection
