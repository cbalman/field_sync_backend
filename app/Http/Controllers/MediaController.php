<?php

namespace App\Http\Controllers;

use App\Models\Inspection;
use App\Models\MediaFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'file'          => 'required|file|max:10240', // 10MB max
            'local_uuid'    => 'required|string',
            'inspection_uuid' => 'required|string',
            'field_id'      => 'required|string',
            'type'          => 'required|in:photo,signature',
        ]);

        $inspection = Inspection::where('local_uuid', $request->inspection_uuid)->firstOrFail();

        $path = $request->file('file')->store(
            "inspections/{$inspection->id}/{$request->field_id}",
            'public'
        );

        $url = Storage::url($path);

        $media = MediaFile::create([
            'local_uuid'    => $request->local_uuid,
            'inspection_id' => $inspection->id,
            'field_id'      => $request->field_id,
            'path'          => $path,
            'url'           => $url,
            'type'          => $request->type,
            'file_size_bytes' => $request->file('file')->getSize(),
        ]);

        return response()->json([
            'id'         => $media->id,
            'local_uuid' => $media->local_uuid,
            'url'        => $url,
        ], 201);
    }
}
