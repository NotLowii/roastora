<?php

namespace App\Http\Requests\Creator;

use Illuminate\Foundation\Http\FormRequest;

class StoreProjectVersionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'version_label' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:20000'],
            'live_url' => ['nullable', 'url', 'max:2048'],
            'repository_url' => ['nullable', 'url', 'max:2048'],
            'feedback_request' => ['nullable', 'string', 'max:5000'],
            'media' => ['nullable', 'array', 'max:10'],
            'media.*' => ['file', 'mimes:jpg,jpeg,png,webp,gif,mp4,webm', 'max:10240'],
        ];
    }
}
