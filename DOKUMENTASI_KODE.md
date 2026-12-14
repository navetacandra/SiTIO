# Dokumentasi Kode & Desain Sistem Komprehensif — SiTIO PNJ

> **Sistem Terpusat International Office (SiTIO)** — Politeknik Negeri Jakarta (PNJ)  
> **Stack Utama:** PHP Native (8.2+, `strict_types=1`), PostgreSQL (PDO `pdo_pgsql`), Apache (`mod_rewrite`), HTML5/CSS3 Native, Vanilla JavaScript, Chart.js 4.6.1, SweetAlert2 v11  
> **Cakupan Audit:** 134 file sumber aktif (23.034 baris fisik) + aset statis, template surat, konfigurasi Git/Prettier/Husky, dan prototipe `design/`.

---

## Daftar Isi

1. [Desain Sistem Lengkap (Arsitektur & Keamanan)](#1-desain-sistem-lengkap)
   - [1.1 Ringkasan Sistem & Lingkup Bisnis](#11-ringkasan-sistem--lingkup-bisnis)
   - [1.2 Stack Teknologi & Dependensi Eksternal](#12-stack-teknologi--dependensi-eksternal)
   - [1.3 Arsitektur Sistem Tingkat Tinggi](#13-arsitektur-sistem-tingkat-tinggi)
   - [1.4 Arsitektur Keamanan & Kontrol Akses (RBAC + Storage)](#14-arsitektur-keamanan--kontrol-akses)
   - [1.5 Desain Sistem Frontend & UI/UX (`style.css`)](#15-desain-sistem-frontend--uiux)
2. [Struktur Database Lengkap](#2-struktur-database-lengkap)
   - [2.1 Entity Relationship Diagram (ERD)](#21-entity-relationship-diagram-erd)
   - [2.2 Spesifikasi Lengkap 16 Tabel](#22-spesifikasi-lengkap-16-tabel)
   - [2.3 Indeks, Constraint Integritas, & Kebijakan Soft-Delete](#23-indeks-constraint-integritas--kebijakan-soft-delete)
   - [2.4 Data Awal (`seed.sql`), Migrasi, & Skrip Cleanup](#24-data-awal-seedsql-migrasi--skrip-cleanup)
   - [2.5 Function, Stored Procedure, & Trigger Database (PL/pgSQL)](#25-function-stored-procedure--trigger-database-plpgsql)
3. [Mapping Komponen & Routing Lengkap](#3-mapping-komponen--routing-lengkap)
   - [3.1 Struktur Direktori & Inventaris File](#31-struktur-direktori--inventaris-file)
   - [3.2 Matriks Routing Lengkap (`index.php` — 53 Route)](#32-matriks-routing-lengkap-indexphp)
   - [3.3 Matriks Dependensi Antar-Komponen](#33-matriks-dependensi-antar-komponen)
   - [3.4 Matriks Hak Akses Peran (RBAC Matrix)](#34-matriks-hak-akses-peran-rbac-matrix)
4. [Alur Kerja Sistem End-to-End (E2E Workflows)](#4-alur-kerja-sistem-end-to-end-e2e-workflows)
   - [4.1 Siklus Request HTTP, Front Controller & Error Handling](#41-siklus-request-http-front-controller--error-handling)
   - [4.2 Autentikasi, Registrasi Multi-Role, & Aktivasi Akun](#42-autentikasi-registrasi-multi-role--aktivasi-akun)
   - [4.3 Pengajuan PDLN, Undangan Tim, Surat DOCX/PDF, & Pelaporan](#43-pengajuan-pdln-undangan-tim-surat-docxpdf--pelaporan)
   - [4.4 Pengajuan Paspor Dinas & Exit Permit](#44-pengajuan-paspor-dinas--exit-permit)
   - [4.5 Pengajuan Inbound (Tamu, User, & Admin) + PDF Generator](#45-pengajuan-inbound-tamu-user--admin--pdf-generator)
   - [4.6 Pengajuan Outbound & 4 Template Surat Resmi](#46-pengajuan-outbound--4-template-surat-resmi)
   - [4.7 Support Tickets (Tamu, User, & Admin)](#47-support-tickets-tamu-user--admin)
   - [4.8 Penyajian File Terproteksi (`/files`)](#48-penyajian-file-terproteksi-files)
   - [4.9 Analitik Landing Page & Dashboard Dual-View](#49-analitik-landing-page--dashboard-dual-view)
5. [Dokumentasi Kode Baris-per-Baris — Konfigurasi, Infrastruktur, & Database](#5-dokumentasi-kode-baris-per-baris--konfigurasi-infrastruktur--database)
6. [Dokumentasi Kode Baris-per-Baris — Router Utama (`index.php`)](#6-dokumentasi-kode-baris-per-baris--router-utama-indexphp)
7. [Dokumentasi Kode Baris-per-Baris — Modul Email & Generator Dokumen + Template](#7-dokumentasi-kode-baris-per-baris--modul-email--generator-dokumen--template)
8. [Dokumentasi Kode Baris-per-Baris — Helper Global & Komponen Layout](#8-dokumentasi-kode-baris-per-baris--helper-global--komponen-layout)
9. [Dokumentasi Kode Baris-per-Baris — Lapisan Model (`models/*.php`)](#9-dokumentasi-kode-baris-per-baris--lapisan-model-modelsphp)
10. [Dokumentasi Kode Baris-per-Baris — Landing, File Server, Dashboard, Profil, & User](#10-dokumentasi-kode-baris-per-baris--landing-file-server-dashboard-profil--user)
11. [Dokumentasi Kode Baris-per-Baris — Modul Master Data & Support Tickets](#11-dokumentasi-kode-baris-per-baris--modul-master-data--support-tickets)
12. [Dokumentasi Kode Baris-per-Baris — Modul Layanan Inti (Inbound, Outbound, Paspor Dinas, PDLN)](#12-dokumentasi-kode-baris-per-baris--modul-layanan-inti-inbound-outbound-paspor-dinas-pdln)
13. [Dokumentasi Kode Baris-per-Baris — Stylesheet (`style.css`) & Aset Desain](#13-dokumentasi-kode-baris-per-baris--stylesheet-stylecss--aset-desain)
14. [Audit Teknis, Catatan Inkonsistensi, & Rekomendasi Perbaikan](#14-audit-teknis-catatan-inkonsistensi--rekomendasi-perbaikan)

---

## 1. Desain Sistem Lengkap

### 1.1 Ringkasan Sistem & Lingkup Bisnis

**SiTIO (Sistem Terpusat International Office)** adalah aplikasi web berbasis PHP Native + PostgreSQL yang dibangun untuk memusatkan seluruh layanan administrasi internasional di **Politeknik Negeri Jakarta (PNJ)**. Sistem menangani lima domain layanan utama dan enam domain master data:

1. **PDLN (Perjalanan Dinas Luar Negeri):** Pengajuan izin kegiatan luar negeri dan Surat Persetujuan Sekretariat Negara (SP Setneg) untuk sivitas akademika PNJ, lengkap dengan undangan anggota tim berbasis token email, live-preview & cetak PDF 3 varian surat permohonan (Menteri, Sekjen, Dirjen), unggah dokumen persyaratan dinamis, alur verifikasi admin, hingga pelaporan pasca-kegiatan.
2. **Paspor Dinas:** Pengajuan pembuatan baru (`create`, 5 berkas wajib) atau *exit permit* (`exit_permit`, tanpa unggah berkas) yang terikat 1-per-user-per-PDLN untuk peserta PDLN.
3. **Inbound:** Pengajuan surat jaminan (`warranty` — SP Penjamin) atau permohonan izin belajar (`exchange` — Izin Belajar WNA) bagi tamu/peserta eksternal luar negeri ke PNJ. Mendukung **akses tamu (tanpa akun)** dengan pelacakan berbasis session & email.
4. **Outbound:** Pengajuan surat rekomendasi untuk sivitas akademika PNJ ke luar negeri dengan 4 jenis surat resmi (`enrollment`, `visa_recommendation`, `passport_recommendation`, `director_recommendation`), lengkap dengan live-preview A4 dan konversi PDF otomatis.
5. **Support Tickets:** Layanan tanya-jawab/bantuan terpadu bagi tamu maupun pengguna terdaftar dengan lampiran PDF/JPG/PNG (maks. 2 MB) dan tanggapan langsung dari admin.
6. **Master Data (Khusus Admin):** Manajemen `Users` (+ `UserLegal`), `Departments` (Jurusan), `Study Programs` (Program Studi), `Inbound Programs`, `Outbound Programs`, `Document Types` (jenis dokumen persyaratan PDLN), dan `FAQ` (ditampilkan di Landing Page).

---

### 1.2 Stack Teknologi & Dependensi Eksternal

| Lapisan | Teknologi / Artefak | Versi / Detail | Peran dalam Sistem |
|---|---|---|---|
| **Web Server** | Apache HTTP Server (XAMPP) | `mod_rewrite`, `mod_php`/`mod_suphp` | Rewrite seluruh clean URL ke `index.php?page=$1`, memblokir akses langsung ke `models/`, `pages/`, `uploads/`, file sensitif |
| **Bahasa Backend** | PHP Native | PHP 8.2+ (`declare(strict_types=1)`) | Pola **Front Controller + Page Controller (GET/POST terpisah) + Active-Record/Repository-lite Model** tanpa framework |
| **Ekstensi PHP Wajib** | `pdo_pgsql`, `fileinfo`, `zip`, `dom`, `mbstring`, `openssl` | Diatur di `php.ini` & `.htaccess` | Koneksi PostgreSQL, deteksi MIME server-side (`finfo`), manipulasi XML `.docx` (`ZipArchive`, `DOMDocument`, `DOMXPath`), TLS SMTP |
| **Basis Data** | PostgreSQL | Port `5432`, DB `tes_sitio`, `gen_random_uuid()` | Penyimpanan relasional 16 tabel dengan UUID PK, constraint `CHECK`, partial unique indexes, dan transaksi ACID |
| **Email Engine** | Pure-PHP Socket SMTP (`mail.php`) | STARTTLS/SSL/AUTH LOGIN + Fallback HTML Preview | Mengirim email undangan PDLN ke peserta; menyimpan salinan/preview di `uploads/mail_previews/` bila SMTP belum dikonfigurasi |
| **Generator PDF (Inbound/Outbound)** | Headless Chrome / Microsoft Edge | `--headless=new --print-to-pdf` via `exec()` | Merender HTML+CSS template A4 resmi PNJ menjadi PDF biner siap unduh |
| **Generator DOCX→PDF (PDLN)** | XML DOM + LibreOffice / MS Word COM (`docx_to_pdf.ps1`) | `soffice --headless` atau PowerShell `Word.Application` | Mengisi placeholder & tabel peserta pada `templates/pdln_letter_template.docx` lalu mengonversinya ke PDF presisi tinggi |
| **Frontend & UI** | HTML5, CSS3 Native (`style.css` + CSS Nesting), Vanilla JS | CDN: Chart.js `4.6.1`, SweetAlert2 `11`, Google Fonts | Rendering SSR (Server-Side Rendered PHP), grafik interaktif, dialog konfirmasi, live-preview A4 responsif, pencarian peserta AJAX |
| **Tooling Developer** | Node.js / Prettier / Husky | `prettier 3.9.10`, `@prettier/plugin-php 0.26.0`, `husky 9.1.7` | Auto-format kode staged pada hook `.husky/pre-commit` |

---

### 1.3 Arsitektur Sistem Tingkat Tinggi

SiTIO menggunakan arsitektur **Monolitik Berlapis Berbasis Front Controller** tanpa framework eksternal. Setiap permintaan HTTP melewati gerbang tunggal `index.php` yang memetakan kombinasi `(URI Path, HTTP Method)` ke file handler spesifik dengan konvensi penamaan `<aksi>_<method>.php` (mis. `create_get.php` untuk render form, `create_post.php` untuk pemrosesan mutasi data — pola **PRG: Post/Redirect/Get**).

```text
+------------------------------------------------------------------------------+
|                            CLIENT BROWSER                                    |
|     SSR HTML + Vanilla JS + Chart.js 4.6.1 + SweetAlert2 v11 + Live A4       |
+--------------------------------------+---------------------------------------+
                                       | HTTP GET / POST (/SiTIO/<route>)
                                       v
+------------------------------------------------------------------------------+
|                   APACHE HTTP SERVER (.htaccess + php.ini)                   |
|  - Blokir 403 : models/, pages/, uploads/, .git/, design/, file sensitif     |
|  - File statis: layani langsung (style.css, logo.png, *.svg, pnj_logo.jpg)   |
|  - Non-file   : RewriteRule ^(.*)$ index.php?page=$1 [L,QSA]                 |
+--------------------------------------+---------------------------------------+
                                       |
                                       v
+------------------------------------------------------------------------------+
|                      FRONT CONTROLLER (index.php)                            |
|  1. Define SITIO_ENTRY & BASE_URL ("/SiTIO")                                 |
|  2. Load database.php & pages/_helpers.php                                   |
|  3. Route Matching -> 404 (Not Found) / 405 (Method Not Allowed)             |
|  4. Auth & Admin RBAC Gate ($publicRoutes, $adminPrefixes, $adminRoutes)     |
|  5. Dispatch -> require pages/<modul>/<aksi>_<method>.php                    |
+-------------------+---------------------+---------------------+--------------+
                    |                     |                     |
                    v                     v                     v
      +-----------------------+ +-------------------+ +----------------------+
      | Publik & Guest-Capable| | Terautentikasi    | | Admin & Master Data  |
      | landing, login,       | | dashboard, profile| | users, departments,  |
      | register, inbound,    | | pdln, outbound,   | | studyprogram,        |
      | tickets, pdln/invite, | | paspor_dinas      | | program, faq,        |
      | files                 | |                   | | documenttype, */stat |
      +-----------+-----------+ +---------+---------+ +----------+-----------+
                  |                       |                      |
                  +-----------+-----------+----------------------+
                              |
        +---------------------+---------------------+----------------------+
        |                     |                     |                      |
        v                     v                     v                      v
+----------------+   +------------------+   +----------------+   +--------------------+
| Shared Helpers |   | Data Access      |   | Mail Service   |   | Document Engines   |
| & Layouts      |   | (16 Models)      |   | mail.php +     |   | pdln_docx_gen.php  |
| _helpers.php   |   | models/*.php     |   | mail_config    |   | outbound_pdf_gen   |
| _layouts/*     |   | PDO Prepared     |   | SMTP Socket /  |   | inbound_pdf_gen    |
| (sidebar, nav, |   | Transactions &   |   | HTML Preview   |   | + templates/*      |
| stepper, toast)|   | State Machines   |   |                |   | + docx_to_pdf.ps1  |
+-------+--------+   +--------+---------+   +-------+--------+   +---------+----------+
        |                     |                     |                      |
        v                     v                     v                      v
+----------------+   +------------------+   +-----------------------------------------+
| Out-of-Webroot |   | PostgreSQL       |   | OS External Engines                     |
| Storage        |   | DB: tes_sitio    |   | - Chrome / Edge Headless (print-to-pdf) |
| ../sitio-      |   | (16 Tabel UUID)  |   | - LibreOffice / MS Word COM (DOCX->PDF) |
| uploads/       |   |                  |   | - SMTP Server (STARTTLS / SSL)          |
+----------------+   +------------------+   +-----------------------------------------+
```

**Pola Desain Utama yang Diterapkan:**
1. **Front Controller & Entry Guard:** Semua request masuk lewat `index.php` yang mendefinisikan konstanta `SITIO_ENTRY`. File `pages/_helpers.php` (baris 606-608) menolak akses langsung jika `SITIO_ENTRY` belum terdefinisi dengan `abort_http(404)` sebagai lapisan pertahanan kedua setelah `.htaccess`.
2. **Pemisahan Handler GET vs POST (PRG Pattern):** Form rendering (`*_get.php`) terpisah dari aksi mutasi (`*_post.php`). Setelah mutasi sukses, controller selalu memanggil `redirect(...)` (HTTP 302) untuk mencegah *double form submission*.
3. **Model Ringan Berbasis PDO Global:** Seluruh 16 kelas di `models/` berstatus `final class`, menginjeksi `global $conn` (koneksi persisten PDO dari `database.php`), dan mengembalikan array asosiatif (`PDO::FETCH_ASSOC`).
4. **Reusable Dynamic Module Dispatch:** Variabel `$programType` (`"inbound"` / `"outbound"`) dan `$registerRole` (`"mahasiswa"` / `"dosen"` / `"struktural"`) disuntikkan oleh `index.php` sebelum `require` agar satu set controller (`pages/program/*` dan `pages/user/register_*.php`) dapat melayani beberapa rute berbeda.
5. **Dual-Engine Document Generation + Client-Side Mirror Preview:** Halaman `create_get.php` untuk PDLN, Inbound, dan Outbound menyertakan panel **Live Preview A4** yang merender HTML surat secara real-time di browser (skala 794px responsif via `ResizeObserver`), dan tombol **Download PDF** memanfaatkan atribut HTML5 `formaction=".../generate-doc"` + `formnovalidate` agar data form saat itu juga bisa digenerate menjadi PDF resmi oleh server sebelum maupun sesudah disubmit.

---

### 1.4 Arsitektur Keamanan & Kontrol Akses

| Aspek Keamanan | Implementasi Aktual di Kode | Lokasi Kode |
|---|---|---|
| **Isolasi File Aplikasi** | `.htaccess` mengembalikan `403 Forbidden` untuk `models/`, `pages/`, `uploads/`, `database.php`, `schema.sql`, `cleanup.sql`, `seed.sql`, `php.ini`, `php_error.log`, `.git/`, `design/`, file package; `Options -Indexes` mencegah directory listing. | [.htaccess](.htaccess#L1-L13) |
| **Entry Point Enforcement** | Konstanta `SITIO_ENTRY` hanya didefinisikan di `index.php`; `_helpers.php` menjalankan `abort_http(404)` jika file halaman di-include tanpa melalui `index.php`. | [index.php](index.php#L3), [_helpers.php](pages/_helpers.php#L606-L608) |
| **Keamanan Session** | Cookie `httponly=true`, `samesite=Lax`, `secure` otomatis saat HTTPS, idle timeout 2 jam (7200 detik) dengan reset `$_SESSION` & `session_regenerate_id(true)` saat login, logout, dan kadaluarsa. | [_helpers.php](pages/_helpers.php#L273-L296), [User.php](models/User.php#L341-L342) |
| **Hashing Password** | `password_hash($password, PASSWORD_BCRYPT)` + `password_verify()`, panjang minimum 8 karakter, verifikasi `current_password` saat ganti password profil. | [User.php](models/User.php#L157), [User.php](models/User.php#L331), [profile_post.php](pages/profile/profile_post.php#L21-L26) |
| **Kontrol Akses Berlapis (RBAC)** | 1) Gate global di `index.php` (`$publicRoutes`, `$adminPrefixes`, `$adminRoutes`); 2) Pengecekan kepemilikan level-record di tiap controller (`PDLN::hasAccess()`, `user_id`, `email`, atau session tamu `guest_inbound_ids`/`guest_ticket_ids`/`guest_lookup_email`). | [index.php](index.php#L293-L348), [_helpers.php](pages/_helpers.php#L335-L358) |
| **Proteksi SQL Injection** | Seluruh query dengan input pengguna memakai PDO Prepared Statements (`?` positional placeholders). (Pengecualian aman: interpolasi nama tabel hardcoded di `landing_get.php` dan integer `LIMIT` ter-clamp di `User::search`). | Seluruh `models/*.php`, `pages/*` |
| **Proteksi XSS** | Helper `e()` membungkus `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`. Data PHP ke `<script>` memakai `json_encode(..., JSON_HEX_TAG \| JSON_HEX_AMP \| JSON_HEX_APOS \| JSON_HEX_QUOT)` dan fungsi JS `escHtml()`. | [_helpers.php](pages/_helpers.php#L12-L15), [toast.php](pages/_layouts/components/toast.php#L5-L12) |
| **Keamanan Upload & Storage** | File disimpan di **luar web root** (`UPLOAD_ROOT = dirname(__DIR__, 2) . '/sitio-uploads'`), nama acak kriptografis `bin2hex(random_bytes(16))`, validasi `is_uploaded_file()`, batas ukuran eksplisit (2/5/10 MB), dan validasi MIME **server-side** via `finfo(FILEINFO_MIME_TYPE)`. Rollback `@unlink()` jika insert DB gagal. | [_helpers.php](pages/_helpers.php#L8-L10), [_helpers.php](pages/_helpers.php#L414-L474) |
| **Anti Path Traversal & File ACL** | Route `/files` (`serve_get.php`) memverifikasi awalan `uploads/`, menormalisasi via `realpath()` terhadap root direktori, mengecek `can_access_file()` / `guest_can_access_file()`, dan mengirim header `X-Content-Type-Options: nosniff`. | [serve_get.php](pages/file/serve_get.php#L9-L64), [_helpers.php](pages/_helpers.php#L90-L237) |
| **Kebocoran Informasi Error** | `fail_throwable()` menyembunyikan pesan `PDOException` mentah (hanya ditulis ke `error_log`) dan menampilkan pesan umum kepada pengguna. | [_helpers.php](pages/_helpers.php#L592-L603) |

---

### 1.5 Desain Sistem Frontend & UI/UX

Antarmuka SiTIO memakai satu stylesheet terpadu `style.css` (3.700 baris) dengan **CSS Native Nesting** dan *cache-busting* otomatis `?v=filemtime(...)` di `header.php`, `landing_get.php`, `login_get.php`, dan `register_get.php`.

#### Token Desain (`:root` pada `style.css` L8-L22)
| Token CSS | Nilai Hex / CSS | Peran Visual |
|---|---|---|
| `--green` | `#064e3b` | Warna identitas primer PNJ (sidebar, heading, tombol utama, border fokus) |
| `--light-green` | `#059669` | Warna aksen sukses, tombol secondary/registrasi, avatar inisial, hover hijau |
| `--orange` | `#f79e38` | Indikator nav-link aktif/hover di sidebar, aksen tombol edit/revisi |
| `--yellow` | `#facc15` | Badge status `pending` / `waiting_submission`, chart |
| `--cyan` | `#06b6d4` | Badge status `verification` / `on_progress` / `optional` |
| `--red` | `#e11d48` | Badge `rejected` / `mandatory`, tombol hapus, penanda wajib `*` |
| `--gray` | `#64748b` | Teks sekunder, label hint, subtitle |
| `--light-gray` | `#e1e1e1` | Border card, divider tabel, garis input |
| `--light-light-gray` | `#f4f4f4` | Latar belakang blok detail `.card-detail`, viewport preview, hover baris |
| `--bg` | `#f0f0f0` | Latar belakang utama kanvas `<main>` |
| `--white` / `--black` | `#ffffff` / `#000000` | Permukaan kartu & tipografi utama |
| `--shadow` | `0px 0.3rem 0.3rem 0.1rem rgba(0,0,0,0.05)` | Elevasi halus pada card, modal, dan kontainer |

#### Tipografi & Keluarga Font (`style.css` L1-L6, L24-L35)
- **Default UI:** `Inter` (variabel weight 100–900) sebagai font global (`*`).
- **Pendukung (Landing / Surat / Monospace):** `Poppins`, `Roboto`, `Roboto Mono`, `Source Serif Pro`, `Crimson Text`, serta `Times New Roman` (khusus preview & template surat resmi PDLN dan kop surat PNJ).

#### Pola Layout & Komponen UI Utama
1. **App Shell (Halaman Internal):** Fixed left `<aside>` (lebar `17.125rem`, kolapsibel via pure-CSS checkbox `#aside-toggler` pada layar `<= 768px`), sticky top `<nav>` dengan dropdown profil pure-CSS (`#user-action`), dan `<main><div class="container">` (max-width `104rem`).
2. **Dual Sidebar:** `sidebar.php` untuk Admin (6 menu operasional + 7 menu Master Data) dan `sidebar_user.php` untuk User/Guest (6 menu operasional; tamu melihat link `Login` menggantikan `Dashboard`).
3. **Progress Stepper (`progress_stepper.php`):** Track 4 langkah horizontal (`Baru Diajukan → Verifikasi Dokumen → Disetujui/Ditolak/Revisi → Selesai`) dengan state visual `completed` (`#065641`), `active` (border hijau), `pending` (abu-abu), `warning` (`#ff6800`), `error` (`#ff2d20`) + kotak catatan admin kontekstual.
4. **Split-View Create + Live Document Preview (`.doc-create-layout`):** Grid 2 kolom (`1.15fr` form : `0.85fr` sticky preview card; stack vertikal di `<= 1180px`). Kertas virtual `.doc-preview-sheet` berlebar presisi A4 `794px` (96 DPI) yang diskalakan secara dinamis via CSS `transform: scale(avail / 794)` + `ResizeObserver`.
5. **Komponen Interaktif Khusus:**
   - **Participant Picker (PDLN):** Pencarian debounced 200ms (`AbortController`) ke `/pdln/user-search`, chip peserta terpilih dengan tombol hapus, sinkronisasi otomatis ke hidden inputs `participant_id[]` dan tabel peserta pada Live Preview.
   - **Applications Carousel (User Dashboard):** Slider horizontal berbasis `transform: translateX(-index * 100%)` dengan tombol prev/next, counter `1 / N`, dan pagination dots.
   - **SweetAlert2 Delete Modal + Toast:** Pola konfirmasi hapus dengan form POST tersembunyi + flag `sessionStorage.setItem('deleteSuccess', 'true')` untuk menampilkan toast sukses setelah redirect.

---

## 2. Struktur Database Lengkap

Database dijalankan di **PostgreSQL** (`tes_sitio`, didefinisikan dalam `schema.sql` dan diduplikasi sebagai referensi docblock di masing-masing file `models/*.php`). Seluruh Primary Key tunggal menggunakan tipe `UUID` dengan generator bawaan PostgreSQL `gen_random_uuid()`.

### 2.1 Entity Relationship Diagram (ERD)

```text
[1] MASTER AKADEMIK & PROGRAM
=============================
+--------------------+ 1     N +-----------------------+ 1     N +-----------------------+
| departments        +-------->+ study_programs        +-------->+ programs              |
|--------------------| CASCADE |-----------------------| SET NULL|-----------------------|
| PK department_id   |         | PK study_program_id   |         | PK program_id         |
| UK department_name |         | FK department_id      |         |    program_type       |
|    deleted_at      |         | UK study_program_name |         |    program_name       |
+---------+----------+         |    deleted_at         |         | FK study_program_id   |
          | 1                  +----------+------------+         |    dest_country       |
          |                               | 1                    |    dest_institution   |
          | (dosen & mhs)                 | (mahasiswa)          |    start_at, end_at   |
          | N                             | N                    |    deleted_at         |
          +---------------+---------------+                      +----+-------------+----+
                          | CASCADE                                   | 1           | 1
                          v                                           | CASCADE     | CASCADE
[2] PENGGUNA & IDENTITAS LEGAL                                        v N           v N
==============================                          +------------------+ +-------------------+
+---------------------+ 1    1 +--------------------+   | inbound_requests | | outbound_requests |
| users               +------->| user_legal         |   |------------------| |-------------------|
|---------------------| CASCADE|--------------------|   | PK inbound_req_id| | PK outbound_req_id|
| PK user_id          |        | PK/FK user_id      |   |    email, name   | | FK user_id ----+  |
| UK email, phone     |        |    nik, nim, nip   |   |    birth_*       | | FK program_id  |  |
|    password, role   |        |    paspor_num      |   |    gender, nat.  | |    academic_yr |  |
|    full_name, addr. |        |    ktp, paspor     |   |    paspor_num/exp| |    semester    |  |
|    birth_date/loc   |        |    deleted_at      |   |    letter_type   | |    go_as       |  |
|    position         |        +--------------------+   | FK program_id    | |    letter_type |  |
| FK department_id    |                                 |    status        | |    status      |  |
| FK study_program_id |<----------------------------------------------------+    loa_file    |  |
|    admission_date   |  1                          N   |    loa/paspor    | |    final_letter|  |
|    is_active        |  (CASCADE via user_id)          |    final_letter  | |    deleted_at  |  |
|    deleted_at       |                                 |    deleted_at    | +-------------------+
+--+-----+-----+------+                                 +------------------+
   | 1   | 1   | 1
   |     |     +-----------------------------------------------------+
   |     +-------------------------------+                           |
   | (created_by, CASCADE)               | (CASCADE)                 | (CASCADE)
   v N                                   v N                         v N
[3] PDLN, PESERTA, DOKUMEN, LAPORAN, & PASPOR DINAS
===================================================
+-----------------------+ 1     N +-----------------------+    +-------------------------+
| pdln                  +-------->+ pdln_participants     |    | paspor_dinas            |
|-----------------------| CASCADE |-----------------------|    |-------------------------|
| PK pdln_id            |         | PK/FK pdln_id         |    | PK paspor_dinas_id      |
|    activity_type/name |         | PK/FK user_id         |    | FK pdln_id   (UK pair)  |
|    dest_country/city  |         |    status (3 nilai)   |    | FK user_id   (UK pair)  |
|    dest_institution   |         | UK invite_token       |    |    type (create|exit)   |
|    start_date/end_date|         |    invited_at         |    |    5 kolom berkas NULL  |
|    follow_up_plan     |         |    responded_at       |    |    status (5 nilai)     |
|    status (5 nilai)   |         +-----------------------+    |    created_at/updated_at|
|    sp_setneg          |                                      +------------+------------+
| FK created_by         | 1                                                 ^ N
|    need_paspor_dinas  +---------------------------------------------------+ (CASCADE)
|    deleted_at         |
+----+-------------+----+
     | 1           | 1
     | CASCADE     | CASCADE
     v N           v 0..1
+-----------------------+         +-----------------------+
| pdln_documents        |         | reports               |
|-----------------------|         |-----------------------|
| PK pdln_document_id   |         | PK report_id          |
| FK document_type_id <-+---+     | UK/FK pdln_id         |
| FK pdln_id            |   |     |    follow_up          |
|    file_path          |   | N   |    recommendation     |
|    deleted_at         |   |     |    cost_usage (15,2)  |
+-----------------------+   |     |    file_path          |
                            |     +-----------------------+
                            | 1 (CASCADE)
+-----------------------+   |
| document_types        +---+
|-----------------------|
| PK document_type_id   |
|    document_type_name |
| UK document_type_code |
|    is_required        |
|    deleted_at         |
+-----------------------+

[4] FAQ & SUPPORT TICKETS (INDEPENDEN)
======================================
+-----------------------+         +-----------------------+ 1     N +---------------------+
| faqs (hard delete)    |         | tickets               +-------->+ ticket_media        |
|-----------------------|         |-----------------------| CASCADE |---------------------|
| PK faq_id             |         | PK ticket_id          |         | PK/FK ticket_id     |
|    question           |         |    mail (idx lower)   |         | PK    path          |
|    answer             |         |    question, answer   |         |       type (img/pdf)|
+-----------------------+         |    deleted_at         |         |       deleted_at    |
                                  +-----------------------+         +---------------------+
```

**Ringkasan Kardinalitas Relasi Utama:**
| Tabel Induk | Relasi | Tabel Anak | Foreign Key & Aksi `ON DELETE` |
|---|---|---|---|
| `departments` | `1 : N` | `study_programs`, `users` | `department_id` (`ON DELETE CASCADE`) |
| `study_programs` | `1 : N` | `users` (`CASCADE`), `programs` (`SET NULL`) | `study_program_id` |
| `users` | `1 : 1` | `user_legal` | `user_id` (`ON DELETE CASCADE`) |
| `users` | `1 : N` | `pdln`, `pdln_participants`, `outbound_requests`, `paspor_dinas` | `created_by` / `user_id` (`ON DELETE CASCADE`) |
| `pdln` | `1 : N` | `pdln_participants`, `pdln_documents`, `paspor_dinas` | `pdln_id` (`ON DELETE CASCADE`) |
| `pdln` | `1 : 0..1` | `reports` | `pdln_id UNIQUE` (`ON DELETE CASCADE`) |
| `document_types` | `1 : N` | `pdln_documents` | `document_type_id` (`ON DELETE CASCADE`) |
| `programs` | `1 : N` | `inbound_requests`, `outbound_requests` | `program_id` (`ON DELETE CASCADE`) |
| `tickets` | `1 : N` | `ticket_media` | `ticket_id` (`ON DELETE CASCADE`) |

---

### 2.2 Spesifikasi Lengkap 16 Tabel

#### 1. `departments` (`schema.sql` L27-L38)
| Kolom | Tipe | Null | Default / Constraint | Deskripsi |
|---|---|---|---|---|
| `department_id` | `UUID` | NOT NULL | `PRIMARY KEY DEFAULT gen_random_uuid()` | ID unik jurusan |
| `department_name` | `VARCHAR(128)` | NULL | Partial Unique `departments_name_unique` (`WHERE deleted_at IS NULL`) | Nama jurusan (mis. `TIK`) |
| `deleted_at` | `TIMESTAMPTZ` | NULL | — | Penanda soft-delete |

#### 2. `study_programs` (`schema.sql` L40-L61)
| Kolom | Tipe | Null | Default / Constraint | Deskripsi |
|---|---|---|---|---|
| `study_program_id` | `UUID` | NOT NULL | `PRIMARY KEY DEFAULT gen_random_uuid()` | ID unik program studi |
| `department_id` | `UUID` | NULL | `FK -> departments(department_id) ON DELETE CASCADE` | Jurusan induk |
| `study_program_name` | `VARCHAR(128)` | NULL | Partial Unique komposit `(study_program_name, department_id)` saat `deleted_at IS NULL` | Nama prodi (mis. `TI`, `TMD`, `TMJ`) |
| `deleted_at` | `TIMESTAMPTZ` | NULL | — | Penanda soft-delete |

#### 3. `programs` (`schema.sql` L63-L79)
| Kolom | Tipe | Null | Default / Constraint | Deskripsi |
|---|---|---|---|---|
| `program_id` | `UUID` | NOT NULL | `PRIMARY KEY DEFAULT gen_random_uuid()` | ID unik program internasional |
| `program_type` | `VARCHAR(16)` | NOT NULL | `CHECK (program_type IN ('inbound', 'outbound'))` | Kategori program |
| `program_name` | `VARCHAR(255)` | NOT NULL | — | Nama program |
| `study_program_id` | `UUID` | NULL | `FK -> study_programs(study_program_id) ON DELETE SET NULL` | Program studi terkait (opsional) |
| `dest_country` | `VARCHAR(128)` | NULL | Wajib NOT NULL bila `program_type = 'outbound'` (`programs_outbound_dest_check`) | Negara tujuan |
| `dest_institution` | `VARCHAR(255)` | NULL | Wajib NOT NULL bila `program_type = 'outbound'` | Institusi tujuan |
| `start_at` | `TIMESTAMPTZ` | NOT NULL | — | Tanggal & jam mulai program |
| `end_at` | `TIMESTAMPTZ` | NOT NULL | — | Tanggal & jam selesai program |
| `deleted_at` | `TIMESTAMPTZ` | NULL | — | Penanda soft-delete |

#### 4. `document_types` (`schema.sql` L81-L91)
| Kolom | Tipe | Null | Default / Constraint | Deskripsi |
|---|---|---|---|---|
| `document_type_id` | `UUID` | NOT NULL | `PRIMARY KEY DEFAULT gen_random_uuid()` | ID jenis dokumen PDLN |
| `document_type_name` | `VARCHAR(128)` | NOT NULL | — | Label dokumen yang ditampilkan pada form |
| `document_type_code` | `VARCHAR(128)` | NOT NULL | Partial Unique `document_types_code_unique` (`WHERE deleted_at IS NULL`) | Slug otomatis snake_case dari nama (`DocumentType::generateCode`) |
| `is_required` | `BOOLEAN` | NOT NULL | `DEFAULT FALSE` | Menentukan wajib/opsional saat pengajuan PDLN |
| `deleted_at` | `TIMESTAMPTZ` | NULL | — | Penanda soft-delete |

#### 5. `faqs` (`schema.sql` L93-L97)
| Kolom | Tipe | Null | Default / Constraint | Deskripsi |
|---|---|---|---|---|
| `faq_id` | `UUID` | NOT NULL | `PRIMARY KEY DEFAULT gen_random_uuid()` | ID FAQ |
| `question` | `VARCHAR(255)` | NULL | — | Teks pertanyaan |
| `answer` | `TEXT` | NULL | — | Teks jawaban (hard-delete, tanpa `deleted_at`) |

#### 6. `tickets` (`schema.sql` L99-L105)
| Kolom | Tipe | Null | Default / Constraint | Deskripsi |
|---|---|---|---|---|
| `ticket_id` | `UUID` | NOT NULL | `PRIMARY KEY DEFAULT gen_random_uuid()` | ID tiket bantuan |
| `mail` | `VARCHAR(255)` | NOT NULL | Diindeks `tickets_mail_lower_idx ON (LOWER(mail))` | Email pelapor (tamu atau user) |
| `question` | `TEXT` | NOT NULL | — | Pertanyaan/keluhan |
| `answer` | `TEXT` | NULL | — | Jawaban admin; jika tidak kosong → status UI `Done`, sebaliknya `Pending` |
| `deleted_at` | `TIMESTAMPTZ` | NULL | — | Penanda soft-delete |

#### 7. `ticket_media` (`schema.sql` L107-L115)
| Kolom | Tipe | Null | Default / Constraint | Deskripsi |
|---|---|---|---|---|
| `ticket_id` | `UUID` | NOT NULL | Composite `PRIMARY KEY (ticket_id, path)`, `FK -> tickets(ticket_id) ON DELETE CASCADE` | Referensi tiket |
| `type` | `VARCHAR(16)` | NOT NULL | `CHECK (type IN ('image', 'pdf'))` | Kategori media lampiran |
| `path` | `TEXT` | NOT NULL | Bagian dari Composite PK | Path relatif penyimpanan (`uploads/tickets/...`) |
| `deleted_at` | `TIMESTAMPTZ` | NULL | — | Penanda soft-delete |

#### 8. `users` (`schema.sql` L117-L166)
| Kolom | Tipe | Null | Default / Constraint | Deskripsi |
|---|---|---|---|---|
| `user_id` | `UUID` | NOT NULL | `PRIMARY KEY DEFAULT gen_random_uuid()` | ID pengguna |
| `full_name` | `VARCHAR(255)` | NOT NULL | — | Nama lengkap |
| `email` | `VARCHAR(255)` | NOT NULL | Partial Unique `users_email_unique` + index `users_email_lower_idx` | Alamat email (dinormalisasi lowercase) |
| `phone` | `VARCHAR(32)` | NOT NULL | Partial Unique `users_phone_unique` | Nomor telepon |
| `password` | `VARCHAR(255)` | NOT NULL | — | Hash `PASSWORD_BCRYPT` |
| `role` | `VARCHAR(16)` | NOT NULL | `CHECK (role IN ('admin', 'struktural', 'dosen', 'mahasiswa'))` | Peran pengguna |
| `address` | `TEXT` | NOT NULL | — | Alamat domisili |
| `birth_date` | `DATE` | NOT NULL | — | Tanggal lahir |
| `birth_location` | `VARCHAR(128)` | NOT NULL | — | Tempat lahir |
| `position` | `VARCHAR(128)` | NULL | Wajib untuk `struktural`, NULL untuk role lain (`users_role_fields_check`) | Jabatan struktural |
| `department_id` | `UUID` | NULL | `FK -> departments ON DELETE CASCADE`; wajib untuk `dosen` & `mahasiswa`, NULL untuk `admin` & `struktural` | Jurusan |
| `study_program_id` | `UUID` | NULL | `FK -> study_programs ON DELETE CASCADE`; wajib hanya untuk `mahasiswa` | Program studi |
| `admission_date` | `DATE` | NULL | Wajib hanya untuk `mahasiswa` | Tanggal masuk kuliah |
| `is_active` | `BOOLEAN` | NOT NULL | `DEFAULT FALSE` | Status aktivasi akun (akun baru dari registrasi default nonaktif sampai diaktifkan admin) |
| `deleted_at` | `TIMESTAMPTZ` | NULL | — | Penanda soft-delete |

#### 9. `user_legal` (`schema.sql` L168-L178)
| Kolom | Tipe | Null | Default / Constraint | Deskripsi |
|---|---|---|---|---|
| `user_id` | `UUID` | NOT NULL | `PRIMARY KEY`, `FK -> users(user_id) ON DELETE CASCADE` | Relasi 1:1 dengan `users` |
| `nik` | `VARCHAR(16)` | NULL | — | Nomor Induk Kependudukan |
| `nim` | `VARCHAR(32)` | NULL | — | Nomor Induk Mahasiswa |
| `nip` | `VARCHAR(32)` | NULL | — | Nomor Induk Pegawai |
| `paspor_num` | `VARCHAR(32)` | NULL | — | Nomor paspor |
| `ktp` | `TEXT` | NULL | — | Referensi/path KTP (input teks) |
| `paspor` | `TEXT` | NULL | — | Referensi/path Paspor (input teks) |
| `deleted_at` | `TIMESTAMPTZ` | NULL | — | Penanda soft-delete |

#### 10. `pdln` (`schema.sql` L180-L199)
| Kolom | Tipe | Null | Default / Constraint | Deskripsi |
|---|---|---|---|---|
| `pdln_id` | `UUID` | NOT NULL | `PRIMARY KEY DEFAULT gen_random_uuid()` | ID pengajuan PDLN |
| `activity_type` | `VARCHAR(128)` | NOT NULL | — | Jenis kegiatan (mis. International Conference) |
| `activity_name` | `VARCHAR(255)` | NOT NULL | — | Nama kegiatan |
| `dest_country` | `VARCHAR(128)` | NOT NULL | — | Negara tujuan |
| `dest_city` | `VARCHAR(128)` | NOT NULL | — | Kota tujuan |
| `dest_institution` | `VARCHAR(255)` | NOT NULL | — | Institusi pengundang/tujuan |
| `start_date` | `DATE` | NOT NULL | — | Tanggal mulai kegiatan |
| `end_date` | `DATE` | NOT NULL | — | Tanggal selesai kegiatan |
| `follow_up_plan` | `TEXT` | NOT NULL | — | Rencana tindak lanjut |
| `status` | `VARCHAR(16)` | NOT NULL | `DEFAULT 'pending'`, `CHECK (status IN ('pending','verification','approved','rejected','done'))` | Status pengajuan |
| `sp_setneg` | `TEXT` | NULL | Wajib diisi saat `status = 'approved'` (divalidasi di `PDLN::setStatus`) | Nomor SP Setneg |
| `created_by` | `UUID` | NOT NULL | `FK -> users(user_id) ON DELETE CASCADE`, terindeks | Pengaju utama |
| `need_paspor_dinas` | `BOOLEAN` | NOT NULL | `DEFAULT TRUE` | Flag kebutuhan paspor dinas (hanya bisa diubah admin di `/pdln/edit`) |
| `deleted_at` | `TIMESTAMPTZ` | NULL | — | Penanda soft-delete |

#### 11. `pdln_participants` (`schema.sql` L201-L216)
| Kolom | Tipe | Null | Default / Constraint | Deskripsi |
|---|---|---|---|---|
| `pdln_id` | `UUID` | NOT NULL | Composite `PRIMARY KEY (pdln_id, user_id)`, `FK -> pdln ON DELETE CASCADE` | Referensi PDLN |
| `user_id` | `UUID` | NOT NULL | Bagian Composite PK, `FK -> users ON DELETE CASCADE`, terindeks | Referensi peserta |
| `status` | `VARCHAR(16)` | NOT NULL | `DEFAULT 'accepted'`, `CHECK (status IN ('pending','accepted','declined'))` | Status konfirmasi undangan tim (`accepted` otomatis untuk creator, `pending` untuk peserta undangan) |
| `invite_token` | `VARCHAR(64)` | NULL | Partial Unique (`WHERE invite_token IS NOT NULL`) | Token hex 64 karakter (`bin2hex(random_bytes(32))`) |
| `invited_at` | `TIMESTAMPTZ` | NOT NULL | `DEFAULT NOW()` | Waktu undangan dikirim |
| `responded_at` | `TIMESTAMPTZ` | NULL | — | Waktu peserta menekan Accept/Decline |

#### 12. `pdln_documents` (`schema.sql` L218-L226)
| Kolom | Tipe | Null | Default / Constraint | Deskripsi |
|---|---|---|---|---|
| `pdln_document_id` | `UUID` | NOT NULL | `PRIMARY KEY DEFAULT gen_random_uuid()` | ID berkas unggahan |
| `document_type_id` | `UUID` | NOT NULL | `FK -> document_types ON DELETE CASCADE` | Jenis dokumen persyaratan |
| `pdln_id` | `UUID` | NOT NULL | `FK -> pdln ON DELETE CASCADE` | Referensi pengajuan PDLN |
| `file_path` | `TEXT` | NOT NULL | — | Path relatif (`uploads/pdln/<32hex>.pdf`) |
| `deleted_at` | `TIMESTAMPTZ` | NULL | — | Penanda soft-delete |

#### 13. `reports` (`schema.sql` L228-L236)
| Kolom | Tipe | Null | Default / Constraint | Deskripsi |
|---|---|---|---|---|
| `report_id` | `UUID` | NOT NULL | `PRIMARY KEY DEFAULT gen_random_uuid()` | ID laporan akhir |
| `follow_up` | `TEXT` | NOT NULL | — | Realisasi tindak lanjut pasca kegiatan |
| `recommendation` | `TEXT` | NOT NULL | — | Rekomendasi dampak kegiatan |
| `cost_usage` | `NUMERIC(15,2)` | NOT NULL | — | Realisasi penggunaan biaya |
| `file_path` | `TEXT` | NOT NULL | — | Path relatif PDF laporan (`uploads/reports/<32hex>.pdf`, maks 10 MB) |
| `pdln_id` | `UUID` | NOT NULL | `UNIQUE`, `FK -> pdln ON DELETE CASCADE` | Relasi 1:1 dengan PDLN |

#### 14. `inbound_requests` (`schema.sql` L238-L260)
| Kolom | Tipe | Null | Default / Constraint | Deskripsi |
|---|---|---|---|---|
| `inbound_request_id` | `UUID` | NOT NULL | `PRIMARY KEY DEFAULT gen_random_uuid()` | ID permohonan inbound |
| `email` | `VARCHAR(255)` | NOT NULL | — | Email pemohon (kunci tracking tamu & user) |
| `name` | `VARCHAR(255)` | NOT NULL | — | Nama lengkap pemohon WNA/eksternal |
| `birth_date` | `DATE` | NOT NULL | — | Tanggal lahir |
| `birth_location` | `VARCHAR(128)` | NOT NULL | — | Tempat lahir |
| `gender` | `VARCHAR(32)` | NULL | Validasi PHP: `'Laki - laki'` / `'Perempuan'` | Jenis kelamin |
| `nationality` | `VARCHAR(128)` | NULL | — | Kewarganegaraan |
| `residential_address` | `TEXT` | NOT NULL | — | Alamat di luar negeri |
| `dest_address` | `TEXT` | NOT NULL | — | Alamat tujuan di Indonesia |
| `paspor_num` | `VARCHAR(32)` | NOT NULL | — | Nomor paspor |
| `paspor_exp` | `DATE` | NOT NULL | — | Masa berlaku paspor |
| `letter_type` | `VARCHAR(16)` | NOT NULL | `CHECK (letter_type IN ('warranty', 'exchange'))` | Jenis surat (`warranty` = SP Penjamin, `exchange` = Izin Belajar) |
| `program_id` | `UUID` | NOT NULL | `FK -> programs ON DELETE CASCADE`, terindeks | Program inbound terpilih |
| `status` | `VARCHAR(16)` | NOT NULL | `DEFAULT 'pending'`, `CHECK (status IN ('pending','verification','approved','rejected'))` | Status pengajuan |
| `loa_file` | `TEXT` | NOT NULL | — | Path PDF LOA (`uploads/inbound/...`) |
| `paspor_file` | `TEXT` | NOT NULL | — | Path PDF Paspor (`uploads/inbound/...`) |
| `final_letter` | `TEXT` | NULL | Wajib diunggah admin saat status `approved` | Path PDF surat resmi final |
| `deleted_at` | `TIMESTAMPTZ` | NULL | — | Penanda soft-delete |

#### 15. `outbound_requests` (`schema.sql` L262-L283)
| Kolom | Tipe | Null | Default / Constraint | Deskripsi |
|---|---|---|---|---|
| `outbound_request_id` | `UUID` | NOT NULL | `PRIMARY KEY DEFAULT gen_random_uuid()` | ID permohonan outbound |
| `user_id` | `UUID` | NOT NULL | `FK -> users ON DELETE CASCADE`, terindeks | Pemohon (sivitas akademika aktif) |
| `academic_year` | `VARCHAR(16)` | NOT NULL | — | Tahun akademik (mis. `2025/2026`) |
| `semester` | `VARCHAR(16)` | NOT NULL | — | Semester berjalan |
| `go_as` | `VARCHAR(128)` | NOT NULL | — | Peran keberangkatan (mis. `exchange student`) |
| `program_id` | `UUID` | NOT NULL | `FK -> programs ON DELETE CASCADE`, terindeks | Program outbound terpilih |
| `status` | `VARCHAR(16)` | NOT NULL | `DEFAULT 'pending'`, `CHECK (status IN ('pending','verification','approved','rejected'))` | Status pengajuan |
| `letter_type` | `VARCHAR(32)` | NOT NULL | `CHECK (letter_type IN ('enrollment','visa_recommendation','passport_recommendation','director_recommendation'))` | Jenis surat rekomendasi |
| `loa_file` | `TEXT` | NOT NULL | — | Path PDF LOA (`uploads/outbound/...`) |
| `final_letter` | `TEXT` | NULL | Wajib diunggah admin saat status `approved` | Path PDF surat resmi final |
| `deleted_at` | `TIMESTAMPTZ` | NULL | — | Penanda soft-delete |

#### 16. `paspor_dinas` (`schema.sql` L285-L345)
| Kolom | Tipe | Null | Default / Constraint | Deskripsi |
|---|---|---|---|---|
| `paspor_dinas_id` | `UUID` | NOT NULL | `PRIMARY KEY DEFAULT gen_random_uuid()` | ID pengajuan paspor dinas |
| `pdln_id` | `UUID` | NOT NULL | `FK -> pdln ON DELETE CASCADE`, `UNIQUE (pdln_id, user_id)`, terindeks | Kegiatan PDLN terkait |
| `user_id` | `UUID` | NOT NULL | `FK -> users ON DELETE CASCADE`, terindeks | Peserta PDLN yang mengajukan |
| `type` | `VARCHAR(16)` | NOT NULL | `DEFAULT 'create'`, `CHECK (type IN ('create', 'exit_permit'))` | Jenis pengajuan |
| `family_card` | `TEXT` | NULL | Wajib untuk `create`, `NULL` untuk `exit_permit` | Path Kartu Keluarga (`uploads/paspor-dinas/...`) |
| `birth_certificate` | `TEXT` | NULL | Wajib untuk `create`, `NULL` untuk `exit_permit` | Path Akta Kelahiran |
| `latest_school_certificate` | `TEXT` | NULL | Wajib untuk `create`, `NULL` untuk `exit_permit` | Path Ijazah Terakhir |
| `formal_photo` | `TEXT` | NULL | Wajib untuk `create`, `NULL` untuk `exit_permit` | Path Foto Formal |
| `sk_pns` | `TEXT` | NULL | Wajib untuk `create`, `NULL` untuk `exit_permit` | Path SK PNS |
| `status` | `VARCHAR(32)` | NOT NULL | `DEFAULT 'waiting_submission'`, `CHECK (status IN ('waiting_submission','on_progress','waiting_pickup','done','cancelled'))` | Status progres paspor |
| `created_at` | `TIMESTAMPTZ` | NOT NULL | `DEFAULT NOW()` | Waktu pengajuan dibuat |
| `updated_at` | `TIMESTAMPTZ` | NOT NULL | `DEFAULT NOW()` | Waktu perubahan status terakhir |

---

### 2.3 Indeks, Constraint Integritas, & Kebijakan Soft-Delete

**Partial Unique Indexes (Mengizinkan reuse nilai setelah soft-delete):**
1. `departments_name_unique` pada `departments (department_name) WHERE deleted_at IS NULL`
2. `study_programs_name_department_unique` pada `study_programs (study_program_name, department_id) WHERE deleted_at IS NULL`
3. `document_types_code_unique` pada `document_types (document_type_code) WHERE deleted_at IS NULL`
4. `users_email_unique` pada `users (email) WHERE deleted_at IS NULL`
5. `users_phone_unique` pada `users (phone) WHERE deleted_at IS NULL`
6. `pdln_participants_invite_token_unique` pada `pdln_participants (invite_token) WHERE invite_token IS NOT NULL`

**Indeks Lookup Kinerja (`schema.sql` L348-L363):**
`users_email_lower_idx`, `pdln_created_by_idx`, `pdln_status_idx`, `pdln_participants_user_idx`, `paspor_dinas_user_idx`, `paspor_dinas_pdln_idx`, `inbound_requests_program_idx`, `outbound_requests_user_idx`, `outbound_requests_program_idx`, `tickets_mail_lower_idx`.

**Kebijakan Penghapusan:**
- **Soft Delete (`deleted_at = NOW()`):** `departments` (cascading soft-delete ke `study_programs` dalam transaksi), `study_programs`, `programs`, `document_types`, `tickets` (cascading soft-delete ke `ticket_media` dalam transaksi), `ticket_media`, `users` (cascading soft-delete ke `user_legal` dalam transaksi), `user_legal`, `pdln`, `pdln_documents`, `inbound_requests`, `outbound_requests`.
- **Hard Delete / Tanpa `deleted_at`:** `faqs` (`DELETE FROM faqs`), `pdln_participants`, `reports`, `paspor_dinas` (bergantung pada `pdln.deleted_at IS NULL` saat query).

---

### 2.4 Data Awal (`seed.sql`), Migrasi, & Skrip Cleanup

- **Migrasi In-Place (`schema.sql` L303-L345):** Mengonversi data lama `paspor_dinas` dari status v1 (`pending`/`verification`/`approved`/`rejected`) menjadi status v2 (`waiting_submission`/`on_progress`/`waiting_pickup`/`cancelled`), melebarkan kolom `status` ke `VARCHAR(32)`, menambahkan kolom `type`, dan menghapus constraint `NOT NULL` dari 5 kolom berkas agar `exit_permit` valid.
- **Seed Idempoten (`seed.sql` L1-L98):**
  - Akun Admin default: `admin@io.pnj.ac.id` / `abcd1234` (bcrypt cost 12, `is_active = TRUE`) + entri `user_legal` dummy (`nik` nol 16 digit, `paspor_num = ADMIN000`).
  - Jurusan default `TIK` beserta 3 Program Studi: `TI`, `TMD`, `TMJ`.
  - 9 entri `faqs` berbahasa Indonesia mencakup pengenalan SiTIO, registrasi, aktivasi, PDLN, Inbound, Outbound, data legal, laporan PDLN, dan layanan tiket.
- **Cleanup (`cleanup.sql` L1-L64):** Menghapus seluruh 6 stored procedure, 12 function/trigger function, dan 16 tabel berurutan sesuai ketergantungan FK (termasuk `paspor_dinas`).

### 2.5 Function, Stored Procedure, & Trigger Database (PL/pgSQL)

Seluruh logika database prosedural didefinisikan pada bagian akhir [schema.sql](schema.sql#L387-L885) dan terpasang langsung di PostgreSQL `tes_sitio`. Terdiri dari **5 Function**, **6 Stored Procedure**, dan **7 Trigger** (beserta 7 Trigger Function).

---

#### A. PostgreSQL Functions (5 Fungsi — `schema.sql` L387–L545)

##### 1. `fn_is_user_legal_complete` ([schema.sql](schema.sql#L393-L412))
- **Kegunaan:** Memeriksa secara cepat apakah seluruh 6 dokumen/identitas legal wajib milik pengguna (`nik`, `nim`, `nip`, `paspor_num`, `ktp`, `paspor`) sudah terisi lengkap (tidak `NULL` dan tidak string kosong) pada baris `users` dan `user_legal` yang masih aktif (`deleted_at IS NULL`). Dipanggil langsung oleh `User::isLegalComplete()` di [models/User.php](models/User.php).
- **Parameter:**
  - `p_user_id` (`UUID`, `IN`) — ID pengguna (`users.user_id`) yang ingin diperiksa.
- **Output / Return:** `BOOLEAN` (`STABLE`)
  - `TRUE` jika user aktif, baris `user_legal` aktif, dan seluruh 6 field terisi.
  - `FALSE` jika user/legal tidak ditemukan, sudah soft-delete, atau ada minimal 1 field yang kosong/`NULL`.
- **Contoh Pemanggilan:** `SELECT fn_is_user_legal_complete('<user_uuid>');`

##### 2. `fn_user_legal_progress` ([schema.sql](schema.sql#L415-L441))
- **Kegunaan:** Menghitung persentase progres kelengkapan 6 field data legal pengguna (`nik`, `nim`, `nip`, `paspor_num`, `ktp`, `paspor`) pada `user_legal` aktif (`deleted_at IS NULL`) untuk kebutuhan progress bar/profil user.
- **Parameter:**
  - `p_user_id` (`UUID`, `IN`) — ID pengguna (`user_legal.user_id`).
- **Output / Return:** `INTEGER` (`STABLE`), rentang `0` sampai `100` (dibulatkan dengan `ROUND((terisi / 6.0) * 100)`):
  - `0` jika baris `user_legal` tidak ditemukan atau belum ada field yang terisi; `17`, `33`, `50`, `67`, `83`, hingga `100` sesuai jumlah field yang terisi (setelah `BTRIM`).
- **Contoh Pemanggilan:** `SELECT fn_user_legal_progress('<user_uuid>');`

##### 3. `fn_pdln_has_access` ([schema.sql](schema.sql#L444-L458))
- **Kegunaan:** Memeriksa hak akses seorang pengguna terhadap suatu pengajuan PDLN aktif (`pdln.deleted_at IS NULL`). Pengguna berhak mengakses apabila ia adalah pembuat (`pdln.created_by`) atau tercatat sebagai peserta yang sudah menerima undangan (`pdln_participants.status = 'accepted'`). Dipanggil langsung oleh `PDLN::hasAccess()` di [models/PDLN.php](models/PDLN.php).
- **Parameter:**
  - `p_pdln_id` (`UUID`, `IN`) — ID pengajuan PDLN (`pdln.pdln_id`).
  - `p_user_id` (`UUID`, `IN`) — ID pengguna (`users.user_id`).
- **Output / Return:** `BOOLEAN` (`STABLE`)
  - `TRUE` jika PDLN aktif dan user merupakan creator atau participant `accepted`.
  - `FALSE` jika PDLN tidak ditemukan/terhapus atau user bukan pihak yang berwenang.
- **Contoh Pemanggilan:** `SELECT fn_pdln_has_access('<pdln_uuid>', '<user_uuid>');`

##### 4. `fn_dashboard_status_summary` ([schema.sql](schema.sql#L462-L508))
- **Kegunaan:** Merangkum jumlah pengajuan aktif (`deleted_at IS NULL`) berdasarkan kelompok status untuk analitik dashboard pada tiga modul utama (`pdln`, `inbound`, `outbound`):
  - `'approved'` mencakup `approved` (dan `done` khusus modul `pdln`),
  - `'pending'` mencakup `pending` dan `verification`,
  - `'rejected'` mencakup `rejected`.
- **Parameter:**
  - `p_module` (`VARCHAR`, `IN`) — Nama modul yang valid: `'pdln'`, `'inbound'`, atau `'outbound'`.
- **Output / Return:** `TABLE (status_group VARCHAR, total BIGINT)` (`STABLE`)
  - `status_group` (`VARCHAR`): label kelompok status (`'approved'`, `'pending'`, atau `'rejected'`).
  - `total` (`BIGINT`): jumlah baris aktif pada kelompok status tersebut.
  - **Exception:** Melempar `RAISE EXCEPTION 'Invalid module "%". Expected pdln, inbound, or outbound.'` bila `p_module` tidak valid.
- **Contoh Pemanggilan:** `SELECT * FROM fn_dashboard_status_summary('pdln');`

##### 5. `fn_eligible_pdln_for_paspor` ([schema.sql](schema.sql#L511-L543))
- **Kegunaan:** Mengembalikan daftar kegiatan PDLN aktif (`pdln.deleted_at IS NULL`) di mana pengguna terdaftar sebagai peserta berstatus `'accepted'` dan **belum pernah** mengajukan `paspor_dinas` untuk pasangan `(pdln_id, user_id)` tersebut, diurutkan dari `start_date` terbaru.
- **Parameter:**
  - `p_user_id` (`UUID`, `IN`) — ID pengguna (`users.user_id`).
- **Output / Return:** `TABLE` (`STABLE`) berisi kolom:
  - `pdln_id` (`UUID`) — ID pengajuan PDLN.
  - `activity_name` (`VARCHAR(255)`) — Nama kegiatan PDLN.
  - `activity_type` (`VARCHAR(128)`) — Jenis kegiatan PDLN.
  - `dest_country` (`VARCHAR(128)`) — Negara tujuan.
  - `start_date` (`DATE`) — Tanggal mulai kegiatan.
  - `end_date` (`DATE`) — Tanggal selesai kegiatan.
- **Contoh Pemanggilan:** `SELECT * FROM fn_eligible_pdln_for_paspor('<user_uuid>');`

---

#### B. PostgreSQL Stored Procedures (6 Prosedur — `schema.sql` L547–L729)

##### 1. `sp_soft_delete_department` ([schema.sql](schema.sql#L553-L573))
- **Kegunaan:** Melakukan cascading soft-delete secara atomik: menandai seluruh `study_programs` aktif milik jurusan dengan `deleted_at = NOW()`, lalu menandai baris `departments` itu sendiri dengan `deleted_at = NOW()`. Dipanggil oleh `Department::delete()` di [models/Department.php](models/Department.php).
- **Parameter:**
  - `p_department_id` (`UUID`, `IN`) — ID jurusan yang akan dihapus lunak.
  - `p_affected` (`INT`, `OUT`) — Jumlah baris `departments` yang berhasil di-soft-delete (`0` atau `1`).
- **Output / Efek:** Mengisi parameter `OUT p_affected` dengan `ROW_COUNT` dari `UPDATE departments` serta memperbarui `deleted_at` pada `study_programs` dan `departments`.
- **Contoh Pemanggilan:** `CALL sp_soft_delete_department('<department_uuid>', NULL);`

##### 2. `sp_soft_delete_user` ([schema.sql](schema.sql#L576-L596))
- **Kegunaan:** Melakukan cascading soft-delete secara atomik pada data `user_legal` aktif milik pengguna lalu baris `users` itu sendiri (`deleted_at = NOW()`). Dipanggil oleh `User::delete()` di [models/User.php](models/User.php).
- **Parameter:**
  - `p_user_id` (`UUID`, `IN`) — ID pengguna yang akan dihapus lunak.
  - `p_affected` (`INT`, `OUT`) — Jumlah baris `users` yang berhasil di-soft-delete (`0` atau `1`).
- **Output / Efek:** Mengisi parameter `OUT p_affected` dengan `ROW_COUNT` dari `UPDATE users` serta memperbarui `deleted_at` pada `user_legal` dan `users`.
- **Contoh Pemanggilan:** `CALL sp_soft_delete_user('<user_uuid>', NULL);`

##### 3. `sp_soft_delete_ticket` ([schema.sql](schema.sql#L599-L613))
- **Kegunaan:** Melakukan cascading soft-delete secara atomik pada seluruh lampiran aktif di `ticket_media` milik tiket lalu baris `tickets` itu sendiri (`deleted_at = NOW()`).
- **Parameter:**
  - `p_ticket_id` (`UUID`, `IN`) — ID tiket yang akan dihapus lunak.
- **Output / Efek:** Tidak mengembalikan nilai (`void`). Memperbarui `deleted_at = NOW()` pada `ticket_media` dan `tickets` yang masih aktif.
- **Contoh Pemanggilan:** `CALL sp_soft_delete_ticket('<ticket_uuid>');`

##### 4. `sp_update_pdln_status` ([schema.sql](schema.sql#L616-L659))
- **Kegunaan:** Memperbarui status pengajuan PDLN sambil menegakkan aturan state machine resmi dengan penguncian baris (`SELECT ... FOR UPDATE`):
  - `pending` → `verification` / `approved` / `rejected`
  - `verification` → `approved` / `rejected`
  - `rejected` → `pending`
  - Memastikan `sp_setneg` wajib diisi saat status tujuan adalah `'approved'` dan menolak perubahan manual ke `'done'`.
- **Parameter:**
  - `p_pdln_id` (`UUID`, `IN`) — ID pengajuan PDLN.
  - `p_new_status` (`VARCHAR`, `IN`) — Status tujuan (`'pending'`, `'verification'`, `'approved'`, atau `'rejected'`).
  - `p_sp_setneg` (`TEXT`, `IN`, `DEFAULT NULL`) — Nomor/dokumen SP Setneg (wajib tidak kosong saat `p_new_status = 'approved'`).
- **Output / Efek:** Tidak mengembalikan nilai (`void`). Memperbarui `pdln.status` dan `pdln.sp_setneg` (menggunakan `COALESCE` agar nilai lama tetap terjaga bila `p_sp_setneg` kosong).
  - **Exception:** Melempar `RAISE EXCEPTION` jika status tidak valid, `sp_setneg` kosong saat approve, PDLN tidak ditemukan, atau transisi status melanggar state machine.
- **Contoh Pemanggilan:** `CALL sp_update_pdln_status('<pdln_uuid>', 'approved', 'SP-001/SETNEG/2026');`

##### 5. `sp_update_paspor_dinas_status` ([schema.sql](schema.sql#L662-L701))
- **Kegunaan:** Memperbarui status pengajuan Paspor Dinas sambil menegakkan aturan state machine dengan penguncian baris (`SELECT ... FOR UPDATE`):
  - `waiting_submission` → `on_progress` / `cancelled`
  - `on_progress` → `waiting_pickup` / `cancelled`
  - `waiting_pickup` → `done` / `cancelled`
  - (`done` dan `cancelled` bersifat terminal). Kolom `updated_at` otomatis diperbarui oleh trigger `trg_paspor_dinas_updated_at`. Dipanggil oleh `PasporDinas::setStatus()` di [models/PasporDinas.php](models/PasporDinas.php).
- **Parameter:**
  - `p_paspor_dinas_id` (`UUID`, `IN`) — ID pengajuan Paspor Dinas.
  - `p_new_status` (`VARCHAR`, `IN`) — Status tujuan (`'waiting_submission'`, `'on_progress'`, `'waiting_pickup'`, `'done'`, atau `'cancelled'`).
  - `p_affected` (`INT`, `OUT`) — Jumlah baris `paspor_dinas` yang berhasil diperbarui (`0` atau `1`).
- **Output / Efek:** Mengisi parameter `OUT p_affected` dengan `ROW_COUNT` dan memperbarui `paspor_dinas.status` (serta `updated_at` via trigger).
  - **Exception:** Melempar `RAISE EXCEPTION` jika status tidak valid, data tidak ditemukan, atau transisi status ilegal.
- **Contoh Pemanggilan:** `CALL sp_update_paspor_dinas_status('<paspor_dinas_uuid>', 'on_progress', NULL);`

##### 6. `sp_submit_pdln_report` ([schema.sql](schema.sql#L705-L726))
- **Kegunaan:** Menyimpan laporan akhir PDLN ke tabel `reports` setelah memvalidasi biaya tidak negatif dan belum ada laporan sebelumnya untuk `pdln_id` tersebut. Operasi `INSERT` ini secara otomatis memicu trigger `trg_reports_mark_pdln_done` untuk memverifikasi status `'approved'` dan menutup PDLN menjadi `'done'`.
- **Parameter:**
  - `p_pdln_id` (`UUID`, `IN`) — ID pengajuan PDLN.
  - `p_follow_up` (`TEXT`, `IN`) — Uraian tindak lanjut kegiatan.
  - `p_recommendation` (`TEXT`, `IN`) — Rekomendasi hasil kegiatan.
  - `p_cost_usage` (`NUMERIC(15, 2)`, `IN`) — Total realisasi penggunaan biaya (harus `>= 0`).
  - `p_file_path` (`TEXT`, `IN`) — Path berkas PDF laporan akhir.
- **Output / Efek:** Tidak mengembalikan nilai (`void`). Menambahkan 1 baris pada `reports` dan mengubah `pdln.status` menjadi `'done'` (via trigger).
  - **Exception:** Melempar `RAISE EXCEPTION` jika `p_cost_usage < 0`, laporan untuk PDLN sudah ada, atau PDLN tidak berstatus `'approved'` (dari trigger).
- **Contoh Pemanggilan:** `CALL sp_submit_pdln_report('<pdln_uuid>', 'Tindak lanjut...', 'Rekomendasi...', 1500000.00, 'uploads/reports/laporan.pdf');`

---

#### C. PostgreSQL Triggers (7 Trigger — `schema.sql` L731–L885)

Semua trigger function di PostgreSQL tidak menerima argumen eksplisit (`()`), melainkan membaca record `NEW` / `OLD` secara otomatis pada level baris (`FOR EACH ROW`) dan mengembalikan tipe `TRIGGER` (`RETURN NEW`).

##### 1. `trg_users_init_legal` → `fn_trg_users_init_legal()` ([schema.sql](schema.sql#L736-L753))
- **Event & Tabel:** `AFTER INSERT ON users FOR EACH ROW`
- **Kegunaan:** Menjamin relasi 1:1 `users` ↔ `user_legal` selalu konsisten dengan otomatis membuat baris awal `user_legal(user_id)` setiap kali akun baru terdaftar (menggunakan `ON CONFLICT (user_id) DO NOTHING` agar tetap idempoten). Dimanfaatkan langsung oleh `User::createBase()` di [models/User.php](models/User.php).
- **Parameter / Input Implisit:** `NEW.user_id` (UUID user yang baru di-insert).
- **Output / Efek:** Mengembalikan `NEW`; menyisipkan 1 baris kosong ke `user_legal` dengan `user_id = NEW.user_id`.

##### 2. `trg_paspor_dinas_updated_at` → `fn_trg_set_updated_at()` ([schema.sql](schema.sql#L756-L770))
- **Event & Tabel:** `BEFORE UPDATE ON paspor_dinas FOR EACH ROW`
- **Kegunaan:** Menjaga akurasi stempel waktu perubahan (`updated_at`) secara otomatis setiap kali baris `paspor_dinas` diperbarui, baik lewat aplikasi PHP maupun query SQL langsung.
- **Parameter / Input Implisit:** Record `NEW` yang sedang diperbarui.
- **Output / Efek:** Mengubah `NEW.updated_at := NOW()` dan mengembalikan `NEW` sebelum baris disimpan.

##### 3. `trg_validate_pdln_dates` → `fn_trg_validate_pdln_dates()` ([schema.sql](schema.sql#L773-L790))
- **Event & Tabel:** `BEFORE INSERT OR UPDATE OF start_date, end_date ON pdln FOR EACH ROW`
- **Kegunaan:** Menjaga integritas rentang tanggal kegiatan PDLN di level database agar tanggal selesai (`end_date`) tidak pernah lebih awal dari tanggal mulai (`start_date`).
- **Parameter / Input Implisit:** `NEW.start_date`, `NEW.end_date`.
- **Output / Efek:** Mengembalikan `NEW` jika valid; melempar `RAISE EXCEPTION 'End date (%) cannot be before start date (%).'` dan membatalkan operasi jika `NEW.end_date < NEW.start_date`.

##### 4. `trg_validate_program_dates` → `fn_trg_validate_program_dates()` ([schema.sql](schema.sql#L793-L810))
- **Event & Tabel:** `BEFORE INSERT OR UPDATE OF start_at, end_at ON programs FOR EACH ROW`
- **Kegunaan:** Menjaga integritas jadwal program Inbound/Outbound agar waktu berakhir (`end_at`) tidak lebih awal dari waktu mulai (`start_at`).
- **Parameter / Input Implisit:** `NEW.start_at`, `NEW.end_at`.
- **Output / Efek:** Mengembalikan `NEW` jika valid; melempar `RAISE EXCEPTION 'Program end_at (%) cannot be before start_at (%).'` jika `NEW.end_at < NEW.start_at`.

##### 5. `trg_reports_mark_pdln_done` → `fn_trg_reports_mark_pdln_done()` ([schema.sql](schema.sql#L814-L837))
- **Event & Tabel:** `AFTER INSERT ON reports FOR EACH ROW`
- **Kegunaan:** Menegakkan aturan bahwa laporan akhir hanya boleh ditambahkan ke PDLN aktif yang berstatus `'approved'`, sekaligus otomatis memindahkan status PDLN tersebut menjadi `'done'` dalam satu operasi atomik. Dimanfaatkan langsung oleh `Report::create()` di [models/Report.php](models/Report.php).
- **Parameter / Input Implisit:** `NEW.pdln_id`.
- **Output / Efek:** Memperbarui `pdln.status = 'done'` dan mengembalikan `NEW`. Jika tidak ada baris `pdln` aktif berstatus `'approved'` yang cocok (`NOT FOUND`), melempar `RAISE EXCEPTION 'Report can only be added to an approved PDLN.'` sehingga `INSERT` ke `reports` ikut di-rollback.

##### 6. `trg_pdln_participant_responded_at` → `fn_trg_pdln_participant_responded_at()` ([schema.sql](schema.sql#L841-L857))
- **Event & Tabel:** `BEFORE UPDATE OF status ON pdln_participants FOR EACH ROW`
- **Kegunaan:** Mencatat waktu respons peserta PDLN secara otomatis saat undangan berubah dari `'pending'` menjadi `'accepted'` atau `'declined'`.
- **Parameter / Input Implisit:** `OLD.status`, `NEW.status`, `NEW.responded_at`.
- **Output / Efek:** Jika `OLD.status = 'pending'` dan `NEW.status IN ('accepted', 'declined')`, mengisi `NEW.responded_at := COALESCE(NEW.responded_at, NOW())` lalu mengembalikan `NEW`.

##### 7. `trg_document_types_generate_code` → `fn_trg_document_types_generate_code()` ([schema.sql](schema.sql#L860-L883))
- **Event & Tabel:** `BEFORE INSERT OR UPDATE OF document_type_name, document_type_code ON document_types FOR EACH ROW`
- **Kegunaan:** Otomatis membentuk kode dokumen unik berformat `snake_case` (huruf kecil alfanumerik dipisah `_`) dari `document_type_name` apabila `document_type_code` dibiarkan kosong atau `NULL`.
- **Parameter / Input Implisit:** `NEW.document_type_name`, `NEW.document_type_code`.
- **Output / Efek:** Mengisi `NEW.document_type_code` dengan hasil normalisasi `REGEXP_REPLACE(LOWER(BTRIM(NEW.document_type_name)), '[^a-z0-9]+', '_', 'g')` (dengan trim `_` di awal/akhir) dan mengembalikan `NEW`.

---

## 3. Mapping Komponen & Routing Lengkap

### 3.1 Struktur Direktori & Inventaris File

```text
c:/xampp/htdocs/SiTIO/
├── .htaccess                     (31 L)  Konfigurasi Apache, rewrite front-controller, proteksi direktori
├── .gitignore                    (3 L)   Abaikan node_modules/, *.log, uploads/
├── .prettierrc.js                (11 L)  Konfigurasi formatter PHP 8.2 & JS/CSS
├── .husky/pre-commit             (9 L)   Git hook auto-format file staged
├── package.json / lockfiles      (11 L)  Tooling dev Prettier + Husky
├── php.ini                       (9 L)   Konfigurasi PHP runtime (Asia/Jakarta, pdo_pgsql, fileinfo, 10M/32M)
├── database.php                  (10 L)  Inisialisasi koneksi PDO persisten PostgreSQL
├── schema.sql                    (885 L) DDL 16 tabel, constraint, migrasi, indeks, 5 Function, 6 Procedure, 7 Trigger
├── seed.sql                      (98 L)  Data awal idempoten (Admin, TIK/TI/TMD/TMJ, 9 FAQ)
├── cleanup.sql                   (64 L)  Drop 6 Procedure, 12 Function/Trigger Function, dan 16 tabel
├── index.php                     (354 L) Front Controller, 53 Route, Gate Auth & Admin RBAC
├── mail_config.php               (26 L)  Konfigurasi SMTP via env vars (fallback preview HTML)
├── mail.php                      (318 L) Pure-PHP SMTP client + builder email undangan PDLN
├── pdln_docx_generator.php       (671 L) Generator surat PDLN (DOM XML DOCX + konversi PDF)
├── outbound_pdf_generator.php    (262 L) Generator PDF surat Outbound via Headless Chrome/Edge
├── inbound_pdf_generator.php     (156 L) Generator PDF surat Inbound (reuse engine Outbound)
├── style.css                     (3700 L) Stylesheet aktif utama aplikasi
├── public/dist/style.css         (1576 L) Stylesheet build/distribusi lama (tidak di-load aktif)
├── README.md                     (9 L)   Deskripsi ringkas proyek
├── models/                       (16 file, 2.377 L) Lapisan akses data PostgreSQL
├── pages/
│   ├── _helpers.php              (608 L) Helper global (escape, session, RBAC, upload, file ACL, HTTP errors)
│   ├── _layouts/                 (7 file, 436 L) Shell HTML, navbar, 2 sidebar, stepper, toast
│   ├── landing/                  (1 file, 508 L) Landing page publik + statistik Chart.js + FAQ
│   ├── file/                     (1 file, 64 L)  Protected file streamer (/files)
│   ├── dashboard/                (2 file, 1.114 L) Dashboard Admin & Dashboard User/Tamu
│   ├── profile/                  (2 file, 219 L) Profil & data legal pengguna login
│   ├── user/                     (13 file, 1.653 L) Login, logout, register 3-role, CRUD Users & Legal
│   ├── department/               (6 file, 254 L) CRUD Master Jurusan
│   ├── studyprogram/             (6 file, 319 L) CRUD Master Program Studi
│   ├── documenttype/             (6 file, 272 L) CRUD Master Jenis Dokumen PDLN
│   ├── faq/                      (6 file, 283 L) CRUD Master FAQ
│   ├── program/                  (6 file, 495 L) CRUD Master Program Inbound & Outbound
│   ├── ticket/                   (5 file, 473 L) Layanan Support Tickets & lampiran
│   ├── inbound/                  (6 file, 1.278 L) Pengajuan Inbound, Live Preview, PDF, Status
│   ├── outbound/                 (6 file, 1.146 L) Pengajuan Outbound, Live Preview, PDF, Status
│   ├── paspor_dinas/             (5 file, 442 L) Pengajuan Paspor Dinas / Exit Permit & Status
│   └── pdln/                     (13 file, 2.517 L) Pengajuan PDLN, AJAX Search, Invite, DOCX/PDF, Report
├── templates/
│   ├── docx_to_pdf.ps1           (42 L)  PowerShell COM bridge MS Word -> PDF
│   ├── pdln_letter_template.docx         Master template 3 surat PDLN (Menteri, Sekjen, Dirjen)
│   ├── pnj_logo.jpg                      Logo resmi PNJ untuk kop surat
│   ├── inbound/                  (2 file, 305 L) Template HTML warranty & exchange
│   └── outbound/                 (5 file, 553 L) Layout kop A4 & 4 template surat outbound
├── design/                               Arsip prototipe statis Astro (diblokir .htaccess)
├── uploads/                              Fallback upload & mail_previews (diblokir .htaccess)
└── *.svg, *.png, *.jpg                   Aset ilustrasi halaman login, landing, dashboard, error 403/404/405
```

---

### 3.2 Matriks Routing Lengkap (`index.php`)

Seluruh **53 route** yang didaftarkan pada array `$routes` di `index.php` (L29–L281):

| # | Route | Method | Gate `index.php` | Handler Target (`pages/...`) | Model / Service Utama | Keterangan |
|---|---|---|---|---|---|---|
| 1 | `/` | `GET` | Publik | `landing/landing_get.php` | `Faq`, SQL langsung | Halaman utama publik |
| 2 | `/landing` | `GET` | Publik | `landing/landing_get.php` | `Faq`, SQL langsung | Alias halaman utama |
| 3 | `/login` | `GET`, `POST` | Publik | `user/login_get.php`, `user/login_post.php` | `User` | Form & proses autentikasi |
| 4 | `/logout` | `POST` | Publik | `user/logout_post.php` | `User` | Hapus session & regenerasi ID |
| 5 | `/register` | `GET`, `POST` | Publik | `user/register_get.php`, `user/register_post.php` | `Department`, `StudyProgram`, `User`, `UserLegal` | Pilih peran / daftar |
| 6 | `/register/mahasiswa` | `GET`, `POST` | Publik | `user/register_get.php`, `user/register_post.php` | s.d. (`$registerRole='mahasiswa'`) | Registrasi mahasiswa |
| 7 | `/register/dosen` | `GET`, `POST` | Publik | `user/register_get.php`, `user/register_post.php` | s.d. (`$registerRole='dosen'`) | Registrasi dosen |
| 8 | `/register/struktural` | `GET`, `POST` | Publik | `user/register_get.php`, `user/register_post.php` | s.d. (`$registerRole='struktural'`) | Registrasi struktural |
| 9 | `/dashboard` | `GET` | Publik (adaptif) | `dashboard/dashboard_get.php` → `user_dashboard.php` | `User`, `PDLN`, `InboundRequest`, `OutboundRequest`, `Ticket` | Admin view vs User/Guest view |
| 10 | `/profile` | `GET`, `POST` | Auth | `profile/profile_get.php`, `profile/profile_post.php` | `User`, `UserLegal` | Edit profil & data legal pribadi |
| 11 | `/files` | `GET` | Publik (ACL internal) | `file/serve_get.php` | `_helpers.php` ACL | Streaming file dari `UPLOAD_ROOT` |
| 12 | `/departments` | `GET` | Admin | `department/dashboard_get.php` | `Department` | Daftar jurusan |
| 13 | `/departments/create` | `GET`, `POST` | Admin | `department/create_get.php`, `create_post.php` | `Department` | Tambah jurusan |
| 14 | `/departments/edit` | `GET`, `POST` | Admin | `department/edit_get.php`, `edit_post.php` | `Department` | Ubah jurusan |
| 15 | `/departments/delete` | `POST` | Admin | `department/delete_post.php` | `Department` | Soft-delete jurusan + prodi |
| 16 | `/study-programs` | `GET` | Admin | `studyprogram/dashboard_get.php` | `StudyProgram` | Daftar prodi |
| 17 | `/study-programs/create` | `GET`, `POST` | Admin | `studyprogram/create_get.php`, `create_post.php` | `Department`, `StudyProgram` | Tambah prodi |
| 18 | `/study-programs/edit` | `GET`, `POST` | Admin | `studyprogram/edit_get.php`, `edit_post.php` | `Department`, `StudyProgram` | Ubah prodi |
| 19 | `/study-programs/delete` | `POST` | Admin | `studyprogram/delete_post.php` | `StudyProgram` | Soft-delete prodi |
| 20 | `/faq` & `/faqs` | `GET` | Admin | `faq/dashboard_get.php` | `Faq` | Daftar FAQ (2 alias) |
| 21 | `/faq/create` & `/faqs/create` | `GET`, `POST` | Admin | `faq/create_get.php`, `create_post.php` | `Faq` | Tambah FAQ |
| 22 | `/faq/edit` & `/faqs/edit` | `GET`, `POST` | Admin | `faq/edit_get.php`, `edit_post.php` | `Faq` | Ubah FAQ |
| 23 | `/faq/delete` & `/faqs/delete` | `POST` | Admin | `faq/delete_post.php` | `Faq` | Hard-delete FAQ |
| 24 | `/inbound-programs` | `GET` | Admin | `program/dashboard_get.php` | `Program` (`$programType='inbound'`) | Daftar program inbound |
| 25 | `/inbound-programs/create` | `GET`, `POST` | Admin | `program/create_get.php`, `create_post.php` | `StudyProgram`, `Program` | Tambah program inbound |
| 26 | `/inbound-programs/edit` | `GET`, `POST` | Admin | `program/edit_get.php`, `edit_post.php` | `StudyProgram`, `Program` | Ubah program inbound |
| 27 | `/inbound-programs/delete` | `POST` | Admin | `program/delete_post.php` | `Program` | Soft-delete program inbound |
| 28 | `/outbound-programs` | `GET` | Admin | `program/dashboard_get.php` | `Program` (`$programType='outbound'`) | Daftar program outbound |
| 29 | `/outbound-programs/create` | `GET`, `POST` | Admin | `program/create_get.php`, `create_post.php` | `StudyProgram`, `Program` | Tambah program outbound |
| 30 | `/outbound-programs/edit` | `GET`, `POST` | Admin | `program/edit_get.php`, `edit_post.php` | `StudyProgram`, `Program` | Ubah program outbound |
| 31 | `/outbound-programs/delete` | `POST` | Admin | `program/delete_post.php` | `Program` | Soft-delete program outbound |
| 32 | `/document-types` | `GET` | Admin | `documenttype/dashboard_get.php` | `DocumentType` | Daftar jenis dokumen PDLN |
| 33 | `/document-types/create` | `GET`, `POST` | Admin | `documenttype/create_get.php`, `create_post.php` | `DocumentType` | Tambah jenis dokumen |
| 34 | `/document-types/edit` | `GET`, `POST` | Admin | `documenttype/edit_get.php`, `edit_post.php` | `DocumentType` | Ubah jenis dokumen |
| 35 | `/document-types/delete` | `POST` | Admin | `documenttype/delete_post.php` | `DocumentType` | Soft-delete jenis dokumen |
| 36 | `/users` | `GET` | Admin | `user/dashboard_get.php` | `User` | Daftar pengguna |
| 37 | `/users/create` | `GET`, `POST` | Admin | `user/create_get.php`, `create_post.php` | `Department`, `StudyProgram`, `User` | Tambah user oleh admin |
| 38 | `/users/details` | `GET` | Admin | `user/details_get.php` | `User`, `UserLegal`, `Department`, `StudyProgram` | Detail user + form legal |
| 39 | `/users/legal` | `POST` | Admin | `user/legal_post.php` | `User`, `UserLegal` | Simpan data legal user |
| 40 | `/users/edit` | `GET`, `POST` | Admin | `user/edit_get.php`, `edit_post.php` | `Department`, `StudyProgram`, `User`, `UserLegal` | Edit profil, aktivasi, & legal |
| 41 | `/users/delete` | `POST` | Admin | `user/delete_post.php` | `User` | Soft-delete user (+ proteksi self-delete) |
| 42 | `/pdln` | `GET` | Auth | `pdln/dashboard_get.php` | `PDLN` | Daftar PDLN (admin: semua; user: milik/accepted) |
| 43 | `/pdln/create` | `GET`, `POST` | Auth | `pdln/create_get.php`, `create_post.php` | `DocumentType`, `User`, `PDLN`, `PDLNParticipant`, `mail.php` | Form + Live Preview + Buat PDLN + Kirim Invite |
| 44 | `/pdln/edit` | `GET`, `POST` | Auth (Owner/Admin) | `pdln/edit_get.php`, `edit_post.php` | `PDLN`, `PDLNParticipant`, `PDLNDocument` | Ubah metadata kegiatan PDLN |
| 45 | `/pdln/details` | `GET` | Auth (Owner/Admin) | `pdln/details_get.php` | `PDLN`, `PDLNParticipant`, `PDLNDocument`, `DocumentType`, `Report`, `mail.php` | Detail, Stepper, Approval Admin, & Form Laporan |
| 46 | `/pdln/delete` | `POST` | Admin | `pdln/delete_post.php` | `PDLN` | Soft-delete PDLN |
| 47 | `/pdln/status` | `POST` | Admin | `pdln/status_post.php` | `PDLN` | Update status & nomor `sp_setneg` |
| 48 | `/pdln/report` | `POST` | Auth (Owner/Admin) | `pdln/report_post.php` | `PDLN`, `Report` | Unggah laporan akhir (status `approved -> done`) |
| 49 | `/pdln/user-search` | `GET` | Auth | `pdln/user_search_get.php` | `User` | JSON API pencarian peserta PDLN |
| 50 | `/pdln/invite` | `GET`, `POST` | Publik (Token) | `pdln/invite_get.php`, `invite_post.php` | `PDLNParticipant` | Halaman konfirmasi ACC/Decline undangan tim |
| 51 | `/pdln/generate-doc` | `GET`, `POST` | Auth | `pdln/generate_doc_post.php` | `pdln_docx_generator.php`, `PDLN`, `PDLNParticipant` | Unduh PDF surat PDLN (dari form/DB) |
| 52 | `/inbound`, `/inbound/create`, `/inbound/details`, `/inbound/generate-doc`, `/inbound/status` | `GET`/`POST` | Publik (kecuali `/status` = Admin) | `inbound/*.php` | `InboundRequest`, `Program`, `inbound_pdf_generator.php` | Siklus lengkap Inbound |
| 53 | `/outbound`, `/outbound/create`, `/outbound/details`, `/outbound/generate-doc`, `/outbound/status` | `GET`/`POST` | Auth (kecuali `/status` = Admin) | `outbound/*.php` | `OutboundRequest`, `Program`, `User`, `outbound_pdf_generator.php` | Siklus lengkap Outbound |
| — | `/paspor-dinas`, `/create`, `/details`, `/status` | `GET`/`POST` | Auth (kecuali `/status` = Admin) | `paspor_dinas/*.php` | `PasporDinas` | Siklus lengkap Paspor Dinas |
| — | `/tickets`, `/create`, `/details`, `/edit` | `GET`/`POST` | Publik (kecuali `/edit` = Admin) | `ticket/*.php` | `Ticket`, `TicketMedia` | Siklus lengkap Support Tickets |

*(Catatan: `/faq/*` dan `/faqs/*` merupakan 4 pasang route alias identik; total entri key dalam `$routes` di `index.php` tepatnya **66 path key**).*

---

### 3.3 Matriks Dependensi Antar-Komponen

| Modul | File Controller/View | Layout / Helper | Model yang Dipakai | Service Eksternal | Tabel Database | Direktori Upload |
|---|---|---|---|---|---|---|
| **Landing** | `pages/landing/landing_get.php` | `_helpers.php` (standalone HTML) | `Faq`, `$conn` langsung | Chart.js CDN, Google Maps Embed | `pdln`, `inbound_requests`, `outbound_requests`, `programs`, `faqs` | — |
| **Dashboard** | `dashboard_get.php`, `user_dashboard.php` | `header`, `footer`, `progress_stepper` | `User`, `PDLN`, `InboundRequest`, `OutboundRequest`, `Ticket` | Chart.js CDN | `users`, `pdln`, `pdln_participants`, `inbound_requests`, `outbound_requests`, `programs`, `tickets` | — |
| **Auth & User** | `pages/user/*.php`, `pages/profile/*.php` | `header`, `footer` (kecuali login/register standalone) | `User`, `UserLegal`, `Department`, `StudyProgram` | SweetAlert2 CDN | `users`, `user_legal`, `departments`, `study_programs` | — |
| **Master Data** | `department/*`, `studyprogram/*`, `documenttype/*`, `faq/*`, `program/*` | `header`, `footer` | `Department`, `StudyProgram`, `DocumentType`, `Faq`, `Program` | SweetAlert2 CDN | `departments`, `study_programs`, `document_types`, `faqs`, `programs` | — |
| **PDLN** | `pages/pdln/*.php` (13 file) | `header`, `footer`, `progress_stepper` (invite standalone) | `PDLN`, `PDLNParticipant`, `PDLNDocument`, `DocumentType`, `Report`, `User` | `mail.php`, `pdln_docx_generator.php`, `docx_to_pdf.ps1`, LibreOffice/Word | `pdln`, `pdln_participants`, `pdln_documents`, `document_types`, `reports`, `users`, `user_legal`, `departments`, `study_programs` | `uploads/pdln`, `uploads/reports`, `uploads/mail_previews` |
| **Paspor Dinas** | `pages/paspor_dinas/*.php` (5 file) | `header`, `footer` | `PasporDinas` | — | `paspor_dinas`, `pdln`, `pdln_participants`, `users` | `uploads/paspor-dinas` |
| **Inbound** | `pages/inbound/*.php` (6 file) | `header`, `footer`, `progress_stepper` | `InboundRequest`, `Program` | `inbound_pdf_generator.php` → `outbound_pdf_generator.php`, Chrome/Edge | `inbound_requests`, `programs`, `study_programs` | `uploads/inbound` |
| **Outbound** | `pages/outbound/*.php` (6 file) | `header`, `footer`, `progress_stepper` | `OutboundRequest`, `Program`, `User` | `outbound_pdf_generator.php`, Chrome/Edge | `outbound_requests`, `programs`, `users`, `user_legal`, `departments`, `study_programs` | `uploads/outbound` |
| **Tickets** | `pages/ticket/*.php` (5 file) | `header`, `footer` | `Ticket`, `TicketMedia` | — | `tickets`, `ticket_media` | `uploads/tickets` |
| **File Server** | `pages/file/serve_get.php` | `_helpers.php` (`storage_path`, `can_access_file`, `guest_can_access_file`) | `$conn` langsung | `finfo` | `paspor_dinas`, `outbound_requests`, `ticket_media`, `tickets`, `reports`, `pdln`, `pdln_participants`, `pdln_documents`, `inbound_requests` | `UPLOAD_ROOT` (`../sitio-uploads/`) & `uploads/` |

---

### 3.4 Matriks Hak Akses Peran (RBAC Matrix)

| Fitur / Aksi | Guest (Tamu) | Mahasiswa | Dosen | Struktural | Admin |
|---|:---:|:---:|:---:|:---:|:---:|
| Landing Page (`/`, `/landing`) | Baca | Baca | Baca | Baca | Baca |
| Login & Registrasi | Ya | Redirect `/dashboard` | Redirect `/dashboard` | Redirect `/dashboard` | Redirect `/dashboard` |
| Dashboard (`/dashboard`) | Guest View + Statistik | User View + Carousel | User View + Carousel | User View + Carousel | Admin View + 5 KPI + Tabel |
| Profil & Data Legal (`/profile`) | Tolak (Redirect) | Milik sendiri | Milik sendiri | Milik sendiri | Milik sendiri |
| **Inbound** (Daftar, Buat, Detail, Cetak PDF) | Ya (via Session / Email Lookup) | Milik sendiri (by email) | Milik sendiri (by email) | Milik sendiri (by email) | Semua + Update Status & Final Letter |
| **Tickets** (Daftar, Buat, Detail) | Ya (via Session / Email Lookup) | Milik sendiri (by email) | Milik sendiri (by email) | Milik sendiri (by email) | Semua + Jawab (`Mark Done`) |
| **Outbound** (Daftar, Buat, Detail, Cetak PDF) | Tolak | Milik sendiri | Milik sendiri | Milik sendiri | Semua + Pilih User + Status & Final Letter |
| **PDLN** (Daftar, Buat, Edit, Detail, Cetak PDF, Report) | Tolak (kecuali `/pdln/invite` via token) | Creator / Participant (`accepted`) | Creator / Participant (`accepted`) | Creator / Participant (`accepted`) | Semua + Ubah `need_paspor_dinas` + Status/SP Setneg + Delete |
| **Paspor Dinas** (Daftar, Buat, Detail) | Tolak | Milik sendiri (jika participant PDLN) | Milik sendiri (jika participant PDLN) | Milik sendiri (jika participant PDLN) | Semua + Update Status |
| **Master Data** (`Departments`, `Study Programs`, `Programs`, `Document Types`, `FAQs`, `Users`) | Tolak | `403` | `403` | `403` | CRUD Penuh |
| **File Terproteksi** (`/files?path=...`) | File Inbound/Ticket di session/email tamu | File milik sendiri + PDLN tim + semua Inbound* | s.d. | s.d. | Semua file |

*\*Lihat Catatan Audit di Bagian 14 mengenai aturan akses file Inbound pada `can_access_file()`.*

---
## 4. Alur Kerja Sistem End-to-End (E2E Workflows)

### 4.1 Siklus Request HTTP, Front Controller & Error Handling

```text
Browser                   Apache (.htaccess)                index.php                 _helpers.php             pages/<modul>
  |                               |                             |                           |                        |
  |-- GET/POST /SiTIO/<route> --->|                             |                           |                        |
  |                               |--[Blokir direktori/file]--->|                           |                        |
  |<-- 403 Forbidden -------------|  (models, pages, uploads,   |                           |                        |
  |                               |   .git, design, *.sql)      |                           |                        |
  |                               |                             |                           |                        |
  |                               |--[File statis eksis]------->|                           |                        |
  |<-- 200 OK (style.css, svg) ---|                             |                           |                        |
  |                               |                             |                           |                        |
  |                               |--[Non-file/Non-dir]-------->|                           |                        |
  |                               |   Rewrite -> index.php?page |                           |                        |
  |                               |                             |-- define SITIO_ENTRY      |                        |
  |                               |                             |-- load database & helpers |                        |
  |                               |                             |-- parse $route, $method   |                        |
  |                               |                             |                           |                        |
  |                               |                             |--[Route tidak ada]------->| abort_http(404)        |
  |                               |                             |--[Method tidak cocok]---->| abort_http(405)        |
  |                               |                             |                           |                        |
  |                               |                             |--[Bukan $publicRoutes]--->| require_auth()         |
  |                               |                             |   (gagal -> 302 /login?auth=required)              |
  |                               |                             |--[Admin prefix/route]---->| require_role(["admin"])|
  |                               |                             |   (bukan admin -> abort_http(403))                 |
  |                               |                             |                           |                        |
  |                               |                             |-- require target controller ---------------------->|
  |<-- HTML / JSON / PDF Stream / 302 Redirect ----------------------------------------------------------------------|
```

---

### 4.2 Autentikasi, Registrasi Multi-Role, & Aktivasi Akun

1. **Pemilihan Peran & Form Registrasi (`GET /register` → `GET /register/{mahasiswa|dosen|struktural}`):**
   - `pages/user/register_get.php` memeriksa `auth_user() !== null` → jika sudah login langsung redirect `/dashboard`.
   - Tanpa peran valid, merender 3 kartu pilihan peran (`role-grid`).
   - Untuk `mahasiswa`, JS `syncStudyPrograms()` (L278–L297) memfilter dropdown `#study_program_id` secara dinamis berdasarkan atribut `data-department-id` agar hanya prodi milik jurusan terpilih yang aktif.
2. **Pemrosesan Registrasi (`POST /register/{role}` → `pages/user/register_post.php`):**
   - Validasi `nik` (wajib, maks. 16 char), lalu validasi field spesifik peran: `struktural` (`nip`, `position`), `dosen` (`nip`, `department_id`), `mahasiswa` (`nim`, `department_id`, `study_program_id`, `admission_date` + cek `StudyProgram::find()` memastikan prodi memang milik jurusan tersebut).
   - Memanggil `User::createStruktural()` / `createDosen()` / `createMahasiswa()` → masuk ke `User::createBase()` yang dalam **1 transaksi PDO** melakukan: validasi email (`FILTER_VALIDATE_EMAIL`) & password (min. 8 char), `password_hash(..., PASSWORD_BCRYPT)`, `INSERT INTO users ... RETURNING user_id` (`is_active` default `FALSE`), serta `INSERT INTO user_legal (user_id)`.
   - Kemudian `UserLegal::update()` mengisi kolom `nik` serta `nim`/`nip` awal. Redirect ke `/login?registered=1`.
3. **Aktivasi oleh Admin (`GET/POST /users/edit`):**
   - Akun baru belum bisa login karena `User::login()` mensyaratkan `is_active = TRUE`.
   - Admin membuka `/users` → Edit user → mencentang `#is_active` → `POST /users/edit` menyimpan `is_active = true`. (Proteksi: admin tidak boleh menonaktifkan atau menghapus akunnya sendiri).
4. **Login, Session Idle Timeout, & Logout (`POST /login`, `POST /logout`):**
   - `User::login()` mencocokkan `LOWER(email) = ? OR phone = ?` dengan `deleted_at IS NULL AND is_active = TRUE`, memverifikasi `password_verify()`, memanggil `start_session()` (cookie `HttpOnly`, `SameSite=Lax`, idle timeout 2 jam), `session_regenerate_id(true)`, dan menyimpan `$_SESSION["user_id"]`.
   - Pada setiap request berikutnya, `auth_user()` memuat data user terbaru dari DB (di-cache di `$GLOBALS["auth_user"]`). Jika akun dinonaktifkan/dihapus saat sesi berjalan, session langsung dibersihkan.
   - `POST /logout` memanggil `User::logout()` (`unset($_SESSION["user_id"])` + `session_regenerate_id(true)`) lalu redirect `/login`.

---

### 4.3 Pengajuan PDLN, Undangan Tim, Surat DOCX/PDF, & Pelaporan

```text
  [Start: User submit /pdln/create]
  (Upload dokumen wajib + Invite tim)
                  |
                  v
           +-------------+
     +---->|   pending   +----------------------------+
     |     +------+------+                            |
     |            |                                   | (Admin /pdln/status:
     |            | Admin /pdln/status                |  langsung approve
     |            v                                   |  [wajib SP Setneg]
     |     +--------------+   Admin /pdln/status      |  atau reject)
     |     | verification +----------------------+    |
     |     +------+-------+   (Wajib SP Setneg)  |    |
     |            |                              v    v
     |            | Admin /pdln/status     +------------+
     |            v (ditolak)              |  approved  |
     |     +--------------+                +-----+------+
     |     |   rejected   |                      | Creator / Participant /
     |     +------+-------+                      | Admin submit /pdln/report
     |            |                              | (1 transaksi atomik)
     +------------+                              v
       Admin /pdln/status                  +------------+
       (Re-open -> pending)                |    done    | (Final)
                                           +------------+
```

*(Catatan: `pending` dapat langsung menuju `verification`, `approved` [wajib `sp_setneg`], atau `rejected`; `verification` menuju `approved` [wajib `sp_setneg`] atau `rejected`; `rejected` dapat dibuka ulang ke `pending`; `approved` berpindah ke `done` hanya lewat `Report::create()` dalam satu transaksi atomik.)*

**Penelusuran E2E PDLN:**
1. **Form & Live Preview (`GET /pdln/create` — `pages/pdln/create_get.php`):**
   - Memuat daftar `DocumentType` aktif, 50 pengguna aktif non-admin awal (`User::search`), serta profil lengkap creator (`pdln_fetch_participants_for_doc`).
   - User dapat mencari anggota tim melalui input `#participant_search` yang memanggil `GET /pdln/user-search?q=...` (debounced 200ms, JSON) dan menambahkannya sebagai chip (`participant_id[]`). Creator selalu otomatis tercantum (`You`).
   - Panel kanan merender **Live Preview Surat A4** (`sekjen`, `dirjen`, `menteri`, atau `all` 3 surat gabungan) secara real-time. Klik **Download PDF** mengirim POST ke `/pdln/generate-doc` (`formnovalidate`, divalidasi field activity via JS `validatePdlnActivityFields`).
2. **Submit & Kirim Undangan (`POST /pdln/create` — `pages/pdln/create_post.php`):**
   - Validasi 8 field activity wajib + `end_date >= start_date`, gabungkan `$creator` ke `$participantIds`, pastikan semua `document_types` dengan `is_required = true` terlampir.
   - Upload seluruh dokumen PDF (maks. 2 MB per file) ke `UPLOAD_ROOT/pdln/`. Jika ada error di tengah jalan, seluruh file yang sudah tersimpan dihapus (`@unlink`).
   - `PDLN::create()` menjalankan **1 transaksi PDO**: `INSERT pdln` (`status='pending'`, `need_paspor_dinas=true`), `INSERT pdln_participants` (creator = `accepted` & `invite_token=NULL`; undangan lain = `pending` & `invite_token=bin2hex(random_bytes(32))`), dan `INSERT pdln_documents`.
   - Setelah commit, `PDLNParticipant::pendingInvitations($pdlnId)` dipanggil dan tiap peserta undangan dikirimi email melalui `send_pdln_invite_email()` (SMTP langsung bila dikonfigurasi, dan selalu menyimpan HTML preview di `uploads/mail_previews/`). Creator juga dapat menyalin link undangan (`Copy Link`) langsung dari halaman `/pdln/details`.
3. **Konfirmasi Undangan Tim (`GET/POST /pdln/invite?token=...`):**
   - Route publik berbasis token unik 64-hex. `PDLNParticipant::findByToken()` memuat detail kegiatan & undangan.
   - Jika user sedang login dengan akun berbeda (bukan admin dan `user_id != invite.user_id`), sistem menolak (`wrongAccount` di GET / `403` di POST).
   - Klik **Accept & Join Team** (`accepted`) atau **Decline** (`declined`) menjalankan `PDLNParticipant::respondByToken()` (`WHERE invite_token = ? AND status = 'pending'`). Setelah `accepted`, peserta otomatis mendapatkan akses baca/edit/report/cetak pada PDLN tersebut (`PDLN::hasAccess()`).
4. **Generate Surat Resmi DOCX → PDF (`GET/POST /pdln/generate-doc`):**
   - Menyalin `templates/pdln_letter_template.docx` ke temp dir → membuka `word/document.xml` via `ZipArchive` + `DOMDocument`/`DOMXPath` → menyaring blok surat (`pdln_docx_filter_template_section`) berdasarkan posisi `<w:sdt>` kop surat → mengganti placeholder lintas `<w:t>` (`pdln_docx_replace_in_paragraph`) sambil mempertahankan styling → mengisi tabel peserta (`pdln_docx_populate_participant_table`).
   - Mengonversi `.docx` ke `.pdf` lewat LibreOffice (`soffice --headless --convert-to pdf`) atau fallback Windows PowerShell COM (`templates/docx_to_pdf.ps1` → `Word.Application.ExportAsFixedFormat(..., 17)`), lalu streaming sebagai `attachment` dan membersihkan file sementara.
5. **Verifikasi Admin (`POST /pdln/status`) & Pelaporan Akhir (`POST /pdln/report`):**
   - Admin memindahkan status sesuai `PDLN::TRANSITIONS`; saat `approved`, input `sp_setneg` wajib tidak kosong.
   - Begitu status `approved`, form **Report** terbuka pada `/pdln/details`. Pengguna mengunggah laporan PDF (maks. 10 MB ke `uploads/reports`) + `follow_up`, `recommendation`, `cost_usage`.
   - `Report::create()` dalam **1 transaksi** menyisipkan baris ke `reports` dan mengubah `pdln.status` dari `approved` menjadi `done` (atomic guard `WHERE status = 'approved'`).

---

### 4.4 Pengajuan Paspor Dinas & Exit Permit

```text
  [Start: User submit /paspor-dinas/create]
  (create: 5 berkas wajib | exit_permit: 0 berkas)
                        |
                        v
            +-----------------------+
            |  waiting_submission   +-------------------+
            +-----------+-----------+                   |
                        | Admin /paspor-dinas/status    |
                        v                               |
            +-----------------------+                   | Admin
            |      on_progress      +-------------------+ /paspor-dinas/status
            +-----------+-----------+                   |
                        | Admin /paspor-dinas/status    |
                        v                               |
            +-----------------------+                   |
            |    waiting_pickup     +-------------------+
            +-----------+-----------+                   |
                        | Admin /paspor-dinas/status    v
                        v                       +---------------+
            +-----------------------+           |   cancelled   | (Final)
            |         done          | (Final)   +---------------+
            +-----------------------+
```

1. **Eligibility Check (`GET /paspor-dinas/create`):** `PasporDinas::eligiblePdlns($userId)` hanya menampilkan PDLN aktif tempat user terdaftar di `pdln_participants` dan belum memiliki baris di `paspor_dinas` untuk `(pdln_id, user_id)`.
2. **Pemilihan Jenis (`create` vs `exit_permit`):** JS `syncFiles()` menyembunyikan dan men-disable 5 input berkas saat user memilih `exit_permit`.
3. **Upload & Penyimpanan (`POST /paspor-dinas/create`):** Memverifikasi ulang `$pdlnId` masuk daftar eligible. Untuk `type = 'create'`, 5 berkas (`family_card`, `birth_certificate`, `latest_school_certificate`, `formal_photo`, `sk_pns`) wajib diunggah (PDF/JPG/PNG, maks. 5 MB per berkas) ke `UPLOAD_ROOT/paspor-dinas/`. Kegagalan apa pun men-trigger rollback `@unlink()`.
4. **Update Status Admin (`POST /paspor-dinas/status`):** Memvalidasi transisi ketat sesuai `PasporDinas::TRANSITIONS` dan memperbarui `updated_at = NOW()`.

---

### 4.5 Pengajuan Inbound (Tamu, User, & Admin) + PDF Generator

1. **Akses Tamu & Email Lookup (`GET /inbound`):**
   - **Admin:** melihat seluruh `InboundRequest::all()`.
   - **User Login:** melihat milik email akunnya (`allByEmail($currentUser["email"])`).
   - **Tamu (Guest):** melihat gabungan pengajuan yang ID-nya tersimpan di `$_SESSION["guest_inbound_ids"]` DAN pengajuan dengan email yang dicari melalui form `GET /inbound?email=...` (disimpan ke `$_SESSION["guest_lookup_email"]`).
2. **Pembuatan & Live Preview (`GET/POST /inbound/create`):**
   - Form mengisi 12 data identitas + program inbound + jenis surat (`warranty` / `exchange`) + 2 file PDF wajib (`loa_file`, `paspor_file`, maks. 2 MB per file ke `uploads/inbound`).
   - Live Preview kanan merender HTML kop surat PNJ + isi surat sesuai `letter_type` (`SP Penjamin` atau `Izin Belajar`). Tombol **Download PDF** mengirim POST ke `/inbound/generate-doc` → `inbound_generate_pdf_file()` → `templates/inbound/{warranty|exchange}.php` + `templates/outbound/_layout.php` → konversi Headless Chrome/Edge (`outbound_convert_html_to_pdf()`).
   - Saat tamu berhasil submit, `guest_remember_id("guest_inbound_ids", $inboundId)` dipanggil agar tamu dapat langsung membuka `/inbound/details?id=...`, mengunduh PDF, dan mengakses lampirannya via `/files`.
3. **Verifikasi Admin (`POST /inbound/status`):**
   - Admin dapat memindahkan status ke `pending` / `verification` / `approved` / `rejected`. Jika memilih `approved` dan `final_letter` belum pernah diunggah, file PDF `final_letter` (maks. 2 MB) wajib diunggah.

---

### 4.6 Pengajuan Outbound & 4 Template Surat Resmi

1. **Daftar & Pembuatan (`GET /outbound`, `GET/POST /outbound/create`):**
   - Khusus pengguna terautentikasi. Admin dapat memilih target user aktif non-admin dari dropdown `#user_id`; non-admin otomatis terikat ke akun sendiri (readonly).
   - Mendukung 4 template surat resmi:
     - `enrollment` (`templates/outbound/enrollment.php` — Statement of Enrollment, B. Inggris)
     - `visa_recommendation` (`templates/outbound/visa_recommendation.php` — Visa Application Recommendation, B. Inggris)
     - `passport_recommendation` (`templates/outbound/passport_recommendation.php` — Rekomendasi Pembuatan Paspor ke Imigrasi, B. Indonesia)
     - `director_recommendation` (`templates/outbound/director_recommendation.php` — Director Recommendation Letter, B. Inggris)
   - Live Preview secara otomatis menggabungkan data `users` + `user_legal` (`nim`, `nip`, `paspor_num`) + `departments` + `study_programs` + `programs` (`outbound_fetch_user_for_doc`), dengan format tanggal ordinal Inggris (`10<sup>th</sup>`).
   - Upload 1 file PDF wajib `loa_file` (maks. 2 MB ke `uploads/outbound`).
2. **Generate PDF (`GET/POST /outbound/generate-doc`) & Approval Admin (`POST /outbound/status`):**
   - Menggunakan engine yang sama (`outbound_generate_pdf_file()` → Headless Chrome/Edge `--headless=new --no-pdf-header-footer --print-to-pdf`).
   - Admin mengubah status dan wajib mengunggah `final_letter` PDF saat `approved`.

---

### 4.7 Support Tickets (Tamu, User, & Admin)

1. **Pengajuan (`GET/POST /tickets/create`):**
   - Dapat diakses publik (tamu), user login (email otomatis terkunci readonly milik akun), atau admin (email bebas).
   - Mendukung 1 lampiran opsional `attachment` (PDF/JPG/PNG, maks. 2 MB) disimpan ke `uploads/tickets` dan dicatat di `ticket_media` (`type = 'image' | 'pdf'`). Jika penyimpanan file atau insert `ticket_media` gagal, tiket yang baru dibuat otomatis di-soft-delete (`$ticket->delete($ticketId)`) dan file di-unlink sebagai kompensasi rollback.
   - Jika pengaju adalah tamu, ID tiket dicatat di `$_SESSION["guest_ticket_ids"]`.
2. **Pelacakan & Jawaban Admin (`GET /tickets`, `GET /tickets/details`, `POST /tickets/edit`):**
   - Status tiket bersifat *derived* (tanpa kolom status): `trim($row["answer"]) !== ""` → `Done`, kosong → `Pending`.
   - Admin melihat tombol `Mark Done` yang mengarahkan ke `/tickets/details?id=...&focus=answer` (memfokuskan textarea `#answer`), lalu submit `POST /tickets/edit` untuk menyimpan jawaban.

---

### 4.8 Penyajian File Terproteksi (`/files`)

1. Seluruh tautan file unggahan di view dibungkus `media_url($path)` → `/SiTIO/files?path=uploads/...`.
2. `pages/file/serve_get.php` menjalankan pipeline verifikasi 5 tahap:
   - **Validasi Prefix:** `$path` harus diawali `uploads/`.
   - **Resolusi Fisik + Anti-Traversal:** Mencari di `UPLOAD_ROOT` (`../sitio-uploads/`) terlebih dahulu, lalu fallback ke `<project>/uploads/`; memastikan `realpath($targetPath)` berada ketat di bawah `realpath($baseDir) . DIRECTORY_SEPARATOR` dan `is_file()`.
   - **Otorisasi Tamu (`$user === null`):** Memanggil `guest_can_access_file($path)` (cek `guest_inbound_ids`, `guest_ticket_ids`, atau `guest_lookup_email`). Bila gagal → redirect `/login?auth=required`.
   - **Otorisasi User Login:** Memanggil `can_access_file($path, $user)` (Admin selalu `true`; non-admin dicek kepemilikan pada `paspor_dinas`, `outbound_requests`, `ticket_media`, `reports`, `pdln_documents`, dan `inbound_requests`). Bila gagal → `abort_http(403)`.
   - **Streaming Aman:** Mengirim `Content-Type` dari `mime_type($real)`, `Content-Length`, `X-Content-Type-Options: nosniff`, `Content-Disposition: inline`, dan `readfile($real)`.

---

### 4.9 Analitik Landing Page & Dashboard Dual-View

- **Landing Page (`GET /`, `/landing`):** Menghitung ringkasan status 3 modul (`approved+done`, `pending+verification`, `rejected`), Top 6 negara tujuan gabungan `pdln UNION ALL outbound_requests`, serta memuat seluruh `faqs`. Merender counter animasi (`IntersectionObserver`), 3 Doughnut Chart, 1 Horizontal Bar Chart (Chart.js 4.6.1), accordion FAQ (3 pertama terbuka), dan peta kampus PNJ.
- **Dashboard (`GET /dashboard`):**
  - `dashboard_get.php` mengumpulkan hitungan 4–5 KPI, tren bulanan tahun berjalan (12 bulan untuk `PDLN`, `Outbound`, `Inbound`), serta Top 5 negara tujuan dari `pdln`.
  - **Jika Admin:** merender 5 KPI card (`Users`, `PDLN`, `Inbound`, `Outbound`, `Tickets`), 2 grafik Chart.js (Line Chart tren + Horizontal Bar Chart Top Countries), dan tabel 5 PDLN terbaru.
  - **Jika Non-Admin / Tamu:** mendelegasikan ke `user_dashboard.php` yang merender 3 kartu KPI bergaya watermark SVG, grafik tren dengan toggle legend kustom, Top Countries, serta **My Applications Carousel** yang menggabungkan pengajuan `Outbound` + `PDLN` + `Inbound` milik user (atau `guest_inbound_ids` untuk tamu), diurutkan terbaru dan masing-masing dilengkapi komponen `progress_stepper.php`.

---

## 5. Dokumentasi Kode Baris-per-Baris — Konfigurasi, Infrastruktur, & Database

### 5.1 [.htaccess](.htaccess) (31 baris)
| Baris | Penjelasan Detail |
|---|---|
| `L1-L2` | Mengaktifkan `RewriteEngine On` dan mematikan directory browsing (`Options -Indexes`). |
| `L4-L7` | Memblokir akses HTTP langsung (`[F,END,NC]` → 403) ke folder `models/`, `pages/`, `uploads/`, serta file sensitif `database.php`, `schema.sql`, `cleanup.sql`, `php.ini`, `php_error.log`. |
| `L9-L12` | Memblokir akses ke metadata repo & file non-runtime: `.git/`, `design/`, `seed.sql`, `README.md`, `package.json`, `package-lock.json`, `pnpm-lock.yaml`, `pnpm-workspace.yaml`. |
| `L14-L15` | Komentar aturan blokir generik ekstensi `.log|.ini|.php|.sql|.old` (dinonaktifkan agar `index.php` dan aset dapat berjalan). |
| `L17-L19` | Direktif `suPHP_ConfigPath php.ini` bila Apache memakai `mod_suphp`. |
| `L20-L27` | Konfigurasi `mod_php`: aktifkan `log_errors`, arahkan ke `php_error.log`, timezone `Asia/Jakarta`, ekstensi `pdo_pgsql`, batas `upload_max_filesize 10M` dan `post_max_size 32M`. |
| `L29-L31` | Aturan Front Controller: bila `REQUEST_FILENAME` bukan file (`!-f`) dan bukan direktori (`!-d`), rewrite ke `index.php?page=$1` dengan mempertahankan query string (`[L,QSA]`). |

### 5.2 [php.ini](php.ini) (9 baris)
| Baris | Penjelasan Detail |
|---|---|
| `L1-L2` | Mengaktifkan pencatatan error PHP ke file `php_errors.log`. |
| `L3` | Menetapkan zona waktu default server `Asia/Jakarta`. |
| `L4-L5` | Memuat ekstensi wajib `pdo_pgsql` (PostgreSQL) dan `fileinfo` (validasi MIME upload). |
| `L6-L9` | Mengaktifkan `file_uploads=On`, batas file `10M`, batas total POST `32M`, dan maksimal `5` file upload per request (tepat memenuhi 5 berkas Paspor Dinas; *catatan:* bila `document_types` PDLN melebihi 5 dokumen, batas ini perlu dinaikkan). |

### 5.3 [database.php](database.php) (10 baris)
| Baris | Penjelasan Detail |
|---|---|
| `L1-L5` | Deklarasi kredensial koneksi PostgreSQL lokal: `$user = "postgres"`, `$pass = "abcd1234"`, `$dbname = "tes_sitio"`. |
| `L6-L10` | Membuat instance global `$conn = new PDO("pgsql:host=localhost;port=5432;dbname=$dbname", ...)` dengan mode exception (`ERRMODE_EXCEPTION`), fetch default asosiatif (`FETCH_ASSOC`), dan koneksi persisten (`ATTR_PERSISTENT => true`). |

### 5.4 [schema.sql](schema.sql) (885 baris)
| Baris | Penjelasan Detail |
|---|---|
| `L1-L5` | Header & `ROLLBACK;` defensif untuk membersihkan transaksi menggantung bila skrip sebelumnya gagal. |
| `L7-L24` | Transaksi blok pertama: `DROP TABLE IF EXISTS` seluruh 16 tabel dalam urutan terbalik dependensi FK (`paspor_dinas` paling awal hingga `departments` paling akhir). |
| `L26-L38` | Tabel `departments` + penghapusan constraint unik lama + pembuatan partial unique index `departments_name_unique`. |
| `L40-L61` | Tabel `study_programs` + penegasan FK `ON DELETE CASCADE` ke `departments` + partial unique index komposit `(study_program_name, department_id)`. |
| `L63-L79` | Tabel `programs` dengan check `program_type IN ('inbound','outbound')` dan constraint `programs_outbound_dest_check`. |
| `L81-L91` | Tabel `document_types` + partial unique index `document_types_code_unique`. |
| `L93-L97` | Tabel `faqs` (tanpa soft delete). |
| `L99-L115` | Tabel `tickets` dan `ticket_media` (Composite PK `(ticket_id, path)`, check `type IN ('image','pdf')`). |
| `L117-L166` | Tabel `users` lengkap dengan `users_role_fields_check` (4 cabang aturan ketat atribut per peran) + partial unique index email dan phone. |
| `L168-L178` | Tabel `user_legal` (1:1 PK=FK ke `users`). |
| `L180-L199` | Tabel `pdln` dengan 5 nilai status valid, `sp_setneg`, `created_by`, dan `need_paspor_dinas`. |
| `L201-L216` | Tabel `pdln_participants` (Composite PK `(pdln_id, user_id)`, status `pending/accepted/declined`, `invite_token` unik parsial). |
| `L218-L236` | Tabel `pdln_documents` dan `reports` (`pdln_id UNIQUE`, `cost_usage NUMERIC(15,2)`). |
| `L238-L283` | Tabel `inbound_requests` (2 `letter_type`) dan `outbound_requests` (4 `letter_type`). |
| `L285-L301` | Tabel `paspor_dinas` (`UNIQUE (pdln_id, user_id)`, 5 kolom berkas nullable). |
| `L303-L345` | Blok migrasi idempoten `ALTER TABLE paspor_dinas` + `UPDATE` pemetaan status lama ke status v2 + `DROP NOT NULL` pada 5 kolom dokumen. |
| `L347-L363` | Transaksi pembuatan 10 indeks lookup (`LOWER(email)`, `created_by`, `status`, `user_id`, `pdln_id`, `program_id`, `LOWER(mail)`). |
| `L387-L545` | Blok **5 Functions SQL & PL/pgSQL**: `fn_is_user_legal_complete` (`L393`), `fn_user_legal_progress` (`L415`), `fn_pdln_has_access` (`L444`), `fn_dashboard_status_summary` (`L462`), dan `fn_eligible_pdln_for_paspor` (`L511`). |
| `L547-L729` | Blok **6 Stored Procedures PL/pgSQL**: `sp_soft_delete_department` (`L554`), `sp_soft_delete_user` (`L577`), `sp_soft_delete_ticket` (`L599`), `sp_update_pdln_status` (`L616`), `sp_update_paspor_dinas_status` (`L663`), dan `sp_submit_pdln_report` (`L705`). |
| `L731-L885` | Blok **7 Trigger & Trigger Functions**: `trg_users_init_legal` (`L736-L753`), `trg_paspor_dinas_updated_at` (`L756-L770`), `trg_validate_pdln_dates` (`L773-L790`), `trg_validate_program_dates` (`L793-L810`), `trg_reports_mark_pdln_done` (`L814-L837`), `trg_pdln_participant_responded_at` (`L841-L857`), dan `trg_document_types_generate_code` (`L860-L883`). |

### 5.5 [seed.sql](seed.sql) (98 baris) & [cleanup.sql](cleanup.sql) (64 baris)
- **`seed.sql`:** `L5` `BEGIN;`; `L7-L23` insert idempoten admin `admin@io.pnj.ac.id` (`WHERE NOT EXISTS`); `L25-L33` insert `user_legal` admin (`ON CONFLICT DO NOTHING`); `L35-L40` insert jurusan `TIK`; `L42-L52` insert 3 prodi (`TI`, `TMD`, `TMJ`) via `CROSS JOIN VALUES`; `L54-L96` insert 9 FAQ idempoten; `L98` `COMMIT;`.
- **`cleanup.sql`:** `L4` `ROLLBACK;`; `L6-L64` transaksi drop 6 stored procedure, 12 function/trigger function, dan seluruh 16 tabel berurutan (termasuk `paspor_dinas`).

### 5.6 Tooling & Metadata Proyek
- **[package.json](package.json) (11 L):** Script `format` (`prettier . --write`) & `prepare` (`husky`); devDependencies `@prettier/plugin-php`, `husky`, `prettier`.
- **[.prettierrc.js](.prettierrc.js) (11 L):** Konfigurasi `tabWidth: 4`, `printWidth: 80`, `singleQuote: false`, `endOfLine: "lf"`, `phpVersion: "8.2"`, plugin PHP.
- **[.husky/pre-commit](.husky/pre-commit) (9 L):** Memformat hanya file staged (`git diff --cached --diff-filter=ACMR -z`) dengan `npx prettier --write --ignore-unknown`, lalu melakukan `git add` kembali ke staging index.
- **[.gitignore](.gitignore) (3 L):** Mengabaikan `node_modules/`, `*.log`, dan `uploads/`.
- **[README.md](README.md) (9 L):** Pengantar proyek akhir Semester 3 TI PNJ 2026 dan ruang lingkup layanan SiTIO.

---

## 6. Dokumentasi Kode Baris-per-Baris — Router Utama (`index.php`)

### [index.php](index.php) (354 baris)
| Baris | Penjelasan Detail |
|---|---|
| `L1-L4` | Mendefinisikan `SITIO_ENTRY = true` (kunci gerbang untuk mencegah akses file halaman langsung) dan `BASE_URL = "/SiTIO"`. |
| `L6-L7` | Memuat koneksi PDO (`database.php`) dan seluruh fungsi utilitas global (`pages/_helpers.php`). |
| `L9-L12` | Membaca `$method` (`$_SERVER["REQUEST_METHOD"]`), menormalisasi query `$_GET["page"]` menjadi `$route` berawalan `/`, lalu `unset($_GET["page"])` agar tidak mencemari parameter GET controller. |
| `L14-L20` | Mendeteksi prefix `/inbound-programs` atau `/outbound-programs` untuk mengisi `$programType` (`"inbound"` / `"outbound"`), dipakai bersama oleh controller `pages/program/*`. |
| `L22-L27` | Ekspresi `match ($route)` memetakan `/register/mahasiswa`, `/register/dosen`, `/register/struktural` ke variabel `$registerRole` untuk `pages/user/register_*.php`. |
| `L29-L281` | Tabel routing asosiatif `$routes` yang memetakan 66 path (53 rute unik + alias `/landing` & `/faq*`) ke pasangan `HTTP Method => path file controller`. |
| `L283-L291` | Pencocokan rute: jika path tidak terdaftar → `abort_http(404)`; jika path ada namun method HTTP tidak diizinkan → `abort_http(405)`. |
| `L293-L312` | Whitelist `$publicRoutes` (18 path) yang boleh diakses tanpa login: `/`, `/landing`, `/login`, `/logout`, `/register*`, `/pdln/invite`, `/dashboard`, `/inbound` (`/` + `create` + `details` + `generate-doc`), `/tickets` (`/` + `create` + `details`), dan `/files`. |
| `L314-L348` | Gerbang autentikasi & otorisasi: untuk rute di luar `$publicRoutes`, memanggil `require_auth()`. Kemudian mengecek apakah rute masuk `$adminRoutes` (6 endpoint mutasi status/delete/edit tiket) atau berawalan `$adminPrefixes` (8 prefix master data). Jika ya, memanggil `require_role(["admin"])` (403 bila bukan admin). |
| `L350-L354` | Menghapus prefix `BASE_URL` dari `$target` dan mengeksekusi handler dengan `require __DIR__ . "/" . ltrim($target, "/")`. |

---
## 7. Dokumentasi Kode Baris-per-Baris — Modul Email & Generator Dokumen + Template

### 7.1 [mail_config.php](mail_config.php) (26 baris)
| Baris | Penjelasan Detail |
|---|---|
| `L1-L17` | Deklarasi `strict_types=1` & panduan docblock konfigurasi SMTP Gmail (App Password) serta perilaku fallback ke `uploads/mail_previews/` saat `host` kosong. |
| `L18-L26` | Mengembalikan array asosiatif konfigurasi yang membaca environment variables `SITIO_SMTP_HOST`, `SITIO_SMTP_PORT` (default `587`), `SITIO_SMTP_ENCRYPTION` (default `"tls"`), `SITIO_SMTP_USER`, `SITIO_SMTP_PASS`, `SITIO_SMTP_FROM` (`noreply@sitio.pnj.ac.id`), dan `SITIO_SMTP_FROM_NAME` (`SiTIO PNJ`). |

### 7.2 [mail.php](mail.php) (318 baris)
| Baris | Fungsi / Blok | Penjelasan Detail |
|---|---|---|
| `L6-L16` | `sitio_app_url(string $path)` | Menyusun URL absolut (`http`/`https` + `HTTP_HOST` + `BASE_URL` + `$path`) untuk tautan di badan email. |
| `L18-L28` | `sitio_mail_config()` | Memuat dan meng-cache (via `static $config`) array dari `mail_config.php`. |
| `L36-L92` | `sitio_send_mail(...)` | Selalu menyimpan salinan preview lewat `sitio_save_mail_preview()` terlebih dulu (`L51`). Jika `host === ""`, langsung mengembalikan `mode = "preview_only"` (`L53-L60`). Bila ada host, memanggil `sitio_smtp_send()`, menangkap error ke `error_log` dan mengembalikan `mode = "smtp_error"` tanpa menjatuhkan flow pengajuan. |
| `L94-L121` | `sitio_save_mail_preview(...)` | Membuat folder `uploads/mail_previews` bila belum ada, men-sanitasi email untuk nama file (`YYYYMMDD_HHMMSS_<email>_<6hex>.html`), menyisipkan komentar HTML header `To`/`Subject`, dan menyimpan ke disk. |
| `L123-L240` | `sitio_smtp_send(...)` | Implementasi klien SMTP murni PHP tanpa dependensi eksternal: membuka koneksi `stream_socket_client` (`ssl://` atau `tcp://`, timeout 15 detik, verifikasi peer SSL ketat `L137-L143`); closure `$read`, `$expect`, `$cmd` (`L160-L186`) menangani multi-line SMTP response; handshake `220` → `EHLO` → `STARTTLS` + `stream_socket_enable_crypto(STREAM_CRYPTO_METHOD_TLS_CLIENT)` (`L193-L205`) → `AUTH LOGIN` base64 (`L207-L211`) → `MAIL FROM` / `RCPT TO` / `DATA` → header MIME UTF-8 Base64 + `chunk_split(base64_encode($htmlBody))` → `QUIT` + `fclose` di blok `finally`. |
| `L245-L318` | `send_pdln_invite_email(...)` | Membentuk email undangan HTML bergaya kartu (header `#064e3b`, kotak detail kegiatan/tujuan/tanggal, tombol CTA hijau `#059669` menuju `/pdln/invite?token=...`, serta fallback salin URL), men-escape seluruh field dengan `$e`, lalu memanggil `sitio_send_mail()`. |

### 7.3 [pdln_docx_generator.php](pdln_docx_generator.php) (671 baris)
| Baris | Fungsi / Konstanta | Penjelasan Detail |
|---|---|---|
| `L9-L10` | `PDLN_DOCX_W_NS`, `PDLN_DOCX_XML_NS` | Namespace XML WordprocessingML (`.../wordprocessingml/2006/main`) dan XML standar untuk atribut `xml:space="preserve"`. |
| `L12-L44` | `pdln_format_date_id(?string $dateStr)` | Memformat tanggal ISO menjadi format Bahasa Indonesia (`13 Desember 2026`). |
| `L53-L92` | `pdln_fetch_participants_for_doc(PDO, array)` | Mengambil data lengkap peserta (`users` LEFT JOIN `user_legal`, `departments`, `study_programs`) menggunakan klausa `IN (?,...)` lalu menyusun ulang hasil agar **mempertahankan urutan asli** `$userIds` (creator selalu nomor 1). |
| `L100-L181` | `pdln_docx_replace_in_paragraph(DOMXPath, DOMElement, array)` | Algoritma penggantian teks lintas elemen `<w:t>` dalam satu `<w:p>` (karena Word sering memecah satu placeholder menjadi beberapa XML run). Membangun peta `$spans` berbasis offset `mb_strlen` UTF-8, menyisipkan nilai pengganti pada node pertama yang beririsan, memotong teks node irisan sisanya, menetapkan `xml:space="preserve"`, dan menjaga dari infinite loop (`L176`). |
| `L189-L246` | `pdln_docx_set_cell_lines(DOMDocument, DOMXPath, DOMElement, array)` | Mengkloning paragraf pertama & `<w:rPr>` sel tabel template, membersihkan run lama (mempertahankan `<w:pPr>`), lalu membuat satu `<w:p>` per baris teks sehingga font, ukuran, warna, dan spasi 100% identik dengan dokumen asli. |
| `L254-L341` | `pdln_docx_populate_participant_table(...)` | Menyimpan row terakhir tabel sebagai `$templateRow`, menghapus seluruh dummy data row (indeks >= 1), lalu mengiterasi peserta: Kolom 0 = nomor urut; Kolom 1 = Nama + NIM/NIP (`NIM` untuk mahasiswa, `NIP` untuk dosen/struktural); Kolom 2 = Jabatan/Peran+Jurusan + Prodi + `Politeknik Negeri Jakarta`. |
| `L348-L439` | `pdln_docx_filter_template_section(DOMElement, string)` | Memfilter `<w:body>` template agar hanya mempertahankan 1 dari 3 surat (`menteri`=0, `sekjen`=1, `dirjen`=2) atau membiarkan semua (`all`). Mendeteksi batas tiap surat menggunakan posisi 3 elemen kop `<w:sdt>` (`L373-L402`), memangkas page-break & paragraf kosong berlebih di akhir surat (`L410-L429`), dan selalu mempertahankan `<w:sectPr>` penutup agar margin & kertas tidak berubah. |
| `L456-L583` | `pdln_generate_docx_file(array, array, string)` | Menyalin `templates/pdln_letter_template.docx` ke file temporer `pdln_doc_<16hex>.docx`, membuka `word/document.xml` lewat `ZipArchive`, merakit peta `$replacements` (tanggal surat hari ini, institusi, nama kegiatan, tanggal awal/akhir, kota+negara, rencana tindak lanjut, serta daftar unik Ketua Jurusan untuk tembusan), memfilter & mengganti teks paragraf serta tabel peserta, lalu menulis kembali XML ke arsip `.docx`. |
| `L589-L652` | `pdln_convert_docx_to_pdf(string $docxPath)` | Konversi DOCX→PDF berjenjang: (1) Mencari biner LibreOffice `soffice` di Windows/Linux (`L596-L616`); (2) Jika tidak ada dan OS Windows, menjalankan PowerShell `-ExecutionPolicy Bypass -File templates/docx_to_pdf.ps1` (`L619-L647`); (3) Melempar `RuntimeException` bila keduanya gagal. |
| `L660-L671` | `pdln_generate_pdf_file(...)` | Wrapper pipeline: generate `.docx` → konversi `.pdf` → otomatis `@unlink($docxPath)` di blok `finally`. |

### 7.4 [templates/docx_to_pdf.ps1](templates/docx_to_pdf.ps1) (42 baris)
| Baris | Penjelasan Detail |
|---|---|
| `L1-L8` | Parameter wajib `$InputPath` & `$OutputPath`; `$ErrorActionPreference = "Stop"`. |
| `L10-L13` | Validasi keberadaan file `.docx` input (`Test-Path -LiteralPath`). |
| `L15-L25` | Membuat COM object `Word.Application` tak terlihat (`Visible=$false`, `DisplayAlerts=0`), membuka dokumen read-only (`Open($InputPath, $false, $true)`), dan mengekspornya ke PDF dengan konstanta `17` (`wdExportFormatPDF`). |
| `L26-L37` | Blok `finally` menutup dokumen tanpa simpan, mematikan `Word.Quit()`, melepaskan referensi COM (`Marshal::ReleaseComObject`), dan memicu `[GC]::Collect()` agar proses `WINWORD.EXE` tidak bocor. |
| `L39-L42` | Verifikasi akhir file PDF keluaran benar-benar terbentuk. |

### 7.5 [outbound_pdf_generator.php](outbound_pdf_generator.php) (262 baris)
| Baris | Fungsi | Penjelasan Detail |
|---|---|---|
| `L11-L44` | `outbound_format_en_ordinal_date(?string)` | Memformat tanggal ke bahasa Inggris dengan akhiran ordinal HTML (`May 1<sup>st</sup>, 2026`, aturan khusus 11–13 → `th`). |
| `L49-L69` | `outbound_fetch_user_for_doc(PDO, string)` | Query detail pengguna (`users` LEFT JOIN `user_legal`, `departments`, `study_programs`) untuk pengisian template surat. |
| `L71-L101` | `outbound_template_meta(string)` | Peta 4 `letter_type` (`enrollment`, `visa_recommendation`, `passport_recommendation`, `director_recommendation`) ke path file template, judul dokumen, dan prefix nama file unduhan. |
| `L110-L148` | `outbound_render_letter_html(...)` | Meng-encode `templates/pnj_logo.jpg` sebagai Base64 Data URI (`L121-L128`), menyiapkan closure `$e` & `$fmtEnDate`, merender body template via `ob_start()`/`require`, lalu membungkusnya dalam `templates/outbound/_layout.php`. |
| `L153-L225` | `outbound_convert_html_to_pdf(string)` | Menulis HTML temporer ke `sys_get_temp_dir()`, mencari biner headless Chrome atau Microsoft Edge (Windows/Linux `L165-L181`), menjalankan `--headless=new --disable-gpu --no-sandbox --user-data-dir=... --no-pdf-header-footer --print-to-pdf=...`, memverifikasi ukuran PDF > 0, dan membersihkan HTML + direktori profil sementara di `finally`. |
| `L227-L245` | `outbound_rmdir_recursive(string)` | Menghapus direktori profil sementara browser secara rekursif. |
| `L254-L262` | `outbound_generate_pdf_file(...)` | Wrapper: render HTML + konversi ke file PDF sementara. |

### 7.6 [inbound_pdf_generator.php](inbound_pdf_generator.php) (156 baris)
| Baris | Fungsi | Penjelasan Detail |
|---|---|---|
| `L3` | `require_once outbound_pdf_generator.php` | Menggunakan ulang fungsi konversi HTML→PDF headless Chrome/Edge milik outbound. |
| `L11-L43` | `inbound_format_id_date(?string)` | Pemformatan tanggal Indonesia (`13 Desember 2026`). |
| `L45-L72` | `inbound_format_duration(?string, ?string)` | Menghitung durasi program via `DateTimeImmutable::diff()` — pembulatan ke bulan bila `months > 0` (`+1` jika sisa hari >= 15), atau `N Hari` jika kurang dari 1 bulan. |
| `L74-L94` | `inbound_template_meta(string)` | Peta 2 `letter_type` inbound: `warranty` (`SP_Penjamin_Inbound`) & `exchange` (`Izin_Belajar_Inbound`). |
| `L102-L141` | `inbound_render_letter_html(...)` | Menyiapkan logo PNJ Base64, closure `$e`, `$fmtIdDate`, `$fmtDuration`, merender template di `templates/inbound/*.php`, lalu membungkusnya dengan kop surat bersama `templates/outbound/_layout.php`. |
| `L149-L156` | `inbound_generate_pdf_file(...)` | Render HTML inbound lalu memanggil `outbound_convert_html_to_pdf($html)`. |

### 7.7 Template Surat Resmi (`templates/`)
| File | Baris | Detail Struktur & Placeholder |
|---|---|---|
| [templates/outbound/_layout.php](templates/outbound/_layout.php) | `L1-L168` | Layout A4 portrait (`@page { size: A4 portrait; margin: 0; }`, padding `.page` `15mm 24mm 20mm 24mm`, `L20-L43`). Mendefinisikan kelas CSS cetak (`.kop-table`, `.kv-table`, `.para`, `.sig-block`) serta kop surat resmi PNJ (logo + Kementerian Pendidikan Tinggi, Sains dan Teknologi + alamat Kampus UI Depok, `L147-L165`). |
| [templates/inbound/warranty.php](templates/inbound/warranty.php) | `L1-L155` | Template **Surat Pernyataan Penjamin** (`warranty`): normalisasi 11 field pemohon (`L12-L32`), blok penandatangan sponsor (Direktur PNJ Dr. Syamsurizal, `L39-L73`), tabel 12 atribut WNA (`L75-L141`), klausul pernyataan & blok tanda tangan E-Office placeholder `${nomor_naskah}`, `${tanggal_naskah}`, `${jabatan_pengirim}`, `${ttd_pengirim}`, `${nama_pengirim}`, `${nip_pengirim}` (`L143-L155`). |
| [templates/inbound/exchange.php](templates/inbound/exchange.php) | `L1-L150` | Template **Permohonan Izin Belajar Mahasiswa Asing** (`exchange`): normalisasi data + hitung `$duration` (`L13-L37`), kepala surat resmi ditujukan kepada Direktur Kelembagaan Ditjen Dikti (`L39-L68`), tabel 12 data WNA termasuk `Lama Izin Belajar` & `Pembiayaan` (`L74-L137`), penutup & blok TTD (`L139-L150`). |
| [templates/outbound/enrollment.php](templates/outbound/enrollment.php) | `L1-L130` | Template **Statement of Enrollment**: normalisasi identitas mahasiswa & tanggal ordinal Inggris (`L13-L36`), deklarasi Wakil Direktur Bidang Akademik Prof. Iwan Susanto (`L43-L67`), tabel 9 data mahasiswa (`L69-L118`), pernyataan mahasiswa aktif & blok TTD (`L120-L130`). |
| [templates/outbound/visa_recommendation.php](templates/outbound/visa_recommendation.php) | `L1-L95` | Template **Recommendation Letter for Visa Application**: normalisasi nama, bidang studi, nomor paspor, institusi tujuan, `go_as`, tanggal mulai/selesai (`L13-L25`), header Ref/Subject (`L27-L40`), tabel 4 identitas inti (`L49-L72`), 3 paragraf jaminan visa & pembiayaan (`L74-L85`), blok TTD (`L87-L95`). |
| [templates/outbound/passport_recommendation.php](templates/outbound/passport_recommendation.php) | `L1-L97` | Template **Rekomendasi Pembuatan Paspor** (Bahasa Indonesia): ditujukan kepada Kepala Kantor Imigrasi (`L44-L48`), tabel Nama/NIM/Prodi/Jurusan (`L53-L74`), 3 paragraf rekomendasi kerja sama PNJ (`L77-L87`), blok TTD Depok (`L89-L97`). |
| [templates/outbound/director_recommendation.php](templates/outbound/director_recommendation.php) | `L1-L63` | Template **Director Recommendation Letter** (Bahasa Inggris): surat dukungan resmi Direktur PNJ atas nama mahasiswa untuk institusi tujuan (`L35-L53`) & blok TTD (`L55-L63`). |

---

## 8. Dokumentasi Kode Baris-per-Baris — Helper Global & Komponen Layout

### 8.1 [pages/_helpers.php](pages/_helpers.php) (608 baris)
| Baris | Fungsi / Blok | Penjelasan Detail |
|---|---|---|
| `L3-L10` | Konstanta Global | Menetapkan fallback `BASE_URL = "/SiTIO"` dan `UPLOAD_ROOT = dirname(__DIR__, 2) . "/sitio-uploads"` (di luar web root). |
| `L12-L15` | `e(mixed $value)` | Escaping HTML anti-XSS (`htmlspecialchars(..., ENT_QUOTES, "UTF-8")`). |
| `L22-L33` | `media_url(string $path)` | Membiarkan URL `http(s)://` atau `/` apa adanya; mengubah path relatif `uploads/...` menjadi URL terproteksi `/SiTIO/files?path=...`. |
| `L38-L47` | `storage_path(string $path)` | Memetakan path virtual `uploads/<subpath>` ke path fisik absolut `UPLOAD_ROOT/<subpath>`, menolak path yang tidak diawali `uploads/`. |
| `L53-L85` | `guest_remember_id`, `guest_ids`, `guest_has_id` | Manajemen daftar ID pengajuan milik tamu (bucket `guest_inbound_ids` & `guest_ticket_ids`) di dalam `$_SESSION`. |
| `L90-L156` | `guest_can_access_file(string $path)` | Memverifikasi apakah tamu boleh membaca file tertentu dengan mengecek 4 sumber: (1) `inbound_requests` berdasarkan `guest_inbound_ids` (`L94-L108`), (2) `ticket_media` berdasarkan `guest_ticket_ids` (`L110-L125`), (3) `inbound_requests` berdasarkan `$_SESSION["guest_lookup_email"]` (`L128-L139`), (4) `ticket_media` berdasarkan `guest_lookup_email` (`L141-L152`). |
| `L161-L237` | `can_access_file(string $path, array $user)` | Otorisasi file untuk user login: `admin` selalu `true` (`L165`); non-admin dicek ke 6 query kepemilikan berurutan (`paspor_dinas`, `outbound_requests`, `ticket_media` by email, `reports` PDLN, `pdln_documents` PDLN, serta `inbound_requests` global bagi user login `L219-L224`). |
| `L243-L247` | `old(string $field, mixed $alternative)` | Mengembalikan nilai `$_POST[$field]` (atau fallback `$alternative`) yang sudah di-escape untuk repopulate form. |
| `L252-L260` | `mime_type(string)`, `is_pdf(string)` | Deteksi MIME file server-side dengan `finfo(FILEINFO_MIME_TYPE)`. |
| `L262-L296` | `current_user_id()`, `start_session()` | Mengonfigurasi cookie session (`httponly`, `samesite=Lax`, `secure` otomatis), memulai session, dan menerapkan idle timeout **2 jam (`7200` detik)** yang mereset `$_SESSION` & meregenerasi ID session jika kadaluarsa. |
| `L301-L333` | `auth_user()`, `auth_role()`, `is_admin()` | Memuat data user aktif dari DB berdasarkan `$_SESSION["user_id"]`, meng-cache di `$GLOBALS["auth_user"]`, dan otomatis logout jika user sudah nonaktif/terhapus. |
| `L335-L358` | `require_auth()`, `require_role(array $roles)` | Guard autentikasi (redirect `/login?auth=required`) dan otorisasi peran (`abort_http(403)`). |
| `L363-L406` | `abort_http(int $code)` | Merender halaman error HTTP penuh (`403 Unauthorized`, `404 NotFound`, `405 NotAllowed`) dengan ilustrasi SVG (`unauthorized.svg`, `notfound.svg`, `notAllowed.svg`) dan tombol `GO BACK` adaptif (`/dashboard` jika login, `/login` jika tamu). |
| `L414-L474` | `save_upload(...)`, `save_pdf_upload(...)` | Pipeline upload aman: cek `UPLOAD_ERR_OK`, validasi ukuran `$maxBytes`, verifikasi `is_uploaded_file()`, deteksi MIME via `finfo` terhadap whitelist `$allowedMimes`, validasi prefix `uploads/`, buat direktori di `UPLOAD_ROOT`, buat nama acak `bin2hex(random_bytes(16)).ext`, lalu `move_uploaded_file()`. |
| `L476-L494` | `page_start(string $title)`, `page_end()` | Deteksi segmen pertama URL untuk highlight sidebar `$GLOBALS["active"]`, lalu `require` `header.php` / `footer.php`. |
| `L496-L513` | `status_badge(string $status)` | Memetakan berbagai status sistem (`approved`/`done`/`waiting_pickup` → hijau; `pending`/`waiting_submission` → kuning; `verification`/`on_progress` → cyan; `revision` → oranye; lainnya → merah) ke tag `<span class="badge ...">`. |
| `L515-L542` | `upload_icon_svg()`, `file_icon_svg()`, `date_display(?string)` | Helper ikon SVG inline & pemformat tanggal `d M Y`. |
| `L544-L556` | `require_post()`, `redirect(string $path)` | Validasi method POST (`405`) dan HTTP 302 redirect berprefix `BASE_URL`. |
| `L558-L603` | `fail_page(string, string)`, `fail_throwable(Throwable, string)` | Merender error validasi HTTP 400 (standalone card untuk tamu, di dalam layout untuk user login); `fail_throwable()` menyembunyikan detail teknis `PDOException` ke `error_log`. |
| `L605-L608` | Entry Guard | Memblokir akses langsung ke file halaman apa pun tanpa konstanta `SITIO_ENTRY` dari `index.php`. |

### 8.2 Komponen Layout (`pages/_layouts/`)
| File | Baris | Penjelasan Baris-per-Baris |
|---|---|---|
| [header.php](pages/_layouts/header.php) (36 L) | `L1-L12` | Include `_helpers.php`, inisialisasi `$title`, `$active`, `$extraHead`, dan closure `$link` untuk menandai `.nav-link.active` (termasuk alias `faq`/`faqs`). |
| | `L14-L28` | Dokumen HTML5, meta viewport & author tim, load `style.css?v=filemtime(...)`, favicon `logo.png`, serta CDN **SweetAlert2 v11** (CSS + `defer` JS). |
| | `L29-L36` | Memilih `sidebar.php` (`is_admin()`) atau `sidebar_user.php`, menyertakan `navbar.php`, membuka `<main>` (diberi `id="dashboard"` bila `$active === "dashboard"`) dan `<div class="container">`. |
| [footer.php](pages/_layouts/footer.php) (7 L) | `L1-L7` | Menutup `.container` dan `<main>`, secara opsional memuat `components/toast.php` bila `$toastMessage` terisi, lalu menutup `</body></html>`. |
| [navbar.php](pages/_layouts/components/navbar.php) (34 L) | `L1-L5` | Membaca `$navUser = auth_user()`, menyusun nama tampilan & huruf inisial avatar. |
| | `L6-L13` | Tombol burger-menu terikat `<label for="aside-toggler">` untuk mobile sidebar drawer. |
| | `L14-L33` | Jika user login: menampilkan avatar inisial + nama + menu dropdown pure-CSS `#user-action` (`Profile` & form `POST /logout`). Jika tamu: tombol `Register` & `Login`. |
| [sidebar.php](pages/_layouts/components/sidebar.php) (146 L) | `L1-L10` | Panel `<aside>` Admin dengan checkbox `#aside-toggler`, tombol tutup mobile, dan brand logo SiTIO PNJ. |
| | `L11-L68` | Grup **Menu** (6 link): `Dashboard`, `PDLN`, `Inbound`, `Outbound`, `Paspor Dinas`, `Tickets` beserta ikon SVG Lucide. |
| | `L69-L145` | Grup **Master Data** (7 link): `Inbound Programs`, `Outbound Programs`, `Departments`, `Study Programs`, `FAQ`, `Document Types`, `Users`. |
| [sidebar_user.php](pages/_layouts/components/sidebar_user.php) (83 L) | `L1-L13` | Cek `$isGuestSidebar = auth_user() === null`; brand link mengarah ke landing page `/`. |
| | `L14-L82` | Menampilkan `Login` (untuk tamu) atau `Dashboard` (untuk user login), diikuti 5 menu layanan: `PDLN`, `Inbound`, `Outbound`, `Paspor Dinas`, `Tickets` (tanpa grup Master Data). |
| [progress_stepper.php](pages/_layouts/components/progress_stepper.php) (99 L) | `L1-L12` | Menerima `$stepperSteps` (list step `title`, `date`, `status`) dan `$stepperNote` (`title`, `message`, `type`). |
| | `L14-L36` | Closure `$connectorClass` menghitung warna garis penghubung antar-langkah (`line-error`, `line-warning`, `line-completed`, `line-pending`). |
| | `L40-L85` | Merender `.stepper-track`: tiap lingkaran langkah menampilkan ikon centang (`completed`), silang (`error`), segitiga peringatan (`warning`), atau nomor langkah (`pending`/`active`). |
| | `L87-L98` | Merender kotak catatan admin `.stepper-note-box` (`note-default`, `note-warning`, `note-error`) bila pesan tidak kosong. |
| [toast.php](pages/_layouts/components/toast.php) (31 L) | `L1-L12` | Men-encode `$toastType` & `$toastMessage` secara aman dengan flag `JSON_HEX_*`. |
| | `L14-L31` | Menjalankan `Swal.mixin({ toast: true, position: 'top-end', timer: 3000, timerProgressBar: true })` saat `DOMContentLoaded` (pause timer saat mouse hover). |

---

## 9. Dokumentasi Kode Baris-per-Baris — Lapisan Model (`models/*.php`)

Seluruh 16 model menerapkan pola seragam: `declare(strict_types=1)`, docblock referensi DDL, `final class`, properti `private PDO $db`, dan konstruktor yang mengikat `global $conn`.

### 9.1 [models/Department.php](models/Department.php) (91 baris)
- `L19-L23` `__construct()`: Mengikat `$this->db = $conn`.
- `L25-L34` `all()`: Mengambil seluruh jurusan aktif (`deleted_at IS NULL`) urut abjad `department_name`.
- `L36-L44` `find(string $id)`: Mengambil 1 jurusan aktif berdasarkan UUID.
- `L46-L53` `create(string $name)`: `INSERT INTO departments (department_name) VALUES (?)`, mengembalikan `rowCount()`.
- `L55-L63` `update(string $id, string $name)`: Memperbarui nama jurusan aktif.
- `L65-L90` `delete(string $id)`: Transaksi atomik — melakukan **cascading soft-delete** ke `study_programs` milik jurusan terlebih dahulu (`L70-L75`), baru menandai `departments.deleted_at = NOW()` (`L77-L82`), rollback bila gagal.

### 9.2 [models/StudyProgram.php](models/StudyProgram.php) (82 baris)
- `L26-L38` `all()`: `JOIN departments USING (department_id)` mengambil seluruh prodi aktif pada jurusan aktif, urut `study_program_name`.
- `L40-L52` `find(string $id)`: Mengambil 1 prodi aktif beserta `department_name`.
- `L54-L61` `create(string $department_id, string $name)`: Insert prodi baru.
- `L63-L71` `update(string $id, string $department_id, string $name)`: Ubah jurusan induk dan nama prodi.
- `L73-L81` `delete(string $id)`: Soft-delete prodi (`deleted_at = NOW()`).

### 9.3 [models/Program.php](models/Program.php) (136 baris)
- `L33-L53` `all(?string $type = null)`: Mengambil program aktif `LEFT JOIN study_programs`, filter opsional `program_type` (`inbound`/`outbound`), urut `p.start_at`.
- `L55-L68` `find(string $id)`: Mengambil detail 1 program aktif + `study_program_name`.
- `L70-L95` `create(...)`: Insert program dengan 7 kolom (`program_type`, `program_name`, `study_program_id`, `dest_country`, `dest_institution`, `start_at`, `end_at`).
- `L97-L125` `update(...)`: Update seluruh atribut program aktif.
- `L127-L135` `delete(string $id)`: Soft-delete program.

### 9.4 [models/DocumentType.php](models/DocumentType.php) (99 baris)
- `L27-L38` `all()`: Daftar jenis dokumen aktif urut `document_type_name`.
- `L40-L50` `find(string $id)`: Detail 1 jenis dokumen aktif.
- `L52-L65` `create(string $name, bool $isRequired)`: Insert sambil membentuk `document_type_code` via `$this->generateCode($name)` dan konversi boolean ke string PostgreSQL `"true"`/`"false"`.
- `L67-L81` `update(string $id, string $name, bool $isRequired)`: Memperbarui nama, meregenerasi kode slug, dan status `is_required`.
- `L83-L91` `delete(string $id)`: Soft-delete jenis dokumen.
- `L93-L98` `generateCode(string $name)` (private): Mengubah nama menjadi lowercase snake_case (`preg_replace("/[^a-z0-9]+/", "_", ...)` + `trim(..., "_")`).

### 9.5 [models/Faq.php](models/Faq.php) (63 baris)
- `L21-L28` `all()`: Seluruh FAQ urut `question`.
- `L30-L37` `find(string $id)`: Detail 1 FAQ.
- `L39-L46` `create(string $question, string $answer)`: Insert FAQ.
- `L48-L55` `update(string $id, string $question, string $answer)`: Update pertanyaan & jawaban.
- `L57-L62` `delete(string $id)`: **Hard delete** (`DELETE FROM faqs WHERE faq_id=?`).

### 9.6 [models/Ticket.php](models/Ticket.php) (123 baris)
- `L23-L33` `all()`: Seluruh tiket aktif urut `ticket_id`.
- `L35-L45` `allByMail(string $mail)`: Tiket aktif untuk email tertentu (case-insensitive `LOWER(mail) = LOWER(?)`).
- `L47-L56` `find(string $id)`: Detail 1 tiket aktif.
- `L61-L71` `allForMail(string $mail)`: Duplikat fungsional dari `allByMail()`, digunakan oleh `pages/dashboard/dashboard_get.php`.
- `L73-L85` `create(string $mail, string $question, ?string $answer = null)`: Insert `RETURNING ticket_id`.
- `L87-L95` `update(string $id, ?string $answer)`: Menyimpan/memperbarui jawaban admin.
- `L97-L122` `delete(string $id)`: Transaksi cascading soft-delete ke `ticket_media` lalu `tickets` (digunakan juga sebagai kompensasi rollback pada `ticket/create_post.php`).

### 9.7 [models/TicketMedia.php](models/TicketMedia.php) (90 baris)
- `L24-L45` `all(?string $ticketId = null)`: Mengambil seluruh lampiran aktif atau hanya milik 1 `$ticketId`.
- `L47-L56` `find(string $ticketId, string $path)`: Lookup berdasarkan composite PK `(ticket_id, path)`.
- `L58-L65` `create(string $ticketId, string $type, string $path)`: Menyimpan record lampiran (`'image'` atau `'pdf'`).
- `L67-L79` `update(...)` & `L81-L89` `delete(...)`: Update tipe/path dan soft-delete media (disediakan lengkap di model, belum diekspos di route UI).

### 9.8 [models/UserLegal.php](models/UserLegal.php) (80 baris)
- `L27-L39` `all()`: Seluruh data legal aktif `LEFT JOIN users`.
- `L41-L52` `find(string $userId)`: Data legal 1 pengguna.
- `L54-L79` `update(...)`: Operasi **UPSERT** PostgreSQL (`INSERT ... ON CONFLICT (user_id) DO UPDATE SET ..., deleted_at = NULL`) yang sekaligus memulihkan baris jika sebelumnya ter-soft-delete.

### 9.9 [models/User.php](models/User.php) (517 baris)
- `L66-L78` `all()`: Daftar seluruh pengguna aktif (tanpa kolom `password`) urut `full_name`.
- `L80-L91` `find(string $id)`: Detail 1 pengguna (tanpa `password`).
- `L93-L162` `update(...)`: Validasi & normalisasi email/phone, validasi panjang password baru >= 8 bila diisi, lalu `UPDATE users SET ..., password = COALESCE(?, password)` dengan hash BCRYPT opsional.
- `L164-L242` `createStruktural(...)`, `createDosen(...)`, `createMahasiswa(...)`: 3 factory method spesifik peran yang memanggil `createBase()` dengan kombinasi kolom NULL yang mematuhi `CHECK constraint users_role_fields_check`.
- `L247-L297` `search(string $query = "", int $limit = 50, ?string $excludeUserId = null)`: Pencarian akun aktif non-admin (`u.role <> 'admin'`, `ILIKE` pada `full_name`, `email`, `role`) `LEFT JOIN user_legal/departments/study_programs`, limit dibatasi `1..100`. Dipakai oleh PDLN Participant Picker.
- `L299-L317` `isLegalComplete(string $userId)`: Mengecek kelengkapan seluruh 6 kolom `user_legal` (`nik`, `nim`, `nip`, `paspor_num`, `ktp`, `paspor`). (*Catatan audit: saat ini tidak dipanggil oleh controller mana pun.*)
- `L319-L345` `login(string $emailOrPhone, string $password)`: Mencari akun aktif berdasarkan email (lowercase) atau telepon, memverifikasi bcrypt, memulai session aman, memanggil `session_regenerate_id(true)`, dan mengisi `$_SESSION["user_id"]`.
- `L350-L360` `passwordMatches(string $id, string $password)`: Verifikasi password saat ini untuk fitur ganti password di profil.
- `L362-L372` `logout()`: Menghapus `$_SESSION["user_id"]` dan memanggil `session_regenerate_id(true)`.
- `L374-L382` `setActive(string $id, bool $isActive)`: Toggle flag aktivasi akun (method helper model).
- `L384-L409` `delete(string $id)`: Transaksi cascading soft-delete ke `user_legal` lalu `users`.
- `L411-L490` `createBase(...)` (private): Validasi input wajib & panjang password >= 8, lalu transaksi atomik `INSERT INTO users ... RETURNING user_id` + inisialisasi otomatis baris kosong `INSERT INTO user_legal (user_id)`.
- `L492-L516` `normalizeEmail(string)`, `normalizePhone(string)` (private): Validasi & normalisasi format email (`FILTER_VALIDATE_EMAIL`) dan telepon.

### 9.10 [models/InboundRequest.php](models/InboundRequest.php) (142 baris)
- `L31-L33` Konstanta: `STATUSES` (4), `LETTER_TYPES` (`warranty`, `exchange`), `GENDERS` (`Laki - laki`, `Perempuan`).
- `L43-L59` `all()`: Semua pengajuan inbound aktif `JOIN programs`, urut `i.name`.
- `L61-L77` `allByEmail(string $email)`: Filter case-insensitive `LOWER(i.email) = LOWER(?)`.
- `L79-L94` `find(string $id)`: Detail 1 pengajuan + `program_name`.
- `L96-L123` `create(array $data)`: Insert 14 kolom `RETURNING inbound_request_id`.
- `L125-L141` `setStatus(string $id, string $status, ?string $finalLetter)`: Validasi status dalam `STATUSES`, lalu update `status` dan `final_letter = COALESCE(?, final_letter)` (mempertahankan surat final lama jika tidak mengunggah baru).

### 9.11 [models/OutboundRequest.php](models/OutboundRequest.php) (146 baris)
- `L24-L30` Konstanta: `STATUSES` (4) dan `LETTER_TYPES` (4: `enrollment`, `visa_recommendation`, `passport_recommendation`, `director_recommendation`).
- `L40-L54` `all()`: Semua pengajuan outbound aktif `JOIN users` & `programs`, urut `u.full_name`.
- `L56-L70` `allByUser(string $userId)`: Pengajuan milik 1 user urut `p.start_at DESC` (dipakai di `outbound/dashboard_get.php`).
- `L72-L87` `find(string $id)`: Detail 1 pengajuan lengkap dengan `user_role`, `start_at`, `end_at`, `dest_country`, `dest_institution`.
- `L92-L106` `allForUser(string $userId)`: Varian `allByUser` urut `u.full_name` (dipakai di `dashboard/dashboard_get.php`).
- `L108-L127` `create(array $data)`: Insert 7 kolom `RETURNING outbound_request_id`.
- `L129-L145` `setStatus(string $id, string $status, ?string $finalLetter)`: Validasi status & update dengan `COALESCE(?, final_letter)`.

### 9.12 [models/PasporDinas.php](models/PasporDinas.php) (215 baris)
- `L28-L42` Konstanta: `TYPES` (`create`, `exit_permit`), `STATUSES` (5), dan state machine `TRANSITIONS` (`waiting_submission -> [on_progress, cancelled]`, `on_progress -> [waiting_pickup, cancelled]`, `waiting_pickup -> [done, cancelled]`, `done/cancelled -> []`).
- `L52-L64` `all()`: Semua pengajuan paspor pada PDLN aktif (`p.deleted_at IS NULL`) `JOIN users` & `pdln`, urut `created_at DESC`.
- `L66-L77` `find(string $id)`: Detail 1 pengajuan paspor.
- `L79-L90` `findByPdln(string $pdlnId)` & `L92-L104` `allForUser(string $userId)`: Filter berdasarkan PDLN atau pengguna.
- `L109-L125` `eligiblePdlns(string $userId)`: Mengambil PDLN aktif tempat user terdaftar di `pdln_participants` dan `NOT EXISTS` di `paspor_dinas` untuk `(pdln_id, user_id)`.
- `L127-L135` `existsFor(string $pdlnId, string $userId)`: Cek eksistensi pasangan `(pdln_id, user_id)`.
- `L137-L181` `create(array $data)`: Validasi `type`; memaksa 5 kolom berkas menjadi `null` bila `exit_permit` dan wajib terisi bila `create`; `INSERT ... RETURNING paspor_dinas_id`.
- `L183-L214` `setStatus(string $id, string $status)`: Memeriksa status saat ini di DB, memvalidasi transisi terhadap `self::TRANSITIONS`, lalu melakukan optimistic-guarded update `WHERE paspor_dinas_id = ? AND status = ?` sambil memperbarui `updated_at = NOW()`.

### 9.13 [models/PDLN.php](models/PDLN.php) (366 baris)
- `L27-L45` Konstanta: `STATUSES` (5), `EDITABLE_STATUSES` (4, mengecualikan `done` karena hanya diset oleh `Report::create`), dan state machine `TRANSITIONS` (`pending -> [verification, approved, rejected]`, `verification -> [approved, rejected]`, `approved -> []`, `rejected -> [pending]`).
- `L55-L70` `all()`: Semua PDLN aktif `JOIN users` (creator), urut `start_date DESC`.
- `L72-L89` `allByUser(string $userId)`: PDLN tempat user adalah `created_by` ATAU participant berstatus `accepted` (`SELECT DISTINCT`).
- `L91-L105` `hasAccess(string $pdlnId, string $userId)`: Cek apakah user adalah creator atau participant `accepted` pada 1 PDLN.
- `L107-L121` `find(string $id)`: Detail 1 PDLN + `creator_name`/`creator_role`.
- `L126-L168` `allForUser(string $userId)` & `isInvolved(string $id, string $userId)`: Versi alternatif menggunakan `EXISTS` tanpa filter `pp.status = 'accepted'` (`allForUser` dipakai di `dashboard_get.php`).
- `L170-L242` `create(array $data, array $participantIds, array $documents)`: Memvalidasi seluruh peserta lewat `validateParticipants()`, lalu dalam **1 transaksi PDO**: (1) `INSERT pdln RETURNING pdln_id`; (2) `INSERT pdln_participants` (creator = `accepted`, `invite_token=null`, `responded_at=now`; peserta lain = `pending`, token 64-hex `bin2hex(random_bytes(32))`); (3) `INSERT pdln_documents`.
- `L244-L266` `update(string $id, array $data)`: Update 9 kolom metadata PDLN (termasuk `need_paspor_dinas`).
- `L268-L313` `setStatus(string $id, string $status, ?string $spSetneg)`: Memastikan `$status` ada di `EDITABLE_STATUSES`, mewajibkan `$spSetneg` saat `approved`, mengecek transisi state machine `TRANSITIONS`, dan update dengan optimistic guard `WHERE pdln_id = ? AND status = ?`.
- `L315-L323` `delete(string $id)`: Soft-delete `pdln.deleted_at = NOW()`.
- `L329-L365` `validateParticipants(array $participantIds, string $creatorId)` (private): Deduplikasi ID, memastikan minimal 1 peserta, semua akun aktif (`is_active = TRUE`), dan akun `admin` tidak boleh diundang oleh pihak lain (kecuali admin itu sendiri sebagai creator).

### 9.14 [models/PDLNParticipant.php](models/PDLNParticipant.php) (101 baris)
- `L15` Konstanta `STATUSES = ["pending", "accepted", "declined"]`.
- `L25-L43` `all(string $pdlnId)`: Mengambil seluruh peserta PDLN (`JOIN users` + `LEFT JOIN user_legal` untuk `paspor_num`), diurutkan prioritas status `accepted (0) -> pending (1) -> declined (2)` lalu `full_name`.
- `L45-L60` `pendingInvitations(string $pdlnId)`: Mengambil daftar undangan `pending` yang punya `invite_token` untuk pengiriman email.
- `L62-L85` `findByToken(string $token)`: Query 4 tabel (`pdln_participants`, `users` invitee, `pdln`, `users` creator) berdasarkan token undangan 64-hex.
- `L87-L100` `respondByToken(string $token, string $decision)`: Memvalidasi keputusan (`accepted`/`declined`) dan memperbarui status hanya bila masih `pending` (`responded_at = NOW()`).

### 9.15 [models/PDLNDocument.php](models/PDLNDocument.php) (39 baris)
- `L25-L38` `all(string $pdlnId)`: Mengambil daftar berkas unggahan PDLN aktif `JOIN document_types`, urut `document_type_name`.

### 9.16 [models/Report.php](models/Report.php) (85 baris)
- `L25-L35` `findByPdln(string $pdlnId)`: Mengambil laporan akhir (relasi 1:1) berdasarkan `pdln_id`.
- `L40-L84` `create(...)`: **Transaksi atomik** — menyisipkan baris ke `reports` (`RETURNING report_id`) lalu memperbarui `pdln SET status = 'done' WHERE pdln_id = ? AND status = 'approved' AND deleted_at IS NULL`. Jika `rowCount() !== 1`, melempar `RuntimeException` dan rollback penuh sehingga tidak mungkin ada laporan yatim atau PDLN non-approved berubah jadi `done`.

---
## 10. Dokumentasi Kode Baris-per-Baris — Landing, File Server, Dashboard, Profil, & User

### 10.1 [pages/landing/landing_get.php](pages/landing/landing_get.php) (508 baris)
| Baris | Penjelasan Detail |
|---|---|
| `L1-L6` | Include `_helpers.php`, `database.php`, `Faq.php`. |
| `L7-L41` | Closure `$summarizeStatuses($conn, $table)` melakukan `GROUP BY status` untuk mengelompokkan status menjadi 3 ember (`approved` = approved+done, `pending` = pending+verification, `rejected` = sisanya) plus `total` pada `pdln`, `inbound_requests`, `outbound_requests`. |
| `L43-L68` | Query `UNION ALL` antara `pdln.dest_country` dan `outbound_requests JOIN programs.dest_country` untuk Top 6 negara tujuan terbanyak (`$countryLabels`, `$countryTotals`). |
| `L70-L73` | Mengambil seluruh FAQ, mengecek status `$isLoggedIn`, dan membangun `$cssHref` dengan `filemtime()`. |
| `L75-L124` | Dokumen HTML standalone (tidak memakai `header.php`). Hero section `.hero-section` berisi navbar publik `.lp-navbar` (`Home`, `#about`, `#faq`, `Inbound`, `Tickets`, serta tombol adaptif `Dashboard` atau `Login`), judul `SiTIO PNJ`, tagline, dan tombol `Scroll Down`. |
| `L126-L192` | Section `#about`: 3 counter angka animasi (`data-target`), 3 Doughnut Chart (`#lp-pdln-status`, `#lp-inbound-status`, `#lp-outbound-status`), dan 1 Horizontal Bar Chart (`#lp-top-destination`). |
| `L194-L222` | Section `#faq`: Grid elemen native `<details class="faq-card">` (3 item pertama otomatis diberi atribut `open`). |
| `L224-L315` | Footer `.lp-footer`: Google Maps iframe Kampus PNJ Depok, alamat lengkap, Quick Links, 5 tautan sosial media PNJ, serta kontak telepon (`021-7270036`) & email (`akademik@pnj.ac.id`). |
| `L317-L506` | Load CDN Chart.js `4.6.1` dengan SRI hash. Script inline: (1) Smart navbar hide/show saat scroll (`L324-L348`); (2) Helper `createStatusDoughnut()` untuk 3 chart status (`L350-L408`); (3) Horizontal Bar Chart Top Countries (`L410-L461`); (4) Animasi counter ease-out kubik dipicu `IntersectionObserver` threshold `0.3` (`L463-L505`). |

### 10.2 [pages/file/serve_get.php](pages/file/serve_get.php) (64 baris)
| Baris | Penjelasan Detail |
|---|---|
| `L1-L11` | Membaca `$user = auth_user()` dan `$_GET["path"]`; menolak (`404`) jika kosong atau tidak berawalan `uploads/`. |
| `L13-L17` | Menerjemahkan ke `$absolute = storage_path($path)`; error ditangani dengan `abort_http(404)`. |
| `L19-L45` | Mengecek 2 kandidat lokasi fisik secara berurutan: `UPLOAD_ROOT` (`../sitio-uploads/`) dan fallback `<project>/uploads/`. Menggunakan `realpath()` + verifikasi `str_starts_with($resolvedFile, $resolvedBase . DIRECTORY_SEPARATOR)` & `is_file()` untuk memblokir serangan path traversal (`../`). |
| `L47-L53` | Gerbang ACL file: bila tamu (`$user === null`), cek `guest_can_access_file($path)` (gagal → redirect `/login?auth=required`); bila user login, cek `can_access_file($path, $user)` (gagal → `abort_http(403)`). |
| `L55-L64` | Mengirim header `Content-Type` dari `mime_type($real)`, `Content-Length`, `X-Content-Type-Options: nosniff`, `Content-Disposition: inline`, lalu streaming biner via `readfile($real)`. |

### 10.3 Modul Dashboard (`pages/dashboard/`)

#### [pages/dashboard/dashboard_get.php](pages/dashboard/dashboard_get.php) (262 baris)
| Baris | Penjelasan Detail |
|---|---|
| `L1-L27` | Memuat 5 model (`User`, `PDLN`, `InboundRequest`, `OutboundRequest`, `Ticket`). Mengambil baris PDLN, Outbound, dan Ticket sesuai peran (`all()` untuk admin/guest tertentu, `allForUser()`/`allForMail()` untuk user login). |
| `L28-L39` | Menghitung KPI `$counts` (`pdln`, `inbound` global, `outbound`, `tickets`, plus `users` khusus admin) dan 5 PDLN terbaru (`$recent`). |
| `L41-L89` | Menghitung array tren 12 bulan tahun berjalan (`$year`) untuk `PDLN`, `Outbound`, dan `Inbound` via query `EXTRACT(MONTH FROM ...)` & `EXTRACT(YEAR FROM ...)`. |
| `L91-L102` | Query Top 5 negara tujuan berdasarkan tabel `pdln`. |
| `L104-L107` | **Branching Dual-View:** Jika `!$isAdmin`, mendelegasikan seluruh rendering ke `require __DIR__ . "/user_dashboard.php"; return;` dengan mewarisi `$counts`, `$monthLabels`, `$trend`, `$countryLabels`, `$countryTotals`. |
| `L109-L187` | Tampilan **Dashboard Admin**: 5 kartu KPI (`.card-list`), 2 kartu grafik Chart.js (`#activity-trend` & `#top-destination`), dan tabel `Recent PDLN` (maks. 5 baris dengan tombol `Details`). |
| `L189-L262` | CDN Chart.js `4.6.1` + inisialisasi Line Chart 3 seri (`PDLN` ungu `#973A93DD`, `Outbound` cyan `#1BC0C4DD`, `Inbound` pink `#E68FC2DD`) dan Horizontal Bar Chart Top Countries. |

#### [pages/dashboard/user_dashboard.php](pages/dashboard/user_dashboard.php) (852 baris)
| Baris | Penjelasan Detail |
|---|---|
| `L1-L54` | Membaca user/guest aktif dan mendefinisikan closure `$formatDateId($value, $short)` (format tanggal Indonesia pendek/panjang). |
| `L56-L304` | Closure `$buildStepper($type, $status, $dateShort, $meta)`: memetakan 6 kemungkinan status (`rejected`, `revision`, `done`, `approved` [berbeda untuk `pdln` vs lainnya], `verification`, `pending`) menjadi struktur 4 langkah + kotak catatan admin untuk `progress_stepper.php`. |
| `L306-L451` | Agregasi daftar `$applications` milik pengguna: (1) Query `outbound_requests` milik `$userId` (`L309-L342`); (2) Query `pdln` milik creator atau participant `accepted` (`L344-L377`); (3) Query `inbound_requests` berdasarkan `$userEmail` untuk user login atau `guest_ids("guest_inbound_ids")` untuk tamu (`L379-L443`). Diurutkan descending berdasarkan `sort_ts` (`usort`, `L445-L448`). |
| `L453-L523` | Render layout 2 kolom (`.dashboard-left` & `.dashboard-right`): 3 kartu KPI bergaya watermark SVG (`docs.svg`, `pesawat-turun.svg`, `pesawat-naik.svg`), Line Chart `Activity Trend This Year` dengan kontainer legend kustom `#activity-trend-legend`, dan Bar Chart `Top Visited Countries`. |
| `L525-L654` | Bagian **My Applications Carousel**: tombol navigasi `#slide-prev`/`#slide-next`, counter `1 / N`, empty-state adaptif (tamu diarahkan ke Inbound/Tickets/Login; user login ke PDLN/Outbound), kartu detail aplikasi + include `progress_stepper.php`, dan pagination dots `#slider-dots`. |
| `L656-L803` | Inisialisasi Chart.js: Line Chart tanpa legend bawaan + pembangkitan tombol toggle interaktif kustom pada `#activity-trend-legend` (`setDatasetVisibility`, `L736-L761`) dan Horizontal Bar Chart Top Countries (`L763-L802`). |
| `L805-L852` | Logika JS carousel `updateSlider(index)` menggunakan `translateX(-activeIndex * 100%)`, sinkronisasi dot aktif, counter, dan status `disabled` tombol ujung. |

### 10.4 Modul Profil (`pages/profile/`)

#### [pages/profile/profile_get.php](pages/profile/profile_get.php) (161 baris)
| Baris | Penjelasan Detail |
|---|---|
| `L1-L22` | Memanggil `require_auth()`, mengambil `UserLegal::find()`, dan menghitung persentase kelengkapan 6 field legal (`nik`, `nim`, `nip`, `paspor_num`, `ktp`, `paspor`). |
| `L23-L41` | Kartu ringkasan identitas user + progress bar `.profile-progress-track` / `.profile-progress-bar`. |
| `L43-L101` | Form `POST /profile` bagian **Personal Details**: `full_name`, `phone`, `birth_date`, `birth_location`, `email` (readonly), `address`, `current_password`, `password` (min. 8 char opsional). |
| `L103-L159` | Bagian **Legal Data** (6 input teks: `nik`, `nim`, `nip`, `paspor_num`, `ktp`, `paspor`) + tombol `Save Profile` / `Cancel`. *(Catatan: baris `L161` berisi sisa komentar debug `<!-- test aaaaaa in -->`.)* |

#### [pages/profile/profile_post.php](pages/profile/profile_post.php) (58 baris)
| Baris | Penjelasan Detail |
|---|---|
| `L1-L16` | Guard `require_post()` + `require_auth()`, helper `$nullable` (mengubah string kosong menjadi `null`). |
| `L18-L26` | Jika `password` baru diisi, wajib cocok dengan `User::passwordMatches($user["user_id"], $currentPassword)`; jika salah → `fail_page()`. |
| `L28-L58` | Memanggil `User::update()` (mempertahankan `email`, `position`, `department_id`, `study_program_id`, `admission_date`, dan `is_active = true` milik user saat ini agar tidak bisa di-escalate) serta `UserLegal::update()`, lalu redirect `/profile`. |

### 10.5 Modul Autentikasi & Manajemen User (`pages/user/` — 13 file)

| File | Baris | Penjelasan Baris-per-Baris |
|---|---|---|
| [login_get.php](pages/user/login_get.php) (84 L) | `L1-L7` | Jika sudah login (`auth_user() !== null`), redirect `/dashboard`. |
| | `L9-L75` | Halaman split-screen `.login-wrapper`: kiri = brand logo, banner notifikasi `?registered=1` / `?auth=required` (`L32-L40`), form `POST /login` (`identifier` + `password` + checkbox `Show Password`), tautan `Sign Up here`; kanan = ilustrasi `nengok.svg`. |
| | `L76-L82` | Script toggle tipe input password `text`/`password`. |
| [login_post.php](pages/user/login_post.php) (28 L) | `L7-L28` | `require_post()`, validasi `identifier` & `password` tidak kosong (`L12-L14`), panggil `User::login()` (`L19`), jika `false` tampilkan `Invalid credentials or inactive account.` (`L24-L26`), bila sukses redirect `/dashboard`. |
| [logout_post.php](pages/user/logout_post.php) (12 L) | `L7-L12` | `require_post()`, panggil `User::logout()`, redirect `/login`. |
| [register_get.php](pages/user/register_get.php) (301 L) | `L8-L17` | Redirect jika sudah login; baca `$role` dari `$registerRole` (router) atau `$_GET["role"]`. |
| | `L18-L86` | Jika `$role` belum dipilih/tidak valid: merender halaman pilih peran `.role-wrapper` dengan 3 kartu (`Mahasiswa`, `Dosen`, `Struktural`) dan `exit()`. |
| | `L88-L102` | Memuat `Department::all()` (untuk dosen/mahasiswa) dan `StudyProgram::all()` (untuk mahasiswa). |
| | `L103-L270` | Merender form registrasi spesifik peran (`POST /register/{role}`): field dasar + `nik` (`L129-L181`), lalu blok kondisional: `struktural` = `nip` + `position` (`L183-L197`); `dosen` = `nip` + `department_id` (`L198-L217`); `mahasiswa` = `nim` + `admission_date` + `department_id` + `study_program_id` dengan atribut `data-department-id` (`L218-L261`). |
| | `L272-L299` | Script `syncStudyPrograms()` khusus mahasiswa: menyembunyikan & men-disable opsi prodi yang tidak sesuai jurusan terpilih serta mereset pilihan bila tidak cocok. |
| [register_post.php](pages/user/register_post.php) (141 L) | `L9-L33` | `require_post()`, cek tamu, validasi `$role` (`struktural`/`dosen`/`mahasiswa`) dan `$nik` (wajib, <= 16 char). |
| | `L42-L93` | Validasi ketat per peran: `struktural` (`nip <= 32`, `position`), `dosen` (`nip <= 32`, `department_id`), `mahasiswa` (`nim <= 32`, `department_id`, `study_program_id`, `admission_date`, dan verifikasi relasi `studyProgram["department_id"] === $departmentId` di `L86-L92`). |
| | `L95-L141` | Memanggil `createStruktural`/`createDosen`/`createMahasiswa` + `UserLegal::update($userId, $nik, $nim, $nip, ...)` lalu redirect `/login?registered=1`. |
| [dashboard_get.php](pages/user/dashboard_get.php) (121 L) | `L7-L10` | Memuat `$currentUser = require_auth()` dan `User::all()`. |
| | `L12-L55` | Script SweetAlert2 `showDelete(id)` (form POST tersembunyi ke `/users/delete`) + toast sukses via `sessionStorage.deleteSuccess`. |
| | `L57-L120` | Header + tombol `Create User`, tabel 7 kolom (`ID`, `Full Name`, `Email`, `Phone`, `Role`, badge `Active`/`Inactive`, aksi `Details`/`Edit`/`Delete`). Tombol `Delete` disembunyikan untuk baris akun sendiri (`L106-L113`). |
| [create_get.php](pages/user/create_get.php) (188 L) | `L8-L44` | Langkah 1 (tanpa `?role=`): menampilkan 3 kartu pemilih role (`struktural`, `dosen`, `mahasiswa`). |
| | `L46-L188` | Langkah 2: memuat master jurusan/prodi, merender form `POST /users/create` dengan field kondisional per peran. *(Catatan: dropdown prodi mahasiswa menampilkan semua prodi berformat `"Dept - Prodi"` tanpa filter JS.)* |
| [create_post.php](pages/user/create_post.php) (94 L) | `L7-L94` | Validasi role & field spesifik peran (`position` / `department_id` / `study_program_id` + `admission_date`), panggil factory method `User`, lalu redirect `/users`. |
| [details_get.php](pages/user/details_get.php) (235 L) | `L10-L40` | Validasi `$_GET["id"]`, muat `User`, `UserLegal`, `Department`, `StudyProgram`, hitung progress kelengkapan legal (`$completedSteps/$totalSteps`). |
| | `L45-L148` | Kartu detail profil lengkap adaptif sesuai role (`struktural`/`dosen`/`mahasiswa`/`admin`). |
| | `L150-L235` | Kartu **User Legal** dengan progress bar dan form langsung `POST /users/legal` untuk 6 field legal + tombol navigasi `Edit User` & `Back to Users`. |
| [edit_get.php](pages/user/edit_get.php) (256 L) | `L10-L46` | Validasi ID, muat user + legal + master jurusan/prodi, hitung `$isSelf` dan status `$isActiveChecked` (akun sendiri tidak boleh dinonaktifkan). |
| | `L49-L256` | Form `POST /users/edit` berisi 2 kartu: (1) Data profil, field peran, checkbox `is_active` (disabled + hidden `1` jika `$isSelf`, `L172-L186`), dan `password` opsional; (2) Kartu 6 field `User Legal`. |
| [edit_post.php](pages/user/edit_post.php) (116 L) | `L8-L35` | Validasi POST, user eksis, dan tolak self-deactivation (`L33-L35`). |
| | `L37-L70` | Validasi field spesifik role sesuai `$row["role"]` asli (role tidak dapat diubah). |
| | `L72-L116` | Jalankan `User::update()` dan — jika salah satu key legal hadir di `$_POST` (`L94-L101`) — jalankan `UserLegal::update()`, lalu redirect `/users/details?id=...`. |
| [legal_post.php](pages/user/legal_post.php) (44 L) | `L8-L44` | Validasi `user_id` eksis (`404` bila tidak ditemukan), normalisasi 6 field via `$nullable`, panggil `UserLegal::update()`, redirect ke `/users/details?id=...`. |
| [delete_post.php](pages/user/delete_post.php) (28 L) | `L7-L28` | Validasi `id`, tolak penghapusan akun sendiri (`L16-L18`), panggil `User::delete($id)` (cascading soft-delete `user_legal` + `users`), redirect `/users`. |

---

## 11. Dokumentasi Kode Baris-per-Baris — Modul Master Data & Support Tickets

### 11.1 Modul Department (`pages/department/` — 6 file, Admin Only)
- **[dashboard_get.php](pages/department/dashboard_get.php) (103 L):** `L7-L12` muat `Department::all()` & header (`$active="departments"`); `L15-L58` SweetAlert2 `showDelete(id)` ke `/departments/delete` + toast `sessionStorage`; `L60-L103` header, tombol `Create Department`, tabel 2 kolom (`Name`, `Action`: `Edit`/`Delete`).
- **[create_get.php](pages/department/create_get.php) (30 L):** `L10-L28` form `POST /departments/create` dengan 1 input wajib `name`.
- **[create_post.php](pages/department/create_post.php) (23 L):** `L7-L23` `require_post()`, cek `$name !== ""`, panggil `Department::create($name)`, redirect `/departments`.
- **[edit_get.php](pages/department/edit_get.php) (47 L):** `L7-L18` cek `$_GET["id"]` & `Department::find($id)` (`404` jika tidak ada); `L25-L45` form `POST /departments/edit` dengan input `name` ter-populate & hidden `id`.
- **[edit_post.php](pages/department/edit_post.php) (28 L):** `L7-L28` validasi `id` & `name`, panggil `Department::update($id, $name)`, redirect `/departments`.
- **[delete_post.php](pages/department/delete_post.php) (23 L):** `L7-L23` validasi `id`, panggil `Department::delete($id)` (cascading soft-delete ke `study_programs`), redirect `/departments`.

### 11.2 Modul Study Program (`pages/studyprogram/` — 6 file, Admin Only)
- **[dashboard_get.php](pages/studyprogram/dashboard_get.php) (105 L):** `L7-L12` muat `StudyProgram::all()` (sudah `JOIN departments`); `L15-L58` SweetAlert2 delete ke `/study-programs/delete`; `L60-L105` tabel 3 kolom (`Name`, `Department`, `Action`).
- **[create_get.php](pages/studyprogram/create_get.php) (56 L):** `L7-L13` muat `Department::all()`; `L16-L54` form `POST /study-programs/create` berisi `name` + dropdown `department_id`.
- **[create_post.php](pages/studyprogram/create_post.php) (28 L):** `L7-L28` validasi `department_id` & `name`, panggil `StudyProgram::create()`, redirect `/study-programs`.
- **[edit_get.php](pages/studyprogram/edit_get.php) (74 L):** `L8-L25` validasi ID, muat record & daftar jurusan; `L31-L72` form `POST /study-programs/edit` dengan pre-selection jurusan & hidden `id`.
- **[edit_post.php](pages/studyprogram/edit_post.php) (33 L):** `L7-L33` validasi `id`, `department_id`, `name`, panggil `StudyProgram::update()`, redirect `/study-programs`.
- **[delete_post.php](pages/studyprogram/delete_post.php) (23 L):** `L7-L23` validasi `id`, panggil `StudyProgram::delete()`, redirect `/study-programs`.

### 11.3 Modul Document Type (`pages/documenttype/` — 6 file, Admin Only)
- **[dashboard_get.php](pages/documenttype/dashboard_get.php) (97 L):** `L7-L9` muat `DocumentType::all()`; `L11-L54` SweetAlert2 delete ke `/document-types/delete`; `L56-L97` tabel 4 kolom (`Name`, `Code`, badge `Mandatory`/`Optional`, `Action`).
- **[create_get.php](pages/documenttype/create_get.php) (36 L):** `L5-L36` form `POST /document-types/create` dengan input `name` & checkbox `is_required`.
- **[create_post.php](pages/documenttype/create_post.php) (24 L):** `L7-L24` validasi `name`, baca `isset($_POST["is_required"])`, panggil `DocumentType::create()` (otomatis membentuk slug `document_type_code`), redirect `/document-types`.
- **[edit_get.php](pages/documenttype/edit_get.php) (63 L):** `L7-L24` validasi ID & muat record; `L26-L62` form `POST /document-types/edit` menampilkan `name`, `code` (readonly), dan checkbox `is_required`.
- **[edit_post.php](pages/documenttype/edit_post.php) (29 L):** `L7-L29` validasi `id` & `name`, panggil `DocumentType::update()` (meregenerasi kode slug), redirect `/document-types`.
- **[delete_post.php](pages/documenttype/delete_post.php) (23 L):** `L7-L23` validasi `id`, panggil `DocumentType::delete()`, redirect `/document-types`.

### 11.4 Modul FAQ (`pages/faq/` — 6 file, Admin Only)
- **[dashboard_get.php](pages/faq/dashboard_get.php) (105 L):** `L7-L12` muat `Faq::all()`; `L15-L58` SweetAlert2 delete ke `/faqs/delete`; `L60-L105` tabel 3 kolom (`Question`, `Answer` dengan `nl2br(e(...))`, `Action`).
- **[create_get.php](pages/faq/create_get.php) (38 L):** `L10-L36` form `POST /faqs/create` dengan textarea `question` & `answer` (6 baris).
- **[create_post.php](pages/faq/create_post.php) (28 L):** `L7-L28` validasi `question` & `answer`, panggil `Faq::create()`, redirect `/faqs`.
- **[edit_get.php](pages/faq/edit_get.php) (56 L):** `L7-L22` validasi ID & `Faq::find()`; `L25-L54` form `POST /faqs/edit`.
- **[edit_post.php](pages/faq/edit_post.php) (33 L):** `L7-L33` validasi `id`, `question`, `answer`, panggil `Faq::update()`, redirect `/faqs`.
- **[delete_post.php](pages/faq/delete_post.php) (23 L):** `L7-L23` validasi `id`, panggil `Faq::delete()` (**hard delete**), redirect `/faqs`.

### 11.5 Modul Program (`pages/program/` — 6 file, Shared Inbound & Outbound Programs, Admin Only)
Seluruh 6 file ini menerima variabel `$programType` (`"inbound"` atau `"outbound"`) yang disuntikkan oleh `index.php` (L16–L20), sehingga `$prefix` dinamis (`/inbound-programs` atau `/outbound-programs`) dan `$isOutbound` mengontrol visibilitas kolom tujuan.
- **[dashboard_get.php](pages/program/dashboard_get.php) (121 L):** `L7-L17` validasi `$programType`, muat `Program::all($programType)`; `L19-L62` SweetAlert2 delete dinamis ke `$prefix/delete`; `L64-L121` tabel 5 kolom (inbound) atau 6 kolom (outbound, menambah `Destination`: `dest_institution, dest_country`).
- **[create_get.php](pages/program/create_get.php) (97 L):** `L7-L18` validasi `$programType`, muat `StudyProgram::all()`; `L20-L97` form `name`, `study_program_id` (opsional), blok kondisional `dest_country` + `dest_institution` (khusus `$isOutbound`, `L51-L70`), dan `start_at` + `end_at` bertipe `datetime-local`.
- **[create_post.php](pages/program/create_post.php) (61 L):** `L7-L43` validasi `$programType`, input wajib, parsing `strtotime()` + cek `$endTs >= $startTs` (`L30-L39`), dan wajib `dest_country`/`dest_institution` jika `$isOutbound` (`L41-L43`); `L45-L61` panggil `Program::create()` (memaksa `null` untuk destinasi bila inbound) & redirect `$prefix`.
- **[edit_get.php](pages/program/edit_get.php) (119 L):** `L8-L26` validasi `$programType` & ID; menolak `404` jika `$row["program_type"] !== $programType` (mencegah edit silang inbound/outbound); `L28-L32` konversi timestamp DB ke format `Y-m-d\TH:i` untuk `datetime-local`; `L36-L119` form update.
- **[edit_post.php](pages/program/edit_post.php) (67 L):** `L7-L67` validasi identik dengan `create_post.php` + cek `id`, panggil `Program::update()`, redirect `$prefix`.
- **[delete_post.php](pages/program/delete_post.php) (30 L):** `L7-L30` validasi `$programType` & `id`, panggil `Program::delete()`, redirect `$prefix`.

### 11.6 Modul Support Tickets (`pages/ticket/` — 5 file)
- **[dashboard_get.php](pages/ticket/dashboard_get.php) (126 L):**
  - `L7-L40`: Resolusi daftar tiket berdasarkan 3 tipe aktor — Admin (`Ticket::all()`), User Login (`allByMail($currentUser["email"])`), dan Tamu (gabungan `guest_ids("guest_ticket_ids")` + pencarian email `$_GET["email"]` yang disimpan di `$_SESSION["guest_lookup_email"]`, dide-duplikasi via `$rowsById`).
  - `L47-L71`: Header + tombol `Create Tickets` + form pencarian email khusus tamu (`L57-L71`).
  - `L73-L126`: Tabel tiket 5 kolom (`#8char ID`, `Question`, `Email`, badge derived `Done`/`Pending`, tombol `Details` + tombol `Mark Done` khusus admin saat belum terjawab yang menaut ke `&focus=answer`).
- **[create_get.php](pages/ticket/create_get.php) (77 L):**
  - `L5-L7`: Non-admin yang login otomatis dikunci emailnya (`$isReadonlyMail = true`).
  - `L19-L66`: Form multipart `POST /tickets/create` (`mail`, `question`, file opsional `attachment` accept `.pdf,.jpg,.jpeg,.png` maks. 2 MB).
  - `L68-L75`: JS memperbarui `#attachment-name` saat file dipilih.
- **[create_post.php](pages/ticket/create_post.php) (79 L):**
  - `L8-L31`: Penentuan email aman (non-admin login dipaksa memakai email session), validasi `FILTER_VALIDATE_EMAIL` dan `question`.
  - `L33-L43`: Membuat tiket terlebih dahulu (`$ticketId = $ticket->create(...)`).
  - `L47-L73`: Jika ada file `attachment`: simpan via `save_upload(..., "uploads/tickets", 2MB, [pdf, jpg, png])` lalu insert `TicketMedia::create()`. Menerapkan **kompensasi rollback**: gagal upload → `$ticket->delete($ticketId)`; gagal insert media → `@unlink($upload["absolute"])` + `$ticket->delete($ticketId)`.
  - `L75-L79`: Jika tamu, panggil `guest_remember_id("guest_ticket_ids", $ticketId)`; redirect `/tickets`.
- **[details_get.php](pages/ticket/details_get.php) (165 L):**
  - `L8-L38`: Validasi ID, muat tiket (`404` bila hilang), dan **verifikasi kepemilikan ketat**: tamu harus memiliki ID di `guest_ticket_ids` atau email cocok `guest_lookup_email` (gagal → redirect `/login?auth=required`); user login non-admin harus cocok email (gagal → `403`).
  - `L40-L135`: Muat lampiran via `TicketMedia::all($id)`, tampilkan kartu pertanyaan & jawaban (`.card-detail-answer`), serta galeri lampiran (thumbnail `<img>` 200x140 untuk `image`, tautan `media_url()` + ikon untuk `pdf`).
  - `L137-L159`: Jika belum terjawab dan `is_admin()`, tampilkan form `POST /tickets/edit` dengan textarea `#answer` (otomatis `autofocus` bila `?focus=answer`).
- **[edit_post.php](pages/ticket/edit_post.php) (26 L):** `L8-L26` `require_post()`, validasi `id`, simpan `answer` lewat `Ticket::update()`, redirect kembali ke `/tickets/details?id=...`.

---
## 12. Dokumentasi Kode Baris-per-Baris — Modul Layanan Inti (Inbound, Outbound, Paspor Dinas, PDLN)

### 12.1 Modul Inbound (`pages/inbound/` — 6 file)

#### [pages/inbound/dashboard_get.php](pages/inbound/dashboard_get.php) (105 baris)
- `L7-L40`: Pemisahan sumber data berdasarkan peran — Admin (`InboundRequest::all()`), User Login (`allByEmail($currentUser["email"])`), dan Tamu (gabungan `guest_ids("guest_inbound_ids")` + hasil lookup `$_GET["email"]` yang disimpan ke `$_SESSION["guest_lookup_email"]`, dide-duplikasi via `$rowsById`).
- `L44-L68`: Header + tombol `Create Inbound` + form **Track Your Inbound Submission by Email** khusus tamu (`L54-L68`).
- `L70-L105`: Tabel 6 kolom (`#6char ID`, `Name`, `Program`, `Letter Type`, `status_badge`, tombol `Details`).

#### [pages/inbound/create_get.php](pages/inbound/create_get.php) (483 baris)
- `L8-L29`: Memuat program bertipe `"inbound"`, mengunci email readonly + pre-fill nama untuk non-admin login (`L16-L18`), membangun map `$previewProgramsById`, label template (`warranty` / `exchange`), dan `$jsonFlags`.
- `L38-L190`: Kolom kiri `.doc-create-form-col` — Form multipart `POST /inbound/create` dengan 3 kartu: **Applicant** (10 field: `name`, `email`, `birth_date`, `birth_location`, `gender`, `nationality`, `residential_address`, `dest_address`, `paspor_num`, `paspor_exp`), **Program** (`letter_type`, `program_id`), dan **Documents** (2 input file PDF wajib `loa_file` & `paspor_file` maks. 2 MB).
- `L192-L231`: Kolom kanan sticky `.doc-preview-col` — dropdown sinkron `#inbound_preview_template`, viewport `#inbound_preview_stage`/`#inbound_preview_sheet`, dan tombol `Download PDF` dengan `formaction="/SiTIO/inbound/generate-doc" formnovalidate`.
- `L232-L482`: Script Live Preview: helper `escHtml`, `nl2brEsc`, `fmtIdDate`, `fmtDuration` (`L241-L278`); `inboundKopHtml()` (`L280-L297`); `scaleInboundPreview()` skala A4 `avail / 794` (`L299-L306`); `renderInboundPreview()` yang me-mirror penuh template `warranty` (`L330-L371`) dan `exchange` (`L372-L407`); sinkronisasi 2-arah dropdown `letter_type` ↔ `inbound_preview_template` (`L413-L421`); event listener `input`/`change` pada 11 field + `ResizeObserver` (`L423-L445`); pembaruan label file terpilih (`L447-L454`); serta `validateInboundFields(e)` agar tombol `Download PDF` tetap memvalidasi 12 field form sebelum POST tanpa memaksa upload file LOA/paspor (`L456-L481`).

#### [pages/inbound/create_post.php](pages/inbound/create_post.php) (89 baris)
- `L8-L36`: `require_post()`, kumpulkan 12 field (email dipaksa dari `$currentUser["email"]` untuk non-admin login), pastikan tak ada yang kosong.
- `L38-L54`: Validasi format email, whitelist `InboundRequest::GENDERS`, whitelist `InboundRequest::LETTER_TYPES`, dan pastikan `program_id` eksis bertipe `"inbound"`.
- `L56-L89`: Upload `loa_file` dan `paspor_file` via `save_pdf_upload(..., "uploads/inbound", 2MB)`, insert ke DB via `InboundRequest::create()`, simpan ID ke `guest_inbound_ids` bila tamu (`L79-L81`), rollback `@unlink()` semua file yang tersimpan jika terjadi exception (`L82-L87`), lalu redirect `/inbound`.

#### [pages/inbound/details_get.php](pages/inbound/details_get.php) (419 baris)
- `L9-L38`: Validasi ID, muat record (`404`), dan cek ACL (tamu: `guest_inbound_ids` atau `guest_lookup_email`, gagal → redirect `/login?auth=required`; user login non-admin: email harus cocok, gagal → `403`).
- `L40-L44`: Muat detail `$program` dan hitung durasi studi via `inbound_format_duration()`.
- `L46-L183`: Closure `$buildInboundStepper($inbound, $prog)` memetakan status `rejected`, `approved`, `verification`, `pending` ke 4 langkah `progress_stepper.php`.
- `L192-L348`: Kartu utama `.card3`: header ID + `status_badge` + tombol `Download Surat (PDF)` (`/inbound/generate-doc?id=...`), blok identitas pemohon & 3 tautan file (`Acceptance-Letter.pdf`, `Passport.pdf`, `Final-Letter.pdf` melalui `media_url()`), serta blok informasi program & durasi.
- `L350-L418`: Untuk non-admin: merender `progress_stepper.php` (`L350-L358`). Untuk admin: merender form `POST /inbound/status` (`Update Status` + `Upload Letter` PDF `final_letter`) lengkap dengan JS penampil nama file dan tombol `Submit` di bawah (`L359-L418`).

#### [pages/inbound/status_post.php](pages/inbound/status_post.php) (55 baris)
- `L7-L26`: `require_post()`, validasi `id`, cek record eksis, validasi `status` di `InboundRequest::STATUSES`.
- `L28-L36`: Aturan bisnis approval — jika `$status === "approved"` dan belum ada `final_letter` di DB maupun di upload, tolak dengan `fail_page("Final letter is required when approving.")`.
- `L38-L55`: Upload PDF opsional/wajib (maks. 2 MB ke `uploads/inbound`), panggil `InboundRequest::setStatus()`, rollback `@unlink()` jika gagal, redirect ke `/inbound/details?id=...`.

#### [pages/inbound/generate_doc_post.php](pages/inbound/generate_doc_post.php) (127 baris)
- `L9-L55`: **Mode POST (Live Preview dari `/inbound/create`):** memvalidasi 12 field form + `gender` + `letter_type` + `program` inbound langsung dari `$_POST` tanpa perlu data tersimpan di DB.
- `L55-L104`: **Mode GET (Dari `/inbound/details?id=...`):** memvalidasi ID, cek kepemilikan tamu/user/admin yang sama seperti `details_get.php`, lalu mengambil data & program dari DB.
- `L106-L127`: Memanggil `inbound_generate_pdf_file()`, membentuk nama file slug `<prefix>_<nama>.pdf` (maks. 40 char slug), mengirim header download PDF (`Content-Disposition: attachment`), `readfile($pdfPath)`, lalu `@unlink($pdfPath)`.

---

### 12.2 Modul Outbound (`pages/outbound/` — 6 file)

#### [pages/outbound/dashboard_get.php](pages/outbound/dashboard_get.php) (68 baris)
- `L7-L12`: `require_auth()`; Admin melihat `OutboundRequest::all()`, non-admin melihat `allByUser($currentUser["user_id"])`.
- `L15-L68`: Header + tombol `Create Outbound`, tabel 8 kolom (`#6char ID`, `User`, `Program`, `Academic Year`, `Semester`, `Letter Type`, `Status`, `Details`).

#### [pages/outbound/create_get.php](pages/outbound/create_get.php) (490 baris)
- `L10-L28`: `require_auth()`, muat program `"outbound"`, daftar user aktif non-admin (khusus admin), dan normalisasi `letter_type` default `"enrollment"`.
- `L30-L56`: Membangun `$previewUsersById` (untuk admin: query JOIN semua user aktif non-admin + `user_legal`/`departments`/`study_programs`; untuk user biasa: hanya data sendiri via `outbound_fetch_user_for_doc()`) dan `$previewProgramsById`.
- `L72-L183`: Kolom kiri `.doc-create-form-col` — Form multipart `POST /outbound/create`: **Applicant** (`user_id` dropdown untuk admin atau hidden+readonly untuk user biasa, `academic_year`, `semester`, `go_as`), **Program** (`program_id`, `letter_type` 4 jenis), **Documents** (`loa_file` PDF wajib maks. 2 MB).
- `L185-L224`: Kolom kanan sticky `.doc-preview-col` dengan sinkronisasi selector 4 jenis surat dan tombol `Download PDF` (`formaction="/SiTIO/outbound/generate-doc" formnovalidate`).
- `L225-L489`: Script Live Preview: `fmtEnOrdinalDate()` (`L243-L264`), `outboundKopHtml()` (`L266-L283`), `scaleOutboundPreview()` (`L285-L292`), `renderOutboundPreview()` dengan 4 cabang HTML identik terhadap 4 template PHP (`enrollment` `L325-L361`, `visa_recommendation` `L362-L385`, `passport_recommendation` `L386-L412`, `director_recommendation` `L413-L432`), sinkronisasi dropdown & 5 input form, `ResizeObserver`, dan `validateOutboundFields(e)` (`L469-L488`).

#### [pages/outbound/create_post.php](pages/outbound/create_post.php) (70 baris)
- `L9-L32`: `require_post()` + `require_auth()`; non-admin dipaksa memakai `user_id` sendiri; validasi 6 field wajib dan whitelist `OutboundRequest::LETTER_TYPES`.
- `L34-L48`: Validasi target user aktif (dan tidak boleh admin jika diajukan oleh admin) serta validasi program bertipe `"outbound"`.
- `L50-L70`: Validasi & simpan `loa_file` via `save_pdf_upload(..., "uploads/outbound", 2MB)`, insert ke DB, rollback `@unlink()` jika gagal, redirect `/outbound`.

#### [pages/outbound/details_get.php](pages/outbound/details_get.php) (346 baris)
- `L7-L22`: Validasi ID, muat record (`404`), dan cek kepemilikan (`!is_admin() && user_id !== currentUser` → `403`).
- `L24-L161`: Closure `$buildOutboundStepper($outbound)` untuk 4 status.
- `L170-L275`: Kartu detail 4 baris × 3 kolom (`Creator+Role`, `Start Date`, `Go As`, `Academic Year/Semester`, `End Date`, `Letter Type`, `Program`, `Destination Institution`, `LOA`, `Destination Country`, `Status`, `Final Letter`) + tombol `Download Surat (PDF)`.
- `L277-L345`: Non-admin melihat `progress_stepper.php`; Admin melihat form `POST /outbound/status` (`Update Status` + `Upload Letter` PDF `final_letter`).

#### [pages/outbound/status_post.php](pages/outbound/status_post.php) (55 baris)
- `L7-L55`: Struktur identik dengan `inbound/status_post.php`: validasi ID & status, wajib unggah `final_letter` PDF (maks. 2 MB ke `uploads/outbound`) saat `approved` jika belum ada, update via `OutboundRequest::setStatus()`, rollback file jika gagal, redirect `/outbound/details?id=...`.

#### [pages/outbound/generate_doc_post.php](pages/outbound/generate_doc_post.php) (117 baris)
- `L9-L50`: **Mode POST:** validasi 5 field form + `user_id` + `outbound_fetch_user_for_doc()` + `Program::find()`.
- `L51-L87`: **Mode GET:** validasi ID, cek kepemilikan (`403` jika bukan pemilik/admin), muat user & program dari DB.
- `L89-L117`: Panggil `outbound_generate_pdf_file()`, buat nama file `<prefix>_<nama>.pdf`, kirim sebagai attachment, lalu `@unlink($pdfPath)`.

---

### 12.3 Modul Paspor Dinas (`pages/paspor_dinas/` — 5 file)

#### [pages/paspor_dinas/dashboard_get.php](pages/paspor_dinas/dashboard_get.php) (63 baris)
- `L7-L11`: `require_auth()`; Admin melihat `PasporDinas::all()`, user melihat `allForUser($user["user_id"])`.
- `L13-L63`: Header + tombol `Create Paspor Dinas`, tabel 4 kolom (`Activity + full_name`, `Jenis Pengajuan` [`Exit Permit`/`Pembuatan`], `status_badge`, tombol `Details`).

#### [pages/paspor_dinas/create_get.php](pages/paspor_dinas/create_get.php) (139 baris)
- `L7-L16`: Memuat daftar PDLN eligible lewat `PasporDinas::eligiblePdlns($user["user_id"])` dan peta 5 berkas wajib (`family_card`, `birth_certificate`, `latest_school_certificate`, `formal_photo`, `sk_pns`).
- `L25-L34`: Jika `$pdlns === []`, menampilkan kartu informasi bahwa tidak ada PDLN eligible.
- `L36-L119`: Form multipart `POST /paspor-dinas/create`: dropdown `pdln_id`, dropdown `type` (`create` = Pembuatan, `exit_permit` = Exit Permit), dan kartu `#paspor_files` berisi 5 input upload (PDF/JPG/PNG, maks. 5 MB).
- `L121-L137`: Script `syncFiles()`: saat `type === 'exit_permit'`, menyembunyikan `#paspor_files` serta men-set `required = false` dan `disabled = true` pada kelima input file.

#### [pages/paspor_dinas/create_post.php](pages/paspor_dinas/create_post.php) (81 baris)
- `L7-L27`: `require_post()`, `require_auth()`, validasi `type` dalam `PasporDinas::TYPES`, dan verifikasi server-side bahwa `$pdlnId` ada di hasil `eligiblePdlns($userId)`.
- `L29-L81`: Untuk `type === "create"`, mengunggah 5 berkas via `save_upload(..., "uploads/paspor-dinas", 5MB, [pdf, jpg, png])`; simpan via `PasporDinas::create()`; rollback `@unlink()` jika gagal; redirect `/paspor-dinas/details?id=...`.

#### [pages/paspor_dinas/details_get.php](pages/paspor_dinas/details_get.php) (135 baris)
- `L7-L25`: Validasi ID, muat record (`404`), cek kepemilikan (`!is_admin() && user_id !== currentUser` → `403`), ambil `$nextStatuses = PasporDinas::TRANSITIONS[$row["status"]]`.
- `L37-L98`: Kartu `.card3` menampilkan `activity_name`, `status_badge`, pemohon, jenis pengajuan, tanggal dibuat/diperbarui, serta daftar link `Download` 5 berkas (atau pesan tidak ada dokumen untuk `exit_permit`).
- `L100-L135`: Kartu **Update Status** — hanya admin dengan `$nextStatuses !== []` yang mendapat form `POST /paspor-dinas/status`; jika sudah final (`done`/`cancelled`) atau non-admin, menampilkan pesan informatif.

#### [pages/paspor_dinas/status_post.php](pages/paspor_dinas/status_post.php) (24 baris)
- `L7-L24`: `require_post()`, validasi `id`, delegasi penuh validasi transisi state machine ke `PasporDinas::setStatus($id, $status)`, redirect kembali ke `/paspor-dinas/details?id=...`.

---

### 12.4 Modul PDLN (`pages/pdln/` — 13 file)

#### [pages/pdln/dashboard_get.php](pages/pdln/dashboard_get.php) (90 baris)
- `L7-L16`: `require_auth()`; Admin melihat `PDLN::all()` + menghitung ringkasan `$statusCounts` untuk 5 status; non-admin melihat `PDLN::allByUser($currentUser["user_id"])` (creator atau participant `accepted`).
- `L20-L39`: Header + tombol `Create PDLN` + 5 kartu KPI status khusus admin (`L30-L39`).
- `L41-L90`: Tabel 7 kolom (`#6char ID`, `Activity + TYPE`, `Creator + ROLE`, `Destination`, `Start Date`, `status_badge`, tombol `Details`).

#### [pages/pdln/create_get.php](pages/pdln/create_get.php) (719 baris)
- `L9-L25`: `require_auth()`, muat semua `DocumentType`, 50 akun aktif awal (`User::search("", 50, $currentUser["user_id"])`), detail lengkap creator (`pdln_fetch_participants_for_doc()`), serta nilai repopulate `$selectedDocTemplate` dan `$postedParticipants`.
- `L33-L110`: Kartu **Activity**: 8 field wajib (`activity_name`, `activity_type`, `dest_country`, `dest_city`, `dest_institution`, `start_date`, `end_date`, `follow_up_plan`).
- `L112-L147`: Kartu **Participants**: counter `#participant_count`, input filter `#participant_search`, kontainer chip `#participant_chips`, kontainer hidden inputs `#participant_hidden_inputs`, baris tetap creator (`You`, checkbox disabled), dan daftar direktori dinamis `#participant_directory_list`.
- `L149-L183`: Kartu **Documents**: membangkitkan input file `document_<document_type_id>` dinamis sesuai tabel `document_types` (atribut `required` jika `is_required`).
- `L191-L234`: Kolom kanan sticky **Live Preview Surat**: pemilih 4 opsi template (`sekjen`, `dirjen`, `menteri`, `all`), viewport A4 `.is-times` (Times New Roman), tombol `Download PDF` (`formaction="/SiTIO/pdln/generate-doc" formnovalidate`).
- `L237-L429`: JS **Participant Picker**: menyimpan map `selectedParticipants`, merender chip & hidden inputs `participant_id[]` (`updateSummaryAndHiddenInputs`), toggle seleksi, dukungan tekan `Enter` untuk memilih exact email / 1 hasil (`L382-L392`), serta pencarian AJAX debounced 200ms dengan `AbortController` ke `/pdln/user-search?q=...` (`L394-L426`).
- `L431-L685`: JS **Live Preview Surat PDLN**: `formatIdDate`, `todayIdDate`, `buildPdlnKopHtml()`, `buildPdlnSingleLetter(variant, vals, people)` (`L487-L626` — membangun 3 alamat penerima berbeda untuk `menteri`/`sekjen`/`dirjen`, tabel peserta otomatis lengkap NIM/NIP & Jurusan/Prodi, serta daftar tembusan Ketua Jurusan unik), `scalePdlnPreview()`, monkey-patch `updateSummaryAndHiddenInputs` agar perubahan peserta langsung memicu `renderPdlnPreview()` (`L659-L663`), dan listener semua input + `ResizeObserver`.
- `L687-L718`: Pembaruan label nama berkas `.pdln-doc-input` + validasi 8 field activity via `validatePdlnActivityFields(e)` saat klik `Download PDF`.

#### [pages/pdln/create_post.php](pages/pdln/create_post.php) (112 baris)
- `L10-L40`: `require_post()`, verifikasi `$creator = current_user_id()`, baca 8 field activity + hardcode `need_paspor_dinas => true`, cek tidak kosong dan `end_date >= start_date`.
- `L42-L55`: Kumpulkan `$_POST["participant_id"]`, selalu tambahkan `$creator`, deduplikasi.
- `L57-L72`: Validasi prasyarat bahwa seluruh `document_types` dengan `is_required = true` telah dilampirkan di `$_FILES`.
- `L74-L104`: Upload tiap dokumen PDF (maks. 2 MB ke `uploads/pdln`), panggil `PDLN::create($data, $participantIds, $documents)` (1 transaksi atomik), dan rollback `@unlink()` seluruh file bila gagal.
- `L106-L112`: Ambil semua undangan baru (`PDLNParticipant::pendingInvitations($pdlnId)`), kirim email satu per satu lewat `send_pdln_invite_email()`, lalu redirect `/pdln/details?id=...`.

#### [pages/pdln/details_get.php](pages/pdln/details_get.php) (842 baris)
- `L12-L42`: Validasi ID, muat PDLN (`404`), cek akses (`!is_admin() && !$model->hasAccess()` → `403`), muat `participants`, `documents`, `documentTypes` (dipetakan `$uploadedByType`), `report`, `$isDone`, dan `$nextStatuses`.
- `L44-L219`: Closure `$buildPdlnStepper($pdln)` membangun 4 langkah stepper + catatan `sp_setneg`.
- `L223-L531`: **Tampilan Non-Admin (`!is_admin()`):**
  - `L224-L326`: Kartu `.card3` berisi header ID + `status_badge` + tombol `Download Surat (PDF)` & `Edit PDLN` (disembunyikan bila `$isDone`), plus 4 baris detail kegiatan.
  - `L328-L393`: Daftar **Participants** dengan badge status (`Creator`, `Accepted`, `Waiting ACC`, `Declined`) + tombol **Copy Link** (`navigator.clipboard.writeText`) khusus creator untuk peserta `pending` (`L370-L388`).
  - `L395-L425`: Daftar **Documents** (2 kolom per baris) menampilkan link download `media_url()` atau `Not uploaded`.
  - `L428-L435`: Komponen `progress_stepper.php`.
  - `L438-L527`: Kartu **Report** — muncul jika laporan sudah ada (menampilkan 4 field + link download) ATAU saat `status === "approved"` (menampilkan form upload laporan `POST /pdln/report` maks. 10 MB + JS penampil nama file).
- `L532-L841`: **Tampilan Admin (`is_admin()`):**
  - `L533-L599`: Kartu ringkasan kegiatan lengkap.
  - `L601-L639`: Kartu **Update Status** (hanya bila `$nextStatuses !== []`) dengan dropdown transisi valid + input `sp_setneg` (`POST /pdln/status`).
  - `L641-L701`: Tabel **Participants** 5 kolom (`Name`, `Role`, `Position`, `Passport`, `Status` + tombol `Copy Link` untuk undangan `pending`).
  - `L703-L741`: Tabel **Documents** menampilkan status `Mandatory` badge, info `Max 2048 KB`, dan link download.
  - `L743-L828`: Kartu **Report** (read-only bila sudah ada, form submit bila `approved`, atau teks placeholder sebelum `approved`).
  - `L830-L840`: Baris aksi bawah: `Download Surat (PDF)`, `Edit PDLN`, dan `Back to PDLN`.

#### [pages/pdln/edit_get.php](pages/pdln/edit_get.php) (204 baris) & [edit_post.php](pages/pdln/edit_post.php) (61 baris)
- **`edit_get.php`:** `L9-L31` cek auth, validasi ID, `hasAccess()` (`403`), muat peserta & dokumen (keduanya read-only setelah submit pertama); `L40-L153` form `POST /pdln/edit` untuk 8 field activity + kontrol `need_paspor_dinas` (checkbox editable hanya untuk admin `L122-L132`, input readonly untuk user biasa `L133-L145`); `L155-L204` tabel read-only Participants & Documents.
- **`edit_post.php`:** `L7-L29` cek POST, auth, record eksis, dan `hasAccess()`; `L31-L53` baca 8 field + jaga `need_paspor_dinas` agar non-admin tidak bisa memanipulasinya (`L40-L42`), validasi kosong & `end_date >= start_date`; `L55-L61` panggil `PDLN::update()` & redirect `/pdln/details?id=...`.

#### [pages/pdln/delete_post.php](pages/pdln/delete_post.php) (21 baris) & [status_post.php](pages/pdln/status_post.php) (24 baris)
- **`delete_post.php` (Admin):** `L7-L21` `require_post()`, validasi `id`, soft-delete lewat `PDLN::delete($id)`, redirect `/pdln`. *(Catatan: tidak ada tombol Delete di UI `/pdln` saat ini, namun endpoint tersedia untuk admin.)*
- **`status_post.php` (Admin):** `L7-L24` `require_post()`, baca `id`, `status`, `sp_setneg`, panggil `PDLN::setStatus()` (menegakkan state machine & kewajiban `sp_setneg` saat `approved`), redirect `/pdln/details?id=...`.

#### [pages/pdln/report_post.php](pages/pdln/report_post.php) (72 baris)
- `L8-L38`: `require_post()`, `require_auth()`, validasi ID, cek PDLN eksis & `hasAccess()` (`403`), tolak jika laporan sudah ada (`L32-L34`) atau status bukan `approved` (`L36-L38`).
- `L40-L59`: Validasi `follow_up`, `recommendation`, `cost_usage` (numerik `>= 0`), dan file `report_file` wajib ada.
- `L61-L72`: Upload PDF maks. **10 MB** ke `uploads/reports` (`save_pdf_upload`), panggil `Report::create()` (atomik insert report + update PDLN jadi `done`), rollback `@unlink()` jika gagal, redirect `/pdln/details?id=...`.

#### [pages/pdln/user_search_get.php](pages/pdln/user_search_get.php) (12 baris)
- `L7-L12`: `require_auth()`, set header `Content-Type: application/json`, jalankan `User::search($query, 50, $currentUser["user_id"])`, kembalikan JSON dengan `JSON_THROW_ON_ERROR`.

#### [pages/pdln/invite_get.php](pages/pdln/invite_get.php) (164 baris) & [invite_post.php](pages/pdln/invite_post.php) (43 baris)
- **`invite_get.php`:** `L7-L26` lookup token via `PDLNParticipant::findByToken($token)`, deteksi `$wrongAccount` bila user sedang login bukan admin dan `user_id` tidak cocok undangan; `L28-L164` halaman standalone kartu undangan menampilkan status (`Waiting ACC`/`Accepted`/`Declined`), detail kegiatan, peringatan akun salah (`L118-L125`), form konfirmasi `Accept & Join Team` / `Decline` (`L130-L138`), atau tautan `Lihat Detail PDLN` setelah disetujui (`L140-L151`).
- **`invite_post.php`:** `L7-L37` `require_post()`, validasi token & `decision` (`accepted`/`declined`), cari token (`404`), tolak `403` jika user login bukan admin dan bukan pemilik undangan; `L39-L43` panggil `respondByToken()` bila status masih `pending`, redirect kembali ke `/pdln/invite?token=...`.

#### [pages/pdln/generate_doc_post.php](pages/pdln/generate_doc_post.php) (133 baris)
- `L9-L46`: **Mode POST (Live Preview):** validasi 8 field activity + `end_date >= start_date`, masukkan creator di indeks 0 (`array_unshift`), muat profil lengkap peserta via `pdln_fetch_participants_for_doc()`.
- `L47-L94`: **Mode GET (Dari Details):** validasi ID, cek PDLN & `hasAccess()`, muat peserta yang sudah `accepted` atau creator (`L77-L92`).
- `L96-L133`: Validasi `$templateKey` (`menteri`/`sekjen`/`dirjen`/`all`; default `sekjen` untuk POST, `all` untuk GET), panggil `pdln_generate_pdf_file()`, bentuk nama file `Surat_PDLN[_Menteri|_Sekjen|_Dirjen]_<slug>.pdf`, kirim sebagai attachment, lalu `@unlink($pdfPath)`.

---

## 13. Dokumentasi Kode Baris-per-Baris — Stylesheet (`style.css`) & Aset Desain

### 13.1 Peta Bagian [style.css](style.css) (3.700 baris)
| Rentang Baris | Cakupan Komponen & Aturan Desain |
|---|---|
| `L1-L39` | Import 6 Google Fonts (`Inter`, `Poppins`, `Roboto Mono`, `Source Serif Pro`, `Roboto`, `Crimson Text`), deklarasi 13 token `:root`, reset box-model global, dan `scroll-behavior: smooth`. |
| `L41-L200` | Shell aplikasi utama: toggler mobile `aside-toggler`, fixed `<aside>` (`17.125rem`, hijau `--green`, hover/active `--orange`), sticky `<nav>` + dropdown `.user-action` berbasis CSS `:has(:checked)`, `<main>`, dan `.container` (`max-width: 104rem`). |
| `L201-L388` | Utilitas header halaman (`.title-container`, `.details-title`, `.between`, `.pdln-header`, tipografi konten `.content-title`/`.content-body`/`.content-file`). |
| `L389-L670` | Sistem kartu (`.card`, `.card2`, `.card-dashboard` dengan `.card-watermark`), tabel responsif (`.table-container`), sistem `.badge` (`.approved`, `.pending`, `.verification`, `.revision`, `.rejected`, `.mandatory`), dan form input (`.form-input`, `.input-group`, `.input-cols`, `.input-flex`, `.label-file`, `.dropbtn`). |
| `L671-L962` | Layout Dashboard (`.card-list`, `.card-dashboard-list`, `.dashboard-left`/`.dashboard-right`, `.chart-containers`, `.chart-legend`) beserta media query mobile `@media (max-width: 768px)` (`L907-L962`). |
| `L963-L1465` | Sistem tombol (`.btn-create`, `.btn-edit`, `.btn-delete`, `.btn-detail`, `.btn-markdone`, `.btn-submit`, `.btn-submit2`, `.btn-outline-green`, `.back`), kartu detail & tiket (`.card3`, `.card4`, `.card-detail-answer`), serta komponen slider **My Applications Carousel** (`.applications-carousel-wrapper`, `.applications-carousel`, `.slider-btn`, `.slider-dots`). |
| `L1466-L2398` | Seluruh desain **Landing Page** (`.landing-page`, `.hero-section` dengan latar `lp_walpaper1.svg`, `.lp-navbar` + kelas scroll hide/show, `@keyframes bounce`, `.about-section`, `.lp-counter-grid`, `.lp-doughnut-grid`, `.faq-section` + `@keyframes faqFadeIn`, `.lp-footer` + Google Maps & sosial media) dengan breakpoint responsif `1024px`, `900px`, `720px`, `600px`. |
| `L2399-L2670` | Halaman Autentikasi: `.login-wrapper` split-screen (`L2399-L2558`) dan `.registrasi-wrapper` dengan latar `latar-regis.jpg` (`L2559-L2670`). |
| `L2671-L2928` | Halaman Error HTTP `.error-page` (`403`/`404`/`405`, `L2671-L2779`) dan Halaman Pilih Peran `.role-wrapper`/`.role-grid` (`L2780-L2928`). |
| `L2929-L3077` | Kompatibilitas badge `.badge.done`, layout helpers (`form:has(~ .card)`), progress bar kelengkapan legal profil (`.profile-progress-track`, `.profile-progress-bar`, `L3019-L3035`), dan utilitas responsif. |
| `L3078-L3308` | Komponen **Progress Stepper** (`.progress-stepper-container`, `.stepper-track`, `.step-completed`/`.step-error`/`.step-warning`/`.step-pending`/`.step-active`, `.stepper-line`, `.stepper-note-box`, `@media (max-width: 640px)`) + `.applications-empty`. |
| `L3310-L3463` | Komponen **PDLN Participant Picker** (`.participant-header`, `.participant-chips`, `.participant-chip`, `.participant-list`, `.participant-row`, `.participant-checkbox`). |
| `L3465-L3700` | Sistem **Split-View Create + Live Document Preview A4** (`.doc-create-layout`, `.doc-preview-col` sticky, `.doc-preview-sheet` berlebar presisi `794px`, `.pv-kop`, `.pv-kv`, `.pv-tbl`, `.pv-sig`, `.pv-letter-sep`, serta breakpoint stack vertikal `@media (max-width: 1180px)`). |

### 13.2 Aset Non-Runtime & Statis
- **[public/dist/style.css](public/dist/style.css) (1.576 L):** Build stylesheet versi terdahulu; saat ini **tidak dimuat** oleh file PHP mana pun (seluruh aplikasi memuat `/SiTIO/style.css`).
- **`design/` (44 file HTML + SVG/PNG + `design/style.css`):** Arsip hasil build prototipe frontend statis (Astro) yang digunakan sebagai acuan desain UI/UX awal; diblokir akses HTTP-nya oleh `.htaccess` L11.
- **Aset Root Media:** `logo.png`, `user.png`, `latar-regis.jpg`, `lp_walpaper1.svg`, `nengok.svg`, `docs.svg`, `location-pin.svg`, `pesawat-naik.svg`, `pesawat-turun.svg`, `unauthorized.svg`, `notfound.svg`, `notAllowed.svg`.

---

## 14. Audit Teknis, Catatan Inkonsistensi, & Rekomendasi Perbaikan

Berdasarkan audit menyeluruh terhadap seluruh 134 file kode sumber, berikut temuan konkret yang penting diketahui tim pengembang & pemelihara sistem:

| # | Kategori | Temuan & Lokasi Eksak | Dampak / Rekomendasi |
|---|---|---|---|
| 1 | **Keamanan (CSRF)** | Seluruh form mutasi `POST` (login, logout, CRUD, ubah status, hapus, invite) belum memiliki **CSRF token**. | Meskipun cookie session memakai `SameSite=Lax` (mengurangi sebagian risiko cross-site POST), disarankan menambah helper `csrf_token()` / `verify_csrf()` di `pages/_helpers.php`. |
| 2 | **Keamanan (File ACL Inbound)** | Pada [pages/_helpers.php](pages/_helpers.php#L219-L224), `can_access_file()` mengizinkan **semua pengguna yang sudah login** mengakses file `loa_file`/`paspor_file`/`final_letter` dari `inbound_requests` mana pun tanpa mencocokkan `LOWER(email) = LOWER($user["email"])`. | Sebaiknya tambahkan klausa `AND LOWER(email) = LOWER(?)` pada query ke-6 `can_access_file()` agar konsisten dengan proteksi email di `pages/inbound/details_get.php` (L33-L37). |
| 3 | **Keamanan (Kredensial Hardcoded)** | [database.php](database.php#L3-L5) menuliskan kredensial PostgreSQL (`postgres` / `abcd1234`) secara langsung di kode. | Pindahkan ke environment variables (seperti pola pada `mail_config.php`) sebelum deployment produksi. |
| 4 | **Database (`cleanup.sql`)** | *(Sudah diperbaiki)* [cleanup.sql](cleanup.sql#L8-L43) kini menyertakan `DROP TABLE IF EXISTS paspor_dinas;` beserta drop 6 procedure & 11 function/trigger function. | Skrip reset database kini bersih dan konsisten dengan `schema.sql`. |
| 5 | **Logika Bisnis (`PasporDinas`)** | [models/PasporDinas.php](models/PasporDinas.php#L109-L125) `eligiblePdlns()` melakukan `JOIN pdln_participants pp` tanpa mengecek `pp.status = 'accepted'`. | Peserta yang status undangannya masih `pending` atau sudah `declined` secara teknis masih muncul sebagai eligible untuk mengajukan Paspor Dinas. Tambahkan `AND pp.status = 'accepted'`. |
| 6 | **Inkonsistensi Scope Dashboard** | [pages/dashboard/dashboard_get.php](pages/dashboard/dashboard_get.php#L13-L33) memakai `PDLN::allForUser()` (tanpa filter `pp.status='accepted'`) dan `InboundRequest::all()` (global) untuk KPI user/tamu, sedangkan [pages/dashboard/user_dashboard.php](pages/dashboard/user_dashboard.php#L345-L390) & `pages/pdln/dashboard_get.php` memfilter `pp.status='accepted'` dan email user. | Selaraskan query KPI user pada `dashboard_get.php` agar angka kartu KPI cocok 1:1 dengan item di carousel `My Applications` dan tabel masing-masing modul. |
| 7 | **Duplikasi & Dead Code Model** | Beberapa method di model terduplikasi atau tidak pernah dipanggil: `Ticket::allByMail` vs `allForMail`, `OutboundRequest::allByUser` vs `allForUser`, `PDLN::allByUser`/`hasAccess` vs `allForUser`/`isInvolved`, `User::isLegalComplete()` (mensyaratkan `nim` DAN `nip` sekaligus padahal saling eksklusif antar peran), `User::setActive()`, `PasporDinas::findByPdln()`/`existsFor()`, `UserLegal::all()`, `TicketMedia::find()`/`update()`/`delete()`, `is_pdf()`, dan komponen `toast.php` (`$toastMessage` belum pernah diset oleh controller mana pun). | Konsolidasikan method duplikat; perbaiki kondisi `isLegalComplete()` berbasis role jika hendak diaktifkan; manfaatkan flash session untuk `toast.php` sebagai pengganti pola `sessionStorage`. |
| 8 | **Batas `max_file_uploads`** | [php.ini](php.ini#L9) membatasi `max_file_uploads=5`. | Jika admin mendefinisikan lebih dari 5 `document_types` pada PDLN, file ke-6 dan seterusnya akan ditolak diam-diam oleh PHP. Naikkan ke `20`. |
| 9 | **Template Surat Gender Hardcoded** | [templates/outbound/visa_recommendation.php](templates/outbound/visa_recommendation.php#L75-L79) dan [director_recommendation.php](templates/outbound/director_recommendation.php#L38-L50) (beserta mirror JS di `outbound/create_get.php`) menggunakan kata ganti maskulin hardcoded (`He`/`his`). | Pertimbangkan membuat kalimat netral gender atau menambahkan kolom `gender` pada tabel `users`. |
| 10 | **Docblock & Komentar Sisa** | (1) [models/OutboundRequest.php](models/OutboundRequest.php#L16) docblock hanya mencantumkan 2 `letter_type` padahal konstanta & `schema.sql` memiliki 4; (2) [pages/profile/profile_get.php](pages/profile/profile_get.php#L161) menyisakan komentar debug `<!-- test aaaaaa in -->`; (3) [public/dist/style.css](public/dist/style.css) tidak terpakai. | Bersihkan komentar debug, sinkronkan docblock, dan arsipkan/hapus `public/dist/style.css` bila sudah digantikan sepenuhnya oleh `style.css`. |
| 11 | **Validasi Relasi Prodi Admin** | [pages/user/create_post.php](pages/user/create_post.php#L61-L88) dan [edit_post.php](pages/user/edit_post.php#L54-L70) belum memvalidasi bahwa `study_program_id` termasuk dalam `department_id` terpilih (berbeda dengan `register_post.php` L86-L92 yang sudah memvalidasinya). | Tambahkan cek `StudyProgram::find()` pada `users/create_post.php` dan `users/edit_post.php` serta filter JS dropdown prodi pada `users/create_get.php` & `edit_get.php`. |
