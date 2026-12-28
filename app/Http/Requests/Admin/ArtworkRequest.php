<?php

namespace App\Http\Requests\Admin;

class ArtworkRequest extends AdminFormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_featured' => $this->boolean('is_featured'),
        ]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'artist_name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'year' => ['required', 'integer', 'between:1800,2100'],
            'description' => ['required', 'string'],
            'image' => $this->imageRules(),
            'is_featured' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul karya wajib diisi.',
            'artist_name.required' => 'Nama seniman wajib diisi.',
            'category.required' => 'Kategori wajib diisi.',
            'year.required' => 'Tahun pembuatan wajib diisi.',
            'year.integer' => 'Tahun pembuatan harus berupa angka.',
            'year.between' => 'Tahun pembuatan harus antara 1800 dan 2100.',
            'description.required' => 'Deskripsi kuratorial wajib diisi.',
            'image.image' => 'Berkas harus berupa gambar.',
            'image.mimes' => 'Gambar harus berformat jpg, png, atau webp.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
