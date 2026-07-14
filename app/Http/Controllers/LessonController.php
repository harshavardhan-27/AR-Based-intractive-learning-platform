<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;

class LessonController extends Controller
{
    public function show(Course $course, Lesson $lesson)
    {
        abort_if($lesson->course_id !== $course->id, 404);

        return view('lessons.show', [
            'course' => $course,
            'lesson' => $lesson->load(['arModel', 'quiz.questions']),
        ]);
    }
}
