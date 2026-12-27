<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Fitur Poliklinik

- Pasien dapat melihat riwayat pendaftaran berdasarkan tanggal terbaru dan membuka detail pemeriksaan.
- Admin dapat mengekspor data dokter, pasien, dan obat ke Excel atau PDF.
- Stok serta harga obat dapat dikelola dari halaman manajemen obat.
- Semua role dapat mengganti password melalui menu Profil.

Ekspor Excel menggunakan Laravel Excel dan membutuhkan ekstensi PHP `gd` serta `zip` aktif. Ekspor PDF menggunakan DOMPDF.

## Login beberapa role dalam satu browser

Untuk login sebagai admin, dokter, dan pasien pada tab berbeda di profil browser yang sama, gunakan hostname berbeda. Cookie sesi bersifat host-only sehingga setiap hostname menyimpan sesi login sendiri. Pastikan `SESSION_DOMAIN=null` pada `.env`; jangan atur domain cookie bersama untuk subdomain ini.

Jalankan aplikasi:

```powershell
php artisan serve --host=127.0.0.1 --port=8000
```

Buka satu tab untuk setiap alamat berikut, lalu login dengan akun role yang sesuai:

- Admin: `http://admin.localhost:8000/login`
- Dokter: `http://dokter.localhost:8000/login`
- Pasien: `http://pasien.localhost:8000/login`

## Subdomain pada hosting

Untuk memakai domain sendiri, arahkan subdomain berikut ke aplikasi Laravel yang sama:

- Admin: `https://admin.poliklinik.com/login`
- Dokter: `https://dokter.poliklinik.com/login`
- Pasien: `https://pasien.poliklinik.com/login`

Ganti `poliklinik.com` dengan domain milik Anda. Tambahkan record DNS untuk ketiga subdomain (atau wildcard `*.domainanda.com`) sesuai alamat IP/target yang diberikan provider hosting. Di panel hosting, arahkan setiap subdomain ke direktori `public` dari instalasi Laravel yang sama dan aktifkan SSL/HTTPS untuk semuanya.

Pada `.env` di server, pastikan cookie sesi tidak dibagikan ke parent domain:

```env
SESSION_DOMAIN=null
SESSION_SECURE_COOKIE=true
```

Jangan set `SESSION_DOMAIN=.poliklinik.com`; itu akan membuat cookie sesi dibagikan antar-subdomain. Setelah mengubah `.env`, jalankan `php artisan config:clear` (atau bangun ulang cache konfigurasi dengan `php artisan config:cache`). URL dashboard mengikuti route aplikasi saat ini, misalnya `https://admin.poliklinik.com/admin/dashboard`, `https://dokter.poliklinik.com/dokter/dashboard`, dan `https://pasien.poliklinik.com/pasien/dashboard`.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
