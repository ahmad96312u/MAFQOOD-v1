<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Region;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class RegionNameMigrationTest extends TestCase
{
    use RefreshDatabase;

    private function migration(): Migration
    {
        return require database_path('migrations/2026_12_07_010000_add_name_to_legacy_regions_table.php');
    }

    public function test_legacy_region_names_are_backfilled_without_losing_existing_columns_or_ids(): void
    {
        Schema::table('regions', function (Blueprint $table) {
            $table->renameColumn('name', 'name_ar');
            $table->string('name_en');
        });
        $country = DB::table('countries')->insertGetId(['code' => 'SYR', 'name' => 'سوريا', 'phone_code' => '+963']);
        $id = DB::table('regions')->insertGetId(['country_id' => $country, 'name_ar' => 'دمشق', 'name_en' => 'Damascus', 'is_active' => true]);

        $this->migration()->up();
        $this->migration()->up();

        $this->assertDatabaseHas('regions', ['id' => $id, 'country_id' => $country, 'name' => 'دمشق', 'name_ar' => 'دمشق', 'name_en' => 'Damascus']);
        DB::table('regions')->where('id', $id)->update(['name' => 'اسم محدث']);
        $this->migration()->up();
        $this->migration()->down();
        $this->assertDatabaseHas('regions', ['id' => $id, 'name' => 'اسم محدث']);
        $this->withoutVite()->get('/ar/items')->assertOk()->assertSee('اسم محدث');
        $this->get('/register')->assertOk()->assertSee('اسم محدث');
        $newRegion = Region::create(['country_id' => $country, 'name' => 'حلب', 'is_active' => true]);
        $this->assertDatabaseHas('regions', ['id' => $newRegion->id, 'name' => 'حلب']);
    }

    public function test_fresh_schema_is_unchanged_and_search_and_registration_work(): void
    {
        $columns = Schema::getColumnListing('regions');
        $this->migration()->up();
        $this->migration()->down();
        $this->assertSame($columns, Schema::getColumnListing('regions'));
        $this->withoutVite()->get('/ar/items')->assertOk();
        $this->get('/register')->assertOk();
    }

    public function test_legacy_categories_are_preserved_and_render_with_the_current_name_field(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->renameColumn('name', 'name_ar');
            $table->string('name_en');
        });
        $id = DB::table('categories')->insertGetId(['slug' => 'phones', 'name_ar' => 'هواتف', 'name_en' => 'Phones', 'is_active' => true]);
        $migration = require database_path('migrations/2026_12_07_010100_add_name_to_legacy_categories_table.php');
        $migration->up();
        $migration->up();
        $this->assertDatabaseHas('categories', ['id' => $id, 'name' => 'هواتف', 'name_ar' => 'هواتف', 'name_en' => 'Phones']);
        $this->withoutVite()->get('/ar/items')->assertOk()->assertSee('هواتف');
        $category = Category::create(['slug' => 'keys', 'name' => 'مفاتيح', 'is_active' => true]);
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'مفاتيح']);
    }
}
