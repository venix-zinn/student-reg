<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    // public function index()
    // {
    //     return view('dashboard', [
    //         'studentCount' => Student::count(),
    //         'teacherCount' => Teacher::count(),
    //         'courseCount' => Course::count(),
    //         'userCount' => User::count(),
    //     ]);
    // }

    public function index()
    {
        $startOfMonth = Carbon::now()->startOfMonth();
        $today = Carbon::today();

        // 1. Users & New Registrations Today
        $userCount = User::count();
        $newUsersToday = User::where('created_at', '>=', $today)->count();

        // 2. Teachers & Trend
        $teacherCount = Teacher::count();
        // ဥပမာ - Active ဖြစ်နေသော ဆရာများ သီးသန့်စစ်ထုတ်ခြင်း (status သို့မဟုတ် role ရှိလျှင် စစ်ရန်)
        $activeTeachersCount = Teacher::count();
        $newTeachersThisMonth = Teacher::where('created_at', '>=', $startOfMonth)->count();

        // 3. Courses
        $courseCount = Course::count();

        // 4. Students & Trend
        $studentCount = Student::count();
        $activeStudentsCount = Student::count();
        $newStudentsThisMonth = Student::where('created_at', '>=', $startOfMonth)->count();

        return view('dashboard', [
            'userCount' => $userCount,
            'newUsersToday' => $newUsersToday,

            'teacherCount' => $teacherCount,
            'activeTeachersCount' => $activeTeachersCount > 0 ? $activeTeachersCount : $teacherCount, // status column မရှိသေးလျှင် total အတိုင်းပြရန်
            'newTeachersThisMonth' => $newTeachersThisMonth,

            'courseCount' => $courseCount,

            'studentCount' => $studentCount,
            'activeStudentsCount' => $activeStudentsCount > 0 ? $activeStudentsCount : $studentCount,
            'newStudentsThisMonth' => $newStudentsThisMonth,

            // 'pendingEnrollmentsCount' => $pendingEnrollmentsCount,
        ]);
    }
}
