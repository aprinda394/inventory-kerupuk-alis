# Standar Interaksi Tanpa Refresh (AJAX) – Proyek **Inventory Kerupuk Alis**

**Tujuan**: Menjamin semua operasi CRUD, pencarian, filter, pagination, transaksi stok, produksi, QC, notifikasi, dan validasi dijalankan via AJAX sehingga tidak ada halaman yang melakukan refresh penuh. Data tetap konsisten di database dan UI selalu menampilkan keadaan terbaru secara real‑time.

---

## Prinsip Penting
1. **Persistensi Data** – Setiap aksi (tambah, edit, hapus, transaksi) harus benar‑benar tersimpan di database sebelum UI di‑update.
2. **Konsistensi Stok** – Semua perubahan stok harus disinkronkan atomik; tampilan stok otomatis menyesuaikan setelah transaksi selesai.
3. **Responsivitas UI** – UI harus menampilkan _toast notification_ untuk keberhasilan atau kegagalan, serta menampilkan pesan error validasi secara langsung tanpa reload.
4. **Polling Notifikasi** – Sistem polling dilakukan setiap **15 detik** untuk menampilkan notifikasi baru.
5. **Laravel + AJAX** – Implementasi menggunakan Laravel (controller, route, request) dan JavaScript/jQuery (atau vanilla fetch) untuk panggilan AJAX. Tidak perlu mengubah aplikasi menjadi SPA penuh.

---

## Aktivitas & Perilaku yang Ditetapkan
| Aktivitas | Perilaku yang Diharapkan |
|-----------|--------------------------|
| **Tambah data** | Kirim data via AJAX → backend menyimpan → respon JSON → UI menambahkan baris baru ke tabel tanpa refresh. |
| **Edit data** | Form edit dikirim lewat AJAX → update DB → respon JSON → UI mengganti nilai pada baris terkait secara dinamis. |
| **Hapus data** | Request AJAX → hapus record → UI menghapus baris tabel secara instan. |
| **Pencarian** | Input pencarian meng‑trigger AJAX pada `keyup`/`debounce` → hasil tabel diperbarui otomatis. |
| **Filter & Pagination** | Filter atau perubahan halaman mengeksekusi AJAX → server mengembalikan data halaman yang diminta → UI memperbarui tabel tanpa reload. |
| **Transaksi stok** | Semua transaksi (masuk/keluar) diproses via AJAX → setelah commit, UI menampilkan saldo stok terkini secara real‑time. |
| **Produksi & QC** | Status produksi atau QC diperbarui melalui AJAX → panel status otomatis menampilkan perubahan. |
| **Notifikasi** | Front‑end melakukan polling ke endpoint `/notifications` tiap **15 detik** → notifikasi baru ditampilkan (toast atau badge). |
| **Validasi** | Validasi server dijalankan pada masing‑masing request AJAX → jika gagal, server mengembalikan pesan error → UI menampilkan error di dekat field terkait secara langsung. |
| **Berhasil / Gagal** | Setiap aksi sukses atau gagal menampilkan _toast notification_ (mis. `Swal.fire`, `toastr`) dengan pesan yang sesuai. |

---

## Implementasi Teknis (Ringkas)
1. **Route** – Definisikan route API (`/api/...`) yang mengembalikan JSON.
2. **Controller** – Gunakan `return response()->json([...]);` untuk semua aksi.
3. **Request Validation** – Gunakan `FormRequest` dan kirim error via JSON dengan kode 422.
4. **Front‑end** –
   - Pilih fetch/axios atau jQuery `$.ajax`.
   - Tambahkan `csrf-token` pada header.
   - Tangani `then` / `catch` untuk menampilkan toast/notifikasi.
   - Untuk polling, gunakan `setInterval(() => fetch('/api/notifications'), 15000);`.
5. **UI Update** – Manipulasi DOM (atau library seperti Vue.js kecil) untuk menambah/ubah/hapus elemen tabel.
6. **Concurrency** – Pastikan transaksi DB memakai `DB::transaction()` untuk menjaga konsistensi stok.

---

## Scope
- **Pengguna**: Admin & Owner.
- **Halaman**: `index`, `create`, `edit`, dan `show` untuk semua resource (produk, stok, transaksi, produksi, QC, dll.).
- **Tidak termasuk**: Migrasi ke SPA penuh; standar ini menambah AJAX pada aplikasi Laravel yang ada.

---

*Dokumen ini menjadi acuan standar pengembangan dan review kode untuk semua modul yang berinteraksi dengan data.*