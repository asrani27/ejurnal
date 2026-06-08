<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isEditor();
    }

    public function rules(): array
    {
        return [
            'note' => 'required|string|min:5|max:2000',
            'is_visible_author' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'note.required' => 'Catatan harus diisi.',
            'note.min' => 'Catatan minimal 5 karakter.',
            'note.max' => 'Catatan maksimal 2000 karakter.',
        ];
    }
}