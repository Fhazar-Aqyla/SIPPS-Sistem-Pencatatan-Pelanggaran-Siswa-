<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSiswaRequest extends FormRequest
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
        $siswaId = $this->route('siswa')->id ?? $this->route('siswa');

        return [
            'nis' => ['required', 'string', 'max:20', Rule::unique('siswa', 'nis')->ignore($siswaId)],
            'nisn' => ['nullable', 'string', 'max:20', Rule::unique('siswa', 'nisn')->ignore($siswaId)],
            'nama' => ['required', 'string', 'max:150'],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'tahun_angkatan' => ['nullable', 'string', 'max:10'],
            'ttl' => ['nullable', 'string', 'max:100'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'kontak_ortu' => ['nullable', 'string', 'max:60'],
            'status' => ['required', 'in:Aktif,Stop,Lulus'],
        ];
    }
}
