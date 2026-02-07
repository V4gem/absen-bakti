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

    public function store(\App\Http\Requests\Admin\StoreInternRequest $request)
    {
        $validated = $request->validated();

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
                'status_reason' => $validated['status_reason'] ?? null, // Save reason if provided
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

    public function update(\App\Http\Requests\Admin\UpdateInternRequest $request, Intern $intern)
    {
        $validated = $request->validated();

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
                'status_reason' => $validated['status_reason'] ?? null, // Logic moved to Request validation but safe to request key here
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
