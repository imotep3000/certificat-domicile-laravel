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
    public function messages(): array
    {
        return [
            'numMaison.required' => 'Le numéro de la maison est obligatoire.',
            'numMaison.string' => 'Le numéro de la maison doit être une chaîne de caractères.',
            'numMaison.max' => 'Le numéro de la maison ne doit pas dépasser 20 caractères.',
            'numMaison.unique' => 'Le numéro de la maison doit être unique.',
            'description.string' => 'La description doit être une chaîne de caractères.',
            'quartier_id.required' => 'Le quartier est obligatoire.',
            'quartier_id.exists' => 'Le quartier sélectionné est invalide.',
            'proprietaire_id.required' => 'Le propriétaire est obligatoire.',
            'proprietaire_id.exists' => 'Le propriétaire sélectionné est invalide.',
        ];
    }
}
