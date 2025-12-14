Berindaklah sebagai Senior Fullstack Developer. Saya ingin membuat aplikasi "QR Plant Tag Generator" untuk tugas kuliah.

**Konteks Project:**
Saya memiliki template aplikasi Laravel yang sudah berjalan menggunakan **Blade Engine**. Saya ingin menambahkan fitur baru ini ke dalamnya tanpa merusak struktur yang ada. Jangan gunakan Vue.js atau Inertia.

**Spesifikasi Tech Stack:**
1.  **Backend:** Laravel 12 (atau versi latest stable).
2.  **Frontend:** Blade Templates (Native Laravel).
3.  **Interaktivitas:** Gunakan **AJAX** (jQuery atau Vanilla JS fetch) untuk proses Create/Edit/Delete agar tidak perlu reload halaman penuh. Gunakan **Modal** untuk form input.
4.  **Styling:** Tailwind CSS. Saya ingin estetika UI meniru **Shadcn UI** (versi Dark Mode). Gunakan warna *zinc/slate-950* untuk background, border tipis *zinc-800*, text *zinc-100*, dan elemen *glassmorphism* pada kartu detail publik.
5.  **Library:** `simplesoftwareio/simple-qrcode` untuk generate QR Code.

**Fitur & Logika:**
1.  **Role Management:**
    -   Cek kolom `is_admin` pada table users.
    -   Jika **Admin**: Bisa melihat tabel, tombol tambah, edit (modal), hapus (sweetalert/confirm), dan lihat QR.
    -   Jika **User Biasa**: Hanya melihat tabel list tanaman saja (Read Only).
2.  **QR Code:**
    -   QR Code harus memiliki **Logo Aplikasi** di tengah (gunakan method `.merge()` dengan path `/img/logo.png`).
3.  **Halaman Publik:**
    -   Halaman `/scan/{id}` harus bisa diakses Guest (tanpa login).
    -   Tampilannya harus estetik (style **Acertenity UI**: background gelap, glowing gradient effect di belakang kartu).

**Database Schema:**
1.  **Tabel `plants`:** `id`, `name`, `species`, `planted_at`, `notes`, `timestamps`.
2.  **Migration Update:** Tambah kolom `is_admin` (boolean, default false) ke tabel `users`.

**Instruksi Coding (Step-by-Step):**

1.  **Setup & Model:**
    -   Berikan Migration `plants` dan update `users`.
    -   Berikan Model `Plant` ($guarded = []).

2.  **Routes (`web.php`):**
    -   Route Resource untuk `plants` (protect dengan auth).
    -   Route Public: `Route::get('/scan/{plant}', ...)->name('plants.public')`.

3.  **Controller (`PlantController`):**
    -   `index()`: Return view `plants.index`. Passing data tanaman.
    -   `store()` & `update()`: Return **JSON Response** (karena akan ditembak via AJAX).
    -   `destroy()`: Return **JSON Response**.
    -   `showPublic()`: Return view `plants.public`.
    -   **Helper QR:** Buat method private atau logic di view untuk generate QR SVG string dengan Logo.

4.  **Views (Blade Files):**
    -   **`resources/views/plants/index.blade.php`**:
        -   Extend layout utama (asumsikan `@extends('layouts.app')`).
        -   Tampilkan Tabel Modern (Dark Theme).
        -   Buat **Modal** (hidden by default) untuk Form Tambah/Edit.
        -   Tambahkan **Script JavaScript/jQuery** di bagian bawah (`@push('scripts')`) untuk handle:
            -   Membuka Modal.
            -   Submit Form via AJAX (POST/PUT).
            -   Refresh tabel/baris setelah sukses tanpa reload page (atau reload page simpel jika ingin mudah).
            -   Handle Delete via AJAX.

    -   **`resources/views/plants/public.blade.php`**:
        -   Halaman ini berdiri sendiri (jangan extend layout admin).
        -   Gunakan Tailwind CDN.
        -   Buat layout **Centered Card** dengan efek *Glowing Background* di belakang kartu utama.
        -   Tampilkan detail tanaman dengan tipografi yang rapi.

Tolong berikan kode lengkap, terutama pada bagian Script AJAX untuk handling Modal dan Form-nya.
