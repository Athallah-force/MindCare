<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Specialization;
use Illuminate\Http\Request;

class SpecializationController extends Controller
{
    public function index()
    {
        $specializations = Specialization::all();
        return view('admin.specializations.index', compact('specializations'));
    }

    public function create()
    {
        return view('admin.specializations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_spesialisasi' => 'required|string|max:255|unique:specializations,nama_spesialisasi',
        ]);

        Specialization::create($request->all());

        return redirect()->route('admin.specializations.index')->with('status', 'Spesialisasi berhasil ditambahkan.');
    }

    public function edit(Specialization $specialization)
    {
        return view('admin.specializations.edit', compact('specialization'));
    }

    public function update(Request $request, Specialization $specialization)
    {
        $request->validate([
            'nama_spesialisasi' => 'required|string|max:255|unique:specializations,nama_spesialisasi,' . $specialization->id,
        ]);

        $specialization->update($request->all());

        return redirect()->route('admin.specializations.index')->with('status', 'Spesialisasi berhasil diperbarui.');
    }

    public function destroy(Specialization $specialization)
    {
        $specialization->delete();
        return redirect()->route('admin.specializations.index')->with('status', 'Spesialisasi berhasil dihapus.');
    }
}