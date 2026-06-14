<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Instructor;
use App\Http\Requests\CourseRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; 
use Illuminate\Support\Facades\File; // أضفنا هذا الكلاس للتعامل مع الملفات والمجلدات
use ZipArchive;

class CourseController extends Controller
{
    /**
     * المرحلة 5: عرض قائمة الكورسات مع البحث والصفحات
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $courses = Course::with('instructor')
            ->when($search, function($q) use ($search){
                $q->where('title', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);

        return view('courses.index', compact('courses', 'search'));
    }

    /**
     * المرحلة 6: عرض صفحة إنشاء كورس جديد
     */
    public function create()
    {
        $instructors = Instructor::all();

        return view('courses.create', compact('instructors'));
    }

    /**
     * المرحلة 7: حفظ الكورس الجديد في قاعدة البيانات
     */
    public function store(CourseRequest $request)
    {
        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('courses', 'public');
        }

        Course::create([
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'instructor_id' => $request->instructor_id,
            'image' => $imagePath
        ]);

        return redirect()->route('courses.index')->with('success', 'Course Created');
    }

    /**
     * لعرض كورس واحد (يمكن تركها فارغة أو تفعيلها لاحقاً)
     */
    public function show(Course $course)
    {
        //
    }

    /**
     * المرحلة 8: عرض صفحة تعديل كورس حالي
     */
    public function edit(Course $course)
    {
        $instructors = Instructor::all();

        return view('courses.edit', compact('course', 'instructors'));
    }

    /**
     * المرحلة 9: تحديث بيانات الكورس في قاعدة البيانات
     */
    public function update(CourseRequest $request, Course $course)
    {
        $imagePath = $course->image;

        if($request->hasFile('image'))
        {
            // حذف الصورة القديمة إذا كانت موجودة
            if($course->image && Storage::disk('public')->exists($course->image))
            {
                Storage::disk('public')->delete($course->image);
            }

            $imagePath = $request->file('image')->store('courses', 'public');
        }

        $course->update([
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'instructor_id' => $request->instructor_id,
            'image' => $imagePath
        ]);

        return redirect()->route('courses.index');
    }

    /**
     * المرحلة 10: حذف الكورس (سيتحول لحذف مؤقت بسبب الـ SoftDeletes)
     */
    public function destroy(Course $course)
    {
        $course->delete();

        return back();
    }

    /**
     * تصدير الكورسات والصور كملف ZIP
     */
    public function export()
    {
        $zip = new ZipArchive;
        $fileName = 'courses_backup.zip';
        $zipPath = storage_path('app/' . $fileName);

        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            $courses = Course::all();
            $data = [];

            foreach ($courses as $course) {
                $imageName = null;
                
                if ($course->image && Storage::disk('public')->exists($course->image)) {
                    $imageName = basename($course->image);
                    $imageFullPath = storage_path('app/public/' . $course->image);
                    $zip->addFile($imageFullPath, 'images/' . $imageName);
                }

                // تجميع كل بيانات الكورس المطلوبة
                $data[] = [
                    'title'         => $course->title,
                    'description'   => $course->description,
                    'price'         => $course->price,
                    'start_date'    => $course->start_date,
                    'end_date'      => $course->end_date,
                    'instructor_id' => $course->instructor_id,
                    'image'         => $imageName,
                ];
            }

            $zip->addFromString('data.json', json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
            $zip->close();

            return response()->download($zipPath)->deleteFileAfterSend(true);
        }

        return back()->with('error', 'حدث خطأ أثناء إنشاء الملف المضغوط.');
    }

    /**
     * استيراد الكورسات والصور من ملف ZIP
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:zip|max:10240', // التأكد أن الملف ZIP
        ]);

        $zip = new ZipArchive;
        $file = $request->file('file');
        
        if ($zip->open($file->path()) === TRUE) {
            $extractPath = storage_path('app/temp_unzip_' . uniqid());
            $zip->extractTo($extractPath);
            $zip->close();

            if (File::exists($extractPath . '/data.json')) {
                $jsonString = File::get($extractPath . '/data.json');
                $coursesData = json_decode($jsonString, true);

                foreach ($coursesData as $row) {
                    $savedImagePath = null;

                    if (!empty($row['image'])) {
                        $extractedImage = $extractPath . '/images/' . $row['image'];
                        
                        if (File::exists($extractedImage)) {
                            $newImageName = 'courses/' . uniqid() . '_' . $row['image'];
                            Storage::disk('public')->put($newImageName, File::get($extractedImage));
                            $savedImagePath = $newImageName;
                        }
                    }

                    // إدخال البيانات كاملة في قاعدة البيانات
                    Course::create([
                        'title'         => $row['title'],
                        'description'   => $row['description'],
                        'price'         => $row['price'],
                        'start_date'    => $row['start_date'],
                        'end_date'      => $row['end_date'],
                        'instructor_id' => $row['instructor_id'],
                        'image'         => $savedImagePath,
                    ]);
                }
            }

            File::deleteDirectory($extractPath);

            return back()->with('success', 'تم استيراد الكورسات بنجاح!');
        }

        return back()->with('error', 'فشل في قراءة الملف المضغوط.');
    }
}