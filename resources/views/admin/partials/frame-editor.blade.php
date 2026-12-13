{{-- Editor frame visual. $frame = null untuk frame baru. --}}
@php $editing = (bool) $frame; @endphp
<form id="frameForm" class="panel p-5 lg:p-6 grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_minmax(0,380px)] gap-6 items-start"
      data-action="{{ $editing ? route('admin.frames.update', $frame) : route('admin.frames.store') }}" data-method="{{ $editing ? 'PUT' : 'POST' }}"
      data-image="{{ $editing ? asset($frame->image_path) : '' }}" data-slots='@json($editing ? $frame->slots : [])' data-csrf="{{ csrf_token() }}">
  <div class="order-2 lg:order-1">
    <div class="flex flex-wrap justify-center gap-2 mb-3 text-xs">
      <button type="button" data-act="mode" class="btn bg-white px-3 py-1">Pratinjau hasil</button>
      <button type="button" data-act="detect" class="btn bg-white px-3 py-1">Deteksi slot otomatis</button>
      <button type="button" data-act="add" class="btn bg-white px-3 py-1">Tambah slot</button>
      <button type="button" data-act="sort" class="btn bg-white px-3 py-1">Urutkan atas → bawah</button>
    </div>
    <div class="relative mx-auto w-full" style="max-width:min(420px, calc((100vh - 27rem) * 2 / 3))">
      <canvas id="feCanvas" width="1200" height="1800" class="w-full aspect-[2/3] rounded-xl border-[3px] border-maroon-950 bg-white touch-none cursor-crosshair"></canvas>
      <div id="feEmpty" class="absolute inset-0 grid place-items-center text-center p-6 font-bold opacity-60 pointer-events-none">Pilih file PNG frame di sebelah kanan.<br>Area foto harus transparan.</div>
    </div>
    <p class="mt-2 text-[11px] leading-snug opacity-70 text-center">Seret di area kosong untuk menggambar slot baru · seret kotak untuk memindah · seret pojok kanan-bawah untuk mengubah ukuran. Foto akan berada <b>di bawah</b> desain frame.</p>
  </div>

  <div class="order-1 lg:order-2 space-y-3">
    <h2 class="font-black text-xl">{{ $editing ? 'Edit frame' : 'Tambah frame baru' }}</h2>
    <label class="block font-bold text-sm">Nama frame <span class="text-maroon-700">*</span>
      <input name="name" value="{{ $frame?->name }}" required maxlength="100" placeholder="contoh: Expo Film Strip" class="mt-1 w-full rounded-xl border-[3px] border-maroon-950 px-3 py-2 font-medium"></label>
    @unless ($editing)
      <label class="block font-bold text-sm">Masukkan ke kegiatan
        <select name="event_id" class="mt-1 w-full rounded-xl border-[3px] border-maroon-950 px-3 py-2 font-medium bg-white">
          <option value="">— Simpan di Bank Frame saja —</option>
          @foreach ($events as $ev)<option value="{{ $ev->id }}" @selected(request('event') == $ev->id)>{{ $ev->name }}</option>@endforeach
        </select></label>
    @endunless
    <label class="block font-bold text-sm">File desain frame {!! $editing ? '<span class="font-medium opacity-60">(kosongkan jika tidak diganti)</span>' : '<span class="text-maroon-700">*</span>' !!}
      <input id="feFile" type="file" accept="image/png" class="mt-1 block w-full text-sm font-medium"></label>
    <details class="text-xs rounded-xl bg-cream border-2 border-maroon-950/30 p-3 space-y-1">
      <summary class="cursor-pointer font-bold">Syarat file desain</summary>
      <div>• PNG, potret 2:3 (ideal 1200×1800 px). Ukuran lain otomatis disesuaikan.</div>
      <div>• Lubang foto <b>transparan</b> (dari Canva: Download → PNG → centang <i>Background transparan</i>).</div>
      <div>• Stiker/hiasan di atas lubang tetap tampil menimpa foto.</div>
    </details>
    <p id="feWarn" class="text-sm font-semibold text-maroon-700 hidden"></p>

    <div>
      <div class="font-bold text-sm mb-1">Slot foto (<span id="feCount">0</span>/10) <span class="font-medium opacity-60">— urutan = urutan foto diambil</span></div>
      <div id="feList" class="space-y-2 overflow-y-auto pr-1" style="max-height:calc(100vh - 33rem);min-height:6rem"></div>
    </div>
    <p id="feErr" class="text-sm font-semibold text-maroon-700 hidden"></p>
    <button id="feSave" class="btn bg-maroon-700 text-cream px-8 py-3 w-full">{{ $editing ? 'Simpan Perubahan' : 'Simpan Frame' }}</button>
  </div>
