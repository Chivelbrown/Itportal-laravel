<?php

namespace App\Http\Controllers;

use App\Models\Course;

class CourseController extends Controller
{
    // Show all courses.
    public function index()
    {
        $courses = Course::orderBy('code')->get();

        return view('courses.index', compact('courses'));
    }

    // Show one course using Laravel route model binding.
    public function show(Course $course)
    {
        return view('courses.show', compact('course'));
    }
}
