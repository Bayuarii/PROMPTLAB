<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePromptRequest extends FormRequest {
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
            'content.required' => 'Isi konten prompt tidak boleh kosong!',
            'kategori.required' => 'Pilih kategori',
            'string' => 'inputan ini harus berupa teks!',
        ];
    }
}