<?php

namespace App\Http\Requests\Admin;

class ExhibitionRequest extends AdminFormRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'poster' => $this->imageRules(),
            'artworks' => ['nullable', 'array'],
            'artworks.*' => ['integer', 'exists:artworks,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul pameran wajib diisi.',
            'description.required' => 'Deskripsi pameran wajib diisi.',
            'location.required' => 'Lokasi galeri wajib diisi.',
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'end_date.required' => 'Tanggal selesai wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'poster.image' => 'Berkas harus berupa gambar.',
            'poster.mimes' => 'Poster harus berformat jpg, png, atau webp.',
            'poster.max' => 'Ukuran poster maksimal 2 MB.',
            'artworks.*.exists' => 'Karya yang dipilih tidak ditemukan.',
        ];
    }
}
