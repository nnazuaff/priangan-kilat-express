## Ringkasan

Priangan Kilat Express adalah website yang menggantikan pencatatan manual paket di satu hub ekspedisi di Bandung Raya. Admin mencatat paket dan setoran COD serta menugaskan kurir. Paket bergerak dari Diterima ke Transit lalu Dikirim. Kurir melaporkan Terkirim atau Gagal Kirim lewat browser HP. Admin dapat menugaskan ulang setelah gagal pertama dan memproses Retur setelah gagal kedua. Manajer mengatur tarif dan membaca laporan. Pelanggan umum melacak resi tanpa login dengan nomor telepon penerima yang disamarkan.

## Teknologi

- **Bahasa & Framework:** PHP dan Laravel 13.
- **Tampilan:** HTML, Blade, Tailwind CSS 4, dan JavaScript.
- **Database:** MySQL

## Cara menjalankan server

Siapkan Git, PHP 8.5, Composer, Node.js 22.12 atau lebih baru, npm, dan MySQL.

```bash
git clone https://github.com/nnazuaff/priangan-kilat-express.git
cd priangan-kilat-express
composer install
composer check-platform-reqs
cp .env.example .env
php artisan key:generate
npm ci --ignore-scripts
```

Sesuaikan `.env` dengan akun MySQL lokal dan API key dari panitia.

```dotenv
APP_NAME="Priangan Kilat Express"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
APP_TIMEZONE=Asia/Jakarta

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=priangan_kilat_express
DB_USERNAME=akun_mysql_lokal
DB_PASSWORD=password_mysql_lokal

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database

LAYANAN_URL=https://ukksmkn1katapang.next-it.co.id/ekspedisi
LAYANAN_API_KEY=isi_api_key
```

`LAYANAN_URL` adalah alamat dasar layanan. Kode menambahkan `/wilayah` saat mengirim nama kota. Isi API key pada konfigurasi server.

Jalankan migration, seeder akun/tarif, build, dan server:

```bash
php artisan config:clear
php artisan migrate
php artisan db:seed
npm run build
php artisan serve --host=127.0.0.1 --port=8000
```

Gunakan `migrate` untuk menerapkan perubahan skema tanpa menghapus data yang sudah ada. Server lokal tersedia pada `http://localhost:8000`.

Untuk memperbarui instalasi yang sudah berjalan ke versi O1–O4, jalankan `php artisan migrate` dan `npm run build`. Dua migrasi menambah dimensi dan asuransi pada tabel paket. Paket lama tetap memakai berat tagih dan biaya yang tersimpan.

| Alamat | Kegunaan |
|---|---|
| `/` | Halaman awal dan pilihan akses |
| `/login` | Login Admin dan Manajer |
| `/admin/dashboard` | Ringkasan pekerjaan Admin dan tautan ke daftar terkait |
| `/admin/paket` | Daftar paket Admin dengan filter status dan verifikasi berat terpisah |
| `/admin/impor` | Unggah data awal CSV |
| `/manajer/dashboard` | Laporan Manajer |
| `/kurir/login` | Login Kurir menggunakan kode kurir |
| `/cek-resi` | Pelacakan publik tanpa login |

Setelah server berjalan, impor data awal dan siapkan data demo.

1. Masuk sebagai Admin dan buka `/admin/impor`. Unggah `kurir.csv`, `pelanggan.csv`, dan `paket_historis.csv` dari [folder Data_Awal](database/data/ukk/Data_Awal/).
2. Tinjau hasil impor. Jika Pusat Wilayah tidak memberikan zona, pilih zona manual untuk kota yang muncul pada ringkasan dan unggah ulang tiga berkas yang sama. Baris yang sudah tersimpan akan dilewati.
3. Pada database baru, hasil yang diharapkan setelah zona lengkap adalah **8 kurir, 40 pelanggan, dan 60 paket unik**. Tiga baris resi ganda dilewati dan lima paket tanpa berat ditandai **Perlu verifikasi**.
4. Setelah impor selesai, jalankan seeder demo di terminal lain pada folder proyek.

