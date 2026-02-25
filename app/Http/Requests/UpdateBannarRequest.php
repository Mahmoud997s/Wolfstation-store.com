<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBannarRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'link' => 'required|string',
            'describe' => 'nullable|string',
            'img' => 'nullable|image',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'link.required' => 'حقل الرابط مطلوب',
            'link.string' => 'يجب أن يكون الرابط نصيًا',
            'describe.string' => 'يجب أن يكون الوصف نصيًا',
            'img.required' => 'حقل الصورة مطلوب',
            'img.image' => 'الملف المرفوع يجب أن يكون صورة',
        ];
    }
}
