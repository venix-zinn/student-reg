<?php

namespace App\Http\Controllers;

use App\Http\Requests\TeacherUpdateRequest;
use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;

class TeacherController extends Controller
{
    public function index()
    {
        return view('teachers.index', [
            'teachers' => Teacher::paginate(4),
        ]);
    }

    public function create()
    {
        return view('teachers.create');
    }

    public function store(TeacherUpdateRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Teacher::create($validated);

        return redirect()->route('teachers.index')
            ->with('success', 'Teacher created successfully.');
    }

    public function edit(Teacher $teacher)
    {
        return view('teachers.edit', compact('teacher'));
    }

    public function update(TeacherUpdateRequest $request, Teacher $teacher)
    {
        $validated = $request->validated();

        $teacher->update($validated);

        return redirect()->route('teachers.index')
            ->with('success', 'Teacher updated successfully.');
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->delete();

        return redirect()->back()->with('success', 'Teacher deleted successfully.');
    }
}
