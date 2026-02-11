<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDemandeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => 'required|string|max:255',
            'motif' => 'nullable|string|max:1000',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'justificatif' => 'nullable|file|mimes:pdf,jpeg,jpg,png|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'type.required' => 'Le type d\'absence est obligatoire.',
            'date_debut.required' => 'La date de début est obligatoire.',
            'date_fin.required' => 'La date de fin est obligatoire.',
            'date_fin.after_or_equal' => 'La date de fin doit être égale ou postérieure à la date de début.',
            'justificatif.mimes' => 'Le justificatif doit être au format PDF, JPEG, JPG ou PNG.',
            'justificatif.max' => 'Le justificatif ne doit pas dépasser 2 Mo.',
        ];
    }
}
