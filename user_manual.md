# User Manual Aplikasi Absensi Karyawan

## Pendahuluan

Selamat datang di Aplikasi Absensi Karyawan! Aplikasi ini dirancang untuk memudahkan pengelolaan absensi karyawan secara digital. Aplikasi ini dibangun menggunakan framework Laravel dan menyediakan fitur-fitur lengkap untuk tracking absensi, manajemen pengguna, dan pelaporan.

### Fitur Utama
- **Tracking Absensi Real-time**: Check-in dan check-out otomatis dengan status otomatis (Hadir, Terlambat, Tidak Hadir).
- **Dashboard Interaktif**: Statistik absensi harian dan bulanan.
- **Manajemen Pengguna**: Admin dapat mengelola data karyawan.
- **Pelaporan**: Export data absensi ke Excel.
- **Manajemen Gaji**: Tracking pembayaran gaji karyawan dengan barcode.
- **Manajemen Profil**: Update informasi pribadi dan foto profil.

### Peran Pengguna
- **User Biasa**: Karyawan yang dapat melakukan check-in/check-out dan melihat riwayat absensi.
- **Admin**: Pengelola yang dapat mengakses semua fitur manajemen.

## Persyaratan Sistem

### Browser yang Didukung
- Google Chrome (versi terbaru)
- Mozilla Firefox (versi terbaru)
- Microsoft Edge (versi terbaru)
- Safari (versi terbaru)

### Koneksi Internet
- Koneksi internet stabil diperlukan untuk akses aplikasi.

### Perangkat
- Desktop, laptop, tablet, atau smartphone dengan browser modern.

## Memulai

### Registrasi Akun Baru

1. Buka halaman utama aplikasi (biasanya `http://localhost:8000` atau domain yang ditentukan).
2. Klik link "Register" di bagian atas halaman.
3. Isi formulir registrasi:
   - **Name**: Nama lengkap Anda.
   - **Email**: Alamat email yang valid.
   - **Password**: Kata sandi minimal 8 karakter.
   - **Confirm Password**: Ulangi kata sandi.
4. Klik tombol "Register".
5. Setelah berhasil, Anda akan diarahkan ke dashboard.

**Catatan**: Jika registrasi gagal, periksa pesan error dan pastikan semua field diisi dengan benar.

### Login ke Aplikasi

1. Buka halaman login aplikasi.
2. Masukkan:
   - **Email**: Email yang digunakan saat registrasi.
   - **Password**: Kata sandi Anda.
3. Opsional: Centang "Remember me" untuk tetap login dalam jangka waktu lama.
4. Klik tombol "Login".
5. Jika berhasil, Anda akan diarahkan ke dashboard sesuai peran Anda.

**Catatan**: Jika login gagal, periksa kredensial Anda atau hubungi admin jika akun belum diaktifkan.

## Dashboard User

Setelah login sebagai user biasa, Anda akan melihat dashboard dengan informasi berikut:

### Statistik Utama
- **Status Hari Ini**: Menampilkan apakah Anda sudah check-in atau belum.
- **Bulan Ini**: Jumlah hari hadir di bulan berjalan.
- **Total Jam**: Total jam kerja di bulan berjalan.
- **Hari Terlambat**: Jumlah hari terlambat di bulan berjalan.

### Aksi Cepat
- **Masuk (Check-in)**: Tombol hijau untuk check-in. Hanya muncul jika belum check-in hari ini.
- **Check Out**: Tombol merah untuk check-out. Hanya muncul jika sudah check-in dan belum check-out.
- **Lihat Detail**: Link untuk melihat riwayat absensi lengkap.

### Riwayat Absensi Terbaru
Tabel yang menampilkan 5-10 entri absensi terakhir dengan kolom:
- Tanggal
- Check In
- Check Out
- Jam Kerja
- Status (Hadir/Terlambat/Tidak Hadir)

## Manajemen Absensi

### Melakukan Check-in

