<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::connection('tenant')->hasTable('port_locations')) {
            return;
        }

        Schema::connection('tenant')->table('port_locations', function (Blueprint $table) {
            if (! Schema::connection('tenant')->hasColumn('port_locations', 'facilities')) {
                $table->json('facilities')->nullable()->after('popup_rows_en');
            }
            if (! Schema::connection('tenant')->hasColumn('port_locations', 'facilities_en')) {
                $table->json('facilities_en')->nullable()->after('facilities');
            }
        });

        $now = now();
        $defaultRows = json_encode([
            ['k' => 'Vị trí', 'v' => '[Địa chỉ cảng – do TCT cung cấp]'],
            ['k' => 'Diện tích', 'v' => '[… ha – do TCT cung cấp]'],
            ['k' => 'Năng lực', 'v' => '[… TEU/năm – do TCT cung cấp]'],
        ], JSON_UNESCAPED_UNICODE);

        $syncPorts = [
            'hq' => [
                'name' => 'Trụ sở chính Tổng công ty Tân Cảng Sài Gòn',
                'name_en' => 'SAIGON NEWPORT HEAD QUARTER',
                'short_name' => 'Trụ sở chính',
                'short_name_en' => 'Headquarters',
                'region' => 'nam',
                'lat' => 10.790000,
                'lng' => 106.750000,
                'label_side' => 'w',
                'label_dx' => -96,
                'label_dy' => -56,
                'is_hq' => true,
                'has_tour' => false,
                'sort_order' => 10,
                'facilities' => null,
                'facilities_en' => null,
            ],
            'quevo' => [
                'name' => 'ICD Tân Cảng – Quế Võ',
                'name_en' => 'TAN CANG - QUE VO ICD',
                'short_name' => 'Quế Võ',
                'short_name_en' => 'Que Vo ICD',
                'region' => 'bac',
                'lat' => 21.140000,
                'lng' => 106.150000,
                'label_side' => 'e',
                'label_dx' => 58,
                'label_dy' => -42,
                'is_hq' => false,
                'has_tour' => false,
                'sort_order' => 20,
                'facilities' => null,
                'facilities_en' => null,
            ],
            'haiphong' => [
                'name' => 'Cụm cảng Tân Cảng – Hải Phòng',
                'name_en' => 'TAN CANG - HAI PHONG CLUSTER',
                'short_name' => 'Hải Phòng',
                'short_name_en' => 'Hai Phong',
                'region' => 'bac',
                'lat' => 20.800000,
                'lng' => 106.850000,
                'label_side' => 'e',
                'label_dx' => 62,
                'label_dy' => 38,
                'is_hq' => false,
                'has_tour' => false,
                'sort_order' => 30,
                'facilities' => [
                    'Cảng Container Quốc tế Tân Cảng – Hải Phòng (TC-HICT)',
                    'Dự án Bến số 7 & 8 Lạch Huyện',
                    'Cảng Tân Cảng – 128',
                    'Cảng Tân Cảng – 189',
                    'ICD Tân Cảng – Hải Phòng',
                    'Trung tâm Logistics Tân Cảng Lạch Huyện',
                ],
                'facilities_en' => [
                    'TAN CANG - HAI PHONG INTERNATIONAL CONTAINER TERMINAL (TC-HICT)',
                    'LACH HUYEN BERTHS No.7 & 8 PROJECT',
                    'TAN CANG - 128 TERMINAL',
                    'TAN CANG - 189 TERMINAL',
                    'TAN CANG - HAI PHONG ICD',
                    'TAN CANG LACH HUYEN LOGISTICS CENTER',
                ],
            ],
            'mientrung' => [
                'name' => 'Cảng Tân Cảng – Miền Trung',
                'name_en' => 'TAN CANG - MIEN TRUNG TERMINAL',
                'short_name' => 'Miền Trung',
                'short_name_en' => 'Mien Trung',
                'region' => 'trung',
                'lat' => 13.800000,
                'lng' => 109.250000,
                'label_side' => 'e',
                'label_dx' => 52,
                'label_dy' => -12,
                'is_hq' => false,
                'has_tour' => false,
                'sort_order' => 40,
                'facilities' => null,
                'facilities_en' => null,
            ],
            'camranh' => [
                'name' => 'Cảng Quốc tế Cam Ranh',
                'name_en' => 'CAM RANH INTERNATIONAL PORT',
                'short_name' => 'Cam Ranh',
                'short_name_en' => 'Cam Ranh',
                'region' => 'trung',
                'lat' => 11.950000,
                'lng' => 109.220000,
                'label_side' => 'e',
                'label_dx' => 52,
                'label_dy' => 0,
                'is_hq' => false,
                'has_tour' => false,
                'sort_order' => 50,
                'facilities' => null,
                'facilities_en' => null,
            ],
            'mocbai' => [
                'name' => 'ICD Tân Cảng – Mộc Bài',
                'name_en' => 'TAN CANG - MOC BAI ICD',
                'short_name' => 'Mộc Bài',
                'short_name_en' => 'Moc Bai ICD',
                'region' => 'nam',
                'lat' => 11.120000,
                'lng' => 106.170000,
                'label_side' => 'w',
                'label_dx' => -44,
                'label_dy' => -82,
                'is_hq' => false,
                'has_tour' => false,
                'sort_order' => 55,
                'facilities' => null,
                'facilities_en' => null,
            ],
            'cypress' => [
                'name' => 'Tân Cảng – Cypress',
                'name_en' => 'TAN CANG - CYPRESS',
                'short_name' => 'Cypress',
                'short_name_en' => 'Cypress',
                'region' => 'nam',
                'lat' => 11.550000,
                'lng' => 104.920000,
                'label_side' => 'w',
                'label_dx' => -44,
                'label_dy' => 0,
                'is_hq' => false,
                'has_tour' => false,
                'sort_order' => 58,
                'facilities' => null,
                'facilities_en' => null,
            ],
            'catlai' => [
                'name' => 'Cảng Tân Cảng – Cát Lái',
                'name_en' => 'TAN CANG - CAT LAI TERMINAL',
                'short_name' => 'Cát Lái',
                'short_name_en' => 'Cat Lai',
                'region' => 'nam',
                'lat' => 10.770000,
                'lng' => 106.780000,
                'label_side' => 'e',
                'label_dx' => 96,
                'label_dy' => 105,
                'is_hq' => false,
                'has_tour' => true,
                'sort_order' => 60,
                'facilities' => [
                    'Cảng Tân Cảng – Cát Lái',
                    'Cảng Tân Cảng – Hiệp Phước',
                    'ICD Tân Cảng – Long Bình',
                    'ICD Tân Cảng – Sóng Thần',
                    'ICD Tân Cảng – Nhơn Trạch',
                    'Depot Tân Cảng – Mỹ Thủy',
                    'Depot Tân Cảng – Hiệp Lực',
                    'Depot Tân Cảng – Suối Tiên',
                    'Depot Tân Cảng – Tân Vạn',
                    'Depot Tân Cảng – Thủ Đức',
                    'Depot Kho bãi Tân Cảng',
                ],
                'facilities_en' => [
                    'TAN CANG - CAT LAI TERMINAL',
                    'TAN CANG - HIEP PHUOC TERMINAL',
                    'TAN CANG - LONG BINH ICD',
                    'TAN CANG - SONG THAN ICD',
                    'TAN CANG - NHON TRACH ICD',
                    'TAN CANG - MY THUY DEPOT',
                    'TAN CANG - HIEP LUC DEPOT',
                    'TAN CANG - SUOI TIEN DEPOT',
                    'TAN CANG - TAN VAN DEPOT',
                    'TAN CANG - THU DUC DEPOT',
                    'TAN CANG WAREHOUSING DEPOT',
                ],
            ],
            'tcit' => [
                'name' => 'Cụm cảng Tân Cảng – Cái Mép (TCIT, TCTT, TCCT)',
                'name_en' => 'TAN CANG - CAI MEP PORT CLUSTER (TCIT, TCTT, TCCT)',
                'short_name' => 'TCIT – Cái Mép',
                'short_name_en' => 'Cai Mep (TCIT)',
                'region' => 'nam',
                'lat' => 10.520000,
                'lng' => 107.030000,
                'label_side' => 'e',
                'label_dx' => 88,
                'label_dy' => -28,
                'is_hq' => false,
                'has_tour' => true,
                'sort_order' => 70,
                'facilities' => null,
                'facilities_en' => null,
            ],
            'caolanh' => [
                'name' => 'Cụm cảng Tân Cảng – Cao Lãnh',
                'name_en' => 'TAN CANG - CAO LANH CLUSTER',
                'short_name' => 'Cao Lãnh',
                'short_name_en' => 'Cao Lanh',
                'region' => 'nam',
                'lat' => 10.460000,
                'lng' => 105.630000,
                'label_side' => 'w',
                'label_dx' => -58,
                'label_dy' => 12,
                'is_hq' => false,
                'has_tour' => false,
                'sort_order' => 80,
                'facilities' => [
                    'Cảng Tân Cảng – Cao Lãnh',
                    'Cảng Tân Cảng – Sa Đéc',
                    'Cảng Tân Cảng – Thốt Nốt',
                ],
                'facilities_en' => [
                    'TAN CANG - CAO LANH TERMINAL',
                    'TAN CANG - SA DEC TERMINAL',
                    'TAN CANG - THOT NOT TERMINAL',
                ],
            ],
            'giaolong' => [
                'name' => 'Cụm cảng Tân Cảng – Giao Long',
                'name_en' => 'TAN CANG - GIAO LONG CLUSTER',
                'short_name' => 'Giao Long',
                'short_name_en' => 'Giao Long',
                'region' => 'nam',
                'lat' => 10.180000,
                'lng' => 106.080000,
                'label_side' => 'w',
                'label_dx' => -80,
                'label_dy' => 68,
                'is_hq' => false,
                'has_tour' => false,
                'sort_order' => 90,
                'facilities' => [
                    'Cảng Tân Cảng – Giao Long',
                    'Cảng Tân Cảng – Cái Cui',
                ],
                'facilities_en' => [
                    'TAN CANG - GIAO LONG TERMINAL',
                    'TAN CANG - CAI CUI TERMINAL',
                ],
            ],
            'honkhoai' => [
                'name' => 'Dự án Cảng Hòn Khoai',
                'name_en' => 'HON KHOAI PORT PROJECT',
                'short_name' => 'Hòn Khoai',
                'short_name_en' => 'Hon Khoai',
                'region' => 'nam',
                'lat' => 8.430000,
                'lng' => 104.830000,
                'label_side' => 'w',
                'label_dx' => -28,
                'label_dy' => 38,
                'is_hq' => false,
                'has_tour' => false,
                'sort_order' => 100,
                'facilities' => null,
                'facilities_en' => null,
            ],
        ];

        foreach ($syncPorts as $code => $data) {
            $existing = DB::connection('tenant')->table('port_locations')->where('code', $code)->first();
            $payload = [
                'name_en' => $data['name_en'],
                'short_name_en' => $data['short_name_en'],
                'label_side' => $data['label_side'],
                'label_dx' => $data['label_dx'],
                'label_dy' => $data['label_dy'],
                'facilities' => $data['facilities'] ? json_encode($data['facilities'], JSON_UNESCAPED_UNICODE) : null,
                'facilities_en' => $data['facilities_en'] ? json_encode($data['facilities_en'], JSON_UNESCAPED_UNICODE) : null,
                'updated_at' => $now,
            ];

            if ($existing) {
                if ($code === 'tcit') {
                    $payload['name'] = $data['name'];
                }
                DB::connection('tenant')->table('port_locations')->where('id', $existing->id)->update($payload);
            } else {
                DB::connection('tenant')->table('port_locations')->insert(array_merge($payload, [
                    'code' => $code,
                    'name' => $data['name'],
                    'short_name' => $data['short_name'],
                    'region' => $data['region'],
                    'lat' => $data['lat'],
                    'lng' => $data['lng'],
                    'is_hq' => $data['is_hq'],
                    'has_tour' => $data['has_tour'],
                    'tour_url' => null,
                    'image_path' => null,
                    'popup_rows' => $defaultRows,
                    'popup_rows_en' => null,
                    'is_active' => true,
                    'sort_order' => $data['sort_order'],
                    'created_at' => $now,
                ]));
            }
        }
    }

    public function down(): void
    {
        if (Schema::connection('tenant')->hasTable('port_locations')) {
            Schema::connection('tenant')->table('port_locations', function (Blueprint $table) {
                $columns = array_filter(['facilities', 'facilities_en'], function ($col) {
                    return Schema::connection('tenant')->hasColumn('port_locations', $col);
                });
                if ($columns !== []) {
                    $table->dropColumn($columns);
                }
            });
        }
    }
};
