# PRD Revisi 1: Multi Kegiatan, Aturan Take Baru & Live Photo

**Produk:** Web Photobooth (Laravel 12) · D3 Digital Accounting, Telkom University
**Dokumen induk:** `PRD-Photobooth-Expo-Capstone.md` (v1.0)
**Versi:** 1.1 · 11 Desember 2026
**Status:** Draft (tahap desain, belum diimplementasi)

---

## 1. Product

### 1.1 Problem
1. Saat ini aplikasi hanya untuk satu acara (Expo Capstone). Judul di layar awal ditulis langsung di kode, dan semua frame aktif tampil bersamaan. Kalau prodi memakai booth untuk acara lain (Campus Visit, Wisuda, Dies Natalis, PKKMB, dll.), harus ada yang mengubah kode.
2. Admin tidak bisa mengelompokkan frame per acara. Akibatnya frame dari acara lain ikut muncul di kiosk.
3. Aturan take sekarang (8x take tetap, 5 detik, 3x retake) terlalu lama untuk antrean. Jumlah take juga tidak menyesuaikan jumlah slot frame.
4. Foto bergerak yang ada sekarang hanya berupa GIF dari 1 detik terakhir hitung mundur. Pengunjung ingin "Live Photo" seperti di HP: video pendek yang terasa hidup.

### 1.2 Solusi
- **Modul Kegiatan:** admin membuat kegiatan, memberi kategori, lalu memilih frame untuk kegiatan itu dan menandai mana yang tampil. Admin mengaktifkan satu kegiatan, dan kiosk otomatis berganti judul, subjudul, tanggal, dan warna aksen sesuai kegiatan tersebut.
- **Aturan take dinamis:** jumlah take = jumlah slot frame + 2, hitung mundur 3 detik, retake 2x.
- **Live Photo:** setiap take merekam video pendek. Hasil akhirnya berupa **video Live Frame (MP4/WebM)** dan **GIF**, keduanya bisa diunduh lewat QR.

### 1.3 Target User
| User | Perubahan |
|---|---|
| Admin | Mengelola kegiatan, kategori, frame per kegiatan, dan kegiatan aktif |
| Operator | Tidak berubah. Kiosk otomatis mengikuti kegiatan aktif |
| Pengunjung | Take lebih cepat dan mendapat Live Photo |

### 1.4 Tujuan
1. Satu instalasi bisa dipakai untuk banyak acara **tanpa mengubah kode**.
2. Ganti acara cukup dengan **satu klik "Aktifkan"** di admin.
3. Satu sesi foto (4 slot) selesai dalam **≤ 2 menit**.
4. Setiap sesi menghasilkan **foto + Live Photo (video) + GIF**.

### 1.5 Di Luar Scope
- Beberapa kegiatan aktif bersamaan di kiosk yang sama. v1.1 hanya mendukung satu kegiatan aktif per instalasi.
- Upload video/musik latar untuk Live Photo.
- Penjadwalan otomatis kegiatan (aktif sendiri berdasarkan tanggal). Masuk backlog.

---

## 2. Feature

### 2.1 Modul Kegiatan (Admin)

**A. Kategori Kegiatan** (CRUD sederhana)
- Contoh: *Expo*, *Campus Visit*, *Wisuda*, *Seminar*, *Internal Prodi*.
- Atribut: nama, warna aksen (hex), ikon/emoji (opsional).
- Kategori dipakai untuk mengelompokkan kegiatan dan memberi tema warna default di kiosk.

**B. Kegiatan** (CRUD)
| Field | Keterangan |
|---|---|
| Nama kegiatan | contoh: "Expo Capstone Project 2026", tampil sebagai **judul utama** kiosk |
| Kategori | relasi ke kategori |
| Subjudul / tagline | contoh: "Explore Limits" |
| Tanggal & lokasi | contoh: "Selasa, 15 Desember 2026 · Gedung TULT" |
| Hashtag | contoh: `#ExpoCapstone2026`, tampil di halaman download |
| Warna aksen | default dari kategori, bisa diganti |
| Logo/banner (opsional) | tampil di layar awal; jika kosong pakai logo prodi |
| Status | `aktif` / `nonaktif` (on/off tampilan kiosk) |

