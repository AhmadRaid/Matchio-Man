<?php

namespace App\Http\Requests\Dashboard\Category;

use Illuminate\Foundation\Http\FormRequest;

class LoyaltyRuleRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }
    public function rules()
    {
        return [
            'pending_vendor_id' => 'required|exists:pending_vendors,id',
            'discount_percent' => 'required|integer',
            'required_bookings' => "required|integer",
            'validity_days' => "required|integer",
        
     ]  
        +
         ($this->isMethod('POST') ? $this->store() : $this->update());
    }

    protected function store()
    {
         return [
         ];
    }

    protected function update()
    {
         return [
         ];
    }
}