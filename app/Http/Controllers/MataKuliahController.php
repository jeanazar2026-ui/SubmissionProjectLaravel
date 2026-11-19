<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    
public function index()
{
    $matakuliahs = MataKuliah::all();

    return view('matakuliah.index', compact('matakuliahs'));
}

public function create()
{
    return view('matakuliah.create');
}

public function store(Request $request)
{
    $validated = $request->validate([
        'kode_matakuliah' => 'required|unique:matakuliahs,kode_matakuliah',
        'nama_matakuliah' => 'required',
        'sks' => 'required|integer|min:1|max:6',
    ]);

    MataKuliah::create($validated);

    return redirect()->route('matakuliah.index')
        ->with('success', 'Data Mata Kuliah berhasil ditambahkan.');
}

public function show(MataKuliah $matakuliah)
{
    return view('matakuliah.show', compact('matakuliah'));
}

}
