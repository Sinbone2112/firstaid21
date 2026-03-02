<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAccidentRequest extends FormRequest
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
            'photo' => [
                'required',
                'image',
                'mimes:jpeg,jpg,png,webp',
                'max:10240', // 10MB max
            ],
            'accident_type' => [
                'required',
                'string',
                'max:255',
            ],
            // 'symptoms' => [
            //     'required',
            //     'array',
            //     'min:1',
            // ],
            // 'symptoms.*' => [
            //     'required',
            //     'string',
            //     'max:255',
            // ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'photo.required' => 'The photo is required.',
            'photo.image' => 'The photo must be an image file.',
            'photo.mimes' => 'The photo must be a file of type: jpeg, jpg, png, webp.',
            'photo.max' => 'The photo may not be greater than 10MB.',
            'accident_type.required' => 'The accident type is required.',
            'symptoms.required' => 'At least one symptom is required.',
            'symptoms.array' => 'Symptoms must be an array.',
            'symptoms.min' => 'At least one symptom is required.',
            'symptoms.*.required' => 'Each symptom is required.',
            'symptoms.*.string' => 'Each symptom must be a string.',
        ];
    }
}
