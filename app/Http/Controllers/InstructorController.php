<?php

namespace App\Http\Controllers;

use App\Models\Instructor;
use App\Http\Requests\InstructorRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InstructorController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $instructors = Instructor::when($search, function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")->orWhere('specialization', 'like', "%{$search}%");
        })->latest()->paginate(10);

        return view('instructors.index', compact('instructors', 'search'));
    }

    public function create() { return view('instructors.create'); }

    public function store(InstructorRequest $request)
    {
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('instructors', 'public');
        }

        Instructor::create([
            'name'           => $request->name,
            'email'          => $request->email,
            'phone'          => $request->phone,
            'specialization' => $request->specialization,
            'photo'          => $photoPath,
        ]);

        return redirect()->route('instructors.index')->with('success', 'Instructor created successfully.');
    }

    public function edit(Instructor $instructor) { return view('instructors.edit', compact('instructor')); }

    public function update(InstructorRequest $request, Instructor $instructor)
    {
        $photoPath = $instructor->photo;//إذا لم يرفع صورة جديدة:احتفظ بالصورة القديمة
        if ($request->hasFile('photo')) {
            if ($instructor->photo) { Storage::disk('public')->delete($instructor->photo); }
            $photoPath = $request->file('photo')->store('instructors', 'public');
        }

        $instructor->update([
            'name'           => $request->name,
            'email'          => $request->email,
            'phone'          => $request->phone,
            'specialization' => $request->specialization,
            'photo'          => $photoPath,
        ]);

        return redirect()->route('instructors.index');
    }

    public function destroy(Instructor $instructor)
    {
        if ($instructor->photo) { Storage::disk('public')->delete($instructor->photo); }
        $instructor->delete();
        return back();
    }
}