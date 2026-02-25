<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePostRequest extends FormRequest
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
        $postid = $this->route('postid') ?? $this->route('post');

        return [
            'bab_id' => 'required|exists:babs,bab_id',
            'title' => 'required|string|min:55|max:70',
            'describe' => 'required|string|min:145|max:165',
            'kyword' => 'required|string',
            'name' => 'required|string|max:255',
            'url' => 'required|string|max:255|unique:posts,url,' . $postid . ',post_id',
            'text' => 'required|string',
            'iframe' => 'nullable|string',
            'iframe2' => 'nullable|string',
            'sales_count' => 'nullable|integer',
            'img' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4048',
            'imgdes' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4048',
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
            'bab_id.required' => 'حقل القسم الفرعي مطلوب',
            'bab_id.exists' => 'القسم الفرعي المحدد غير صالح',
            'title.required' => 'حقل العنوان مطلوب',
            'title.min' => 'يجب ألا يقل العنوان عن 55 حرف',
            'title.max' => 'يجب ألا يزيد العنوان عن 70 حرف',
            'describe.required' => 'حقل الوصف مطلوب',
            'describe.min' => 'يجب ألا يقل الوصف عن 145 حرف',
            'describe.max' => 'يجب ألا يزيد الوصف عن 165 حرف',
            'kyword.required' => 'حقل الكلمات المفتاحية مطلوب',
            'name.required' => 'حقل اسم المنشور مطلوب',
            'name.max' => 'يجب ألا يزيد اسم المنشور عن 255 حرف',
            'url.required' => 'حقل الرابط مطلوب',
            'url.max' => 'يجب ألا يزيد الرابط عن 255 حرف',
            'url.unique' => 'هذا الرابط مستخدم بالفعل',
            'text.required' => 'حقل النص مطلوب'
        ];
    }
}
