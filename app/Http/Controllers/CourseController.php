<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\File;
use App\Models\File as FileModel;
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

        $course = Course::create([
            'teacher_id' => $request->teacher_id,
            'course_name' => $request->course_name,
            'description' => $request->description,
            'cover_photo' => json_encode($coverPhotoName),
            'file' => json_encode($fileData),
        ]);

        if ($coverPhotoName) {
            File::create([
                'course_id' => $course->id,
                'file_path' => 'images/courses/'.$coverPhotoName,
                'file_name' => $coverPhotoName,
                'extension' => pathinfo($coverPhotoName, PATHINFO_EXTENSION),
            ]);
        }

        if (! empty($fileData)) {
            foreach ($fileData as $fileName) {
                File::create([
                    'course_id' => $course->id,
                    'file_path' => 'files/'.$fileName,
                    'file_name' => $fileName,
                    'extension' => pathinfo($fileName, PATHINFO_EXTENSION),
                ]);
            }
        }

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

            $oldCover = json_decode($course->cover_photo, true) ?: $course->cover_photo;

            if ($oldCover) {
                if (file_exists(public_path('images/courses/'.$oldCover))) {
                    @unlink(public_path('images/courses/'.$oldCover));
                }

                File::where('course_id', $course->id)
                    ->where('file_name', $oldCover)
                    ->delete();
            }

            $file = $request->file('cover_photo');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('images/courses'), $filename);

            $data['cover_photo'] = $filename;

            File::create([
                'course_id' => $course->id,
                'file_path' => 'images/courses/'.$filename,
                'file_name' => $filename,
                'extension' => pathinfo($filename, PATHINFO_EXTENSION), // 👈 extension ပါ တစ်ခါတည်းထည့်မယ်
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
                        'extension' => pathinfo($filename, PATHINFO_EXTENSION), // 👈 extension ပါ တစ်ခါတည်းထည့်မယ်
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

    public function deleteFile(Course $course, $filename)
    {
        $files = json_decode($course->file, true) ?? [];

        if (($key = array_search($filename, $files)) !== false) {

            if (file_exists(public_path('files/'.$filename))) {
                @unlink(public_path('files/'.$filename));
            }

            unset($files[$key]);

            $course->update(['file' => json_encode(array_values($files))]);

            FileModel::where('course_id', $course->id)
                ->where('file_name', $filename)
                ->delete();

            return response()->json(['success' => true, 'message' => 'File deleted successfully.']);
        }

        return response()->json(['success' => false, 'message' => 'File not found.'], 404);
    }
}
