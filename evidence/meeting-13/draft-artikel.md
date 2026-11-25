# Draft Artikel Ilmiah - Pertemuan 13

**Status:** draft awal berbasis implementasi dan pengujian fitur.
**Penulis:** [isi nama mahasiswa]
**Konteks:** project KursusKu, aplikasi Laravel untuk pengelolaan kursus.

## Judul sementara

Implementasi Pencarian, Filter Status, dan Pagination Server-Side pada Indeks Kursus Aplikasi KursusKu

## Abstrak awal

Draft ini membahas penerapan pencarian Course berdasarkan kode/nama, filter status, dan pagination pada indeks Course KursusKu. Implementasi memakai request GET agar kondisi pencarian dapat direpresentasikan dalam URL dan tetap berjalan tanpa JavaScript. Query menggunakan Eloquent, hasil dibatasi 10 record per halaman, dan parameter query dipertahankan pada link pagination. Evaluasi awal dilakukan melalui lima skenario fungsional pada test database SQLite in-memory: hasil kosong, satu hasil, lebih dari sepuluh hasil, keyword dengan spasi, serta kombinasi pencarian/filter pada halaman kedua. Seluruh hasil yang dilaporkan pada draft ini berasal dari automated test; belum dilakukan studi pengguna atau pengukuran performa.

## 1. Pendahuluan

### 1.1 Pernyataan masalah

Indeks Course perlu mendukung pencarian kode/nama dan pemilahan status agar daftar dapat ditelusuri ketika jumlah record bertambah. Tanpa pagination yang mempertahankan parameter pencarian, pengguna harus menelusuri daftar panjang dan dapat kehilangan konteks filter ketika berpindah halaman. Pada praktikum ini kebutuhan tersebut ditetapkan sebagai kebutuhan fungsional Course index KursusKu dan diverifikasi dengan data lebih dari 20 Course.

### 1.2 Gap implementasi

Project telah memiliki query pencarian server-side, filter status, pagination, dan response partial. Audit Pertemuan 13 menemukan bahwa tampilan index masih merender tabel secara langsung, belum memakai satu partial hasil bersama, dan test matrix/evidence khusus untuk lima skenario belum tersedia. Pekerjaan ini menyatukan tampilan hasil dalam partial dan menambahkan data serta pengujian yang memungkinkan perilaku pagination diverifikasi.

Gap ini merupakan gap implementasi dan verifikasi pada project, bukan klaim bahwa seluruh aplikasi katalog di luar project memiliki masalah yang sama.

### 1.3 Tujuan

1. Mendukung pencarian Course dari kolom `code` dan `name` memakai parameter GET `q`.
2. Menyediakan filter hanya untuk status `open`, `closed`, dan `draft`.
3. Menampilkan 10 Course per halaman sambil mempertahankan query string.
4. Menyediakan empty state dan fallback form HTML tanpa ketergantungan pada JavaScript.
5. Memverifikasi lima skenario fungsional dengan test matrix yang dapat diulang.

## 2. Metode

Pekerjaan mengikuti alur rekayasa perangkat lunak kecil: audit controller, route, Blade, dan data; menyusun kebutuhan GET; membangun query Eloquent dengan kondisi opsional; merender hasil melalui partial; lalu menguji endpoint HTTP dengan feature test. Search mengelompokkan kondisi `code LIKE` dan `name LIKE`, filter status diterapkan hanya ketika nilainya termasuk daftar yang diizinkan, dan pagination memakai `paginate(10)->withQueryString()`.

Pengujian otomatis menggunakan SQLite in-memory sehingga tidak mengubah database lokal. Dataset lokal disiapkan melalui seeder idempotent berisi 21 Course dengan status campuran. Test keyword dua kata menggunakan fixture seeder; test bukan studi pengguna.

## 3. Implementasi

