<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class CrudController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'roll_no' => 'required',
            'phone' => 'required|numeric',
            'address' => 'required',
            'batch' => 'required',
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')->with('success','Student added successfully.');
    }

      public function edit(Student $student)
        {
            return view('students.update', compact('student'));
        }

    public function update(Request $request, Student $student)
        {
            $request->validate([
                'name' => 'required',
                'roll_no' => 'required',
                'phone' => 'required',
                'address' => 'required',
                'batch' => 'required',
            ]);
            $student->update($request->all());
            return redirect()->route('students.index')->with('success','Student updated successfully.');
        }

    public function destroy(Student $student)
        {
            $student->delete();
            return redirect()->route('students.index')->with('success','Student deleted successfully.');
        }
}
