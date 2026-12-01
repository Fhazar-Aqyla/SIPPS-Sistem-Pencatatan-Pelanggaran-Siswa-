<?php

namespace App\Http\Requests\Master;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KategoriRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        $kategoriId = $this->route('kategori')?->id;

        return [
            'nama' => ['required', 'string', 'max:100', Rule::unique('kategori_pelanggaran', 'nama')->ignore($kategoriId)],
            'poin' => ['required', 'integer', 'min:1', 'max:500'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'aktif' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama kategori pelanggaran wajib diisi.',
            'nama.unique' => 'Kategori pelanggaran sudah ada.',
            'poin.required' => 'Bobot poin wajib diisi.',
            'poin.min' => 'Poin minimal bernilai 1.',
        ];
    }
}
