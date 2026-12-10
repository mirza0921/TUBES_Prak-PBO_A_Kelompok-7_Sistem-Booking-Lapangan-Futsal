<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LapanganController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'status' => true,
            'data' => Lapangan::all(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100|unique:lapangan,nama',
            'jenis' => 'required|string|max:20',
            'harga_per_jam' => 'required|integer|min:0',
        ]);

        $lapangan = Lapangan::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Lapangan berhasil ditambahkan',
            'data' => $lapangan,
        ], 201);
    }
}