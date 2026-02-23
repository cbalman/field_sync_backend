<?php

namespace App\Http\Controllers;

use App\Models\Inspection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InspectionController extends Controller
{
    public function index(Request $request)
    {
        $inspections = Inspection::with(['asset', 'user', 'mediaFiles'])
            ->where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->get();

        return response()->json($inspections);
    }

    public function show(Inspection $inspection)
    {
        return response()->json($inspection->load(['asset', 'user', 'mediaFiles']));
    }

    /**
     * Endpoint de sincronización masiva — recibe un batch de inspecciones
     * y las procesa en una sola transacción.
     */
    public function sync(Request $request)
    {
        $request->validate([
            'inspections'           => 'required|array',
            'inspections.*.local_uuid'   => 'required|string',
            'inspections.*.asset_id'     => 'required|integer',
            'inspections.*.form_id'      => 'required|string',
            'inspections.*.form_version' => 'required|integer',
            'inspections.*.form_data'    => 'required|array',
            'inspections.*.device_id'    => 'required|string',
            'inspections.*.created_at'   => 'required|date',
            'inspections.*.updated_at'   => 'required|date',
        ]);

        $results = [];

        DB::transaction(function () use ($request, &$results) {
            foreach ($request->inspections as $data) {
                // Manejo de conflictos: last-write-wins por updated_at
                $existing = Inspection::where('local_uuid', $data['local_uuid'])->first();

                if ($existing) {
                    $incomingUpdatedAt = \Carbon\Carbon::parse($data['updated_at']);
                    if ($incomingUpdatedAt->greaterThan($existing->updated_at)) {
                        $existing->update([
                            'form_data'    => $data['form_data'],
                            'updated_at'   => $data['updated_at'],
                        ]);
                        $results[] = [
                            'local_uuid' => $data['local_uuid'],
                            'remote_id'  => $existing->id,
                            'status'     => 'updated',
                        ];
                    } else {
                        $results[] = [
                            'local_uuid' => $data['local_uuid'],
                            'remote_id'  => $existing->id,
                            'status'     => 'skipped_conflict',
                        ];
                    }
                } else {
                    $inspection = Inspection::create([
                        'local_uuid'   => $data['local_uuid'],
                        'asset_id'     => $data['asset_id'],
                        'user_id'      => $request->user()->id,
                        'form_id'      => $data['form_id'],
                        'form_version' => $data['form_version'],
                        'device_id'    => $data['device_id'],
                        'form_data'    => $data['form_data'],
                        'created_at'   => $data['created_at'],
                        'updated_at'   => $data['updated_at'],
                    ]);

                    $results[] = [
                        'local_uuid' => $data['local_uuid'],
                        'remote_id'  => $inspection->id,
                        'status'     => 'created',
                    ];
                }
            }
        });

        return response()->json([
            'synced' => count($results),
            'results' => $results,
        ]);
    }
}