```bash
php artisan db:seed --class=DemoSeeder
```

Data awal memuat 4 paket Dikirim untuk KUR-02. Seeder menambah 16 paket sehingga KUR-02 membawa tepat 20 paket untuk uji batas penugasan. Untuk tes otomatis, gunakan `php vendor/bin/pest --compact`.

## Cara memasang APK

Kurir menggunakan website melalui `/kurir/login`. Untuk demo dari HP di jaringan lokal yang sama, jalankan `php artisan serve --host=0.0.0.0 --port=8000`, lalu buka `http://IP-LAN-KOMPUTER:8000/kurir/login` di browser HP. Gunakan IP komputer yang menjalankan server.

## Akun uji

| Peran | Email / Identitas Login | Password | Keterangan |
|---|---|---|---|
| **Admin** | `admin@gmail.com` | `password123` | Akses penuh loket, input paket, penugasan, setoran COD, master kurir & pelanggan |
| **Manajer** | `manajer@gmail.com` | `password123` | Akses ubah tarif per zona, membaca laporan pengiriman, omzet & rekap COD |
| **Kurir (Demo)** | Kode: `KUR-02` | `DemoKurir123!` | Login di `/kurir/login`, disiapkan membawa tepat 20 paket Dikirim oleh `DemoSeeder`, wajib ganti password awal |

Password di atas berlaku untuk akun yang baru dibuat. Seeder hanya membuat akun KUR-02 jika akun belum tersedia. Gunakan password yang tersimpan jika akun sudah pernah diganti passwordnya.

## Letak berkas

- **Migrasi Database:** `database/migrations/`
- **Model Eloquent:** `app/Models/`
- **ERD skema database:** [ERD Chen](docs/erd/ERD-Chen.png)
- **Service Logika Bisnis:** `app/Services/`
- **Controller HTTP:** `app/Http/Controllers/`
- **Impor Data Awal CSV:** `app/Services/ImporCsvService.php` dan `app/Http/Controllers/Admin/ImporCsvController.php` (antarmuka di `/admin/impor`)
- **Bahan CSV dan panduan industri:** [database/data/ukk](database/data/ukk/)
- **Seeder Tarif Awal & Akun Staf:** `database/seeders/DatabaseSeeder.php`
- **Seeder Data Demo (20 Paket KUR-02):** `database/seeders/DemoSeeder.php`
  - Perintah eksekusi: `php artisan db:seed --class=DemoSeeder`
- **Seeder Transit Lebih dari 3 Hari:** `database/seeders/TransitTertahanSeeder.php`
  - Perintah eksekusi: `php artisan db:seed --class=TransitTertahanSeeder`

## Keputusan Anda

- Tanggal masuk dan pergantian hari nomor resi mengikuti `Asia/Jakarta` (dapat diatur dengan `APP_TIMEZONE`). Resi otomatis berformat `PKE-YYMMDD-0001`, dengan penghitung harian yang dikunci dalam transaksi. Nomor yang sudah ada dari data historis dilewati agar tidak ganda. Pembatalan transaksi juga membatalkan perubahan penghitung dan riwayat.
- Telepon pada form pelanggan dan penerima harus berupa teks angka 0–9 sepanjang 10–15 digit, tanpa spasi, tanda plus, atau tanda hubung. Nol awal dipertahankan. Format CSV akan dirapikan pada modul impor.
- Berat paket baru harus positif dan maksimal dua angka desimal, mengikuti kolom `decimal(8,2)`. Berat tagih dibulatkan ke atas dengan minimum 1 kg. Batas kapasitas penyimpanan bukan batas bisnis tambahan.
- Ongkir, biaya COD dan biaya asuransi disimpan dalam rupiah bulat. Pecahan rupiah dari Express +50%, biaya COD 2%, atau asuransi 0,5% dibulatkan ke atas. Paket tanpa COD (`nilai_cod = 0`) memiliki biaya COD Rp0. Total loket adalah ongkir + biaya COD + biaya asuransi. Kurir menagih dan menyetor seluruh nilai COD.
- Tarif per kg, berat tagih, ongkir, biaya COD, dan biaya asuransi disimpan saat paket dibuat. Struk dan laporan memakai nilai transaksi yang tersimpan.
- Kota tujuan dicek melalui Pusat Wilayah dari server dengan API key pada `.env`. Batas koneksi 2 detik. Batas total permintaan 10 detik untuk satu kota pada input paket dan 5 detik per permintaan saat impor. HTTP gagal, timeout, respons tidak valid, atau zona `null` membuka pilihan zona manual 1/2/3. Paket yang memakai pilihan Admin ditandai `zona_manual`.
- Zona diperiksa ulang saat penyimpanan; hasil API yang valid diutamakan. Pilihan manual hanya dipakai saat layanan tidak menghasilkan zona. Harga, tanggal, resi, dan status dari browser tidak digunakan sebagai nilai tepercaya.
- Admin dapat mengubah status Diterima → Transit dan Gagal Kirim kedua → Retur; setiap perubahan mencatat pelaku, waktu, status awal/akhir, dan catatan. Transisi lain melalui tombol tersebut ditolak.
- Antarmuka kurir dirancang responsif *mobile-first* berbasis web untuk efisiensi implementasi, keamanan sentral penguncian data transaksi, dan kompatibilitas universal perangkat HP tanpa ketergantungan APK Android lokal.

