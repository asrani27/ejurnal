<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateManuscriptRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'sometimes|string|max:255',
            'abstract' => 'sometimes|string',
            'category_id' => 'sometimes|exists:categories,id',
            'review_type' => 'sometimes|in:single_blind,double_blind',
            'open_access' => 'boolean',
            'manuscript_file' => 'nullable|file|mimes:pdf|max:2048', // PDF only, max 2MB, optional for revision
            'keywords' => 'array',
            'keywords.*' => 'string|max:100',
            'authors' => 'array',
            'authors.*.name' => 'required|string|max:255',
            'authors.*.email' => 'required|email|max:255',
            'authors.*.institution' => 'nullable|string|max:255',
            'authors.*.is_corresponding' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'manuscript_file.mimes' => 'File naskah harus berformat PDF.',
            'manuscript_file.max' => 'Ukuran file naskah maksimal 2 MB.',
        ];
    }
}
