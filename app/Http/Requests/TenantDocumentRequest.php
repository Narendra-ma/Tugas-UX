<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TenantDocumentRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'category' => ['required', Rule::in(['perjanjian', 'identitas'])],
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ];
    }
}