</form>

@verbatim
<script>
(() => {
  const W = 1200, H = 1800, form = document.getElementById('frameForm'), cv = document.getElementById('feCanvas'), cx = cv.getContext('2d');
  const $ = id => document.getElementById(id), COLORS = ['#f59e0b', '#10b981', '#3b82f6', '#ec4899', '#8b5cf6', '#14b8a6', '#ef4444', '#84cc16', '#f97316', '#06b6d4'];
  const LABELS = { x: 'Kiri', y: 'Atas', w: 'Lebar', h: 'Tinggi', r: 'Miring°' };
  let frame = null, changed = false, slots = JSON.parse(form.dataset.slots || '[]').map(s => ({ x: +s.x, y: +s.y, w: +s.w, h: +s.h, r: +(s.r || 0) }));
  let sel = slots.length ? 0 : -1, preview = false, drag = null;

  function loadImage(src, fromFile) {
    const im = new Image();
    im.onload = () => {
      const c = document.createElement('canvas'); c.width = W; c.height = H; const g = c.getContext('2d');
      const ratio = im.width / im.height, warn = $('feWarn');
      // cover + center crop ke 1200x1800
      const s = Math.max(W / im.width, H / im.height), dw = im.width * s, dh = im.height * s;
      g.drawImage(im, (W - dw) / 2, (H - dh) / 2, dw, dh);
      frame = c; $('feEmpty').classList.add('hidden');
      warn.classList.toggle('hidden', Math.abs(ratio - 2 / 3) < 0.02);
      warn.textContent = `Perhatian: rasio gambar ${im.width}×${im.height} bukan 2:3, sisi yang berlebih dipotong. Sebaiknya export 1200×1800.`;
      if (fromFile) {
        changed = true;
        const holes = detect(true);
        if (!holes) { warn.classList.remove('hidden'); warn.textContent = 'Perhatian: tidak ada area transparan ditemukan. Pastikan PNG di-export dengan background transparan, atau gambar slot manual.'; }
      }
      render();
    };
    im.src = src;
  }

  function detect(silent) {
    if (!frame) return 0;
    const S = 10, gw = W / S, gh = H / S, t = document.createElement('canvas'); t.width = gw; t.height = gh;
    const tg = t.getContext('2d'); tg.drawImage(frame, 0, 0, gw, gh);
    const a = tg.getImageData(0, 0, gw, gh).data, seen = new Uint8Array(gw * gh), found = [];
    for (let i = 0; i < gw * gh; i++) {
      if (seen[i] || a[i * 4 + 3] > 128) continue;
      let q = [i], n = 0, x0 = gw, y0 = gh, x1 = 0, y1 = 0; seen[i] = 1;
      while (q.length) {
        const p = q.pop(), x = p % gw, y = (p / gw) | 0; n++;
        x0 = Math.min(x0, x); x1 = Math.max(x1, x); y0 = Math.min(y0, y); y1 = Math.max(y1, y);
        for (const [dx, dy] of [[1, 0], [-1, 0], [0, 1], [0, -1]]) {
          const nx = x + dx, ny = y + dy, k = ny * gw + nx;
          if (nx >= 0 && ny >= 0 && nx < gw && ny < gh && !seen[k] && a[k * 4 + 3] <= 128) { seen[k] = 1; q.push(k); }
        }
      }
      if (n >= gw * gh * 0.004) found.push({ x: Math.max(0, x0 * S - S), y: Math.max(0, y0 * S - S), w: 0, h: 0, x1: Math.min(W, (x1 + 2) * S), y1: Math.min(H, (y1 + 2) * S), r: 0 });
    }
    found.forEach(s => { s.w = s.x1 - s.x; s.h = s.y1 - s.y; delete s.x1; delete s.y1; });
    if (!found.length) { if (!silent) alert('Tidak ada area transparan ditemukan di PNG ini.'); return 0; }
    slots = sortSlots(found).slice(0, 10); sel = 0; render(); return found.length;
  }

  const sortSlots = arr => arr.sort((p, q) => Math.abs(p.y - q.y) < 60 ? p.x - q.x : p.y - q.y);

  function render() {
    cx.clearRect(0, 0, W, H);
    for (let y = 0; y < H; y += 60) for (let x = 0; x < W; x += 60) { cx.fillStyle = ((x + y) / 60) % 2 ? '#eee' : '#fff'; cx.fillRect(x, y, 60, 60); }
    if (preview) slots.forEach((s, i) => { cx.fillStyle = COLORS[i % 10]; cx.fillRect(s.x, s.y, s.w, s.h); label(s, i, '#fff'); });
    if (frame) cx.drawImage(frame, 0, 0);
    if (!preview) slots.forEach((s, i) => {
      cx.fillStyle = COLORS[i % 10] + (i === sel ? '66' : '33'); cx.fillRect(s.x, s.y, s.w, s.h);
      cx.lineWidth = i === sel ? 10 : 5; cx.strokeStyle = COLORS[i % 10]; cx.strokeRect(s.x, s.y, s.w, s.h);
      cx.fillStyle = COLORS[i % 10]; cx.fillRect(s.x + s.w - 44, s.y + s.h - 44, 44, 44); label(s, i, '#111');
    });
    list();
  }
  function label(s, i, c) { cx.fillStyle = c; cx.font = '900 64px sans-serif'; cx.textAlign = 'center'; cx.textBaseline = 'middle'; cx.fillText('FOTO ' + (i + 1), s.x + s.w / 2, s.y + s.h / 2); }

  function list() {
    $('feCount').textContent = slots.length;
    $('feList').innerHTML = slots.map((s, i) => `
      <div class="rounded-xl border-2 ${i === sel ? 'border-maroon-950 bg-cream' : 'border-maroon-950/20'} p-2 text-xs" data-i="${i}">
        <div class="flex items-center gap-2 font-bold"><span class="w-3 h-3 rounded-full" style="background:${COLORS[i % 10]}"></span>Foto ${i + 1}
          <span class="ml-auto flex gap-2"><button type="button" data-up="${i}" title="Naikkan urutan">↑</button><button type="button" data-del="${i}" class="text-maroon-700 underline">hapus</button></span></div>
        ${i === sel ? `<div class="grid grid-cols-5 gap-1 mt-2">${['x', 'y', 'w', 'h', 'r'].map(k => `<label class="font-bold">${LABELS[k]}<input data-k="${k}" type="number" value="${Math.round(s[k])}" class="w-full rounded border-2 border-maroon-950 px-1 py-0.5 font-medium"></label>`).join('')}</div>` : ''}
      </div>`).join('') || '<p class="text-xs opacity-60">Belum ada slot. Upload PNG transparan atau seret di gambar untuk membuat slot.</p>';
  }

  $('feList').addEventListener('click', e => {
    const t = e.target;
    if (t.dataset.del !== undefined) { slots.splice(+t.dataset.del, 1); sel = Math.min(sel, slots.length - 1); }
    else if (t.dataset.up !== undefined) { const i = +t.dataset.up; if (i > 0) { [slots[i - 1], slots[i]] = [slots[i], slots[i - 1]]; sel = i - 1; } }
    else if (t.closest('[data-i]') && !t.dataset.k) sel = +t.closest('[data-i]').dataset.i; else return;
    render();
  });
  $('feList').addEventListener('change', e => { const k = e.target.dataset.k; if (k && sel >= 0) { slots[sel][k] = +e.target.value || 0; clamp(slots[sel]); render(); } });

  function clamp(s) { s.w = Math.max(40, Math.min(W, s.w)); s.h = Math.max(40, Math.min(H, s.h)); s.x = Math.max(0, Math.min(W - s.w, s.x)); s.y = Math.max(0, Math.min(H - s.h, s.y)); s.r = Math.max(-45, Math.min(45, s.r || 0)); }
  const pt = e => { const r = cv.getBoundingClientRect(); return { x: (e.clientX - r.left) * W / r.width, y: (e.clientY - r.top) * H / r.height }; };

  cv.addEventListener('pointerdown', e => {
    if (preview) return; const p = pt(e); cv.setPointerCapture(e.pointerId);
    for (let i = slots.length - 1; i >= 0; i--) {
      const s = slots[i];
      if (p.x >= s.x + s.w - 70 && p.x <= s.x + s.w + 20 && p.y >= s.y + s.h - 70 && p.y <= s.y + s.h + 20) { sel = i; drag = { t: 'size', i, p, o: { ...s } }; return render(); }
      if (p.x >= s.x && p.x <= s.x + s.w && p.y >= s.y && p.y <= s.y + s.h) { sel = i; drag = { t: 'move', i, p, o: { ...s } }; return render(); }
    }
    if (slots.length >= 10) return alert('Maksimal 10 slot.');
    slots.push({ x: p.x, y: p.y, w: 1, h: 1, r: 0 }); sel = slots.length - 1; drag = { t: 'new', i: sel, p }; render();
  });
  cv.addEventListener('pointermove', e => {
    if (!drag) return; const p = pt(e), s = slots[drag.i], dx = p.x - drag.p.x, dy = p.y - drag.p.y;
    if (drag.t === 'move') { s.x = drag.o.x + dx; s.y = drag.o.y + dy; }
    else if (drag.t === 'size') { s.w = drag.o.w + dx; s.h = drag.o.h + dy; }
    else { s.x = Math.min(p.x, drag.p.x); s.y = Math.min(p.y, drag.p.y); s.w = Math.abs(dx); s.h = Math.abs(dy); }
    if (drag.t !== 'new') clamp(s); render();
  });
  cv.addEventListener('pointerup', () => {
    if (!drag) return; const s = slots[drag.i];
    if (drag.t === 'new' && (s.w < 40 || s.h < 40)) { slots.splice(drag.i, 1); sel = slots.length - 1; } else clamp(s);
    drag = null; render();
  });

  form.addEventListener('click', e => {
    const a = e.target.dataset.act; if (!a) return;
    if (a === 'mode') { preview = !preview; e.target.textContent = preview ? 'Kembali edit slot' : 'Pratinjau hasil'; }
    if (a === 'detect') { if (!frame) return alert('Pilih file PNG dulu.'); if (slots.length && !confirm('Ganti semua slot dengan hasil deteksi otomatis?')) return; detect(false); }
    if (a === 'add') { if (slots.length >= 10) return alert('Maksimal 10 slot.'); slots.push({ x: 300, y: 600, w: 600, h: 400, r: 0 }); sel = slots.length - 1; }
    if (a === 'sort') { slots = sortSlots(slots); sel = 0; }
    render();
  });
  $('feFile').addEventListener('change', e => { const f = e.target.files[0]; if (f) loadImage(URL.createObjectURL(f), true); });

  const blob = (c, w, h) => new Promise(r => { const t = document.createElement('canvas'); t.width = w; t.height = h; t.getContext('2d').drawImage(c, 0, 0, w, h); t.toBlob(r, 'image/png'); });
  form.addEventListener('submit', async e => {
    e.preventDefault(); const err = $('feErr'), btn = $('feSave'); err.classList.add('hidden');
    const fail = m => { err.textContent = m; err.classList.remove('hidden'); };
    if (!frame) return fail('Pilih file PNG frame dulu.');
    if (!slots.length) return fail('Tambahkan minimal 1 slot foto.');
    const fd = new FormData(form); fd.delete('image');
    fd.append('_token', form.dataset.csrf);
    if (form.dataset.method === 'PUT') fd.append('_method', 'PUT');
    fd.append('slots', JSON.stringify(slots.map(s => ({ x: Math.round(s.x), y: Math.round(s.y), w: Math.round(s.w), h: Math.round(s.h), r: +(+s.r || 0).toFixed(1) }))));
    if (changed) { fd.append('image', await blob(frame, W, H), 'frame.png'); fd.append('thumb', await blob(frame, 400, 600), 'thumb.png'); }
    btn.disabled = true; btn.textContent = 'Menyimpan…';
    try {
      const r = await fetch(form.dataset.action, { method: 'POST', body: fd, headers: { Accept: 'application/json' } });
      const j = await r.json().catch(() => ({}));
      if (!r.ok) throw new Error(Object.values(j.errors || {})[0]?.[0] || j.message || 'Gagal menyimpan.');
      location.href = j.redirect;
    } catch (x) { fail(x.message); btn.disabled = false; btn.textContent = 'Coba Simpan Lagi'; }
  });

  if (form.dataset.image) loadImage(form.dataset.image, false); else render();
})();
</script>
@endverbatim
