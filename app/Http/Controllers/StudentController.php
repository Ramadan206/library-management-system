<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $students = Student::search($request->query('q'))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => ['required', 'integer', 'min:1', 'unique:students,student_id'],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:100', 'unique:students,email'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        Student::create($data);

        return redirect()->route('students.index')->with('success', __('تم تسجيل الطالب بنجاح.'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:100',
                Rule::unique('students', 'email')->ignore($student->student_id, 'student_id')],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $student->update($data);

        return redirect()->route('students.index')->with('success', __('تم تعديل بيانات الطالب.'));
    }

    public function destroy(Student $student)
    {
        if ($student->loans()->exists()) {
            return back()->with('error', __('لا يمكن حذف طالب لديه عمليات استعارة مسجلة.'));
        }

        $student->delete();

        return redirect()->route('students.index')->with('success', __('تم حذف الطالب.'));
    }
}
