# Toko Online — Laravel 13 dan MySQL

Aplikasi e-commerce untuk belajar dan mengembangkan toko online dengan Laravel 13. README ini memandu instalasi dan konfigurasi di komputer lokal menggunakan Windows, Linux, atau macOS. Pembagian modul dan model mengikuti tutorial Daengweb, dengan dependensi stabil terbaru yang kompatibel saat proyek dibuat pada 3 Desember 2026. Halaman memakai Blade dan Bootstrap, sedangkan pemilihan wilayah menggunakan Vue 3.

Referensi proyek dan tutorial tersedia di [aplikasi-ecommerce-laravel-6](https://github.com/daengwebid/aplikasi-ecommerce-laravel-6).

## 1. Fitur yang tersedia

- Katalog, pencarian, kategori, detail produk, dan keranjang berbasis session.
- Registrasi pelanggan, verifikasi email dengan tautan bertanda tangan, login, logout, profil, dan reset password.
- Login administrator melalui guard terpisah, pengelolaan kategori bertingkat, produk, foto, dan status aktif/draft.
- Impor produk XLSX melalui antrean dan adapter API marketplace yang dapat dikonfigurasi.
- Checkout dengan provinsi, kota, dan kecamatan, snapshot harga produk, serta ongkir flat dari server.
- Konfirmasi transfer manual dengan bukti pembayaran privat, persetujuan admin, nomor resi, email pengiriman, dan konfirmasi penerimaan.
- Invoice PDF, laporan pesanan dan retur PDF, pengajuan retur, serta keputusan admin.
- Tautan afiliasi dan daftar komisi dari pesanan selesai. Komisi 10% dari subtotal dengan batas Rp 10.000 per pesanan.

Checkout dilakukan setelah pelanggan login dan email terverifikasi. Ongkir bawaan sebesar Rp 15.000 per pesanan. Rekening transfer ditentukan pengelola toko. Pembayaran, refund, serta pencairan komisi dilakukan manual oleh pengelola.

## 2. Teknologi dan pembaruan dari referensi

| Komponen referensi | Implementasi sekarang | Keterangan |
| --- | --- | --- |
| Laravel 6 | Laravel 13.45.0 | Constraint `^13.0` |
| PHP 7.2 | PHP 8.5.13 | Constraint `^8.5` untuk PHP CLI lokal |
| MySQL | MySQL 9.7.4 | MySQL Community Server, kanal Innovation |
| Blade | Blade Laravel 13 | Rendering halaman di server |
| Laravel UI 1 | Laravel UI 4.6.3 | Tetap tersedia untuk kompatibilitas stack Bootstrap |
| Tinker 1 | Tinker 3.2.0 | Konsol interaktif Laravel |
| Guzzle 6 | Guzzle 7.17.2 | HTTP client yang juga dipakai facade `Http` |
| Laravel DomPDF 0.8 | Laravel DomPDF 3.1.2 | Invoice dan laporan PDF |
| Laravel Excel 3 | Laravel Excel 4.0.7 | Impor XLSX |
| Bootstrap 4 | Bootstrap 5.3.9 | Komponen dan grid responsif |
| Vue 2 | Vue 3.5.47 | Composition API dan Single File Component |
| Axios 0.19 | Axios 1.22.0 | Permintaan data wilayah |
| jQuery 3 / Lodash 4 | jQuery 4.1.0 / Lodash 4.18.1 | Tersedia sesuai stack referensi |
| Popper.js 1 | `@popperjs/core` 2.11.8 | Dependency Bootstrap 5 |
| Laravel Mix / Webpack | Vite 8.4.1 dan Laravel Vite Plugin 3.2.1 | Build asset modern Laravel |
| Sass dan Sass Loader | Sass 1.108.2 melalui Vite | Kompilasi SCSS |
| Vue Template Compiler | `@vitejs/plugin-vue` 6.1.1 | Kompilasi Vue 3 |
| Fideloper Proxy | Middleware trusted proxy bawaan Laravel | Pengaturan di `bootstrap/app.php` bila diperlukan |
| Facade Ignition | Penanganan exception bawaan Laravel dan Collision 8 | Debugging lokal dan CLI |
| Fzaninotto Faker | FakerPHP 1.24.1 | Factory data pengujian |
| PHPUnit 8 | PHPUnit 13.4.8 | Pengujian dengan database MySQL khusus |
| Mockery / Collision | Mockery 1.6.15 / Collision 8.9.6 | Dependency pengembangan |

`cross-env`, `resolve-url-loader`, `sass-loader`, dan `vue-template-compiler` digantikan oleh pipeline Vite. Versi persis seluruh paket tercatat di `composer.lock` dan `package-lock.json`. Gunakan `composer install` dan `npm ci` untuk hasil yang sama. `composer update` dan `npm update` dipakai saat sengaja memperbarui dependency dan meninjau perubahan lockfile.

## 3. Persiapan komputer lokal

Panduan utama menggunakan PHP, Composer, Node.js, dan MySQL yang terpasang langsung di komputer. Jalankan perintah dari terminal di direktori proyek. Docker tersedia sebagai pilihan pada bagian 11.

### Software yang diperlukan

| Software | Versi | Sumber instalasi |
| --- | --- | --- |
| PHP | 8.5.x | [PHP Downloads](https://www.php.net/downloads.php) |
| Composer | 2.x | [Composer Downloads](https://getcomposer.org/download/) |
| MySQL Community Server | 9.x | [MySQL Downloads](https://dev.mysql.com/downloads/mysql/) |
| Node.js dan npm | Node.js 24 LTS | [Node.js Downloads](https://nodejs.org/en/download) |
| Git | Versi stabil | [Git Downloads](https://git-scm.com/downloads) |

Pada Windows, gunakan PowerShell atau terminal bawaan editor. Pastikan lokasi PHP, Composer, MySQL client, Node.js, dan Git tersedia pada `PATH`, lalu buka kembali terminal setelah instalasi. MySQL Workbench atau klien database lain dapat digunakan untuk menjalankan SQL.

Periksa versi software sebelum melanjutkan.

```bash
php -v
composer --version
mysql --version
node --version
npm --version
git --version
```

Proyek mensyaratkan PHP 8.5 sesuai `composer.json`. Jika menggunakan Laragon atau XAMPP sebagai pengelola layanan lokal, periksa versi PHP CLI dan jenis database yang aktif agar sesuai dengan kebutuhan proyek.

Aktifkan extension PHP `ctype`, `curl`, `dom`, `fileinfo`, `filter`, `gd`, `intl`, `mbstring`, `openssl`, `pdo_mysql`, `session`, `tokenizer`, `xml`, `xmlreader`, `xmlwriter`, `zip`, serta `bcmath`. Periksa file konfigurasi PHP yang digunakan terminal dan extension yang sudah aktif.

```bash
php --ini
php -m
```

Pada Windows, aktifkan extension yang diperlukan pada `php.ini` yang ditunjukkan perintah tersebut. Pastikan PHP CLI mengarah ke instalasi PHP 8.5 yang sama. Pada Linux/macOS, pasang extension melalui pengelola paket instalasi PHP yang Anda gunakan. Extension `pcntl` digunakan untuk timeout worker berbasis sinyal pada Linux/WSL2.

## 4. Instalasi dan konfigurasi lokal

### Langkah 1 — Ambil proyek

```bash
git clone https://github.com/dodiar/toko-online.git
cd toko-online
```

Jika proyek sudah tersedia di komputer, buka terminal di direktori yang berisi `artisan` dan `composer.json`.

### Langkah 2 — Buat file environment

Untuk instalasi baru, salin `.env.example` menjadi `.env`.

Windows PowerShell menggunakan perintah berikut.

```powershell
Copy-Item .env.example .env
```

Linux, macOS, WSL2, atau Git Bash menggunakan perintah berikut.

```bash
cp .env.example .env
```

Jika `.env` sudah ada, sesuaikan konfigurasi pada file tersebut. `.env` menyimpan konfigurasi dan password lokal serta sudah masuk `.gitignore`.

### Langkah 3 — Jalankan MySQL dan buat database

Mulai layanan MySQL melalui pengelola service sistem operasi atau aplikasi pengelola database Anda. Contoh berikut menggunakan server MySQL lokal pada port `3306`.

Masuk melalui terminal menggunakan akun administrator MySQL yang sudah Anda siapkan.

```bash
mysql -u root -p
```

Masukkan password MySQL saat diminta. Jalankan SQL berikut untuk membuat database aplikasi dan akun database khusus proyek. Ganti contoh password dengan password lokal pilihan Anda.

```sql
CREATE DATABASE toko_online
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

CREATE USER 'toko'@'127.0.0.1'
    IDENTIFIED BY 'ganti-password-database-lokal';

GRANT ALL PRIVILEGES ON toko_online.* TO 'toko'@'127.0.0.1';
```

Anda juga dapat menjalankan SQL tersebut melalui MySQL Workbench. Jika database atau akun sudah tersedia, gunakan nama dan kredensial yang sesuai. Akun pada contoh digunakan oleh aplikasi yang terhubung dari `127.0.0.1`.

### Langkah 4 — Atur `.env` untuk komputer lokal

Buka `.env` di editor dan sesuaikan pengaturan berikut. Isi `DB_PASSWORD` dengan password akun MySQL dari langkah sebelumnya.

```dotenv
APP_NAME="Toko Online"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:3000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=toko_online
DB_USERNAME=toko
DB_PASSWORD="ganti-password-database-lokal"

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
DB_QUEUE_RETRY_AFTER=180

MAIL_MAILER=log
SHIPPING_FLAT_COST=15000

DEMO_ADMIN_PASSWORD="ganti-password-admin-minimal-12-karakter"
DEMO_CUSTOMER_PASSWORD="ganti-password-pelanggan-minimal-12-karakter"
```

File `.env.example` menyediakan `DB_HOST=mysql` untuk Docker. Saat mengikuti instalasi langsung di komputer lokal, ubah nilainya menjadi `127.0.0.1`. Sesuaikan `DB_PORT` jika MySQL Anda memakai port lain. `DB_ROOT_PASSWORD`, `DB_FORWARD_PORT`, dan `APP_PORT` pada contoh environment digunakan oleh Docker Compose. Port server PHP pada panduan ini diatur melalui opsi `--port=3000`.

Isi password demo pilihan Anda sebelum seeding jika ingin memakai akun contoh. `APP_KEY` akan diisi otomatis pada langkah berikutnya. Pada instalasi yang sudah mempunyai key, pertahankan key tersebut.

### Langkah 5 — Pasang dependency PHP dan buat application key

```bash
composer install
composer check-platform-reqs
php artisan key:generate
```

Composer memasang paket sesuai `composer.lock`. `check-platform-reqs` memeriksa kecocokan PHP dan extension. Jalankan `key:generate` untuk instalasi pertama.

### Langkah 6 — Jalankan migration, seeder, dan storage link

```bash
php artisan migrate --seed
php artisan storage:link
```

Migration membuat tabel pada database `toko_online`. Seeder mengisi wilayah, kategori, tiga produk contoh, dan akun demo apabila variabel password demo telah diisi. Seeder akun dan produk menggunakan `firstOrCreate`, sehingga menjalankannya kembali mempertahankan data yang sudah ada. Mengubah password demo di `.env` setelah akun dibuat tidak mengganti password akun tersebut. Gunakan fitur reset password untuk akun yang sudah tersedia.

Data wilayah berasal dari dataset historis repository referensi, berisi 34 provinsi, 501 kota/kabupaten, dan 6.994 kecamatan. Perbarui dataset sesuai wilayah operasional toko dan pertahankan relasi ID ketika sudah ada pesanan.

`storage:link` menghubungkan `public/storage` ke penyimpanan foto produk. Pada Windows, jika pembuatan symbolic link ditolak, aktifkan Developer Mode atau jalankan terminal dengan izin yang mendukung pembuatan symbolic link, lalu ulangi perintah.

### Langkah 7 — Pasang dan build asset frontend

```bash
npm ci
npm run build
```

`npm ci` mengikuti versi paket dalam `package-lock.json`. Build menghasilkan CSS dan JavaScript pada `public/build`.

### Langkah 8 — Jalankan aplikasi dan worker

Pada terminal pertama, jalankan server aplikasi.

```bash
php artisan serve --host=127.0.0.1 --port=3000
```

Buka `http://127.0.0.1:3000` di browser komputer Anda. Biarkan terminal server tetap berjalan.

Pada terminal kedua, masuk ke direktori proyek yang sama, lalu jalankan worker.

```bash
php artisan queue:work --sleep=3 --tries=3 --timeout=120
```

Worker memproses impor Excel dan email pengiriman. Pada Windows native, dukungan timeout worker berbasis sinyal tersedia melalui PHP di WSL2 dengan extension `pcntl`. Batas `retry_after` database pada contoh environment adalah 180 detik.

Akun demo admin menggunakan email `admin@example.com`. Akun demo pelanggan menggunakan `customer@example.com`. Password mengikuti `DEMO_ADMIN_PASSWORD` dan `DEMO_CUSTOMER_PASSWORD` yang Anda isi sebelum seeding. Akun demo pelanggan sudah terverifikasi. Seeder akun demo berjalan pada environment `local` dan `testing`.

Untuk membuat akun admin tambahan, jalankan perintah berikut pada terminal lain dan masukkan password minimal 12 karakter ketika diminta.

```bash
php artisan app:create-admin admin@toko-anda.com --name="Admin Toko"
```

Perintah menolak email admin yang sudah terdaftar. Akun admin memiliki akses pengelolaan toko. Pendaftaran publik membuat akun pelanggan.

### Halaman yang dapat dibuka

Gunakan alamat dasar `http://127.0.0.1:3000` diikuti route pada tabel berikut.

| Route | Kegunaan |
| --- | --- |
| `/` dan `/product` | Katalog |
| `/cart` dan `/checkout` | Keranjang dan checkout |
| `/member/register` | Registrasi pelanggan |
| `/member/login` | Login pelanggan |
| `/member/dashboard` | Riwayat pesanan pelanggan |
| `/member/setting` | Profil pelanggan |
| `/member/afiliasi` | Komisi afiliasi |
| `/login` | Login administrator |
| `/administrator/home` | Dashboard admin |
| `/administrator/category` | Kategori |
| `/administrator/product` | Produk |
| `/administrator/product/bulk` | Impor produk |
| `/administrator/orders` | Pengelolaan pesanan |
| `/administrator/reports/order` | Laporan pesanan |
| `/administrator/reports/return` | Laporan retur |
| `/up` | Health endpoint Laravel |

## 5. Menjalankan kembali dan workflow harian

Setiap mulai bekerja, pastikan MySQL aktif, buka direktori proyek, lalu jalankan server aplikasi dan worker pada terminal terpisah menggunakan perintah pada langkah 8.

Setelah mengubah Blade atau PHP, muat ulang halaman. Setelah mengubah JavaScript atau SCSS, jalankan `npm run build`. Untuk pembaruan asset otomatis selama pengembangan, jalankan Vite pada terminal ketiga.

```bash
npm run dev
```

Biarkan Vite berjalan selama mengedit frontend. Setelah menghentikan Vite, jalankan `npm run build` untuk menggunakan asset hasil build.

Setelah mengubah `.env`, bersihkan cache konfigurasi.

```bash
php artisan optimize:clear
```

Setelah mengubah kode job atau konfigurasi, hentikan worker dengan `Ctrl+C` lalu jalankan kembali `php artisan queue:work --sleep=3 --tries=3 --timeout=120`. Server aplikasi dan Vite juga dapat dihentikan dengan `Ctrl+C`. Data MySQL dan unggahan tetap tersimpan pada komputer.

Jika mengambil perubahan proyek yang memperbarui dependency atau migration, jalankan perintah berikut dari direktori proyek.

```bash
composer install
npm ci
php artisan migrate
npm run build
```

## 6. Mencoba transaksi dari awal sampai selesai

1. Masuk sebagai pelanggan demo atau daftar akun baru. Pada mode `MAIL_MAILER=log`, baca email verifikasi dalam `storage/logs/laravel.log` dan buka tautan yang tercantum. Tautan berlaku 24 jam.
2. Pilih produk, tambahkan ke keranjang, lalu perbarui jumlah jika perlu. Jumlah 0 menghapus item dan batas pembelian per produk adalah 100 unit.
3. Lanjutkan checkout, isi alamat, lalu pilih provinsi, kota, dan kecamatan. Pastikan JavaScript aktif agar pilihan wilayah dapat dimuat.
4. Buat pesanan. Server mengambil harga terbaru dari MySQL, menambahkan ongkir konfigurasi, dan menyimpan snapshot nama/harga/berat pada `order_details`.
5. Pada halaman invoice, unggah konfirmasi transfer dengan nominal yang sama dengan total pesanan. Hubungi pengelola untuk rekening tujuan pembayaran. Bukti berupa JPG, PNG, atau WebP maksimal 2 MB.
6. Masuk admin pada browser berbeda atau sesi privat. Buka detail pesanan, periksa bukti pembayaran, dan setujui.
7. Masukkan nomor resi. Worker memproses email pengiriman. Pelanggan dapat melihat resi dan mengunduh invoice PDF.
8. Pelanggan mengonfirmasi penerimaan. Jika ada masalah, pelanggan dapat mengirim alasan, foto, serta rekening refund melalui pengajuan retur. Admin menyetujui atau menolak permintaan tersebut.

Status pesanan tersimpan sebagai angka agar pembagian status tetap dekat dengan referensi.

| Nilai | Status | Pemicu |
| --- | --- | --- |
| 0 | Baru | Checkout berhasil |
| 1 | Menunggu verifikasi pembayaran | Pelanggan mengirim konfirmasi |
| 2 | Diproses | Admin menyetujui pembayaran |
| 3 | Dikirim | Admin memasukkan resi |
| 4 | Selesai | Pelanggan mengonfirmasi penerimaan |
| 5 | Diretur | Admin menyetujui retur |

Pengajuan retur memiliki status sendiri, yaitu 0 menunggu, 1 disetujui, dan 2 ditolak. Dana refund diproses pengelola melalui rekening yang diajukan pelanggan.

## 7. Impor Excel dan antrean

Buat file `.xlsx` dengan heading huruf kecil persis seperti tabel berikut. Satu baris mewakili satu produk.

| name | description | price | weight |
| --- | --- | --- | --- |
| Tas Kanvas Baru | Tas untuk kebutuhan harian | 125000 | 350 |
| Buku Catatan Baru | Buku catatan ukuran A5 | 35000 | 200 |

`price` adalah bilangan bulat rupiah tanpa pemisah ribuan. `weight` adalah bilangan bulat gram. Pilih kategori pada form impor admin, unggah file maksimal 5 MB, lalu jadwalkan impor. Produk hasil impor berstatus aktif. Nama produk yang sama dalam kategori impor yang sama memperbarui hasil impor sebelumnya, sehingga retry job dapat dijalankan kembali.

```bash
php artisan queue:failed
php artisan queue:retry ID_JOB_GAGAL
```

Lihat output pada terminal worker dan file `storage/logs/laravel.log` untuk memeriksa error validasi. Perbaiki file lalu unggah kembali jika isi file salah. File impor sukses dihapus dari storage privat. Job diberi tiga percobaan dengan timeout worker 120 detik, dan `retry_after` database 180 detik.

## 8. Integrasi eksternal dan afiliasi

### Email

Mode lokal memakai `MAIL_MAILER=log`. Untuk pengiriman nyata, atur SMTP melalui `MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, dan `MAIL_FROM_ADDRESS` sesuai penyedia. Email registrasi dikirim saat permintaan diproses dan email pengiriman pesanan diproses antrean.

### Ongkir

Ongkir siap dipakai dengan `SHIPPING_FLAT_COST`. Integrasi ongkir pada referensi menggunakan layanan pihak ketiga lama. Untuk tarif kurir langsung, tambahkan adapter penyedia yang dipilih pada service checkout dan gunakan tarif tervalidasi dari server. Harga ongkir saat ini dihitung flat untuk seluruh alamat.

### Marketplace

Adapter marketplace menggunakan HTTP API yang ditentukan pengelola melalui `MARKETPLACE_URL` dan `MARKETPLACE_TOKEN`. Permintaan berupa GET dengan query `username` dan header Bearer token. Endpoint harus mengembalikan JSON dengan kontrak berikut.

```json
{
  "data": [
    {"name": "Tas API", "description": "Deskripsi produk", "price": 125000, "weight": 350}
  ]
}
```

Sesuaikan adapter di `app/Jobs/MarketplaceJob.php` jika penyedia memakai kontrak berbeda. Endpoint tujuan berasal dari konfigurasi server. Maksimal 1.000 produk diproses per respons. Pengujian adapter menggunakan HTTP fake. Pengiriman email SMTP nyata dan API marketplace nyata memerlukan kredensial serta pengujian dengan penyedia yang Anda pilih.

### Afiliasi

Pelanggan login menyalin tautan dari halaman detail produk. Pengunjung yang membuka tautan tersebut memiliki referral tersimpan dalam session. Checkout berikutnya mengaitkan pesanan dengan pemberi referensi. Referral ke akun sendiri diabaikan. Komisi tampil setelah pesanan selesai. Kolom `ref_status` menyimpan status pencairan dan pengelola dapat memperbaruinya setelah transfer manual. Pesanan dengan retur disetujui keluar dari daftar komisi selesai.

## 9. Struktur direktori

```text
app/
├── Console/Commands/CreateAdmin.php
├── Http/
│   ├── Controllers/Auth/          Login admin dan reset password
│   ├── Controllers/Ecommerce/    Katalog, pelanggan, keranjang, pesanan
│   ├── Controllers/              Kategori, produk, admin pesanan, laporan
│   ├── Middleware/CustomerAuthenticate.php
│   └── View/CategoryComposer.php
├── Imports/ProductImport.php
├── Jobs/                         ProductJob dan MarketplaceJob
├── Mail/                         Email registrasi dan pengiriman
├── Models/                       Model Eloquent dan relasi
└── Services/                     Cart dan Checkout
bootstrap/app.php                 Routing dan middleware Laravel 13
config/auth.php                   Guard web dan customer
config/shop.php                   Ongkir serta password demo lokal
config/services.php               Konfigurasi integrasi API
resources/views/                  Blade toko, admin, email, dan PDF
resources/js/components/          RegionPicker.vue
resources/sass/app.scss           Bootstrap dan gaya aplikasi
routes/web.php                    Route aplikasi dan lookup wilayah
database/migrations/              Struktur MySQL beserta foreign key
database/seeders/                 Data awal dan SQL wilayah referensi
tests/Feature/EcommerceTest.php    Pengujian alur aplikasi
docker/php/Dockerfile             PHP, Composer, dan extension
compose.yaml                      App, worker, MySQL, dan MySQL pengujian
```

Pembagian `Ecommerce`, `Imports`, `Jobs`, `Mail`, serta nama model mengikuti referensi. Laravel 13 menggunakan `app/Models`, `database/seeders`, anonymous migration, dan registrasi middleware di `bootstrap/app.php`. File Laravel 6 seperti `app/Http/Kernel.php`, `app/Console/Kernel.php`, `server.php`, dan `webpack.mix.js` telah digantikan oleh mekanisme Laravel 13 dan Vite. Tampilan Blade dibuat kembali dengan Bootstrap 5.

Relasi utamanya adalah kategori mempunyai produk, pelanggan mempunyai pesanan, pesanan mempunyai detail dan satu pembayaran serta satu retur. Alamat mengarah ke kecamatan, kota, dan provinsi. `users` menyimpan admin dan `customers` menyimpan pelanggan. Foreign key melindungi data transaksi saat kategori atau produk dihapus.

Untuk memahami alur kode, mulai dari `routes/web.php`, lanjut ke controller terkait, lalu service/model, dan terakhir view. Contohnya POST `/checkout` memanggil `Ecommerce/CartController::processCheckout`, lalu `Services/Checkout::create`, menyimpan `orders` dan `order_details`, kemudian mengalihkan ke halaman invoice.

## 10. Pengujian di komputer lokal

Suite fitur menggunakan database MySQL khusus bernama `toko_online_testing`. Test menjalankan migration dan membersihkan tabel melalui `RefreshDatabase`, sehingga gunakan database pengujian yang terpisah dari `toko_online`.

### Buat database pengujian

Masuk sebagai administrator MySQL lalu jalankan SQL berikut. Contoh ini memberikan akses database pengujian kepada akun `toko` yang dibuat pada langkah instalasi lokal.

```sql
CREATE DATABASE toko_online_testing
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

GRANT ALL PRIVILEGES ON toko_online_testing.* TO 'toko'@'127.0.0.1';
```

### Sesuaikan konfigurasi PHPUnit lokal

`phpunit.xml` bawaan menggunakan host `mysql-test` untuk Docker dan memaksa nama database `toko_online_testing`. Buat salinan konfigurasi di direktori utama proyek agar dapat menyesuaikan host untuk MySQL lokal.

Windows PowerShell menggunakan perintah berikut.

```powershell
Copy-Item phpunit.xml phpunit.local.xml
```

Linux, macOS, WSL2, atau Git Bash menggunakan perintah berikut.

```bash
cp phpunit.xml phpunit.local.xml
```

Pada `phpunit.local.xml`, ganti nilai `DB_HOST` menjadi `127.0.0.1`. Pertahankan nama database pengujian dan atribut `force="true"`.

```xml
<env name="DB_CONNECTION" value="mysql" force="true"/>
<env name="DB_HOST" value="127.0.0.1" force="true"/>
<env name="DB_DATABASE" value="toko_online_testing" force="true"/>
```

Port, username, dan password mengikuti `.env` lokal. Pastikan akun tersebut memiliki akses ke database pengujian. Simpan salinan konfigurasi ini di direktori utama proyek agar path autoload dan direktori test tetap sesuai.

### Jalankan pemeriksaan

```bash
php artisan config:clear
php artisan test --configuration=phpunit.local.xml tests/Feature
php vendor/bin/pint --test
npm run build
```

Suite fitur menguji halaman publik/admin, pemisahan guard, registrasi/verifikasi/reset password, validasi keranjang, perhitungan checkout, kepemilikan pesanan, PDF nyata, pembayaran/pengiriman/retur, CRUD katalog, impor XLSX melalui job, adapter marketplace, profil, referral, dan API wilayah.

## 11. Pilihan instalasi lokal dengan Docker

Bagian ini dapat digunakan jika ingin menjalankan PHP, Composer, dan MySQL melalui container di komputer lokal. Pasang Docker Engine/Docker Desktop dengan Compose v2, Git, serta Node.js 24 LTS dan npm. Pada Windows, aktifkan integrasi WSL2 pada Docker Desktop dan jalankan perintah dari terminal WSL2.

Siapkan checkout proyek dan `.env` seperti langkah 1 dan 2. Untuk jalur Docker, sesuaikan nilai berikut pada `.env`.

```dotenv
APP_URL=http://localhost:3000
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=toko_online
DB_USERNAME=toko
DB_PASSWORD="ganti-password-database-lokal"
DB_ROOT_PASSWORD="ganti-password-root-lokal"
DB_FORWARD_PORT=3307
APP_PORT=3000
```

Isi variabel password demo jika ingin memakai akun contoh. Pada Linux dengan UID/GID selain 1000, tambahkan `LOCAL_UID` dan `LOCAL_GID` ke `.env` sesuai hasil `id -u` dan `id -g` agar file hasil container dapat diakses oleh pengguna lokal.

Jalankan perintah berikut dari direktori proyek untuk instalasi pertama.

```bash
docker compose build app
docker compose up -d mysql
docker compose run --rm app composer install --no-interaction --prefer-dist
docker compose run --rm app php artisan key:generate
docker compose run --rm app php artisan migrate --seed
docker compose run --rm app php artisan storage:link
npm ci
npm run build
docker compose up -d app queue
```

Buka `http://localhost:3000` di browser. Compose menunggu health check MySQL sebelum menjalankan perintah PHP. Dari container, database diakses melalui `mysql:3306`. Dari DBeaver/MySQL Workbench pada komputer, gunakan `127.0.0.1:3307` beserta akun database pada `.env`.

Untuk pemakaian berikutnya, gunakan perintah berikut.

```bash
docker compose up -d mysql app queue
docker compose ps
docker compose logs -f app queue
```

Perintah Artisan untuk jalur Docker dijalankan melalui `docker compose exec app php artisan ...`. Untuk memulai ulang worker, gunakan `docker compose restart queue`. Hentikan layanan dengan `docker compose down`. Data database tersimpan pada volume `mysql-data`, sedangkan unggahan berada di `storage/app`.

Mengubah password pada `.env` setelah volume MySQL terinisialisasi memerlukan perubahan akun MySQL yang sesuai. Pertahankan `APP_KEY` yang sudah digunakan saat menjalankan kembali instalasi yang memiliki data terenkripsi.

Pengujian pada jalur Docker menggunakan service database pengujian terpisah.

```bash
docker compose --profile testing up -d --wait mysql-test
docker compose exec app php artisan test tests/Feature
```

## 12. Kendala instalasi lokal

| Gejala | Langkah pemeriksaan |
| --- | --- |
| `php`, `composer`, `mysql`, atau `npm` tidak dikenali | Periksa instalasi dan `PATH`, lalu buka kembali terminal |
| Composer melaporkan versi PHP tidak cocok | Jalankan `php -v` dan pastikan PHP CLI menggunakan versi 8.5 |
| Extension PHP belum tersedia | Periksa `php --ini`, `php -m`, dan hasil `composer check-platform-reqs` |
| `could not find driver` | Aktifkan extension `pdo_mysql` pada PHP CLI |
| `getaddrinfo for mysql failed` | Pada instalasi langsung, ubah `DB_HOST` menjadi `127.0.0.1` lalu jalankan `php artisan config:clear` |
| `Connection refused` ke MySQL | Pastikan service MySQL aktif dan `DB_HOST` serta `DB_PORT` sesuai instalasi lokal |
| `Access denied` MySQL | Cocokkan username, password, host akun, dan izin database dengan `.env` |
| `Unknown database` | Buat database sesuai `DB_DATABASE`, lalu jalankan migration |
| `No application encryption key` | Jalankan `php artisan key:generate` pada instalasi pertama |
| Port aplikasi 3000 sudah dipakai | Gunakan `php artisan serve --host=127.0.0.1 --port=3001` dan sesuaikan `APP_URL` |
| `Vite manifest not found` | Jalankan `npm ci` lalu `npm run build` |
| Asset mengarah ke Vite yang sudah berhenti | Periksa proses Vite; jika `public/hot` tertinggal setelah proses berhenti, hapus file tersebut lalu jalankan `npm run build` |
| Foto produk 404 | Jalankan `php artisan storage:link` dan periksa file `storage/app/public/products` |
| Symbolic link ditolak pada Windows | Periksa Developer Mode atau izin pembuatan symbolic link pada terminal |
| Impor/email pengiriman tertunda | Pastikan terminal worker masih berjalan dan periksa `php artisan queue:failed` |
| Email verifikasi belum terlihat | Dengan `MAIL_MAILER=log`, baca tautan verifikasi pada `storage/logs/laravel.log` |
| Login pelanggan gagal | Periksa password dan verifikasi email. Akun demo aktif setelah seeding dengan password demo terisi |
| HTTP 419 | Muat ulang form dan gunakan host yang sama dengan `APP_URL`, misalnya `127.0.0.1` selama instalasi langsung |
| HTTP 429 | Tunggu batas rate limit berakhir lalu ulangi permintaan |
| Permission storage | Pastikan pengguna yang menjalankan PHP dapat menulis ke `storage` dan `bootstrap/cache` |
| Test mencoba terhubung ke `mysql-test` | Gunakan salinan `phpunit.local.xml` dengan host lokal dan opsi `--configuration` pada bagian 10 |

Log aplikasi tersedia di `storage/logs/laravel.log`. Log dapat berisi tautan verifikasi atau reset pada mode email lokal, sehingga perlakukan akses log sebagai akses data aplikasi.
