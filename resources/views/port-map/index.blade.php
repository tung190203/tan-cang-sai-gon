<!doctype html>
<html lang="vi"><head><meta charset="utf-8"><title>Tân Cảng Sài Gòn – Bản đồ hệ thống cảng</title>
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<link rel="stylesheet" href="/assets/port-map/map.css?v=20261204">
<script defer src="/assets/port-map/map-core.js?v=20261204"></script>
<script defer src="/assets/port-map/map-pc.js?v=20261204"></script>
<script defer src="/assets/port-map/map-mobile.js?v=20261204"></script>
<script>window.__TANCANG_CONFIG__=@json($portMapConfig ?? [], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);</script>
</head>
<body>
@verbatim
<div id="stage"><div id="app"></div></div>
<template id="tpl-pc">
<div class="tc-root tc-root--pc">

  <!-- BẢN ĐỒ NỀN PHỦ KÍN -->
  <div onWheel="{{onWheel}}" onPointerDown="{{onPanStart}}" style="{{mapWrapStyle}}">
    <svg class="tc-svg-full" viewBox="{{vb}}" preserveAspectRatio="xMidYMid slice" role="img" aria-label="Bản đồ thế giới và vị trí các cảng của Tân Cảng Sài Gòn"><sc-if value="{{intro}}" hint-placeholder-val="{{false}}"><animate attributeName="viewBox" dur="2s" fill="freeze" calcMode="linear" keyTimes="0;0.10;0.21;0.33;0.46;0.60;0.74;0.88;1" values="{{introVals}}"></animate></sc-if><defs><linearGradient id="vnFill" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#FFFFFF"></stop><stop offset="1" stop-color="#D3E6F4"></stop></linearGradient><filter id="vnShadow" x="-20%" y="-20%" width="140%" height="140%"><feDropShadow dx="0" dy="8" stdDeviation="9" flood-color="#001B36" flood-opacity="0.45"></feDropShadow></filter></defs><use href="#tc-grid"></use><use href="#wd"></use><use href="#wd" transform="translate(17583.5 0)"></use><use href="#wd" transform="translate(-17583.5 0)"></use><use href="#tc-vn" fill="url(#vnFill)" stroke="#7CC5E4" stroke-width="1.4" stroke-linejoin="round" vector-effect="non-scaling-stroke" filter="url(#vnShadow)"></use><ellipse cx="487.5" cy="390.6" rx="49.8" ry="33.3" fill="none" stroke="#FFFFFF" stroke-opacity="0.55" stroke-width="1.2" stroke-dasharray="5 5" vector-effect="non-scaling-stroke"></ellipse>
