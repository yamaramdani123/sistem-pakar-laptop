<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TempatServis;
use Illuminate\Http\Request;

class TempatServisController extends Controller
{
    public function index()
    {
        $tempatServis = TempatServis::all();
        return view('admin.tempat-servis.index', compact('tempatServis'));
    }

    public function create()
    {
        return view('admin.tempat-servis.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_toko' => 'required|string|max:255',
            'alamat' => 'required|string',
            'telepon' => 'required|string|max:20',
            'maps_url' => 'nullable|string',
        ]);

        TempatServis::create($request->all());

        return redirect()->route('admin.tempat-servis.index')
            ->with('success', 'Tempat servis berhasil ditambahkan.');
    }

    public function edit(TempatServis $tempatServis)
    {
        return view('admin.tempat-servis.edit', compact('tempatServis'));
    }

    public function update(Request $request, TempatServis $tempatServis)
    {
        $request->validate([
            'nama_toko' => 'required|string|max:255',
            'alamat' => 'required|string',
            'telepon' => 'required|string|max:20',
            'maps_url' => 'nullable|string',
        ]);

        $tempatServis->update($request->all());

        return redirect()->route('admin.tempat-servis.index')
            ->with('success', 'Tempat servis berhasil diperbarui.');
    }

    public function destroy(TempatServis $tempatServis)
    {
        $tempatServis->delete();
        return redirect()->route('admin.tempat-servis.index')
            ->with('success', 'Tempat servis berhasil dihapus.');
    }
}
