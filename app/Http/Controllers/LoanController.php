<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Asset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{
    /**
     * Tampilkan semua daftar peminjaman (Admin/Laboran)
     */
    public function index()
    {
        $loans = Loan::with(['user', 'asset'])->latest()->get();
        return view('loans.index', compact('loans'));
    }

    /**
     * Tampilkan daftar peminjaman milik user sendiri
     */
    public function myLoans()
    {
        $my_loans = Loan::where('user_id', Auth::id())
                        ->with('asset')
                        ->latest()
                        ->get();
        return view('loans.my_loans', compact('my_loans'));
    }

    /**
     * Tampilkan form pengajuan (opsional)
     */
    public function create(Request $request)
    {
        $asset = Asset::findOrFail($request->asset_id);
        return view('loans.create', compact('asset'));
    }

    /**
     * Simpan pengajuan pinjaman baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'loan_quantity' => 'required|numeric|min:1',
        ]);

        $asset = Asset::find($request->asset_id);
        
        if ($asset->quantity < $request->loan_quantity) {
            return back()->with('error', 'Stok aset tidak mencukupi!');
        }

        Loan::create([
            'user_id' => Auth::id(),
            'asset_id' => $request->asset_id,
            'loan_quantity' => $request->loan_quantity,
            'loan_date' => now(),
            'status' => 'pending'
        ]);

        return redirect()->route('assets.index')->with('success', 'Permintaan pinjaman berhasil dikirim!');
    }

    /**
     * Setujui Peminjaman (Potong stok)
     */
    public function approve(Loan $loan)
    {
        $asset = $loan->asset;
        if ($asset->quantity >= $loan->loan_quantity) {
            $asset->decrement('quantity', $loan->loan_quantity);
            $loan->update(['status' => 'approved']);
            return back()->with('success', 'Peminjaman disetujui, stok berkurang.');
        }
        return back()->with('error', 'Gagal! Stok lab tidak mencukupi.');
    }

    /**
     * Tolak Peminjaman (Dengan Alasan)
     */
    public function reject(Request $request, Loan $loan)
    {
        $request->validate(['reason' => 'required|string|max:255']);

        $loan->update([
            'status' => 'rejected',
            'note'   => $request->reason 
        ]);

        return back()->with('info', 'Peminjaman ditolak.');
    }

    /**
     * Konfirmasi Pengembalian (Balikin stok)
     */
    public function returnAsset(Loan $loan)
    {
        if ($loan->status !== 'approved') {
            return back()->with('error', 'Data tidak valid.');
        }

        $loan->asset->increment('quantity', $loan->loan_quantity);
        $loan->update([
            'status' => 'returned',
            'return_date' => now()
        ]);
        
        return back()->with('success', 'Aset kembali, stok dipulihkan.');
    }
}