<ellipse cx="565.6" cy="721.7" rx="108.4" ry="82.4" fill="none" stroke="#FFFFFF" stroke-opacity="0.55" stroke-width="1.2" stroke-dasharray="5 5" vector-effect="non-scaling-stroke"></ellipse>
<g fill="#FFFFFF" stroke="#7CC5E4" stroke-width="1.2"><circle vector-effect="non-scaling-stroke" cx="465.5" cy="382.9" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="485" cy="375.3" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="504.6" cy="385.5" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="475.2" cy="398.2" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="494.8" cy="405.8" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="519.2" cy="400.7" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="455.7" cy="390.6" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="485" cy="776.2" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="519.2" cy="751.5" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="548.5" cy="716.8" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="582.7" cy="701.9" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="602.2" cy="692" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="612" cy="721.7" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="577.8" cy="766.3" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="533.9" cy="786.1" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="597.4" cy="771.2" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="636.4" cy="706.9" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="475.2" cy="721.7" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="563.2" cy="662.1" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="616.9" cy="657.2" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="656" cy="761.3" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="499.7" cy="687" r="{{ir}}"></circle></g>
</svg>
    <svg class="tc-svg-overlay" viewBox="{{vb}}" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
        <sc-if value="{{intro}}" hint-placeholder-val="{{false}}"><animate attributeName="viewBox" dur="2s" fill="freeze" calcMode="linear" keyTimes="0;0.10;0.21;0.33;0.46;0.60;0.74;0.88;1" values="{{introVals}}"></animate></sc-if><defs>
          <linearGradient id="nightGrad" gradientUnits="userSpaceOnUse" x1="{{night.x1}}" y1="{{night.y1}}" x2="{{night.x2}}" y2="{{night.y2}}">
            <sc-for list="{{night.stops}}" as="st" hint-placeholder-count="4"><stop offset="{{st.o}}" stop-color="#000A20" stop-opacity="{{st.op}}"></stop></sc-for>
          </linearGradient>
        </defs>
        <rect x="-4000" y="-4000" width="9000" height="9000" fill="url(#nightGrad)" style="{{nightStyle}}"></rect>

        <sc-for list="{{routesDom}}" as="r" hint-placeholder-count="3"><path class="tcFlow" d="{{r.d}}" fill="none" stroke="#7CC5E4" stroke-width="1.8" stroke-opacity="0.55" stroke-linecap="round" vector-effect="non-scaling-stroke"></path></sc-for>
        <sc-for list="{{routesIntl}}" as="r" hint-placeholder-count="3"><path class="tcFlow" d="{{r.d}}" fill="none" stroke="#FFF200" stroke-width="1.8" stroke-opacity="0.65" stroke-linecap="round" vector-effect="non-scaling-stroke"></path></sc-for>
        <sc-for list="{{ships}}" as="sh" hint-placeholder-count="4">
          <circle r="3.2" fill="#FFFFFF" stroke="{{sh.stroke}}" stroke-width="1.8"><animateMotion dur="{{sh.dur}}" repeatCount="indefinite" path="{{sh.d}}"></animateMotion></circle>
        </sc-for>
        <sc-for list="{{routeLabels}}" as="rl" hint-placeholder-count="3">
          <g>
            <circle cx="{{rl.px}}" cy="{{rl.py}}" r="4" fill="#00264D" stroke="{{rl.color}}" stroke-width="1.8"></circle>
            <g font-family="'SVN-Century Gothic', 'Century Gothic', sans-serif" font-size="11.5" font-weight="700" text-anchor="{{rl.anchor}}">
              <text x="{{rl.x}}" y="{{rl.y}}" fill="none" stroke="#00264D" stroke-width="3.4" stroke-linejoin="round">{{rl.text}}</text>
              <text x="{{rl.x}}" y="{{rl.y}}" fill="#FFFFFF">{{rl.text}}</text>
            </g>
          </g>
        </sc-for>

        <sc-for list="{{ports}}" as="it" hint-placeholder-count="4">
          <g transform="translate({{it.x}} {{it.y}})"><rect x="-6" y="-6" width="12" height="12" transform="rotate(45)" fill="#FFFFFF" stroke="#00529C" stroke-width="2.4"></rect></g>
          <g font-family="'SVN-Century Gothic', 'Century Gothic', sans-serif" font-size="12" font-weight="700" text-anchor="{{it.anchor}}"><text x="{{it.lx}}" y="{{it.ly}}" fill="none" stroke="#FFFFFF" stroke-width="3.4" stroke-linejoin="round">{{it.name}}</text><text x="{{it.lx}}" y="{{it.ly}}" fill="#00386F">{{it.name}}</text></g>
        </sc-for>
        <sc-for list="{{cities}}" as="it" hint-placeholder-count="7">
          <g transform="translate({{it.x}} {{it.y}})"><circle r="6.2" fill="#FFFFFF" stroke="#00386F" stroke-width="2.4"></circle><circle r="2" fill="#00386F"></circle></g>
          <g font-family="'SVN-Century Gothic', 'Century Gothic', sans-serif" font-size="12" font-weight="700" text-anchor="{{it.anchor}}"><text x="{{it.lx}}" y="{{it.ly}}" fill="none" stroke="#FFFFFF" stroke-width="3.4" stroke-linejoin="round">{{it.name}}</text><text x="{{it.lx}}" y="{{it.ly}}" fill="#00386F">{{it.name}}</text></g>
        </sc-for>
        <sc-for list="{{airs}}" as="it" hint-placeholder-count="4">
          <g transform="translate({{it.x}} {{it.y}})"><circle r="10" fill="#FFFFFF" stroke="#00529C" stroke-width="2"></circle><path transform="translate(-7 -7) scale(0.583)" d="M21 16v-2l-8-5V3.5a1.5 1.5 0 00-3 0V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5z" fill="#00529C"></path></g>
          <g font-family="'SVN-Century Gothic', 'Century Gothic', sans-serif" font-size="12" font-weight="700" text-anchor="{{it.anchor}}"><text x="{{it.lx}}" y="{{it.ly}}" fill="none" stroke="#FFFFFF" stroke-width="3.4" stroke-linejoin="round">{{it.name}}</text><text x="{{it.lx}}" y="{{it.ly}}" fill="#00386F">{{it.name}}</text></g>
        </sc-for>

        <sc-for list="{{lines}}" as="l" hint-placeholder-count="7">
          <line x1="{{l.x1}}" y1="{{l.y1}}" x2="{{l.x2}}" y2="{{l.y2}}" stroke="{{l.stroke}}" stroke-width="1.5" stroke-linecap="round" vector-effect="non-scaling-stroke"></line>
        </sc-for>
      </svg>
    <div style="{{fadeStyle}}">
    <sc-for list="{{texts}}" as="tx" hint-placeholder-count="3"><div aria-hidden="true" style="{{tx.style}}">{{tx.t1}}<sc-if value="{{tx.t2}}" hint-placeholder-val="{{false}}"><span class="tc-sublabel">{{tx.t2}}</span></sc-if></div></sc-for>
    <sc-for list="{{arcLabels}}" as="al" hint-placeholder-count="3"><div style="{{al.style}}">{{al.text}}</div></sc-for>
    <sc-for list="{{labels}}" as="lb" hint-placeholder-count="8">
      <button type="button" onClick="{{lb.pick}}" onDblClick="{{lb.pick}}" onMouseEnter="{{lb.enter}}" onMouseLeave="{{lb.leave}}" style="{{lb.style}}">
        <sc-if value="{{lb.isSingle}}" hint-placeholder-val="{{true}}">
          <sc-if value="{{lb.isHq}}" hint-placeholder-val="{{false}}"><svg class="tc-hq-star" width="13" height="13" viewBox="0 0 24 24" fill="#FFF200" aria-hidden="true"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.9L12 17.8 5.8 21l1.2-6.9-5-4.9 6.9-1z"></path></svg></sc-if>
          <sc-if value="{{lb.hasTour}}" hint-placeholder-val="{{false}}"><span style="{{lb.dotStyle}}"></span></sc-if>{{lb.text}}
        </sc-if>
        <sc-if value="{{lb.isMulti}}" hint-placeholder-val="{{false}}">
          <span style="display:flex;flex-direction:column;align-items:flex-start;gap:2px;text-align:left;">
            <sc-for list="{{lb.items}}" as="it" hint-placeholder-count="3">
              <span style="display:flex;align-items:center;gap:6px;line-height:1.35;">
                <span style="{{lb.itemDotStyle}}"></span>
                <span>{{it}}</span>
              </span>
            </sc-for>
          </span>
        </sc-if>
      </button>
    </sc-for>
    <sc-for list="{{pins}}" as="pin" hint-placeholder-count="8">
      <button type="button" aria-label="{{pin.name}}" onClick="{{pin.pick}}" onDblClick="{{pin.pick}}" onMouseEnter="{{pin.enter}}" onMouseLeave="{{pin.leave}}" style="{{pin.btnStyle}}">
        <span class="tcGlow" style="{{pin.ringStyle}}"></span><span style="{{pin.dotStyle}}"><sc-if value="{{pin.isTct}}" hint-placeholder-val="{{false}}"><svg class="tc-pin-svg" viewBox="0 0 32 32" width="100%" height="100%" aria-hidden="true"><circle cx="16" cy="16" r="15" fill="#FFFFFF" stroke="#00529C" stroke-width="2"></circle><path d="M5 19c4-3 8-3 11 0s7 3 11 0" fill="none" stroke="#E31A22" stroke-width="2" stroke-linecap="round"></path><text x="16" y="15.5" text-anchor="middle" font-family="'SVN-Century Gothic','Century Gothic',sans-serif" font-size="9.5" font-weight="800" fill="#00529C" letter-spacing="0.4">TCT</text></svg><sc-if value="{{hasPinImg}}" hint-placeholder-val="{{false}}"><img class="tc-pin-img" src="/images/tct-pin-logo.png" alt="" aria-hidden="true"></sc-if></sc-if></span>
        <sc-if value="{{pin.count}}" hint-placeholder-val="{{false}}"><span class="tc-pin-count">{{pin.count}}</span></sc-if>
        <sc-if value="{{pin.isHq}}" hint-placeholder-val="{{false}}"><svg class="tc-pin-hq-icon" width="15" height="15" viewBox="0 0 24 24" fill="#FFFFFF" aria-hidden="true"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.9L12 17.8 5.8 21l1.2-6.9-5-4.9 6.9-1z"></path></svg></sc-if>
      </button>
    </sc-for>
    </div>
  </div>

  <sc-if value="{{intro}}" hint-placeholder-val="{{false}}"><div class="tc-intro-blocker" aria-hidden="true"></div></sc-if>
  <!-- Logo âm bản không thẻ, trên lớp tối dần từ góc -->
  <div class="tc-logo-vignette" aria-hidden="true"></div>
  <a class="tc-logo-link" href="#" aria-label="Tổng công ty Tân Cảng Sài Gòn – trang chủ">
    <img class="tc-logo-img" src="/assets/port-map/snp-logo.png" alt="Tổng công ty Tân Cảng Sài Gòn – Saigon Newport Corporation">
  </a>

  <div aria-label="{{t.tourBadge}}" style="{{tourBadgeStyle}}">
    <span class="tc-badge-dot"></span>
    <span class="tc-badge-text">{{t.tourBadge}}</span>
  </div>

  <!-- Ngôn ngữ -->
  <div class="tc-lang-wrap">
    <button class="tc-lang-btn" type="button" onClick="{{toggleLang}}" aria-haspopup="listbox" aria-expanded="{{langOpen}}" aria-label="{{t.langLabel}}">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3a9 9 0 100 18 9 9 0 000-18zM3 12h18M12 3c2.5 2.5 3.5 5.5 3.5 9S14.5 18.5 12 21c-2.5-2.5-3.5-5.5-3.5-9S9.5 5.5 12 3z"></path></svg>
      <span>{{langCode}}</span>
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"></path></svg>
    </button>
    <sc-if value="{{langOpen}}" hint-placeholder-val="{{false}}">
      <ul class="tc-lang-menu" role="listbox" aria-label="{{t.langLabel}}">
        <li><button type="button" role="option" aria-selected="{{isVi}}" onClick="{{setLangVi}}" style="{{langViStyle}}">Tiếng Việt<span>VI</span></button></li>
        <li><button type="button" role="option" aria-selected="{{isEn}}" onClick="{{setLangEn}}" style="{{langEnStyle}}">English<span>EN</span></button></li>
      </ul>
    </sc-if>
  </div>

  <!-- MÉP TRÁI: tab mở Danh sách cơ sở -->
  <button type="button" onClick="{{toggleList}}" aria-expanded="{{listOpen}}" aria-controls="ds-co-so" style="{{tabL}}">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="{{chL}}"><path d="M9 5l7 7-7 7"></path></svg>
    <span class="tc-tab-text">{{t.listTab}}</span>
  </button>
  <sc-if value="{{listOpen}}" hint-placeholder-val="{{false}}">
    <section class="tc-drawer" id="ds-co-so" aria-label="{{t.listTab}}">
      <div class="tc-drawer-head">
        <div class="tc-drawer-kicker-row">
          <span class="tc-drawer-dot"></span>
          <span class="tc-drawer-kicker">{{t.tourBadge}}</span>
        </div>
        <h1 class="tc-drawer-title">{{t.drawerTitle}}</h1>
      </div>

      <div class="tc-drawer-stats">
        <div class="tc-stat-col"><span class="tc-stat-val">{{stats.total}}</span><span class="tc-stat-lbl">{{t.statPorts}}</span></div>
        <div class="tc-stat-col tc-stat-col--right"><span class="tc-stat-val">{{stats.tours}}</span><span class="tc-stat-lbl">{{t.statTours}}</span></div>
      </div>

      <div class="tc-search-wrap">
        <label class="tc-sr-only" for="q">{{t.searchPh}}</label>
        <svg class="tc-search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#BFDDF2" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="M20 20l-4-4"></path></svg>
        <input class="tc-search-input" id="q" type="search" value="{{q}}" onChange="{{onSearch}}" placeholder="{{t.searchPh}}">
      </div>

      <div class="tc-tabs-row" role="group" aria-label="Lọc theo miền">
        <sc-for list="{{tabs}}" as="t" hint-placeholder-count="4">
          <button type="button" onClick="{{t.pick}}" style="{{t.style}}">{{t.label}}</button>
        </sc-for>
      </div>

      <ul class="tc-port-list">
        <sc-for list="{{list}}" as="p" hint-placeholder-count="5">
          <li class="tc-list-item">
            <button type="button" onClick="{{p.pick}}" style="{{p.rowStyle}}">
              <span style="{{p.idxStyle}}">{{p.idx}}</span>
              <span class="tc-port-name">{{p.name}}</span>
              <sc-if value="{{p.hasTour}}" hint-placeholder-val="{{false}}">
                <span class="tc-tour-pill"><span class="tc-tour-dot"></span>360°</span>
              </sc-if>
            </button>
          </li>
        </sc-for>
      </ul>
      <p class="tc-drawer-note">{{t.drawerNote}}</p>
    </section>
  </sc-if>

  <!-- ZOOM -->
  <div class="tc-zoom-group" role="group" aria-label="Thu phóng bản đồ">
    <button type="button" onClick="{{zoomIn}}" aria-label="Phóng to" aria-disabled="{{zinDis}}" style="{{zinStyle}}"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"></path></svg></button>
    <button type="button" onClick="{{zoomOut}}" aria-label="Thu nhỏ" aria-disabled="{{zoutDis}}" style="{{zoutStyle}}"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M5 12h14"></path></svg></button>
    <button class="tc-zoom-home" type="button" onClick="{{zoomHome}}" aria-label="Về toàn cảnh"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11l9-8 9 8M5 10v10h5v-6h4v6h5V10"></path></svg></button>
  </div>

  <!-- THẺ CẢNG: rê chuột xem trước, bấm để ghim -->
  <sc-if value="{{card.show}}" hint-placeholder-val="{{true}}">
    <aside aria-live="polite" style="{{card.style}}">
      <div class="tc-card-hero">
        <img class="tc-card-hero-img" src="{{card.img}}" alt="Ảnh minh hoạ cảng">
        <span class="tc-card-illu">{{t.illu}}</span>
        <sc-if value="{{card.pinned}}" hint-placeholder-val="{{true}}"><button class="tc-card-close" type="button" onClick="{{closeCard}}" aria-label="Đóng thẻ"><span class="tc-card-close-circle"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"></path></svg></span></button></sc-if>
      </div>
      <div class="tc-card-body">
        <span class="tc-card-tag">{{card.tag}}</span>
        <h2 class="tc-card-title">{{card.name}}</h2>
        <ul class="tc-card-rows">
          <sc-for list="{{card.rows}}" as="r" hint-placeholder-count="3">
            <li class="tc-card-row"><span class="tc-card-row-k">{{r.k}}</span><strong class="tc-card-row-v">{{r.v}}</strong></li>
          </sc-for>
        </ul>
        <div class="tc-card-actions">
          <a class="tc-btn-primary" href="#">{{t.introBtn}}</a>
          <sc-if value="{{card.hasTour}}" hint-placeholder-val="{{true}}"><a class="tc-btn-tour" href="{{card.tourUrl}}" target="{{card.tourTarget}}" rel="noopener noreferrer"><span class="tc-btn-tour-dot"></span>Tour 360°</a></sc-if>
          <sc-if value="{{card.noTour}}" hint-placeholder-val="{{false}}"><span class="tc-btn-soon">{{t.comingSoon}}</span></sc-if>
        </div>
      </div>
    </aside>
  </sc-if>
