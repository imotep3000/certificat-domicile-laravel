<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class QuartierRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [   
            'nomQuertier' => ['required', 'min:4', 'max:20'],
            'description' => 'required'  
        ];
    }

    public function messages(): array
    {
        return [
            'nomQuertier.required' => 'Le nom du quartier est obligatoire.',
            'nomQuertier.min' => 'Le nom du quartier doit comporter au moins 4 caractères.',
            'nomQuertier.max' => 'Le nom du quartier ne doit pas dépasser 20 caractères.',
            'description.required' => 'La description du quartier est obligatoire.',
        ];
    }
}
