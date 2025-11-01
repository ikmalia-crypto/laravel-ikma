<?php

namespace App\Http\Controllers;

use App\Models\Aktivitas;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
class AktivitasController extends Controller
{
    function index() {
        $data = Aktivitas::latest()->get();
        return view('aktivitas.index', compact('data'));
        
    }
    public function create ()
    {
        return view('aktivitas.create');
    }
    public function store (Request $request)
    {
        $request->validate([
            'nama_aktivitas' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tanggal' => 'required|date',
            
        ]);    

        Aktivitas::create($request->all());

        return redirect()->route('aktivitas.index')
                         ->with('success', 'Aktivitas created successfully.');
    }
    public function edit($id)
    {
        $aktivitas = Aktivitas::find($id);
        return view('aktivitas.edit', compact('aktivitas'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_aktivitas' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tanggal' => 'required|date',
            'status' => 'nullable|boolean',
        ]); 
        $aktivitas = Aktivitas::find($id);
        $aktivitas->update([
            'nama_aktivitas' => $request->input('nama_aktivitas'),
            'deskripsi' => $request->input('deskripsi'),
            'tanggal' => $request->input('tanggal'),
            'status' => $request->boolean('status') ?? 0,
        ]);

        return redirect()->route('aktivitas.index')
                         ->with('success', 'Aktivitas updated successfully.');
        
}
    public function destroy($id)
    {
        $aktivitas = Aktivitas::find($id);
        $aktivitas->delete();

        return redirect()->route('aktivitas.index')
                         ->with('success', 'Aktivitas deleted successfully.');
    }
    public function show($id)
    {
        $aktivitas = Aktivitas::findOrFail($id);
        return view('aktivitas.show', compact('aktivitas'));
    }
}
