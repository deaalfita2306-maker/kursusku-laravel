<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateParticipantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isStaff();
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('email')) {
            $this->merge([
                'email' => strtolower(trim((string) $this->input('email'))),
            ]);
        }

        if ($this->has('phone')) {
            $phone = trim((string) $this->input('phone'));
            $this->merge([
                'phone' => $phone === '' ? null : $phone,
            ]);
        }
    }

    public function rules(): array
    {
        $participant = $this->route('participant');

        return [
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email', 'max:120', Rule::unique('participants', 'email')->ignore($participant)],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{8,20}$/'],
            'photo' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama peserta wajib diisi.',
            'name.min' => 'Nama peserta minimal 3 karakter.',
            'name.max' => 'Nama peserta maksimal 100 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email peserta sudah digunakan oleh peserta lain.',
            'phone.regex' => 'Format nomor HP tidak valid (8-20 karakter angka/tanda +, -, spasi).',
            'photo.image' => 'File foto harus berupa gambar yang valid.',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}
