<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Intern;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class InternController extends Controller
{
    public function index()
    {
        $interns = Intern::with('user')->orderBy('nama')->paginate(15);
        return view('admin.interns.index', compact('interns'));
    }

    public function create()
    {
        return view('admin.interns.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim' => 'required|string|unique:interns,nim',
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'nullable|string|min:6',
            'divisi' => 'required|string|max:255',
            'institusi' => 'nullable|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'periode_mulai' => 'nullable|date',
            'periode_selesai' => 'nullable|date|after_or_equal:periode_mulai',
            'pembimbing' => 'nullable|string|max:255',
            'status' => 'required|in:aktif,nonaktif,selesai',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            // Use provided password or default to NIM
            $password = $request->filled('password') ? $validated['password'] : $validated['nim'];

            $user = User::create([
                'name' => $validated['nama'],
                'email' => $validated['email'],
                'password' => Hash::make($password),
                'role' => 'intern',
            ]);

            Intern::create([
                'user_id' => $user->id,
                'nim' => $validated['nim'],
                'nama' => $validated['nama'],
                'divisi' => $validated['divisi'],
                'institusi' => $validated['institusi'] ?? null,
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'periode_mulai' => $validated['periode_mulai'] ?? null,
                'periode_selesai' => $validated['periode_selesai'] ?? null,
                'pembimbing' => $validated['pembimbing'] ?? null,
                'status' => $validated['status'],
                'telepon' => $validated['telepon'] ?? null,
                'alamat' => $validated['alamat'] ?? null,
            ]);

            DB::commit();

            return redirect()->route('admin.interns.index')
                ->with('success', 'Internship berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menambahkan data: ' . $e->getMessage());
        }
    }

    public function edit(Intern $intern)
    {
        return view('admin.interns.edit', compact('intern'));
    }

    public function update(Request $request, Intern $intern)
    {
        $validated = $request->validate([
            'nim' => ['required', 'string', Rule::unique('interns', 'nim')->ignore($intern->id)],
            'nama' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($intern->user_id)],
            'password' => 'nullable|string|min:6',
            'divisi' => 'required|string|max:255',
            'institusi' => 'nullable|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'periode_mulai' => 'nullable|date',
            'periode_selesai' => 'nullable|date|after_or_equal:periode_mulai',
            'pembimbing' => 'nullable|string|max:255',
            'status' => 'required|in:aktif,nonaktif,selesai',
            'status_reason' => 'required_if:status,nonaktif|nullable|string',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ], [
            'status_reason.required_if' => 'Alasan status non-aktif wajib diisi.',
        ]);

        try {
            DB::beginTransaction();

            $userData = [
                'name' => $validated['nama'],
                'email' => $validated['email'],
            ];

            // Update password if provided
            if ($request->filled('password')) {
                $userData['password'] = Hash::make($validated['password']);
            }

            $intern->user->update($userData);

            $intern->update([
                'nim' => $validated['nim'],
                'nama' => $validated['nama'],
                'divisi' => $validated['divisi'],
                'institusi' => $validated['institusi'] ?? null,
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'periode_mulai' => $validated['periode_mulai'] ?? null,
                'periode_selesai' => $validated['periode_selesai'] ?? null,
                'pembimbing' => $validated['pembimbing'] ?? null,
                'status' => $validated['status'],
                'status_reason' => $validated['status'] === 'nonaktif' ? $validated['status_reason'] : null,
                'telepon' => $validated['telepon'] ?? null,
                'alamat' => $validated['alamat'] ?? null,
            ]);

            DB::commit();

            return redirect()->route('admin.interns.index')
                ->with('success', 'Data internship berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    public function destroy(Intern $intern)
    {
        try {
            DB::beginTransaction();

            $intern->user->delete();

            DB::commit();

            return redirect()->route('admin.interns.index')
                ->with('success', 'Internship berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
