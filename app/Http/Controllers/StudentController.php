<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(): View
    {
        $students = Student::latest()->paginate(10);

        return view('students.index', compact('students'));
    }

    public function create(): View
    {
        return view('students.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => [
                'required',
                'string',
                'max:50',
                Rule::unique('students', 'student_id'),
            ],
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students', 'email'),
            ],
            'mobile_number' => [
                'required',
                'regex:/^[0-9]{10,15}$/',
            ],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'gender' => [
                'required',
                Rule::in(['Male', 'Female', 'Prefer not to say']),
            ],
            'program' => [
                'required',
                Rule::in(['BSIT', 'BSCS', 'BSIS', 'BSEMC']),
            ],
            'year_level' => ['required', 'integer', 'between:1,4'],
            'address' => ['required', 'string', 'max:1000'],
            'profile_picture' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ]);

        $validated['profile_picture'] = $request
            ->file('profile_picture')
            ->store('student-profiles', 'public');

        $student = Student::create($validated);

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student registered successfully!');
    }

    public function show(Student $student): View
    {
        return view('students.show', compact('student'));
    }
}