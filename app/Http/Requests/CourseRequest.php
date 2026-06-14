<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CourseRequest extends FormRequest
{
    /**
     * تحديد ما إذا كان المستخدم مخولاً لإجراء هذا الطلب.
     */
    public function authorize(): bool
    {
        return true; 
    }

    /**
     * قواعد التحقق التي سيتم تطبيقها على المدخلات.
     */
    public function rules(): array
    {
        return [
            'title' => 'required|max:255',
            'description' => 'required',
            'price' => 'required|numeric',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'instructor_id' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ];
    }
}