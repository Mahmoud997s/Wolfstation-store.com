<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBabRequest extends FormRequest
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
            'cat_id' => 'required|exists:cats,cat_id',
            'title' => 'required|string|max:255',
            'describe' => 'required|string|max:1000',
            'kyword' => 'required|string',
            'name' => 'required|string|max:255',
            'url' => 'required|string|max:255|unique:babs,url',
            'text' => 'nullable|string'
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
            'cat_id.required' => 'حقل القسم الرئيسي مطلوب',
            'cat_id.exists' => 'القسم المحدد غير صالح',
            'title.required' => 'حقل العنوان مطلوب',
            'title.string' => 'يجب أن يكون العنوان نصًا',
            'title.max' => 'يجب ألا يزيد العنوان عن 255 حرفًا',
            'describe.required' => 'حقل الوصف مطلوب',
            'describe.string' => 'يجب أن يكون الوصف نصًا',
            'describe.max' => 'يجب ألا يزيد الوصف عن 1000 حرف',
            'kyword.required' => 'حقل الكلمات المفتاحية مطلوب',
            'kyword.string' => 'يجب أن تكون الكلمات المفتاحية نصًا',
            'name.required' => 'حقل الاسم مطلوب',
            'name.string' => 'يجب أن يكون الاسم نصًا',
            'name.max' => 'يجب ألا يزيد الاسم عن 255 حرفًا',
            'url.required' => 'حقل الرابط مطلوب',
            'url.string' => 'يجب أن يكون الرابط نصًا',
            'url.max' => 'يجب ألا يزيد الرابط عن 255 حرفًا',
            'url.unique' => 'هذا الرابط مستخدم من قبل',
            'text.string' => 'يجب أن يكون النص نصًا'
        ];
    }
}
