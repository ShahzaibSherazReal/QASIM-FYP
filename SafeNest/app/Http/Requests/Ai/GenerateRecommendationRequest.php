<?php

namespace App\Http\Requests\Ai;

use Illuminate\Foundation\Http\FormRequest;

class GenerateRecommendationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'home_size' => ['required', 'numeric', 'min:300', 'max:15000'],
            'location' => ['nullable', 'string', 'max:120'],
            'category_interests' => ['nullable', 'array'],
            'category_interests.*' => ['string', 'max:80'],
        ];
    }
}

