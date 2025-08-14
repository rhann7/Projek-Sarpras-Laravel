<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReturningRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'borrowing_id'      => 'required|exists:borrowings,id',
            'description'       => 'nullable|string',
            'details'           => 'required|array',
            'details.*.unit_id' => 'required|integer',
            'details.*.status'  => 'required|in:returned,used'
        ];
    }
}
