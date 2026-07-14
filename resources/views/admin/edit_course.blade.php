@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-4xl rounded-[1.6rem] glass-card p-8">
    <h1 class="text-2xl font-semibold text-white">Edit Course</h1>
    <form method="POST" action="{{ route('admin.courses.update', $course) }}" class="mt-6 space-y-4">
        @csrf
        @method('PUT')
        <input name="title" value="{{ old('title', $course->title) }}" placeholder="Course title" class="input-glass w-full" required />
        <input name="slug" value="{{ old('slug', $course->slug) }}" placeholder="course-slug" class="input-glass w-full" required />
        <input name="subject" value="{{ old('subject', $course->subject) }}" placeholder="Subject name" class="input-glass w-full" required />
        <input name="hero_color" value="{{ old('hero_color', $course->hero_color) }}" placeholder="Hero color (#6d28d9)" class="input-glass w-full" />
        <textarea name="description" rows="4" class="input-glass w-full" required>{{ old('description', $course->description) }}</textarea>

        <div class="flex gap-3">
            <button class="button-primary" type="submit">Save changes</button>
            <form method="POST" action="{{ route('admin.courses.destroy', $course) }}" onsubmit="return confirm('Delete this course?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="button-secondary">Delete course</button>
            </form>
        </div>
    </form>
</div>
@endsection
