# Entity Relationship Diagram (ERD) — NutriGen

Dokumen ini menjelaskan rancangan basis data relasional aplikasi **NutriGen** (Platform Pemantauan Gizi Balita & Deteksi Dini Stunting berbasis Posyandu/Puskesmas) untuk **Project Akhir Praktikum Laravel — UAS Pemrograman Web**.

Aplikasi menggunakan **12 tabel domain** yang saling berelasi di database MySQL (`nutrigen_mod`), lengkap dengan `foreign key constraints`, `soft deletes`, dan enkripsi kolom sensitif (PII) pada lapisan model.

---

## 1. Diagram ERD (Mermaid)

```mermaid
erDiagram
    users ||--o| puskesmas : "memiliki profil (1:1)"
    users ||--o| kaders : "memiliki profil (1:1)"
    users ||--o| orang_tuas : "memiliki profil (1:1)"
    users ||--o{ sesi_posyandus : "membuka sesi (1:N)"
    users ||--o{ pengukurans : "memvalidasi via validated_by (1:N)"
    users ||--o{ audit_logs : "mencatat aktivitas (1:N)"

    puskesmas ||--o{ posyandus : "membina (1:N)"

    posyandus ||--o{ kaders : "menugaskan (1:N)"
    posyandus ||--o{ balitas : "mendaftar (1:N)"
    posyandus ||--o{ jadwals : "menjadwalkan (1:N)"
    posyandus ||--o{ sesi_posyandus : "mengadakan sesi (1:N)"

    orang_tuas ||--o{ balitas : "memiliki anak (1:N)"
    orang_tuas ||--o{ notification_logs : "menerima notifikasi (1:N)"

    kaders ||--o{ pengukurans : "mencatat ukur (1:N)"
    kaders ||--o{ jadwals : "mengelola jadwal (1:N)"

    balitas ||--o{ pengukurans : "memiliki riwayat ukur (1:N)"

    sesi_posyandus ||--o{ pengukurans : "mengelompokkan (1:N)"

    pengukurans ||--o{ notification_logs : "memicu notifikasi (1:N)"

    users {
        bigint id PK
        string name
        string email UK
        timestamp email_verified_at
        string password
        enum role "super_admin, puskesmas, kader, ibu"
        timestamp deleted_at
    }

    puskesmas {
        bigint id PK
        bigint user_id FK
        string nama
        string kode_faskes UK
        text alamat
        string kepala_puskesmas
        string no_telp "encrypted"
        string kecamatan
        string kabupaten_kota
        string provinsi
    }

    posyandus {
        bigint id PK
        bigint puskesmas_id FK
        string nama
        string desa_kelurahan
        text alamat
        timestamp deleted_at
    }

    kaders {
        bigint id PK
        bigint user_id FK
        bigint posyandu_id FK
        string nama
        string no_hp "encrypted"
    }

    orang_tuas {
        bigint id PK
        bigint user_id FK
        text no_kk "encrypted"
        text nik_ayah "encrypted"
        text nik_ibu "encrypted"
        string nama_ibu
        string nama_ayah
        string pekerjaan_ayah
        string pekerjaan_ibu
        string no_hp_whatsapp UK
        text alamat
        string kecamatan
    }

    balitas {
        bigint id PK
        bigint orang_tua_id FK
        bigint posyandu_id FK
        text nik "encrypted"
        text no_bpjs "encrypted"
        string nama
        enum jenis_kelamin "L, P"
        date tanggal_lahir
        decimal berat_lahir
        decimal panjang_lahir
        decimal lingkar_kepala_lahir
        timestamp deleted_at
    }

    sesi_posyandus {
        bigint id PK
        bigint posyandu_id FK
        bigint kader_id FK "-> users.id"
        int bulan
        int tahun
        int total_sasaran
        int total_terukur
        int total_absen
        decimal persentase_kehadiran
        text catatan_kader
        enum status "draft, dikirim, selesai_verifikasi"
        datetime tanggal_kirim
    }

    pengukurans {
        bigint id PK
        bigint sesi_posyandu_id FK
        bigint balita_id FK
        bigint kader_id FK
        date tanggal_ukur
        int umur_bulan
        decimal berat_badan
        decimal tinggi_badan
        decimal lingkar_kepala
        boolean asi_eksklusif
        decimal z_score_bbu
        decimal z_score_tbu
        decimal z_score_bbt
        string status_gizi
        string status_bbt
        string status_tbu
        string status_bbu
        string status_kenaikan
        string rekomendasi_pmt
        boolean is_susulan
        enum status_validasi "draft, pending, approved, rejected"
        text catatan_validator
        text catatan_kader
        bigint validated_by FK "-> users.id"
        timestamp validated_at
        timestamp deleted_at
    }

    jadwals {
        bigint id PK
        bigint posyandu_id FK
        bigint kader_id FK
        string judul
        string lokasi
        date tanggal
        time waktu_mulai
        time waktu_selesai
        text catatan
        string status "akan_datang, selesai, dibatalkan"
        timestamp deleted_at
    }

    notification_logs {
        bigint id PK
        bigint orang_tua_id FK
        bigint pengukuran_id FK
        string channel "whatsapp"
        string status "sent, failed"
        text payload
        text response_body
    }

    audit_logs {
        bigint id PK
        bigint user_id FK
        string action "create, update, delete, login"
        string model_type
        bigint model_id
        string description
        string ip_address
    }

    settings {
        bigint id PK
        string key UK
        text value
    }
```

---

## 2. Deskripsi Tabel & Relasi