1. Dari dashboard, klik tombol "Masuk" (hijau).
2. Sistem akan mencatat waktu check-in saat ini.
3. Status otomatis ditentukan:
   - **Hadir**: Jika check-in sebelum pukul 09:00.
   - **Terlambat**: Jika check-in setelah pukul 09:00.
4. Pesan sukses akan muncul: "Check-in successful!"

**Catatan**: Anda hanya dapat check-in sekali per hari. Jika sudah check-in, tombol akan disabled.

### Melakukan Check-out

1. Pastikan Anda sudah check-in terlebih dahulu.
2. Klik tombol "Check Out" (merah) di dashboard.
3. Sistem akan mencatat waktu check-out dan menghitung jam kerja otomatis.
4. Pesan sukses akan muncul: "Check-out successful!"

**Catatan**: Check-out hanya bisa dilakukan setelah check-in di hari yang sama.

### Melihat Riwayat Absensi Lengkap

1. Dari dashboard, klik "Lihat Detail" atau navigasi ke menu "Absensi".
2. Anda akan melihat:
   - Statistik bulanan (Total Hari, Hadir, Terlambat, Tidak Hadir).
   - Tabel riwayat absensi bulanan dengan detail lengkap.
   - Informasi absensi hari ini (jika ada).

## Manajemen Profil

### Melihat Profil

1. Klik menu "Profile" di navigasi atas.
2. Halaman profil menampilkan:
   - Foto profil (atau inisial jika belum ada).
   - Informasi pribadi: Nama, Email, ID Karyawan, dll.
   - Informasi akun: Tanggal bergabung, terakhir update, status verifikasi email.

### Mengedit Profil

1. Dari halaman profil, klik tombol "Edit Profile".
2. Form edit akan muncul dengan field:
   - **Name**: Nama lengkap.
   - **Email**: Alamat email.
   - **Password**: Kata sandi baru (opsional).
   - **Confirm Password**: Konfirmasi kata sandi.
   - **Profile Photo**: Upload foto baru (format JPG/PNG, max 2MB).
   - **Employee ID, Department, Position, Phone, Address**: Informasi tambahan.
3. Klik "Update Profile" untuk menyimpan perubahan.
4. Pesan sukses akan muncul jika berhasil.

**Catatan**: Password hanya diubah jika field diisi. Foto profil akan diupload ke storage aplikasi.

## Riwayat Transaksi (Gaji)

### Melihat Riwayat Pembayaran Gaji

1. Klik menu "Transactions" di navigasi.
2. Tabel akan menampilkan daftar pembayaran gaji Anda dengan kolom:
   - ID Transaksi
   - Jumlah (dalam Rupiah)
   - Status (Selesai/Menunggu/Gagal)
   - Tanggal Pembayaran

### Melihat Detail Transaksi

1. Dari tabel riwayat, klik ikon mata (view) pada transaksi yang diinginkan.
2. Halaman detail menampilkan:
   - Informasi pembayaran: Tanggal, Jumlah, Status, Keterangan.
   - Informasi penerima: Nama, Email, ID Karyawan, Departemen.

## Dashboard Admin

Admin memiliki akses ke panel manajemen lengkap. Dashboard admin menampilkan statistik keseluruhan sistem.

### Statistik Admin
- Total Catatan Absensi
- Jumlah Hadir
- Jumlah Tidak Hadir
- Jumlah Terlambat

## Manajemen Absensi (Admin)

### Melihat Daftar Absensi

1. Dari dashboard admin, klik "Kelola Absensi".
2. Filter tersedia:
   - **Nama Pengguna**: Pilih karyawan spesifik.
   - **Tanggal**: Pilih tanggal tertentu.
   - **Tab Aktif/Dihapus**: Lihat absensi aktif atau yang sudah dihapus.
3. Tabel menampilkan:
   - Karyawan (dengan foto profil)
   - Tanggal
   - Check In/Out
   - Jam Kerja
   - Status
   - Aksi (Edit, Hapus, Restore)

