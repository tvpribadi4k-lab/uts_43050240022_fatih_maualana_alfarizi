<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEkstrakurikulerRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'nama_siswa' => 'required|string|max:100',
            'kelas' => 'required|string|max:20',
            'ekstrakurikuler' => 'required|string|max:100',
            'hari_latihan' => 'required|string|max:50',
            'status_keaktifan' => 'required|in:aktif,tidak aktif',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'nama_siswa.required' => 'Nama siswa wajib diisi.',
            'kelas.required' => 'Kelas wajib diisi.',
            'ekstrakurikuler.required' => 'Ekstrakurikuler wajib dipilih.',
            'hari_latihan.required' => 'Hari latihan wajib diisi.',
            'status_keaktifan.required' => 'Status keaktifan wajib dipilih.',
        ];
    }
}

