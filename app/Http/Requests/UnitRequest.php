<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UnitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        if ($this->isMethod('POST')) {
            return [
                'item_id'     => 'required|exists:items,id',
                'location_id' => 'required|exists:locations,id',
                'quantity'    => 'required|integer|min:1|max:100',
            ];
        }
        
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            return [
                'location_id' => 'sometimes|exists:locations,id',
                'condition'   => 'sometimes|in:good,broken',
                'status'      => 'sometimes|in:available,reserved,borrowed,used,repaired'
            ];
        }

        return [];
    }
}