**C. Frame per Kegiatan**
- Di halaman detail kegiatan, admin memilih frame dari **Bank Frame** (semua frame yang pernah diupload) lalu memasukkannya ke kegiatan.
- Satu frame **boleh dipakai di beberapa kegiatan** (relasi many-to-many).
- Per kegiatan, setiap frame punya:
  - **Toggle Tampil / Sembunyi**: hanya frame yang ditampilkan yang muncul di kiosk.
  - **Urutan tampil**: drag untuk mengurutkan.
- Upload frame baru bisa langsung dimasukkan ke kegiatan yang sedang dibuka.

**D. Aktifkan Kegiatan**
- Tombol **"Aktifkan di Kiosk"** di daftar kegiatan.
- **Hanya satu kegiatan aktif.** Mengaktifkan kegiatan B otomatis membuat kegiatan A **nonaktif (off)**. Artinya A hanya tidak tampil di kiosk. Kegiatan A **tidak dianggap selesai**: datanya, frame-nya, dan galerinya tetap ada, dan A bisa diaktifkan lagi kapan saja.
- **QR kegiatan yang nonaktif tetap berfungsi.** Halaman download sesi-sesi kegiatan A tetap bisa dibuka sampai masa berlaku link habis (7 hari sejak foto diambil).
- Saat diaktifkan, kiosk berganti **otomatis** dalam ≤ 30 detik tanpa reload manual. Kiosk mengecek `/kiosk/active-event` secara berkala, dan perubahan hanya diterapkan ketika kiosk sedang di **layar awal**, supaya sesi yang sedang berjalan tidak terganggu.
- Kegiatan tidak bisa diaktifkan jika belum punya minimal **1 frame yang ditampilkan** (validasi).

**E. Tampilan Kiosk mengikuti Kegiatan Aktif**
- Layar awal menampilkan nama kegiatan, subjudul, tanggal/lokasi, warna aksen, dan logo/banner.
- Layar Pilih Frame hanya menampilkan frame kegiatan aktif yang di-toggle **Tampil**, sesuai urutan.
- Halaman download (QR) menampilkan nama kegiatan dan hashtag dari **kegiatan saat sesi itu dibuat**, bukan kegiatan yang aktif sekarang.
- Jika tidak ada kegiatan aktif, kiosk menampilkan layar "Booth belum dibuka" untuk operator.

**F. Galeri & Statistik per Kegiatan**
- Filter galeri berdasarkan kegiatan, ditambah pencarian nama yang sudah ada.
- Dashboard: statistik kegiatan aktif (jumlah sesi, foto, frame terpopuler) dan ringkasan per kegiatan.
- Download ZIP semua foto per kegiatan.

### 2.2 Aturan Take Baru
| Aturan | Lama | **Baru** |
|---|---|---|
| Hitung mundur per take | 5 detik | **3 detik** |
| Jumlah take | 8 (tetap) | **jumlah slot frame + 2** |
| Retake | 3x | **2x per sesi** |

| Frame | Slot | **Take** | Retake |
|---|---|---|---|
| 4 foto | 4 | **6x** | 2x |
| 6 foto | 6 | **8x** | 2x |
| 8 foto | 8 | **10x** | 2x |

- Rumus disimpan sebagai setting: `extra_takes = 2`, sehingga take = `slot + extra_takes` dengan **batas maksimal 12**.
- Admin bisa mengatur `countdown_seconds` (1–30), `extra_takes` (0–4), dan `max_retakes` (0–10) **per kegiatan**. Nilai default diambil dari pengaturan global.
- Nilai-nilai ini disalin ke sesi saat sesi dibuat, jadi sesi yang sedang berjalan tidak berubah.
- Layar instruksi dan layar foto otomatis menampilkan angka sesuai aturan, misalnya "6x jepret otomatis · 3 detik · retake 2x".
- Retake tetap bisa dilakukan untuk foto mana pun di layar Atur Foto. Pengunjung memilih foto terbaik untuk setiap slot dari semua take.

