@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-4xl rounded-[1.6rem] glass-card p-8">
    <h1 class="text-2xl font-semibold text-white">Edit Quiz</h1>
    <form method="POST" action="{{ route('admin.quizzes.update', $quiz) }}" class="mt-6 space-y-4">
        @csrf
        @method('PUT')
        <input name="title" value="{{ old('title', $quiz->title) }}" placeholder="Quiz title" class="input-glass w-full" required />
        <select name="lesson_id" class="input-glass w-full">
            @foreach($lessons as $l)
                <option value="{{ $l->id }}" @if($l->id === $quiz->lesson_id) selected @endif>{{ $l->title }}</option>
            @endforeach
        </select>

        <div class="flex gap-3">
            <button class="button-primary" type="submit">Save changes</button>
            <form method="POST" action="{{ route('admin.quizzes.destroy', $quiz) }}" onsubmit="return confirm('Delete this quiz?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="button-secondary">Delete quiz</button>
            </form>
        </div>
    </form>
</div>
@endsection
