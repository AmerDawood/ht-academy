<?php

namespace App\Http\Controllers;

use App\Support\Courses;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(): View
    {
        return view('pages.courses.index');
    }

    public function show(string $course): View
    {
        $course = Courses::find($course) ?? abort(404);

        return view('pages.courses.show', compact('course'));
    }

    public function enroll(?string $course = null): View
    {
        $course = $course ? (Courses::find($course) ?? abort(404)) : null;

        return view('pages.enroll', compact('course'));
    }
}