</div>
</template>
<template id="tpl-m">
<div class="tc-root tc-root--mobile">
  <div class="tc-mobile-dots" aria-hidden="true"></div>

  <section aria-label="Bản đồ hệ thống cảng" onWheel="{{onWheel}}" onPointerDown="{{onPanStart}}" style="{{mapWrapStyle}}">
    <svg class="tc-svg-full" viewBox="{{vb}}" preserveAspectRatio="xMidYMid slice" role="img" aria-label="Bản đồ thế giới và vị trí các cảng của Tân Cảng Sài Gòn"><sc-if value="{{intro}}" hint-placeholder-val="{{false}}"><animate attributeName="viewBox" dur="2s" fill="freeze" calcMode="linear" keyTimes="0;0.10;0.21;0.33;0.46;0.60;0.74;0.88;1" values="{{introVals}}"></animate></sc-if><defs><linearGradient id="vnFill" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#FFFFFF"></stop><stop offset="1" stop-color="#D3E6F4"></stop></linearGradient><filter id="vnShadow" x="-20%" y="-20%" width="140%" height="140%"><feDropShadow dx="0" dy="8" stdDeviation="9" flood-color="#001B36" flood-opacity="0.45"></feDropShadow></filter></defs><use href="#tc-grid"></use><use href="#wd"></use><use href="#wd" transform="translate(17583.5 0)"></use><use href="#wd" transform="translate(-17583.5 0)"></use><use href="#tc-vn" fill="url(#vnFill)" stroke="#7CC5E4" stroke-width="1.4" stroke-linejoin="round" vector-effect="non-scaling-stroke" filter="url(#vnShadow)"></use><ellipse cx="487.5" cy="390.6" rx="49.8" ry="33.3" fill="none" stroke="#FFFFFF" stroke-opacity="0.55" stroke-width="1.2" stroke-dasharray="5 5" vector-effect="non-scaling-stroke"></ellipse>
