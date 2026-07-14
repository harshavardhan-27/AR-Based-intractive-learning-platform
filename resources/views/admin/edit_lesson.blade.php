@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-4xl rounded-[1.6rem] glass-card p-8">
    <h1 class="text-2xl font-semibold text-white">Edit Lesson</h1>
    <form method="POST" action="{{ route('admin.lessons.update', $lesson) }}" class="mt-6 space-y-4">
        @csrf
        @method('PUT')
        <input name="title" value="{{ old('title', $lesson->title) }}" placeholder="Lesson title" class="input-glass w-full" required />
        <input name="slug" value="{{ old('slug', $lesson->slug) }}" placeholder="lesson-slug" class="input-glass w-full" required />
        <select name="course_id" class="input-glass w-full">
            @foreach($courses as $c)
                <option value="{{ $c->id }}" @if($c->id === $lesson->course_id) selected @endif>{{ $c->title }}</option>
            @endforeach
        </select>
        <input name="duration" value="{{ old('duration', $lesson->duration) }}" placeholder="Duration" class="input-glass w-full" />
        <textarea name="content" rows="6" class="input-glass w-full" required>{{ old('content', $lesson->content) }}</textarea>

        <div class="flex gap-3">
            <button class="button-primary" type="submit">Save changes</button>
            <form method="POST" action="{{ route('admin.lessons.destroy', $lesson) }}" onsubmit="return confirm('Delete this lesson?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="button-secondary">Delete lesson</button>
            </form>
        </div>
    </form>
</div>
@endsection
