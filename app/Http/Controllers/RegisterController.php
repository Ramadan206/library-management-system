<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function show()
    {
        return view('auth.register');
    }

    /** A student creates an account only if the ID + email match a registered student. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => ['required', 'integer', 'min:1'],
            'email' => ['required', 'email', 'max:100'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $keep = $request->only('student_id', 'email');
        $student = Student::find($data['student_id']);

        if (! $student || ! $student->email || strcasecmp($student->email, $data['email']) !== 0) {
            return back()->withInput($keep)->withErrors(['student_id' => __('student.not_matched')]);
        }

        $exists = User::where('student_id', $student->student_id)->exists()
            || User::where('email', $data['email'])->exists();

        if ($exists) {
            return back()->withInput($keep)->withErrors(['email' => __('student.account_exists')]);
        }

        $user = new User();
        $user->forceFill([
            'name' => $student->name,
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'student',
            'student_id' => $student->student_id,
        ])->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('student.dashboard')->with('success', __('student.registered_ok'));
    }
}
