// Runtime DCLogic + shared TC projection, routes, infrastructure & day/night calculation
(function(){
  class DCLogic{constructor(p){this.props=p||{};this.state={};}
    setState(p){this.state=Object.assign({},this.state,typeof p==='function'?p(this.state):p);this.__r&&this.__r();}
    forceUpdate(){this.__r&&this.__r();}}
  window.DCLogic=DCLogic;
  function ev(e,s){try{return new Function('scope','with(scope){ return ('+e+'); }')(s);}catch(x){return undefined;}}
  function interp(str,s){const m=str.match(/^\s*\{\{([\s\S]*)\}\}\s*$/);if(m)return ev(m[1],s);return str.replace(/\{\{([\s\S]*?)\}\}/g,(a,e)=>{const v=ev(e,s);return v==null?'':v;});}
  function expand(n,s,out){
    if(n.nodeType===3){out.appendChild(document.createTextNode(interp(n.textContent,s)));return;}
    if(n.nodeType!==1)return;
    const t=n.tagName.toLowerCase();
    if(t==='helmet'){n.childNodes.forEach(c=>{if(c.nodeType===1){const k=c.cloneNode(true);k.setAttribute('data-h','1');document.head.appendChild(k);}});return;}
    if(t==='sc-for'){const l=interp(n.getAttribute('list'),s)||[];const as=n.getAttribute('as')||'item';l.forEach((it,i)=>{const q=Object.create(s);q[as]=it;q.index=i;n.childNodes.forEach(c=>expand(c,q,out));});return;}
    if(t==='sc-if'){const v=interp(n.getAttribute('value'),s);if(v){n.childNodes.forEach(c=>expand(c,s,out));}return;}
    const el=n.namespaceURI&&n.namespaceURI!=='http://www.w3.org/1999/xhtml'?document.createElementNS(n.namespaceURI,n.tagName):document.createElement(t);
    for(const a of Array.from(n.attributes)){const k=a.name,v=a.value;
      if(k.startsWith('hint-placeholder'))continue;
      if(/^on/i.test(k)&&v.includes('{{')){const f=interp(v,s);if(typeof f==='function')el[k.toLowerCase()]=f;continue;}
      if(v.includes('{{')){const r=interp(v,s);if(r===false||r==null)continue;el.setAttribute(k,r===true?'':String(r));}else el.setAttribute(k,v);}
    n.childNodes.forEach(c=>expand(c,s,el));out.appendChild(el);}
  let cur=null,comp=null;
  const size=()=>({w:document.documentElement.clientWidth||innerWidth,h:document.documentElement.clientHeight||innerHeight});
  function mount(v){
    if(comp&&comp._t)clearTimeout(comp._t);
    document.querySelectorAll('[data-h]').forEach(n=>n.remove());
    const host=document.getElementById('app');
    const tpl=document.getElementById('tpl-'+v).content,sc=document.getElementById('sc-'+v);
    const Comp=(window.TC_COMPONENTS&&window.TC_COMPONENTS[v])||new Function(sc.textContent+'; return Component;')();
    comp=new Comp({}); const z=size(); comp.state.vw=z.w; comp.state.vh=z.h;
    const render=()=>{const vals=comp.renderVals();const f=document.createDocumentFragment();tpl.childNodes.forEach(c=>expand(c,vals,f));host.replaceChildren(f);};
    comp.__r=render; cur=v; render(); if(comp.componentDidMount)comp.componentDidMount();
  }
  const pick=()=>{const z=size();return (z.w>=1024||(z.w>=700&&z.w>z.h))?'pc':'m';};
  addEventListener('DOMContentLoaded',()=>{mount(pick());});
  let rt;addEventListener('resize',()=>{clearTimeout(rt);rt=setTimeout(()=>{const v=pick();if(v!==cur)mount(v);else{const z=size();if(comp.state.vw!==z.w||comp.state.vh!==z.h)comp.setState({vw:z.w,vh:z.h});}},150);});
})();