- Nama dirapikan dari kapitalisasi dan spasi yang tidak seragam. Nomor telepon dibersihkan dari tanda baca yang diizinkan, lalu awalan `+62` atau `62` dikonversi menjadi `0`. Baris tidak valid dilaporkan dan resi ganda dilewati.
- Paket historis memakai `tanggal_terima` sebagai tanggal masuk. Ongkir direkonstruksi dari tarif awal karena CSV tidak memuat harga transaksi. Paket tanpa berat disimpan dengan berat dan ongkir belum diketahui, lalu ditandai **Perlu verifikasi** di daftar, detail, dan struk Admin.
- CSV paket historis tidak punya kolom alamat penerima. Alamat disimpan sebagai `NULL` dan tidak memicu label verifikasi berat. Kurir dapat menghubungi penerima dari halaman tugas. Alamat tetap wajib untuk paket baru.
- COD historis yang sudah Terkirim diperlakukan sebagai sudah disetor. Waktu pencatatannya adalah waktu impor.

- **O1–O2.** Berat yang ditagih berasal dari nilai terbesar antara berat aktual dan `panjang × lebar × tinggi ÷ 6000`, dibulatkan ke atas. Premi asuransi 0,5% dibulatkan ke atas ke rupiah penuh, disimpan saat transaksi, dan ikut dihitung dalam pendapatan per zona. Paket lama dan paket impor memiliki biaya asuransi Rp0.
- **O3–O4.** Performa dihitung per percobaan dari tanggal kurir melaporkan hasil. Catatan awal impor diabaikan. Label Transit muncul setelah lebih dari 72 jam dari transisi yang tercatat, sehingga paket historis tanpa waktu masuk Transit tidak diberi label.

## Lembar self-check

Butir 12–14 pada Lampiran A menyebut APK. Klaim **Ya (web)** merujuk pada fungsi Kurir di website. Untuk mencoba langkah demo pada tabel, gunakan browser HP atau komputer.

