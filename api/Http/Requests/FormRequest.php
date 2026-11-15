<?php

namespace Api\Http\Requests;

use Illuminate\Foundation\Http\FormRequest as BaseFormRequest;

class FormRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'form_type' => 'required|string|in:contact,request',
            'name' => 'required|string',
            'surname' => 'required|string',
            'email' => 'required|email',
            'phone' => 'nullable|string',
            'message' => 'nullable|string',
            'attachments.*' => 'nullable|file|max:10240|mimes:jpeg,png,gif,pdf,doc,docx',
        ];
    }
}