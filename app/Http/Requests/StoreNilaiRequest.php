<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNilaiRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isPembina();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'anggota_id' => ['required', 'exists:anggota,id'],
            'ekstrakurikuler_id' => ['required', 'exists:ekstrakurikuler,id'],
            'nilai' => ['required', 'numeric', 'min:0', 'max:100'],
            'semester' => ['required', 'string', 'max:50'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
