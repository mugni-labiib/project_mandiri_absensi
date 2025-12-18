# Setup Server - Laravel Absensi

## Masalah yang Diatasi

### Warning PHP Artisan Serve
```
Unable to respect the `PHP_CLI_SERVER_WORKERS` environment variable without the `--no-reload` flag. Only creating a single server.
```

## Solusi

### 1. Menjalankan Server Tanpa Hot Reload (Disarankan untuk Development)
```bash
php artisan serve --no-reload
```

### 2. Menjalankan Server Normal (Tanpa Multiple Workers)
```bash
php artisan serve
```
*Note: Ini akan menjalankan single server worker*

### 3. Menghapus Environment Variable
Edit file `.env` dan comment/hapus:
```env
# PHP_CLI_SERVER_WORKERS=4
```

### 4. Production Server
Untuk production, gunakan:
```bash
php artisan serve --host=0.0.0.0 --port=8000
```

## Rekomendasi
- **Development**: `php artisan serve --no-reload`
- **Production**: Gunakan web server seperti Nginx/Apache

## Fitur Aplikasi Absensi
- ✅ Dashboard Admin
- ✅ Manajemen Attendance
- ✅ Transaction Management  
- ✅ User Management
- ✅ PDF Export
- ✅ Responsive Design
