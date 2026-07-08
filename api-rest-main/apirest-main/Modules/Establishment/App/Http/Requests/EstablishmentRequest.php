<?php

namespace Modules\Establishment\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EstablishmentRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'country_id' => 'required',
            'department_id' => 'required|string',
            'province_id' => 'required|string',
            'district_id' => 'required|string',
            'description' => 'required|string',
            'address' => 'required|string',
            'telephone' => 'required|string|max:20',
            'code' => 'required|string|max:5',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}
