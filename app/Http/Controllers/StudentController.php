<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller {
    public function index() {
        return view('index', ['students' => Student::all()]);
    }

    public function store(Request $request) {
        Student::create($request->validate([
            'name' => 'required',
            'email' => 'required|email'
        ]));
        return back();
    }

    public function edit(Student $student) {
        return view('edit', compact('student'));
    }

    public function update(Request $request, Student $student) {
        $student->update($request->validate([
            'name' => 'required',
            'email' => 'required|email'
        ]));
        return redirect('/');
    }

    public function destroy(Student $student) {
        $student->delete();
        return back();
    }
}