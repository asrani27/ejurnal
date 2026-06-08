<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isEditor() || $this->user()->isReviewer();
    }

    public function rules(): array
    {
        return [
            'score' => 'nullable|numeric|min:0|max:100',
            'decision' => 'required|in:approved,minor_revision,major_revision,rejected',
            'comments' => 'required|string',
        ];
    }
}
