# MANUSACARE

[English](#manusacare) | [Bahasa Indonesia](#manusacare--dokumentasi-bahasa-indonesia)

**Building a Better School Together**

MANUSACARE is a web-based school facility reporting and maintenance workflow application. It helps school community members submit facility reports, lets administrators review and assign verified reports, and gives assigned officers a place to record repair progress and completion evidence.

> This documentation is based on the source code available in the GitHub repository. Deployment behavior may vary with local configuration.

## Table of Contents

- [About the Project](#about-the-project)
- [Features](#features)
- [Application Workflow](#application-workflow)
- [Technology Stack](#technology-stack)
- [Requirements](#requirements)
- [Installation](#installation)
- [Environment Configuration](#environment-configuration)
- [Database Setup](#database-setup)
- [Running the Application](#running-the-application)
- [Usage Guide](#usage-guide)
- [Project Structure](#project-structure)
- [Testing and Development](#testing-and-development)
- [Security and Privacy](#security-and-privacy)
- [Troubleshooting](#troubleshooting)
- [Contributing](#contributing)
- [License](#license)
- [Acknowledgements](#acknowledgements)

## About the Project

School facility issues can be difficult to track when reports, assignments, and repair updates are scattered across informal channels. MANUSACARE provides a single workflow for recording issues and following their handling process.

The application has three role-based areas:

- **Reporter (Pelapor):** registers, submits facility reports, attaches supporting media, and follows report updates.
- **Officer (Petugas):** views reports assigned to them and records progress, including completion evidence.
- **Administrator (Admin):** reviews reports, verifies or rejects submissions, assigns active officers, manages users and categories, and monitors report activity.

The public-facing pages include Home, About, FAQ, and Contact.

## Features

The following capabilities are represented in the inspected routes, controllers, models, and views.

### Reporter

- Public account registration using an identity type and identity number.
- Optional email, phone number, and class or position fields.
- Automatic sign-in after successful registration.
- Create and view personal facility reports.
- Select a report category, urgency, and facility location.
- Add a description, chronology, discovery date, and additional notes.
- Attach up to five photos and two videos to a report, subject to file validation.
- View report status, assigned officer information, and progress history.

### Officer

- Role-protected officer dashboard.
- View reports assigned to the signed-in officer.
- Record progress notes.
- Update a report from In Progress to Completed.
- Attach after-repair photos or videos; the completion flow requires at least one item of completion evidence.

### Administrator

- Separate administrator login and protected dashboard.
- View report summaries and recent reports.
- Browse and search reports, with status filtering.
- Verify or reject submitted reports.
- Assign verified reports to active officers.
- View officer workload recommendations. Recommendations are advisory and do not block an assignment.
- Update repair-stage information.
- Manage user accounts and assign reporter/officer roles.
- Manage report categories.
- Delete reports with an explicit confirmation step.

### Public pages

- Home
- About
- FAQ
- Contact

**Scope note:** This list describes functionality found in the inspected source code. It does not claim that every workflow has been independently tested in every deployment environment.

## Application Workflow

1. A reporter creates an account and signs in.
2. The reporter submits a facility report with its location, description, urgency, and optional media.
3. The report enters the submitted state (Dikirim).
4. An administrator reviews the report and either rejects it or verifies it.
5. A verified report waits for an administrator to assign an active officer.
6. Once assigned, the report moves to In Progress (Diproses).
7. The assigned officer records progress updates and, when the work is complete, submits completion evidence.
8. The reporter can review the report's status and update history.

The main report statuses used by the application are:

| Status | Meaning |
| --- | --- |
| dikirim | Submitted; awaiting administrator review or assignment |
| diproses | Assigned and being handled |
| selesai | Completed |
| ditolak | Rejected |

## Technology Stack

| Area | Technology |
| --- | --- |
| Backend | PHP 8.3+ |
| Framework | Laravel 13 |
| Database | MySQL (default in .env.example) or SQLite (supported by application configuration and test setup) |
| Frontend | Blade templates, CSS, and JavaScript |
| Asset tooling | Vite 8, Laravel Vite Plugin, Tailwind CSS 4 |
| UI and motion dependencies | GSAP, Motion, Lenis |
| Testing | PHPUnit 12 through Laravel's test runner |
| Local development | Composer, Node.js/npm; Laragon is suitable on Windows |

Versions are taken from the dependency manifests where specified. PHP is constrained to ^8.3, Laravel to ^13.0, and PHPUnit to ^12.0.

## Requirements

Install the following before setting up the project:

- PHP 8.3 or later, with the PHP extensions required by Laravel and the selected database driver.
- Composer.
- MySQL or SQLite with the corresponding PHP PDO extension.
- Node.js and npm for installing and compiling frontend assets.
- Git, if cloning the repository.
- A web browser.

For Windows development, Laragon can provide PHP, MySQL, and a local terminal environment. Ensure the PHP version selected by Laragon is the same PHP executable used in the terminal.

## Installation

### Windows with Laragon

The commands below use PowerShell syntax and assume the project folder is C:\laragon\www\manusacare. Adjust the path if your Laragon installation uses a different directory.

1. Start Laragon and make sure its web server and database service are available.
2. Clone the repository or place the project source in the Laragon www directory:

       cd C:\laragon\www
       git clone https://github.com/fathinfaishalrois-pixel/manusacare.git
       cd manusacare

   If you downloaded the source as an archive, extract it and enter the directory containing the artisan file.

3. Install PHP dependencies:

       composer install

4. Create the local environment file and application key:

       Copy-Item .env.example .env
       php artisan key:generate

5. Configure the database using the instructions in Database Setup.
6. Install JavaScript dependencies and compile frontend assets:

       npm install
       npm run build

7. Run database migrations and seed the initial roles, permissions, administrator account, and categories:

       php artisan migrate --seed

8. Clear cached Laravel configuration if you changed environment settings:

       php artisan optimize:clear

### Linux and macOS

1. Install PHP 8.3+, Composer, Node.js/npm, and either MySQL or SQLite.
2. Clone the repository:

       git clone https://github.com/fathinfaishalrois-pixel/manusacare.git
       cd manusacare

3. Install dependencies and configure the environment:

       composer install
       cp .env.example .env
       php artisan key:generate

4. Configure the database as described below.
5. Install and build frontend assets:

       npm install
       npm run build

6. Initialize the database:

       php artisan migrate --seed
       php artisan optimize:clear

## Environment Configuration

The repository's .env.example uses MySQL by default and includes these important settings:

| Variable | Purpose |
| --- | --- |
| APP_NAME | Application name |
| APP_ENV | Environment, such as local or production |
| APP_KEY | Laravel encryption key; generate it with Artisan |
| APP_DEBUG | Enables detailed debug output; disable in production |
| APP_URL | Base URL of the application |
| DB_CONNECTION | Database driver, such as mysql or sqlite |
| DB_HOST, DB_PORT | MySQL host and port |
| DB_DATABASE | Database name for MySQL or file path for SQLite |
| DB_USERNAME, DB_PASSWORD | MySQL credentials |
| SESSION_DRIVER | Session storage driver |
| CACHE_STORE | Cache storage driver |
| QUEUE_CONNECTION | Queue connection |
| FILESYSTEM_DISK | Default filesystem disk |
| MAIL_MAILER | Mail transport |

Never commit the real .env file. Keep production credentials and application keys out of source control.

## Database Setup

### MySQL (default configuration)

1. Start MySQL through Laragon or your local MySQL service.
2. Create a database:

       CREATE DATABASE manusacare
         CHARACTER SET utf8mb4
         COLLATE utf8mb4_unicode_ci;

3. Set the MySQL values in .env:

       DB_CONNECTION=mysql
       DB_HOST=127.0.0.1
       DB_PORT=3306
       DB_DATABASE=manusacare
       DB_USERNAME=root
       DB_PASSWORD=

   Use the username and password configured for your own MySQL installation. The values above reflect the local defaults shown in the repository's environment template; they are not a production credential recommendation.

### SQLite (alternative)

The application configuration and PHPUnit setup include SQLite support. To use a local SQLite database:

1. Create the database directory if it does not exist.
2. Create an empty database file.

   **PowerShell**

       New-Item -ItemType Directory -Force database
       if (-not (Test-Path database\database.sqlite)) { New-Item -ItemType File database\database.sqlite }

   **Linux/macOS**

       mkdir -p database
       touch database/database.sqlite

3. Set .env to the absolute path of that file. For example, on Windows:

       DB_CONNECTION=sqlite
       DB_DATABASE=C:/laragon/www/manusacare/database/database.sqlite

   On Linux/macOS, use the corresponding absolute path on your machine.

4. Clear cached configuration and run migrations:

       php artisan optimize:clear
       php artisan migrate --seed

### Migration and seed commands

- Apply pending migrations: php artisan migrate
- Seed initial data: php artisan db:seed
- Apply migrations and seed in one step: php artisan migrate --seed
- Inspect migration status: php artisan migrate:status

**Data safety:** php artisan migrate:fresh drops all tables before rebuilding them. Do not use it on a database containing data you need to keep. Back up your database before running destructive database operations.

The database seeder creates initial role and permission records, an administrator account, and starter report categories. Treat seeded credentials as development-only and change them before using a non-local deployment.

## Running the Application

For local development, open two terminals from the project root.

**Terminal 1 — Laravel:**

    php artisan serve

The default local address is http://127.0.0.1:8000.

**Terminal 2 — Vite development server (optional while editing frontend assets):**

    npm run dev

For a built frontend, run npm run build and serve the Laravel application normally.

## Usage Guide

### Reporter

1. Open the registration page at /daftar.
2. Register with your name, identity type, identity number, and password. Email and phone are optional in the registration form.
3. Sign in and open the reporter dashboard.
4. Create a report and provide the issue details and facility location.
5. Attach supported photos or videos if available.
6. Open the report to follow its status and progress history.

### Officer

1. Sign in with an account that has the officer role.
2. Open the officer dashboard at /petugas/dashboard.
3. Select a report assigned to your account.
4. Add a progress note and update the status.
5. When completing a report, attach at least one after-repair photo or video as evidence.

### Administrator

1. Open the administrator login page at /admin/login.
2. Open the administrator dashboard at /admin/dashboard.
3. Review submitted reports and open a report to inspect its details.
4. Verify or reject the report.
5. Assign a verified report to an active officer.
6. Monitor report progress, manage users, and maintain report categories.

Access to each role's routes is protected by authentication and role middleware.

## Project Structure

Important directories and files include:

    manusacare/
    ├── app/
    │   ├── Enums/              # Domain enums, including report status
    │   ├── Http/Controllers/   # Authentication and role-specific controllers
    │   ├── Models/             # Eloquent models and relationships
    │   ├── Services/           # Report workflow and officer recommendations
    │   └── Support/            # Shared input and domain support utilities
    ├── bootstrap/              # Laravel application bootstrap
    ├── config/                 # Framework and application configuration
    ├── database/
    │   ├── factories/          # Model factories
    │   ├── migrations/         # Database schema migrations
    │   └── seeders/            # Initial roles, permissions, admin, and categories
    ├── public/                 # Public entry point and built assets
    ├── resources/
    │   ├── css/                # Stylesheets
    │   ├── js/                 # Frontend JavaScript
    │   └── views/              # Blade templates
    ├── routes/
    │   ├── console.php         # Console routes
    │   └── web.php             # Public and authenticated web routes
    ├── storage/                # Logs, cache, and uploaded local files
    ├── tests/
    │   ├── Feature/            # Feature tests
    │   └── Unit/               # Unit tests
    ├── artisan                 # Laravel command-line entry point
    ├── composer.json           # PHP dependencies and Composer scripts
    ├── package.json            # JavaScript dependencies and npm scripts
    ├── phpunit.xml             # PHPUnit configuration
    └── vite.config.js          # Vite and Laravel asset configuration

## Testing and Development

Run the automated test suite with:

    php artisan test

Or use the Composer test script:

    composer test

The Composer test script clears Laravel configuration before running the test suite. PHPUnit is configured to use an in-memory SQLite database, array cache/session drivers, and synchronous queues for tests.

Useful development commands:

| Command | Purpose |
| --- | --- |
| php artisan route:list | Inspect registered routes |
| php artisan migrate:status | Check migration status |
| php artisan optimize:clear | Clear cached Laravel bootstrap/configuration data |
| npm run dev | Run Vite in development mode |
| npm run build | Build frontend assets |
| ./vendor/bin/pint | Apply Laravel Pint formatting |

Run commands from the directory that contains the artisan file.

## Security and Privacy

- Keep .env, application keys, database credentials, and private deployment settings out of Git.
- Set APP_DEBUG=false in production.
- Use HTTPS and strong, unique credentials in deployed environments.
- Keep PHP, Composer packages, Node packages, and the database server updated.
- Use least-privilege database credentials instead of development defaults.
- Restrict access to administrator and officer accounts.
- Report uploads are validated by allowed file types and size limits in the report workflow.
- Store uploaded report media using the configured private/local storage disk and avoid exposing storage paths directly.
- Back up the database and uploaded media regularly, and test restoration procedures.

## Troubleshooting

### php artisan says it cannot open the input file

The terminal is not in the Laravel project root. Change directory to the folder containing artisan:

    cd C:\laragon\www\manusacare

### SQLite database file does not exist

Check the exact DB_DATABASE path in .env. Create the SQLite file if it is missing, make sure the path points to the active project directory, and run:

    php artisan optimize:clear
    php artisan migrate

Do not create a second database file in a different project folder by accident.

### Database connection or missing-table errors

- Confirm that the selected database service is running.
- Verify DB_CONNECTION and the remaining database values in .env.
- Run php artisan optimize:clear after changing environment values.
- Run php artisan migrate:status and apply pending migrations with php artisan migrate.

### Frontend assets are missing or outdated

Install dependencies and rebuild the assets:

    npm install
    npm run build

During active frontend development, use npm run dev.

### Composer reports a PHP version or extension mismatch

Check which PHP executable is active in the terminal:

    php -v
    php --ini
    composer check-platform-reqs

In Laragon, select a PHP version compatible with the project's PHP 8.3+ requirement and enable the extensions required by Laravel and the configured database driver.

### Changes to .env do not take effect

Clear cached configuration:

    php artisan optimize:clear

### Registration or report submission fails

Check the validation message shown by the application, verify that required fields are complete, and confirm that database migrations are current. For media uploads, check the accepted formats and per-file size limits described in the form and controller validation.

## Contributing

Contributions are welcome. Before submitting a change:

1. Open an issue describing the bug or proposed improvement.
2. Create a focused branch for the change.
3. Keep changes scoped and avoid committing local configuration or user data.
4. Run the relevant automated tests.
5. Build frontend assets if you changed CSS or JavaScript.
6. Submit a pull request with a clear summary and testing notes.

Please do not include real user reports, personal information, uploaded evidence, .env files, or credentials in issues and pull requests.

## License

The composer.json metadata declares the project as **MIT** licensed. A separate LICENSE file was not present in the inspected repository at the time this README was prepared. Confirm the intended license text with the project owner before redistributing the project.

## Acknowledgements

MANUSACARE is built on the Laravel ecosystem and uses the packages declared in composer.json and package.json, including Laravel, Vite, Tailwind CSS, GSAP, Motion, and Lenis.

---

# MANUSACARE — Dokumentasi Bahasa Indonesia

**Membangun Sekolah yang Lebih Baik Bersama**

Bagian ini merupakan terjemahan Bahasa Indonesia dari dokumentasi di atas. MANUSACARE adalah aplikasi web untuk pelaporan fasilitas sekolah dan alur pemeliharaan/perbaikan. Anggota komunitas sekolah dapat mengirim laporan, admin meninjau dan menugaskan laporan yang terverifikasi, lalu petugas mencatat progres serta bukti penyelesaian.

> Dokumentasi ini disusun berdasarkan kode sumber yang tersedia di repositori GitHub. Perilaku saat deployment dapat berbeda bergantung pada konfigurasi lokal.

## Daftar Isi

- [Tentang Proyek](#tentang-proyek)
- [Fitur](#fitur)
- [Alur Aplikasi](#alur-aplikasi)
- [Teknologi](#teknologi)
- [Persyaratan](#persyaratan)
- [Instalasi](#instalasi)
- [Konfigurasi Environment](#konfigurasi-environment)
- [Pengaturan Database](#pengaturan-database)
- [Menjalankan Aplikasi](#menjalankan-aplikasi)
- [Panduan Penggunaan](#panduan-penggunaan)
- [Struktur Proyek](#struktur-proyek)
- [Pengujian dan Pengembangan](#pengujian-dan-pengembangan)
- [Keamanan dan Privasi](#keamanan-dan-privasi)
- [Pemecahan Masalah](#pemecahan-masalah)
- [Kontribusi](#kontribusi)
- [Lisensi](#lisensi)

## Tentang Proyek

Masalah fasilitas sekolah dapat sulit dipantau ketika laporan, penugasan, dan pembaruan perbaikan tersebar di berbagai saluran informal. MANUSACARE menyediakan satu alur kerja untuk mencatat masalah dan memantau penanganannya.

Aplikasi memiliki tiga area berdasarkan peran:

- **Pelapor (Reporter):** mendaftar, mengirim laporan fasilitas, melampirkan media pendukung, dan memantau pembaruan laporan.
- **Petugas (Officer):** melihat laporan yang ditugaskan kepadanya serta mencatat progres dan bukti penyelesaian.
- **Admin (Administrator):** meninjau laporan, memverifikasi atau menolak pengajuan, menugaskan petugas aktif, mengelola pengguna dan kategori, serta memantau aktivitas laporan.

Halaman publik mencakup Beranda, Tentang, FAQ, dan Kontak.

## Fitur

Fitur berikut tercermin dalam routes, controllers, models, dan views yang diperiksa.

### Pelapor

- Pendaftaran akun publik menggunakan jenis identitas dan nomor identitas.
- Email, nomor telepon, serta kelas atau jabatan bersifat opsional.
- Login otomatis setelah pendaftaran berhasil.
- Membuat dan melihat laporan fasilitas milik sendiri.
- Memilih kategori laporan, tingkat urgensi, dan lokasi fasilitas.
- Menambahkan deskripsi, kronologi, tanggal ditemukan, dan catatan tambahan.
- Melampirkan hingga lima foto dan dua video pada laporan, mengikuti validasi file.
- Melihat status laporan, informasi petugas yang ditugaskan, dan riwayat progres.

### Petugas

- Dashboard petugas yang dilindungi berdasarkan role.
- Melihat laporan yang ditugaskan kepada akun petugas yang sedang login.
- Mencatat catatan progres.
- Mengubah status laporan dari Diproses menjadi Selesai.
- Melampirkan foto atau video setelah perbaikan; proses penyelesaian mewajibkan setidaknya satu bukti.

### Admin

- Halaman login admin terpisah dan dashboard yang dilindungi.
- Melihat ringkasan laporan dan laporan terbaru.
- Menelusuri dan mencari laporan, termasuk filter status.
- Memverifikasi atau menolak laporan yang dikirim.
- Menugaskan laporan terverifikasi kepada petugas aktif.
- Melihat rekomendasi beban kerja petugas. Rekomendasi hanya sebagai pertimbangan dan tidak menghalangi penugasan.
- Memperbarui informasi tahap perbaikan.
- Mengelola akun pengguna dan menetapkan role pelapor/petugas.
- Mengelola kategori laporan.
- Menghapus laporan melalui langkah konfirmasi.

### Halaman Publik

- Beranda
- Tentang
- FAQ
- Kontak

**Catatan cakupan:** Daftar ini menjelaskan fungsi yang ditemukan pada kode sumber yang diperiksa. Daftar ini bukan klaim bahwa seluruh alur telah diuji secara independen pada setiap lingkungan deployment.

## Alur Aplikasi

1. Pelapor membuat akun dan login.
2. Pelapor mengirim laporan fasilitas beserta lokasi, deskripsi, urgensi, dan media opsional.
3. Laporan masuk ke status Dikirim.
4. Admin meninjau laporan, lalu menolak atau memverifikasinya.
5. Laporan yang terverifikasi menunggu admin menugaskan petugas aktif.
6. Setelah ditugaskan, laporan masuk ke status Diproses.
7. Petugas yang ditugaskan mencatat pembaruan progres dan mengirim bukti penyelesaian ketika pekerjaan selesai.
8. Pelapor dapat melihat status dan riwayat pembaruan laporan.

Status utama yang digunakan aplikasi:

| Status | Arti |
| --- | --- |
| dikirim | Laporan dikirim; menunggu pemeriksaan atau penugasan admin |
| diproses | Laporan sudah ditugaskan dan sedang ditangani |
| selesai | Pekerjaan telah selesai |
| ditolak | Laporan ditolak |

## Teknologi

| Area | Teknologi |
| --- | --- |
| Backend | PHP 8.3+ |
| Framework | Laravel 13 |
| Database | MySQL (default pada .env.example) atau SQLite (didukung konfigurasi aplikasi dan pengujian) |
| Frontend | Blade templates, CSS, dan JavaScript |
| Asset tooling | Vite 8, Laravel Vite Plugin, Tailwind CSS 4 |
| UI dan animasi | GSAP, Motion, Lenis |
| Pengujian | PHPUnit 12 melalui Laravel test runner |
| Pengembangan lokal | Composer, Node.js/npm; Laragon dapat digunakan di Windows |

Versi mengikuti manifest dependensi jika dicantumkan. Persyaratan PHP adalah ^8.3, Laravel ^13.0, dan PHPUnit ^12.0.

## Persyaratan

Pasang kebutuhan berikut sebelum menyiapkan proyek:

- PHP 8.3 atau lebih baru, beserta ekstensi PHP yang diperlukan Laravel dan driver database pilihan.
- Composer.
- MySQL atau SQLite beserta ekstensi PHP PDO yang sesuai.
- Node.js dan npm untuk memasang serta membangun aset frontend.
- Git jika ingin melakukan clone repositori.
- Browser web.

Untuk pengembangan Windows, Laragon dapat menyediakan PHP, MySQL, dan terminal lokal. Pastikan versi PHP yang dipilih di Laragon sama dengan PHP yang digunakan terminal.

## Instalasi

### Windows dengan Laragon

Perintah berikut menggunakan sintaks PowerShell dan mengasumsikan folder proyek berada di C:\laragon\www\manusacare. Sesuaikan path jika instalasi Laragon menggunakan direktori lain.

1. Jalankan Laragon dan pastikan web server serta layanan database tersedia.
2. Clone repositori atau letakkan source proyek di direktori www Laragon:

       cd C:\laragon\www
       git clone https://github.com/fathinfaishalrois-pixel/manusacare.git
       cd manusacare

   Jika mengunduh source sebagai arsip, ekstrak lalu masuk ke direktori yang berisi file artisan.

3. Pasang dependensi PHP:

       composer install

4. Buat file environment lokal dan application key:

       Copy-Item .env.example .env
       php artisan key:generate

5. Konfigurasikan database mengikuti bagian Pengaturan Database.
6. Pasang dependensi JavaScript dan build aset frontend:

       npm install
       npm run build

7. Jalankan migrasi database dan seeder awal untuk role, permission, akun admin, serta kategori:

       php artisan migrate --seed

8. Bersihkan cache konfigurasi Laravel jika pengaturan environment diubah:

       php artisan optimize:clear

### Linux dan macOS

1. Pasang PHP 8.3+, Composer, Node.js/npm, serta MySQL atau SQLite.
2. Clone repositori:

       git clone https://github.com/fathinfaishalrois-pixel/manusacare.git
       cd manusacare

3. Pasang dependensi dan siapkan environment:

       composer install
       cp .env.example .env
       php artisan key:generate

4. Konfigurasikan database seperti dijelaskan di bawah.
5. Pasang dan build aset frontend:

       npm install
       npm run build

6. Inisialisasi database:

       php artisan migrate --seed
       php artisan optimize:clear

## Konfigurasi Environment

File .env.example pada repositori menggunakan MySQL sebagai konfigurasi default dan memuat pengaturan penting berikut:

| Variabel | Kegunaan |
| --- | --- |
| APP_NAME | Nama aplikasi |
| APP_ENV | Lingkungan aplikasi, misalnya local atau production |
| APP_KEY | Kunci enkripsi Laravel; buat dengan Artisan |
| APP_DEBUG | Mengaktifkan detail error; nonaktifkan di production |
| APP_URL | Alamat dasar aplikasi |
| DB_CONNECTION | Driver database, misalnya mysql atau sqlite |
| DB_HOST, DB_PORT | Host dan port MySQL |
| DB_DATABASE | Nama database MySQL atau path file SQLite |
| DB_USERNAME, DB_PASSWORD | Kredensial MySQL |
| SESSION_DRIVER | Driver penyimpanan session |
| CACHE_STORE | Driver cache |
| QUEUE_CONNECTION | Koneksi queue |
| FILESYSTEM_DISK | Disk filesystem default |
| MAIL_MAILER | Transport email |

Jangan pernah commit file .env asli. Simpan kredensial production dan application key di luar source control.

## Pengaturan Database

### MySQL (konfigurasi default)

1. Jalankan MySQL melalui Laragon atau layanan MySQL lokal.
2. Buat database:

       CREATE DATABASE manusacare
         CHARACTER SET utf8mb4
         COLLATE utf8mb4_unicode_ci;

3. Atur nilai MySQL di file .env:

       DB_CONNECTION=mysql
       DB_HOST=127.0.0.1
       DB_PORT=3306
       DB_DATABASE=manusacare
       DB_USERNAME=root
       DB_PASSWORD=

   Gunakan username dan password sesuai instalasi MySQL milik sendiri. Nilai di atas mengikuti default lokal pada template environment repositori, bukan rekomendasi kredensial production.

### SQLite (alternatif)

Konfigurasi aplikasi dan PHPUnit mendukung SQLite. Untuk menggunakan database SQLite lokal:

1. Buat direktori database jika belum tersedia.
2. Buat file database kosong.

   **PowerShell**

       New-Item -ItemType Directory -Force database
       if (-not (Test-Path database\database.sqlite)) { New-Item -ItemType File database\database.sqlite }

   **Linux/macOS**

       mkdir -p database
       touch database/database.sqlite

3. Atur .env menggunakan path absolut file tersebut. Contoh Windows:

       DB_CONNECTION=sqlite
       DB_DATABASE=C:/laragon/www/manusacare/database/database.sqlite

   Untuk Linux/macOS, gunakan path absolut yang sesuai dengan komputer masing-masing.

4. Bersihkan cache konfigurasi dan jalankan migrasi:

       php artisan optimize:clear
       php artisan migrate --seed

### Perintah Migrasi dan Seeder

- Menjalankan migrasi yang belum diterapkan: php artisan migrate
- Menjalankan seeder: php artisan db:seed
- Migrasi dan seeder sekaligus: php artisan migrate --seed
- Memeriksa status migrasi: php artisan migrate:status

**Keamanan data:** php artisan migrate:fresh akan menghapus seluruh tabel sebelum membuatnya kembali. Jangan gunakan pada database yang berisi data penting. Cadangkan database sebelum menjalankan operasi database yang bersifat destruktif.

Database seeder membuat data awal role dan permission, akun admin, serta kategori laporan. Anggap kredensial hasil seeder hanya untuk pengembangan dan ubah sebelum deployment non-lokal.

## Menjalankan Aplikasi

Untuk pengembangan lokal, buka dua terminal dari root proyek.

**Terminal 1 — Laravel:**

    php artisan serve

Alamat lokal default adalah http://127.0.0.1:8000.

**Terminal 2 — Vite development server (opsional saat mengedit aset frontend):**

    npm run dev

Jika aset frontend sudah dibuild, jalankan npm run build lalu layani aplikasi Laravel seperti biasa.

## Panduan Penggunaan

### Pelapor

1. Buka halaman pendaftaran di /daftar.
2. Daftar menggunakan nama, jenis identitas, nomor identitas, dan password. Email serta nomor telepon opsional pada formulir pendaftaran.
3. Login dan buka dashboard pelapor.
4. Buat laporan dan isi detail masalah serta lokasi fasilitas.
5. Lampirkan foto atau video yang didukung jika tersedia.
6. Buka laporan untuk memantau status dan riwayat progres.

### Petugas

1. Login menggunakan akun dengan role petugas.
2. Buka dashboard petugas di /petugas/dashboard.
3. Pilih laporan yang ditugaskan kepada akun tersebut.
4. Tambahkan catatan progres dan perbarui status.
5. Saat menyelesaikan laporan, lampirkan setidaknya satu foto atau video setelah perbaikan sebagai bukti.

### Admin

1. Buka halaman login admin di /admin/login.
2. Buka dashboard admin di /admin/dashboard.
3. Tinjau laporan yang dikirim dan buka laporan untuk memeriksa detailnya.
4. Verifikasi atau tolak laporan.
5. Tugaskan laporan yang terverifikasi kepada petugas aktif.
6. Pantau progres laporan, kelola pengguna, dan atur kategori laporan.

Akses ke route setiap role dilindungi oleh autentikasi dan middleware role.

## Struktur Proyek

Direktori dan file penting:

    manusacare/
    ├── app/
    │   ├── Enums/              # Enum domain, termasuk status laporan
    │   ├── Http/Controllers/   # Controller autentikasi dan tiap role
    │   ├── Models/             # Model Eloquent dan relasi
    │   ├── Services/           # Alur laporan dan rekomendasi petugas
    │   └── Support/            # Utilitas input dan domain bersama
    ├── bootstrap/              # Bootstrap aplikasi Laravel
    ├── config/                 # Konfigurasi framework dan aplikasi
    ├── database/
    │   ├── factories/          # Factory model
    │   ├── migrations/         # Migrasi skema database
    │   └── seeders/            # Role, permission, admin, dan kategori awal
    ├── public/                 # Entry point publik dan aset hasil build
    ├── resources/
    │   ├── css/                # Stylesheet
    │   ├── js/                 # JavaScript frontend
    │   └── views/              # Template Blade
    ├── routes/
    │   ├── console.php         # Console routes
    │   └── web.php             # Route publik dan terautentikasi
    ├── storage/                # Log, cache, dan file lokal yang diunggah
    ├── tests/
    │   ├── Feature/            # Feature tests
    │   └── Unit/               # Unit tests
    ├── artisan                 # Entry point command-line Laravel
    ├── composer.json           # Dependensi PHP dan script Composer
    ├── package.json            # Dependensi JavaScript dan script npm
    ├── phpunit.xml             # Konfigurasi PHPUnit
    └── vite.config.js          # Konfigurasi Vite dan aset Laravel

## Pengujian dan Pengembangan

Jalankan seluruh automated test dengan:

    php artisan test

Atau gunakan script Composer:

    composer test

Script pengujian Composer membersihkan konfigurasi Laravel sebelum menjalankan test suite. PHPUnit dikonfigurasi menggunakan SQLite in-memory, driver cache/session array, dan queue sinkron untuk pengujian.

Perintah pengembangan yang berguna:

| Perintah | Kegunaan |
| --- | --- |
| php artisan route:list | Melihat route yang terdaftar |
| php artisan migrate:status | Memeriksa status migrasi |
| php artisan optimize:clear | Membersihkan cache bootstrap/konfigurasi Laravel |
| npm run dev | Menjalankan Vite dalam mode pengembangan |
| npm run build | Build aset frontend |
| ./vendor/bin/pint | Menerapkan format Laravel Pint |

Jalankan perintah dari direktori yang berisi file artisan.

## Keamanan dan Privasi

- Jangan masukkan .env, application key, kredensial database, atau pengaturan deployment privat ke Git.
- Atur APP_DEBUG=false di production.
- Gunakan HTTPS serta kredensial yang kuat dan unik pada lingkungan deployment.
- Perbarui PHP, paket Composer, paket Node, dan server database secara berkala.
- Gunakan kredensial database dengan hak akses minimum, bukan default pengembangan.
- Batasi akses ke akun admin dan petugas.
- File laporan divalidasi berdasarkan tipe file dan batas ukuran yang diizinkan pada alur laporan.
- Simpan media laporan menggunakan disk storage privat/lokal yang dikonfigurasi dan hindari membuka path storage secara langsung.
- Cadangkan database dan media yang diunggah secara berkala serta uji prosedur pemulihannya.

## Pemecahan Masalah

### php artisan tidak dapat membuka file input

Terminal tidak berada di root proyek Laravel. Pindah ke folder yang berisi artisan:

    cd C:\laragon\www\manusacare

### File database SQLite tidak ditemukan

Periksa path DB_DATABASE yang tepat di .env. Buat file SQLite jika belum ada, pastikan path mengarah ke folder proyek yang sedang digunakan, lalu jalankan:

    php artisan optimize:clear
    php artisan migrate

Jangan sampai tidak sengaja membuat file database kedua di folder proyek yang berbeda.

### Koneksi database atau tabel tidak ditemukan

- Pastikan layanan database yang dipilih sedang berjalan.
- Periksa DB_CONNECTION dan nilai database lainnya di .env.
- Jalankan php artisan optimize:clear setelah mengubah nilai environment.
- Jalankan php artisan migrate:status dan terapkan migrasi yang tertunda dengan php artisan migrate.

### Aset frontend hilang atau belum diperbarui

Pasang dependensi dan build ulang aset:

    npm install
    npm run build

Selama pengembangan frontend aktif, gunakan npm run dev.

### Composer melaporkan versi PHP atau ekstensi tidak cocok

Periksa executable PHP yang aktif di terminal:

    php -v
    php --ini
    composer check-platform-reqs

Di Laragon, pilih versi PHP yang memenuhi persyaratan PHP 8.3+ proyek dan aktifkan ekstensi yang dibutuhkan Laravel serta driver database yang digunakan.

### Perubahan .env tidak diterapkan

Bersihkan cache konfigurasi:

    php artisan optimize:clear

### Pendaftaran atau pengiriman laporan gagal

Periksa pesan validasi dari aplikasi, pastikan kolom wajib telah diisi, dan pastikan migrasi database sudah terbaru. Untuk unggahan media, periksa format yang diterima dan batas ukuran setiap file pada formulir serta validasi controller.

## Kontribusi

Kontribusi sangat dipersilakan. Sebelum mengirim perubahan:

1. Buat issue yang menjelaskan bug atau usulan peningkatan.
2. Buat branch khusus untuk perubahan tersebut.
3. Batasi cakupan perubahan dan jangan commit konfigurasi lokal atau data pengguna.
4. Jalankan automated test yang relevan.
5. Build aset frontend jika mengubah CSS atau JavaScript.
6. Ajukan pull request dengan ringkasan dan catatan pengujian yang jelas.

Jangan sertakan laporan pengguna asli, informasi pribadi, bukti unggahan, file .env, atau kredensial di issue dan pull request.

## Lisensi

Metadata composer.json menyatakan proyek menggunakan lisensi **MIT**. Saat README ini disiapkan, file LICENSE terpisah tidak ditemukan pada repositori yang diperiksa. Konfirmasikan teks lisensi yang dimaksud kepada pemilik proyek sebelum mendistribusikan ulang proyek.

## Apresiasi

MANUSACARE dibangun menggunakan ekosistem Laravel dan paket yang tercantum di composer.json serta package.json, termasuk Laravel, Vite, Tailwind CSS, GSAP, Motion, dan Lenis.
