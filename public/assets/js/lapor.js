// Lapor Darurat: kamera langsung + GPS + watermark waktu/lokasi yang "dibakar" ke foto
(() => {
  const form = document.getElementById('laporForm');
  if (!form) return;
  const $ = (id) => document.getElementById(id);
  const video = $('camVideo'), canvas = $('camCanvas'), preview = $('camPreview');
  const idle = $('camIdle'), live = $('camLive'), wm = $('camWm');
  const shutter = $('shutter'), retake = $('retake'), fileInput = $('fileInput');
  const locStatus = $('locStatus'), errBox = $('laporErr'), submitBtn = $('laporSubmit');
  const desa = form.dataset.desa;
  const logo = new Image();
  logo.src = form.dataset.logo;

  let stream = null, photoBlob = null, pos = null;

  const fmtTime = (d) => new Intl.DateTimeFormat('id-ID', {
    timeZone: 'Asia/Jakarta', weekday: 'long', day: 'numeric', month: 'long', year: 'numeric',
    hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false,
  }).format(d).replace(/\./g, ':') + ' WIB';

  const wmLines = (d = new Date()) => {
    const rw = form.rw.value || '–', rt = form.rt.value || '–';
    const loc = pos ? `📍 ${pos.lat.toFixed(6)}, ${pos.lng.toFixed(6)} (±${pos.acc} m)` : '📍 lokasi GPS belum didapat';
    return [loc, `RW ${rw} / RT ${rt}, ${desa}`, fmtTime(d)];
  };

  // ---------- GPS ----------
  if ('geolocation' in navigator) {
    navigator.geolocation.watchPosition((p) => {
      pos = { lat: p.coords.latitude, lng: p.coords.longitude, acc: Math.round(p.coords.accuracy) };
      form.lat.value = pos.lat; form.lng.value = pos.lng; form.accuracy.value = pos.acc;
      locStatus.classList.add('ok');
      locStatus.innerHTML = `<b>✓ Lokasi terdeteksi otomatis</b><small>${pos.lat.toFixed(6)}, ${pos.lng.toFixed(6)} • akurasi ±${pos.acc} m</small>`;
    }, (e) => {
      locStatus.classList.add('warn');
      locStatus.innerHTML = `<b>Lokasi tidak bisa diambil</b><small>${e.code === 1 ? 'Izin lokasi ditolak — aktifkan di pengaturan browser.' : 'Sinyal GPS lemah.'} Isi RW/RT dan patokan secara manual.</small>`;
    }, { enableHighAccuracy: true, maximumAge: 10000, timeout: 20000 });
  } else {
    locStatus.innerHTML = '<b>Perangkat tidak mendukung GPS</b><small>Isi RW/RT dan patokan secara manual.</small>';
  }

  // Watermark langsung di atas video (diperbarui tiap detik)
  setInterval(() => { if (!wm.hidden) wm.innerHTML = wmLines().map((l) => `<span>${l}</span>`).join(''); }, 1000);

  // ---------- Kamera ----------
  async function startCamera() {
    try {
      stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment', width: { ideal: 1920 } }, audio: false });
      video.srcObject = stream;
      await video.play();
      showLive();
    } catch (e) {
      idle.querySelector('p').innerHTML = 'Kamera tidak bisa diakses (izin ditolak atau tidak tersedia).<br><small>Gunakan tombol “Dari galeri” untuk memilih / memotret foto.</small>';
    }
  }
  function showLive() {
    idle.hidden = true; preview.hidden = true; video.hidden = false;
    live.hidden = false; wm.hidden = false; shutter.disabled = false; retake.disabled = true;
    photoBlob = null;
  }

  // Gambar sumber ke canvas + watermark, lalu kompres ke JPEG
  function compose(source, w, h, sumber) {
    const scale = Math.min(1, 1600 / Math.max(w, h));
    canvas.width = Math.round(w * scale); canvas.height = Math.round(h * scale);
    const ctx = canvas.getContext('2d');
    ctx.drawImage(source, 0, 0, canvas.width, canvas.height);

    const lines = wmLines();
    if (sumber === 'galeri') lines.push('⚠ Foto dari galeri (bukan kamera langsung)');
    const fs = Math.max(14, Math.round(canvas.width / 46));
    const pad = Math.round(fs * 0.8), lh = Math.round(fs * 1.45);
    const barH = pad * 2 + lh * lines.length;
    ctx.fillStyle = 'rgba(0,0,0,0.62)';
    ctx.fillRect(0, canvas.height - barH, canvas.width, barH);
    ctx.fillStyle = '#fff';
    ctx.textBaseline = 'top';
    lines.forEach((l, i) => {
      ctx.font = `${i === 0 ? 700 : 500} ${fs}px Inter, system-ui, sans-serif`;
      ctx.fillText(l, pad, canvas.height - barH + pad + i * lh);
    });
    if (logo.complete && logo.naturalWidth) {
      const s = barH - pad * 2;
      ctx.drawImage(logo, canvas.width - pad - s, canvas.height - barH + pad, s, s);
    }
    form.sumber.value = sumber;
    form.client_time.value = new Date().toISOString();
    canvas.toBlob((b) => {
      photoBlob = b;
      preview.src = URL.createObjectURL(b);
      preview.hidden = false; video.hidden = true; idle.hidden = true;
      live.hidden = true; wm.hidden = true;
      shutter.disabled = true; retake.disabled = !stream;
      preview.classList.remove('flash'); void preview.offsetWidth; preview.classList.add('flash');
    }, 'image/jpeg', 0.82);
  }

  $('camStart').addEventListener('click', startCamera);
  shutter.addEventListener('click', () => {
    if (!video.videoWidth) return;
    compose(video, video.videoWidth, video.videoHeight, 'kamera');
  });
  retake.addEventListener('click', () => stream && showLive());
  fileInput.addEventListener('change', () => {
    const f = fileInput.files[0];
    if (!f) return;
    const img = new Image();
    img.onload = () => compose(img, img.naturalWidth, img.naturalHeight, 'galeri');
    img.src = URL.createObjectURL(f);
  });

  // ---------- Kirim ----------
  const showErr = (m) => { errBox.textContent = m; errBox.hidden = false; errBox.scrollIntoView({ behavior: 'smooth', block: 'center' }); };

  form.addEventListener('submit', async (ev) => {
    ev.preventDefault();
    errBox.hidden = true;
    if (!photoBlob) return showErr('Ambil foto bukti terlebih dahulu.');
    if (!form.rw.value) return showErr('Pilih RW lokasi kejadian.');
    if (form.keterangan.value.trim().length < 5) return showErr('Tuliskan keterangan singkat (minimal 5 karakter).');
    if (!form.setuju.checked) return showErr('Centang persetujuan penggunaan foto & lokasi.');

    const fd = new FormData(form);
    fd.append('foto', photoBlob, 'laporan.jpg');
    submitBtn.disabled = true; submitBtn.classList.add('loading'); submitBtn.textContent = 'Mengirim…';
    try {
      const res = await fetch(form.action, { method: 'POST', body: fd, headers: { Accept: 'application/json' } });
      const data = await res.json();
      if (!data.ok) throw new Error(data.error || 'Gagal mengirim laporan.');
      stream && stream.getTracks().forEach((t) => t.stop());
      $('okKode').textContent = data.kode;
      $('okTrack').href = `${window.MM.base}/lapor?kode=${encodeURIComponent(data.kode)}#lacak`;
      window.MMui.openModal($('laporOk'));
    } catch (e) {
      showErr(e.message || 'Koneksi bermasalah, coba lagi.');
    } finally {
      submitBtn.disabled = false; submitBtn.classList.remove('loading'); submitBtn.textContent = 'Kirim Laporan';
    }
  });
})();
