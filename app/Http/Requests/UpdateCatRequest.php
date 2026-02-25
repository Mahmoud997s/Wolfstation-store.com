<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCatRequest extends FormRequest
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
        $catid = $this->route('catid') ?? $this->route('cat');
        
        return [
            'home_id' => 'required|exists:homes,id',
            'title' => 'required|string|max:255',
            'describe' => 'required|string|max:1000',
            'kyword' => 'required|string',
            'name' => 'required|string|max:255',
            'url' => 'required|string|max:255|unique:cats,url,' . $catid . ',cat_id',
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
            'home_id.required' => 'حقل الموقع مطلوب',
            'home_id.exists' => 'الموقع المحدد غير صالح',
            'title.required' => 'حقل العنوان مطلوب',
            'title.max' => 'يجب ألا يزيد العنوان عن 255 حرف',
            'describe.required' => 'حقل الوصف مطلوب',
            'describe.max' => 'يجب ألا يزيد الوصف عن 1000 حرف',
            'kyword.required' => 'حقل الكلمات المفتاحية مطلوب',
            'name.required' => 'حقل اسم القسم مطلوب',
            'name.max' => 'يجب ألا يزيد اسم القسم عن 255 حرف',
            'url.required' => 'حقل الرابط مطلوب',
            'url.max' => 'يجب ألا يزيد الرابط عن 255 حرف',
            'url.unique' => 'هذا الرابط مستخدم بالفعل',
            'text.string' => 'يجب أن يكون النص نصيًا',
            'img.image' => 'يجب أن يكون الملف صورة',
            'img.mimes' => 'الصيغ المدعومة: JPG, PNG, GIF, WEBP',
            'img.max' => 'أقصى حجم للصورة 2 ميجابايت'
        ];
    }
}
