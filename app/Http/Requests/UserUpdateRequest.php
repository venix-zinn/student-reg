<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule; // 💡 ဒီကောင်က class ရဲ့ အပေါ်မှာ ရှိနေရပါမယ်

class UserUpdateRequest extends FormRequest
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
     */
    public function rules(): array
    {
        // URL ကနေ ပြင်မယ့် user id ကို လှမ်းယူတာပါ (/users/7 ဆိုရင် id = 7 ကို ရမယ်)
        $userId = $this->route('user') ? $this->route('user')->id : $this->segment(2);

        return [
            'name' => 'required|string|max:255',
            'role_id' => 'required|exists:roles,id',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($userId), // 💡 ဒီနေရာမှာ Rule ကို သုံးနိုင်ပါပြီ
            ],
            'password' => 'nullable|string|min:6',
        ];
    }
}
