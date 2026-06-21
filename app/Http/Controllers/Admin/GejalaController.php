<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gejala;
use Illuminate\Http\Request;

class GejalaController extends Controller
{
    public function index()
    {
        $gejala = Gejala::orderBy('kode')->get();
        return view('admin.gejala.index', compact('gejala'));
    }

    public function create()
    {
        return view('admin.gejala.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|string|max:10|unique:gejala,kode',
            'nama_gejala' => 'required|string|max:255',
            'cf_pakar' => 'required|numeric|between:0,1',
        ]);

        Gejala::create($request->all());

        return redirect()->route('admin.gejala.index')
            ->with('success', 'Data gejala berhasil ditambahkan.');
    }

    public function edit(Gejala $gejala)
    {
        return view('admin.gejala.edit', compact('gejala'));
    }

    public function update(Request $request, Gejala $gejala)
    {
        $request->validate([
            'kode' => 'required|string|max:10|unique:gejala,kode,' . $gejala->id,
            'nama_gejala' => 'required|string|max:255',
            'cf_pakar' => 'required|numeric|between:0,1',
        ]);

        $gejala->update($request->all());

        return redirect()->route('admin.gejala.index')
            ->with('success', 'Data gejala berhasil diperbarui.');
    }

    public function destroy(Gejala $gejala)
    {
        $gejala->delete();
        return redirect()->route('admin.gejala.index')
            ->with('success', 'Data gejala berhasil dihapus.');
    }
}
