<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProdukRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $id = $this->route('id');

        return [
            'category_id' => 'sometimes|exists:categories,id',
            'name'        => 'sometimes|string|max:200',
            'code'        => 'sometimes|string|max:50|unique:products,code,' . $id,
            'is_active'   => 'nullable|boolean',
            'img'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }
}
