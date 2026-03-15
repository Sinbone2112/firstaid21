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
                'nullable',
                'image',
                'mimes:jpeg,jpg,png,webp',
                'max:10240', // 10MB max
            ],
            'video' => [
                'nullable',
                'mimes:mp4,avi,mov,webm',
                'max:51200', // 50MB max
            ],
            'accident_type' => [
                'required',
                'string',
                Rule::in(['road_accident', 'burns', 'bleeding', 'electric_shock', 'fracture', 'drowning']),
            ],
            'description' => [
                'required',
                'string',
                'max:5000',
            ],
            'severity_level' => [
                'required',
                'string',
                Rule::in(['low', 'medium', 'high', 'critical']),
            ],
            'accident_date_time' => [
                'required',
                'date',
            ],
            'latitude' => [
                'nullable',
                'numeric',
                'between:-90,90',
            ],
            'longitude' => [
                'nullable',
                'numeric',
                'between:-180,180',
            ],
            'location_text' => [
                'nullable',
                'string',
                'max:500',
            ],
            'symptoms' => [
                'nullable',
                'array',
            ],
            'symptoms.*' => [
                'string',
                'max:255',
            ],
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
            'photo.image' => 'The photo must be an image file.',
            'photo.mimes' => 'The photo must be a file of type: jpeg, jpg, png, webp.',
            'photo.max' => 'The photo may not be greater than 10MB.',
            'video.mimes' => 'The video must be a file of type: mp4, avi, mov, webm.',
            'video.max' => 'The video may not be greater than 50MB.',
            'accident_type.required' => 'The accident type is required.',
            'accident_type.in' => 'The accident type must be one of: road_accident, burns, bleeding, electric_shock, fracture, drowning.',
            'description.required' => 'The description is required.',
            'description.max' => 'The description may not be greater than 5000 characters.',
            'severity_level.required' => 'The severity level is required.',
            'severity_level.in' => 'The severity level must be one of: low, medium, high, critical.',
            'accident_date_time.required' => 'The accident date and time is required.',
            'accident_date_time.date' => 'The accident date and time must be a valid date.',
            'latitude.numeric' => 'The latitude must be a number.',
            'latitude.between' => 'The latitude must be between -90 and 90.',
            'longitude.numeric' => 'The longitude must be a number.',
            'longitude.between' => 'The longitude must be between -180 and 180.',
            'location_text.max' => 'The location text may not be greater than 500 characters.',
            'symptoms.array' => 'Symptoms must be an array.',
            'symptoms.*.string' => 'Each symptom must be a string.',
        ];
    }
}
