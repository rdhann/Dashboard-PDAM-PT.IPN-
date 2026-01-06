<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pdam;

class PdamController extends Controller
{
    public function dashboard()
    {
        $pdams = Pdam::all();
        return view('dashboard', compact('pdams'));
    }

    public function index()
    {
        $pdams = Pdam::all();
        return view('database', compact('pdams'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'portal' => 'required|url',
        ]);

        Pdam::create([
            'nama' => $request->nama,
            'portal' => $request->portal,
        ]);

        return redirect()->route('database')->with('success', 'PDAM berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $pdam = Pdam::findOrFail($id);
        $pdam->delete();

        return redirect()->route('database')->with('success', 'Data berhasil dihapus!');
    }

    public function show($id)
    {
        $pdam = Pdam::findOrFail($id);
        $pdams = Pdam::all();
        return view('pdams.show', compact('pdam', 'pdams'));
    }

    // Tambahan baru 👇
    public function edit($id)
    {
        $pdam = Pdam::findOrFail($id);
        return view('edit-pdam', compact('pdam'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'portal' => 'required|url',
        ]);

        $pdam = Pdam::findOrFail($id);
        $pdam->update([
            'nama' => $request->nama,
            'portal' => $request->portal,
        ]);

        return redirect()->route('database')->with('success', 'Data PDAM berhasil diperbarui!');
    }
}
