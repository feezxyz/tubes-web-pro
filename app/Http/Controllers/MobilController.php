<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\Category;
use Illuminate\Http\Request;

class MobilController extends Controller
{
    public function landing()
    {
        $mobils = Mobil::where('kategori', '!=', 'Paket')->get();
        return view('index', compact('mobils'));
    }

    public function index()
    {
        $mobils = Mobil::all();
        return view('admin.mobil', compact('mobils'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.mobil-create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required',
            'kategori' => 'required',
            'harga' => 'required|integer',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('gambar')) {
             $imageName = time().'.'.$request->gambar->extension();
             $request->gambar->move(public_path('images'), $imageName);
             $validatedData['gambar'] = 'images/' . $imageName;
        }

        Mobil::create($validatedData);

        return redirect()->route('admin.mobil.index')->with('success', 'Mobil berhasil ditambahkan');
    }

    public function edit($id)
    {
        $mobil = Mobil::findOrFail($id);
        $categories = Category::all();
        return view('admin.mobil-edit', compact('mobil', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'nama' => 'required',
            'kategori' => 'required',
            'harga' => 'required|integer',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:tersedia,disewa',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $mobil = Mobil::findOrFail($id);

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($mobil->gambar && file_exists(public_path($mobil->gambar))) {
                unlink(public_path($mobil->gambar));
            }

            $imageName = time().'.'.$request->gambar->extension();
            $request->gambar->move(public_path('images'), $imageName);
            $validatedData['gambar'] = 'images/' . $imageName;
        }

        $mobil->update($validatedData);

        return redirect()->route('admin.mobil.index')->with('success', 'Mobil berhasil diupdate');
    }

    public function destroy($id)
    {
        Mobil::destroy($id);
        return redirect()->route('admin.mobil.index')->with('success', 'Mobil berhasil dihapus');
    }
}
