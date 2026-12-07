<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('categories', 'name')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->string('name')->nullable();
            });
        }

        if (Schema::hasColumn('categories', 'name_ar')) {
            DB::table('categories')->where(function ($query) {
                $query->whereNull('name')->orWhere('name', '');
            })->update(['name' => DB::raw('name_ar')]);
        }

        foreach (['name_ar', 'name_en'] as $legacyColumn) {
            if (Schema::hasColumn('categories', $legacyColumn)) {
                Schema::table('categories', function (Blueprint $table) use ($legacyColumn) {
                    $table->string($legacyColumn)->nullable()->change();
                });
            }
        }
    }

    public function down(): void
    {
        // Retain the compatibility column and backfilled data, including newer names.
    }
};
