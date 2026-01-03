<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // return false;
        return true; 
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        if(request()->isMethod('post')){
            return [
                'name' => 'required|string|max:258',
                'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'capacity' => 'required|string',
                'type' => 'required|string',
                'year' => 'required|string|max:4',
                'harga' => 'required|numeric'
            ];
        }else{
            return [
                'name' => 'required|string|max:258',
                'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'capacity' => 'required|string',
                'type' => 'required|string',
                'year' => 'required|string|max:4',
                'harga' => 'required|numeric'
            ];
        }
    }

    public function messages()
    {
        if(request()->isMethod('post')){
            return [
                'name.required' => 'Name is required!',
                'image.required' => 'Image is required!',
                'capacity.required' => 'Capacity is required!',
                'type.required' => 'Type is required',
                'year.required' => 'Year is required!',
                'harga.required' => 'Harga is required!'
            ];
        }else{
            return [
                'name.required' => 'Name is required!',
                'capacity.required' => 'Capacity is required!',
                'type.required' => 'Type is required',
                'year.required' => 'Year is required!',
                'harga.required' => 'Harga is required!'
            ];
        }
    }
}
