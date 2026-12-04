<?php

namespace App\TenantModules\Tenants\TanCang\PortMap\Models;

use Illuminate\Database\Eloquent\Model;

class PortLocation extends Model
{
    protected $connection = 'tenant';

    protected $table = 'port_locations';

    protected $fillable = [
        'code',
        'name',
        'name_en',
        'short_name',
        'short_name_en',
        'region',
        'lat',
        'lng',
        'label_side',
        'label_dx',
        'label_dy',
        'is_hq',
        'has_tour',
        'tour_url',
        'image_path',
        'popup_rows',
        'popup_rows_en',
        'facilities',
        'facilities_en',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'lat' => 'float',
        'lng' => 'float',
        'label_dx' => 'integer',
        'label_dy' => 'integer',
        'is_hq' => 'boolean',
        'has_tour' => 'boolean',
        'popup_rows' => 'array',
        'popup_rows_en' => 'array',
        'facilities' => 'array',
        'facilities_en' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
