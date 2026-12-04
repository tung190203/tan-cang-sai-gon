@extends('backend.index')

@php
    $isCreate = !empty($isCreate);
    $pageTitle = $isCreate ? 'Thêm Marker mới' : ('Chỉnh sửa Marker: ' . $port->short_name);
    $formAction = $isCreate
        ? route('tenant.tan_cang.port_map.ports.store')
        : route('tenant.tan_cang.port_map.ports.update', $port);
@endphp

@section('title', $pageTitle)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('tenant.tan_cang.port_map.index') }}">Quản lý bản đồ cảng</a></li>
    <li class="breadcrumb-item active">{{ $isCreate ? 'Thêm marker mới' : $port->short_name }}</li>
@endsection

@section('content')
<div class="container-fluid">
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0 pl-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data">
        @csrf
        @if (!$isCreate)
            @method('PUT')
        @endif

        <div class="row">
            <div class="col-lg-6">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">
                            {{ $isCreate ? 'Thông tin marker mới' : 'Thông tin cơ bản (' . $port->code . ')' }}
                        </h3>
                    </div>
                    <div class="card-body">
                        @if ($isCreate)
                            <div class="form-group">
                                <label for="code">Mã định danh (tùy chọn - bỏ trống tự tạo từ tên ngắn)</label>
                                <input type="text" id="code" name="code" class="form-control" value="{{ old('code') }}" maxlength="50" placeholder="VD: danang, quynhon, vungtau">
                            </div>
                        @endif

                        <div class="form-group">
                            <label for="name">Tên đầy đủ (Tiếng Việt) *</label>
                            <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $port->name) }}" required maxlength="255" placeholder="VD: Cảng Tân Cảng – Quy Nhơn">
                        </div>

                        <div class="form-group">
                            <label for="name_en">Tên đầy đủ (English - bỏ trống sẽ dùng Tiếng Việt)</label>
                            <input type="text" id="name_en" name="name_en" class="form-control" value="{{ old('name_en', $port->name_en) }}" maxlength="255" placeholder="VD: Tan Cang - Quy Nhon Terminal">
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="short_name">Tên ngắn (Tiếng Việt) *</label>
                                <input type="text" id="short_name" name="short_name" class="form-control" value="{{ old('short_name', $port->short_name) }}" required maxlength="100" placeholder="VD: Quy Nhơn">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="short_name_en">Tên ngắn (English)</label>
                                <input type="text" id="short_name_en" name="short_name_en" class="form-control" value="{{ old('short_name_en', $port->short_name_en) }}" maxlength="100" placeholder="VD: Quy Nhon">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-8">
                                <label for="region">Khu vực *</label>
                                <select id="region" name="region" class="form-control" required>
                                    @foreach ($regions as $key => $label)
                                        <option value="{{ $key }}" {{ old('region', $port->region) === $key ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="sort_order">Thứ tự</label>
                                <input type="number" id="sort_order" name="sort_order" class="form-control" value="{{ old('sort_order', $port->sort_order ?? 0) }}" min="0" max="9999">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" {{ old('is_active', $port->is_active ?? true) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="is_active">Hiển thị</label>
                                </div>
                            </div>
                            <div class="form-group col-md-4">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="has_tour" name="has_tour" value="1" {{ old('has_tour', $port->has_tour) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="has_tour">Có VR Tour 360°</label>
                                </div>
                            </div>
                            <div class="form-group col-md-4">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="is_hq" name="is_hq" value="1" {{ old('is_hq', $port->is_hq) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="is_hq">Trụ sở chính</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="tour_url">Đường dẫn VR Tour (tùy chọn)</label>
                            <input type="text" id="tour_url" name="tour_url" class="form-control" value="{{ old('tour_url', $port->tour_url) }}" placeholder="https://... hoặc /vrtour/...">
                        </div>

                        <div class="form-group">
                            <label for="image">Ảnh popup (PNG, JPG, WEBP, tối đa 2MB)</label>
                            @if ($port->image_path)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $port->image_path) }}" alt="{{ $port->short_name }}" class="img-thumbnail" style="max-height: 120px;">
                                    <div class="custom-control custom-checkbox mt-1">
                                        <input type="checkbox" class="custom-control-input" id="remove_image" name="remove_image" value="1">
                                        <label class="custom-control-label text-danger" for="remove_image">Xóa ảnh tùy chỉnh (dùng ảnh mặc định)</label>
                                    </div>
                                </div>
                            @endif
                            <input type="file" id="image" name="image" class="form-control-file" accept=".png,.jpg,.jpeg,.webp">
                        </div>
                    </div>
                </div>

                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-map-marker-alt mr-1"></i> Vị trí Marker &amp; Nhãn trên bản đồ</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="lat">Vĩ độ (Latitude) *</label>
                                <input type="number" step="0.000001" id="lat" name="lat" class="form-control" value="{{ old('lat', $port->lat ?? 16.05) }}" required min="-85" max="85">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="lng">Kinh độ (Longitude) *</label>
                                <input type="number" step="0.000001" id="lng" name="lng" class="form-control" value="{{ old('lng', $port->lng ?? 108.20) }}" required min="-180" max="180">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label for="label_side">Hướng đặt nhãn</label>
                                <select id="label_side" name="label_side" class="form-control">
                                    <option value="e" {{ old('label_side', $port->label_side ?? 'e') === 'e' ? 'selected' : '' }}>Bên phải (Đông)</option>
                                    <option value="w" {{ old('label_side', $port->label_side ?? 'e') === 'w' ? 'selected' : '' }}>Bên trái (Tây)</option>
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="label_dx">Độ lệch ngang (dX)</label>
                                <input type="number" id="label_dx" name="label_dx" class="form-control" value="{{ old('label_dx', $port->label_dx ?? 56) }}" min="-300" max="300">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="label_dy">Độ lệch dọc (dY)</label>
                                <input type="number" id="label_dy" name="label_dy" class="form-control" value="{{ old('label_dy', $port->label_dy ?? -10) }}" min="-300" max="300">
                            </div>
                        </div>

                        <div class="mb-2">
                            <small class="text-muted">
                                <i class="fas fa-hand-pointer mr-1"></i>
                                <strong>Click trực tiếp lên bản đồ bên dưới</strong> để chọn nhanh tọa độ Marker (chấm xanh nhạt là các cảng hiện có, chấm đỏ là marker đang chỉnh sửa).
                            </small>
                        </div>

                        <div style="background: linear-gradient(180deg, #003b73 0%, #002347 100%); border-radius: 8px; overflow: hidden; border: 1px solid #004e92;">
                            <svg id="cms-map-picker" viewBox="40 50 480 730" style="width: 100%; height: 420px; display: block; cursor: crosshair; user-select: none;">
                                <g id="cms-map-vn"></g>
                                <g id="cms-map-others"></g>
                                <line id="cms-map-line" x1="0" y1="0" x2="0" y2="0" stroke="#FFF200" stroke-width="1.6" stroke-dasharray="4 3"></line>
                                <circle id="cms-map-ring" cx="0" cy="0" r="11" fill="#E31A22" fill-opacity="0.3"></circle>
                                <circle id="cms-map-pin" cx="0" cy="0" r="6" fill="#E31A22" stroke="#FFFFFF" stroke-width="2"></circle>
                                <g id="cms-map-label-group">
                                    <text id="cms-map-label" x="0" y="0" fill="#FFFFFF" font-size="13" font-weight="700" stroke="#002347" stroke-width="3" paint-order="stroke" dominant-baseline="middle"></text>
                                </g>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card card-warning">
                    <div class="card-header">
                        <h3 class="card-title mb-0"><i class="fas fa-list-ul mr-1"></i> Danh sách cơ sở trong cụm (Box nhiều cơ sở)</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="facilities_text">Danh sách cơ sở (Tiếng Việt — mỗi dòng 1 cơ sở)</label>
                            <textarea id="facilities_text" name="facilities_text" class="form-control form-control-sm" rows="5" placeholder="Để trống nếu logo chỉ đại diện 1 cơ sở duy nhất. Nếu có nhiều cơ sở, nhập mỗi cơ sở trên 1 dòng.">{{ old('facilities_text', is_array($port->facilities) ? implode("\n", $port->facilities) : '') }}</textarea>
                        </div>
                        <div class="form-group mb-1">
                            <label for="facilities_en_text">Danh sách cơ sở (English — mỗi dòng 1 cơ sở, tùy chọn)</label>
                            <textarea id="facilities_en_text" name="facilities_en_text" class="form-control form-control-sm" rows="4" placeholder="Leave blank to fallback to Vietnamese list.">{{ old('facilities_en_text', is_array($port->facilities_en) ? implode("\n", $port->facilities_en) : '') }}</textarea>
                        </div>
                        <small class="text-muted">Khi có từ 2 dòng trở lên, bản đồ Frontend sẽ tự động hiển thị thành <strong>box nhiều cơ sở</strong> gắn với logo này.</small>
                    </div>
                </div>

                <div class="card card-info">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0">Các dòng thông tin trong Popup (Tiếng Việt)</h3>
                        <button type="button" id="add-popup-row" class="btn btn-xs btn-light text-dark">
                            <i class="fas fa-plus"></i> Thêm dòng (VI)
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="popup-rows-container">
                            @php
                                $rows = old('popup_keys')
                                    ? collect(old('popup_keys'))->map(fn ($k, $i) => ['k' => $k, 'v' => old('popup_values.' . $i, '')])->all()
                                    : ($port->popup_rows ?? []);
                            @endphp
                            @forelse ($rows as $row)
                                <div class="form-row align-items-center mb-2 popup-row-item">
                                    <div class="col-4">
                                        <input type="text" name="popup_keys[]" class="form-control form-control-sm" value="{{ $row['k'] ?? '' }}" placeholder="Nhãn (VD: Vị trí)" maxlength="100">
                                    </div>
                                    <div class="col-7">
                                        <input type="text" name="popup_values[]" class="form-control form-control-sm" value="{{ $row['v'] ?? '' }}" placeholder="Giá trị thông tin" maxlength="500">
                                    </div>
                                    <div class="col-1 text-right">
                                        <button type="button" class="btn btn-xs btn-danger remove-popup-row" title="Xóa dòng">&times;</button>
                                    </div>
                                </div>
                            @empty
                                <div class="form-row align-items-center mb-2 popup-row-item">
                                    <div class="col-4">
                                        <input type="text" name="popup_keys[]" class="form-control form-control-sm" placeholder="Nhãn (VD: Vị trí)" maxlength="100">
                                    </div>
                                    <div class="col-7">
                                        <input type="text" name="popup_values[]" class="form-control form-control-sm" placeholder="Giá trị thông tin" maxlength="500">
                                    </div>
                                    <div class="col-1 text-right">
                                        <button type="button" class="btn btn-xs btn-danger remove-popup-row" title="Xóa dòng">&times;</button>
                                    </div>
                                </div>
                            @endforelse
                        </div>
                        <small class="text-muted">Các dòng này sẽ hiển thị trực tiếp trong thẻ popup khi người dùng chọn cảng trên bản đồ Frontend.</small>
                    </div>
                </div>

                <div class="card card-secondary">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0">Các dòng thông tin trong Popup (English - tùy chọn)</h3>
                        <button type="button" id="add-popup-row-en" class="btn btn-xs btn-light text-dark">
                            <i class="fas fa-plus"></i> Thêm dòng (EN)
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="popup-rows-en-container">
                            @php
                                $rowsEn = old('popup_keys_en')
                                    ? collect(old('popup_keys_en'))->map(fn ($k, $i) => ['k' => $k, 'v' => old('popup_values_en.' . $i, '')])->all()
                                    : ($port->popup_rows_en ?? []);
                            @endphp
                            @forelse ($rowsEn as $row)
                                <div class="form-row align-items-center mb-2 popup-row-item">
                                    <div class="col-4">
                                        <input type="text" name="popup_keys_en[]" class="form-control form-control-sm" value="{{ $row['k'] ?? '' }}" placeholder="Label (e.g. Location)" maxlength="100">
                                    </div>
                                    <div class="col-7">
                                        <input type="text" name="popup_values_en[]" class="form-control form-control-sm" value="{{ $row['v'] ?? '' }}" placeholder="Value" maxlength="500">
                                    </div>
                                    <div class="col-1 text-right">
                                        <button type="button" class="btn btn-xs btn-danger remove-popup-row" title="Xóa dòng">&times;</button>
                                    </div>
                                </div>
                            @empty
                                <div class="form-row align-items-center mb-2 popup-row-item">
                                    <div class="col-4">
                                        <input type="text" name="popup_keys_en[]" class="form-control form-control-sm" placeholder="Label (e.g. Location)" maxlength="100">
                                    </div>
                                    <div class="col-7">
                                        <input type="text" name="popup_values_en[]" class="form-control form-control-sm" placeholder="Value" maxlength="500">
                                    </div>
                                    <div class="col-1 text-right">
                                        <button type="button" class="btn btn-xs btn-danger remove-popup-row" title="Xóa dòng">&times;</button>
                                    </div>
                                </div>
                            @endforelse
                        </div>
                        <small class="text-muted">Nếu để trống toàn bộ phần Tiếng Anh, hệ thống tự động hiển thị nội dung Tiếng Việt khi người dùng chuyển sang EN.</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save mr-1"></i> {{ $isCreate ? 'Thêm marker' : 'Lưu thay đổi' }}
            </button>
            <a href="{{ route('tenant.tan_cang.port_map.index') }}" class="btn btn-secondary ml-2">Quay lại</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="/assets/port-map/map-vectors.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('popup-rows-container');
    const addButton = document.getElementById('add-popup-row');
    const containerEn = document.getElementById('popup-rows-en-container');
    const addButtonEn = document.getElementById('add-popup-row-en');

    const bindRowEvents = (wrap, addBtn, keyName, valName, keyPh, valPh) => {
        if (addBtn && wrap) {
            addBtn.addEventListener('click', function () {
                const row = document.createElement('div');
                row.className = 'form-row align-items-center mb-2 popup-row-item';
                row.innerHTML =
                    '<div class="col-4"><input type="text" name="' + keyName + '[]" class="form-control form-control-sm" placeholder="' + keyPh + '" maxlength="100"></div>' +
                    '<div class="col-7"><input type="text" name="' + valName + '[]" class="form-control form-control-sm" placeholder="' + valPh + '" maxlength="500"></div>' +
                    '<div class="col-1 text-right"><button type="button" class="btn btn-xs btn-danger remove-popup-row" title="Xóa dòng">&times;</button></div>';
                wrap.appendChild(row);
            });
        }
        if (wrap) {
            wrap.addEventListener('click', function (event) {
                if (event.target.classList.contains('remove-popup-row')) {
                    const row = event.target.closest('.popup-row-item');
                    if (row) {
                        row.remove();
                    }
                }
            });
        }
    };

    bindRowEvents(container, addButton, 'popup_keys', 'popup_values', 'Nhãn (VD: Diện tích)', 'Giá trị thông tin');
    bindRowEvents(containerEn, addButtonEn, 'popup_keys_en', 'popup_values_en', 'Label (e.g. Area)', 'Value');

    // Interactive SVG Map Picker (same Mercator projection as Frontend map-core.js)
    const K = 2798.505799767532, TX = -4980.534652545542, TY = 1202.755722726097, RAD = Math.PI / 180;
    const project = (lng, lat) => ({
        x: TX + K * lng * RAD,
        y: TY - K * Math.log(Math.tan(Math.PI / 4 + lat * RAD / 2))
    });
    const unproject = (x, y) => ({
        lng: (x - TX) / (K * RAD),
        lat: (2 * Math.atan(Math.exp((TY - y) / K)) - Math.PI / 2) / RAD
    });

    const svg = document.getElementById('cms-map-picker');
    const vnGroup = document.getElementById('cms-map-vn');
    const pin = document.getElementById('cms-map-pin');
    const ring = document.getElementById('cms-map-ring');
    const line = document.getElementById('cms-map-line');
    const label = document.getElementById('cms-map-label');
    const othersGroup = document.getElementById('cms-map-others');

    // Clone Vietnam SVG path directly into picker so <base href> in backend layout does not break <use href="#tc-vn">
    const vnSource = document.getElementById('tc-vn');
    if (vnGroup && vnSource) {
        const vnClone = vnSource.cloneNode(true);
        vnClone.removeAttribute('id');
        vnClone.setAttribute('fill', '#e6f2fa');
        vnClone.setAttribute('stroke', '#7CC5E4');
        vnClone.setAttribute('stroke-width', '1.4');
        vnClone.setAttribute('stroke-linejoin', 'round');
        vnGroup.appendChild(vnClone);
    }

    const latInput = document.getElementById('lat');
    const lngInput = document.getElementById('lng');
    const sideInput = document.getElementById('label_side');
    const dxInput = document.getElementById('label_dx');
    const dyInput = document.getElementById('label_dy');
    const shortNameInput = document.getElementById('short_name');

    const existingPorts = @json($existingPorts ?? []);
    if (othersGroup && Array.isArray(existingPorts)) {
        const NS = 'http://www.w3.org/2000/svg';
        existingPorts.forEach(function (item) {
            if (typeof item.lat !== 'number' || typeof item.lng !== 'number') return;
            const pt = project(item.lng, item.lat);
            const g = document.createElementNS(NS, 'g');
            const c = document.createElementNS(NS, 'circle');
            c.setAttribute('cx', pt.x.toFixed(1));
            c.setAttribute('cy', pt.y.toFixed(1));
            c.setAttribute('r', '4');
            c.setAttribute('fill', item.is_hq ? '#FFF200' : '#7CC5E4');
            c.setAttribute('stroke', '#002347');
            c.setAttribute('stroke-width', '1.2');
            const title = document.createElementNS(NS, 'title');
            title.textContent = item.short_name + ' (' + item.lat.toFixed(4) + ', ' + item.lng.toFixed(4) + ')';
            g.appendChild(c);
            g.appendChild(title);
            othersGroup.appendChild(g);
        });
    }

    const renderPreview = () => {
        const lat = parseFloat(String(latInput.value || '').replace(',', '.'));
        const lng = parseFloat(String(lngInput.value || '').replace(',', '.'));
        if (Number.isNaN(lat) || Number.isNaN(lng)) return;

        const pt = project(lng, lat);
        const dx = parseFloat(dxInput.value) || 0;
        const dy = parseFloat(dyInput.value) || 0;
        const side = sideInput.value || 'e';
        const lx = pt.x + dx;
        const ly = pt.y + dy;

        pin.setAttribute('cx', pt.x.toFixed(1));
        pin.setAttribute('cy', pt.y.toFixed(1));
        ring.setAttribute('cx', pt.x.toFixed(1));
        ring.setAttribute('cy', pt.y.toFixed(1));

        line.setAttribute('x1', pt.x.toFixed(1));
        line.setAttribute('y1', pt.y.toFixed(1));
        line.setAttribute('x2', lx.toFixed(1));
        line.setAttribute('y2', ly.toFixed(1));

        label.setAttribute('x', (lx + (side === 'w' ? -4 : 4)).toFixed(1));
        label.setAttribute('y', ly.toFixed(1));
        label.setAttribute('text-anchor', side === 'w' ? 'end' : 'start');
        label.textContent = (shortNameInput.value || '').trim() || 'Marker mới';
    };

    if (sideInput) {
        sideInput.addEventListener('change', function () {
            const curDx = parseInt(dxInput.value, 10) || 56;
            if (sideInput.value === 'w' && curDx > 0) {
                dxInput.value = -Math.abs(curDx);
            } else if (sideInput.value === 'e' && curDx < 0) {
                dxInput.value = Math.abs(curDx);
            }
            renderPreview();
        });
    }

    [latInput, lngInput, dxInput, dyInput, shortNameInput].forEach(function (el) {
        if (el) el.addEventListener('input', renderPreview);
    });

    if (svg) {
        svg.addEventListener('click', function (event) {
            const pt = svg.createSVGPoint();
            pt.x = event.clientX;
            pt.y = event.clientY;
            const ctm = svg.getScreenCTM();
            if (!ctm) return;
            const svgPt = pt.matrixTransform(ctm.inverse());
            const ll = unproject(svgPt.x, svgPt.y);
            latInput.value = ll.lat.toFixed(6);
            lngInput.value = ll.lng.toFixed(6);
            renderPreview();
        });
    }

    renderPreview();
});
</script>
@endpush
