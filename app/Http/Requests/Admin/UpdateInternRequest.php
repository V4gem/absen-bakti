<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInternRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $internId = $this->route('intern')->id;
        $userId = $this->route('intern')->user_id;

        return [
            'nim' => ['required', 'string', Rule::unique('interns', 'nim')->ignore($internId)],
            'nama' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($userId)],
            'password' => 'nullable|string|min:6',
            'divisi' => 'required|string|max:255',
            'institusi' => 'nullable|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'periode_mulai' => 'nullable|date',
            'periode_selesai' => 'nullable|date|after_or_equal:periode_mulai',
            'pembimbing' => 'nullable|string|max:255',
            'status' => 'required|in:aktif,nonaktif,selesai',
            'status_reason' => in_array($this->status, ['nonaktif', 'selesai']) ? 'required|string|max:255' : 'nullable|string|max:255',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ];
    }
}