- Form pencarian menggunakan GET ke route bernama `courses.index`, mempertahankan input, dan memiliki tombol Reset.
- Controller memangkas spasi tepi dari `q`, mencari pada kode/nama, dan mengabaikan status di luar `open`, `closed`, dan `draft`.
- Query diurutkan berdasarkan nama, memakai 10 item per halaman, dan membawa semua query parameter ke link pagination.
- Partial `courses._results` memuat tabel, empty state, informasi jumlah, dan link pagination. Route `partial=1` mengembalikan partial yang sama.
- Alur utama tidak memerlukan JavaScript. Live search Ajax tidak diaktifkan; bagian Ajax di panduan merupakan opsi lanjutan.

## 4. Hasil awal

Hasil terukur dicatat dalam [test-matrix.md](test-matrix.md). Dataset lokal berisi 21 Course setelah `CourseSearchSeeder`; hasil otomatis menggunakan database in-memory. Tidak dilakukan pengukuran waktu respons, usability, atau eksperimen pengguna, sehingga tidak ada klaim performa atau kepuasan pengguna.

### Tabel hasil skenario

| Skenario | Hasil aktual |
|---|---|
| 0 hasil | GET pencarian menghasilkan HTTP 200 dan empty state tanpa row. PASS (feature test). |
| 1 hasil | `WEB-016` menghasilkan satu Course, Web Modern Dasar. PASS (feature test). |
| Lebih dari 10 hasil | Dataset 21 Course menampilkan 10 row pada page 1 dan menyediakan 3 halaman. PASS (feature test). |
| Keyword berisi spasi | `Web Modern` menemukan Web Modern Dasar dan tetap terlihat di input. PASS (feature test dan browser). |
| Filter + halaman 2 | `q=KRS&status=open&page=2` menampilkan Web Dasar dari 11 hasil dan mempertahankan `q`/`status`. PASS (feature test). |

## 5. Pembahasan dan keterbatasan

Feature test dapat memverifikasi jumlah record per halaman, empty state, dukungan spasi pada keyword, dan parameter pada URL pagination. Ini membuktikan perilaku fungsional server pada skenario yang diuji, tetapi tidak mengukur apakah pengguna menyelesaikan tugas lebih cepat atau lebih puas. Studi pengguna dan pengukuran performa dapat menjadi pekerjaan berikutnya dengan protokol dan data yang disetujui dosen.

Pagination dipilih sebagai kontrol eksplisit untuk berpindah antarbagian daftar. Kim et al. melaporkan eksperimen pagination versus scrolling pada pencarian web mobile; konteks studi tersebut berbeda dari aplikasi Course ini, sehingga temuannya hanya menjadi latar, bukan bukti hasil KursusKu.

## 6. Kesimpulan sementara

Indeks Course KursusKu menyediakan pencarian GET, filter status terbatas, empty state, dan pagination 10 record yang mempertahankan query string. Lima skenario fungsional wajib lulus pada feature test. Kualitas kesimpulan dibatasi pada skenario tersebut; hasil tidak digeneralisasi ke perilaku pengguna atau performa produksi.

## Referensi awal

1. Kim, J., Thomas, P., Sankaranarayana, R., Gedeon, T., & Yoon, H.-J. (2016). “Pagination versus Scrolling in Mobile Web Search.” *Proceedings of the 25th ACM International on Conference on Information and Knowledge Management (CIKM '16)*, 751-760. DOI: [10.1145/2983323.2983720](https://doi.org/10.1145/2983323.2983720).
2. Laravel. “Pagination.” *Laravel 12.x Documentation*. [https://laravel.com/docs/12.x/pagination](https://laravel.com/docs/12.x/pagination). Referensi teknis untuk Eloquent pagination, `links()`, dan `withQueryString()`.

Metadata paper dan dokumentasi teknis diverifikasi ketika draft disusun. Referensi teknis tidak digunakan sebagai pengganti literatur penelitian untuk klaim ilmiah.
