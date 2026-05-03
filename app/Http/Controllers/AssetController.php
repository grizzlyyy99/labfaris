<?php

namespace App\Http\Controllers;

// --- BAGIAN BENAR: Semua 'use' ada di luar class ---
use App\Models\Asset;
use App\Models\Loan;
use App\Models\Category;
use App\Models\User;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class AssetController extends Controller
{
    /**
     * Dashboard Analitik - Data Real-time
     */
    public function dashboard()
    {
        $totalAssets = Asset::count();
        $totalLoans  = Loan::where('status', 'approved')->count();
        $totalCats   = Category::count();
        $totalUsers  = User::count();

        $categories = Category::withCount('assets')->get();
        $chartLabels = $categories->pluck('name');
        $chartData = $categories->pluck('assets_count');

        return view('dashboard', compact(
            'totalAssets', 
            'totalLoans', 
            'totalCats', 
            'totalUsers',
            'chartLabels',
            'chartData'
        ));
    }

    /**
     * Daftar Aset & Auto-Generate Kode
     */
    public function index()
    {
        $assets = Asset::with(['category', 'room'])->latest()->get();
        $categories = Category::all();
        $rooms = Room::all();

        $lastAsset = Asset::latest()->first();
        $newCode = 'AST-001';
        if ($lastAsset) {
            $number = (int) substr($lastAsset->asset_code, 4) + 1;
            $newCode = 'AST-' . str_pad($number, 3, '0', STR_PAD_LEFT);
        }

        return view('assets.index', compact('assets', 'categories', 'rooms', 'newCode'));
    }

    /**
     * Simpan Aset Baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'asset_code'  => 'required|unique:assets',
            'name'        => 'required',
            'category_id' => 'required',
            'room_id'     => 'required',
            'quantity'    => 'required|numeric',
            'status'      => 'required',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/assets'), $imageName);
            $data['image'] = $imageName;
        }

        Asset::create($data);
        return redirect()->route('assets.index')->with('success', 'Aset berhasil ditambah!');
    }

    /**
     * Update Data Aset
     */
    public function update(Request $request, Asset $asset)
    {
        $request->validate([
            'name'        => 'required',
            'category_id' => 'required',
            'room_id'     => 'required',
            'quantity'    => 'required|numeric',
            'status'      => 'required',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            if ($asset->image && file_exists(public_path('uploads/assets/' . $asset->image))) {
                unlink(public_path('uploads/assets/' . $asset->image));
            }
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/assets'), $imageName);
            $data['image'] = $imageName;
        }

        $asset->update($data);
        return redirect()->route('assets.index')->with('success', 'Data diperbarui!');
    }

    /**
     * Hapus Aset
     */
    public function destroy(Asset $asset)
    {
        if ($asset->image && file_exists(public_path('uploads/assets/' . $asset->image))) {
            unlink(public_path('uploads/assets/' . $asset->image));
        }
        
        $asset->delete();
        return redirect()->route('assets.index')->with('success', 'Aset dihapus.');
    }

    /**
     * Export PDF
     */
    public function exportPdf()
    {
        $assets = Asset::with(['category', 'room'])->get();
        $pdf = Pdf::loadView('reports.assets_pdf', compact('assets'));
        return $pdf->download('Laporan_Aset.pdf');
    }
}