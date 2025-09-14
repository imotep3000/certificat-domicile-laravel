<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HabitantRequest extends FormRequest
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
            'nomHabitant' => 'required|string|max:20',
            'prenomHabitant' => 'required|string|max:30',
            'telephone' => 'required|string|max:15',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'required|string|max:255',
            'maison_id' => 'required|exists:maisons,id',
            'email' => 'required|email|max:50',
            'duration' => 'required|integer|min:1|max:3',
            'piece_proprietaire' => 'required|file|mimes:jpg,jpeg,png|max:2048',
        ];
    }
}
