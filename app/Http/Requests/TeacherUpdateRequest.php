<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TeacherUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $teacherId = $this->route('teacher') ? $this->route('teacher')->id : null;

        return [
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('teachers', 'email')->ignore($teacherId),
                Rule::unique('students', 'email'),
            ],

            'phone' => [
                'required',
                // 'string',
                // 'min:7',
                // 'max:11',
                Rule::unique('teachers', 'phone')->ignore($teacherId),
                Rule::unique('students', 'phone'),
                'regex:/^09\d{5,9}$/',
            ],

            'department' => 'required|string|max:255',
        ];
    }
}
