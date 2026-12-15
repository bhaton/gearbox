# PROJECT BLUEPRINT — GEARBOX
**Judul Proyek:** Sistem Informasi Penyewaan Peralatan Kamera dan Event Berbasis Web (GEARBOX)
**Mata Kuliah:** Manajemen Proyek Perangkat Lunak (Program Studi Sistem Informasi, Universitas Pamulang)
**Stack Teknologi:** Laravel 12, PHP 8.2+, Blade + Tailwind CSS, MySQL (`gearbox_db`)

---

## 1. Aktor & Pembatasan Hak Akses (2 Role)
1. **Customer (`role = 'customer'`):**
   - Registrasi akun baru, Login, dan Logout.
   - Melihat halaman Beranda, Katalog Peralatan (pencarian & filter kategori), serta Detail Peralatan.
   - Mengajukan penyewaan peralatan (memilih `rental_date` dan `due_date`).
   - Melihat Dashboard Customer (statistik ringkasan) dan Riwayat Penyewaan Saya.
   - Mengelola Profil Saya (nama, email, nomor telepon, foto profil).
2. **Admin (`role = 'admin'`):**
   - Login dan Logout ke Panel Administrator.
   - Melihat Dashboard Admin (ringkasan total alat, unit tersedia, kategori, customer, dan status penyewaan).
   - Mengelola Data Peralatan (Tambah, Edit, Hapus, Upload Foto Unit, Manajemen Stok).
   - Mengelola Kategori Peralatan (Tambah, Edit, Hapus — ditolak jika masih terikat data peralatan).
   - Mengelola Transaksi Penyewaan: Menyetujui (`approved`), Menolak (`rejected` + stok otomatis kembali +1), dan Mengonfirmasi Pengembalian (`returned` + catat `return_date` + stok otomatis kembali +1).
   - Melihat dan Mencetak Laporan Penyewaan (filter rentang tanggal, status, dan kata kunci).

---

## 2. Struktur Basis Data (4 Tabel Utama — `gearbox_db`)

### Tabel 1: `users`
| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigint unsigned` | Primary Key |
| `name` | `varchar(255)` | Nama lengkap pengguna |
| `email` | `varchar(255)` | Unique email untuk login |
| `phone` | `varchar(30)`, nullable | Nomor telepon / WhatsApp |
| `avatar` | `varchar(255)`, nullable | Path foto profil |
| `email_verified_at` | `timestamp`, nullable | Waktu verifikasi email |
| `password` | `varchar(255)` | Password terenkripsi (bcrypt) |
| `role` | `enum('admin','customer')` | Default `'customer'` |
| `remember_token` | `varchar(100)`, nullable | Token sesi |
| `created_at`, `updated_at` | `timestamp` | Timestamps |

### Tabel 2: `categories`
| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigint unsigned` | Primary Key |
| `name` | `varchar(255)` | Nama kategori alat |
| `description` | `text`, nullable | Deskripsi kategori |
| `created_at`, `updated_at` | `timestamp` | Timestamps |

### Tabel 3: `equipments`
| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigint unsigned` | Primary Key |
| `category_id` | `bigint unsigned` | Foreign Key -> `categories.id` (`restrictOnDelete`) |
| `name` | `varchar(255)` | Nama peralatan kamera / event |
| `brand` | `varchar(255)` | Merk peralatan |
| `daily_rate` | `unsignedInteger` | Tarif sewa per hari (Rupiah) |
| `image` | `varchar(255)`, nullable | Path foto peralatan |
| `specifications` | `text`, nullable | Spesifikasi & kelengkapan unit |
| `stock` | `unsignedInteger` | Jumlah unit tersedia |
| `created_at`, `updated_at` | `timestamp` | Timestamps |

### Tabel 4: `rentals`
| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigint unsigned` | Primary Key |
| `user_id` | `bigint unsigned` | Foreign Key -> `users.id` (`cascadeOnDelete`) |
| `equipment_id` | `bigint unsigned` | Foreign Key -> `equipments.id` (`restrictOnDelete`) |
| `rental_date` | `date` | Tanggal mulai sewa |
| `due_date` | `date` | Batas tanggal pengembalian |
| `return_date` | `date`, nullable | Tanggal aktual dikembalikan |
| `status` | `enum('pending','approved','rejected','returned')` | Status transaksi (default `'pending'`) |
| `created_at`, `updated_at` | `timestamp` | Timestamps |

---

## 3. Daftar 12 Kebutuhan Fungsional (Acuan UML & Black Box Testing)
1. Registrasi akun (Customer)
2. Login dan logout (Customer & Admin)
3. Melihat dashboard customer (Customer)
4. Melihat katalog peralatan (Customer)
5. Melihat detail peralatan (Customer)
6. Mengajukan penyewaan (Customer)
7. Melihat riwayat penyewaan (Customer)
8. Mengelola data peralatan (Admin)
9. Mengelola kategori peralatan (Admin)
10. Menyetujui/menolak penyewaan (Admin)
11. Mengonfirmasi pengembalian (Admin)
12. Melihat dan mencetak laporan + Pembatasan hak akses (Admin & Keduanya)
