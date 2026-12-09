# Test Matrix UAS Project Akhir

Tanggal eksekusi: 2 Desember 2026. Perintah: `php artisan test --compact`.
Environment test memakai SQLite `:memory:` dan `RefreshDatabase`, bukan database aplikasi.

| ID | Skenario | Hasil aktual |
|---|---|---|
| UAS-01 | Visitor membuka form pendaftaran tanpa login | PASS |
| UAS-02 | Field course/nama/email wajib dan email harus valid | PASS |
| UAS-03 | Course tidak dikenal ditolak | PASS |
| UAS-04 | Course closed tidak menerima pendaftaran | PASS |
| UAS-05 | Registrasi valid menyimpan Participant dan Enrollment | PASS |
| UAS-06 | Upload foto PNG valid disimpan ke disk public | PASS |
| UAS-07 | File bukan gambar ditolak validasi server | PASS |
| UAS-08 | Email Participant yang sama dipakai ulang untuk Course lain tanpa membuat Participant baru | PASS |
| UAS-09 | Email yang sudah terdaftar pada Course yang sama ditolak tanpa menambah record | PASS |
| UAS-10 | Operator dapat membaca Course tetapi tidak dapat menghapus; Admin dapat menghapus | PASS |
| UAS-11 | Route staff mengarahkan visitor tanpa login ke halaman login | PASS |
| UAS-12 | Role tidak dikenal menerima HTTP 403 | PASS |
| UAS-13 | Login menyimpan role aktual dari database | PASS |
| UAS-14 | Logout menghapus session login | PASS |

Hasil keseluruhan suite: **73 test passed, 0 failed, 322 assertions**. 10 kasus UAS di atas termasuk di dalam total 73, bukan tambahan di luar total.
