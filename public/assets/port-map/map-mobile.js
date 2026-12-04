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
    let __lang = 'vi'; try { if (localStorage.getItem('tc_lang') === 'en') __lang = 'en'; } catch (e) {}
    this.state = { sel: '', intro: true, open: false, lyr: false, langOpen: false, lang: __lang, z: 1, panX: 0, panY: 0, dragging: false, hasPinImg: false, dn: false, routes: true, infra: false };
  }
  componentDidMount() {
    this._t = setTimeout(() => this.setState({ intro: false }), 2400);
    const im = new Image(); im.onload = () => this.setState({ hasPinImg: true }); im.src = '/images/tct-pin-logo.png';
  }
  renderVals() {
    const VX0 = 8, VW0 = 672, H = 860; const CW = this.state.vw || 390, CH = this.state.vh || 844; const SCL = Math.min(CW / VW0, CH / H);
    const s = this.state, z = s.z;
    const WC = { x: TC.P(100, 0).x, y: -20 };
    const geo = {"quevo":{"x":204.2,"y":146},"haiphong":{"x":238.4,"y":163.7},"mientrung":{"x":355.6,"y":522.1},"camranh":{"x":354.1,"y":614.8},"catlai":{"x":234.9,"y":673.6},"tcit":{"x":247.1,"y":686},"caolanh":{"x":178.8,"y":689}};
    const isEn = s.lang === 'en', isVi = !isEn;
    const t = isEn ? {
      langLabel: 'Language', listTab: 'Facility List', closeList: 'Close facility list',
      statPortsLower: 'facilities', statToursLower: '360° tours',
      introBtn: 'Port Overview', comingSoon: '360° Tour Coming Soon',
      hqTag: 'Headquarters', hs: 'Hoang Sa Archipelago', ts: 'Truong Sa Archipelago', vn: '(Vietnam)', tourBadge: 'VIRTUAL TOUR'
    } : {
      langLabel: 'Ngôn ngữ', listTab: 'Danh sách cơ sở', closeList: 'Đóng danh sách cơ sở',
      statPortsLower: 'cơ sở', statToursLower: 'tour 360°',
      introBtn: 'Giới thiệu cảng', comingSoon: 'Tour 360° sắp ra mắt',
      hqTag: 'Trụ sở chính', hs: 'Quần đảo Hoàng Sa', ts: 'Quần đảo Trường Sa', vn: '(Việt Nam)', tourBadge: 'THAM QUAN THỰC TẾ ẢO'
    };
    const regionNames = isEn ? { bac: 'North', trung: 'Central', nam: 'South' } : { bac: 'Miền Bắc', trung: 'Miền Trung', nam: 'Miền Nam' };
    const hqp = TC.P(106.75, 10.79);
    const defaultDefs = [
      { id: 'hq', name: 'Trụ sở chính Tổng công ty Tân Cảng Sài Gòn', nameEn: 'Saigon Newport Corporation Headquarters', short: 'Trụ sở', region: 'nam', hq: true, x: hqp.x, y: hqp.y, ax: hqp.x - 46, ay: hqp.y - 92, side: 'e', img: IMG.main },
      { id: 'quevo', name: 'ICD Tân Cảng – Quế Võ', nameEn: 'Tan Cang – Que Vo ICD', short: 'Quế Võ', region: 'bac', x: geo.quevo.x, y: geo.quevo.y, ax: 266, ay: 96, side: 'e', img: IMG.yard },
      { id: 'haiphong', name: 'Cảng Container Quốc tế Tân Cảng – Hải Phòng (TC-HICT)', nameEn: 'Tan Cang – Hai Phong International Container Terminal (TC-HICT)', short: 'Hải Phòng', region: 'bac', x: geo.haiphong.x, y: geo.haiphong.y, ax: 306, ay: 172, side: 'e', img: IMG.cranes },
      { id: 'mientrung', name: 'Cảng Tân Cảng – Miền Trung', nameEn: 'Tan Cang – Mien Trung Terminal', short: 'Miền Trung', region: 'trung', x: geo.mientrung.x, y: geo.mientrung.y, ax: 408, ay: 510, side: 'e', img: IMG.yard },
      { id: 'camranh', name: 'Cảng Quốc tế Cam Ranh', nameEn: 'Cam Ranh International Port', short: 'Cam Ranh', region: 'trung', x: geo.camranh.x, y: geo.camranh.y, ax: 400, ay: 588, side: 'e', img: IMG.cranes },
      { id: 'catlai', name: 'Cảng Tân Cảng – Cát Lái', nameEn: 'Tan Cang – Cat Lai Terminal', short: 'Cát Lái', region: 'nam', x: geo.catlai.x, y: geo.catlai.y, ax: 305, ay: 652, side: 'e', tour: true, img: IMG.main },
      { id: 'tcit', name: 'Cảng Quốc tế Tân Cảng – Cái Mép (TCIT)', nameEn: 'Tan Cang – Cai Mep International Terminal (TCIT)', short: 'TCIT – Cái Mép', region: 'nam', x: geo.tcit.x, y: geo.tcit.y, ax: 318, ay: 726, side: 'e', tour: true, img: IMG.cranes },
      { id: 'caolanh', name: 'Cảng Tân Cảng – Cao Lãnh', nameEn: 'Tan Cang – Cao Lanh Terminal', short: 'Cao Lãnh', region: 'nam', x: geo.caolanh.x, y: geo.caolanh.y, ax: 135, ay: 772, side: 'e', img: IMG.yard }
    ];
    const defaultById = {};
    defaultDefs.forEach((d) => { defaultById[d.id] = d; });
    const __pcfg = (window.__TANCANG_CONFIG__ && window.__TANCANG_CONFIG__.ports) || {};
    const cfgKeys = Object.keys(__pcfg);
    const keyMap = { 'Vị trí': 'Location', 'Địa chỉ': 'Address', 'Diện tích': 'Area', 'Năng lực': 'Capacity', 'Liên hệ': 'Contact' };
    const buildFromCfg = (code, c) => {
      if (!c || c.active === false) return null;
      const def = defaultById[code] || null;
      let px0 = def ? def.x : null, py0 = def ? def.y : null;
      if (typeof c.lat === 'number' && typeof c.lng === 'number') {
        const pt = TC.P(c.lng, c.lat);
        px0 = pt.x; py0 = pt.y;
      }
      if (px0 == null || py0 == null) return null;
      const side = c.labelSide || (def ? def.side : 'e');
      const dx = (typeof c.labelDx === 'number') ? c.labelDx : (def ? (def.ax - def.x) : (side === 'w' ? -56 : 56));
      const dy = (typeof c.labelDy === 'number') ? c.labelDy : (def ? (def.ay - def.y) : -10);
      const viName = c.name || (def ? def.name : code);
      const hasEnRows = isEn && Array.isArray(c.rowsEn) && c.rowsEn.length > 0;
      const isPlaceholderRows = Array.isArray(c.rows) && c.rows.length > 0 && c.rows.every((r) => typeof r.v === 'string' && r.v.includes('do TCT cung cấp'));
      const rows = hasEnRows
        ? c.rowsEn
        : (isEn && isPlaceholderRows ? null : (Array.isArray(c.rows) ? (isEn ? c.rows.map((r) => ({ k: keyMap[r.k] || r.k, v: r.v })) : c.rows) : null));
      const facVi = Array.isArray(c.facilities) ? c.facilities.filter((f) => typeof f === 'string' && f.trim() !== '') : [];
      const facEn = Array.isArray(c.facilitiesEn) ? c.facilitiesEn.filter((f) => typeof f === 'string' && f.trim() !== '') : [];
      const facilities = isEn ? (facEn.length ? facEn : facVi) : facVi;
      return {
        id: code,
        name: isEn ? ((c.nameEn && c.nameEn.trim()) ? c.nameEn.trim() : ((def && def.nameEn) || viName)) : viName,
        short: (isEn && c.shortEn && c.shortEn.trim()) ? c.shortEn.trim() : (c.short || (def ? def.short : viName)),
        region: c.region || (def ? def.region : 'nam'),
        hq: typeof c.isHq === 'boolean' ? c.isHq : !!(def && def.hq),
        tour: typeof c.hasTour === 'boolean' ? c.hasTour : !!(def && def.tour),
        tourUrl: c.tourUrl || (def && def.tourUrl) || null,
        img: c.img || (def ? def.img : IMG.main),
        popupRows: rows,
        facilities: facilities,
        x: px0, y: py0, ax: px0 + dx, ay: py0 + dy, side: side,
        sortOrder: typeof c.sortOrder === 'number' ? c.sortOrder : 0
      };
    };
    const all = cfgKeys.length > 0
      ? cfgKeys.map((code) => buildFromCfg(code, __pcfg[code])).filter(Boolean)
      : defaultDefs.map((d) => Object.assign({}, d, { name: isEn ? (d.nameEn || d.name) : d.name }));
    const SP = {};
    all.forEach((p) => { SP[p.id] = [p.x, p.y]; });
    const cx0 = VX0 + VW0 / 2, cy0 = 405;
    const centerFor = (zz) => {
      if (zz >= 0.6 && zz < 1) return [cx0, cy0];
      if (zz < 0.6) { const u = Math.min(1, Math.log(0.6 / zz) / Math.log(0.6 / 0.04)); return [cx0 + (WC.x - cx0) * u, cy0 + (WC.y - cy0) * u]; }
      const t = Math.min(1, (zz - 1) / 3);
      let cx = cx0 + (235 - cx0) * t, cy = cy0 + (675 - cy0) * t;
      const q = zz > 1 ? SP[s.sel] : null; if (q) { const wq = Math.min(1, (zz - 1) / 1.5); cx += (q[0] - cx) * wq; cy += (q[1] + 150 / (SCL * zz) - cy) * wq; }
      return [cx, cy];
    };
    const viewFor = (zz) => {
      const c = centerFor(zz);
      const w = CW / (SCL * zz), h = CH / (SCL * zz);
      let x = c[0] + (s.panX || 0) - w / 2, y = c[1] + (s.panY || 0) - h / 2;
      x = Math.max(-1800, Math.min(2200 - w, x));
      y = Math.max(-900, Math.min(1760 - h, y));
      return [x, y, w, h];
    };
    const fmtVb = (a2) => a2.map((n) => Math.round(n * 10) / 10).join(' ');
    const [vx, vy, vw, vh] = viewFor(z);
    const introVals = [0, 1, 2, 3, 4, 5, 6, 7, 8].map((k) => fmtVb(viewFor(k === 8 ? z : 0.04 * Math.pow(25, k / 8)))).join(';');
    const vb = [vx, vy, vw, vh].map((n) => Math.round(n * 10) / 10).join(' ');
    const px = (v) => ((v - vx) / vw * 100) + '%', py = (v) => ((v - vy) / vh * 100) + '%';
    const spx = (v) => (v - vx) / vw * CW, spy = (v) => (v - vy) / vh * CH;

    const off = 1;
    const clusterMode = z < 0.45, showLabels = !clusterMode;
    all.forEach((p) => {
      if (p.hq) { p.mx = p.x + off * (-8) / (SCL * z); p.my = p.y + off * (-10) / (SCL * z); }
      else { p.mx = p.x; p.my = p.y; }
    });
    const nonHqPorts = all.filter((p) => !p.hq);
    const hqPorts = all.filter((p) => p.hq);
    const byId = {}; all.forEach((p) => { byId[p.id] = p; });
    all.forEach((p) => { p.lx = p.mx + (p.ax - p.x) / z; p.ly = p.my + (p.ay - p.y) / z; });
    const inView = (xx, yy) => { const a = spx(xx), b = spy(yy); return a > -16 && a < CW + 16 && b > -16 && b < CH + 16; };
    const visible = all.filter((p) => inView(p.mx, p.my));
    const hasExtra = (p) => !!(p && (p.tour || p.hq));
    const openTour = (p) => {
      if (!p) return false;
      const url = (p.tourUrl && p.tourUrl.trim()) ? p.tourUrl.trim() : '';
      if (!url) return false;
      const nowMs = Date.now();
      if (this._lastJump && (nowMs - this._lastJump) < 400) return true;
      this._lastJump = nowMs;
      if (/^https?:\/\//i.test(url)) {
        const w = window.open(url, '_blank', 'noopener,noreferrer');
        if (!w) window.location.href = url;
      } else {
        window.location.href = url;
      }
      return true;
    };
    const pick = (id) => () => {
      const p = byId[id];
      if (!p) return;
      if (openTour(p)) return;
      if (!hasExtra(p)) return;
      this.setState({ sel: s.sel === id ? '' : id, open: false });
    };

    const totalFacilitiesCount = nonHqPorts.reduce((sum, p) => sum + (Array.isArray(p.facilities) && p.facilities.length ? p.facilities.length : 1), 0);

    const pinsRaw = visible.map((p, i) => {
      const hasGlow = hasExtra(p);
      const on = p.id === s.sel && hasGlow;
      const size = p.hq ? 22 : (on ? 28 : 24);
      return { name: p.name, isHq: !!p.hq, isTct: !p.hq, pick: pick(p.id),
        btnStyle: 'position:absolute;width:40px;height:40px;padding:0;border:0;background:transparent;display:flex;align-items:center;justify-content:center;transform:translate(-50%,-50%);cursor:' + (hasGlow ? 'pointer' : 'default') + ';left:' + px(p.mx) + ';top:' + py(p.my) + ';z-index:' + (on ? 7 : (hasGlow ? 6 : 4)) + ';',
        ringStyle: hasGlow
          ? ('position:absolute;width:' + (p.hq ? 28 : 30) + 'px;height:' + (p.hq ? 28 : 30) + 'px;border-radius:50%;background:radial-gradient(circle, rgba(56,189,248,0.95) 0%, rgba(124,197,228,0.55) 55%, rgba(56,189,248,0) 100%);box-shadow:0 0 14px 5px rgba(56,189,248,0.65);animation:' + (on ? 'tcPulse 2s' : 'tcGlow 2.4s') + ' ease-out infinite;animation-delay:' + ((i * 0.37) % 2.4).toFixed(2) + 's;pointer-events:none;')
          : 'display:none;',
        dotStyle: 'position:relative;display:flex;align-items:center;justify-content:center;pointer-events:none;width:' + size + 'px;height:' + size + 'px;border-radius:50%;' + (p.hq ? 'background:#E31A22;border:2px solid #FFFFFF;' : 'background:transparent;border:0;') + 'box-sizing:border-box;overflow:hidden;box-shadow:' + (hasGlow ? '0 0 14px 3px rgba(56,189,248,0.75),0 2px 6px rgba(0,27,54,0.5)' : '0 2px 6px rgba(0,27,54,0.45)') + ';' };
    });
    const clusterAnchor = byId.catlai || all[0] || geo.catlai;
    const clusterCount = String(totalFacilitiesCount);
    const pins = clusterMode ? [{ name: 'Hệ thống cảng Tân Cảng – ' + clusterCount.padStart(2, '0') + ' cơ sở', isHq: false, isTct: false, count: clusterCount, pick: () => this.setState({ z: 1 }),
      btnStyle: 'position:absolute;width:44px;height:44px;padding:0;border:0;background:transparent;display:flex;align-items:center;justify-content:center;transform:translate(-50%,-50%);left:' + px(clusterAnchor.x) + ';top:' + py(clusterAnchor.y) + ';z-index:6;',
      ringStyle: 'position:absolute;width:28px;height:28px;border-radius:50%;background:#E31A22;animation:tcGlow 2.6s ease-out infinite;pointer-events:none;',
      dotStyle: 'position:relative;display:block;width:28px;height:28px;border-radius:50%;background:#E31A22;border:2.5px solid #FFFFFF;box-shadow:0 0 14px 3px rgba(255,255,255,0.35),0 2px 6px rgba(0,27,54,0.5);' }] : pinsRaw;
    const labels = !showLabels ? [] : visible.map((p) => {
      const hasGlow = hasExtra(p);
      const on = p.id === s.sel && hasGlow;
      const items = Array.isArray(p.facilities) && p.facilities.length > 1 ? p.facilities : [];
      const isMulti = items.length > 1;
      const basePos = 'position:absolute;left:' + px(p.lx) + ';top:' + py(p.ly) + ';transform:translate(' + (p.side === 'w' ? '-100%' : '0') + ',-50%);box-sizing:border-box;display:flex;align-items:center;white-space:nowrap;font-weight:700;cursor:' + (hasGlow ? 'pointer' : 'default') + ';z-index:' + (on ? 6 : 5) + ';border:1.5px solid ' + (on ? '#FFFFFF' : (hasGlow ? 'rgba(56,189,248,0.9)' : 'rgba(255,255,255,0.7)')) + ';background:' + (on ? '#FFFFFF' : 'rgba(0,50,102,0.86)') + ';color:' + (on ? '#00529C' : '#FFFFFF') + ';' + (on ? 'box-shadow:0 4px 14px rgba(0,27,54,0.45);' : (hasGlow ? 'box-shadow:0 0 10px rgba(56,189,248,0.35);' : ''));
      const boxShape = isMulti
        ? 'padding:5px 9px;border-radius:9px;font-size:10.5px;'
        : 'height:30px;padding:0 10px;border-radius:999px;font-size:11.5px;';
      return {
        text: p.name, hasTour: !!p.tour, isHq: !!p.hq, isMulti, isSingle: !isMulti, items,
        pick: pick(p.id),
        dotStyle: 'display:inline-block;width:7px;height:7px;border-radius:50%;background:#E31A22;margin-right:6px;',
        itemDotStyle: 'display:inline-block;flex:none;width:4.5px;height:4.5px;border-radius:50%;background:' + (on ? '#00529C' : (hasGlow ? '#38BDF8' : '#7CC5E4')) + ';',
        style: basePos + boxShape
      };
    });
    const lines = (!showLabels || s.intro) ? [] : visible.map((p) => ({ x1: p.mx, y1: p.my, x2: p.lx, y2: p.ly, stroke: (p.id === s.sel && hasExtra(p)) ? '#FFFFFF' : 'rgba(255,255,255,0.55)' }));
    if (off && showLabels && !s.intro) {
      hqPorts.forEach((h) => { lines.push({ x1: h.x, y1: h.y, x2: h.mx, y2: h.my, stroke: 'rgba(255,255,255,0.8)' }); });
    }

    let card = { show: false };
    if (s.sel && hasExtra(byId[s.sel]) && !clusterMode) {
      const p = byId[s.sel];
      const rows = (Array.isArray(p.popupRows) && p.popupRows.length)
        ? p.popupRows
        : (p.hq
          ? (isEn ? [{ k: 'Address', v: '[HQ Address – provided by SNP]' }, { k: 'Contact', v: '[Phone, email – provided by SNP]' }] : [{ k: 'Địa chỉ', v: '[Địa chỉ trụ sở – do TCT cung cấp]' }, { k: 'Liên hệ', v: '[Điện thoại, email – do TCT cung cấp]' }])
          : (isEn ? [{ k: 'Location', v: '[Port Address – provided by SNP]' }, { k: 'Area', v: '[… ha – provided by SNP]' }, { k: 'Capacity', v: '[… TEU/year – provided by SNP]' }] : [{ k: 'Vị trí', v: '[Địa chỉ cảng – do TCT cung cấp]' }, { k: 'Diện tích', v: '[… ha – do TCT cung cấp]' }, { k: 'Năng lực', v: '[… TEU/năm – do TCT cung cấp]' }]));
      const cardName = (p.id === 'tcit' && /cụm cảng|cluster/i.test(p.name || ''))
        ? (isEn ? 'Tan Cang - Cai Mep International Terminal (TCIT)' : 'Cảng Quốc tế Tân Cảng - Cái Mép (TCIT)')
        : p.name;
      card = { show: true, img: p.img, name: cardName, tag: p.hq ? t.hqTag : (regionNames[p.region] || p.region), rows, hasTour: !!p.tour, noTour: !p.tour, tourUrl: p.tourUrl || '#', tourTarget: p.tourUrl ? '_blank' : '_self',
        style: 'position:absolute;left:12px;right:12px;bottom:76px;z-index:10;box-sizing:border-box;background:#FFFFFF;color:#12304D;border-radius:18px;box-shadow:0 18px 48px rgba(0,16,38,0.5);' };
    }
    const texts = [];
    const tstyle = (x, y, extra) => 'position:absolute;left:' + px(x) + ';top:' + py(y) + ';z-index:3;pointer-events:none;white-space:nowrap;line-height:1.25;' + extra;
    if (z >= 0.8 && z <= 2.2) {
      texts.push({ t1: t.hs, t2: t.vn, style: tstyle(447.7, 423, 'color:#FFFFFF;font-size:11px;font-weight:700;text-shadow:0 1px 3px rgba(0,27,54,0.5);') });
      texts.push({ t1: t.ts, t2: t.vn, style: tstyle(485.2, 806, 'color:#FFFFFF;font-size:11px;font-weight:700;text-shadow:0 1px 3px rgba(0,27,54,0.5);') });
    }
    const arcs = [], arcLabels = [];
    const zok = z >= 0.8 && z <= 1.8;
    const orderedMobile = hqPorts.concat(nonHqPorts);
    const list = [];
    orderedMobile.forEach((p) => {
      const facs = Array.isArray(p.facilities) && p.facilities.length ? p.facilities : [p.name];
      facs.forEach((fname, idx) => {
        const hasTour = !!p.tour && idx === 0;
        const on = p.id === s.sel && hasTour;
        list.push({ name: fname, hasTour, pick: pick(p.id),
          rowStyle: 'width:100%;min-height:48px;box-sizing:border-box;display:flex;align-items:center;justify-content:space-between;gap:10px;padding:8px 12px;border-radius:12px;border:1.5px solid ' + (on ? '#00529C' : '#D6E2EE') + ';background:' + (on ? '#E8F4FB' : '#FFFFFF') + ';color:#12304D;' });
      });
    });

    const now = new Date();
    const doy = Math.floor((Date.UTC(now.getUTCFullYear(), now.getUTCMonth(), now.getUTCDate()) - Date.UTC(now.getUTCFullYear(), 0, 0)) / 86400000);
    const nowMin = ((now.getUTCHours() + 7) % 24) * 60 + now.getUTCMinutes();
    const nt = TC.nightInfo(nowMin, doy);
    const nightv = { x1: nt.x1, y1: nt.y1, x2: nt.x2, y2: nt.y2, stops: nt.stops };
    const EXT = {};
    const mk = (r) => ({ d: TC.smooth(r.pts.map((p) => TC.P(p[0], p[1]))) });
    const showRoute = (r) => (s.sel === 'catlai' || s.sel === 'tcit') ? r.origin === s.sel : (z < 1 ? true : !!r.summary);
    const activeRoutes = TC.ROUTES.filter(showRoute);
    const rdom = activeRoutes.filter((r) => r.kind === 'dom'), rint = activeRoutes.filter((r) => r.kind === 'intl');
    const routesDom = []; const routesIntl = s.routes ? rint.map(mk) : [];
    const ships = (s.routes && z <= 1.6) ? activeRoutes.filter((r) => r.ship && r.kind === 'intl').map((r) => ({ d: mk(r).d, dur: Math.round(r.ship * 1.5) + 's', stroke: '#B8A800' })) : [];
    const routeLabels = (s.routes && z <= 1.2) ? rint.filter((r) => r.label).map((r) => { const e = TC.P(r.pts[r.pts.length - 1][0], r.pts[r.pts.length - 1][1]); return { px: TC.r1(e.x), py: TC.r1(e.y), x: Math.min(TC.r1(e.x + r.label.dx), 684), y: TC.r1(e.y + r.label.dy), text: r.label.text, anchor: r.label.anchor, color: '#FFF200' }; }) : [];
    const mkInfra = (type) => TC.INFRA.filter((it) => it.type === type).map((it) => { const p = TC.P(it.ll[0], it.ll[1]); return { x: TC.r1(p.x), y: TC.r1(p.y) }; });
    const airs = (s.infra && zok) ? mkInfra('air') : [], cities = (s.infra && zok) ? mkInfra('city') : [];
    const chipDefs = [
      { key: 'dn', label: 'Ngày và đêm', icon: 'M21 12.8A9 9 0 1111.2 3a7 7 0 009.8 9.8z' },
      { key: 'routes', label: 'Tuyến quốc tế', icon: 'M2 12c2.5-3 5-3 7.5 0s5 3 7.5 0 3-2 5-1' },
      { key: 'infra', label: 'Hạ tầng: sân bay, thành phố', icon: 'M21 16v-2l-8-5V3.5a1.5 1.5 0 00-3 0V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5z' }
    ];
    const chips = chipDefs.map((c) => {
      const on = !!s[c.key];
      return { label: c.label, icon: c.icon, on, ic: on ? '#00529C' : '#FFFFFF', pick: () => this.setState({ [c.key]: !s[c.key] }),
        style: 'width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;padding:0;border:1px solid ' + (on ? '#FFFFFF' : 'rgba(255,255,255,0.45)') + ';background:' + (on ? '#FFFFFF' : 'rgba(0,30,64,0.7)') + ';' };
    });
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
      const cNew = centerFor(nextZ), nVw = CW / (SCL * nextZ), nVh = CH / (SCL * nextZ);
      this.setState({ z: nextZ, panX: wx - rx * nVw + nVw / 2 - cNew[0], panY: wy - ry * nVh + nVh / 2 - cNew[1] });
    };
    const onPanStart = (e) => {
      if (e.button !== undefined && e.button !== 0) return;
      if (e.target && e.target.closest && e.target.closest('button, a, input, aside, section#ds-co-so')) return;
      const sx = e.clientX, sy = e.clientY, px0 = s.panX || 0, py0 = s.panY || 0, scale = SCL * z;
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
      pins, labels, lines, card, texts, arcs, arcLabels, ir: Math.round(2.2 / (SCL * z) * 100) / 100,
      zinDis, zoutDis,
      zinStyle: 'width:44px;height:44px;border:0;background:transparent;display:flex;align-items:center;justify-content:center;padding:0;' + (zinDis ? 'opacity:0.35;' : ''),
      zoutStyle: 'width:44px;height:44px;border:0;border-top:1px solid rgba(255,255,255,0.25);background:transparent;display:flex;align-items:center;justify-content:center;padding:0;' + (zoutDis ? 'opacity:0.35;' : ''),
      onWheel, closeCard: () => this.setState({ sel: '' }), list, count: String(totalFacilitiesCount).padStart(2, '0'), tours: String(nonHqPorts.filter((p) => p.tour).length).padStart(2, '0'),
      night: nightv, nightStyle: s.dn ? '' : 'display:none;', routesDom, routesIntl, ships, routeLabels, airs, cities, chips,
      chipsStyle: s.open ? 'display:none;' : 'position:absolute;right:10px;top:84px;z-index:7;display:flex;flex-direction:column;gap:8px;',
      lyrOpen: s.lyr, toggleLayers: () => this.setState({ lyr: !s.lyr }), lyrIc: s.lyr ? '#00529C' : '#FFFFFF',
      lyrBtnStyle: 'width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;padding:0;border:1px solid ' + (s.lyr ? '#FFFFFF' : 'rgba(255,255,255,0.45)') + ';background:' + (s.lyr ? '#FFFFFF' : 'rgba(0,30,64,0.7)') + ';',
      langOpen: s.langOpen, toggleLang: () => this.setState({ langOpen: !s.langOpen }),
      t, isEn, isVi, langCode: isEn ? 'EN' : 'VI',
      setLangVi: () => { try { localStorage.setItem('tc_lang', 'vi'); } catch (e) {} this.setState({ lang: 'vi', langOpen: false }); },
      setLangEn: () => { try { localStorage.setItem('tc_lang', 'en'); } catch (e) {} this.setState({ lang: 'en', langOpen: false }); },
      langViStyle: 'width:100%;height:44px;display:flex;align-items:center;justify-content:space-between;padding:0 12px;border:0;border-radius:10px;background:' + (isVi ? '#E8F4FB' : '#FFFFFF') + ';color:' + (isVi ? '#00529C' : '#12304D') + ';font-size:14px;font-weight:' + (isVi ? '800' : '600') + ';',
      langEnStyle: 'width:100%;height:44px;display:flex;align-items:center;justify-content:space-between;padding:0 12px;border:0;border-radius:10px;background:' + (isEn ? '#E8F4FB' : '#FFFFFF') + ';color:' + (isEn ? '#00529C' : '#12304D') + ';font-size:14px;font-weight:' + (isEn ? '800' : '600') + ';',
      zoomStyle: (s.open ? 'display:none;' : 'position:absolute;right:10px;bottom:' + (s.sel ? 332 : 76) + 'px;z-index:7;display:flex;flex-direction:column;border-radius:14px;overflow:hidden;border:1px solid rgba(255,255,255,0.35);background:rgba(0,30,64,0.7);-webkit-backdrop-filter:blur(10px);backdrop-filter:blur(10px);'),
      zoomIn: () => this.setState({ z: levels.find((l) => l > z + 0.05) || 4 }), zoomOut: () => this.setState({ z: levels.slice().reverse().find((l) => l < z - 0.05) || 0.2 }), zoomHome: () => this.setState({ z: 1, panX: 0, panY: 0 }),
      open: s.open, toggleSheet: () => this.setState({ open: !s.open }),
      handleStyle: 'position:absolute;left:50%;bottom:16px;transform:translateX(-50%);z-index:8;height:48px;padding:0 22px;border-radius:999px;border:1px solid rgba(255,255,255,0.45);background:rgba(0,30,64,0.78);-webkit-backdrop-filter:blur(12px);backdrop-filter:blur(12px);color:#FFFFFF;display:' + (s.open ? 'none' : 'flex') + ';align-items:center;gap:10px;white-space:nowrap;',
      chevStyle: ''
    };
  }
}
  window.TC_COMPONENTS.m = Component;
})();
