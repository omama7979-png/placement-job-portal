<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class UpdateOpportunityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('update', $this->route('opportunity'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'required', 'string'],
            'location' => ['sometimes', 'nullable', 'string', 'max:255'],
            'employment_type' => ['sometimes', 'required', 'string', 'max:100'],
            'experience_level' => ['sometimes', 'nullable', 'string', 'max:100'],
            'salary_min' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'salary_max' => ['sometimes', 'nullable', 'numeric', 'min:0', 'gte:salary_min'],
            'deadline' => ['sometimes', 'nullable', 'date', 'after_or_equal:today'],
            'status' => ['sometimes', 'in:draft,active,closed'],
        ];
    }
}
