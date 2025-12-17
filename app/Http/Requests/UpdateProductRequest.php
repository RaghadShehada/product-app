<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{

public function authorize()
{
    return true;
}

public function rules()
{
    return [
        'name' => [
            'required',
            Rule::unique('products', 'name')->ignore($this->route('product')->id),
        ],
        'price' => 'required|numeric|min:1',
    ];
}

}
