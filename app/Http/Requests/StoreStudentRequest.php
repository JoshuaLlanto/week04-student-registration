<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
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
        ];
    }

    public function messages(): array
    {
        return [
            'student_id.required' => 'The student ID is required.',
            'student_id.unique' => 'This student ID is already registered.',
            'first_name.required' => 'The first name is required.',
            'last_name.required' => 'The last name is required.',
            'email.required' => 'The email address is required.',
            'email.email' => 'Enter a valid email address.',
            'email.unique' => 'This email address is already registered.',
            'mobile_number.regex' => 'The mobile number must contain 10 to 15 digits only.',
            'date_of_birth.before' => 'The date of birth must be before today.',
            'gender.in' => 'Select a valid gender option.',
            'program.in' => 'Select a valid academic program.',
            'year_level.between' => 'The year level must be between 1 and 4.',
            'profile_picture.required' => 'A profile picture is required.',
            'profile_picture.image' => 'The uploaded file must be an image.',
            'profile_picture.mimes' => 'The profile picture must be a JPG, JPEG, or PNG file.',
            'profile_picture.max' => 'The profile picture must not exceed 2 MB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'student_id' => 'student ID',
            'first_name' => 'first name',
            'middle_name' => 'middle name',
            'last_name' => 'last name',
            'mobile_number' => 'mobile number',
            'date_of_birth' => 'date of birth',
            'year_level' => 'year level',
            'profile_picture' => 'profile picture',
        ];
    }
}