<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    public function index()
    {
        return response()->json(Asset::orderBy('name')->get());
    }

    public function show(Asset $asset)
    {
        return response()->json($asset->load('inspections.user'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string',
            'type'        => 'required|string',
            'location'    => 'nullable|string',
            'serial_number' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $asset = Asset::create($request->all());
        return response()->json($asset, 201);
    }

    public function update(Request $request, Asset $asset)
    {
        $asset->update($request->all());
        return response()->json($asset);
    }
}
