# Manual Book - E-Jurnal System

## Daftar Isi
1. [Panduan Administrator](#panduan-administrator)
2. [Panduan Editor](#panduan-editor)
3. [Panduan Author](#panduan-author)

---

# Panduan Administrator

## 1. Login dan Dashboard

### Login
1. Buka halaman login di `/login`
2. Masukkan email dan password
3. Klik tombol "Masuk"
4. Sistem akan mengalihkan ke dashboard admin

### Dashboard
- Menampilkan statistik umum sistem
- Ringkasan manuskrip, pengguna, dan aktivitas terbaru
- Akses cepat ke fitur-fitur utama

---

## 2. Manajemen Kategori

### Lihat Daftar Kategori
1. Navigasi ke **Kategori** di sidebar
2. Melihat daftar semua kategori yang tersedia
3. Informasi: Nama kategori, jumlah manuskrip, tanggal dibuat

### Tambah Kategori Baru
1. Klik tombol **"Tambah Kategori"**
2. Isi field:
   - **Nama Kategori**: Nama kategori (wajib diisi)
3. Klik **"Simpan"**

### Edit Kategori
1. Klik tombol **"Edit"** pada kategori yang diinginkan
2. Ubah nama kategori
3. Klik **"Update"**

### Hapus Kategori
1. Klik tombol **"Hapus"** pada kategori
2. Konfirmasi penghapusan
3. Kategori akan dihapus (kategori dengan manuskrip tidak dapat dihapus)

---

## 3. Manajemen Pengguna (Users)

### Lihat Daftar Pengguna
1. Navigasi ke **Users** di sidebar
2. Melihat daftar semua pengguna sistem
3. Filter berdasarkan role jika diperlukan
4. Informasi: Nama, email, role, tanggal registrasi

### Tambah Pengguna Baru
1. Klik tombol **"Tambah User"**
2. Isi field:
   - **Nama**: Nama lengkap pengguna
   - **Email**: Alamat email (harus unik)
   - **Password**: Kata sandi awal
   - **Konfirmasi Password**: Ulangi password
   - **Role**: Pilih role (Admin/Editor/Author)
3. Klik **"Simpan"**

### Edit Pengguna
1. Klik tombol **"Edit"** pada pengguna
2. Ubah data yang diperlukan
3. Klik **"Update"**

### Hapus Pengguna
1. Klik tombol **"Hapus"** pada pengguna
2. Konfirmasi penghapusan
3. Pengguna akan dihapus dari sistem

---

## 4. Manajemen Editor

### Lihat Daftar Editor
1. Navigasi ke **Editors** di sidebar
2. Melihat daftar semua editor
3. Filter berdasarkan status jika diperlukan

### Tambah Editor Baru
1. Klik tombol **"Tambah Editor"**
2. Isi field:
   - **Nama**: Nama lengkap editor
   - **Email**: Alamat email (harus unik)
   - **Password**: Kata sandi awal
   - **Konfirmasi Password**: Ulangi password
3. Klik **"Simpan"**

### Edit Editor
1. Klik tombol **"Edit"** pada editor
2. Ubah data yang diperlukan
3. Klik **"Update"**

### Hapus Editor
1. Klik tombol **"Hapus"** pada editor
2. Konfirmasi penghapusan

---

## 5. Manajemen Manuskr ip

### Lihat Daftar Manuskr ip
1. Navigasi ke **Manuskrip** di sidebar
2. Melihat semua manuskrip dalam sistem
3. Filter berdasarkan status, kategori, atau tanggal
4. Informasi: Judul, author, status, tanggal submission

### Detail Manuskr ip
1. Klik **"Lihat"** pada manuskrip tertentu
2. Informasi lengkap:
   - Data submitter
   - Detail manuskrip
   - File yang diunggah
   - Status saat ini
   - Editor yang ditugaskan
   - Riwayat review

### Update Status Manuskr ip
1. Buka detail manuskrip
2. Pilih **"Update Status"**
3. Pilih status baru dari dropdown:
   - Submitted
   - Under Review
   - Revision Requested
   - Accepted
   - Published
   - Rejected
4. Klik **"Simpan"**

### Menugaskan Editor
1. Buka detail manuskrip
2. Pilih **"Assign Editor"**
3. Pilih editor dari dropdown
4. Klik **"Assign"**
5. Editor akan menerima notifikasi

### Set Editor Utama
1. Buka detail manuskrip
2. Klik **"Set as Primary"** pada editor yang diinginkan
3. Editor tersebut akan menjadi penanggung jawab utama

### Hapus Editor dari Manuskr ip
1. Buka detail manuskrip
2. Klik tombol **"Hapus"** pada editor
3. Editor akan dilepaskan dari manuskrip

---

## 6. Laporan dan Statistik

### Menu Laporan
1. Navigasi ke **Laporan** di sidebar
2. Melihat statistik:
   - Total manuskrip per status
   - Performa editor (jumlah review)
   - Author aktif
   - Trend submission

### Export Laporan
1. Klik **"Export Laporan"**
2. Pilih format: CSV atau PDF
3. Pilih periode waktu
4. Laporan akan di-download

---

## 7. Log Aktivitas

### Lihat Log Aktivitas
1. Navigasi ke **Activity Logs** di sidebar
2. Melihat semua aktivitas sistem:
   - User yang melakukan
   - Aksi yang dilakukan
   - Timestamp
   - Detail aktivitas

### Detail Log
1. Klik **"Lihat"** pada log tertentu
2. Melihat detail lengkap aktivitas

### Hapus Log Tertentu
1. Klik **"Hapus"** pada log
2. Konfirmasi penghapusan

### Bersihkan Log Lama
1. Klik **"Clear Old Logs"**
2. Log lebih dari 30 hari akan dihapus

---

## 8. Profil Admin

### Lihat Profil
1. Klik nama di header/navbar
2. Melihat data profil sendiri

### Ubah Profil
1. Klik **"Edit Profile"**
2. Ubah data yang diperlukan
3. Klik **"Update"**

### Ubah Password
1. Klik **"Change Password"**
2. Isi password lama dan baru
3. Klik **"Update Password"**

---

## Ringkasan Fitur Admin

| Fitur | Deskripsi |
|-------|-----------|
| Dashboard | Overview sistem dan statistik |
| Kategori | CRUD kategori jurnal |
| Users | Manajemen semua pengguna sistem |
| Editors | Manajemen editor khusus |
| Manuskr ip | Oversight semua manuskrip |
| Assign Editor | Menugaskan editor ke manuskrip |
| Laporan | Export laporan statistik |
| Activity Logs | Monitoring aktivitas sistem |

---

# Panduan Editor

## 1. Login dan Dashboard

### Login
1. Buka halaman login di `/login`
2. Masukkan email dan password
3. Klik tombol "Masuk"
4. Sistem akan mengalihkan ke dashboard editor

### Dashboard
- Statistik personal: manuskrip yang ditugaskan, review selesai
- Daftar manuskrip yang menunggu review
- Link cepat ke fitur utama

---

## 2. Jurnal Masuk

### Lihat Daftar Jurnal
1. Navigasi ke **Jurnal Masuk** di sidebar
2. Melihat semua jurnal yang ditugaskan
3. Filter berdasarkan status:
   - Pending Review
   - Under Review
   - Revision Requested
   - Approved
   - Published
   - Rejected

### Detail Jurnal
1. Klik **"Lihat"** pada jurnal
2. Informasi lengkap:
   - Judul dan abstrak
   - Data author
   - File manuskrip (download)
   - Status saat ini
   - Catatan review sebelumnya
   - Metadata jurnal

---

## 3. Review Manuskr ip

### Proses Review
1. Buka detail jurnal
2. Klik **"Mulai Review"**
3. Baca dan evaluasi manuskrip
4. Berikan review dan catatan

### Tambah Catatan
1. Buka detail jurnal
2. Klik **"Tambah Catatan"**
3. Isi komentar/review
4. Klik **"Simpan"**

### Minta Revisi
1. Buka detail jurnal
2. Klik **"Minta Revisi"**
3. Isi alasan revisi yang diperlukan
4. Klik **"Kirim"**
5. Author akan menerima notifikasi

### Setujui Manuskr ip
1. Buka detail jurnal
2. Klik **"Approve"**
3. Konfirmasi persetujuan
4. Status berubah menjadi "Approved"

### Tolak Manuskr ip
1. Buka detail jurnal
2. Klik **"Reject"**
3. Isi alasan penolakan
4. Klik **"Kirim"**
5. Status berubah menjadi "Rejected"

### Terbitkan Manuskr ip
1. Buka detail jurnal (status Approved)
2. Klik **"Publish"**
3. Konfirmasi penerbitan
4. Status berubah menjadi "Published"

---

## 4. Riwayat Review

### Lihat Riwayat
1. Navigasi ke **Riwayat** di sidebar
2. Melihat semua review yang pernah dilakukan
3. Filter berdasarkan:
   - Tanggal
   - Status hasil review
   - Kategori

### Detail Review
1. Klik pada review tertentu
2. Melihat detail lengkap review
3. Download file jika diperlukan

---

## 5. Review Saya

### Daftar Review
1. Navigasi ke **Review** di sidebar
2. Melihat review yang sedang dikerjakan
3. Status: Pending, In Progress, Completed

### Submit Review
1. Buka detail review
2. Isi form review:
   - Hasil review
   - Komentar
   - Rekomendasi (Accept/Revise/Reject)
3. Klik **"Submit Review"**

---

## 6. Profil Editor

### Lihat Profil
1. Klik nama di header/navbar
2. Melihat data profil

### Ubah Profil
1. Klik **"Edit Profile"**
2. Ubah data (nama, email)
3. Klik **"Update"**

### Ubah Password
1. Klik **"Change Password"**
2. Isi password lama dan baru
3. Klik **"Update Password"**

---

## Ringkasan Fitur Editor

| Fitur | Deskripsi |
|-------|-----------|
| Dashboard | Overview tugas dan statistik |
| Jurnal Masuk | Daftar jurnal yang ditugaskan |
| Detail Jurnal | Lihat dan download manuskrip |
| Review | Proses review manuskrip |
| Tambah Catatan | Berikan catatan pada author |
| Minta Revisi | Request revisi dari author |
| Approve/Reject | Keputusan review |
| Publish | Terbitkan manuskrip |
| Riwayat | Riwayat review yang dilakukan |
| Review Saya | Review dalam progres |

---

# Panduan Author

## 1. Login dan Dashboard

### Login
1. Buka halaman login di `/login`
2. Masukkan email dan password
3. Klik tombol "Masuk"
4. Sistem akan mengalihkan ke dashboard author

### Dashboard
- Statistik personal: manuskrip submitted, draft
- Status manuskrip terbaru
- Link cepat ke fitur utama

---

## 2. Manajemen Manuskr ip

### Lihat Daftar Manuskr ip
1. Navigasi ke **Manuskrip** di sidebar
2. Melihat semua manuskrip yang dibuat
3. Filter berdasarkan status:
   - Draft
   - Submitted
   - Under Review
   - Revision Requested
   - Accepted
   - Published
   - Rejected

### Tambah Manuskr ip Baru
1. Klik tombol **"Tambah Manuskrip"**
2. Isi field:
   - **Judul**: Judul manuskrip (wajib)
   - **Abstrak**: Ringkasan manuskrip (wajib)
   - **Kategori**: Pilih kategori jurnal
   - **Kata Kunci**: Keywords (pisahkan dengan koma)
   - **Penulis Co**: Nama penulis lain (opsional)
   - **File**: Upload file manuskrip (PDF/DOC/DOCX)
3. Klik **"Simpan sebagai Draft"** atau **"Submit"**

### Edit Manuskr ip
1. Klik **"Edit"** pada manuskrip (status Draft atau Revision Requested)
2. Ubah data yang diperlukan
3. Klik **"Update"**
4. Jika status Revision Requested, wajib upload revisi

### Hapus Manuskr ip
1. Klik **"Hapus"** pada manuskrip
2. Konfirmasi penghapusan
3. Catatan: Tidak bisa menghapus manuskrip yang sudah submitted

### Lihat Detail Manuskr ip
1. Klik **"Lihat"** pada manuskrip
2. Informasi lengkap:
   - Judul dan abstrak
   - Status saat ini
   - File yang diunggah
   - Catatan editor/reviewer
   - Tanggal submission
   - Riwayat status

---

## 3. Submit Manuskr ip

### Submit Draft
1. Buka manuskrip dengan status "Draft"
2. Pastikan semua field terisi dan file sudah diupload
3. Klik **"Submit"**
4. Status berubah menjadi "Submitted"
5. Notifikasi akan dikirim ke editor

### Submit Revisi
1. Buka manuskrip dengan status "Revision Requested"
2. Baca catatan revisi dari editor
3. Buat perubahan yang diperlukan
4. Upload file revisi
5. Klik **"Submit Revision"**
6. Status berubah menjadi "Submitted"
7. Editor akan review ulang

---

## 4. Status Manuskr ip

### Menu Status
1. Navigasi ke **Status** di sidebar
2. Timeline visual status manuskrip
3. Informasi:
   - Status saat ini
   - Catatan editor
   - Tanggal update terakhir
   - Editor yang menangani

### Pahami Status

| Status | Penjelasan |
|--------|------------|
| Draft | Belum disubmit, masih dalam proses |
| Submitted | Sudah disubmit, menunggu review |
| Under Review | Sedang direview editor |
| Revision Requested | Perlu direvisi |
| Accepted | Disetujui, siap terbit |
| Published | Sudah dipublikasikan |
| Rejected | Ditolak |

---

## 5. Profil Author

### Lihat Profil
1. Klik nama di header/navbar
2. Melihat data profil

### Ubah Profil
1. Klik **"Edit Profile"**
2. Ubah data (nama, email,afiliasi,institusi)
3. Klik **"Update"**

### Ubah Password
1. Klik **"Change Password"**
2. Isi password lama dan baru
3. Klik **"Update Password"**

---

## Ringkasan Fitur Author

| Fitur | Deskripsi |
|-------|-----------|
| Dashboard | Overview manuskrip dan statistik |
| Manuskrip | CRUD manuskrip |
| Tambah | Buat manuskrip baru |
| Edit | Edit manuskrip draft/revision |
| Submit | Submit manuskrip untuk review |
| Submit Revision | Submit hasil revisi |
| Status | Timeline status semua manuskrip |
| Profil | Kelola profil dan password |

---

## Tips untuk Author

### Membuat Manuskrip yang Baik
1. **Judul**: Jelas, spesifik, dan menarik
2. **Abstrak**: Ringkas (150-250 kata), jelaskan tujuan, metode, dan hasil
3. **Kata Kunci**: Gunakan kata kunci yang relevan untuk memudahkan pencarian
4. **File**: Pastikan file bersih, tanpa track changes

### Proses Review
1. Setelah submit, tunggu notifikasi dari sistem
2. Jika diminta revisi, baca catatan editor dengan seksama
3. Jawab setiap poin revisi
4. Upload file revisi dengan nama yang jelas
5. Bersabar, proses review membutuhkan waktu

### Komunikasi dengan Editor
1. Gunakan fitur catatan pada manuskrip
2. Profesional dalam berkomunikasi
3. Patuhi deadline revisi
4. Jika ada pertanyaan, hubungi editor melalui sistem

---

## Alur Kerja Sistem

```
┌─────────────────────────────────────────────────────────────────┐
│                        ALUR MANUSKRIP                           │
├─────────────────────────────────────────────────────────────────┤
│                                                                 │
│   [DRAFT] ──submit──> [SUBMITTED]                              │
│                            │                                    │
│                            v                                    │
│                    [UNDER REVIEW]                               │
│                      │   │   │                                  │
│                      v   v   v                                  │
│                 [ACCEPTED] [REVISION] [REJECTED]              │
│                     │         │                                 │
│                     │         └──revisi──> [SUBMITTED]         │
│                     │                                           │
│                     v                                           │
│               [PUBLISHED]                                       │
│                                                                 │
└─────────────────────────────────────────────────────────────────┘
```

---

## Kontak dan Bantuan

Jika mengalami kesulitan:
1. Baca manual ini dengan seksama
2. Hubungi administrator sistem
3. Laporkan bug melalui fitur yang tersedia

---

*Dokumen ini dibuat untuk E-Jurnal System*
*Versi 1.0*