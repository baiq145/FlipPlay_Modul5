<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $mediaId = $this->route('media')?->id ?? $this->route('media');

        return [
            'title' => ['required', 'string', 'max:150', Rule::unique('media', 'title')->ignore($mediaId)],
            'type' => ['required', 'string', 'max:50'],
            'genre' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'release_year' => ['required', 'integer', 'min:1900', 'max:2100'],
        ];
    }
}
