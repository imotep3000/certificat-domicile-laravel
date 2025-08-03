<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MaisonRequest extends FormRequest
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
            'numMaison' => 'required|string|max:20|unique:maisons,numMaison',
            'description' => 'nullable|string',
            'quartier_id' => 'required|exists:quartiers,id',
            'proprietaire_id' => 'required|exists:proprietaires,id',
        ];
    }
}
