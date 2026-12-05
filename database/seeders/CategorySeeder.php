<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['slug' => 'phones-electronics', 'name' => 'الهواتف والأجهزة الإلكترونية', 'icon' => 'fa-mobile-screen'],
            ['slug' => 'wallets', 'name' => 'المحافظ', 'icon' => 'fa-wallet'],
            ['slug' => 'bags', 'name' => 'الحقائب', 'icon' => 'fa-bag-shopping'],
            ['slug' => 'keys', 'name' => 'المفاتيح', 'icon' => 'fa-key'],
            ['slug' => 'documents', 'name' => 'الوثائق والمستندات', 'icon' => 'fa-file-lines'],
            ['slug' => 'id-cards', 'name' => 'البطاقات الشخصية', 'icon' => 'fa-id-card'],
            ['slug' => 'clothes', 'name' => 'الملابس', 'icon' => 'fa-shirt'],
            ['slug' => 'jewelry', 'name' => 'المجوهرات', 'icon' => 'fa-gem'],
            ['slug' => 'pets', 'name' => 'الحيوانات الأليفة', 'icon' => 'fa-paw'],
            ['slug' => 'watches', 'name' => 'الساعات', 'icon' => 'fa-clock'],
            ['slug' => 'glasses', 'name' => 'النظارات', 'icon' => 'fa-glasses'],
            ['slug' => 'accessories', 'name' => 'الإكسسوارات', 'icon' => 'fa-ring'],
            ['slug' => 'other', 'name' => 'أشياء أخرى', 'icon' => 'fa-box'],
        ];

        foreach ($categories as $i => $cat) {
            Category::updateOrCreate(
                ['slug' => $cat['slug']],
                array_merge($cat, ['is_active' => true, 'sort_order' => $i])
            );
        }
    }
}
