<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room; // Pastikan Model Room ter-import

class RoomController extends Controller
{
    /**
     * 1. Menampilkan semua daftar ruangan
     * URL: GET /api/rooms
     */
    public function index()
    {
        $rooms = Room::all();

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil mengambil daftar ruangan',
            'data' => $rooms
        ], 200);
    }

    /**
     * 2. Menampilkan detail satu ruangan saja
     * URL: GET /api/rooms/{id}
     * Sangat berguna saat user klik salah satu kartu ruangan di dashboard
     */
    public function show($id)
    {
        $room = Room::find($id);

        if (!$room) {
            return response()->json([
                'status' => 'error',
                'message' => 'Ruangan tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $room
        ], 200);
    }

    /**
     * 3. (Opsional) Menambah ruangan baru
     * Hanya digunakan jika Anda membuat fitur input ruangan di aplikasi/web admin
     */
    public function store(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json([
                'status' => 'error',
                'message' => 'Akses ditolak. Hanya admin yang dapat menambah ruangan.',
            ], 403);
        }

        $request->validate([
            'nama_ruangan' => 'required|string',
            'gedung' => 'required|string',
            'kapasitas' => 'required|integer|min:1',
            'fasilitas' => 'nullable|string',
        ]);

        $room = Room::create($request->only([
            'nama_ruangan',
            'gedung',
            'kapasitas',
            'fasilitas',
        ]));

        return response()->json([
            'status' => 'success',
            'message' => 'Ruangan berhasil ditambahkan',
            'data' => $room
        ], 201);
    }
}