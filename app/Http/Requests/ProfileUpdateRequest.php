<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class ProfileUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],

            // Validasi Foto Profil (Baru)
            'photo' => ['nullable', 'image', 'max:2048'], // Maksimal 2MB

            // Validasi Password: HANYA WAJIB JIKA EMAIL BERUBAH
            'password_confirmation_profile' => [
                Rule::requiredIf(function () {
                    // Cek apakah email input berbeda dengan email user saat ini
                    return $this->input('email') !== $this->user()->email;
                }),
                function ($attribute, $value, $fail) {
                    // Jika field diisi (karena wajib), cek kebenaran password
                    if ($value && !Hash::check($value, $this->user()->password)) {
                        $fail('Password salah. Diperlukan untuk konfirmasi perubahan email.');
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'password_confirmation_profile.required' => 'Karena Anda mengganti email, harap masukkan password untuk konfirmasi keamanan.',
            'email.unique' => 'Email ini sudah digunakan orang lain.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.max' => 'Ukuran foto maksimal 2MB.',
        ];
    }
}