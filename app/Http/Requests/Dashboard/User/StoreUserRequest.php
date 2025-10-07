<?php  

namespace App\Http\Requests\Dashboard\User;  

use Illuminate\Foundation\Http\FormRequest;  
use Illuminate\Validation\Rule;  
use Illuminate\Contracts\Validation\Validator;  
use Illuminate\Http\Exceptions\HttpResponseException;  
use App\Http\Traits\ApiResponses;  

class StoreUserRequest extends FormRequest  
{     
    use ApiResponses;     

    public function authorize()  
    {         
        return true;     
    }      

    public function rules()  
    {         
        return [             
            'name' => ['required','min:2', 'max:130'],             
            'photo_profile' => 'sometimes|nullable|image',        
        ] + ($this->isMethod('POST') ? $this->store() : $this->update());     
    }      

    protected function store()  
    {         
        $vendorId = $this->route('user')?->id;          

        return [             
            'email' => [                 
                'required',                 
                'email',                 
                Rule::unique('users', 'email')->ignore($vendorId),                              
            ],              

            'mobile' => [                 
                'required',                 
                'numeric',
                'regex:/^(0?9[0-9]{7}|0?7[0-9]{7})$/',                 
                Rule::unique('users', 'mobile')->ignore($vendorId),                              
            ],          
        ];       
    }      

   protected function update()  
    {         
        $vendorId = $this->route('user')?->id;           
    
        return [                         
            'email' => [                 
                'required',                 
                'email',                 
                Rule::unique('users', 'email')->ignore($vendorId),                              
            ],              
    
            'mobile' => [                 
                'required',                 
                'numeric',
                'regex:/^(0?9[0-9]{7}|0?7[0-9]{7})$/',                 
                Rule::unique('users', 'mobile')->ignore($vendorId),                              
            ],          
        ];     
    }
        

    public function messages()  
    {
        return [
            'email.unique'  => 'قيمة البريد الالكتروني مُستخدمة من قبل فى سجلاتنا، يرجى إدخال بريد إلكتروني فريد وغير مكرر.',
            'mobile.unique' => 'قيمة رقم الجوال مُستخدمة من قبل فى سجلاتنا، يرجى إدخال رقم جوال فريد وغير مكرر.',
        ];
    }

    protected function failedValidation(Validator $validator)     
    {         
        if (request()->expectsJson()) {             
            throw new HttpResponseException($this->errorResponse($validator->errors()->first()));         
        } else {             
            throw new HttpResponseException(                 
                redirect()->back()->withErrors($validator)->withInput()             
            );         
        }     
    }  
}
