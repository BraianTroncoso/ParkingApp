<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreParkingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => 'required|string|max:255',
            'direccion' => 'required|string|max:500',
            'latitud' => 'required|numeric|between:-90,90',
            'longitud' => 'required|numeric|between:-180,180',
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre del parking es obligatorio',
            'nombre.max' => 'El nombre no puede exceder 255 caracteres',
            'direccion.required' => 'La dirección es obligatoria',
            'direccion.max' => 'La dirección no puede exceder 500 caracteres',
            'latitud.required' => 'La latitud es obligatoria',
            'latitud.numeric' => 'La latitud debe ser un número',
            'latitud.between' => 'La latitud debe estar entre -90 y 90',
            'longitud.required' => 'La longitud es obligatoria',
            'longitud.numeric' => 'La longitud debe ser un número',
            'longitud.between' => 'La longitud debe estar entre -180 y 180',
        ];
    }
}