<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;       // <--- Pastikan nama Model Order lu sesuai ya bro
use App\Models\Portfolio;   // <--- Pastikan nama Model Portfolio lu sesuai
use App\Models\ServicePackage;     // <--- Pastikan nama Model Pricing lu sesuai
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function getStats()
    {
        try {
            // 1. HITUNG ANGKA UTAMA UNTUK CARD STATISTIK (Logika Omzet Nyata)
            // Hitung 100% dari proyek yang sudah Completed
            $salesCompleted = Order::where('status', 'Completed')->sum('total_price');
            
            // Hitung 50% (DP) dari proyek yang masih In Progress
            $salesInProgressDP = Order::where('status', 'In Progress')->sum('total_price') * 0.5;
            
            // Total Penjualan Riil yang sudah masuk rekening
            $totalSales = $salesCompleted + $salesInProgressDP;

            $totalOrders = Order::count();
            $totalPortfolios = Portfolio::where('status', 'Published')->count();
            $totalServicePackage = ServicePackage::count();

            // 2. LOGIKA GRAFIK BULANAN (Menyesuaikan Omzet Nyata per Bulan)
            $monthlyOrders = Order::whereYear('created_at', date('Y'))
                ->whereIn('status', ['Completed', 'In Progress'])
                ->get();

            $months = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            $chartData = [];

            foreach ($months as $num => $name) {
                // Filter data order berdasarkan bulan terkait dan reset urutan index-nya (.values())
                $orderBulanIni = $monthlyOrders->filter(function ($order) use ($num) {
                    return date('n', strtotime($order->created_at)) == $num;
                })->values();

                $penjualanBulanIni = 0;
                foreach ($orderBulanIni as $order) {
                    if ($order->status === 'Completed') {
                        $penjualanBulanIni += $order->total_price;
                    } elseif ($order->status === 'In Progress') {
                        $penjualanBulanIni += ($order->total_price * 0.5); // Hitung DP-nya saja
                    }
                }

                $chartData[] = [
                    'name' => $name,
                    'Penjualan' => (float)$penjualanBulanIni,
                    'Orderan' => (int)$orderBulanIni->count(),
                ];
            }

            // 3. KEMBALIKAN DATA JSON YANG SUDAH BERES
            return response()->json([
                'success' => true,
                'stats' => [
                    'total_sales' => (float)$totalSales,
                    'total_orders' => (int)$totalOrders,
                    'total_portfolios' => (int)$totalPortfolios,
                    'total_service_packages' => (int)$totalServicePackage
                ],
                'chart_data' => $chartData
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data dashboard: ' . $e->getMessage()
            ], 500);
        }
    }
}