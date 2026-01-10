<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\Pelanggan;
use App\Models\Menu;
use Carbon\Carbon;

class PesananController extends Controller
{
    // Ambil semua pesanan atau filter berdasarkan id_pelanggan
    public function getAll(Request $request)
    {
        $query = Pesanan::with(['pelanggan']);
        
        // Filter berdasarkan id_pelanggan jika ada
        if ($request->has('id_pelanggan')) {
            $query->where('id_pelanggan', $request->id_pelanggan);
        }
        
        $data = $query->get();
        
        // Tambahkan informasi items count
        $data = $data->map(function($pesanan) {
            $pesanan->items_count = DetailPesanan::where('id_pesanan', $pesanan->id_pesanan)->count();
            return $pesanan;
        });
        
        return response()->json($data);
    }

    // Ambil detail pesanan spesifik beserta items
    public function getItem($id_pesanan)
    {
        $pesanan = Pesanan::where('id_pesanan', $id_pesanan)
            ->with(['pelanggan'])
            ->first();

        if (!$pesanan) {
            return response()->json(['message' => 'Pesanan tidak ditemukan'], 404);
        }

        // Ambil detail items
        $items = DetailPesanan::where('id_pesanan', $id_pesanan)
            ->with(['menu'])
            ->get()
            ->map(function($item) {
                return [
                    'id_detail' => $item->id,
                    'id_pesanan' => $item->id_pesanan,
                    'id_menu' => $item->id_menu,
                    'nama_menu' => $item->menu->nama_menu,
                    'jumlah' => $item->jumlah,
                    'harga_satuan' => $item->menu->harga,
                    'subtotal' => $item->jumlah * $item->menu->harga,
                    'catatan_khusus' => $item->catatan_khusus,
                ];
            });

        return response()->json([
            'id_pesanan' => $pesanan->id_pesanan,
            'id_pelanggan' => $pesanan->id_pelanggan,
            'nama_pelanggan' => $pesanan->pelanggan->nama_pelanggan,
            'nomor_meja' => $pesanan->pelanggan->nomor_meja,
            'tanggal_pesanan' => $pesanan->tanggal_pesanan,
            'total_bayar' => $pesanan->total_bayar,
            'status_pesanan' => $pesanan->status_pesanan,
            'items' => $items,
        ]);
    }

    // Buat pesanan baru (status Draft)
    public function create(Request $request)
    {
        // Validasi
        $request->validate([
            'id_pelanggan' => 'required|exists:pelanggan,id_pelanggan',
            'tanggal_pesanan' => 'nullable|date',
            'status_pesanan' => 'nullable|in:Draft,Proses,Selesai,Batal',
        ]);

        $pesanan = new Pesanan();
        $pesanan->id_pelanggan = $request->id_pelanggan;
        $pesanan->tanggal_pesanan = $request->tanggal_pesanan ?? Carbon::now();
        $pesanan->total_bayar = 0;
        $pesanan->status_pesanan = $request->status_pesanan ?? 'Draft';
        $pesanan->save();

        return response()->json([
            'id_pesanan' => $pesanan->id_pesanan,
            'id_pelanggan' => $pesanan->id_pelanggan,
            'tanggal_pesanan' => $pesanan->tanggal_pesanan,
            'total_bayar' => $pesanan->total_bayar,
            'status_pesanan' => $pesanan->status_pesanan,
            'message' => 'Pesanan berhasil dibuat'
        ], 201);
    }

    // Tambah item ke pesanan
    public function addItem(Request $request, $id_pesanan)
    {
        // Validasi pesanan ada
        $pesanan = Pesanan::where('id_pesanan', $id_pesanan)->first();
        if (!$pesanan) {
            return response()->json(['message' => 'Pesanan tidak ditemukan'], 404);
        }

        // Validasi input
        $request->validate([
            'id_menu' => 'required|exists:menu,id_menu',
            'jumlah' => 'required|integer|min:1',
            'catatan_khusus' => 'nullable|string',
        ]);

        $menu = Menu::where('id_menu', $request->id_menu)->first();

        // Check apakah item sudah ada di pesanan
        $detail = DetailPesanan::where('id_pesanan', $id_pesanan)
            ->where('id_menu', $request->id_menu)
            ->first();

        if ($detail) {
            // Update jumlah jika sudah ada
            $detail->jumlah += $request->jumlah;
            $detail->catatan_khusus = $request->catatan_khusus ?? $detail->catatan_khusus;
            $detail->save();
        } else {
            // Buat item baru
            $detail = new DetailPesanan();
            $detail->id_pesanan = $id_pesanan;
            $detail->id_menu = $request->id_menu;
            $detail->jumlah = $request->jumlah;
            $detail->catatan_khusus = $request->catatan_khusus ?? '';
            $detail->save();
        }

        // Update total_bayar pesanan
        $this->updateTotalBayar($id_pesanan);

        return response()->json([
            'id_detail' => $detail->id,
            'id_pesanan' => $detail->id_pesanan,
            'id_menu' => $detail->id_menu,
            'nama_menu' => $menu->nama_menu,
            'jumlah' => $detail->jumlah,
            'harga_satuan' => $menu->harga,
            'subtotal' => $detail->jumlah * $menu->harga,
            'catatan_khusus' => $detail->catatan_khusus,
            'message' => 'Item berhasil ditambahkan'
        ], 201);
    }

