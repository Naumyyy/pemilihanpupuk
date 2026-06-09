<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CalculateSAWRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'pupuk_id' => 'required|exists:pupuks,id',
            'jumlah_input' => 'required|numeric|gt:0',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'pupuk_id.required' => 'Pupuk harus dipilih',
            'pupuk_id.exists' => 'Pupuk tidak ditemukan',
            'jumlah_input.required' => 'Jumlah input harus diisi',
            'jumlah_input.numeric' => 'Jumlah input harus berupa angka',
            'jumlah_input.gt' => 'Jumlah input harus lebih besar dari 0',
        ];
    }
}
