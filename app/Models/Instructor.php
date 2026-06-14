<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Instructor extends Model
{
    /**
     * الحقول المسموح بتعبئتها جماعياً للمدربين
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'specialization',
        'photo'
    ];

    /**
     * العلاقة مع الكورسات
     */
    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}