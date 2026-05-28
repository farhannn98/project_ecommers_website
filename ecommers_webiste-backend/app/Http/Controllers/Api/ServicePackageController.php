<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ServicePackage; // Pastikan nama model lu sesuai
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ServicePackageController extends Controller
{
    // Fungsi index & store lu yang sudah ada biarkan tetap di sini...
    public function index()
    {
        $packages = ServicePackage::all();
        return response()->json([
            'success' => true,
            'data' => $packages
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:foundation,infrastructure,addon',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $package = ServicePackage::create($request->all());

        return response()->json([
            'success' => true,
            'data' => $package
        ], 201);
    }


    // ➕ TAMBAHKAN FUNGSI UPDATE INI (Untuk Edit Harga)
    public function update(Request $request, $id)
    {
        // 1. Cari data paket berdasarkan ID
        $package = ServicePackage::find($id);

        if (!$package) {
            return response()->json([
                'success' => false,
                'message' => 'Data paket tidak ditemukan, bro!'
            ], 404);
        }

        // 2. Validasi inputan dari Next.js
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // 3. Update data di database
        $package->update([
            'name' => $request->name,
            'price' => $request->price,
        ]);

        // 4. Kembalikan respon sukses ke frontend
        return response()->json([
            'success' => true,
            'message' => 'Paket berhasil diperbarui!',
            'data' => $package
        ]);
    }

    // ➕ TAMBAHKAN FUNGSI DESTROY INI (Untuk Hapus Paket)
    public function destroy($id)
    {
        $package = ServicePackage::find($id);

        if (!$package) {
            return response()->json([
                'success' => false,
                'message' => 'Data paket emang kagak ada, bro!'
            ], 404);
        }

        // Hapus dari database
        $package->delete();

        return response()->json([
            'success' => true,
            'message' => 'Paket sukses dihapus!'
        ]);
    }
}