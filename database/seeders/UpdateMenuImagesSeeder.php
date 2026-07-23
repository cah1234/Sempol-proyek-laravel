<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class UpdateMenuImagesSeeder extends Seeder
{
    public function run(): void
    {
        // Update gambar untuk menu Bakso
        $baksoMenus = [
            'Bakso Sapi Original' => 'bakso-sapi.jpg',
            'Bakso Sapi Pedas' => 'bakso-pedas.jpg',
            'Bakso Campur' => 'bakso-campur.jpg',
            'Bakso Urat' => 'bakso-urat.jpg',
        ];

        foreach ($baksoMenus as $name => $image) {
            $menu = Menu::where('name', $name)->first();
            if ($menu) {
                $menu->image = 'menus/' . $image;
                $menu->save();
                echo "Updated: {$name}\n";
            }
        }
    }
}