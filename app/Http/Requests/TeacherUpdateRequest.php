<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TeacherUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // ⚠️ ဒီနေရာမှာ false ဖြစ်နေရင် true ပြောင်းပေးဖို့ မမေ့ပါနဲ့ဗျာ
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Route ထဲကနေ လက်ရှိပြင်မယ့် teacher ID ကို လှမ်းယူခြင်း
        $teacherId = $this->route('teacher') ? $this->route('teacher')->id : null;

        return [
            'name' => 'required|string|max:255',

            // 💡 အဓိက အသက်အပိုင်း - Update လုပ်တဲ့အခါ လက်ရှိဆရာ့ရဲ့ အီးမေးလ်အဟောင်းကို ထပ်နေတယ်လို့ မသတ်မှတ်အောင် Ignore လုပ်ခိုင်းတာပါ
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('teachers', 'email')->ignore($teacherId),
            ],

            'phone' => 'required|string|max:20',
            'department' => 'required|string|max:255',
        ];
    }
}
