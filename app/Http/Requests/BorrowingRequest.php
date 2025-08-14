<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BorrowingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cart_id'     => 'required|exists:carts,id',
            'borrowed_at' => 'required|date|after_or_equal:date',
            'returned_at' => 'nullable|date|after:borrowed_at',
            'description' => 'nullable|string|max:255'
        ];
    }
}
