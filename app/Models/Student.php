<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    /**
     * الحقول المسموح بتعبئتها جماعياً للطلاب
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'photo'
    ];

    /**
     * العلاقة مع الكورسات
     */
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'enrollments');
    }
}