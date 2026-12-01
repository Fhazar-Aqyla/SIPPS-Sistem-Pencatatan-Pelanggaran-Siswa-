<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTindakLanjutRequest extends FormRequest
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
            'pembinaan_id' => ['required', 'exists:pembinaan,id'],
            'tanggal' => ['required', 'date'],
            'rencana' => ['required', 'string', 'max:2000'],
            'langkah_text' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:Belum,Berjalan,Selesai'],
        ];
    }
}
