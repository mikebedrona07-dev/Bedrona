<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
class StudentController extends Controller
{
   
    public function index()
    {
        $students = Student::orderByDesc('created_at')->get();

        return view('students', compact('students'));
    }

 
    public function create()
    {
      return view('Create_Student');
    }
    
   public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:students,email',
        'course' => 'required',
        'year_level' => 'required',
    ]);

    Student::create([
        'name' => $request->name,
        'email' => $request->email,
        'course' => $request->course,
        'year_level' => $request->year_level,
    ]);

    return redirect()->back()->with('success', 'Student added successfully!');
}

 
    public function show(string $id)
    {
        
    }


    public function edit(Student $student)
    {
        return view('Edit_Student', compact('student'));
    }


    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'course' => 'required',
            'year_level' => 'required',
        ]);

        $student->update([
            'name' => $request->name,
            'email' => $request->email,
            'course' => $request->course,
            'year_level' => $request->year_level,
        ]);

        return redirect()->route('students.index')->with('success', 'Student updated successfully!');
    }

   
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
    }
}
