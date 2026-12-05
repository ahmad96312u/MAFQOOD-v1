<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\Region;
use Illuminate\Database\Seeder;

class CountryRegionSeeder extends Seeder
{
    public function run(): void
    {
        $syria = Country::updateOrCreate(
            ['code' => 'SYR'],
            ['name' => 'سوريا', 'phone_code' => '+963']
        );

        $regions = [
            ['name' => 'دمشق'],
            ['name' => 'ريف دمشق',],
            ['name' => 'حلب', ],
            ['name' => 'حمص',],
            ['name' => 'حماة',],
            ['name' => 'اللاذقية', ],
            ['name' => 'طرطوس', ],
            ['name' => 'إدلب'],
            ['name' => 'دير الزور'],
            ['name' => 'الرقة', ],
            ['name' => 'الحسكة'],
            ['name' => 'درعا'],
            ['name' => 'السويداء'],
            ['name' => 'القنيطرة'],
        ];


        foreach ($regions as $r) {
            Region::updateOrCreate(
                ['country_id' => $syria->id, 'name' => $r['name']],
                ['is_active' => true]
            );
        }
    }
}