| No | Butir Penerimaan | Klaim | Langkah Uji Singkat |
|:---:|---|:---:|---|
| 1 | Input paket, nomor resi otomatis PKE-YYMMDD-0001 reset harian, validasi nomor telepon | **Ya** | Buka `/admin/paket/create`, isi form pengirim/penerima/kota/berat. Resi otomatis berformat PKE-YYMMDD-0001; nomor telepon berhuruf/<10 digit ditolak. |
| 2 | Ongkir otomatis dari zona dan berat dibulatkan ke atas min 1 kg, Express +50%; tarif snapshot paket lama tidak berubah (butir inti) | **Ya** | Input paket 1.2 kg zona 1 (tagih 2 kg). Ubah tarif zona di akun Manajer. Struk paket lama tetap menggunakan tarif saat paket dicatat. |
| 3 | Status berjenjang (Diterima -> Transit -> Dikirim -> Terkirim), loncat ditolak, Terkirim dan Retur final (butir inti) | **Ya** | Paket Diterima tidak bisa langsung Dikirim/Terkirim. Status Terkirim dan Retur tidak memunculkan tombol perubahan status lebih lanjut. |
| 4 | Riwayat setiap perubahan status mencatat waktu, pelaku Admin/Kurir, dan catatan | **Ya** | Periksa tabel Riwayat Perjalanan pada halaman detail paket di Admin; mencatat timestamp, pelaku, dan catatan. |
| 5 | Gagal kirim maksimal 2 kali; setelah gagal kedua, kirim ulang ditolak dan status berikutnya hanya Retur oleh Admin | **Ya** | Kurir lapor gagal kirim 2x. Admin mencoba tugaskan ulang ditolak. Admin menekan tombol Proses Retur. |
| 6 | Penugasan ke kurir (status Dikirim), batas maksimal 20 paket Dikirim per kurir, kurir nonaktif tidak bisa ditugaskan | **Ya** | Jalankan DemoSeeder (KUR-02 membawa 20 paket). Coba tugaskan paket baru ke KUR-02; sistem menolak karena kapasitas penuh. |
| 7 | Cek resi publik tanpa login, nomor telepon disamarkan di server, tanpa data alamat/pengirim/COD/nama petugas | **Ya** | Buka `/cek-resi`, masukkan no resi. Nomor tampil `0812****789`, nama pengirim/alamat/COD/petugas tidak dikirim ke browser. |
| 8 | Biaya COD 2% (min Rp2.000) dibayar pengirim; setoran COD dicatat Admin per paket (hanya Terkirim, anti double-claim); rekap COD Manajer | **Ya** | Input paket COD Rp50.000 (biaya COD Rp2.000). Setelah Terkirim, Admin catat setoran di `/admin/setoran`. Setoran kedua ditolak. Rekap tampil di Manajer. |
| 9 | Laporan pengiriman dan pendapatan per zona per periode tanggal masuk; isolasi hak akses peran | **Ya** | Login Manajer buka `/manajer/laporan`. Admin/Kurir mencoba akses URL manajer mendapat 403 Forbidden. Manajer tidak bisa ubah data master. |
| 10 | Data awal CSV diimpor: resi ganda dilewati, paket tanpa berat ditandai perlu verifikasi, telepon dirapikan | **Ya** | Unggah 3 CSV di `/admin/impor`. 3 duplikat dilewati, 5 paket tanpa berat ditandai perlu verifikasi, no HP dinormalisasi ke `08...`. |
| 11 | Integrasi Pusat Wilayah dengan API key, fallback zona manual jika layanan mati/kota tidak dikenal | **Ya** | Cek Bandung dengan konfigurasi layanan yang valid. Pada instalasi uji, kosongkan key dan jalankan `php artisan config:clear`. Cek kota kembali, pilih zona manual, dan pastikan setelah disimpan paket bertanda zona manual. Pulihkan key setelah tes. |
| 12 | Akun kurir dibuat dan dapat direset Admin. Kurir login dengan kode, wajib mengganti password awal atau hasil reset, dapat mengganti password dan logout. | **Ya (web)** | Buat akun dari halaman Admin. Login lewat `/kurir/login`, cek batas minimal 8 karakter saat mengganti password, lalu logout. Reset lewat Admin dan pastikan login berikutnya kembali mewajibkan ganti password. |
| 13 | Kurir melihat paket Dikirim miliknya serta mengubahnya ke Terkirim atau Gagal Kirim. Catatan wajib saat gagal. Paket kurir lain ditolak. | **Ya (web)** | Buka `/kurir/tugas`, laporkan hasil untuk paket sendiri, lalu coba akses tugas kurir lain. Lapor gagal kirim tanpa catatan ditolak. |
| 14 | Kurir melihat paket COD Terkirim miliknya dan total nilai COD belum disetor | **Ya (web)** | Buka `/kurir/cod`. Setelah Admin mencatat setoran, cek bahwa total belum disetor berkurang sebesar nilai COD paket. |

