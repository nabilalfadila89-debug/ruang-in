<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use Illuminate\Support\Facades\Storage;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Booking::with(['room', 'user'])->latest();

        if ($user->role !== 'admin') {
            $query->where('user_id', $user->id);
        }

        $bookings = $query->get();

        return response()->json([
            'status' => 'success',
            'data' => $bookings,
        ], 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'tanggal_pesan' => 'required|date|after_or_equal:today',
            'waktu_mulai' => 'required|date_format:H:i',
            'waktu_selesai' => 'required|date_format:H:i|after:waktu_mulai',
            'keperluan' => 'required|string',
            'lampiran_pdf' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $filePath = null;
        if ($request->hasFile('lampiran_pdf')) {
            $filePath = $request->file('lampiran_pdf')->store('bookings', 'public');
        }

        $bookingNumber = 'BK-' . date('Y') . '-' . strtoupper(uniqid());

        $booking = Booking::create([
            'booking_number' => $bookingNumber,
            'user_id' => $request->user()->id,
            'room_id' => $request->room_id,
            'tanggal_pesan' => $request->tanggal_pesan,
            'waktu_mulai' => $request->waktu_mulai,
            'waktu_selesai' => $request->waktu_selesai,
            'keperluan' => $request->keperluan,
            'lampiran_pdf' => $filePath,
            'status' => 'pending',
        ]);

        $booking->load(['room', 'user']);

        return response()->json([
            'status' => 'success',
            'message' => 'Pemesanan berhasil diajukan',
            'data' => $booking,
        ], 201);
    }

    public function updateStatus(Request $request, $id)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json([
                'status' => 'error',
                'message' => 'Akses ditolak. Hanya admin yang dapat mengubah status.',
            ], 403);
        }

        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $booking = Booking::find($id);

        if (!$booking) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pemesanan tidak ditemukan',
            ], 404);
        }

        $booking->update(['status' => $request->status]);
        $booking->load(['room', 'user']);

        return response()->json([
            'status' => 'success',
            'message' => 'Status pemesanan berhasil diperbarui',
            'data' => $booking,
        ], 200);
    }
}
