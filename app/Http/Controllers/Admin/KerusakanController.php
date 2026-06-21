<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kerusakan;
use Illuminate\Http\Request;

class KerusakanController extends Controller
{
    public function index()
    {
        $kerusakan = Kerusakan::orderBy('kode')->get();
        return view('admin.kerusakan.index', compact('kerusakan'));
    }

    public function create()
    {
        return view('admin.kerusakan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|string|max:10|unique:kerusakan,kode',
            'nama_kerusakan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'solusi' => 'nullable|string',
        ]);

        Kerusakan::create($request->all());

        return redirect()->route('admin.kerusakan.index')
            ->with('success', 'Data kerusakan berhasil ditambahkan.');
    }

    public function edit(Kerusakan $kerusakan)
    {
        return view('admin.kerusakan.edit', compact('kerusakan'));
    }

    public function update(Request $request, Kerusakan $kerusakan)
    {
        $request->validate([
            'kode' => 'required|string|max:10|unique:kerusakan,kode,' . $kerusakan->id,
            'nama_kerusakan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'solusi' => 'nullable|string',
        ]);

        $kerusakan->update($request->all());

        return redirect()->route('admin.kerusakan.index')
            ->with('success', 'Data kerusakan berhasil diperbarui.');
    }

    public function destroy(Kerusakan $kerusakan)
    {
        $kerusakan->delete();
        return redirect()->route('admin.kerusakan.index')
            ->with('success', 'Data kerusakan berhasil dihapus.');
    }
}
