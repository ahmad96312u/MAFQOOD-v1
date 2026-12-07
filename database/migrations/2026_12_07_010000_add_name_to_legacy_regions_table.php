<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('regions', 'name')) {
            Schema::table('regions', function (Blueprint $table) {
                $table->string('name')->nullable();
            });
        }

        if (Schema::hasColumn('regions', 'name_ar')) {
            DB::table('regions')->where(function ($query) {
                $query->whereNull('name')->orWhere('name', '');
            })->update(['name' => DB::raw('name_ar')]);
        }

        foreach (['name_ar', 'name_en'] as $legacyColumn) {
            if (Schema::hasColumn('regions', $legacyColumn)) {
                Schema::table('regions', function (Blueprint $table) use ($legacyColumn) {
                    // Current writers supply name; legacy names remain preserved but optional.
                    $table->string($legacyColumn)->nullable()->change();
                });
            }
        }
    }

    public function down(): void
    {
        // Deliberately retain this additive compatibility column and its data.
        // Fresh installations already have it, and dropping it can lose newer names.
    }
};