### 2.3 Live Photo
**Konsep:** seperti Live Photo di HP, setiap jepretan juga menyimpan **video pendek ±1,5 detik** (1 detik sebelum hingga 0,5 detik sesudah jepret).

| Output | Isi | Format | Ukuran target |
|---|---|---|---|
| **Foto** (sudah ada) | Frame + foto diam | JPG 1200×1800 | < 2 MB |
| **Live Frame** (baru) | Frame dengan setiap slot memutar video Live-nya, berulang 3x (±4,5 detik) | **MP4 (H.264)**, fallback WebM | 720×1080, < 8 MB |
| **GIF** (sudah ada, disesuaikan) | Versi ringan dari Live Frame, boomerang | GIF 480×720 | < 3 MB |
| **Live per take** (opsional) | Klip video mentah setiap take | MP4/WebM | per klip < 1 MB |

**Alur teknis (di browser kiosk):**
1. Selama sesi, `MediaRecorder` merekam stream kamera **terus-menerus** dalam buffer bergulir (ring buffer).
2. Saat jepret, potong klip dari −1 detik sampai +0,5 detik, lalu simpan sebagai klip take ke-N.
3. Di layar Atur Foto, slot yang sedang dipilih memutar Live-nya saat preview disentuh lama (tahan = putar), seperti di iPhone.
4. Saat Selesai, kiosk merender **Live Frame**:
   - Setiap slot digambar di canvas dari klip videonya, mengikuti zoom/geser/filter yang sama.
   - Overlay frame ditaruh di atasnya.
   - Hasil `canvas.captureStream()` direkam dengan `MediaRecorder` (MP4 jika browser mendukung, jika tidak WebM).
5. Upload Live Frame dan GIF ke server bersama foto final.
6. Jika browser tidak mendukung perekaman video, fitur Live otomatis nonaktif. Foto dan GIF tetap jalan.

**Tampilan:**
- Layar hasil kiosk punya tab **📷 Foto / ✨ Live / 🎞 GIF**.
- Halaman download QR punya bagian **"Live Photo"** dengan video autoplay (muted, loop) + tombol **Download Video** dan **Download GIF**.
- Admin bisa menyalakan/mematikan Live Photo per kegiatan, karena di laptop yang lemah render video bisa lambat.

### 2.4 Role & Permission (tambahan)
| Permission | Operator | Admin |
|---|:-:|:-:|
| CRUD kategori & kegiatan | – | ✓ |
| Atur frame per kegiatan (tambah, tampil/sembunyi, urutan) | – | ✓ |
| Aktifkan kegiatan di kiosk | – | ✓ |
| Atur aturan take & Live Photo per kegiatan | – | ✓ |
| Melihat kegiatan aktif saat membuka kiosk | ✓ | ✓ |
| Galeri per kegiatan | sesi hari ini (kegiatan aktif) | semua |

### 2.5 Workflow
**Admin menyiapkan kegiatan:**
```
Buat kategori (sekali) → Buat kegiatan (judul, tanggal, warna, hashtag)
→ Tambah frame dari Bank Frame / upload baru → Toggle Tampil + urutkan
→ Atur take/retake/Live (opsional) → [Aktifkan di Kiosk]
→ Kiosk otomatis berganti judul & daftar frame
```

**Sesi pengunjung (diperbarui):**
```
Layar awal (judul kegiatan aktif) → Isi nama → Pilih frame (frame kegiatan aktif)
→ Instruksi ("6x jepret · 3 detik · retake 2x")
→ Take 1..(slot+2): countdown 3 dtk → jepret + klip Live
→ Atur Foto: pilih foto per slot, zoom/geser, retake (maks 2x), tahan untuk melihat Live
→ Selesai: render Foto + Live Frame + GIF → upload
→ QR (1 QR = 1 sesi, berlaku 7 hari) → halaman download: Foto, Live, GIF
```

