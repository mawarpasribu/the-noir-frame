<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class UserRegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'      => 'required|string|max:100',
            'username'  => 'required|string|max:100',
            'password'  => 'required|string|max:100',
            'role'      => 'sometimes|string|in:admin,user,superadmin',
        ];
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response([
            'errors' => $validator->getMessageBag()
        ], 400));
    }

    public function prepareForValidation()
    {
        $this->merge([
            'name' => trim($this->name),
            'username' => trim($this->username),
            'password' => trim($this->password),
            'role' => trim($this->role) ?? 'user',
        ]);
    }
}
