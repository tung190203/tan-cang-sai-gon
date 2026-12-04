<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::connection('tenant')->hasTable('port_locations')) {
            Schema::connection('tenant')->table('port_locations', function (Blueprint $table) {
                if (! Schema::connection('tenant')->hasColumn('port_locations', 'lat')) {
                    $table->decimal('lat', 10, 6)->nullable()->after('region');
                }
                if (! Schema::connection('tenant')->hasColumn('port_locations', 'lng')) {
                    $table->decimal('lng', 10, 6)->nullable()->after('lat');
                }
                if (! Schema::connection('tenant')->hasColumn('port_locations', 'label_side')) {
                    $table->string('label_side', 5)->default('e')->after('lng');
                }
                if (! Schema::connection('tenant')->hasColumn('port_locations', 'label_dx')) {
                    $table->smallInteger('label_dx')->default(56)->after('label_side');
                }
                if (! Schema::connection('tenant')->hasColumn('port_locations', 'label_dy')) {
                    $table->smallInteger('label_dy')->default(-10)->after('label_dx');
                }
            });

            $defaults = [
                'hq' => ['lat' => 10.790000, 'lng' => 106.750000, 'label_side' => 'w', 'label_dx' => -96, 'label_dy' => -56],
                'quevo' => ['lat' => 21.140000, 'lng' => 106.150000, 'label_side' => 'e', 'label_dx' => 62, 'label_dy' => -50],
                'haiphong' => ['lat' => 20.800000, 'lng' => 106.850000, 'label_side' => 'e', 'label_dx' => 68, 'label_dy' => 8],
                'mientrung' => ['lat' => 13.800000, 'lng' => 109.250000, 'label_side' => 'e', 'label_dx' => 52, 'label_dy' => -12],
                'camranh' => ['lat' => 11.950000, 'lng' => 109.220000, 'label_side' => 'e', 'label_dx' => 52, 'label_dy' => 15],
                'catlai' => ['lat' => 10.770000, 'lng' => 106.780000, 'label_side' => 'e', 'label_dx' => 87, 'label_dy' => -22],
                'tcit' => ['lat' => 10.520000, 'lng' => 107.030000, 'label_side' => 'e', 'label_dx' => 83, 'label_dy' => 30],
                'caolanh' => ['lat' => 10.460000, 'lng' => 105.630000, 'label_side' => 'w', 'label_dx' => -59, 'label_dy' => 39],
            ];

            foreach ($defaults as $code => $coords) {
                DB::connection('tenant')
                    ->table('port_locations')
                    ->where('code', $code)
                    ->whereNull('lat')
                    ->update($coords);
            }
        }
    }

    public function down(): void
    {
        if (Schema::connection('tenant')->hasTable('port_locations')) {
            Schema::connection('tenant')->table('port_locations', function (Blueprint $table) {
                $columns = array_filter(['lat', 'lng', 'label_side', 'label_dx', 'label_dy'], function ($col) {
                    return Schema::connection('tenant')->hasColumn('port_locations', $col);
                });
                if ($columns !== []) {
                    $table->dropColumn($columns);
                }
            });
        }
    }
};
