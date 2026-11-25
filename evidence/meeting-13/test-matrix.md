# Test Matrix - Praktikum Pertemuan 13

Tanggal: 25 November 2026. Test feature menggunakan SQLite in-memory (`phpunit.xml`). Database lokal terpisah.

| No. | Skenario | Request/input | Hasil yang diharapkan | Hasil aktual | Status |
|---:|---|---|---|---|---|
| 1 | 0 hasil | `GET /courses?q=tidak-ada-xyz-999` | HTTP 200, empty state tampil, tidak ada baris Course | HTTP 200; pesan empty state tampil, row kosong | PASS |
| 2 | 1 hasil | `GET /courses?q=WEB-016` | Hanya Web Modern Dasar tampil | Tepat satu record `WEB-016` tampil; pagination tidak dirender | PASS |
| 3 | Lebih dari 10 hasil | `GET /courses` dengan dataset 21 Course | Maksimal 10 row di halaman 1, link page 2 terlihat | 10 row pada halaman 1, 3 halaman tersedia | PASS |
| 4 | Keyword dengan spasi | `GET /courses?q=Web%20Modern` | Web Modern Dasar tampil, keyword tetap di input | Web Modern Dasar tampil; input tetap `Web Modern` | PASS |
| 5 | Filter + page 2 | `GET /courses?q=KRS&status=open&page=2` | Hasil tetap open dan link pagination mempertahankan `q` serta `status` | 11 hasil cocok; page 2 menampilkan Web Dasar, link mempertahankan `q=KRS` dan `status=open` | PASS |
| 6 | Filter status tidak dikenal | `GET /courses?status=unknown` | Nilai status tidak diterapkan sebagai filter; halaman tetap normal | Tetap menampilkan 10 dari 21; tidak menjadi 0 hasil | PASS |
| 7 | GET fallback tanpa JavaScript | GET biasa pada halaman/filter | Form HTML dan pagination server-side tersedia tanpa JS | HTTP GET dan screenshot Edge dengan `--disable-javascript` menampilkan hasil Web Modern Dasar | PASS |
| 8 | Response partial | `GET /courses?q=WEB-016&partial=1` | Hanya wrapper `#course-results`, tanpa layout/navbar | Wrapper partial tampil tanpa navbar/layout | PASS |
| 9 | Seeder dataset pencarian | Jalankan CourseSeeder + CourseSearchSeeder dua kali | 21 Course tetap, status open/closed/draft ada | 21 Course; status campuran; seeder aman diulang | PASS |

## Ringkasan run final

- Perintah: `php artisan test`
- Total test: 63 passed, 0 failed.
- Assertions: 273.
- Feature test Course search: 8 passed (39 assertions).
- Durasi suite final: 4.49 detik.
- Database lokal setelah `php artisan db:seed`: 21 Course, 18 Participant, 16 Enrollment; data Course lama dipertahankan.

## Screenshot/evidence

File screenshot akan dicatat setelah benar-benar ditangkap dari aplikasi lokal:

- `course-index.png` - index normal.
- `search-empty.png` - hasil pencarian kosong.
- `search-page2-filter.png` - halaman 2 dengan query dan filter status.
- `search-spaces.png` - pencarian dua kata.
- `course-index-no-js.png` - fallback HTML GET dengan JavaScript dinonaktifkan di browser.

Screenshot yang telah ditangkap dari aplikasi lokal: semua file di atas tersedia di folder ini; browser Edge headless digunakan, dan screenshot no-JS memakai flag `--disable-javascript`.
