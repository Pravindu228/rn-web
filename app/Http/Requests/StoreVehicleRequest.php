<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVehicleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && (bool) auth()->user()->is_admin;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $currentYear = (int) date('Y');

        return [
            'title' => 'required|string|max:255',
            'brand' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'trim' => 'nullable|string|max:150',
            'year' => 'required|integer|min:1950|max:' . ($currentYear + 2),
            'price' => 'required|numeric|min:0',
            'condition' => 'required|string|in:Brand New,Reconditioned,Used',
            'body_type' => 'required|string|max:50',
            'engine_capacity' => 'nullable|string|max:50',
            'transmission' => 'required|string|in:Automatic,Manual,Tiptronic,CVT,Other',
            'fuel_type' => 'required|string|in:Petrol,Diesel,Hybrid,Electric,Plug-in Hybrid',
            'mileage' => 'required|integer|min:0',
            'location' => 'required|string|max:100',
            'description' => 'nullable|string|max:10000',
            'status' => 'required|string|in:Active,Sold,Hidden',
            'images' => 'required|array|min:1',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,webp|max:10240',
            'primary_image_index' => 'nullable|integer|min:0',
        ];
    }

    /**
     * Custom attribute names for validation.
     */
    public function attributes(): array
    {
        return [
            'trim' => 'trim / edition',
            'images.*' => 'vehicle image',
            'engine_capacity' => 'engine capacity',
            'fuel_type' => 'fuel type',
        ];
    }
}
