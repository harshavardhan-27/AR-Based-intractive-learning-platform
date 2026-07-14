<?php

namespace App\Http\Controllers;

use App\Models\Course;

class CourseController extends Controller
{
    public function index()
    {
        return view('courses.index', [
            'courses' => Course::withCount('lessons')->get(),
        ]);
    }

    public function show(Course $course)
    {
        return view('courses.show', [
            'course' => $course->load('lessons.arModel'),
        ]);
    }
}
