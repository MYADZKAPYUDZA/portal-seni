<?php

namespace App\Http\Requests\Admin;

class StudyProgramRequest extends AdminFormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'degree' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama program studi wajib diisi.',
            'degree.required' => 'Gelar wajib diisi.',
            'description.required' => 'Deskripsi program studi wajib diisi.',
        ];
    }
}
