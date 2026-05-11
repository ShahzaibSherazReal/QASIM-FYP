<?php

namespace App\Http\Requests\Ai;

use Illuminate\Foundation\Http\FormRequest;

class RiskAnalyzerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'home_size' => ['required', 'numeric', 'min:300', 'max:15000'],
            'floors' => ['required', 'integer', 'min:1', 'max:10'],
            'entry_points' => ['required', 'integer', 'min:1', 'max:30'],
            'neighborhood_type' => ['required', 'string', 'in:low,medium,high'],
            'outdoor_visibility' => ['required', 'string', 'in:low,medium,high'],
        ];
    }
}