## Fitur Opsional
| No | Fitur | Dikerjakan | Langkah demo |
| --- | --- | --- | --- |
| O1 | Berat volumetrik | Ya | Di input paket Admin, isi berat aktual 1,2 kg dan dimensi 40 × 30 × 20 cm. Pratinjau dan struk menampilkan berat tagih 4 kg. |
| O2 | Asuransi 0,5% | Ya | Pakai paket O1, Reguler Zona 1 dengan tarif Rp8.000/kg, nilai barang Rp1.000.000, dan COD Rp150.000. Struk menampilkan ongkir Rp32.000, asuransi Rp5.000, biaya COD Rp3.000, dan total Rp40.000. Laporan Manajer menambahkan Rp40.000 ke pendapatan zona. Setelah Terkirim, Admin mencatat setoran COD sebesar Rp150.000. |
| O3 | Performa kurir | Ya | Kurir A lapor Gagal Kirim, Admin menugaskan ulang ke kurir B, lalu B lapor Terkirim. Pilih periode yang mencakup kedua hasil pada laporan Manajer dan cocokkan penambahan jumlah di masing-masing kurir. |
| O4 | Transit lebih dari 3 hari | Ya | Pada paket uji yang sudah lebih dari 72 jam di Transit, cek label di daftar dan detail Admin. Tugaskan paket ke kurir dan cek label hilang. Jalankan `php vendor/bin/pest --filter='admin overview counts'` untuk menguji batas waktu pada dashboard dan daftar paket. |
| O5 | Reset password melalui email | Tidak | — |

## Belum selesai / keterbatasan

1. **Aplikasi Mobile APK:** Aplikasi Android (.apk) terpisah tidak dibuat. Sesuai keputusan proyek, peran Kurir diimplementasikan secara optimal melalui tampilan web mobile responsif (*mobile-first*) yang diakses melalui browser ponsel.
2. **O5:** Reset password melalui email tidak dibuat. Reset akun kurir dilakukan oleh Admin.
3. **Berat historis kosong:** Aplikasi memberi penanda verifikasi. Belum tersedia formulir untuk melengkapi berat tersebut.

## Referensi dan Bantuan

1. **Dokumentasi Resmi:**
   - Dokumentasi Resmi Laravel 13 (Routing, Eloquent, Transactions, Validation, Pest Testing)
   - Dokumentasi Tailwind CSS 4
2. **Bantuan AI Assistant:**
   - **Gemini** membantu perancangan awal dan pencarian contoh sintaks dan membantu saya memahami kode yang tidak familiar, yang direkomendasikan oleh AI
   - **Claude** membantu menghasilkan kode untuk aturan bisnis dan logika aplikasi. Claude juga membantu saya memahami alur dan mencocokkannya dengan butir soal.
   - **ChatGPT** membantu meninjau kesesuaian dengan soal.

   Hampir 80% saya membuat projek ini menggunakan AI, seperti membantu membuat semua Controller, Service, integrasi API, fitur opsional, rumus berat volumetrik, rumus perhitungan biaya paket, dan mengimplementasikan hasil design mockup saya ke front-end di website ini.

Saya menyesuaikan hasil bantuan tersebut dengan kebutuhan proyek:

- Saya menetapkan pilihan zona manual untuk Admin saat Pusat Wilayah gagal. Pada impor historis, saya mempertahankan paket tanpa berat dan memberi label **Perlu verifikasi**. Alamat penerima yang kosong tetap boleh disimpan, karena kurir bisa menghubungi penerima lewat nomor telepon.
- Saya memisahkan dashboard ringkasan Admin dari Daftar Paket. Saya menjadikan **Verifikasi berat** sebagai filter tersendiri agar bisa digabung dengan status pengiriman.
- Saya memilih fitur opsional O1–O4 dan menetapkan bahwa performa kurir dihitung per percobaan pengantaran. Dengan begitu, paket yang gagal di kurir A lalu berhasil di kurir B tercatat pada masing-masing kurir.
