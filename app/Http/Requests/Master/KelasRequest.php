<?php

namespace App\Http\Requests\Master;

use Illuminate\Foundation\Http\FormRequest;

class KelasRequest extends FormRequest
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
            'tingkat' => ['required', 'in:X,XI,XII'],
            'jurusan' => ['required', 'string', 'max:30'],
            'nomor_rombel' => ['required', 'string', 'max:10'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'tingkat.required' => 'Tingkat kelas wajib dipilih.',
            'jurusan.required' => 'Jurusan wajib diisi.',
            'nomor_rombel.required' => 'Nomor rombel wajib diisi.',
        ];
    }
}