    // Ambil items dalam pesanan
    public function getItems($id_pesanan)
    {
        $pesanan = Pesanan::where('id_pesanan', $id_pesanan)->first();
        if (!$pesanan) {
            return response()->json(['message' => 'Pesanan tidak ditemukan'], 404);
        }

        $items = DetailPesanan::where('id_pesanan', $id_pesanan)
            ->with(['menu'])
            ->get()
            ->map(function($item) {
                return [
                    'id_detail' => $item->id,
                    'id_pesanan' => $item->id_pesanan,
                    'id_menu' => $item->id_menu,
                    'nama_menu' => $item->menu->nama_menu,
                    'jumlah' => $item->jumlah,
                    'harga_satuan' => $item->menu->harga,
                    'subtotal' => $item->jumlah * $item->menu->harga,
                    'catatan_khusus' => $item->catatan_khusus,
                ];
            });

        return response()->json($items);
    }

    // Hapus item dari pesanan
    public function deleteItem($id_pesanan, $id_detail)
    {
        $pesanan = Pesanan::where('id_pesanan', $id_pesanan)->first();
        if (!$pesanan) {
            return response()->json(['message' => 'Pesanan tidak ditemukan'], 404);
        }

        $detail = DetailPesanan::where('id', $id_detail)
            ->where('id_pesanan', $id_pesanan)
            ->first();

        if (!$detail) {
            return response()->json(['message' => 'Item tidak ditemukan'], 404);
        }

        $detail->delete();

        // Update total_bayar pesanan
        $this->updateTotalBayar($id_pesanan);

        return response()->json(['message' => 'Item berhasil dihapus']);
    }

    // Update item dalam pesanan
    public function updateItem(Request $request, $id_pesanan, $id_detail)
    {
        $pesanan = Pesanan::where('id_pesanan', $id_pesanan)->first();
        if (!$pesanan) {
            return response()->json(['message' => 'Pesanan tidak ditemukan'], 404);
        }

        $detail = DetailPesanan::where('id', $id_detail)
            ->where('id_pesanan', $id_pesanan)
            ->first();

        if (!$detail) {
            return response()->json(['message' => 'Item tidak ditemukan'], 404);
        }

        $request->validate([
            'jumlah' => 'integer|min:1',
            'catatan_khusus' => 'string',
        ]);

        if ($request->has('jumlah')) {
            $detail->jumlah = $request->jumlah;
        }
        if ($request->has('catatan_khusus')) {
            $detail->catatan_khusus = $request->catatan_khusus;
        }
        $detail->save();

        // Update total_bayar pesanan
        $this->updateTotalBayar($id_pesanan);

        $menu = Menu::where('id_menu', $detail->id_menu)->first();

        return response()->json([
            'id_detail' => $detail->id,
            'id_pesanan' => $detail->id_pesanan,
            'id_menu' => $detail->id_menu,
            'nama_menu' => $menu->nama_menu,
            'jumlah' => $detail->jumlah,
            'harga_satuan' => $menu->harga,
            'subtotal' => $detail->jumlah * $menu->harga,
            'catatan_khusus' => $detail->catatan_khusus,
            'message' => 'Item berhasil diupdate'
        ]);
    }

    // Checkout/Konfirmasi pesanan
    public function checkout(Request $request, $id_pesanan)
    {
        $pesanan = Pesanan::where('id_pesanan', $id_pesanan)->first();
        if (!$pesanan) {
            return response()->json(['message' => 'Pesanan tidak ditemukan'], 404);
        }

        $request->validate([
            'status_pesanan' => 'required|in:Draft,Proses,Selesai,Batal',
        ]);

        // Check apakah pesanan memiliki items
        $itemsCount = DetailPesanan::where('id_pesanan', $id_pesanan)->count();
        if ($itemsCount === 0 && $request->status_pesanan !== 'Draft') {
            return response()->json([
                'message' => 'Pesanan tidak memiliki items. Tambahkan item sebelum konfirmasi.'
            ], 400);
        }

        $pesanan->status_pesanan = $request->status_pesanan;
        $pesanan->tanggal_pesanan = $pesanan->tanggal_pesanan ?? Carbon::now();
        $pesanan->save();

        // Ambil detail pesanan
        $pelanggan = Pelanggan::where('id_pelanggan', $pesanan->id_pelanggan)->first();
        $items = DetailPesanan::where('id_pesanan', $id_pesanan)
            ->with(['menu'])
            ->get()
            ->map(function($item) {
                return [
                    'id_menu' => $item->id_menu,
                    'nama_menu' => $item->menu->nama_menu,
                    'jumlah' => $item->jumlah,
                    'harga_satuan' => $item->menu->harga,
                    'subtotal' => $item->jumlah * $item->menu->harga,
                ];
            });

        return response()->json([
            'id_pesanan' => $pesanan->id_pesanan,
            'id_pelanggan' => $pesanan->id_pelanggan,
            'nama_pelanggan' => $pelanggan->nama_pelanggan,
            'tanggal_pesanan' => $pesanan->tanggal_pesanan,
            'total_bayar' => $pesanan->total_bayar,
            'status_pesanan' => $pesanan->status_pesanan,
            'items' => $items,
            'message' => 'Pesanan berhasil dikonfirmasi'
        ]);
    }

    // Helper method untuk update total_bayar
    private function updateTotalBayar($id_pesanan)
    {
        $total = DetailPesanan::where('id_pesanan', $id_pesanan)
            ->with(['menu'])
            ->get()
            ->sum(function($item) {
                return $item->jumlah * $item->menu->harga;
            });

        Pesanan::where('id_pesanan', $id_pesanan)->update(['total_bayar' => $total]);
    }
}
