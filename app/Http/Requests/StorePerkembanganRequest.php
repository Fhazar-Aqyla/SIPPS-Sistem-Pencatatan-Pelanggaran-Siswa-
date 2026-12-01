<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePerkembanganRequest extends FormRequest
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
            'tanggal_pemantauan' => ['required', 'date'],
            'status' => ['required', 'in:Membaik,Perhatian,Belum mulai'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
