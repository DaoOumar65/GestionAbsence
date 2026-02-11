<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLeaveRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'leave_type' => 'required|string|max:255',
            'start_date' => 'required|date|after_or_equal:today',
            'start_time' => 'nullable|date_format:H:i',
            'end_date' => 'required|date|after_or_equal:start_date',
            'end_time' => 'nullable|date_format:H:i',
            'comment' => 'nullable|string|max:1000',
            'attachment' => 'nullable|file|mimes:pdf,jpeg,jpg,png|max:2048',
            'priority_level' => 'nullable|integer|min:0|max:5',
        ];
    }

    public function messages(): array
    {
        return [
            'leave_type.required' => 'Le type de congé est obligatoire.',
            'start_date.required' => 'La date de début est obligatoire.',
            'start_date.after_or_equal' => 'La date de début doit être aujourd\'hui ou ultérieure.',
            'end_date.required' => 'La date de fin est obligatoire.',
            'end_date.after_or_equal' => 'La date de fin doit être égale ou postérieure à la date de début.',
            'attachment.mimes' => 'Le fichier doit être au format PDF, JPEG, JPG ou PNG.',
            'attachment.max' => 'Le fichier ne doit pas dépasser 2 Mo.',
        ];
    }
}
