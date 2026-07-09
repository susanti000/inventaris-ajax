<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Sewa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BarangController extends Controller
{
    // Tampilan Halaman Dashboard Masing-masing Role
    public function indexAdmin() { return view('admin.dashboard'); }
    public function indexUser()
    {
        $riwayatSewa = Sewa::where('user_id', Auth::id())
                        ->with('barang')
                        ->latest()
                        ->get();

        return view('user.dashboard', compact('riwayatSewa'));
    }

    // Ambil Data via AJAX & Fitur Live Search
    public function fetchData(Request $request)
    {
        $search = $request->get('search');
        $query = Barang::query();

        if ($search) {
            $query->where('nama_barang', 'LIKE', '%' . $search . '%')
                  ->orWhere('kode_barang', 'LIKE', '%' . $search . '%');
        }

        $barangs = $query->latest()->get();

        return response()->json([
            'status' => 'success',
            'data' => $barangs
        ]);
    }

    // Tambah Data via AJAX
    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|unique:barangs,kode_barang',
            'nama_barang' => 'required',
            'stok' => 'required|numeric',
            'harga' => 'required|numeric',
        ]);

        $barang = Barang::create($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Data barang berhasil ditambahkan!',
            'data' => $barang
        ]);
    }

    // Ambil Data Spesifik untuk Ditampilkan di Modal Edit
    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        return response()->json($barang);
    }

    // Update Data via AJAX
    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);
        $barang->update($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Data barang berhasil diperbarui!'
        ]);
    }

    // Hapus Data via AJAX
    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Data barang berhasil dihapus!'
        ]);
    }

    public function fetchSewaHistory()
    {
        $riwayatSewa = Sewa::where('user_id', Auth::id())
            ->with('barang')
            ->latest()
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $riwayatSewa
        ]);
    }

    public function sewaBarang(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        // Validasi kalau stok habis
        if ($barang->stok < 1) {
            return response()->json([
                'status' => 'error',
                'message' => 'Stok alat outdoor ini sedang kosong/habis disewa!'
            ], 400);
        }

        // Kurangi stok barang
        $barang->decrement('stok', 1);

        // Catat ke tabel sewas
        Sewa::create([
            'user_id' => Auth::id(),
            'barang_id' => $barang->id,
            'jumlah_sewa' => 1,
            'status' => 'disewa'
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil menyewa ' . $barang->nama_barang . '! Stok berkurang.'
        ]);
    }
}