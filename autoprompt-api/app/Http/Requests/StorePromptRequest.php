<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePromptRequest extends FormRequest {
    public function authorize(): bool{
        return true;
    }

    public function rules() : array{
        return [
            'title' => 'required|string|max:500',
            'content' => 'required|string|max:5000',    
            'kategori' => 'required|string',
            'tags' => 'nullable|array',
            'tags.*' => 'string',

        ];
    }

    public function messages() : array {
        return [
            'title.required' => 'Judul Prompt Wajib Diisi!',
            'title.max' => 'Judul Maksimal 500 kata',
            'title.string' => 'Judul harus berupa teks!',

            'content.required' => 'Isi konten prompt tidak boleh kosong!',
            'content.string' => 'Konten harus berupa teks!',

            'kategori.required' => 'Pilih kategori',
            'kategori.string' => 'Kategori harus berupa teks!',

            'tags.*.string' => 'Tag harus berupa teks!',
        ];
    }
}
