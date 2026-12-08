<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StorePublicWishRequest extends FormRequest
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
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama_pengirim' => ['nullable', 'required_without:kode_tamu', 'string', 'max:255'],
            'isi_ucapan' => ['required', 'string', 'min:3', 'max:2000'],
            'kode_tamu' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_pengirim.required_without' => 'Nama pengirim wajib diisi.',
            'isi_ucapan.required' => 'Ucapan wajib diisi.',
            'isi_ucapan.min' => 'Ucapan minimal 3 karakter.',
            'isi_ucapan.max' => 'Ucapan maksimal 2.000 karakter.',
        ];
    }
}
