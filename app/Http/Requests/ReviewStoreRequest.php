<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReviewStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'anime_id' => 'required|integer',
            'content' => 'required|string|min:5',
            'rating' => 'required|integer|min:1|max:10',
        ];
    }
}
