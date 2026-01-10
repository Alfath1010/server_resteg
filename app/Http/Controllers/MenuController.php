<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\KategoriMenu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        return response()->json(Menu::all());
    }

    public function show($id)
    {
        $menu = Menu::find($id);
        if (! $menu) {
            return response()->json(['message' => 'Menu not found'], 404);
        }
        return response()->json($menu);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_menu' => 'required|string',
            'harga' => 'required|integer',
            'id_kategori' => 'sometimes|integer|exists:kategori_menu,id_kategori',
            'nama_kategori' => 'sometimes|required_without:id_kategori|string',
        ]);

        // Determine kategori: prefer id_kategori if provided; otherwise create/find by nama_kategori
        if (isset($data['id_kategori'])) {
            $kategoriId = $data['id_kategori'];
        } else {
            $kategori = KategoriMenu::firstOrCreate([
                'nama_kategori' => $data['nama_kategori'],
            ]);
            $kategoriId = $kategori->id_kategori;
        }

        $menu = Menu::create([
            'nama_menu' => $data['nama_menu'],
            'harga' => $data['harga'],
            'id_kategori' => $kategoriId,
        ]);

        return response()->json($menu, 201);
    }

    public function update(Request $request, $id)
    {
        $menu = Menu::find($id);
        if (! $menu) {
            return response()->json(['message' => 'Menu not found'], 404);
        }

        $data = $request->validate([
            'nama_menu' => 'sometimes|required|string',
            'harga' => 'sometimes|required|integer',
            'id_kategori' => 'sometimes|required|integer|exists:kategori_menu,id_kategori',
        ]);

        $menu->update($data);
        return response()->json($menu);
    }

    public function destroy($id)
    {
        $menu = Menu::find($id);
        if (! $menu) {
            return response()->json(['message' => 'Menu not found'], 404);
        }

        $menu->delete();
        return response()->json(['message' => 'Menu deleted']);
    }
}