### 2.6 Data Model (perubahan)
**event_categories** (baru): id, name, accent_color, icon, timestamps

**events** (baru)
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint | |
| event_category_id | FK | |
| name | string(120) | wajib, judul kiosk |
| slug | string | unik |
| tagline | string nullable | |
| date_text | string nullable | contoh "Selasa, 15 Desember 2026" |
| location | string nullable | |
| hashtag | string nullable | |
| accent_color | string(7) nullable | override warna kategori |
| banner_path | string nullable | |
| is_active | boolean | on/off tampilan kiosk; hanya 1 yang true |
| countdown_seconds | tinyint nullable | null = pakai global |
| extra_takes | tinyint nullable | null = pakai global (2) |
| max_retakes | tinyint nullable | null = pakai global (2) |
| live_enabled | boolean | default true |
| activated_at | datetime nullable | |

**event_frame** (pivot baru): event_id, frame_id, is_visible (bool), sort_order, unik (event_id, frame_id)

**frames**: kolom `is_active` tetap ada sebagai saklar global (frame rusak/arsip). Tampil di kiosk = `frames.is_active` **dan** `event_frame.is_visible`.

**photo_sessions** (tambah kolom): `event_id` FK, `extra_takes`, `live_path` nullable. Kolom `max_takes` diganti menjadi jumlah take hasil hitungan (slot + extra).

**photos** (tambah kolom): `live_clip_path` nullable.

**settings** (global default): `countdown_seconds=3`, `extra_takes=2`, `max_retakes=2`, `live_enabled=true`. Key `max_takes` dihapus.

**Migrasi data lama:** buat kategori "Expo" dan kegiatan "Expo Capstone Project 2026" (`is_active = true`). Kegiatan ini diisi semua frame yang ada sekarang, lalu semua sesi lama dihubungkan ke kegiatan tersebut.

### 2.7 Business Rules
1. Hanya **satu** kegiatan dengan `is_active = true`. Aktivasi dibungkus transaksi DB supaya tidak ada dua kegiatan aktif. Kegiatan lain cukup di-*off*, bukan diselesaikan, dan bisa di-*on*-kan lagi.
1a. Status kegiatan **tidak memengaruhi QR/halaman download**. Link sesi hanya mengikuti masa berlaku 7 hari, bukan status kegiatan.
2. Kegiatan aktif wajib punya ≥ 1 frame yang tampil dan aktif.
3. Frame yang sedang dipakai di sesi `in_progress` tidak boleh dihapus, hanya disembunyikan.
4. `total_takes = min(slot_count + extra_takes, 12)` dan selalu ≥ `slot_count`.
5. Retake maksimal `max_retakes` (default **2**) per sesi. Server menolak dengan 422 jika jatah habis.
6. Hitung mundur default **3 detik**.
7. Sesi menyimpan `event_id` saat dibuat. Mengganti kegiatan aktif tidak mengubah sesi lama maupun halaman download-nya.
8. Live Photo bersifat opsional: kegagalan render Live tidak boleh menggagalkan penyimpanan foto final.
9. Semua file Live ikut terhapus saat sesi kedaluwarsa (7 hari) atau dihapus admin.

---

## 3. Technical

### 3.1 Stack (tetap)
Laravel 12 · PHP 8.2 · SQLite (dev) / MySQL 8 (produksi) · Blade + Alpine.js · Tailwind.

**Tambahan:**
- **MediaRecorder API + `canvas.captureStream()`** (browser) untuk Live Photo. Chrome versi terbaru mendukung `video/mp4`, dengan fallback `video/webm`.
- **gifenc** (sudah dipakai) untuk GIF.
- (Opsional, server) **FFmpeg** untuk mengonversi WebM → MP4 jika laptop kiosk hanya menghasilkan WebM, supaya video bisa diputar di iPhone. Proses lewat Laravel Queue job `ConvertLiveToMp4`.

