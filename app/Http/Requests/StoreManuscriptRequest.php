<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreManuscriptRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'abstract' => 'required|string|min:100',
            'category_id' => 'required|exists:categories,id',
            'review_type' => 'required|in:single_blind,double_blind',
            'open_access' => 'boolean',
            'manuscript_file' => 'required|file|mimes:pdf|max:2048',
            'keywords' => 'array',
            'keywords.*' => 'string|max:100',
            'authors' => 'array',
            // Only validate filled author entries - skip empty ones
            'authors.*.name' => 'nullable|string|max:255|required_with:authors.*.email',
            'authors.*.email' => 'nullable|email|max:255|required_with:authors.*.name',
            'authors.*.institution' => 'nullable|string|max:255',
            'authors.*.is_corresponding' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul naskah wajib diisi.',
            'title.max' => 'Judul naskah maksimal 255 karakter.',
            'abstract.required' => 'Abstrak wajib diisi.',
            'abstract.min' => 'Abstrak minimal 100 karakter.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'review_type.required' => 'Tipe review wajib dipilih.',
            'review_type.in' => 'Tipe review tidak valid.',
            'manuscript_file.required' => 'File naskah wajib diunggah.',
            'manuscript_file.mimes' => 'File naskah harus berformat PDF.',
            'manuscript_file.max' => 'Ukuran file naskah maksimal 2 MB.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Filter out empty author entries before validation
        if ($this->has('authors')) {
            $authors = $this->input('authors');
            $filteredAuthors = [];
            
            foreach ($authors as $key => $author) {
                // Only include author if it has a name or email
                if (!empty($author['name']) || !empty($author['email'])) {
                    $filteredAuthors[$key] = $author;
                }
            }
            
            $this->merge(['authors' => $filteredAuthors]);
        }
    }
}
