<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // public function index()
    // {
    //     return view('courses.index', [
    //         'courses' => Course::all(),
    //     ]);
    // }

    public function index(Request $request)
    {
        $query = Course::query()->with('teacher');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('course_name', 'like', '%'.$search.'%')
                    ->orWhere('description', 'like', '%'.$search.'%');
            });
        }

        if ($request->has('teacher_id') && $request->teacher_id != '') {
            $query->where('teacher_id', $request->teacher_id);
        }

        $courses = $query->latest()->paginate(4)->withQueryString();

        $teachers = Teacher::all();

        return view('courses.index', compact('courses', 'teachers'));
    }

    public function create()
    {
        $teachers = Teacher::all();

        return view('courses.create', compact('teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'course_name' => 'required|string|max:255',
            'cover_photo' => 'nullable|image|mimes:jpg,jpeg,png,jfif|max:2048',
            'description' => 'nullable|string',
        ]);

        if ($request->hasFile('cover_photo')) {

            $file = $request->file('cover_photo');

            $filename = time().'_'.$file->getClientOriginalName();

            $file->move(public_path('images/courses'), $filename);

            $validated['cover_photo'] = $filename;
        }

        Course::create($validated);

        return redirect()->route('courses.index')
            ->with('success', 'Course created successfully.');
    }

    public function edit(Course $course)
    {
        $teachers = Teacher::all();

        return view('courses.edit', compact('course', 'teachers'));
    }

    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'course_name' => 'required|string|max:255',
            'cover_photo' => 'nullable|image|mimes:jpg,jpeg,png,jfif|max:2048',
            'description' => 'nullable|string',
        ]);

        if ($request->hasFile('cover_photo')) {

            $file = $request->file('cover_photo');

            $filename = time().'_'.$file->getClientOriginalName();

            $file->move(public_path('images/courses'), $filename);

            $validated['cover_photo'] = $filename;
        }

        $course->update($validated);

        return redirect()->route('courses.index')
            ->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()->back()->with('success', 'Course deleted successfully.');
    }
}
