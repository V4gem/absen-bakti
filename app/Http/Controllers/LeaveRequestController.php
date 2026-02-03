<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LeaveRequestController extends Controller
{
    public function index()
    {
        $leaveRequests = LeaveRequest::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('leave.index', compact('leaveRequests'));
    }

    public function create()
    {
        return view('leave.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:izin,sakit',
            'date' => 'required|date|after_or_equal:today',
            'reason' => 'required|string|max:1000',
            'document' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ], [
            'type.required' => 'Jenis pengajuan harus dipilih.',
            'type.in' => 'Jenis pengajuan tidak valid.',
            'date.required' => 'Tanggal harus diisi.',
            'date.after_or_equal' => 'Tanggal tidak boleh di masa lalu.',
            'reason.required' => 'Alasan harus diisi.',
            'reason.max' => 'Alasan maksimal 1000 karakter.',
            'document.mimes' => 'File harus berformat JPG, PNG, atau PDF.',
            'document.max' => 'Ukuran file maksimal 5MB.',
        ]);

        $documentPath = null;
        if ($request->hasFile('document')) {
            $documentPath = $request->file('document')->store('leave-documents', 'public');
        }

        LeaveRequest::create([
            'user_id' => Auth::id(),
            'type' => $validated['type'],
            'date' => $validated['date'],
            'reason' => $validated['reason'],
            'document_path' => $documentPath,
            'status' => 'pending',
        ]);

        return redirect()->route('leave.index')
            ->with('success', 'Pengajuan berhasil dikirim. Menunggu persetujuan admin.');
    }
}
