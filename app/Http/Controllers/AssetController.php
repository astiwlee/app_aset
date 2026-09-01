<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    public function index()
    {
        $assets = Asset::all();

        return view('assets.index', compact('assets'));
    }

    public function create()
    {
        return view('assets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:assets,code',
            'name' => 'required',
            'quantity' => 'required|integer',
            'status' => 'required',
        ]);

        Asset::create($request->all());

        return redirect()->route('assets.index');
    }

    public function show($id)
    {
        $asset = Asset::findOrFail($id);

        return view('assets.show', compact('asset'));
    }

    public function edit($id)
    {
        $asset = Asset::findOrFail($id);

        return view('assets.edit', compact('asset'));
    }

    public function update(Request $request, $id)
    {
        $asset = Asset::findOrFail($id);

        $request->validate([
            'code' => 'required',
            'name' => 'required',
            'quantity' => 'required|integer',
            'status' => 'required',
        ]);

        $asset->update($request->all());

        return redirect()->route('assets.index');
    }

    public function destroy($id)
    {
        $asset = Asset::findOrFail($id);

        $asset->delete();

        return redirect()->route('assets.index');
    }
}