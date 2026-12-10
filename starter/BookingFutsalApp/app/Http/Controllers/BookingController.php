<?php

namespace App\Http\Controllers;

use App\Exceptions\BookingTidakBisaDibatalkanException;
use App\Exceptions\DurasiTidakValidException;
use App\Exceptions\JadwalBentrokException;
use App\Services\BookingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function __construct(private BookingService $service)
    {
    }

    public function index(): JsonResponse
    {
        return response()->json([
            'status' => true,
            'data' => $this->service->semua(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggan,id',
            'lapangan_id' => 'required|exists:lapangan,id',
            'tanggal' => 'required|date|after_or_equal:today',
            'jam_mulai' => 'required|integer|between:8,22',
            'durasi' => 'required|integer|min:1',
        ]);

        try {
            $booking = $this->service->buat($validated);
        } catch (DurasiTidakValidException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 422);
        } catch (JadwalBentrokException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 409);
        }

        return response()->json([
            'status' => true,
            'message' => 'Booking berhasil dibuat',
            'data' => $booking->load(['pelanggan', 'lapangan']),
        ], 201);
    }

    public function batal(string $id): JsonResponse
    {
        try {
            $booking = $this->service->batal((int) $id);
        } catch (BookingTidakBisaDibatalkanException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'status_saat_ini' => $e->status->value,
            ], 422);
        }

        return response()->json([
            'status' => true,
            'message' => 'Booking berhasil dibatalkan',
            'data' => $booking,
        ]);
    }
}