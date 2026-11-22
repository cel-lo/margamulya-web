// Interaksi & animasi situs publik Desa Marga Mulya (tanpa dependensi)
(() => {
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];

  // ---------- Header & navigasi ----------
  const header = $('#header');
  const toTop = $('#toTop');
  const onScroll = () => {
    const y = scrollY;
    header?.classList.toggle('scrolled', y > 24);
    toTop?.classList.toggle('show', y > 600);
  };
  addEventListener('scroll', onScroll, { passive: true });
  // Tinggi header asli -> --hh, dipakai elemen sticky (chips, sidebar) agar tidak ada celah
  const setHH = () => header && document.documentElement.style.setProperty('--hh', header.offsetHeight + 'px');
  setHH();
  if (header && 'ResizeObserver' in window) new ResizeObserver(setHH).observe(header);
  onScroll();
  toTop?.addEventListener('click', () => scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' }));

  // Garis indikator menu yang meluncur mengikuti hover
  const nav = $('.mainnav .container'), ink = $('.nav-ink');
  if (nav && ink) {
    const place = (el) => {
      if (!el) { ink.style.opacity = 0; return; }
      ink.style.opacity = 1;
      ink.style.width = el.offsetWidth + 'px';
      ink.style.transform = `translateX(${el.offsetLeft}px)`;
    };
    const active = $('a.active', nav);
    requestAnimationFrame(() => place(active));
    $$('a', nav).forEach((a) => a.addEventListener('mouseenter', () => place(a)));
    nav.addEventListener('mouseleave', () => place(active));
    addEventListener('resize', () => place(active));
  }

  // Drawer mobile
  const drawer = $('#drawer'), burger = $('#burger');
  const setDrawer = (open) => {
    drawer?.classList.toggle('open', open);
    drawer?.setAttribute('aria-hidden', String(!open));
    burger?.setAttribute('aria-expanded', String(open));
    document.body.classList.toggle('lock', open);
  };
  burger?.addEventListener('click', () => setDrawer(true));
  $('#drawerClose')?.addEventListener('click', () => setDrawer(false));
  drawer?.addEventListener('click', (e) => { if (e.target === drawer) setDrawer(false); });
  addEventListener('keydown', (e) => { if (e.key === 'Escape') { setDrawer(false); closeModals(); } });

  // ---------- Reveal saat scroll + angka berjalan ----------
  const countUp = (el) => {
    const target = parseFloat(el.dataset.count) || 0;
    if (reduce || target === 0) { el.textContent = target.toLocaleString('id-ID'); return; }
    const dur = 1400, t0 = performance.now();
    const step = (t) => {
      const p = Math.min(1, (t - t0) / dur), eased = 1 - Math.pow(1 - p, 3);
      el.textContent = Math.round(target * eased).toLocaleString('id-ID');
      if (p < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  };

  const io = 'IntersectionObserver' in window ? new IntersectionObserver((entries) => {
    entries.forEach((en) => {
      if (!en.isIntersecting) return;
      const el = en.target;
      el.classList.add('in');
      $$('[data-count]', el).forEach((c) => { if (!c.dataset.done) { c.dataset.done = 1; countUp(c); } });
      $$('.bars, .progress, .donut, .ring', el).forEach((b) => b.classList.add('in'));
      io.unobserve(el);
    });
  }, { threshold: 0, rootMargin: '0px 0px -8% 0px' }) : null; // threshold 0: kartu yang sangat tinggi tetap muncul di layar pendek

  $$('[data-reveal]').forEach((el) => (io ? io.observe(el) : el.classList.add('in')));
  // angka/grafik di luar elemen reveal
  $$('[data-count]').forEach((c) => {
    if (c.closest('[data-reveal]')) return;
    io ? io.observe(c.parentElement) : countUp(c);
  });
  if (!io) $$('.bars, .progress, .donut, .ring').forEach((b) => b.classList.add('in'));

  // ---------- Slider hero ----------
  const slider = $('.slider');
  if (slider) {
    const slides = $$('.slide', slider), dots = $$('.dots button', slider);
    let i = 0, timer;
    const go = (n) => {
      slides[i]?.classList.remove('is-active'); dots[i]?.classList.remove('is-active');
      i = (n + slides.length) % slides.length;
      slides[i]?.classList.add('is-active'); dots[i]?.classList.add('is-active');
    };
    const play = () => { clearInterval(timer); if (!reduce && slides.length > 1) timer = setInterval(() => go(i + 1), 5200); };
    const jump = (n) => { go(n); play(); };
    dots.forEach((d, n) => d.addEventListener('click', () => jump(n)));
    $('.slide-nav.prev', slider)?.addEventListener('click', () => jump(i - 1));
    $('.slide-nav.next', slider)?.addEventListener('click', () => jump(i + 1));
    // Geser (swipe) di layar sentuh
    let x0 = null, y0 = 0;
    slider.addEventListener('touchstart', (e) => { x0 = e.touches[0].clientX; y0 = e.touches[0].clientY; }, { passive: true });
    slider.addEventListener('touchend', (e) => {
      if (x0 === null) return;
      const dx = e.changedTouches[0].clientX - x0, dy = e.changedTouches[0].clientY - y0;
      x0 = null;
      if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) jump(i + (dx < 0 ? 1 : -1));
    }, { passive: true });
    slider.addEventListener('mouseenter', () => clearInterval(timer));
    slider.addEventListener('mouseleave', play);
    play();
  }

  // Efek tilt halus pada kartu kaca (desktop)
  if (!reduce && matchMedia('(hover: hover)').matches) {
    $$('.tile, .glass-panel').forEach((el) => {
      el.addEventListener('pointermove', (e) => {
        const r = el.getBoundingClientRect();
        el.style.setProperty('--mx', ((e.clientX - r.left) / r.width * 100) + '%');
        el.style.setProperty('--my', ((e.clientY - r.top) / r.height * 100) + '%');
      });
    });
  }

  // ---------- Modal & lightbox ----------
  function openModal(m) {
    m.classList.add('open'); m.setAttribute('aria-hidden', 'false'); document.body.classList.add('lock');
  }
  function closeModals() {
    $$('.modal.open, .lightbox.open').forEach((m) => { m.classList.remove('open'); m.setAttribute('aria-hidden', 'true'); });
    if (!drawer?.classList.contains('open')) document.body.classList.remove('lock');
  }
  window.MMui = { openModal, closeModals };

  const lb = $('#lightbox');
  if (lb) {
    const body = $('.lb-body', lb), cap = $('figcaption', lb);
    $$('.g-item').forEach((it) => it.addEventListener('click', () => {
      const yt = it.dataset.yt, full = it.dataset.full;
      body.innerHTML = yt
        ? `<iframe src="https://www.youtube-nocookie.com/embed/${yt}?autoplay=1" allow="autoplay; encrypted-media" allowfullscreen title="${it.dataset.title}"></iframe>`
        : full ? `<img src="${full}" alt="">` : `<div class="lb-ph ${[...it.classList].find((c) => c.startsWith('ph-')) || ''}"></div>`;
      cap.textContent = it.dataset.title;
      openModal(lb);
    }));
    lb.addEventListener('click', (e) => { if (e.target === lb || e.target.closest('.lb-close')) { closeModals(); body.innerHTML = ''; } });
  }

  // Salin tautan
  $$('[data-copy]').forEach((b) => b.addEventListener('click', async () => {
    try { await navigator.clipboard.writeText(b.dataset.copy); b.textContent = 'Tersalin ✓'; } catch { b.textContent = 'Gagal menyalin'; }
    setTimeout(() => (b.textContent = 'Salin tautan'), 1800);
  }));

  // ---------- Peta desa ----------
  const mapEl = $('#petaMap');
  if (mapEl) {
    const mo = new IntersectionObserver((en) => { if (en[0].isIntersecting) { mo.disconnect(); initMap(); } }, { rootMargin: '200px' });
    mo.observe(mapEl);
  }

  async function initMap() {
    let data;
    try { data = await (await fetch(mapEl.dataset.api)).json(); } catch { mapEl.innerHTML = '<p class="map-fail">Peta gagal dimuat.</p>'; return; }
    const center = data.center;
    const colors = { kantor: '#1F6B4F', sekolah: '#4FA27C', wisata: '#2B7A9A', fasilitas: '#7FBF9F' };
    const statusText = { diverifikasi: 'Diverifikasi', diproses: 'Diproses', selesai: 'Selesai' };

    if (window.MM.mapsKey) return initGoogle(data, center, colors, statusText);

    // Leaflet + citra satelit Esri (gratis, tanpa API key)
    const wait = () => new Promise((r) => { const t = setInterval(() => { if (window.L) { clearInterval(t); r(); } }, 60); });
    await wait();
    const map = L.map(mapEl, { zoomControl: false, scrollWheelZoom: false }).setView([center.lat, center.lng], 15);
    L.control.zoom({ position: 'bottomleft' }).addTo(map);
    L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
      maxZoom: 19, attribution: 'Citra © Esri, Maxar, Earthstar Geographics',
    }).addTo(map);
    L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', { maxZoom: 19 }).addTo(map);

    const pin = (color, label, cls = '') => L.divIcon({ className: 'pin-wrap', html: `<span class="pin ${cls}" style="--c:${color}"><i></i>${label}</span>`, iconSize: null });
    const layers = {
      places: L.layerGroup(data.places.map((p) => L.marker([p.lat, p.lng], { icon: pin(colors[p.jenis] || '#1F6B4F', p.nama) }))),
      laporan: L.layerGroup(data.laporan.map((r) => L.marker([r.lat, r.lng], { icon: pin('#D64545', r.kategori, 'pin-alert') })
        .bindPopup(`<b>${r.kategori}</b><br>RW ${r.rw || '-'} / RT ${r.rt || '-'}<br>Status: ${statusText[r.status] || r.status}`))),
    };
    Object.values(layers).forEach((l) => l.addTo(map));
    $$('[data-layer]').forEach((cb) => cb.addEventListener('change', () => (cb.checked ? layers[cb.dataset.layer].addTo(map) : map.removeLayer(layers[cb.dataset.layer]))));
    $('[data-map="home"]')?.addEventListener('click', () => map.flyTo([center.lat, center.lng], 16, { duration: 1.2 }));
    $('[data-map="tilt"]')?.addEventListener('click', (e) => {
      mapEl.classList.toggle('tilted'); e.currentTarget.classList.toggle('on');
      setTimeout(() => map.invalidateSize(), 650);
    });
  }

  function initGoogle(data, center, colors, statusText) {
    window.__mmGoogleInit = () => {
      const map = new google.maps.Map(mapEl, {
        center, zoom: 16, mapTypeId: 'satellite', tilt: 0, heading: 0,
        mapTypeControl: false, streetViewControl: false, fullscreenControl: true, gestureHandling: 'cooperative',
      });
      const mk = (p, color, title) => new google.maps.Marker({ map, position: { lat: +p.lat, lng: +p.lng }, title,
        icon: { path: google.maps.SymbolPath.CIRCLE, scale: 8, fillColor: color, fillOpacity: 1, strokeColor: '#fff', strokeWeight: 3 } });
      const layers = {
        places: data.places.map((p) => mk(p, colors[p.jenis] || '#1F6B4F', p.nama)),
        laporan: data.laporan.map((r) => mk(r, '#D64545', `${r.kategori} • ${statusText[r.status] || r.status}`)),
      };
      $$('[data-layer]').forEach((cb) => cb.addEventListener('change', () => layers[cb.dataset.layer].forEach((m) => m.setMap(cb.checked ? map : null))));
      $('[data-map="home"]')?.addEventListener('click', () => { map.panTo(center); map.setZoom(17); });
      $('[data-map="tilt"]')?.addEventListener('click', (e) => {
        const on = map.getTilt() === 0;
        map.setTilt(on ? 45 : 0); map.setHeading(on ? 30 : 0); map.setZoom(on ? 18 : 16);
        e.currentTarget.classList.toggle('on', on);
      });
    };
    const s = document.createElement('script');
    s.src = `https://maps.googleapis.com/maps/api/js?key=${encodeURIComponent(window.MM.mapsKey)}&callback=__mmGoogleInit&loading=async`;
    s.async = true;
    document.head.appendChild(s);
  }
})();