### 3.2 Endpoint baru / berubah
| Method | URL | Keterangan |
|---|---|---|
| GET | `/kiosk/active-event` | JSON kegiatan aktif + frame tampil (untuk polling kiosk) |
| POST | `/kiosk/sessions` | + `event_id` otomatis dari kegiatan aktif |
| POST | `/kiosk/sessions/{token}/take` | + field opsional `live_clip` (video) |
| POST | `/kiosk/sessions/{token}/finish` | + field opsional `live` (video), `gif` |
| GET | `/p/{token}/live` | download video Live Frame |
| CRUD | `/admin/categories` | kategori kegiatan |
| CRUD | `/admin/events` | kegiatan |
| POST | `/admin/events/{event}/frames` | tambah frame ke kegiatan |
| PATCH | `/admin/events/{event}/frames/{frame}` | toggle tampil, urutan |
| POST | `/admin/events/{event}/activate` | aktifkan kegiatan |

### 3.3 Komponen
- `EventService::activate(Event)`: dalam transaksi, set `is_active = false` untuk kegiatan lain, lalu set kegiatan ini `is_active = true` dan isi `activated_at`. Tidak ada status selesai.
- `PhotoSessionService`: hitung `total_takes` dari slot + `extra_takes` kegiatan. Simpan `live_clip` per take dan `live` final.
- `EventPolicy`, `EventCategoryPolicy` (admin only).
- Kiosk (Alpine):
  - Modul `liveRecorder` (ring buffer, potong klip).
  - `renderLiveFrame()` (canvas + MediaRecorder).
  - Polling kegiatan aktif setiap 30 detik ketika berada di layar awal.

### 3.4 Storage
```
sessions/{token}/final.jpg
sessions/{token}/live.mp4        (atau .webm)
sessions/{token}/live.gif
sessions/{token}/raw/{n}.jpg
sessions/{token}/clips/{n}.webm
events/{id}/banner.png
```
Perkiraan ukuran per sesi ±10–15 MB. Untuk 500 sesi per acara ≈ 7,5 GB, jadi pastikan disk laptop/server cukup. Scheduler tetap menghapus sesi setelah 7 hari.

### 3.5 Deployment
- Jalankan `php artisan migrate` (ada migrasi data lama → kegiatan "Expo Capstone Project 2026").
- Jika memakai FFmpeg: install FFmpeg di server/laptop dan jalankan `php artisan queue:work`.
- Kiosk wajib Chrome versi terbaru (untuk MediaRecorder MP4), lewat HTTPS atau localhost.

### 3.6 Project Rules (untuk AI Agent)
```
STACK: Laravel 12 • PHP 8.2 • SQLite/MySQL • Blade + Alpine.js • Tailwind

RULES
✓ Ikuti arsitektur yang ada (Service class, Policy, Form Request/validate)
✓ Migration baru, jangan ubah migration lama; sertakan migrasi data "Expo Capstone Project 2026"
✓ Aturan take/retake/countdown dibaca dari kegiatan → fallback setting global, jangan hardcode
✓ Live Photo harus "fail-safe": error Live tidak boleh menggagalkan foto final
✓ Jangan ubah file yang tidak terkait
✓ Tulis test untuk aturan bisnis (aktivasi tunggal, rumus take, retake 2x, filter frame per kegiatan)
```

**Urutan implementasi:**
1. Migration + model (kategori, kegiatan, pivot, kolom sesi) + migrasi data
2. `EventService` + Policy + halaman admin (kategori, kegiatan, frame per kegiatan, aktivasi)
3. Kiosk mengambil kegiatan aktif (judul, frame, aturan take) + polling
4. Aturan take baru (slot + 2, 3 detik, retake 2x)
5. Live Photo: ring buffer klip → render Live Frame → upload → halaman download
6. Galeri/statistik per kegiatan + ZIP
7. Test + UAT

