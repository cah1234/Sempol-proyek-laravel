<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // Data menu lengkap dengan Bakso & Pentol
        $menus = [
            // ========== SEMPOL ==========
            [
                'name' => 'Sempel Ayam Original',
                'category' => 'sempel',
                'description' => 'Sempel ayam pilihan dengan bumbu original, gurih dan renyah',
                'price' => 5000,
                'is_available' => true,
            ],
            [
                'name' => 'Sempel Ayam Pedas',
                'category' => 'sempel',
                'description' => 'Sempel ayam dengan sensasi pedas yang menggugah selera',
                'price' => 6000,
                'is_available' => true,
            ],
            [
                'name' => 'Sempel Sapi Original',
                'category' => 'sempel',
                'description' => 'Sempel daging sapi pilihan, tekstur kenyal dan gurih',
                'price' => 7000,
                'is_available' => true,
            ],
            [
                'name' => 'Sempel Sapi Keju',
                'category' => 'sempel',
                'description' => 'Sempel sapi dengan isian keju mozarella meleleh',
                'price' => 8000,
                'is_available' => true,
            ],
            
            // ========== TELOR GULUNG ==========
            [
                'name' => 'Telor Gulung Original',
                'category' => 'telor_gulung',
                'description' => 'Telor gulung klasik dengan saus sambal spesial',
                'price' => 4000,
                'is_available' => true,
            ],
            [
                'name' => 'Telor Gulung Keju',
                'category' => 'telor_gulung',
                'description' => 'Telor gulung dengan isian keju cheddar meleleh',
                'price' => 6000,
                'is_available' => true,
            ],
            [
                'name' => 'Telor Gulung Sosis',
                'category' => 'telor_gulung',
                'description' => 'Telor gulung dengan isian sosis ayam',
                'price' => 7000,
                'is_available' => true,
            ],
            [
                'name' => 'Telor Gulung Pedas Manis',
                'category' => 'telor_gulung',
                'description' => 'Telor gulung dengan saus pedas manis khas',
                'price' => 5000,
                'is_available' => true,
            ],
            
            // ========== BAKSO ==========
            [
                'name' => 'Bakso Sapi Original',
                'category' => 'bakso',
                'description' => 'Bakso daging sapi 100% dengan kuah kaldu gurih',
                'price' => 12000,
                'is_available' => true,
            ],
            [
                'name' => 'Bakso Sapi Pedas',
                'category' => 'bakso',
                'description' => 'Bakso sapi dengan kuah pedas spesial',
                'price' => 14000,
                'is_available' => true,
            ],
            [
                'name' => 'Bakso Campur',
                'category' => 'bakso',
                'description' => 'Paket lengkap bakso sapi + pentol + tahu',
                'price' => 18000,
                'is_available' => true,
            ],
            [
                'name' => 'Bakso Urat',
                'category' => 'bakso',
                'description' => 'Bakso sapi dengan urat, tekstur kenyal dan gurih',
                'price' => 16000,
                'is_available' => true,
            ],
            
            // ========== PENTOL ==========
            [
                'name' => 'Pentol Original',
                'category' => 'pentol',
                'description' => 'Pentol ayam homemade, lembut dan gurih',
                'price' => 5000,
                'is_available' => true,
            ],
            [
                'name' => 'Pentol Pedas',
                'category' => 'pentol',
                'description' => 'Pentol dengan bumbu pedas nampol',
                'price' => 6000,
                'is_available' => true,
            ],
            [
                'name' => 'Pentol Keju',
                'category' => 'pentol',
                'description' => 'Pentol dengan isian keju yang meleleh di mulut',
                'price' => 7000,
                'is_available' => true,
            ],
            [
                'name' => 'Pentol Bakar',
                'category' => 'pentol',
                'description' => 'Pentol bakar dengan bumbu kecap pedas manis',
                'price' => 8000,
                'is_available' => true,
            ],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}