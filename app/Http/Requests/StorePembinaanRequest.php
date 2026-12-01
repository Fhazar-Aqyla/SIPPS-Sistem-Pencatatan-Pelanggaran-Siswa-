<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePembinaanRequest extends FormRequest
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
            'pelanggaran_id' => ['nullable', 'exists:pelanggaran,id'],
            'tanggal_pembinaan' => ['required', 'date'],
            'waktu_pembinaan' => ['nullable', 'string', 'max:20'],
            'lokasi' => ['nullable', 'string', 'max:100'],
            'jenis_pembinaan' => ['required', 'string', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:2000'],
            'hasil_pembinaan' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:Selesai,Tindak Lanjut'],
        ];
    }
}
