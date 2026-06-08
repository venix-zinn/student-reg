<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\File;
use App\Models\Teacher;
use Illuminate\Http\Request;

class CourseController extends Controller
{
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

        $courses = $query->paginate(4)->withQueryString();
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
        $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'course_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_photo' => 'nullable|image|mimes:jpeg,png,jpg,jfif|max:2048',
            'file' => 'nullable|array',
            'file.*' => 'file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt|max:10240',
        ]);

        $coverPhotoName = null;
        if ($request->hasFile('cover_photo')) {
            $coverPhoto = $request->file('cover_photo');
            $coverPhotoName = time().'_'.$coverPhoto->getClientOriginalName();
            $coverPhoto->move(public_path('images/courses'), $coverPhotoName);
        }

        $fileData = [];
        if ($request->hasFile('file')) {
            foreach ($request->file('file') as $file) {
                if ($file && $file->isValid()) {
                    $fileName = time().'_'.$file->getClientOriginalName();
                    $file->move(public_path('files'), $fileName);
                    $fileData[] = $fileName;
                }
            }
        }

        Course::create([
            'teacher_id' => $request->teacher_id,
            'course_name' => $request->course_name,
            'description' => $request->description,
            // 💡 MySQL JSON Column ဖြစ်နေလို့ မျက်တောင်အပိတ်အဖွင့်ပါအောင် json_encode လုပ်ပြီး သိမ်းရပါမယ်
            'cover_photo' => json_encode($coverPhotoName),
            'file' => json_encode($fileData),
        ]);

        return redirect()->route('courses.index')->with('success', 'Course created successfully.');
    }

    public function edit(Course $course)
    {
        $teachers = Teacher::all();

        return view('courses.edit', compact('course', 'teachers'));
    }

    public function update(Request $request, Course $course)
    {
        $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'course_name' => 'required|string|max:255',
            'cover_photo' => 'nullable|image|mimes:jpg,jpeg,png,jfif|max:2048',
            'description' => 'nullable|string',
            'file' => 'nullable|array',
            'file.*' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt|max:10240',
        ]);

        $data = [
            'teacher_id' => $request->teacher_id,
            'course_name' => $request->course_name,
            'description' => $request->description,
        ];

        if ($request->hasFile('cover_photo')) {
            // 💡 JSON ဖြစ်နေတဲ့အတွက် မဖျက်ခင် စာသားအစစ်ရအောင် json_decode အရင်လုပ်ရပါမယ်
            $oldCover = json_decode($course->cover_photo, true) ?: $course->cover_photo;

            if ($oldCover && file_exists(public_path('images/courses/'.$oldCover))) {
                @unlink(public_path('images/courses/'.$oldCover));
            }
            File::where('course_id', $course->id)->where('file_name', $oldCover)->delete();

            $file = $request->file('cover_photo');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('images/courses'), $filename);

            // 💡 သိမ်းတဲ့အခါမှာလည်း JSON Format အမှန်ဖြစ်အောင် json_encode ပြန်လုပ်ပါတယ်
            $data['cover_photo'] = json_encode($filename);

            File::create([
                'course_id' => $course->id,
                'file_path' => 'images/courses/'.$filename,
                'file_name' => $filename,
            ]);
        }

        $attachedFiles = json_decode($course->file, true) ?? [];

        if ($request->hasFile('file')) {
            foreach ($request->file('file') as $file) {
                if ($file->isValid()) {
                    $originalName = $file->getClientOriginalName();
                    $filename = time().'_'.uniqid().'_'.$originalName;
                    $file->move(public_path('files'), $filename);
                    $attachedFiles[] = $filename;

                    File::create([
                        'course_id' => $course->id,
                        'file_path' => 'files/'.$filename,
                        'file_name' => $filename,
                    ]);
                }
            }
        }

        $data['file'] = json_encode($attachedFiles);
        $course->update($data);

        return redirect()->route('courses.index')->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course)
    {
        // 💡 ဖျက်တဲ့အခါမှာလည်း JSON string ကို အရင် decode လုပ်ပါတယ်
        $oldCover = json_decode($course->cover_photo, true) ?: $course->cover_photo;
        if ($oldCover && file_exists(public_path('images/courses/'.$oldCover))) {
            @unlink(public_path('images/courses/'.$oldCover));
        }

        $fileArray = json_decode($course->file, true);
        if (! empty($fileArray) && is_array($fileArray)) {
            foreach ($fileArray as $fileName) {
                if (file_exists(public_path('files/'.$fileName))) {
                    @unlink(public_path('files/'.$fileName));
                }
            }
        }

        File::where('course_id', $course->id)->delete();
        $course->delete();

        return redirect()->back()->with('success', 'Course and all related files deleted successfully.');
    }

    public function viewFile($filename)
    {
        $filePath = public_path('files/'.$filename);

        if (! file_exists($filePath)) {
            abort(404, 'File not found.');
        }

        $mimeType = mime_content_type($filePath);

        return response()->file($filePath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="'.$filename.'"',
        ]);
    }
}
