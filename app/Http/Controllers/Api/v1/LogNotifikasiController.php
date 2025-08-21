<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use App\Models\LogNotifikasi;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class LogNotifikasiController extends Controller
{
    public function index(Request $request)
    {
        $query = LogNotifikasi::with([
            'user',
            'perangkat.latestSensorData.statusMonitor'
        ])->latest();

        // Search berdasarkan pesan
        if ($request->has('search') && $request->search != '') {
            $query->where('pesan', 'like', '%' . $request->search . '%');
        }

        // Filter berdasarkan lokasi perangkat
        if ($request->has('lokasi') && $request->lokasi != '') {
            $query->whereHas('perangkat', function ($q) use ($request) {
                $q->where('lokasi', 'like', '%' . $request->lokasi . '%');
            });
        }

        // Pagination default 10 per halaman
        $perPage = $request->get('per_page', 10);
        $logs = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Daftar log notifikasi',
            'data' => $logs,
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pesan' => 'required',
            'user_id' => 'required|exists:users,id',
            'perangkat_id' => 'required|exists:perangkat,id',
            'type' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'data' => $validator->errors()
            ], 422);
        }

        $log = LogNotifikasi::create([
            'pesan' => $request->pesan,
            'user_id' => $request->user_id,
            'perangkat_id' => $request->perangkat_id,
            'type' => $request->type,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Log notifikasi berhasil dibuat',
            'data' => $log,
        ], 201);
    }
}
