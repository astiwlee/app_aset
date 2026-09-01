<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lokasi;

class LokasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $lokasi = Lokasi::all();
        return view('lokasi.index',compact('lokasi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('lokasi.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_lokasi' => 'required',
            'ruangan' => 'required',
            'keterangan' => 'nullable',
        ]);
        lokasi::create($request->all());
        return redirect()->route('lokasi.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $lokasi = Lokasi::find($id);
        return view('lokasi.edit',compact('lokasi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'ruangan' => 'required|string|max:255',
            'keterangan' => 'nullable',
        ]);
        $updatedata = Lokasi::findOrFail($id);
        $updatedata->update([
            'nama_lokasi' => $request->nama_lokasi,
            'ruangan' => $request->ruangan,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('lokasi.index');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Lokasi::where('lokasi_id',$id)->delete();
        return redirect()->route('lokasi.index');
    }
}
