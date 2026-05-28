<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ServicePackage;

class ServicePackageSeeder extends Seeder
{
    public function run()
    {
        // 1. PILIH TIPE FONDASI WEBSITE
        ServicePackage::create([
            'type' => 'foundation',
            'name' => 'Landing Page',
            'price' => 2500000,
            'is_active' => true
        ]);
        ServicePackage::create([
            'type' => 'foundation',
            'name' => 'E-Commerce',
            'price' => 6000000,
            'is_active' => true
        ]);
        ServicePackage::create([
            'type' => 'foundation',
            'name' => 'Custom Web App',
            'price' => 10000000,
            'is_active' => true
        ]);

        // 2. PILIH PAKET INFRASTRUKTUR
        ServicePackage::create([
            'type' => 'infrastructure',
            'name' => 'Standard Cloud + Domain .com',
            'price' => 600000,
            'is_active' => true
        ]);
        ServicePackage::create([
            'type' => 'infrastructure',
            'name' => 'Premium VPS + Domain .id',
            'price' => 1800000,
            'is_active' => true
        ]);
        ServicePackage::create([
            'type' => 'infrastructure',
            'name' => 'High-Performance Cloud + Domain Eksklusif',
            'price' => 3500000,
            'is_active' => true
        ]);

        // 3. FITUR TAMBAHAN
        ServicePackage::create([
            'type' => 'addon',
            'name' => 'Filament Admin Panel',
            'price' => 1500000,
            'is_active' => true
        ]);
        ServicePackage::create([
            'type' => 'addon',
            'name' => 'Advanced SEO Setup',
            'price' => 800000,
            'is_active' => true
        ]);
        ServicePackage::create([
            'type' => 'addon',
            'name' => 'Ultra-Speed Optimization',
            'price' => 1200000,
            'is_active' => true
        ]);
        ServicePackage::create([
            'type' => 'addon',
            'name' => 'Multi-Language (Bilingual)',
            'price' => 1000000,
            'is_active' => true
        ]);
    }
}