var TC = (function () {
  var K = 2798.505799767532, TX = -4980.534652545542, TY = 1202.755722726097, RAD = Math.PI / 180;
  function P(lon, lat) { return { x: TX + K * lon * RAD, y: TY - K * Math.log(Math.tan(Math.PI / 4 + lat * RAD / 2)) }; }
  function r1(n) { return Math.round(n * 10) / 10; }
  function smooth(pts) {
    var d = 'M' + r1(pts[0].x) + ' ' + r1(pts[0].y);
    for (var i = 0; i < pts.length - 1; i++) {
      var p0 = pts[i - 1] || pts[i], p1 = pts[i], p2 = pts[i + 1], p3 = pts[i + 2] || p2;
      d += ' C' + r1(p1.x + (p2.x - p0.x) / 6) + ' ' + r1(p1.y + (p2.y - p0.y) / 6) + ' ' + r1(p2.x - (p3.x - p1.x) / 6) + ' ' + r1(p2.y - (p3.y - p1.y) / 6) + ' ' + r1(p2.x) + ' ' + r1(p2.y);
    }
    return d;
  }
  // Tọa độ [kinh độ, vĩ độ] mang tính minh hoạ cho concept; dữ liệu thật sẽ nạp từ CMS/GIS
  var PORTS_LL = { quevo: [106.15, 21.14], haiphong: [106.85, 20.80], mientrung: [109.25, 13.80], camranh: [109.22, 11.95], catlai: [106.78, 10.77], tcit: [107.03, 10.52], caolanh: [105.63, 10.46] };
  var ROUTES = [
    // Tuyến Nội Á từ Tân Cảng - Cát Lái (14 tuyến)
    { id: 'cl_jp', origin: 'catlai', kind: 'dom', summary: true, ship: 34, label: { text: 'Japan (25)', dx: -10, dy: -10, anchor: 'end' }, pts: [[106.78, 10.77], [109.5, 13.0], [113.5, 17.0], [118.0, 22.5], [123.5, 27.5], [130.0, 32.0]] },
    { id: 'cl_kr', origin: 'catlai', kind: 'dom', ship: 32, label: { text: 'Korea (25)', dx: -10, dy: -10, anchor: 'end' }, pts: [[106.78, 10.77], [109.8, 13.6], [114.2, 18.2], [119.5, 24.5], [124.0, 31.0], [127.0, 35.0]] },
    { id: 'cl_cn', origin: 'catlai', kind: 'dom', summary: true, ship: 28, label: { text: 'China (54)', dx: -10, dy: -10, anchor: 'end' }, pts: [[106.78, 10.77], [109.4, 14.0], [113.2, 19.0], [117.5, 24.5], [121.5, 31.0]] },
    { id: 'cl_tw', origin: 'catlai', kind: 'dom', label: { text: 'Taiwan (35)', dx: 10, dy: 4, anchor: 'start' }, pts: [[106.78, 10.77], [109.6, 13.5], [114.0, 17.5], [118.0, 21.0], [120.5, 23.5]] },
    { id: 'cl_hk', origin: 'catlai', kind: 'dom', label: { text: 'Hong Kong (35)', dx: -10, dy: -10, anchor: 'end' }, pts: [[106.78, 10.77], [109.0, 13.8], [111.5, 17.8], [114.1, 22.2]] },
    { id: 'cl_ph', origin: 'catlai', kind: 'dom', label: { text: 'Philippines (10)', dx: 10, dy: 4, anchor: 'start' }, pts: [[106.78, 10.77], [110.5, 11.8], [115.5, 13.2], [120.5, 14.5]] },
    { id: 'cl_id', origin: 'catlai', kind: 'dom', ship: 26, label: { text: 'Indonesia (14)', dx: 10, dy: 4, anchor: 'start' }, pts: [[106.78, 10.77], [107.2, 6.0], [107.3, 1.5], [107.0, -3.5], [106.8, -6.1]] },
    { id: 'cl_sg', origin: 'catlai', kind: 'dom', summary: true, ship: 22, label: { text: 'Singapore (26)', dx: 10, dy: 4, anchor: 'start' }, pts: [[106.78, 10.77], [106.1, 7.2], [104.8, 3.8], [103.85, 1.3]] },
    { id: 'cl_my', origin: 'catlai', kind: 'dom', label: { text: 'Malaysia (24)', dx: -10, dy: 4, anchor: 'end' }, pts: [[106.78, 10.77], [105.6, 7.5], [103.5, 4.5], [101.4, 3.0]] },
    { id: 'cl_th', origin: 'catlai', kind: 'dom', label: { text: 'Thailand (32)', dx: -10, dy: -10, anchor: 'end' }, pts: [[106.78, 10.77], [104.2, 8.6], [101.5, 10.8], [100.5, 13.5]] },
    { id: 'cl_kh', origin: 'catlai', kind: 'dom', label: { text: 'Cambodia (10)', dx: -10, dy: -10, anchor: 'end' }, pts: [[106.78, 10.77], [105.1, 9.4], [103.5, 10.6]] },
    { id: 'cl_mm', origin: 'catlai', kind: 'dom', label: { text: 'Myanmar (3)', dx: -10, dy: -10, anchor: 'end' }, pts: [[106.78, 10.77], [103.2, 5.5], [99.0, 6.0], [96.5, 11.5], [96.1, 16.7]] },
    { id: 'cl_in', origin: 'catlai', kind: 'dom', summary: true, ship: 30, label: { text: 'India (12)', dx: -10, dy: -10, anchor: 'end' }, pts: [[106.78, 10.77], [103.8, 1.2], [97.0, 4.5], [88.0, 9.0], [80.3, 13.1]] },
    { id: 'cl_me', origin: 'catlai', kind: 'dom', label: { text: 'Middle East (4)', dx: -10, dy: -10, anchor: 'end' }, pts: [[106.78, 10.77], [103.8, 1.2], [94.0, 5.0], [80.0, 7.0], [66.0, 14.0], [55.3, 25.2]] },
    // Tuyến Quốc tế từ TCIT (5 tuyến)
    { id: 'tc_use', origin: 'tcit', kind: 'intl', summary: true, ship: 36, label: { text: 'US East Coast (12)', dx: 10, dy: 4, anchor: 'start' }, pts: [[107.03, 10.52], [109.0, 11.5], [116.0, 15.0], [126.0, 20.0], [136.0, 24.0]] },
    { id: 'tc_usw', origin: 'tcit', kind: 'intl', summary: true, ship: 34, label: { text: 'US West Coast (16)', dx: 10, dy: 4, anchor: 'start' }, pts: [[107.03, 10.52], [110.5, 13.5], [118.0, 19.5], [128.0, 26.5], [136.0, 32.0]] },
    { id: 'tc_eu', origin: 'tcit', kind: 'intl', summary: true, ship: 38, label: { text: 'Europe (9)', dx: -10, dy: -10, anchor: 'end' }, pts: [[107.03, 10.52], [104.2, 2.0], [95.0, 5.5], [80.0, 6.0], [64.0, 11.0], [50.0, 12.5], [40.0, 20.0]] },
    { id: 'tc_au', origin: 'tcit', kind: 'intl', ship: 32, label: { text: 'Australia (3)', dx: 10, dy: 4, anchor: 'start' }, pts: [[107.03, 10.52], [111.0, 4.0], [116.0, -3.0], [122.0, -10.0], [130.0, -14.0]] },
    { id: 'tc_ca', origin: 'tcit', kind: 'intl', label: { text: 'Canada (6)', dx: 10, dy: -10, anchor: 'start' }, pts: [[107.03, 10.52], [111.5, 15.0], [120.0, 23.0], [130.0, 32.0], [136.0, 38.0]] }
  ];
  var INFRA = [
    { id: 'a1', type: 'air', name: 'Nội Bài', ll: [105.807, 21.221], side: 'w', dy: -10 },
    { id: 'a2', type: 'air', name: 'Sân bay Đà Nẵng', ll: [108.199, 16.044], side: 'w', dy: 18 },
    { id: 'a3', type: 'air', name: 'Tân Sơn Nhất', ll: [106.652, 10.819], side: 'w', dy: -20 },
    { id: 'a4', type: 'air', name: 'Phú Quốc', ll: [103.99, 10.17], side: 'w', dy: 0 },
    { id: 'p1', type: 'port', name: 'Nghi Sơn', ll: [105.78, 19.35], side: 'e' },
    { id: 'p2', type: 'port', name: 'Tiên Sa (Đà Nẵng)', ll: [108.22, 16.12], side: 'e', dy: -2 },
    { id: 'p3', type: 'port', name: 'Dung Quất', ll: [108.8, 15.4], side: 'e' },
    { id: 'p4', type: 'port', name: 'Vân Phong', ll: [109.3, 12.6], side: 'e' },
    { id: 'c1', type: 'city', name: 'Hà Nội', ll: [105.85, 21.03], side: 'w', dy: 8 },
    { id: 'c2', type: 'city', name: 'Vinh', ll: [105.68, 18.68], side: 'w' },
    { id: 'c3', type: 'city', name: 'Huế', ll: [107.6, 16.46], side: 'w' },
    { id: 'c4', type: 'city', name: 'Đà Nẵng', ll: [108.2, 16.05], side: 'w', dy: 2 },
    { id: 'c5', type: 'city', name: 'Nha Trang', ll: [109.2, 12.24], side: 'w' },
    { id: 'c6', type: 'city', name: 'TP. Hồ Chí Minh', ll: [106.7, 10.78], side: 'w', dy: 6 },
    { id: 'c7', type: 'city', name: 'Cần Thơ', ll: [105.78, 10.03], side: 'w', dy: 12 }
  ];
  function sunElev(lon, lat, utcH, decl) {
    var H = (lon + 15 * (utcH - 12)) * RAD, f = lat * RAD, d = decl * RAD;
    return Math.asin(Math.sin(f) * Math.sin(d) + Math.cos(f) * Math.cos(d) * Math.cos(H)) / RAD;
  }
  function nightInfo(minVN, doy) {
    var decl = 23.44 * Math.sin(2 * Math.PI * (284 + doy) / 365);
    var utcH = minVN / 60 - 7;
    var lon0 = 109.75, lat0 = 15.4;
    var e0 = sunElev(lon0, lat0, utcH, decl);
    var gx = (sunElev(lon0 + 1, lat0, utcH, decl) - e0) / (K * RAD);
    var gy = -(sunElev(lon0, lat0 + 1, utcH, decl) - e0) / (K * RAD / Math.cos(lat0 * RAD));
    var gm = Math.sqrt(gx * gx + gy * gy) || 1e-6, ux = gx / gm, uy = gy / gm, L = 700, cx = 380, cy = 430;
    var th = [[-14, 0.60], [-7, 0.47], [-2, 0.24], [1.5, 0]];
    var stops = th.map(function (t) { var o = ((t[0] - e0) / gm + L) / (2 * L); o = Math.max(0, Math.min(1, o)); return { o: String(Math.round(o * 1000) / 1000), op: String(t[1]) }; });
    var h = Math.floor(minVN / 60), m = minVN % 60;
    var phase = e0 > 1.5 ? 'day' : (e0 > -6 ? (minVN < 720 ? 'dawn' : 'dusk') : 'night');
    return { x1: r1(cx - ux * L), y1: r1(cy - uy * L), x2: r1(cx + ux * L), y2: r1(cy + uy * L), stops: stops, e0: e0, phase: phase, time: (h < 10 ? '0' : '') + h + ':' + (m < 10 ? '0' : '') + m };
  }
  function km(a, b) {
    var dLat = (b[1] - a[1]) * RAD, dLon = (b[0] - a[0]) * RAD;
    var s = Math.sin(dLat / 2) * Math.sin(dLat / 2) + Math.cos(a[1] * RAD) * Math.cos(b[1] * RAD) * Math.sin(dLon / 2) * Math.sin(dLon / 2);
    return 6371 * 2 * Math.atan2(Math.sqrt(s), Math.sqrt(1 - s));
  }
  function nearest(ll, type) {
    var best = null;
    INFRA.forEach(function (it) { if (it.type !== type) return; var d = km(ll, it.ll); if (!best || d < best.d) best = { name: it.name, d: d }; });
    return best;
  }
  return { P: P, smooth: smooth, ROUTES: ROUTES, INFRA: INFRA, PORTS_LL: PORTS_LL, nightInfo: nightInfo, nearest: nearest, r1: r1 };
})();
