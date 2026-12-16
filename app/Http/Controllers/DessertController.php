<?php

namespace App\Http\Controllers;

use App\Models\Dessert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DessertController extends Controller
{
    public function  index()
    {
        $desserts = Dessert::latest()->get();

        return view('admin.desserts.index', compact('desserts'));
    }

    public function create()
    {
        return view('admin.desserts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_dessert' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'komposisi' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'kategori' => 'required|string|max:255',
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')
                ->store('desserts', 'public');
        }

        Dessert::create($data);

        return redirect()->route('admin.desserts.index')
            ->with('success', 'Dessert berhasil ditambahkan!');
    }

    public function edit(Dessert $dessert)
    {
        return view('admin.desserts.edit', compact('dessert'));
    }

    public function update(Request $request, Dessert $dessert)
    {
        $request->validate([
            'nama_dessert' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'komposisi' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'kategori' => 'required|string|max:255',
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            if ($dessert->gambar) {
                Storage::disk('public')->delete($dessert->gambar);
            }

            $data['gambar'] = $request->file('gambar')
                ->store('desserts', 'public');
        }

        $dessert->update($data);

        return redirect()->route('admin.desserts.index')
            ->with('success', 'Dessert berhasil diperbarui!');
    }

    public function destroy(Dessert $dessert)
    {
        if ($dessert->gambar) {
            Storage::disk('public')->delete($dessert->gambar);
        }

        $dessert->delete();

        return redirect()->route('admin.desserts.index')
            ->with('success', 'Dessert berhasil dihapus!');
    }
}
