<?php

namespace App\Http\Requests\Reviewer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'scores' => ['required', 'array', 'min:1'],
            'scores.*.review_category_id' => ['required', 'integer', 'distinct', 'exists:review_categories,id'],
            'scores.*.score' => ['required', 'integer', 'between:1,10'],
            'scores.*.comment' => ['nullable', 'string', 'max:2000'],
            'badge_ids' => ['nullable', 'array'],
            'badge_ids.*' => ['integer', 'distinct', 'exists:badges,id'],
            'comment' => ['nullable', 'string', 'max:5000'],
            'status' => ['nullable', 'in:draft,published'],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            $hasLowScore = collect($this->input('scores', []))->contains(fn (array $score): bool => ($score['score'] ?? 10) <= 3);

            if ($hasLowScore && blank($this->input('comment'))) {
                $validator->errors()->add('comment', 'Explain reviews that include a score of 3 or below.');
            }
        }];
    }
}
