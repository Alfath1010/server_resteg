<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Pelanggan;

class PelangganController extends Controller
{
    public function getAll()
    {
        $data = Pelanggan::all();
        return response()->json($data);
    }

    public function getItem($id)
    {
        $data = Pelanggan::where('id_pelanggan', '=', $id)->get();

        if (!empty($data)) {
            return response()->json($data);
        } else {
            abort(404, 'Tidak ditemukan');
        }
    }

    public function create(Request $request)
    {
        $data = new Pelanggan;
        $data->id_pelanggan = mt_rand(1, 1000000);
        $data->nama_pelanggan = $request->nama_pelanggan;
        $data->nomor_meja = $request->nomor_meja;
        $data->no_telepon = $request->no_telepon;
        $data->save();

        return response()->json([
            "id_pelanggan" => $data->id_pelanggan,
            "nama_pelanggan" => $data->nama_pelanggan,
            "nomor_meja" => $data->nomor_meja,
            "no_telepon" => $data->no_telepon,
            "message" => 'Pelanggan dibuat'
        ], 201);
    }
    
    public function update(Request $request, String $id_pelanggan)
    {
        if (Pelanggan::where('id_pelanggan', '=', $id_pelanggan)->exists()) {
            $data = Pelanggan::where('id_pelanggan', '=', $id_pelanggan)->first();
            $data->nama_pelanggan = is_null($request->nama_pelanggan) ? $data->nama_pelanggan : $request->nama_pelanggan;
            $data->save();

            return response()->json(["message" => 'Pelanggan diperbaharui'], 200);
        } else {
            abort(404, 'Tidak ditemukan');
        }
    }

    public function delete($id_pelanggan)
    {
        if (Pelanggan::where('id_pelanggan', '=', $id_pelanggan)->exists()) {
            $data = Pelanggan::where('id_pelanggan', '=', $id_pelanggan)->first();
            $data->delete();
            
            return response()->json(["message" => 'Pelanggan dihapus'], 200);
        } else {
            abort(404, 'Tidak ditemukan');
        }
    }
}
