<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name'        => 'required|string|max:255',
            'brand'       => 'required|string|max:255',
            'origin'      => 'required|string|max:255',
            'reusable'    => 'required|in:0,1',
            'category_id' => 'required|exists:categories,id',
        ];

        if ($this->isMethod('POST')) {
            $rules['image'] = 'required|image|max:2048';
        }

        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['image'] = 'nullable|image|max:2048';
        }

        return $rules;
    }
}
