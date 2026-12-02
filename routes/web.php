<?php

use App\TenantModules\Tenants\TanCang\PortMap\Services\PortMapConfigService;
use Illuminate\Support\Facades\Route;

require __DIR__ . '/auth.php';
require __DIR__ . '/backend.php';

Route::localized(function () {
    Route::get('/', function (PortMapConfigService $portMapConfig) {
        return view('port-map.index', [
            'portMapConfig' => $portMapConfig->forFrontend(),
        ]);
    })->name('home');
});
