<?php

namespace App\Http\Requests\Creator;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can(
            'create',
            \App\Models\Project::class
        ) ?? false;
    }

    public function rules(): array
    {
        return [

            /*
            |--------------------------------------------------------------------------
            | Project
            |--------------------------------------------------------------------------
            */

            'category_id' => [
                'nullable',
                'integer',
                'exists:categories,id',
            ],

            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'required',
                'string',
                'max:20000',
            ],

            'feedback_request' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'visibility' => [
                'required',
                Rule::in([
                    'public',
                    'private',
                ]),
            ],

            /*
            |--------------------------------------------------------------------------
            | Version
            |--------------------------------------------------------------------------
            */

            'live_url' => [
                'nullable',
                'url',
                'max:2048',
            ],

            'repository_url' => [
                'nullable',
                'url',
                'max:2048',
            ],

            /*
            |--------------------------------------------------------------------------
            | Tags
            |--------------------------------------------------------------------------
            */

            'tag_ids' => [
                'nullable',
                'array',
            ],

            'tag_ids.*' => [
                'integer',
                'distinct',
                'exists:tags,id',
            ],

            /*
            |--------------------------------------------------------------------------
            | Review Categories
            |--------------------------------------------------------------------------
            */

            'review_category_ids' => [
                'nullable',
                'array',
            ],

            'review_category_ids.*' => [
                'integer',
                'distinct',
                'exists:review_categories,id',
            ],

            /*
            |--------------------------------------------------------------------------
            | Project Images
            |--------------------------------------------------------------------------
            */

            'images' => [
                'nullable',
                'array',
                'max:8',
            ],

            'images.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ];
    }
}