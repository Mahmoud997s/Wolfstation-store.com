<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBabRequest extends FormRequest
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
        $id = $this->route('id') ?? $this->route('bab');
        
        return [
            'cat_id' => 'required|exists:cats,cat_id',
            'title' => 'required|string|max:255',
            'describe' => 'required|string|max:1000',
            'kyword' => 'required|string',
            'name' => 'required|string|max:255',
            'url' => 'required|string|max:255|unique:babs,url,' . $id . ',bab_id',
            'text' => 'nullable|string',
            'img' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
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
            'describe.required' => 'حقل الوصف مطلوب',
            'kyword.required' => 'حقل الكلمات المفتاحية مطلوب',
            'name.required' => 'حقل الاسم مطلوب',
            'url.required' => 'حقل الرابط مطلوب',
            'url.unique' => 'هذا الرابط مستخدم من قبل',
            'img.image' => 'يجب أن يكون الملف صورة',
            'img.mimes' => 'الصيغ المدعومة: JPG, PNG, GIF, WEBP',
            'img.max' => 'أقصى حجم للصورة 2 ميجابايت'
        ];
    }
}
