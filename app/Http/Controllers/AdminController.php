<?php

namespace App\Http\Controllers;

use App\Models\ArModel;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Quiz;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'courses' => Course::withCount('lessons')->get(),
            'lessons' => Lesson::with('course')->latest()->limit(10)->get(),
            'quizzes' => Quiz::with('lesson.course')->latest()->limit(5)->get(),
        ]);
    }

    public function quizzes()
    {
        return view('admin.quizzes', [
            'quizzes' => Quiz::with('lesson.course.questions')->get(),
            'lessons' => Lesson::with('course')->get(),
        ]);
    }

    public function storeCourse(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:courses,slug',
            'subject' => 'required|string|max:100',
            'description' => 'required|string',
            'hero_color' => 'nullable|string|max:20',
        ]);

        Course::create($validated);

        return back()->with('success', 'Course created successfully.');
    }

    public function storeLesson(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255',
            'summary' => 'required|string',
            'content' => 'required|string',
            'ar_name' => 'nullable|string|max:255',
            'ar_model_key' => 'nullable|string|max:255',
            'ar_description' => 'nullable|string',
        ]);

        $lesson = Lesson::create([
            'course_id' => $validated['course_id'],
            'title' => $validated['title'],
            'slug' => $validated['slug'],
            'summary' => $validated['summary'],
            'content' => $validated['content'],
        ]);

        if (! empty($validated['ar_name']) && ! empty($validated['ar_model_key'])) {
            ArModel::create([
                'lesson_id' => $lesson->id,
                'name' => $validated['ar_name'],
                'model_key' => $validated['ar_model_key'],
                'description' => $validated['ar_description'] ?? null,
            ]);
        }

        return back()->with('success', 'Lesson created and AR assignment saved.');
    }

    public function storeQuiz(Request $request)
    {
        $validated = $request->validate([
            'lesson_id' => 'required|exists:lessons,id',
            'title' => 'required|string|max:255',
            'instructions' => 'nullable|string',
            'question' => 'required|string',
            'options' => 'required|array|min:2',
            'options.*' => 'required|string',
            'answer' => 'required|string',
        ]);

        $quiz = Quiz::firstOrCreate([
            'lesson_id' => $validated['lesson_id'],
        ], [
            'title' => $validated['title'],
            'instructions' => $validated['instructions'] ?? null,
        ]);

        $quiz->questions()->create([
            'question' => $validated['question'],
            'options' => $validated['options'],
            'answer' => $validated['answer'],
        ]);

        return back()->with('success', 'Quiz question added to lesson.');
    }

    public function editCourse(Course $course)
    {
        return view('admin.edit_course', [
            'course' => $course,
        ]);
    }

    public function updateCourse(Request $request, Course $course)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:courses,slug,' . $course->id,
            'subject' => 'required|string|max:100',
            'description' => 'required|string',
            'hero_color' => 'nullable|string|max:20',
        ]);

        $course->update($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Course updated.');
    }

    public function destroyCourse(Course $course)
    {
        $course->delete();

        return back()->with('success', 'Course deleted.');
    }

    public function editLesson(Lesson $lesson)
    {
        return view('admin.edit_lesson', [
            'lesson' => $lesson,
            'courses' => Course::all(),
        ]);
    }

    public function updateLesson(Request $request, Lesson $lesson)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:lessons,slug,' . $lesson->id,
            'course_id' => 'required|exists:courses,id',
            'duration' => 'nullable|string|max:50',
            'content' => 'required|string',
        ]);

        $lesson->update($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Lesson updated.');
    }

    public function destroyLesson(Lesson $lesson)
    {
        $lesson->delete();

        return back()->with('success', 'Lesson deleted.');
    }

    public function editQuiz(Quiz $quiz)
    {
        return view('admin.edit_quiz', [
            'quiz' => $quiz,
            'lessons' => Lesson::all(),
        ]);
    }

    public function updateQuiz(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'lesson_id' => 'required|exists:lessons,id',
        ]);

        $quiz->update($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Quiz updated.');
    }

    public function destroyQuiz(Quiz $quiz)
    {
        $quiz->delete();

        return back()->with('success', 'Quiz deleted.');
    }
}
