<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teknisi;

class TeknisiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teknisi = Teknisi::all();
        return view('home.teknisi.index', compact('teknisi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('home.teknisi.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_teknisi' => 'required|string|max:100',
            'no_telp' => 'required|string|max:15',
        ]);

        Teknisi::create([
            'nama_teknisi' => $request->nama_teknisi,
            'no_telp' => $request->no_telp,
        ]);

        return redirect()->route('teknisi.index')->with('success', 'Teknisi created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $teknisi = Teknisi::findOrFail($id);
        return view('home.teknisi.edit', compact('teknisi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_teknisi' => 'required|string|max:100',
            'no_telp' => 'required|string|max:15',
        ]);

        $teknisi = Teknisi::findOrFail($id);
        $teknisi->update([
            'nama_teknisi' => $request->nama_teknisi,
            'no_telp' => $request->no_telp,
        ]);

        return redirect()->route('teknisi.index')->with('success', 'Teknisi updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $teknisi = Teknisi::findOrFail($id);
        $teknisi->delete();

        return redirect()->route('teknisi.index')->with('success', 'Teknisi deleted successfully.');
    }
}
