<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role'     => 'required|in:admin,user',
            'origin'   => 'nullable|string|max:255'
        ];

        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $userId = $this->route('user')->id;

            $rules['email']    = 'required|email|unique:users,email,' . $userId;
            $rules['password'] = 'nullable|string|min:8';
            $rules['origin']   = 'nullable|string|max:255';
        }

        return $rules;
    }
}