### Menambah Absensi Manual

1. Klik "Create" di halaman kelola absensi.
2. Isi form:
   - **User**: Pilih karyawan.
   - **Date**: Tanggal absensi.
   - **Check In/Out**: Waktu check-in/out (opsional).
   - **Status**: Hadir/Terlambat/Tidak Hadir/Setengah Hari.
   - **Notes**: Catatan tambahan.
3. Klik "Create" untuk menyimpan.

### Mengedit Absensi

1. Dari tabel absensi, klik ikon edit.
2. Update field yang diperlukan.
3. Klik "Update" untuk menyimpan.

### Menghapus/Restore Absensi

1. Klik ikon hapus untuk soft delete (masih bisa direstore).
2. Untuk permanent delete, gunakan "Force Delete" pada tab "Dihapus".

### Export Data Absensi

1. Pilih filter tanggal jika diperlukan.
2. Klik "Export ke Excel".
3. File Excel akan didownload dengan nama `attendance_[tanggal].xlsx`.

## Manajemen Pengguna (Admin)

### Melihat Daftar Pengguna

1. Klik "Kelola Users" di menu admin.
2. Tabel menampilkan daftar semua pengguna dengan informasi dasar.

### Menambah Pengguna Baru

1. Klik "Create User".
2. Isi form: Name, Email, Password, Role (Admin/User), dll.
3. Klik "Create".

### Mengedit Pengguna

1. Klik ikon edit pada pengguna.
2. Update informasi.
3. Klik "Update".

### Menghapus Pengguna

1. Klik ikon hapus untuk menghapus pengguna.

## Manajemen Transaksi/Gaji (Admin)

### Melihat Daftar Transaksi

1. Klik "Kelola Gaji Karyawan".
2. Tabel menampilkan daftar pembayaran gaji dengan status.

### Menambah Transaksi Baru

1. Klik "Tambah Gaji Karyawan Baru".
2. Isi form:
   - **Karyawan**: Pilih penerima.
   - **Jumlah**: Nominal gaji.
   - **Tanggal Pembayaran**: Tanggal pembayaran.
   - **Status**: Completed/Pending/Failed.
   - **Keterangan**: Deskripsi opsional.
3. Klik "Create".

### Mengedit/Menghapus Transaksi

1. Gunakan ikon edit/hapus di tabel.
2. Untuk transaksi completed, bisa print barcode.

### Print Barcode

1. Dari detail transaksi, klik "Print Barcode".
2. Halaman barcode akan muncul untuk dicetak.

## Logout

1. Klik nama Anda di kanan atas navigasi.
2. Pilih "Logout".
3. Anda akan diarahkan ke halaman login.

## Keamanan dan Tips

### Keamanan Akun
- Gunakan kata sandi yang kuat (minimal 8 karakter, kombinasi huruf, angka, simbol).
- Jangan bagikan kredensial login Anda.
- Logout setelah selesai menggunakan aplikasi di perangkat publik.

### Tips Penggunaan
- Lakukan check-in/check-out tepat waktu.
- Update profil Anda secara berkala.
- Gunakan fitur export untuk pelaporan bulanan.
- Admin: Backup data secara berkala.

## Troubleshooting

### Masalah Umum

**Tidak bisa login:**
- Periksa email dan password.
- Pastikan akun belum diblokir admin.
- Coba reset password jika lupa.

**Check-in gagal:**
- Pastikan belum check-in hari ini.
- Periksa koneksi internet.

**Halaman tidak loading:**
- Refresh browser.
- Clear cache browser.
- Periksa koneksi internet.

**Error saat upload foto:**
- Pastikan format JPG/PNG.
- Ukuran file maksimal 2MB.

### Kontak Support

Jika mengalami masalah yang tidak tercakup di atas, hubungi tim IT perusahaan atau admin sistem.

---

**Versi Manual**: 1.0
**Tanggal Update**: Desember 2024
**Aplikasi**: Sistem Absensi Karyawan Laravel
