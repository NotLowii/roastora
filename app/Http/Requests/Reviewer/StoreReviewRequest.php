<?php

namespace App\Http\Requests\Reviewer;

use Illuminate\Foundation\Http\FormRequest;

class StoreReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'overall_score' => [
                'required',
                'integer',
                'between:1,10',
            ],

            'comment' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'badge_ids' => [
                'nullable',
                'array',
            ],

            'badge_ids.*' => [
                'integer',
                'distinct',
                'exists:badges,id',
            ],

            'status' => [
                'nullable',
                'in:draft,published',
            ],
        ];
    }
}