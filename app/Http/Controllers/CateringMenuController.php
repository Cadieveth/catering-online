<?php

namespace App\Http\Controllers;

use App\Models\CateringMenu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CateringMenuController extends Controller
{
    // Menampilkan daftar menu untuk Admin
    public function index()
    {
        $menus = CateringMenu::latest()->get();
        return view('admin.menus.index', compact('menus'));
    }

    // Menampilkan form tambah menu
    public function create()
    {
        return view('admin.menus.create');
    }

    // Menyimpan data menu baru
    public function store(Request $request)
    {
        $request->validate([
            'menu_code' => 'required|unique:catering_menus,menu_code',
            'menu_name' => 'required',
            'menu_qty'  => 'required|integer',
            'menu_price'=> 'required|numeric',
            'menu_img'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // Max 2MB
        ]);

        $path = null;
        if ($request->hasFile('menu_img')) {
            $path = $request->file('menu_img')->store('menus', 'public');
        }

        CateringMenu::create([
            'menu_code'  => $request->menu_code,
            'menu_name'  => $request->menu_name,
            'menu_qty'   => $request->menu_qty,
            'menu_price' => $request->menu_price,
            'menu_desc'  => $request->menu_desc,
            'menu_img'   => $path,
        ]);

        return redirect()->route('menus.index')->with('success', 'Menu berhasil ditambahkan!');
    }

    // Form edit
    public function edit($id)
    {
        $menu = CateringMenu::findOrFail($id);
        return view('admin.menus.edit', compact('menu'));
    }

    // Update data
    public function update(Request $request, $id)
    {
        $menu = CateringMenu::findOrFail($id);

        $request->validate([
            'menu_name'  => 'required',
            'menu_qty'   => 'required|integer',
            'menu_price' => 'required|numeric',
            'menu_img'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // handle image
        if ($request->hasFile('menu_img')) {
            if ($menu->menu_img) {
                Storage::disk('public')->delete($menu->menu_img);
            }
            $menu->menu_img = $request->file('menu_img')->store('menus', 'public');
        }

        $menu->update([
            'menu_name'  => $request->menu_name,
            'menu_qty'   => $request->menu_qty,
            'menu_price' => $request->menu_price,
            'menu_desc'  => $request->menu_desc,
        ]);

        return redirect()
            ->route('menus.index')
            ->with('success', 'Data berhasil diupdate');
    }

    // Delete
    public function destroy($id)
    {
        $menu = CateringMenu::findOrFail($id);

        if ($menu->menu_img) {
            Storage::disk('public')->delete($menu->menu_img);
        }

        $menu->delete();

        return redirect()
            ->route('menus.index')
            ->with('success', 'Data berhasil dihapus');
    }
}