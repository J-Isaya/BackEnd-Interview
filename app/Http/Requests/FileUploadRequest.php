<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FileUploadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'file' => [
                'required',
                'file',
                'max:10240',
                'mimes:jpg,jpeg,png,gif,pdf,doc,docx,txt,csv',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'file.mimes' => 'Only the following file types are allowed: jpg, jpeg, png, gif, pdf, doc, docx, txt, csv.',
            'file.max' => 'The file size must not exceed 10MB.',
        ];
    }
}