---

## 4. Quality

### 4.1 Validation
| Input | Aturan |
|---|---|
| Kategori nama | required, max:60, unique |
| Kegiatan nama | required, max:120 |
| accent_color | nullable, regex `^#[0-9a-fA-F]{6}$` |
| banner | nullable, image, max:3MB |
| countdown_seconds | nullable, integer, 1–30 |
| extra_takes | nullable, integer, 0–4 |
| max_retakes | nullable, integer, 0–10 |
| Aktivasi | ditolak jika kegiatan tidak punya frame tampil |
| live_clip | nullable, file, mimetypes video/webm, video/mp4, max 3MB |
| live (final) | nullable, file, mimetypes video/webm, video/mp4, max 20MB |

### 4.2 Testing
**Feature test:**
- Mengaktifkan kegiatan B membuat kegiatan A off (selalu tepat 1 aktif), dan A bisa diaktifkan lagi.
- QR/halaman download sesi milik kegiatan yang sudah off tetap 200 (selama < 7 hari).
- Kegiatan tanpa frame tampil gagal diaktifkan (422).
- `/kiosk/active-event` hanya mengembalikan frame dengan `is_visible = true` dan `frames.is_active = true`, sesuai urutan.
- Frame 4 slot → `total_takes = 6`; 6 slot → 8; 8 slot → 10.
- Take ke-(slot+3) ditolak.
- Default countdown = 3 detik; override per kegiatan dipakai jika diisi.
- Retake ke-1 dan ke-2 berhasil, retake ke-3 → 422.
- Sesi menyimpan `event_id`, dan halaman download tetap menampilkan nama kegiatan lama setelah kegiatan aktif diganti.
- Finish dengan `live` + `gif` → file tersimpan, `/p/{token}/live` 200.
- Finish **tanpa** live tetap berhasil (fail-safe).
- Operator mengakses `/admin/events` → 403.
- Migrasi data: setelah migrate, ada 1 kegiatan aktif berisi semua frame lama.

**Manual/UAT:**
- Ganti kegiatan aktif di admin dan pastikan kiosk berganti judul ≤ 30 detik saat di layar awal, tetapi tidak berganti saat ada sesi berjalan.
- Live Photo di laptop booth: cek durasi render (target ≤ 8 detik) dan pemutaran di Android & iPhone.
- Uji penuh frame 4/6/8 slot dengan hitung mundur 3 detik.

### 4.3 Security
- Semua route kegiatan/kategori di belakang `auth` + `role:admin` + Policy.
- Upload video dibatasi MIME dan ukuran, disimpan dengan nama acak buatan server.
- Banner kegiatan divalidasi sebagai gambar.
- Teks kegiatan (judul, tagline, hashtag) selalu di-escape di Blade (`{{ }}`), tidak pernah `{!! !!}`.
- Rate limit endpoint upload `take` dan `finish` (sudah ada) dinaikkan untuk ukuran video.
- File Live ikut terhapus oleh scheduler (7 hari) dan saat admin menghapus sesi.

---

## 5. Estimasi
| Tahap | Perkiraan |
|---|---|
| Modul kegiatan + admin + migrasi data | 1 hari |
| Kiosk mengikuti kegiatan aktif + aturan take baru | 0,5 hari |
| Live Photo (rekam, render, upload, download) | 1–1,5 hari |
| Galeri/statistik per kegiatan + test + UAT | 0,5–1 hari |
| **Total** | **3–4 hari kerja** |

## 6. Pertanyaan Terbuka
1. Apakah perlu fitur **duplikat kegiatan** (salin frame & pengaturan) untuk acara rutin?
2. Live Photo: apakah perlu musik/jingle latar di video Live Frame?
3. Apakah judul kegiatan juga perlu dicetak otomatis di frame (teks dinamis), atau cukup di layar kiosk dan halaman download?
