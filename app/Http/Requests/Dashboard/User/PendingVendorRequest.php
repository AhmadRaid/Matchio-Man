<?php

namespace App\Http\Requests\Dashboard\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class PendingVendorRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }
    public function rules()
    {
        $vendorId = $this->route('pending_vendor')?->id;

        return [
            'added_by' => 'sometimes|nullable|integer',
            'club_name' => 'required|string|min:2|max:255',
            'location_id' => 'required|integer',
            'sport_type' => 'required|string|in:paddle,both,football',
            'full_name' => 'required|string|min:2|max:255',
            'football_halls_count' => 'sometimes|nullable|numeric',
            'paddle_halls_count'=> 'sometimes|nullable|numeric',
            'avg_rate'=> 'sometimes|nullable|numeric',
            'avg_price'=> 'sometimes|nullable|numeric',
            'shifts' => 'sometimes|nullable',
            'description_ar' => 'sometimes|nullable|string|min:2|max:20000',
            'map_location' => 'sometimes|nullable|string|min:2|max:20000',
            'description_en' => 'sometimes|nullable|string|min:2|max:20000',
            'another_mobile' => [
                'sometimes','nullable',
                'numeric','regex:/^(0?9[0-9]{7}|0?7[0-9]{7})$/'
            ],

        ] + ($this->isMethod('POST') ? $this->store() : $this->update());
    }


    protected function store()
    {
                $vendorId = $this->route('pending_vendor')?->id;
         return [
                        'email' => [
                'required',
                'email',
                Rule::unique('pending_vendors', 'email')->ignore($vendorId),
                function($attribute, $value, $fail) {
                    if (DB::table('users')->where('email', $value)->exists()) {
                        $fail('The '.$attribute.' has already been taken in users table.');
                    }
                }
            ],

            'mobile' => [
                'required',
                'numeric','regex:/^(0?9[0-9]{7}|0?7[0-9]{7})$/',
                Rule::unique('pending_vendors', 'mobile')->ignore($vendorId),
                function($attribute, $value, $fail) {
                    if (DB::table('users')->where('mobile', $value)->exists()) {
                        $fail('The '.$attribute.' has already been taken in users table.');
                    }
                }
            ],
         ];
    }

    protected function update()
    {
                $vendorId = $this->route('pending_vendor')?->id;

         return [
                        'email' => [
                'required',
                'email',
                Rule::unique('pending_vendors', 'email')->ignore($vendorId),
               
            ],

            'mobile' => [
                'required',
                'numeric','regex:/^(0?9[0-9]{7}|0?7[0-9]{7})$/',
                Rule::unique('pending_vendors', 'mobile')->ignore($vendorId),
                
            ],
         ];
    }

}
