<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PortfolioController extends Controller
{
    // 1. Ambil semua data portfolio (Bisa diakses Publik & Admin)
    public function index()
    {
        $portfolios = Portfolio::orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar portofolio berhasil diambil',
            'data' => $portfolios
        ], 200);
    }

    // 2. Simpan Portfolio Baru (Dari Admin Panel Next.js)
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'description' => 'required|string',
            'features' => 'nullable|array',
            'tech_stack' => 'nullable|array',
            'total_investment' => 'required|numeric',
            'timeline' => 'required|string',
            'complexity' => 'required|string',
            'demo_url' => 'nullable|url',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048', // Batasan upload max 2MB
            'status' => 'required|in:Published,Draft'
        ]);

        // Proses Upload Gambar ke storage/app/public/portfolios
        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imagePath = $file->store('portfolios', 'public');
        }

        // Bikin data baru ke database
        $portfolio = Portfolio::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . Str::random(5), // Auto-slug + random string biar unik
            'category' => $request->category,
            'description' => $request->description,
            'features' => $request->features, // Laravel otomatis cast array ke JSON karena Model Casting
            'tech_stack' => $request->tech_stack,
            'total_investment' => $request->total_investment,
            'timeline' => $request->timeline,
            'complexity' => $request->complexity,
            'demo_url' => $request->demo_url,
            'image_path' => $imagePath,
            'status' => $request->status,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Portofolio berhasil ditambahkan!',
            'data' => $portfolio
        ], 201);
    }

    // 3. Ambil Detail Singel Portfolio berdasarkan Slug (Bagus buat halaman detail publik)
    public function show($slug)
    {
        $portfolio = Portfolio::where('slug', $slug)->first();

        if (!$portfolio) {
            return response()->json([
                'success' => false,
                'message' => 'Portofolio tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail portofolio berhasil diambil',
            'data' => $portfolio
        ], 200);
    }

    // 4. Update Data Portfolio Lama
    public function update(Request $request, $id)
    {
        $portfolio = Portfolio::find($id);
        if (!$portfolio) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'description' => 'required|string',
            'features' => 'nullable|array',
            'tech_stack' => 'nullable|array',
            'total_investment' => 'required|numeric',
            'timeline' => 'required|string',
            'complexity' => 'required|string',
            'demo_url' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // Boleh kosong saat update kalau gak ganti gambar
            'status' => 'required|in:Published,Draft'
        ]);

        // Logika update gambar
        $imagePath = $portfolio->image_path;
        if ($request->hasFile('image')) {
            // Hapus gambar lama biar storage gak penuh sesak sampah
            if ($portfolio->image_path && Storage::disk('public')->exists($portfolio->image_path)) {
                Storage::disk('public')->delete($portfolio->image_path);
            }
            // Simpan gambar baru
            $imagePath = $request->file('image')->store('portfolios', 'public');
        }

        $portfolio->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . Str::random(5), // Perbarui slug juga jika judul ganti
            'category' => $request->category,
            'description' => $request->description,
            'features' => $request->features,
            'tech_stack' => $request->tech_stack,
            'total_investment' => $request->total_investment,
            'timeline' => $request->timeline,
            'complexity' => $request->complexity,
            'demo_url' => $request->demo_url,
            'image_path' => $imagePath,
            'status' => $request->status,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Portofolio berhasil diperbarui!',
            'data' => $portfolio
        ], 200);
    }

    // 5. Hapus Portfolio total dari Database & Storage
    public function destroy($id)
    {
        $portfolio = Portfolio::find($id);
        if (!$portfolio) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

        // Hapus file gambarnya dulu dari folder storage sebelum datanya di-wipe out
        if ($portfolio->image_path && Storage::disk('public')->exists($portfolio->image_path)) {
            Storage::disk('public')->delete($portfolio->image_path);
        }

        $portfolio->delete();

        return response()->json([
            'success' => true,
            'message' => 'Portofolio beserta gambarnya berhasil dihapus permanen!'
        ], 200);
    }
}