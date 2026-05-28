<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // 1. Menyimpan pesanan baru dari halaman depan Next.js
    public function store(Request $request)
    {
        $request->validate([
            'client_name' => 'required|string|max:255',
            'whatsapp_number' => 'required|string|max:20',
            'package_foundation' => 'required|string',
            'package_infrastructure' => 'required|string',
            'additional_features' => 'nullable|array', 
            'total_price' => 'required|integer',
        ]);

        $featuresString = $request->additional_features 
            ? implode(', ', $request->additional_features) 
            : 'Tidak ada';

        $order = Order::create([
            'client_name' => $request->client_name,
            'whatsapp_number' => $request->whatsapp_number,
            'package_foundation' => $request->package_foundation,
            'package_infrastructure' => $request->package_infrastructure,
            'additional_features' => $featuresString,
            'total_price' => $request->total_price,
            'status' => 'Pending', 
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pesanan Anda berhasil dikunci! Tim kami akan segera menghubungi Anda.',
            'data' => $order
        ], 201);
    }

    // 2. Mengambil semua data order untuk ditampilkan di halaman Admin Panel
    public function index()
    {
        $orders = Order::orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar pesanan berhasil diambil',
            'data' => $orders
        ], 200);
    }

    // Tambahkan ini di dalam class OrderController di Laravel lu

// 1. Fungsi Edit / Update Data (100% MATCH DENGAN MIGRATION LU)
public function update(Request $request, $id)
{
    $order = Order::find($id);
    if (!$order) {
        return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
    }

    $request->validate([
        'client_name' => 'required|string',
        'whatsapp_number' => 'required|string',
        'package_foundation' => 'required|string',
        'package_infrastructure' => 'required|string',
        'additional_features' => 'nullable|array',
        'total_price' => 'required|numeric',
        'status' => 'required|string|in:Pending,In Progress,Completed' // Validasi ketat sesuai ENUM database
    ]);

    // KONVERSI ARRAY JADI STRING SEPERTI DI FUNGSI STORE AGAR TIDAK ERROR
    $featuresString = $request->additional_features 
        ? implode(', ', $request->additional_features) 
        : 'Tidak ada';

    $order->update([
        'client_name' => $request->client_name,
        'whatsapp_number' => $request->whatsapp_number,
        'package_foundation' => $request->package_foundation,
        'package_infrastructure' => $request->package_infrastructure,
        'additional_features' => $featuresString, // Simpan sebagai string biasa
        'total_price' => $request->total_price,
        'status' => $request->status, // Mengirim "In Progress" atau "Completed" yang sudah diizinkan oleh MySQL
    ]);

    return response()->json([
        'success' => true, 
        'message' => 'Pesanan berhasil diperbarui!', 
        'data' => $order
    ]);
}
// 2. Fungsi Hapus / Delete Data
public function destroy($id)
{
    $order = Order::find($id);
    if (!$order) {
        return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
    }

    $order->delete();
    return response()->json(['success' => true, 'message' => 'Pesanan berhasil dihapus!']);
}
}