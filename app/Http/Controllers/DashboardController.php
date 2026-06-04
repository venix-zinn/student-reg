<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'studentCount' => Student::count(),
            'teacherCount' => Teacher::count(),
            'courseCount' => Course::count(),
            'userCount' => User::count(),
        ]);
    }
}
