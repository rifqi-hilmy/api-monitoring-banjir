<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Perangkat;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class PerangkatController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $search = $request->get('search');
        $status = $request->get('status');
        $tipe = $request->get('tipe');

        $query = Perangkat::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_perangkat', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%")
                    ->orWhere('tipe', 'like', "%{$search}%");
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($tipe) {
            $query->where('tipe', $tipe);
        }

        $perangkat = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'List semua perangkat',
            'data' => $perangkat,
        ]);
    }


    public function show($id)
    {
        $perangkat = Perangkat::find($id);

        if (!$perangkat) {
            return response()->json([
                'success' => false,
                'message' => 'Perangkat tidak ditemukan',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail perangkat',
            'data' => $perangkat,
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_perangkat' => 'required|string',
            'lokasi' => 'required|string',
            'status' => 'required|in:aktif,nonaktif',
            'tipe' => 'nullable|string',
            'perangkat_parent_id' => 'nullable|exists:perangkat,id',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'data' => $validator->errors(),
            ], 422);
        }

        $perangkat = Perangkat::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Perangkat berhasil dibuat',
            'data' => $perangkat,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $perangkat = Perangkat::find($id);

        if (!$perangkat) {
            return response()->json([
                'success' => false,
                'message' => 'Perangkat tidak ditemukan',
                'data' => null,
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_perangkat' => 'sometimes|required|string',
            'lokasi' => 'sometimes|required|string',
            'status' => 'sometimes|required|in:aktif,nonaktif',
            'tipe' => 'sometimes|nullable|string',
            'perangkat_parent_id' => 'sometimes|nullable|exists:perangkat,id',
            'latitude' => 'sometimes|required|numeric',
            'longitude' => 'sometimes|required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'data' => $validator->errors(),
            ], 422);
        }

        $perangkat->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Perangkat berhasil diperbarui',
            'data' => $perangkat,
        ]);
    }

    public function destroy($id)
    {
        $perangkat = Perangkat::find($id);

        if (!$perangkat) {
            return response()->json([
                'success' => false,
                'message' => 'Perangkat tidak ditemukan',
                'data' => null,
            ], 404);
        }

        $perangkat->delete();

        return response()->json([
            'success' => true,
            'message' => 'Perangkat berhasil dihapus',
            'data' => null,
        ]);
    }
}
