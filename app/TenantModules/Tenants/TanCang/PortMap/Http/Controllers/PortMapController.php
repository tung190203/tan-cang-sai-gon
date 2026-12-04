<?php

namespace App\TenantModules\Tenants\TanCang\PortMap\Http\Controllers;

use App\Http\Controllers\Controller;
use App\TenantModules\Tenants\TanCang\PortMap\Models\MapLayer;
use App\TenantModules\Tenants\TanCang\PortMap\Models\PortLocation;
use App\TenantModules\Tenants\TanCang\PortMap\Services\PortMapConfigService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PortMapController extends Controller
{
    private const ALLOWED_IMAGE_EXTENSIONS = ['png', 'jpg', 'jpeg', 'webp'];

    private const REGIONS = [
        'bac' => 'Miền Bắc',
        'trung' => 'Miền Trung',
        'nam' => 'Miền Nam',
    ];

    protected string $selectedMainMenu = 'port-map';

    public function __construct(private readonly PortMapConfigService $configService)
    {
        parent::__construct();
    }

    public function index(Request $request)
    {
        $this->authorizeModule($request, 'view');
        $this->configService->seedDefaultsIfEmpty();

        return view('tenant-tan-cang-port-map::index', [
            'ports' => PortLocation::query()->orderBy('sort_order')->orderBy('id')->get(),
            'layers' => MapLayer::query()->orderBy('sort_order')->orderBy('id')->get(),
            'canUpdate' => $this->canModule($request, 'update'),
        ]);
    }

    public function createPort(Request $request)
    {
        $this->authorizeModule($request, 'update');

        $nextOrder = ((int) PortLocation::query()->max('sort_order')) + 10;
        $port = new PortLocation([
            'region' => 'nam',
            'lat' => 16.050000,
            'lng' => 108.200000,
            'label_side' => 'e',
            'label_dx' => 56,
            'label_dy' => -10,
            'is_active' => true,
            'is_hq' => false,
            'has_tour' => false,
            'sort_order' => $nextOrder,
            'popup_rows' => [
                ['k' => 'Vị trí', 'v' => ''],
                ['k' => 'Diện tích', 'v' => ''],
                ['k' => 'Năng lực', 'v' => ''],
            ],
        ]);

        return view('tenant-tan-cang-port-map::edit-port', [
            'port' => $port,
            'isCreate' => true,
            'regions' => self::REGIONS,
            'existingPorts' => $this->otherPortsForMapPicker(),
        ]);
    }

    public function storePort(Request $request)
    {
        $this->authorizeModule($request, 'update');

        $validated = $this->validatePortRequest($request, true);
        $code = $this->resolveUniqueCode($validated['code'] ?? null, $validated['short_name']);

        $port = new PortLocation();
        $port->code = $code;

        $imageError = $this->handleImageUpload($request, $port);
        if ($imageError !== null) {
            return back()->withErrors(['image' => $imageError])->withInput();
        }

        $this->fillPortAttributes($port, $request, $validated);
        $port->save();

        return redirect()
            ->route('tenant.tan_cang.port_map.index')
            ->with('success', 'Đã thêm marker mới: ' . $port->short_name);
    }

    public function editPort(Request $request, PortLocation $port)
    {
        $this->authorizeModule($request, 'update');

        return view('tenant-tan-cang-port-map::edit-port', [
            'port' => $port,
            'isCreate' => false,
            'regions' => self::REGIONS,
            'existingPorts' => $this->otherPortsForMapPicker($port->id),
        ]);
    }

    public function updatePort(Request $request, PortLocation $port)
    {
        $this->authorizeModule($request, 'update');

        $validated = $this->validatePortRequest($request, false);

        if ($request->boolean('remove_image') && $port->image_path) {
            if (Storage::disk('public')->exists($port->image_path)) {
                Storage::disk('public')->delete($port->image_path);
            }
            $port->image_path = null;
        }

        $imageError = $this->handleImageUpload($request, $port);
        if ($imageError !== null) {
            return back()->withErrors(['image' => $imageError])->withInput();
        }

        $this->fillPortAttributes($port, $request, $validated);
        $port->save();

        return redirect()
            ->route('tenant.tan_cang.port_map.index')
            ->with('success', 'Đã cập nhật thông tin marker: ' . $port->short_name);
    }

    public function destroyPort(Request $request, PortLocation $port)
    {
        $this->authorizeModule($request, 'update');

        if ($port->image_path && Storage::disk('public')->exists($port->image_path)) {
            Storage::disk('public')->delete($port->image_path);
        }

        $label = $port->short_name ?: $port->name;
        $port->delete();

        return redirect()
            ->route('tenant.tan_cang.port_map.index')
            ->with('success', 'Đã xóa marker: ' . $label);
    }

    private function validatePortRequest(Request $request, bool $isCreate): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'name_en' => ['nullable', 'string', 'max:255'],
            'short_name' => ['required', 'string', 'max:100'],
            'short_name_en' => ['nullable', 'string', 'max:100'],
            'region' => ['required', Rule::in(['bac', 'trung', 'nam'])],
            'lat' => ['required', 'numeric', 'between:-85,85'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
            'label_side' => ['required', Rule::in(['e', 'w'])],
            'label_dx' => ['nullable', 'integer', 'between:-300,300'],
            'label_dy' => ['nullable', 'integer', 'between:-300,300'],
            'is_hq' => ['nullable', 'boolean'],
            'has_tour' => ['nullable', 'boolean'],
            'tour_url' => [
                'nullable',
                'string',
                'max:500',
                'regex:/^(https?:\/\/|\/)[^\s<>"\']*$/i',
            ],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'remove_image' => ['nullable', 'boolean'],
            'image' => ['nullable', 'file', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'popup_keys' => ['nullable', 'array', 'max:20'],
            'popup_keys.*' => ['nullable', 'string', 'max:100'],
            'popup_values' => ['nullable', 'array', 'max:20'],
            'popup_values.*' => ['nullable', 'string', 'max:500'],
            'popup_keys_en' => ['nullable', 'array', 'max:20'],
            'popup_keys_en.*' => ['nullable', 'string', 'max:100'],
            'popup_values_en' => ['nullable', 'array', 'max:20'],
            'popup_values_en.*' => ['nullable', 'string', 'max:500'],
            'facilities_text' => ['nullable', 'string', 'max:4000'],
            'facilities_en_text' => ['nullable', 'string', 'max:4000'],
        ];

        if ($isCreate) {
            $rules['code'] = [
                'nullable',
                'string',
                'max:50',
                'regex:/^[a-zA-Z0-9_-]+$/',
                Rule::unique('tenant.port_locations', 'code'),
            ];
        }

        return $request->validate($rules, [
            'code.regex' => 'Mã marker chỉ gồm chữ không dấu, số, gạch dưới (_) hoặc gạch ngang (-).',
            'code.unique' => 'Mã marker này đã tồn tại.',
            'lat.required' => 'Vui lòng nhập vĩ độ (Lat) hoặc chọn vị trí trên bản đồ.',
            'lng.required' => 'Vui lòng nhập kinh độ (Lng) hoặc chọn vị trí trên bản đồ.',
            'tour_url.regex' => 'Link VR Tour chỉ chấp nhận đường dẫn http://, https:// hoặc đường dẫn nội bộ bắt đầu bằng /.',
        ]);
    }

    private function resolveUniqueCode(?string $inputCode, string $fallbackName): string
    {
        $base = trim((string) $inputCode);
        if ($base === '') {
            $base = Str::slug($fallbackName, '_');
        }
        $base = strtolower(preg_replace('/[^a-zA-Z0-9_-]/', '', $base) ?: 'marker');
        $base = substr($base, 0, 42);

        $candidate = $base;
        $suffix = 2;
        while (PortLocation::query()->where('code', $candidate)->exists()) {
            $candidate = $base . '_' . $suffix;
            $suffix++;
        }

        return $candidate;
    }

    private function handleImageUpload(Request $request, PortLocation $port): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        $file = $request->file('image');
        $extension = strtolower($file->guessExtension() ?: $file->extension());
        if (! in_array($extension, self::ALLOWED_IMAGE_EXTENSIONS, true)) {
            return 'Định dạng ảnh không hợp lệ.';
        }

        if ($port->image_path && Storage::disk('public')->exists($port->image_path)) {
            Storage::disk('public')->delete($port->image_path);
        }

        $fileName = 'port-map/' . Str::random(40) . '.' . $extension;
        Storage::disk('public')->putFileAs('port-map', $file, basename($fileName));
        $port->image_path = $fileName;

        return null;
    }

    private function fillPortAttributes(PortLocation $port, Request $request, array $validated): void
    {
        $popupRows = $this->extractPopupRows($validated['popup_keys'] ?? [], $validated['popup_values'] ?? []);
        $popupRowsEn = $this->extractPopupRows($validated['popup_keys_en'] ?? [], $validated['popup_values_en'] ?? []);
        $facilities = $this->extractFacilities($validated['facilities_text'] ?? null);
        $facilitiesEn = $this->extractFacilities($validated['facilities_en_text'] ?? null);

        $nameEn = trim(strip_tags((string) ($validated['name_en'] ?? '')));
        $shortNameEn = trim(strip_tags((string) ($validated['short_name_en'] ?? '')));
        $labelSide = $validated['label_side'] ?? 'e';
        $defaultDx = $labelSide === 'w' ? -56 : 56;

        $port->fill([
            'name' => trim(strip_tags($validated['name'])),
            'name_en' => $nameEn !== '' ? $nameEn : null,
            'short_name' => trim(strip_tags($validated['short_name'])),
            'short_name_en' => $shortNameEn !== '' ? $shortNameEn : null,
            'region' => $validated['region'],
            'lat' => (float) $validated['lat'],
            'lng' => (float) $validated['lng'],
            'label_side' => $labelSide,
            'label_dx' => isset($validated['label_dx']) && $validated['label_dx'] !== '' ? (int) $validated['label_dx'] : $defaultDx,
            'label_dy' => isset($validated['label_dy']) && $validated['label_dy'] !== '' ? (int) $validated['label_dy'] : -10,
            'is_hq' => $request->boolean('is_hq'),
            'has_tour' => $request->boolean('has_tour'),
            'tour_url' => $validated['tour_url'] ?? null,
            'is_active' => $request->boolean('is_active'),
            'sort_order' => isset($validated['sort_order']) && $validated['sort_order'] !== '' ? (int) $validated['sort_order'] : ($port->sort_order ?? 0),
            'popup_rows' => $popupRows,
            'popup_rows_en' => $popupRowsEn,
            'facilities' => $facilities !== [] ? $facilities : null,
            'facilities_en' => $facilitiesEn !== [] ? $facilitiesEn : null,
        ]);
    }

    private function extractFacilities(?string $text): array
    {
        if ($text === null || trim($text) === '') {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', $text) ?: [];
        $items = [];
        foreach ($lines as $line) {
            $clean = trim(strip_tags($line));
            if ($clean !== '') {
                $items[] = Str::limit($clean, 200, '');
            }
        }

        return array_slice($items, 0, 30);
    }

    private function otherPortsForMapPicker(?int $excludeId = null): array
    {
        return PortLocation::query()
            ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
            ->whereNotNull('lat')
            ->whereNotNull('lng')
            ->orderBy('sort_order')
            ->get(['id', 'code', 'short_name', 'lat', 'lng', 'is_hq'])
            ->map(fn (PortLocation $p) => [
                'code' => $p->code,
                'short_name' => $p->short_name,
                'lat' => (float) $p->lat,
                'lng' => (float) $p->lng,
                'is_hq' => (bool) $p->is_hq,
            ])
            ->values()
            ->all();
    }

    private function extractPopupRows(array $keys, array $values): array
    {
        $rows = [];
        foreach ($keys as $index => $key) {
            $cleanKey = trim(strip_tags((string) $key));
            $cleanVal = trim(strip_tags((string) ($values[$index] ?? '')));
            if ($cleanKey !== '' || $cleanVal !== '') {
                $rows[] = [
                    'k' => $cleanKey,
                    'v' => $cleanVal,
                ];
            }
        }

        return $rows;
    }

    public function togglePort(Request $request, PortLocation $port)
    {
        $this->authorizeModule($request, 'update');

        $port->forceFill(['is_active' => ! $port->is_active])->save();

        return back()->with('success', 'Đã cập nhật trạng thái hiển thị cảng.');
    }

    public function updateLayers(Request $request)
    {
        $this->authorizeModule($request, 'update');

        $validated = $request->validate([
            'layers' => ['required', 'array'],
            'layers.*.name' => ['required', 'string', 'max:120'],
            'layers.*.sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'layers.*.default_enabled' => ['nullable', 'boolean'],
            'layers.*.is_visible' => ['nullable', 'boolean'],
        ]);

        foreach ($validated['layers'] as $layerId => $layerData) {
            $layer = MapLayer::query()->find((int) $layerId);
            if (! $layer) {
                continue;
            }

            $layer->update([
                'name' => trim(strip_tags($layerData['name'])),
                'sort_order' => (int) $layerData['sort_order'],
                'default_enabled' => ! empty($layerData['default_enabled']),
                'is_visible' => ! empty($layerData['is_visible']),
            ]);
        }

        return redirect()
            ->route('tenant.tan_cang.port_map.index', ['tab' => 'layers'])
            ->with('success', 'Đã cập nhật cấu hình các lớp bản đồ.');
    }

    private function authorizeModule(Request $request, string $permission): void
    {
        abort_unless($this->canModule($request, $permission), 403, self::MESSAGE_UNAUTHORIZED);
    }

    private function canModule(Request $request, string $permission): bool
    {
        $user = $request->user();

        return (bool) (
            $user?->isPlatformOwner()
            || $user?->isTenantOrganizer()
            || $user?->hasPermission('port-map.' . $permission)
            || $user?->hasPermission('port-map/' . $permission)
        );
    }
}
