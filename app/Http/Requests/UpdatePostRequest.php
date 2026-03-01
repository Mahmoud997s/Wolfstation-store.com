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
            'title' => 'required|string|min:5|max:150',
            'describe' => 'required|string|min:10|max:1000',
            'kyword' => 'required|string',
            'name' => 'required|string|max:255',
            'url' => 'required|string|max:255',
            'le' => 'required|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'iframe' => 'nullable|string',
            'iframe2' => 'nullable|string',
            'text' => 'required|string',
            'ask' => 'nullable|string|max:255',
            'sales_count' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
            'is_best_seller' => 'nullable|boolean',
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
            'title.min' => 'يجب ألا يقل العنوان عن 5 حروف',
            'title.max' => 'يجب ألا يزيد العنوان عن 150 حرف',
            'describe.required' => 'حقل الوصف مطلوب',
            'describe.min' => 'يجب ألا يقل الوصف عن 10 حروف',
            'describe.max' => 'يجب ألا يزيد الوصف عن 1000 حرف',
            'kyword.required' => 'حقل الكلمات المفتاحية مطلوب',
            'name.required' => 'حقل اسم المنشور مطلوب',
            'name.max' => 'يجب ألا يزيد اسم المنشور عن 255 حرف',
            'url.required' => 'حقل الرابط مطلوب',
            'url.max' => 'يجب ألا يزيد الرابط عن 255 حرف',
            'le.required' => 'حقل السعر الأساسي مطلوب',
            'le.numeric' => 'يجب أن يكون السعر الأساسي رقماً',
            'old_price.numeric' => 'يجب أن يكون السعر قبل الخصم رقماً',
            'text.required' => 'حقل الوصف التفصيلي مطلوب',
        ];
    }
}
