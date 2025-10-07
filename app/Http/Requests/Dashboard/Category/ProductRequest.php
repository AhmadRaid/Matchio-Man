<?php

namespace App\Http\Requests\Dashboard\Category;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [ 
            'added_by'              => 'required|numeric|exists:users,id',
            'car_kilometers'        => 'sometimes|nullable|string',
            'type'                  => 'required|string|in:new,used',
            'car_model_year' => 'required|string',
            'car_model_id' => 'required|numeric|exists:car_models,id',
            'car_brand_id' => 'required|numeric|exists:car_brands,id',

            'name_ar'                 => ['required','min:2', 'max:255'],
            'price'                 => 'sometimes|nullable|numeric',
            'is_in_home'            => 'sometimes|nullable|string|in:yes,no',
            'fuel_type'            => 'sometimes|nullable|string',
            'status'                => 'required|string|in:pending,shared_onsite,approved,rejected,closed',
            'description_ar'           => 'sometimes|nullable|string|min:2|max:2500',
            'document'              => 'sometimes|nullable|array',
         ]
         +
         ($this->isMethod('POST') ? $this->store() : $this->update());
    }

    protected function store()
    {
         return [
            'products_image'        => 'sometimes|nullable|image|mimes:jpeg,png,jpg,gif,webp|max:16048',
         ];
    }

    protected function update()
    {
         return [
            'products_image'        => 'sometimes|nullable|image|mimes:jpeg,png,jpg,gif,webp|max:16048',
         ];
    }
}