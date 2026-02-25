<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderItemRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'text_msg' => 'nullable|string',
            'anser' => 'nullable|string',
            'title_post' => 'nullable|string',
            'cost' => 'nullable|numeric',
            'delivery_file' => 'nullable|file|max:10240', // Max 10MB
        ];
    }
}