| No | Nama Tabel | Model Eloquent | Fungsi Utama | Relasi Foreign Key |
| --- | --- | --- | --- | --- |
| 1 | `users` | `App\Models\User` | Akun autentikasi & otorisasi berbasis role (`super_admin`, `puskesmas`, `kader`, `ibu`). | — |
| 2 | `puskesmas` | `App\Models\Puskesmas` | Data master fasilitas kesehatan tingkat pertama (Puskesmas) beserta wilayah kerja. | `user_id` -> `users.id` (`nullOnDelete`) |
| 3 | `posyandus` | `App\Models\Posyandu` | Unit Posyandu di bawah binaan masing-masing Puskesmas. | `puskesmas_id` -> `puskesmas.id` (`cascadeOnDelete`) |
| 4 | `kaders` | `App\Models\Kader` | Profil petugas kader Posyandu yang melakukan penimbangan dan pencatatan. | `user_id` -> `users.id`, `posyandu_id` -> `posyandus.id` (`cascadeOnDelete`) |
| 5 | `orang_tuas` | `App\Models\OrangTua` | Data orang tua/wali balita serta nomor WhatsApp penerima laporan KIA. | `user_id` -> `users.id` (`nullOnDelete`) |
| 6 | `balitas` | `App\Models\Balita` | Master data balita (identitas, jenis kelamin, tanggal lahir, dan ukuran saat lahir). | `orang_tua_id` -> `orang_tuas.id`, `posyandu_id` -> `posyandus.id` (`cascadeOnDelete`) |
| 7 | `sesi_posyandus` | `App\Models\SesiPosyandu` | Rekap sesi penimbangan bulanan per Posyandu sebelum/sesudah dikirim ke Puskesmas. | `posyandu_id` -> `posyandus.id`, `kader_id` -> `users.id` (`cascadeOnDelete`) |
| 8 | `pengukurans` | `App\Models\Pengukuran` | Data pengukuran antropometri, hasil perhitungan Z-Score WHO 2006, dan status validasi klinis. | `balita_id` -> `balitas.id`, `kader_id` -> `kaders.id`, `sesi_posyandu_id` -> `sesi_posyandus.id`, `validated_by` -> `users.id` |
| 9 | `jadwals` | `App\Models\Jadwal` | Jadwal kegiatan Posyandu (lokasi, tanggal, jam mulai/selesai, dan status). | `posyandu_id` -> `posyandus.id` (`cascadeOnDelete`), `kader_id` -> `kaders.id` (`set null`) |
| 10 | `notification_logs` | `App\Models\NotificationLog` | Riwayat pengiriman notifikasi WhatsApp (pengingat jadwal & tautan Buku KIA ibu). | `orang_tua_id` -> `orang_tuas.id` (`nullOnDelete`), `pengukuran_id` -> `pengukurans.id` (`cascadeOnDelete`) |
| 11 | `audit_logs` | `App\Models\AuditLog` | Jejak aktivitas pengguna untuk pemantauan keamanan oleh Super Admin. | `user_id` -> `users.id` (`nullOnDelete`) |
| 12 | `settings` | `App\Models\Setting` | Penyimpanan konfigurasi sistem nasional dalam format `key-value`. | — |

---

## 3. Kardinalitas Relasi Utama

1. **One-to-One (`1:1`)**
   - `users` ↔ `puskesmas` (`User::puskesmas()`, `Puskesmas::user()`)
   - `users` ↔ `kaders` (`User::kader()`, `Kader::user()`)
   - `users` ↔ `orang_tuas` (`User::orangTua()`, `OrangTua::user()`)

2. **One-to-Many (`1:N`)**
   - `puskesmas` → `posyandus` (`Puskesmas::posyandus()`, `Posyandu::puskesmas()`)
   - `posyandus` → `kaders` (`Posyandu::kaders()`, `Kader::posyandu()`)
   - `posyandus` → `balitas` (`Posyandu::balitas()`, `Balita::posyandu()`)
   - `posyandus` → `jadwals` (`Posyandu::jadwals()`, `Jadwal::posyandu()`)
   - `orang_tuas` → `balitas` (`OrangTua::balitas()`, `Balita::orangTua()`)
   - `balitas` → `pengukurans` (`Balita::pengukurans()`, `Pengukuran::balita()`)
   - `kaders` → `pengukurans` (`Kader::pengukurans()`, `Pengukuran::kader()`)
   - `sesi_posyandus` → `pengukurans` (`SesiPosyandu::pengukurans()`, `Pengukuran::sesiPosyandu()`)
   - `pengukurans` → `notification_logs` (`NotificationLog::pengukuran()`)
   - `users` → `audit_logs` (`AuditLog::user()`)

3. **Relasi Tidak Langsung (`HasManyThrough`)**
   - `puskesmas` → `balitas` melalui `posyandus` (`Puskesmas::balitas()`)
   - `posyandus` → `pengukurans` melalui `balitas` (`Posyandu::pengukurans()`)

---

## 4. Kesesuaian Ketentuan Project UAS

- **Framework**: Laravel 10 (PHP 8.3) + Blade + Tailwind CSS + Alpine.js + Vite.
- **Arsitektur MVC**: Model di `app/Models/`, View di `resources/views/`, Controller di `app/Http/Controllers/` (`SuperAdmin`, `Puskesmas`, `Kader`, `PortalIbu`, `Auth`, `Profile`).
- **Autentikasi**: Login, Logout, Reset Password, dan proteksi role (`CheckRole` middleware) serta Signed URL untuk Portal Ibu.
- **Operasi CRUD**: CRUD lengkap untuk data **Balita**, **Pengukuran**, **Jadwal Posyandu**, **Posyandu**, **Kader**, **Puskesmas**, dan **Pengaturan**.
- **Basis Data Relasional**: 12 tabel domain saling berelasi (melebihi syarat minimal 3 tabel).
