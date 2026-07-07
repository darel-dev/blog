<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

use Illuminate\Validation\Rule;

class CommentStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [

            'body' => ['required', 'string', 'max:1000'],
            
            'parent_id' => ['nullable', 'exists:comments,id'],
        ];

        if (!auth()->check()) {

            $rules['guest_name'] = ['required', 'string', 'max:255'];

            $rules['guest_email'] = ['required', 'email', 'max:255'];
        }

        return $rules;
    }
}