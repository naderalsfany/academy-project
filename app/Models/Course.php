<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // استدعاء حزمة الحذف المؤقت
use LogsActivity;

class Course extends Model
{
    use SoftDeletes; // تفعيل ميزة الحذف المؤقت

    /**
     * الحقول المسموح بتعبئتها وإدخالها لقاعدة البيانات جماعياً.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'description',
        'price',
        'start_date',
        'end_date',
        'image',
        'instructor_id',
    ];

    /**
     * علاقة الكورس بالمدرس (كل كورس ينتمي لمدرس واحد).
     */
    public function instructor()
    {
        return $this->belongsTo(Instructor::class);
    }

    /**
     * علاقة الكورس بالطلاب (الكورس الواحد يحتوي على العديد من الطلاب عبر جدول التسجيل).
     */
    public function students()
    {
        return $this->belongsToMany(
            Student::class,
            'enrollments'
        );
    }


    public function getActivitylogOptions()
{
    return LogOptions::defaults()

        ->logAll();
}
}