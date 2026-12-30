<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class SwaggerController extends Controller
{
    public function index(): View
    {
        return view('docs.swagger', [
            'specUrl' => route('swagger.spec'),
        ]);
    }

    public function spec(): JsonResponse
    {
        $spec = [
            'openapi' => '3.0.3',
            'info' => [
                'title' => 'Poliklinik App - Dokumentasi Endpoint',
                'version' => '1.0.0',
                'description' => 'Dokumentasi interaktif seluruh route aplikasi **Poliklinik App** (Laravel 13). Karena aplikasi ini berbasis web session & CSRF, beberapa endpoint form (`POST`/`PUT`/`DELETE`) memerlukan sesi login aktif serta token `_token` CSRF.',
            ],
            'servers' => [
                [
                    'url' => url('/'),
                    'description' => 'Server Aktif Saat Ini',
                ],
            ],
            'tags' => [
                ['name' => 'Umum', 'description' => 'Halaman publik & health check'],
                ['name' => 'Auth', 'description' => 'Login, registrasi pasien, dan logout'],
                ['name' => 'Profile', 'description' => 'Manajemen akun, password, dan foto profil'],
                ['name' => 'Admin', 'description' => 'Dashboard, export Excel/PDF, serta CRUD Poli, Dokter, Pasien, dan Obat'],
                ['name' => 'Dokter', 'description' => 'Dashboard, jadwal periksa, pemeriksaan pasien, dan riwayat pasien'],
                ['name' => 'Pasien', 'description' => 'Dashboard, antrean, rekam medis, pendaftaran poli, dan riwayat pendaftaran'],
            ],
            'components' => [
                'securitySchemes' => [
                    'sessionCookie' => [
                        'type' => 'apiKey',
                        'in' => 'cookie',
                        'name' => config('session.cookie', 'laravel_session'),
                        'description' => 'Session cookie Laravel setelah login melalui `/login`.',
                    ],
                ],
                'responses' => [
                    'RedirectSuccess' => [
                        'description' => 'Berhasil diproses dan redirect ke halaman terkait (302).',
                    ],
                    'HtmlPage' => [
                        'description' => 'Menampilkan halaman HTML (Blade view).',
                    ],
                    'Unauthorized' => [
                        'description' => 'Belum login / redirect ke `/login`.',
                    ],
                    'Forbidden' => [
                        'description' => 'Role pengguna tidak memiliki izin akses.',
                    ],
                    'ValidationError' => [
                        'description' => 'Validasi input gagal (302 redirect kembali dengan errors / 422).',
                    ],
                ],
            ],
            'paths' => [
                '/' => [
                    'get' => [
                        'tags' => ['Umum'],
                        'summary' => 'Halaman utama (Welcome)',
                        'responses' => ['200' => ['$ref' => '#/components/responses/HtmlPage']],
                    ],
                ],
                '/up' => [
                    'get' => [
                        'tags' => ['Umum'],
                        'summary' => 'Health check aplikasi',
                        'responses' => ['200' => ['description' => 'Aplikasi berjalan normal.']],
                    ],
                ],

                // Auth
                '/login' => [
                    'get' => [
                        'tags' => ['Auth'],
                        'summary' => 'Tampilkan halaman login',
                        'responses' => ['200' => ['$ref' => '#/components/responses/HtmlPage']],
                    ],
                    'post' => [
                        'tags' => ['Auth'],
                        'summary' => 'Proses login',
                        'description' => 'Rate limit: maksimal 3 percobaan per 60 detik per email + IP.',
                        'requestBody' => $this->formBody([
                            'email' => ['type' => 'string', 'format' => 'email', 'example' => 'admin@poliklinik.test'],
                            'password' => ['type' => 'string', 'format' => 'password', 'example' => 'password'],
                        ], ['email', 'password']),
                        'responses' => [
                            '302' => ['description' => 'Login berhasil, redirect sesuai role (`admin`, `dokter`, `pasien`).'],
                            '422' => ['$ref' => '#/components/responses/ValidationError'],
                        ],
                    ],
                ],
                '/register' => [
                    'get' => [
                        'tags' => ['Auth'],
                        'summary' => 'Tampilkan halaman registrasi pasien',
                        'responses' => ['200' => ['$ref' => '#/components/responses/HtmlPage']],
                    ],
                    'post' => [
                        'tags' => ['Auth'],
                        'summary' => 'Proses registrasi pasien baru',
                        'description' => 'Nomor rekam medis (`no_rm`) dibuat otomatis dengan format `YYYYMM-XXX`.',
                        'requestBody' => $this->formBody([
                            'nama' => ['type' => 'string', 'example' => 'Budi Santoso'],
                            'alamat' => ['type' => 'string', 'example' => 'Jl. Merdeka No. 10'],
                            'no_ktp' => ['type' => 'string', 'example' => '3374012345678901', 'description' => '16 digit unik'],
                            'no_hp' => ['type' => 'string', 'example' => '081234567890', 'description' => '12 digit unik'],
                            'email' => ['type' => 'string', 'format' => 'email', 'example' => 'budi@example.com'],
                            'password' => ['type' => 'string', 'format' => 'password', 'minLength' => 6, 'example' => 'rahasia123'],
                        ], ['nama', 'alamat', 'no_ktp', 'no_hp', 'email', 'password']),
                        'responses' => [
                            '302' => ['$ref' => '#/components/responses/RedirectSuccess'],
                            '422' => ['$ref' => '#/components/responses/ValidationError'],
                        ],
                    ],
                ],
                '/logout' => [
                    'post' => [
                        'tags' => ['Auth'],
                        'summary' => 'Logout dan hapus sesi aktif',
                        'security' => [['sessionCookie' => []]],
                        'responses' => ['302' => ['description' => 'Redirect ke `/login`.']],
                    ],
                ],

                // Profile
                '/profile' => [
                    'get' => [
                        'tags' => ['Profile'],
                        'summary' => 'Tampilkan halaman edit profil',
                        'security' => [['sessionCookie' => []]],
                        'responses' => [
                            '200' => ['$ref' => '#/components/responses/HtmlPage'],
                            '302' => ['$ref' => '#/components/responses/Unauthorized'],
                        ],
                    ],
                ],
                '/profile/account' => [
                    'put' => [
                        'tags' => ['Profile'],
                        'summary' => 'Perbarui informasi akun',
                        'security' => [['sessionCookie' => []]],
                        'requestBody' => $this->formBody([
                            'nama' => ['type' => 'string'],
                            'email' => ['type' => 'string', 'format' => 'email'],
                            'no_hp' => ['type' => 'string', 'nullable' => true, 'description' => '12 digit'],
                        ], ['nama', 'email']),
                        'responses' => ['302' => ['$ref' => '#/components/responses/RedirectSuccess']],
                    ],
                ],
                '/profile/password' => [
                    'put' => [
                        'tags' => ['Profile'],
                        'summary' => 'Perbarui password pengguna',
                        'security' => [['sessionCookie' => []]],
                        'requestBody' => $this->formBody([
                            'current_password' => ['type' => 'string', 'format' => 'password'],
                            'password' => ['type' => 'string', 'format' => 'password', 'minLength' => 8],
                            'password_confirmation' => ['type' => 'string', 'format' => 'password'],
                        ], ['current_password', 'password', 'password_confirmation']),
                        'responses' => ['302' => ['$ref' => '#/components/responses/RedirectSuccess']],
                    ],
                ],
                '/profile/photo' => [
                    'post' => [
                        'tags' => ['Profile'],
                        'summary' => 'Upload foto profil',
                        'security' => [['sessionCookie' => []]],
                        'requestBody' => [
                            'required' => true,
                            'content' => [
                                'multipart/form-data' => [
                                    'schema' => [
                                        'type' => 'object',
                                        'required' => ['foto'],
                                        'properties' => [
                                            'foto' => ['type' => 'string', 'format' => 'binary', 'description' => 'jpg, jpeg, png, webp, gif, mp4 (maks 2MB)'],
                                            'foto_x' => ['type' => 'integer', 'minimum' => 0, 'maximum' => 100],
                                            'foto_y' => ['type' => 'integer', 'minimum' => 0, 'maximum' => 100],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                        'responses' => ['302' => ['$ref' => '#/components/responses/RedirectSuccess']],
                    ],
                ],

                // Admin
                '/admin/dashboard' => [
                    'get' => [
                        'tags' => ['Admin'],
                        'summary' => 'Dashboard admin',
                        'security' => [['sessionCookie' => []]],
                        'responses' => ['200' => ['$ref' => '#/components/responses/HtmlPage'], '403' => ['$ref' => '#/components/responses/Forbidden']],
                    ],
                ],
                '/admin/profile/name' => [
                    'get' => [
                        'tags' => ['Admin'],
                        'summary' => 'Halaman ubah nama admin',
                        'security' => [['sessionCookie' => []]],
                        'responses' => ['200' => ['$ref' => '#/components/responses/HtmlPage']],
                    ],
                    'put' => [
                        'tags' => ['Admin'],
                        'summary' => 'Update nama admin',
                        'security' => [['sessionCookie' => []]],
                        'requestBody' => $this->formBody(['nama' => ['type' => 'string']], ['nama']),
                        'responses' => ['302' => ['$ref' => '#/components/responses/RedirectSuccess']],
                    ],
                ],
                '/admin/export/{dataset}/{format}' => [
                    'get' => [
                        'tags' => ['Admin'],
                        'summary' => 'Export data master ke Excel atau PDF',
                        'security' => [['sessionCookie' => []]],
                        'parameters' => [
                            ['name' => 'dataset', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'string', 'enum' => ['dokter', 'pasien', 'obat']]],
                            ['name' => 'format', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'string', 'enum' => ['excel', 'pdf']]],
                        ],
                        'responses' => ['200' => ['description' => 'File download Excel (.xlsx) atau PDF (.pdf).']],
                    ],
                ],
                '/admin/polis' => [
                    'get' => [
                        'tags' => ['Admin'],
                        'summary' => 'Daftar poli',
                        'security' => [['sessionCookie' => []]],
                        'responses' => ['200' => ['$ref' => '#/components/responses/HtmlPage']],
                    ],
                    'post' => [
                        'tags' => ['Admin'],
                        'summary' => 'Tambah poli baru',
                        'security' => [['sessionCookie' => []]],
                        'requestBody' => $this->formBody([
                            'nama_poli' => ['type' => 'string', 'maxLength' => 25, 'example' => 'Poli Umum'],
                            'keterangan' => ['type' => 'string', 'nullable' => true],
                        ], ['nama_poli']),
                        'responses' => ['302' => ['$ref' => '#/components/responses/RedirectSuccess']],
                    ],
                ],
                '/admin/polis/{poli}' => [
                    'put' => [
                        'tags' => ['Admin'],
                        'summary' => 'Update data poli',
                        'security' => [['sessionCookie' => []]],
                        'parameters' => [['name' => 'poli', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']]],
                        'requestBody' => $this->formBody([
                            'nama_poli' => ['type' => 'string', 'maxLength' => 25],
                            'keterangan' => ['type' => 'string', 'nullable' => true],
                        ], ['nama_poli']),
                        'responses' => ['302' => ['$ref' => '#/components/responses/RedirectSuccess']],
                    ],
                    'delete' => [
                        'tags' => ['Admin'],
                        'summary' => 'Hapus poli',
                        'description' => 'Ditolak jika poli masih memiliki dokter.',
                        'security' => [['sessionCookie' => []]],
                        'parameters' => [['name' => 'poli', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']]],
                        'responses' => ['302' => ['$ref' => '#/components/responses/RedirectSuccess']],
                    ],
                ],
                '/admin/dokter' => [
                    'get' => [
                        'tags' => ['Admin'],
                        'summary' => 'Daftar dokter',
                        'security' => [['sessionCookie' => []]],
                        'responses' => ['200' => ['$ref' => '#/components/responses/HtmlPage']],
                    ],
                    'post' => [
                        'tags' => ['Admin'],
                        'summary' => 'Tambah dokter baru',
                        'security' => [['sessionCookie' => []]],
                        'requestBody' => $this->formBody([
                            'nama' => ['type' => 'string'],
                            'no_ktp' => ['type' => 'string', 'nullable' => true, 'description' => '16 digit unik'],
                            'no_hp' => ['type' => 'string', 'nullable' => true, 'description' => '12 digit'],
                            'alamat' => ['type' => 'string', 'nullable' => true],
                            'email' => ['type' => 'string', 'format' => 'email'],
                            'password' => ['type' => 'string', 'format' => 'password', 'minLength' => 6],
                            'id_poli' => ['type' => 'integer'],
                        ], ['nama', 'email', 'password', 'id_poli']),
                        'responses' => ['302' => ['$ref' => '#/components/responses/RedirectSuccess']],
                    ],
                ],
                '/admin/dokter/{dokter}' => [
                    'put' => [
                        'tags' => ['Admin'],
                        'summary' => 'Update data dokter',
                        'security' => [['sessionCookie' => []]],
                        'parameters' => [['name' => 'dokter', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']]],
                        'requestBody' => $this->formBody([
                            'nama' => ['type' => 'string'],
                            'no_ktp' => ['type' => 'string', 'nullable' => true],
                            'no_hp' => ['type' => 'string', 'nullable' => true],
                            'alamat' => ['type' => 'string', 'nullable' => true],
                            'email' => ['type' => 'string', 'format' => 'email'],
                            'password' => ['type' => 'string', 'format' => 'password', 'nullable' => true, 'minLength' => 6],
                            'id_poli' => ['type' => 'integer'],
                        ], ['nama', 'email', 'id_poli']),
                        'responses' => ['302' => ['$ref' => '#/components/responses/RedirectSuccess']],
                    ],
                    'delete' => [
                        'tags' => ['Admin'],
                        'summary' => 'Hapus dokter',
                        'security' => [['sessionCookie' => []]],
                        'parameters' => [['name' => 'dokter', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']]],
                        'responses' => ['302' => ['$ref' => '#/components/responses/RedirectSuccess']],
                    ],
                ],
                '/admin/pasien' => [
                    'get' => [
                        'tags' => ['Admin'],
                        'summary' => 'Daftar pasien',
                        'security' => [['sessionCookie' => []]],
                        'responses' => ['200' => ['$ref' => '#/components/responses/HtmlPage']],
                    ],
                    'post' => [
                        'tags' => ['Admin'],
                        'summary' => 'Tambah pasien baru',
                        'security' => [['sessionCookie' => []]],
                        'requestBody' => $this->formBody([
                            'nama' => ['type' => 'string'],
                            'alamat' => ['type' => 'string'],
                            'no_ktp' => ['type' => 'string', 'description' => '16 digit unik'],
                            'no_hp' => ['type' => 'string', 'description' => '12 digit'],
                            'email' => ['type' => 'string', 'format' => 'email'],
                            'password' => ['type' => 'string', 'format' => 'password', 'minLength' => 6],
                        ], ['nama', 'alamat', 'no_ktp', 'no_hp', 'email', 'password']),
                        'responses' => ['302' => ['$ref' => '#/components/responses/RedirectSuccess']],
                    ],
                ],
                '/admin/pasien/{pasien}' => [
                    'put' => [
                        'tags' => ['Admin'],
                        'summary' => 'Update data pasien',
                        'security' => [['sessionCookie' => []]],
                        'parameters' => [['name' => 'pasien', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']]],
                        'requestBody' => $this->formBody([
                            'nama' => ['type' => 'string'],
                            'alamat' => ['type' => 'string'],
                            'no_ktp' => ['type' => 'string'],
                            'no_hp' => ['type' => 'string'],
                            'email' => ['type' => 'string', 'format' => 'email'],
                            'password' => ['type' => 'string', 'format' => 'password', 'nullable' => true, 'minLength' => 6],
                        ], ['nama', 'alamat', 'no_ktp', 'no_hp', 'email']),
                        'responses' => ['302' => ['$ref' => '#/components/responses/RedirectSuccess']],
                    ],
                    'delete' => [
                        'tags' => ['Admin'],
                        'summary' => 'Hapus pasien',
                        'description' => 'Ditolak jika pasien sudah memiliki riwayat pendaftaran.',
                        'security' => [['sessionCookie' => []]],
                        'parameters' => [['name' => 'pasien', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']]],
                        'responses' => ['302' => ['$ref' => '#/components/responses/RedirectSuccess']],
                    ],
                ],
                '/admin/obat' => [
                    'get' => [
                        'tags' => ['Admin'],
                        'summary' => 'Daftar obat',
                        'security' => [['sessionCookie' => []]],
                        'responses' => ['200' => ['$ref' => '#/components/responses/HtmlPage']],
                    ],
                    'post' => [
                        'tags' => ['Admin'],
                        'summary' => 'Tambah obat baru',
                        'security' => [['sessionCookie' => []]],
                        'requestBody' => $this->formBody([
                            'nama_obat' => ['type' => 'string', 'example' => 'Paracetamol 500mg'],
                            'kemasan' => ['type' => 'string', 'example' => 'Strip 10 Tablet'],
                            'harga' => ['type' => 'integer', 'minimum' => 0, 'example' => 10000],
                            'stok' => ['type' => 'integer', 'minimum' => 0, 'example' => 50],
                        ], ['nama_obat', 'kemasan', 'harga', 'stok']),
                        'responses' => ['302' => ['$ref' => '#/components/responses/RedirectSuccess']],
                    ],
                ],
                '/admin/obat/{obat}' => [
                    'put' => [
                        'tags' => ['Admin'],
                        'summary' => 'Update data obat',
                        'security' => [['sessionCookie' => []]],
                        'parameters' => [['name' => 'obat', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']]],
                        'requestBody' => $this->formBody([
                            'nama_obat' => ['type' => 'string'],
                            'kemasan' => ['type' => 'string', 'nullable' => true],
                            'harga' => ['type' => 'integer', 'minimum' => 0],
                            'stok' => ['type' => 'integer', 'minimum' => 0],
                        ], ['nama_obat', 'harga', 'stok']),
                        'responses' => ['302' => ['$ref' => '#/components/responses/RedirectSuccess']],
                    ],
                    'delete' => [
                        'tags' => ['Admin'],
                        'summary' => 'Hapus obat',
                        'security' => [['sessionCookie' => []]],
                        'parameters' => [['name' => 'obat', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']]],
                        'responses' => ['302' => ['$ref' => '#/components/responses/RedirectSuccess']],
                    ],
                ],

                // Dokter
                '/dokter/dashboard' => [
                    'get' => [
                        'tags' => ['Dokter'],
                        'summary' => 'Dashboard dokter',
                        'security' => [['sessionCookie' => []]],
                        'responses' => ['200' => ['$ref' => '#/components/responses/HtmlPage']],
                    ],
                ],
                '/dokter/jadwal-periksa' => [
                    'get' => [
                        'tags' => ['Dokter'],
                        'summary' => 'Daftar jadwal periksa dokter',
                        'security' => [['sessionCookie' => []]],
                        'responses' => ['200' => ['$ref' => '#/components/responses/HtmlPage']],
                    ],
                    'post' => [
                        'tags' => ['Dokter'],
                        'summary' => 'Tambah jadwal periksa baru',
                        'security' => [['sessionCookie' => []]],
                        'requestBody' => $this->formBody([
                            'hari' => ['type' => 'string', 'example' => 'Senin'],
                            'jam_mulai' => ['type' => 'string', 'example' => '08:00'],
                            'jam_selesai' => ['type' => 'string', 'example' => '12:00'],
                        ], ['hari', 'jam_mulai', 'jam_selesai']),
                        'responses' => ['302' => ['$ref' => '#/components/responses/RedirectSuccess']],
                    ],
                ],
                '/dokter/jadwal-periksa/{jadwal_periksa}' => [
                    'put' => [
                        'tags' => ['Dokter'],
                        'summary' => 'Update jadwal periksa',
                        'security' => [['sessionCookie' => []]],
                        'parameters' => [['name' => 'jadwal_periksa', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']]],
                        'requestBody' => $this->formBody([
                            'hari' => ['type' => 'string'],
                            'jam_mulai' => ['type' => 'string'],
                            'jam_selesai' => ['type' => 'string'],
                        ], ['hari', 'jam_mulai', 'jam_selesai']),
                        'responses' => ['302' => ['$ref' => '#/components/responses/RedirectSuccess']],
                    ],
                    'delete' => [
                        'tags' => ['Dokter'],
                        'summary' => 'Hapus jadwal periksa',
                        'security' => [['sessionCookie' => []]],
                        'parameters' => [['name' => 'jadwal_periksa', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']]],
                        'responses' => ['302' => ['$ref' => '#/components/responses/RedirectSuccess']],
                    ],
                ],
                '/dokter/periksa-pasien' => [
                    'get' => [
                        'tags' => ['Dokter'],
                        'summary' => 'Daftar antrean pasien yang perlu diperiksa',
                        'security' => [['sessionCookie' => []]],
                        'responses' => ['200' => ['$ref' => '#/components/responses/HtmlPage']],
                    ],
                    'post' => [
                        'tags' => ['Dokter'],
                        'summary' => 'Simpan hasil pemeriksaan pasien',
                        'description' => 'Menambahkan biaya jasa dokter Rp150.000 otomatis dan mengurangi stok tiap obat yang dipilih.',
                        'security' => [['sessionCookie' => []]],
                        'requestBody' => $this->formBody([
                            'id_daftar_poli' => ['type' => 'integer', 'example' => 1],
                            'obat_json' => ['type' => 'string', 'example' => '[1,2]', 'description' => 'Array JSON berisi ID obat'],
                            'catatan' => ['type' => 'string', 'nullable' => true, 'example' => 'Istirahat cukup 3 hari'],
                            'biaya_periksa' => ['type' => 'integer', 'example' => 25000, 'description' => 'Total biaya obat sebelum +150000'],
                        ], ['id_daftar_poli', 'obat_json', 'biaya_periksa']),
                        'responses' => ['302' => ['$ref' => '#/components/responses/RedirectSuccess']],
                    ],
                ],
                '/dokter/periksa-pasien/{id}' => [
                    'get' => [
                        'tags' => ['Dokter'],
                        'summary' => 'Form periksa pasien berdasarkan ID pendaftaran',
                        'security' => [['sessionCookie' => []]],
                        'parameters' => [['name' => 'id', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']]],
                        'responses' => ['200' => ['$ref' => '#/components/responses/HtmlPage']],
                    ],
                ],
                '/dokter/riwayat-pasien' => [
                    'get' => [
                        'tags' => ['Dokter'],
                        'summary' => 'Daftar riwayat pasien yang sudah diperiksa',
                        'security' => [['sessionCookie' => []]],
                        'responses' => ['200' => ['$ref' => '#/components/responses/HtmlPage']],
                    ],
                ],
                '/dokter/riwayat-pasien/{id}' => [
                    'get' => [
                        'tags' => ['Dokter'],
                        'summary' => 'Detail riwayat pemeriksaan pasien',
                        'security' => [['sessionCookie' => []]],
                        'parameters' => [['name' => 'id', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']]],
                        'responses' => ['200' => ['$ref' => '#/components/responses/HtmlPage']],
                    ],
                ],

                // Pasien
                '/pasien/dashboard' => [
                    'get' => [
                        'tags' => ['Pasien'],
                        'summary' => 'Dashboard pasien',
                        'security' => [['sessionCookie' => []]],
                        'responses' => ['200' => ['$ref' => '#/components/responses/HtmlPage']],
                    ],
                ],
                '/pasien/antrean' => [
                    'get' => [
                        'tags' => ['Pasien'],
                        'summary' => 'Daftar & filter antrean pasien',
                        'security' => [['sessionCookie' => []]],
                        'parameters' => [
                            ['name' => 'search', 'in' => 'query', 'schema' => ['type' => 'string'], 'description' => 'Cari poli, dokter, atau nomor antrean'],
                            ['name' => 'status', 'in' => 'query', 'schema' => ['type' => 'string', 'enum' => ['menunggu', 'selesai']]],
                            ['name' => 'id_poli', 'in' => 'query', 'schema' => ['type' => 'integer']],
                        ],
                        'responses' => ['200' => ['$ref' => '#/components/responses/HtmlPage']],
                    ],
                ],
                '/pasien/rekam-medis' => [
                    'get' => [
                        'tags' => ['Pasien'],
                        'summary' => 'Riwayat rekam medis pasien',
                        'security' => [['sessionCookie' => []]],
                        'parameters' => [
                            ['name' => 'search', 'in' => 'query', 'schema' => ['type' => 'string']],
                            ['name' => 'id_poli', 'in' => 'query', 'schema' => ['type' => 'integer']],
                            ['name' => 'tanggal', 'in' => 'query', 'schema' => ['type' => 'string', 'format' => 'date']],
                        ],
                        'responses' => ['200' => ['$ref' => '#/components/responses/HtmlPage']],
                    ],
                ],
                '/pasien/daftar' => [
                    'get' => [
                        'tags' => ['Pasien'],
                        'summary' => 'Halaman pendaftaran poli',
                        'security' => [['sessionCookie' => []]],
                        'responses' => ['200' => ['$ref' => '#/components/responses/HtmlPage']],
                    ],
                    'post' => [
                        'tags' => ['Pasien'],
                        'summary' => 'Kirim pendaftaran poli baru',
                        'security' => [['sessionCookie' => []]],
                        'requestBody' => $this->formBody([
                            'id_poli' => ['type' => 'integer', 'example' => 1],
                            'id_jadwal' => ['type' => 'integer', 'example' => 1],
                            'id_pasien' => ['type' => 'integer', 'example' => 3],
                            'keluhan' => ['type' => 'string', 'nullable' => true, 'example' => 'Demam dan batuk sejak kemarin'],
                        ], ['id_poli', 'id_jadwal', 'id_pasien']),
                        'responses' => ['302' => ['$ref' => '#/components/responses/RedirectSuccess']],
                    ],
                ],
                '/pasien/riwayat' => [
                    'get' => [
                        'tags' => ['Pasien'],
                        'summary' => 'Daftar riwayat pendaftaran poli',
                        'security' => [['sessionCookie' => []]],
                        'responses' => ['200' => ['$ref' => '#/components/responses/HtmlPage']],
                    ],
                ],
                '/pasien/riwayat/{pendaftaran}' => [
                    'get' => [
                        'tags' => ['Pasien'],
                        'summary' => 'Detail riwayat pendaftaran poli',
                        'security' => [['sessionCookie' => []]],
                        'parameters' => [['name' => 'pendaftaran', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']]],
                        'responses' => ['200' => ['$ref' => '#/components/responses/HtmlPage']],
                    ],
                ],
            ],
        ];

        return response()->json($spec);
    }

    /**
     * @param  array<string, array<string, mixed>>  $properties
     * @param  list<string>  $required
     * @return array<string, mixed>
     */
    private function formBody(array $properties, array $required = []): array
    {
        return [
            'required' => ! empty($required),
            'content' => [
                'application/x-www-form-urlencoded' => [
                    'schema' => [
                        'type' => 'object',
                        'required' => $required,
                        'properties' => $properties,
                    ],
                ],
            ],
        ];
    }
}
