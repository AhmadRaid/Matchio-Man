<?php

namespace App\Http\Requests\Dashboard\Category;

use Illuminate\Foundation\Http\FormRequest;

class BannerRequest extends FormRequest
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
        $bannerId = $this->route('banner') ? $this->route('banner')->id : null; // Adjust as needed
        return [
            'added_by' => 'required|exists:users,id',
            'title_ar' => "required|string|min:3|max:255|unique:banners,title_ar,{$bannerId}",
            'title_en' => "required|string|min:3|max:255|unique:banners,title_en,{$bannerId}",
     ]  
        +
         ($this->isMethod('POST') ? $this->store() : $this->update());
    }

    protected function store()
    {
         return [
            // 'banners_image' => 'required|mimes:png,jpeg,jpg,webp|max:51200',
         ];
    }

    protected function update()
    {
         return [
            // 'banners_image' => 'sometimes|nullable|mimes:png,jpeg,jpg,webp|max:51200',
         ];
    }
}