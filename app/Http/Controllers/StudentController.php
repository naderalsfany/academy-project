<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $students = Student::when($search, function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%");
        })->latest()->paginate(10);

        return view('students.index', compact('students', 'search'));
    }

    public function create() { return view('students.create'); }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'phone' => 'required',
            'photo' => 'nullable|image|max:2048'
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) { $photoPath = $request->file('photo')->store('students', 'public'); }

        Student::create([
            'name'  => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'photo' => $photoPath,
        ]);

        return redirect()->route('students.index');
    }

    public function edit(Student $student) { return view('students.edit', compact('student')); }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,'.$student->id,
            'phone' => 'required',
            'photo' => 'nullable|image|max:2048'
        ]);

        $photoPath = $student->photo;
        if ($request->hasFile('photo')) {
            if ($student->photo) { Storage::disk('public')->delete($student->photo); }
            $photoPath = $request->file('photo')->store('students', 'public');
        }

        $student->update([
            'name'  => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'photo' => $photoPath,
        ]);

        return redirect()->route('students.index');
    }

    public function destroy(Student $student)
    {
        if ($student->photo) { Storage::disk('public')->delete($student->photo); }
        $student->delete();
        return back();
    }
}