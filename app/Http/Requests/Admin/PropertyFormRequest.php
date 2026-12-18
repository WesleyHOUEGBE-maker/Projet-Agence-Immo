<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class PropertyFormRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            
            // Validation des informations générales du bien.
            'title' => ['required', 'min:8'],
            'description' => ['required', 'min:6'],

            // Validation des caractéristiques du bien.
            'surface' => ['required', 'integer', 'min:10'],
            'rooms' => ['required', 'integer', 'min:0'],
            'bedrooms' => ['required', 'integer', 'min:0'],
            'floor' => ['required', 'integer', 'min:0'],

            // Validation de la localisation.
            'city' => ['required', 'min:3'],
            'address' => ['required', 'min:2'],
            'postal_code' => ['required', 'min:2'],

            // Validation du prix et du statut.
            'sold' => ['required', 'boolean'],
            'price' => ['required', 'integer', 'min:0'],

            // Validation des options sélectionnées.
            'options' => ['required', 'array', 'min:1'],
            'options.*' => ['required', 'integer', 'exists:options,id'],

            // Vérifie que les nouvelles images sont envoyées sous forme de tableau.
            'pictures' => ['nullable', 'array'],

            // Vérifie chaque nouvelle image individuellement.
            'pictures.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            // Vérifie que les identifiants des images à supprimer sont dans un tableau.
            'delete_pictures' => ['nullable', 'array'],

            // Vérifie que chaque image à supprimer existe dans la table.
                     'delete_pictures.*' => ['integer', 'exists:property_pictures,id'],
        ];
        
    }
}
