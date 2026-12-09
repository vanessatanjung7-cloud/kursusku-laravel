# Test Matrix — Pertemuan 16 (UAS Project Akhir)

Tanggal: 9 Desember 2026. Perintah final: `php artisan test --compact`.
Database feature test memakai SQLite `:memory:`; migrasi database aplikasi lokal hanya menambahkan tabel audit log.

| ID | Skenario | Hasil aktual |
|---|---|---|
| A16-01 | Admin membuat Course, audit menyimpan nama, role, action, module, ID, IP | PASS |
| A16-02 | Admin mengubah Course, satu audit UPDATE tersimpan | PASS |
| A16-03 | Admin mengubah lalu menghapus Participant, audit UPDATE/DELETE tersimpan | PASS |
| A16-04 | Admin membuat Participant, audit CREATE; email duplikat ditolak | PASS |
| A16-05 | Operator melakukan CREATE, nama Operator dan role operator tersimpan | PASS |
| A16-06 | Create/update/delete Enrollment masing-masing menghasilkan satu audit | PASS |
| A16-07 | Penghapusan Course mencatat DELETE Course dan Enrollment cascade | PASS |
| A16-08 | Audit Log memfilter action + module + user + rentang tanggal; reset menampilkan semua | PASS |
| A16-09 | Course CSV dan PDF mematuhi filter pencarian/status | PASS |
| A16-10 | Participant CSV dan PDF mematuhi filter pencarian | PASS |
| A16-11 | Enrollment CSV dan PDF mematuhi filter pencarian/status | PASS |
| A16-12 | File PDF mempunyai signature PDF 1.4, EOF, dan sample terbuka lewat `pdftotext` | PASS |
| A16-13 | Dashboard menampilkan 6 KPI database dan 2 grafik analisis berbeda | PASS |
| A16-14 | KPI/chart merespons Course dan Enrollment yang dibuat/dihapus | PASS |
| A16-15 | Dashboard dan Audit Log ditolak untuk Operator | PASS |
| A16-16 | Filter Course lama tetap mengabaikan status tidak dikenal sesuai perilaku existing | PASS |

Hasil suite keseluruhan: **87 passed, 0 failed, 415 assertions**. Ini mencakup test UAS sebelumnya dan UAS 16.

## Export filter yang diverifikasi

- Course memakai query pencarian kode/nama, status, dan tanggal mulai; CSV/PDF berbagi service query dengan halaman Course.
- Participant memakai pencarian nama/email/telepon dan rentang tanggal dibuat; CSV/PDF berbagi query.
- Enrollment memakai pencarian nama/email participant atau kode/nama course, status, course, dan tanggal dibuat; CSV/PDF berbagi query.
