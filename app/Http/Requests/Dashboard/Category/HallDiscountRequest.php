<?php

namespace App\Http\Requests\Dashboard\Category;

use Illuminate\Foundation\Http\FormRequest;

class HallDiscountRequest extends FormRequest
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
        'added_by'      => 'required|exists:users,id',
        'hall_id'       => [
            'required',
            function ($attribute, $value, $fail) {
                if ($value !== 'all' && !\App\Models\Hall::where('id', $value)->exists()) {
                    $fail('الصالة المختارة غير صحيحة.');
                }
            }
        ],
        'discount_type' => 'required|string|in:amount,percent',
        'discount_value'=> [
            'required',
            'numeric',
            function ($attribute, $value, $fail) {
                if (request('discount_type') === 'percent' && ($value < 1 || $value > 100)) {
                    $fail('قيمة الخصم بالنسبة المئوية يجب أن تكون بين 1 و 100.');
                }
                if (request('discount_type') === 'amount' && $value < 1) {
                    $fail('قيمة الخصم بالمبلغ يجب أن تكون أكبر من 0.');
                }
            }
        ],
        'start_date'    => 'required|date',
        'end_date'      => 'required|date|after_or_equal:start_date',
    ];
}

    protected function store()
    {
         
    }

    protected function update()
    {
    }
}