<ellipse cx="565.6" cy="721.7" rx="108.4" ry="82.4" fill="none" stroke="#FFFFFF" stroke-opacity="0.55" stroke-width="1.2" stroke-dasharray="5 5" vector-effect="non-scaling-stroke"></ellipse>
<g fill="#FFFFFF" stroke="#7CC5E4" stroke-width="1.2"><circle vector-effect="non-scaling-stroke" cx="465.5" cy="382.9" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="485" cy="375.3" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="504.6" cy="385.5" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="475.2" cy="398.2" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="494.8" cy="405.8" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="519.2" cy="400.7" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="455.7" cy="390.6" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="485" cy="776.2" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="519.2" cy="751.5" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="548.5" cy="716.8" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="582.7" cy="701.9" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="602.2" cy="692" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="612" cy="721.7" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="577.8" cy="766.3" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="533.9" cy="786.1" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="597.4" cy="771.2" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="636.4" cy="706.9" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="475.2" cy="721.7" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="563.2" cy="662.1" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="616.9" cy="657.2" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="656" cy="761.3" r="{{ir}}"></circle><circle vector-effect="non-scaling-stroke" cx="499.7" cy="687" r="{{ir}}"></circle></g>
</svg>
    <svg class="tc-svg-overlay" viewBox="{{vb}}" aria-hidden="true">
        <sc-if value="{{intro}}" hint-placeholder-val="{{false}}"><animate attributeName="viewBox" dur="2s" fill="freeze" calcMode="linear" keyTimes="0;0.10;0.21;0.33;0.46;0.60;0.74;0.88;1" values="{{introVals}}"></animate></sc-if><defs>
          <linearGradient id="nightGradM" gradientUnits="userSpaceOnUse" x1="{{night.x1}}" y1="{{night.y1}}" x2="{{night.x2}}" y2="{{night.y2}}">
            <sc-for list="{{night.stops}}" as="st" hint-placeholder-count="4"><stop offset="{{st.o}}" stop-color="#000A20" stop-opacity="{{st.op}}"></stop></sc-for>
          </linearGradient>
        </defs>
        <rect x="-4000" y="-4000" width="9000" height="9000" fill="url(#nightGradM)" style="{{nightStyle}}"></rect>
        <sc-for list="{{routesDom}}" as="r" hint-placeholder-count="3"><path class="tcFlow" d="{{r.d}}" fill="none" stroke="#7CC5E4" stroke-width="2.2" stroke-opacity="0.55" stroke-linecap="round" vector-effect="non-scaling-stroke"></path></sc-for>
        <sc-for list="{{routesIntl}}" as="r" hint-placeholder-count="3"><path class="tcFlow" d="{{r.d}}" fill="none" stroke="#FFF200" stroke-width="2.2" stroke-opacity="0.65" stroke-linecap="round" vector-effect="non-scaling-stroke"></path></sc-for>
        <sc-for list="{{ships}}" as="sh" hint-placeholder-count="4">
          <circle r="4.5" fill="#FFFFFF" stroke="{{sh.stroke}}" stroke-width="2"><animateMotion dur="{{sh.dur}}" repeatCount="indefinite" path="{{sh.d}}"></animateMotion></circle>
        </sc-for>
        <sc-for list="{{routeLabels}}" as="rl" hint-placeholder-count="3">
          <g>
            <circle cx="{{rl.px}}" cy="{{rl.py}}" r="5.5" fill="#00264D" stroke="#FFF200" stroke-width="2.2"></circle>
            <g font-family="'SVN-Century Gothic', 'Century Gothic', sans-serif" font-size="16" font-weight="700" text-anchor="{{rl.anchor}}">
              <text x="{{rl.x}}" y="{{rl.y}}" fill="none" stroke="#00264D" stroke-width="4" stroke-linejoin="round">{{rl.text}}</text>
              <text x="{{rl.x}}" y="{{rl.y}}" fill="#FFFFFF">{{rl.text}}</text>
            </g>
          </g>
        </sc-for>
        <sc-for list="{{cities}}" as="it" hint-placeholder-count="7">
          <g transform="translate({{it.x}} {{it.y}}) scale(1.5)"><circle r="6.2" fill="#FFFFFF" stroke="#00386F" stroke-width="2.4"></circle><circle r="2" fill="#00386F"></circle></g>
        </sc-for>
        <sc-for list="{{airs}}" as="it" hint-placeholder-count="4">
          <g transform="translate({{it.x}} {{it.y}}) scale(1.5)"><circle r="10" fill="#FFFFFF" stroke="#00529C" stroke-width="2"></circle><path transform="translate(-7 -7) scale(0.583)" d="M21 16v-2l-8-5V3.5a1.5 1.5 0 00-3 0V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5z" fill="#00529C"></path></g>
        </sc-for>
      </svg>
    <svg class="tc-svg-overlay" viewBox="{{vb}}" aria-hidden="true">
        <sc-if value="{{intro}}" hint-placeholder-val="{{false}}"><animate attributeName="viewBox" dur="2s" fill="freeze" calcMode="linear" keyTimes="0;0.10;0.21;0.33;0.46;0.60;0.74;0.88;1" values="{{introVals}}"></animate></sc-if><sc-for list="{{lines}}" as="l" hint-placeholder-count="7">
          <line x1="{{l.x1}}" y1="{{l.y1}}" x2="{{l.x2}}" y2="{{l.y2}}" stroke="{{l.stroke}}" stroke-width="1.5" stroke-linecap="round" vector-effect="non-scaling-stroke"></line>
        </sc-for>
      </svg>
    <div style="{{fadeStyle}}">
    <sc-for list="{{texts}}" as="tx" hint-placeholder-count="3"><div aria-hidden="true" style="{{tx.style}}">{{tx.t1}}<sc-if value="{{tx.t2}}" hint-placeholder-val="{{false}}"><span class="tc-sublabel--sm">{{tx.t2}}</span></sc-if></div></sc-for>
    <sc-for list="{{arcLabels}}" as="al" hint-placeholder-count="3"><div style="{{al.style}}">{{al.text}}</div></sc-for>
    <sc-for list="{{labels}}" as="lb" hint-placeholder-count="8">
      <button type="button" onClick="{{lb.pick}}" style="{{lb.style}}">
        <sc-if value="{{lb.isSingle}}" hint-placeholder-val="{{true}}">
          <sc-if value="{{lb.isHq}}" hint-placeholder-val="{{false}}"><svg class="tc-hq-star--sm" width="12" height="12" viewBox="0 0 24 24" fill="#FFF200" aria-hidden="true"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.9L12 17.8 5.8 21l1.2-6.9-5-4.9 6.9-1z"></path></svg></sc-if>
          <sc-if value="{{lb.hasTour}}" hint-placeholder-val="{{false}}"><span style="{{lb.dotStyle}}"></span></sc-if>{{lb.text}}
        </sc-if>
        <sc-if value="{{lb.isMulti}}" hint-placeholder-val="{{false}}">
          <span style="display:flex;flex-direction:column;align-items:flex-start;gap:2px;text-align:left;">
            <sc-for list="{{lb.items}}" as="it" hint-placeholder-count="3">
              <span style="display:flex;align-items:center;gap:5px;line-height:1.3;">
                <span style="{{lb.itemDotStyle}}"></span>
                <span>{{it}}</span>
              </span>
            </sc-for>
          </span>
        </sc-if>
      </button>
    </sc-for>
    <sc-for list="{{pins}}" as="pin" hint-placeholder-count="8">
      <button type="button" aria-label="{{pin.name}}" onClick="{{pin.pick}}" style="{{pin.btnStyle}}">
        <span class="tcGlow" style="{{pin.ringStyle}}"></span><span style="{{pin.dotStyle}}"><sc-if value="{{pin.isTct}}" hint-placeholder-val="{{false}}"><svg class="tc-pin-svg" viewBox="0 0 32 32" width="100%" height="100%" aria-hidden="true"><circle cx="16" cy="16" r="15" fill="#FFFFFF" stroke="#00529C" stroke-width="2"></circle><path d="M5 19c4-3 8-3 11 0s7 3 11 0" fill="none" stroke="#E31A22" stroke-width="2" stroke-linecap="round"></path><text x="16" y="15.5" text-anchor="middle" font-family="'SVN-Century Gothic','Century Gothic',sans-serif" font-size="9.5" font-weight="800" fill="#00529C" letter-spacing="0.4">TCT</text></svg><sc-if value="{{hasPinImg}}" hint-placeholder-val="{{false}}"><img class="tc-pin-img" src="/images/tct-pin-logo.png" alt="" aria-hidden="true"></sc-if></sc-if></span>
        <sc-if value="{{pin.count}}" hint-placeholder-val="{{false}}"><span class="tc-pin-count--sm">{{pin.count}}</span></sc-if>
        <sc-if value="{{pin.isHq}}" hint-placeholder-val="{{false}}"><svg class="tc-pin-hq-icon" width="13" height="13" viewBox="0 0 24 24" fill="#FFFFFF" aria-hidden="true"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.9L12 17.8 5.8 21l1.2-6.9-5-4.9 6.9-1z"></path></svg></sc-if>
      </button>
    </sc-for>
    </div>
  </section>

  <div class="tc-mobile-top-grad" aria-hidden="true"></div>
  <div class="tc-mobile-bot-grad" aria-hidden="true"></div>
  <sc-if value="{{intro}}" hint-placeholder-val="{{false}}"><div class="tc-intro-blocker" aria-hidden="true"></div></sc-if>
  <!-- Logo âm bản không thẻ -->
  <div class="tc-logo-vignette tc-logo-vignette--m" aria-hidden="true"></div>
  <a class="tc-logo-link tc-logo-link--m" href="#" aria-label="Tổng công ty Tân Cảng Sài Gòn – trang chủ">
    <img class="tc-logo-img tc-logo-img--m" src="/assets/port-map/snp-logo.png" alt="Tổng công ty Tân Cảng Sài Gòn – Saigon Newport Corporation">
  </a>

  <div class="tc-mobile-badge" aria-label="{{t.tourBadge}}">
    <span class="tc-mobile-badge-dot"></span>
    <span class="tc-mobile-badge-text">{{t.tourBadge}}</span>
  </div>

  <!-- Ngôn ngữ -->
  <div class="tc-lang-wrap tc-lang-wrap--m">
    <button class="tc-lang-btn--m" type="button" onClick="{{toggleLang}}" aria-haspopup="listbox" aria-expanded="{{langOpen}}" aria-label="{{t.langLabel}}">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3a9 9 0 100 18 9 9 0 000-18zM3 12h18M12 3c2.5 2.5 3.5 5.5 3.5 9S14.5 18.5 12 21c-2.5-2.5-3.5-5.5-3.5-9S9.5 5.5 12 3z"></path></svg>
    </button>
    <sc-if value="{{langOpen}}" hint-placeholder-val="{{false}}">
      <ul class="tc-lang-menu tc-lang-menu--m" role="listbox" aria-label="{{t.langLabel}}">
        <li><button type="button" role="option" aria-selected="{{isVi}}" onClick="{{setLangVi}}" style="{{langViStyle}}">Tiếng Việt<span>VI</span></button></li>
        <li><button type="button" role="option" aria-selected="{{isEn}}" onClick="{{setLangEn}}" style="{{langEnStyle}}">English<span>EN</span></button></li>
      </ul>
    </sc-if>
  </div>

  <!-- Zoom -->
  <div role="group" aria-label="Thu phóng bản đồ" style="{{zoomStyle}}">
    <button type="button" onClick="{{zoomIn}}" aria-label="Phóng to" aria-disabled="{{zinDis}}" style="{{zinStyle}}"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"></path></svg></button>
    <button type="button" onClick="{{zoomOut}}" aria-label="Thu nhỏ" aria-disabled="{{zoutDis}}" style="{{zoutStyle}}"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M5 12h14"></path></svg></button>
    <button class="tc-zoom-home" type="button" onClick="{{zoomHome}}" aria-label="Về toàn cảnh"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11l9-8 9 8M5 10v10h5v-6h4v6h5V10"></path></svg></button>
  </div>

  <!-- Thẻ cảng khi chạm vào điểm -->
  <sc-if value="{{card.show}}" hint-placeholder-val="{{true}}">
    <aside aria-live="polite" style="{{card.style}}">
      <div class="tc-mcard-top">
        <img class="tc-mcard-img" src="{{card.img}}" alt="Ảnh minh hoạ cảng">
        <div class="tc-mcard-head">
          <span class="tc-mcard-tag">{{card.tag}}</span>
          <h2 class="tc-mcard-title">{{card.name}}</h2>
        </div>
        <button class="tc-mcard-close" type="button" onClick="{{closeCard}}" aria-label="Đóng thẻ"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#3C5266" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"></path></svg></button>
      </div>
      <ul class="tc-mcard-rows">
        <sc-for list="{{card.rows}}" as="r" hint-placeholder-count="3">
          <li class="tc-mcard-row"><span class="tc-mcard-row-k">{{r.k}}</span><strong class="tc-card-row-v">{{r.v}}</strong></li>
        </sc-for>
      </ul>
      <div class="tc-mcard-actions">
        <a class="tc-btn-primary tc-mbtn-primary" href="#">{{t.introBtn}}</a>
        <sc-if value="{{card.hasTour}}" hint-placeholder-val="{{true}}"><a class="tc-btn-tour tc-mbtn-tour" href="{{card.tourUrl}}" target="{{card.tourTarget}}" rel="noopener noreferrer"><span class="tc-btn-tour-dot"></span>Tour 360°</a></sc-if>
        <sc-if value="{{card.noTour}}" hint-placeholder-val="{{false}}"><span class="tc-btn-soon tc-mbtn-soon">{{t.comingSoon}}</span></sc-if>
      </div>
    </aside>
  </sc-if>

  <!-- Mép dưới: nút mở Danh sách cơ sở -->
  <button type="button" onClick="{{toggleSheet}}" aria-expanded="{{open}}" aria-controls="ds-co-so" style="{{handleStyle}}">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="{{chevStyle}}"><path d="M6 15l6-6 6 6"></path></svg>
    <span class="tc-handle-label">{{t.listTab}}</span>
  </button>
  <sc-if value="{{open}}" hint-placeholder-val="{{false}}">
    <section class="tc-msheet" id="ds-co-so" aria-label="{{t.listTab}}">
      <button class="tc-msheet-grip-btn" type="button" onClick="{{toggleSheet}}" aria-label="{{t.closeList}}"><span class="tc-msheet-grip" aria-hidden="true"></span></button>
      <div class="tc-msheet-head">
        <h2 class="tc-msheet-title">{{t.listTab}}</h2>
        <span class="tc-msheet-stats">{{count}} {{t.statPortsLower}} · {{tours}} {{t.statToursLower}}</span>
      </div>
      <ul class="tc-msheet-list">
        <sc-for list="{{list}}" as="p" hint-placeholder-count="8">
          <li class="tc-list-item">
            <button type="button" onClick="{{p.pick}}" style="{{p.rowStyle}}">
              <span class="tc-msheet-name">{{p.name}}</span>
              <sc-if value="{{p.hasTour}}" hint-placeholder-val="{{false}}"><span class="tc-msheet-tour-pill"><span class="tc-tour-dot"></span>360°</span></sc-if>
            </button>
          </li>
        </sc-for>
      </ul>
    </section>
  </sc-if>
</div>
</template>
@endverbatim
<script src="/assets/port-map/map-vectors.js"></script>
</body></html>