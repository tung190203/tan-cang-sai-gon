(function () {
  window.TC_COMPONENTS = window.TC_COMPONENTS || {};
  const IMG = {
    main: '/assets/port-map/port-main.jpg',
    yard: '/assets/port-map/port-yard.jpg',
    cranes: '/assets/port-map/port-cranes.jpg'
  };
  class Component extends DCLogic {
  constructor(props) {
    super(props);
    const __l = (window.__TANCANG_CONFIG__ && window.__TANCANG_CONFIG__.layers) || {}; const __ld = (k, d) => (__l[k] && typeof __l[k].defaultEnabled === 'boolean') ? __l[k].defaultEnabled : d; let __lang = 'vi'; try { if (localStorage.getItem('tc_lang') === 'en') __lang = 'en'; } catch (e) {} this.state = { sel: '', hover: '', intro: true, listOpen: false, panelR: false, langOpen: false, lang: __lang, z: 1, panX: 0, panY: 0, dragging: false, hasPinImg: false, region: 'all', q: '', min: null, dn: __ld('dn', false), dom: true, intl: true, air: false, port: false, city: false };
  }
  componentDidMount() { this._t = setTimeout(() => this.setState({ intro: false }), 2400); const im = new Image(); im.onload = () => this.setState({ hasPinImg: true }); im.src = '/images/tct-pin-logo.png'; }
  renderVals() {
    const VX0 = -374, VW0 = 1376, H = 860; const CW = this.state.vw || 1440, CH = this.state.vh || 900; const SC = Math.min(CW / VW0, CH / H);
    const s = this.state, z = s.z;
    const WC = { x: TC.P(100, 0).x, y: -20 };
    const SP = { quevo: [204.2, 146], haiphong: [238.4, 163.7], mientrung: [355.6, 522.1], camranh: [354.1, 614.8], catlai: [234.9, 673.6], tcit: [247.1, 686], caolanh: [178.8, 689], hq: [233.5, 672.6] };
    const centerFor = (zz) => {
      const cx0 = VX0 + VW0 / 2;
      if (zz >= 0.6 && zz < 1) return [cx0, H / 2];
      if (zz < 0.6) { const u = Math.min(1, Math.log(0.6 / zz) / Math.log(0.6 / 0.08)); return [cx0 + (WC.x - cx0) * u, H / 2 + (WC.y - H / 2) * u]; }
      const t = Math.min(1, (zz - 1) / 3);
      let cx = cx0 + (235 - cx0) * t, cy = H / 2 + (675 - H / 2) * t;
      const q = zz > 1 ? SP[s.sel] : null; if (q) { const wq = Math.min(1, (zz - 1) / 1.5); cx += (q[0] - cx) * wq; cy += (q[1] - cy) * wq; }
      return [cx, cy];
    };
    const viewFor = (zz) => {
      const c = centerFor(zz);
      const w = CW / (SC * zz), h = CH / (SC * zz);
      let x = c[0] + (s.panX || 0) - w / 2, y = c[1] + (s.panY || 0) - h / 2;
      x = Math.max(-2200, Math.min(2600 - w, x));
      y = Math.max(-900, Math.min(1800 - h, y));
      return [x, y, w, h];
    };
    const fmtVb = (a2) => a2.map((n) => Math.round(n * 10) / 10).join(' ');
    const [vx, vy, vw, vh] = viewFor(z);
    const introVals = [0, 1, 2, 3, 4, 5, 6, 7, 8].map((k) => fmtVb(viewFor(k === 8 ? z : 0.08 * Math.pow(12.5, k / 8)))).join(';');
    const vb = [vx, vy, vw, vh].map((n) => Math.round(n * 10) / 10).join(' ');
    const px = (v) => ((v - vx) / vw * 100) + '%', py = (v) => ((v - vy) / vh * 100) + '%';
    const spx = (v) => (v - vx) / vw * CW, spy = (v) => (v - vy) / vh * CH;

    const geo = {"quevo":{"x":204.2,"y":146},"haiphong":{"x":238.4,"y":163.7},"mientrung":{"x":355.6,"y":522.1},"camranh":{"x":354.1,"y":614.8},"catlai":{"x":234.9,"y":673.6},"tcit":{"x":247.1,"y":686},"caolanh":{"x":178.8,"y":689}};
    // IMG loaded from /assets/port-map/*.jpg
    const isEn = s.lang === 'en', isVi = !isEn;
    const t = isEn ? {
      langLabel: 'Language', listTab: 'Facility List', drawerTitle: 'Explore Saigon Newport Port System',
      statPorts: 'Facilities', statTours: '360° Tours', searchPh: 'Search ports, units…',
      illu: 'Illustration', introBtn: 'Port Overview', comingSoon: '360° Tour Coming Soon',
      hqTag: 'Headquarters', allTab: 'All', hs: 'Hoang Sa Archipelago', ts: 'Truong Sa Archipelago',
      vn: '(Vietnam)', sea: 'EAST SEA', tourBadge: 'VIRTUAL TOUR',
      drawerNote: 'Sample list from current UI; will be updated with full facility data provided by SNP.'
    } : {
      langLabel: 'Ngôn ngữ', listTab: 'Danh sách cơ sở', drawerTitle: 'Khám phá hệ thống cảng Tân Cảng Sài Gòn',
      statPorts: 'Cơ sở', statTours: 'Tour 360°', searchPh: 'Tìm cảng, đơn vị…',
      illu: 'Ảnh minh hoạ', introBtn: 'Giới thiệu cảng', comingSoon: 'Tour 360° sắp ra mắt',
      hqTag: 'Trụ sở chính', allTab: 'Tất cả', hs: 'Quần đảo Hoàng Sa', ts: 'Quần đảo Trường Sa',
      vn: '(Việt Nam)', sea: 'BIỂN ĐÔNG', tourBadge: 'THAM QUAN THỰC TẾ ẢO',
      drawerNote: 'Danh sách mẫu từ giao diện hiện tại; cập nhật đầy đủ theo danh sách cơ sở do TCT cung cấp.'
    };
    const regionNames = isEn ? { bac: 'North', trung: 'Central', nam: 'South' } : { bac: 'Miền Bắc', trung: 'Miền Trung', nam: 'Miền Nam' };
    const ports = [
      { id: 'quevo', name: 'ICD Tân Cảng – Quế Võ', nameEn: 'Tan Cang – Que Vo ICD', short: 'Quế Võ', region: 'bac', ax: 266, ay: 96, side: 'e', img: IMG.yard },
      { id: 'haiphong', name: 'Cảng Container Quốc tế Tân Cảng – Hải Phòng (TC-HICT)', nameEn: 'Tan Cang – Hai Phong International Container Terminal (TC-HICT)', short: 'Hải Phòng', region: 'bac', ax: 306, ay: 172, side: 'e', img: IMG.cranes },
      { id: 'mientrung', name: 'Cảng Tân Cảng – Miền Trung', nameEn: 'Tan Cang – Mien Trung Terminal', short: 'Miền Trung', region: 'trung', ax: 408, ay: 510, side: 'e', img: IMG.yard },
      { id: 'camranh', name: 'Cảng Quốc tế Cam Ranh', nameEn: 'Cam Ranh International Port', short: 'Cam Ranh', region: 'trung', ax: 406, ay: 630, side: 'e', img: IMG.cranes },
      { id: 'catlai', name: 'Cảng Tân Cảng – Cát Lái', nameEn: 'Tan Cang – Cat Lai Terminal', short: 'Cát Lái', region: 'nam', ax: 322, ay: 652, side: 'e', tour: true, img: IMG.main },
      { id: 'tcit', name: 'Cảng Quốc tế Tân Cảng – Cái Mép (TCIT)', nameEn: 'Tan Cang – Cai Mep International Terminal (TCIT)', short: 'TCIT – Cái Mép', region: 'nam', ax: 330, ay: 716, side: 'e', tour: true, img: IMG.cranes },
      { id: 'caolanh', name: 'Cảng Tân Cảng – Cao Lãnh', nameEn: 'Tan Cang – Cao Lanh Terminal', short: 'Cao Lãnh', region: 'nam', ax: 120, ay: 728, side: 'w', img: IMG.yard }
    ];
    ports.forEach((p) => { p.x = geo[p.id].x; p.y = geo[p.id].y; });
    // Trụ sở chính: toạ độ minh hoạ, TCT cung cấp chính thức
    const hqp = TC.P(106.75, 10.79);
    const hq = { id: 'hq', name: 'Trụ sở chính Tổng công ty Tân Cảng Sài Gòn', nameEn: 'Saigon Newport Corporation Headquarters', short: 'Trụ sở chính', region: 'nam', hq: true, ax: hqp.x - 96, ay: hqp.y - 56, side: 'w', img: IMG.main, x: hqp.x, y: hqp.y };
    const off = 1;
    const clusterMode = z < 0.45, showLabels = z >= 1;
    hq.mx = hq.x + off * (-9) / (SC * z); hq.my = hq.y + off * (-11) / (SC * z);
    ports.forEach((p) => { if (!p.hq) { p.mx = p.x; p.my = p.y; } });
    const __pcfg = (window.__TANCANG_CONFIG__ && window.__TANCANG_CONFIG__.ports) || {};
    const applyPortCfg = (p) => {
      const c = __pcfg[p.id];
      const baseName = isEn ? (p.nameEn || p.name) : p.name;
      if (!c) return Object.assign(p, { name: baseName });
      if (c.active === false) return null;
      const viName = c.name || p.name;
      const hasEnRows = isEn && Array.isArray(c.rowsEn) && c.rowsEn.length > 0;
      const isPlaceholderRows = Array.isArray(c.rows) && c.rows.length > 0 && c.rows.every((r) => typeof r.v === 'string' && r.v.includes('do TCT cung cấp'));
      const keyMap = { 'Vị trí': 'Location', 'Địa chỉ': 'Address', 'Diện tích': 'Area', 'Năng lực': 'Capacity', 'Liên hệ': 'Contact' };
      const rows = hasEnRows
        ? c.rowsEn
        : (isEn && isPlaceholderRows ? null : (Array.isArray(c.rows) ? (isEn ? c.rows.map((r) => ({ k: keyMap[r.k] || r.k, v: r.v })) : c.rows) : null));
      return Object.assign(p, {
        name: isEn ? ((c.nameEn && c.nameEn.trim()) ? c.nameEn.trim() : (p.nameEn || viName)) : viName,
        short: (isEn && c.shortEn && c.shortEn.trim()) ? c.shortEn.trim() : (c.short || p.short),
        region: c.region || p.region,
        img: c.img || p.img,
        tour: typeof c.hasTour === 'boolean' ? c.hasTour : p.tour,
        tourUrl: c.tourUrl || p.tourUrl || null,
        popupRows: rows
      });
    };
    const all = ports.concat([hq]).map(applyPortCfg).filter(Boolean);
    const byId = {}; all.forEach((p) => { byId[p.id] = p; });
    // nhãn: độ lệch cố định theo px (đổi sang đơn vị bản đồ theo mức zoom)
    all.forEach((p) => { p.lx = p.mx + (p.ax - p.x) / z; p.ly = p.my + (p.ay - p.y) / z; });
    const inView = (xx, yy) => { const a = spx(xx), b = spy(yy); return a > -20 && a < CW + 20 && b > -20 && b < CH + 20; };
    const visible = all.filter((p) => inView(p.mx, p.my));
    const s2 = this.state;
    const act = s.hover || s.sel;
    const enter = (id) => () => this.setState({ hover: id });
    const leave = () => this.setState({ hover: '' });
    const pick = (id) => () => this.setState({ sel: s.sel === id ? '' : id });

    const pinsRaw = visible.map((p, i) => {
      const on = p.id === s.sel, hot = p.id === act;
      const size = p.hq ? 26 : (on ? 32 : 28);
      return { name: p.name, isHq: !!p.hq, isTct: !p.hq, pick: pick(p.id), enter: enter(p.id), leave: leave,
        btnStyle: 'position:absolute;width:44px;height:44px;padding:0;border:0;background:transparent;display:flex;align-items:center;justify-content:center;transform:translate(-50%,-50%);left:' + px(p.mx) + ';top:' + py(p.my) + ';z-index:' + (hot ? 7 : (p.hq ? 6 : 4)) + ';',
        ringStyle: 'position:absolute;width:' + (p.hq ? 30 : 32) + 'px;height:' + (p.hq ? 30 : 32) + 'px;border-radius:50%;background:' + (p.hq ? '#FFF200' : '#7CC5E4') + ';animation:' + (on ? 'tcPulse 2s' : 'tcGlow ' + (p.hq ? '3.4s' : '2.8s')) + ' ease-out infinite;animation-delay:' + ((i * 0.37) % 2.8).toFixed(2) + 's;pointer-events:none;',
        dotStyle: 'position:relative;display:flex;align-items:center;justify-content:center;width:' + size + 'px;height:' + size + 'px;border-radius:50%;' + (p.hq ? 'background:#E31A22;border:2px solid #FFFFFF;' : 'background:transparent;border:0;') + 'box-sizing:border-box;overflow:hidden;box-shadow:0 0 14px 3px rgba(255,255,255,0.35),0 2px 8px rgba(0,27,54,0.5);' };
    });
    const pins = clusterMode ? [{ name: 'Hệ thống cảng Tân Cảng – 07 cơ sở', isHq: false, isTct: false, count: '7', pick: () => this.setState({ z: 1 }), enter: () => {}, leave: () => {},
      btnStyle: 'position:absolute;width:44px;height:44px;padding:0;border:0;background:transparent;display:flex;align-items:center;justify-content:center;transform:translate(-50%,-50%);left:' + px(geo.catlai.x) + ';top:' + py(geo.catlai.y) + ';z-index:6;',
      ringStyle: 'position:absolute;width:30px;height:30px;border-radius:50%;background:#E31A22;animation:tcGlow 2.6s ease-out infinite;pointer-events:none;',
      dotStyle: 'position:relative;display:block;width:30px;height:30px;border-radius:50%;background:#E31A22;border:3px solid #FFFFFF;box-shadow:0 0 16px 4px rgba(255,255,255,0.35),0 2px 8px rgba(0,27,54,0.5);' }] : pinsRaw;
    const labels = !showLabels ? [] : visible.map((p) => {
      const on = p.id === s.sel, hot = p.id === act;
      return { text: p.name, hasTour: !!p.tour, isHq: !!p.hq, pick: pick(p.id), enter: enter(p.id), leave: leave,
        dotStyle: 'display:inline-block;width:8px;height:8px;border-radius:50%;background:#E31A22;margin-right:7px;',
        style: 'position:absolute;left:' + px(p.lx) + ';top:' + py(p.ly) + ';transform:translate(' + (p.side === 'w' ? '-100%' : '0') + ',-50%);height:34px;box-sizing:border-box;display:flex;align-items:center;padding:0 14px;border-radius:999px;white-space:nowrap;font-size:12.5px;font-weight:700;z-index:' + (hot ? 6 : 5) + ';border:1.5px solid ' + (hot ? '#FFFFFF' : 'rgba(255,255,255,0.7)') + ';background:' + (hot ? '#FFFFFF' : 'rgba(0,58,112,0.82)') + ';color:' + (hot ? '#00529C' : '#FFFFFF') + ';' + (hot ? 'box-shadow:0 6px 18px rgba(0,27,54,0.4);' : '') };
    });
    const lines = (!showLabels || s.intro) ? [] : visible.map((p) => ({ x1: p.mx, y1: p.my, x2: p.lx, y2: p.ly, stroke: p.id === act ? '#FFFFFF' : 'rgba(255,255,255,0.55)' }));
    if (off && showLabels && !s.intro) lines.push({ x1: hq.x, y1: hq.y, x2: hq.mx, y2: hq.my, stroke: 'rgba(255,255,255,0.8)' });

    // ---- thẻ cảng ----
    let card = { show: false };
    if (act && byId[act] && !clusterMode) {
      const p = byId[act], pinned = act === s.sel;
      const lxp = spx(p.lx), lyp = spy(p.ly), w = Math.max(96, p.short.length * 7.6 + 50);
      const cardH = pinned ? 396 : 318;
      let left = p.side === 'w' ? lxp - w - 22 - 300 : CW - 88 - 300;
      left = Math.max(16, Math.min(CW - 388, left));
      const top = Math.max(96, Math.min(CH - 24 - cardH, lyp - 130));
      const rows = (Array.isArray(p.popupRows) && p.popupRows.length)
        ? p.popupRows
        : (p.hq
          ? (isEn ? [{ k: 'Address', v: '[HQ Address – provided by SNP]' }, { k: 'Contact', v: '[Phone, email – provided by SNP]' }] : [{ k: 'Địa chỉ', v: '[Địa chỉ trụ sở – do TCT cung cấp]' }, { k: 'Liên hệ', v: '[Điện thoại, email – do TCT cung cấp]' }])
          : (isEn ? [{ k: 'Location', v: '[Port Address – provided by SNP]' }, { k: 'Area', v: '[… ha – provided by SNP]' }, { k: 'Capacity', v: '[… TEU/year – provided by SNP]' }] : [{ k: 'Vị trí', v: '[Địa chỉ cảng – do TCT cung cấp]' }, { k: 'Diện tích', v: '[… ha – do TCT cung cấp]' }, { k: 'Năng lực', v: '[… TEU/năm – do TCT cung cấp]' }]));
      card = { show: true, pinned, img: p.img, name: p.name, tag: p.hq ? t.hqTag : regionNames[p.region], rows, hasTour: !!p.tour, noTour: !p.tour && !p.hq, tourUrl: p.tourUrl || '#', tourTarget: p.tourUrl ? '_blank' : '_self',
        style: 'position:absolute;left:' + Math.round(left) + 'px;top:' + Math.round(top) + 'px;z-index:10;width:300px;background:#FFFFFF;color:#12304D;border-radius:18px;overflow:hidden;box-shadow:0 18px 48px rgba(0,16,38,0.45);' };
    }

    // ---- chữ trên bản đồ (kích thước cố định theo px) ----
    const texts = [];
    const tstyle = (x, y, extra) => 'position:absolute;left:' + px(x) + ';top:' + py(y) + ';z-index:3;pointer-events:none;white-space:nowrap;line-height:1.25;' + extra;
    if (z >= 0.8 && z <= 2.2) {
      texts.push({ t1: t.hs, t2: t.vn, style: tstyle(447.7, 421, 'color:#FFFFFF;font-size:14px;font-weight:700;text-shadow:0 1px 3px rgba(0,27,54,0.5);') });
      texts.push({ t1: t.ts, t2: t.vn, style: tstyle(485.2, 802, 'color:#FFFFFF;font-size:14px;font-weight:700;text-shadow:0 1px 3px rgba(0,27,54,0.5);') });
    }
    if (z >= 0.8 && z <= 1.7) texts.push({ t1: t.sea, t2: '', style: tstyle(469.4, 548, 'color:rgba(255,255,255,0.38);font-size:22px;font-style:italic;font-weight:600;letter-spacing:9px;') });
    const arcs = [], arcLabels = [];
    const zok = z >= 0.8 && z <= 1.8;

    // ---- danh sách cơ sở ----
    const q = s.q.trim().toLowerCase();
    const shown = all.filter((p) => (s.region === 'all' || p.region === s.region) && (!q || p.name.toLowerCase().includes(q)));
    const order = [hq].concat(ports);
    const tabs = [{ id: 'all', label: t.allTab }, { id: 'bac', label: regionNames.bac }, { id: 'trung', label: regionNames.trung }, { id: 'nam', label: regionNames.nam }].map((tb) => {
      const on = s.region === tb.id;
      return { label: tb.label, pick: () => this.setState({ region: tb.id }),
        style: 'flex:1 1 auto;white-space:nowrap;height:38px;padding:0 8px;margin-bottom:-1px;font-size:12.5px;font-weight:700;border:0;background:transparent;border-bottom:2px solid ' + (on ? '#FFFFFF' : 'transparent') + ';color:' + (on ? '#FFFFFF' : '#BFDDF2') + ';' };
    });
    const list = order.filter((p) => shown.indexOf(p) >= 0).map((p) => {
      const on = p.id === s.sel;
      return { name: p.name, hasTour: !!p.tour, idx: p.hq ? '★' : String(ports.indexOf(p) + 1).padStart(2, '0'), pick: pick(p.id),
        idxStyle: 'flex:none;width:20px;font-size:11.5px;font-weight:700;font-variant-numeric:tabular-nums;color:' + (on ? '#FFFFFF' : (p.hq ? '#FFF200' : '#8FC3E8')) + ';',
        rowStyle: 'width:100%;min-height:44px;box-sizing:border-box;display:flex;align-items:center;gap:10px;padding:6px 10px;border-radius:10px;border:1px solid ' + (on ? 'rgba(255,255,255,0.55)' : 'transparent') + ';background:' + (on ? 'rgba(255,255,255,0.16)' : 'transparent') + ';color:#FFFFFF;' };
    });
    const stats = { total: String(ports.length).padStart(2, '0'), tours: String(ports.filter((p) => p.tour).length).padStart(2, '0'), regions: '03' };

    // ---- các lớp bản đồ ----
    const now = new Date();
    const doy = Math.floor((Date.UTC(now.getUTCFullYear(), now.getUTCMonth(), now.getUTCDate()) - Date.UTC(now.getUTCFullYear(), 0, 0)) / 86400000);
    const nowMin = ((now.getUTCHours() + 7) % 24) * 60 + now.getUTCMinutes();
    const minVN = s.min == null ? nowMin : s.min;
    const nt = TC.nightInfo(minVN, doy);
    const phaseNames = { day: 'Ban ngày', dawn: 'Bình minh', dusk: 'Hoàng hôn', night: 'Ban đêm' };
    const night = { x1: nt.x1, y1: nt.y1, x2: nt.x2, y2: nt.y2, stops: nt.stops, time: nt.time, label: phaseNames[nt.phase] };
    const moonPath = 'M21 12.8A9 9 0 1111.2 3a7 7 0 009.8 9.8z';
    const EXT = {};
    const mkRoute = (r) => ({ d: TC.smooth(r.pts.map((p) => TC.P(p[0], p[1]))) });
    const showRoute = (r) => (act === 'catlai' || act === 'tcit') ? r.origin === act : (z < 1 ? true : !!r.summary);
    const activeRoutes = TC.ROUTES.filter(showRoute);
    const rdom = activeRoutes.filter((r) => r.kind === 'dom'), rint = activeRoutes.filter((r) => r.kind === 'intl');
    const routesDom = s.dom ? rdom.map(mkRoute) : [];
    const routesIntl = s.intl ? rint.map(mkRoute) : [];
    const ships = [];
    activeRoutes.forEach((r) => { if (r.ship && ((r.kind === 'dom' && s.dom) || (r.kind === 'intl' && s.intl)) && z <= 1.6) ships.push({ d: mkRoute(r).d, dur: Math.round(r.ship * 1.2) + 's', stroke: r.kind === 'dom' ? '#00529C' : '#B8A800' }); });
    const routeLabels = (z <= 1.2) ? activeRoutes.filter((r) => r.label).map((r) => { const e = TC.P(r.pts[r.pts.length - 1][0], r.pts[r.pts.length - 1][1]); return { px: TC.r1(e.x), py: TC.r1(e.y), x: TC.r1(e.x + r.label.dx), y: TC.r1(e.y + r.label.dy), text: r.label.text, anchor: r.label.anchor, color: r.kind === 'dom' ? '#7CC5E4' : '#FFF200' }; }) : [];
    const mkInfra = (type) => TC.INFRA.filter((it) => it.type === type).map((it) => { const p = TC.P(it.ll[0], it.ll[1]); const w = it.side === 'w'; return { name: it.name, x: TC.r1(p.x), y: TC.r1(p.y), lx: TC.r1(p.x + (w ? -13 : 13)), ly: TC.r1(p.y + 4 + (it.dy || 0)), anchor: w ? 'end' : 'start' }; });
    const airs = (s.air && zok) ? mkInfra('air') : [];
    const portsInfra = (s.port && zok) ? mkInfra('port') : [];
    const cities = (s.city && zok) ? mkInfra('city') : [];
    const chipDefs = [
      { key: 'dn', label: 'Ngày và đêm', icon: moonPath },
      { key: 'dom', label: 'Tuyến trong nước', icon: 'M2 12c2.5-3 5-3 7.5 0s5 3 7.5 0 3-2 5-1' },
      { key: 'intl', label: 'Tuyến quốc tế', icon: 'M12 3a9 9 0 100 18 9 9 0 000-18zM3 12h18M12 3c2.5 2.5 3.5 5.5 3.5 9S14.5 18.5 12 21c-2.5-2.5-3.5-5.5-3.5-9S9.5 5.5 12 3z' },
      { key: 'air', label: 'Sân bay', icon: 'M21 16v-2l-8-5V3.5a1.5 1.5 0 00-3 0V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5z' },
      { key: 'port', label: 'Cảng biển lớn', icon: 'M12 3a2 2 0 100 4 2 2 0 000-4zM12 7v14M5 13a7 7 0 0014 0M8 11h8' },
      { key: 'city', label: 'Thành phố lớn', icon: 'M4 21V8l6-3v16M10 21V10h10v11M4 21h16M13 14h2M13 17h2M7 11h.01M7 14h.01M7 17h.01' }
    ];
    const __lcfg = (window.__TANCANG_CONFIG__ && window.__TANCANG_CONFIG__.layers) || {};
    const chips = chipDefs.filter((c) => !__lcfg[c.key] || __lcfg[c.key].visible !== false).sort((a, b) => ((__lcfg[a.key] && __lcfg[a.key].sortOrder) || 0) - ((__lcfg[b.key] && __lcfg[b.key].sortOrder) || 0)).map((c) => {
      c = Object.assign({}, c, { label: (__lcfg[c.key] && __lcfg[c.key].name) || c.label });
      const on = !!s[c.key];
      return { label: c.label, icon: c.icon, on, ic: on ? '#00529C' : '#FFFFFF', pick: () => this.setState({ [c.key]: !s[c.key] }),
        style: 'min-height:44px;box-sizing:border-box;display:flex;align-items:center;gap:8px;padding:6px 10px;border-radius:10px;border:1px solid ' + (on ? '#FFFFFF' : 'rgba(255,255,255,0.35)') + ';background:' + (on ? '#FFFFFF' : 'rgba(255,255,255,0.08)') + ';color:' + (on ? '#00529C' : '#FFFFFF') + ';' };
    });

    const tabBase = 'position:absolute;top:50%;transform:translateY(-50%);z-index:9;width:44px;height:204px;box-sizing:border-box;border:1px solid rgba(255,255,255,0.35);background:rgba(0,30,64,0.78);-webkit-backdrop-filter:blur(12px);backdrop-filter:blur(12px);color:#FFFFFF;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:12px;padding:0;';
    const levels = [0.2, 0.6, 1, 1.6, 2.5, 4];
    const zinDis = z >= 3.99, zoutDis = z <= 0.21;
    const onWheel = (e) => {
      e.preventDefault();
      const dy = e.ctrlKey ? e.deltaY * 3.5 : Math.max(-120, Math.min(120, e.deltaY));
      const factor = Math.exp(-dy * 0.0022);
      const nextZ = Math.max(0.2, Math.min(4, Math.round(z * factor * 1000) / 1000));
      if (nextZ === z) return;
      const rx = (e.clientX || CW / 2) / CW, ry = (e.clientY || CH / 2) / CH;
      const wx = vx + rx * vw, wy = vy + ry * vh;
      const cNew = centerFor(nextZ), nVw = CW / (SC * nextZ), nVh = CH / (SC * nextZ);
      this.setState({ z: nextZ, panX: wx - rx * nVw + nVw / 2 - cNew[0], panY: wy - ry * nVh + nVh / 2 - cNew[1] });
    };
    const onPanStart = (e) => {
      if (e.button !== undefined && e.button !== 0) return;
      if (e.target && e.target.closest && e.target.closest('button, a, input, aside')) return;
      const sx = e.clientX, sy = e.clientY, px0 = s.panX || 0, py0 = s.panY || 0, scale = SC * z;
      const onMove = (ev) => {
        const dx = ev.clientX - sx, dy = ev.clientY - sy;
        this.setState({ dragging: true, panX: px0 - dx / scale, panY: py0 - dy / scale });
      };
      const onUp = () => {
        window.removeEventListener('pointermove', onMove);
        window.removeEventListener('pointerup', onUp);
        window.removeEventListener('pointercancel', onUp);
        if (this.state.dragging) this.setState({ dragging: false });
      };
      window.addEventListener('pointermove', onMove);
      window.addEventListener('pointerup', onUp);
      window.addEventListener('pointercancel', onUp);
    };
    return {
      vb, introVals, intro: s.intro, fadeStyle: 'position:absolute;left:0;top:0;width:100%;height:100%;' + (s.intro ? 'opacity:0;animation:tcFadeIn 0.6s ease 2s forwards;' : ''),
      mapWrapStyle: 'position:absolute;left:0;top:0;width:100%;height:100%;z-index:1;touch-action:none;user-select:none;cursor:' + (s.dragging ? 'grabbing' : 'grab') + ';',
      onPanStart, hasPinImg: !!s.hasPinImg,
      pins, labels, lines, card, texts, arcs, arcLabels, ir: Math.round(3.2 / (SC * z) * 100) / 100,
      zinDis, zoutDis,
      zinStyle: 'width:44px;height:44px;border:0;background:transparent;display:flex;align-items:center;justify-content:center;padding:0;' + (zinDis ? 'opacity:0.35;' : ''),
      zoutStyle: 'width:44px;height:44px;border:0;border-top:1px solid rgba(255,255,255,0.25);background:transparent;display:flex;align-items:center;justify-content:center;padding:0;' + (zoutDis ? 'opacity:0.35;' : ''),
      onWheel, closeCard: () => this.setState({ sel: '', hover: '' }),
      night, nightStyle: s.dn ? '' : 'display:none;', minVN, layers: { dn: s.dn }, routesDom, routesIntl, ships, routeLabels, airs, ports: portsInfra, cities, chips,
      layersCount: ['dn', 'dom', 'intl', 'air', 'port', 'city'].filter((k) => s[k]).length,
      onTime: (e) => this.setState({ min: Number(e.target.value) }), resetTime: () => this.setState({ min: null }),
      stats, q: s.q, onSearch: (e) => this.setState({ q: e.target.value }), tabs, list,
      listOpen: s.listOpen, panelR: s.panelR, langOpen: s.langOpen,
      tourBadgeStyle: 'position:absolute;left:40px;top:132px;z-index:6;pointer-events:none;display:' + (s.listOpen ? 'none' : 'inline-flex') + ';align-items:center;gap:9px;padding:7px 16px;border-radius:999px;border:1px solid rgba(255,255,255,0.32);background:rgba(0,30,64,0.68);-webkit-backdrop-filter:blur(10px);backdrop-filter:blur(10px);box-shadow:0 8px 24px rgba(0,16,38,0.3);white-space:nowrap;',
      t, isEn, isVi, langCode: isEn ? 'EN' : 'VI',
      setLangVi: () => { try { localStorage.setItem('tc_lang', 'vi'); } catch (e) {} this.setState({ lang: 'vi', langOpen: false }); },
      setLangEn: () => { try { localStorage.setItem('tc_lang', 'en'); } catch (e) {} this.setState({ lang: 'en', langOpen: false }); },
      langViStyle: 'width:100%;height:44px;display:flex;align-items:center;justify-content:space-between;padding:0 12px;border:0;border-radius:10px;background:' + (isVi ? '#E8F4FB' : '#FFFFFF') + ';color:' + (isVi ? '#00529C' : '#12304D') + ';font-size:14px;font-weight:' + (isVi ? '800' : '600') + ';',
      langEnStyle: 'width:100%;height:44px;display:flex;align-items:center;justify-content:space-between;padding:0 12px;border:0;border-radius:10px;background:' + (isEn ? '#E8F4FB' : '#FFFFFF') + ';color:' + (isEn ? '#00529C' : '#12304D') + ';font-size:14px;font-weight:' + (isEn ? '800' : '600') + ';',
      toggleList: () => this.setState({ listOpen: !s.listOpen }), togglePanelR: () => this.setState({ panelR: !s.panelR, langOpen: false }), toggleLang: () => this.setState({ langOpen: !s.langOpen, panelR: false }),
      tabL: tabBase + 'left:' + (s.listOpen ? '396px' : '0') + ';border-left:0;border-radius:0 14px 14px 0;',
      tabR: tabBase + 'right:' + (s.panelR ? '316px' : '0') + ';border-right:0;border-radius:14px 0 0 14px;',
      chL: s.listOpen ? 'transform:rotate(180deg);' : '', chR: s.panelR ? '' : 'transform:rotate(180deg);',
      zoomIn: () => this.setState({ z: levels.find((l) => l > z + 0.05) || 4 }), zoomOut: () => this.setState({ z: levels.slice().reverse().find((l) => l < z - 0.05) || 0.2 }), zoomHome: () => this.setState({ z: 1, panX: 0, panY: 0 })
    };
  }
}
  window.TC_COMPONENTS.pc = Component;
})();
