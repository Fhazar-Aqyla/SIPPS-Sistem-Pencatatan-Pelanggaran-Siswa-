<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePelanggaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'siswa_id' => ['required', 'exists:siswa,id'],
            'kategori_id' => ['required', 'exists:kategori_pelanggaran,id'],
            'tanggal_kejadian' => ['required', 'date'],
            'waktu_kejadian' => ['nullable', 'string', 'max:20'],
            'lokasi' => ['nullable', 'string', 'max:100'],
            'deskripsi' => ['required', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'siswa_id.required' => 'Siswa wajib dipilih.',
            'kategori_id.required' => 'Kategori pelanggaran wajib dipilih.',
            'tanggal_kejadian.required' => 'Tanggal kejadian wajib diisi.',
            'deskripsi.required' => 'Deskripsi kejadian wajib diisi.',
        ];
    }
}
