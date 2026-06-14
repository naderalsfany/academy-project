<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InstructorRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'           => 'required|string|max:255',
            'email'          => 'required|email|unique:instructors,email,' . ($this->instructor ? $this->instructor->id : ''),
            //تجاهل السجل الحالي
            
            'phone'          => 'required|string',
            'specialization' => 'required|string|max:255',
            'photo'          => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ];
    }
}