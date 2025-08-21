<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Perangkat;
use App\Models\SensorData;
use Illuminate\Http\Request;
use App\Models\StatusMonitor;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class SensorMonitorController extends Controller
{
    public function index()
    {
        $perangkat = Perangkat::with(['latestSensorData.statusMonitor'])->get();

        if ($perangkat->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada perangkat dengan data sensor terbaru',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data perangkat dan sensor terbaru berhasil diambil',
            'data' => $perangkat,
        ]);
    }

    public function connected(Request $request)
    {
        $perPage = $request->get('per_page', 10);

        $perangkat = Perangkat::whereHas('sensorData.statusMonitor')
            ->with([
                'sensorData' => function ($query) {
                    $query->with('statusMonitor')
                        ->orderByDesc('tanggal')
                        ->orderByDesc('jam');
                }
            ])
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Perangkat dengan SensorData dan StatusMonitor yang terhubung',
            'data' => $perangkat,
        ]);
    }

    public function show($id)
    {
        $perangkat = Perangkat::with([
            'sensorData' => function ($query) {
                $query->with('statusMonitor')
                    ->orderByDesc('tanggal')
                    ->orderByDesc('jam');
            }
        ])->find($id);

        if (!$perangkat) {
            return response()->json([
                'success' => false,
                'message' => 'Perangkat tidak ditemukan',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail perangkat dengan data sensor dan status monitor',
            'data' => $perangkat,
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'perangkat_id' => 'required|exists:perangkat,id',
            'ketinggian_air' => 'required|numeric',
            'curah_hujan' => 'required|numeric',
            'debit_air' => 'required|numeric',
            'tanggal' => 'required|date',
            'jam' => 'required',

            'status_ketinggian_air' => 'required|string',
            'status_curah_hujan' => 'required|string',
            'status_debit_air' => 'required|string',
            'status_banjir' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'data' => $validator->errors(),
            ], 422);
        }

        $sensorData = SensorData::create([
            'perangkat_id' => $request->perangkat_id,
            'ketinggian_air' => $request->ketinggian_air,
            'curah_hujan' => $request->curah_hujan,
            'debit_air' => $request->debit_air,
            'tanggal' => $request->tanggal,
            'jam' => $request->jam,
        ]);

        $status = StatusMonitor::create([
            'sensor_data_id' => $sensorData->id,
            'status_ketinggian_air' => $request->status_ketinggian_air,
            'status_curah_hujan' => $request->status_curah_hujan,
            'status_debit_air' => $request->status_debit_air,
            'status_banjir' => $request->status_banjir,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data sensor dan status berhasil disimpan',
            'data' => [
                'sensor_data' => $sensorData,
                'status_monitor' => $status,
            ],
        ], 201);
    }
}
