<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use App\Models\Instructor;

class DashboardController extends Controller
{
    /**
     * عرض الصفحة الرئيسية للوحة التحكم مع الإحصائيات الحالية.
     */
    public function index()
    {
        return view('dashboard', [
            'courses'        => Course::count(),
            'students'       => Student::count(),
            'instructors'    => Instructor::count(),
            
            // ⬇️ التعديل الجديد: حساب الكورسات المحذوفة مؤقتاً (Soft Deleted)
            'deletedCourses' => Course::onlyTrashed()->count()
        ]);
    }
}