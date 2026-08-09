# Master Data Courier REST API - Laravel 12

Proyek ini adalah **RESTful API Master Data Kurir (Courier)** yang dibangun menggunakan **Laravel 12**. API ini menyediakan fungsionalitas CRUD lengkap, pencarian pintar (_case-insensitive multi-word search_), penyaringan multi-level, pengurutan fleksibel, serta pengujian otomatis (_automated testing_) dengan pengujian langsung ke database.

---

## 🌟 Fitur Utama

- **CRUD Master Data Kurir**: Endpoint lengkap `index`, `show`, `store`, `update`, dan `destroy`.
- **Advanced Querying di `GET /api/couriers`**:
    - 📄 **Pagination**: Hasil list dikembalikan menggunakan struktur pagination standar Laravel.
    - 🔤 **Default Sorting**: Secara bawaan (_default_) hasil diurutkan berdasarkan nama kurir (`full_name`) secara vertikal (A-Z).
    - 📅 **Override Sorting (Tanggal Didaftarkan)**: Pengguna frontend dapat meminta pengurutan berdasarkan tanggal pendaftaran (`created_at`) menggunakan query parameter `?sort_by=created_at&sort_dir=desc`.
    - 🔍 **Smart Multi-Word Search**: Pencarian nama kurir (contoh: `?search=budi+agung`) dapat mencocokkan kata secara parsial dan _case-insensitive_ dengan nama lengkap seperti _"Budiono Hadi Agung"_.
    - 🎯 **Multi-Level Filtering**: Opsi menyaring kurir berdasarkan level tertentu (skala Level 1-5), contoh: `?level=2,3`.
- **Validasi Input Ketat**: Menggunakan Form Request (`StoreCourierRequest` & `UpdateCourierRequest`) yang memastikan `level` berada pada skala 1-5 dan data bertipe valid.
- **Transformasi Response JSON**: Menggunakan `CourierResource` untuk menjaga konsistensi format data JSON.
- **Automated Feature Testing**: Meliputi unit/feature test lengkap yang memverifikasi penyimpanan data (`assertDatabaseHas`) dan penghapusan data (`assertDatabaseMissing`).

---

## 🛠️ Teknologi & Arsitektur

- **Framework**: Laravel 12.x
- **Bahasa**: PHP 8.4
- **Database**: PostgreSQL
- **Testing**: PHPUnit

---

## 🚀 Panduan Instalasi & Jalankan Project

### 1. Clone Repositori

```bash
git clone https://github.com/USERNAME/gradin-courier-project.git
cd gradin-courier-project
```

### 2. Install Dependensi Composer

```bash
composer install
```

### 3. Konfigurasi Environment File

Duplikat file `.env.example` menjadi `.env` lalu generate application key:

```bash
cp .env.example .env
php artisan key:generate
```

Sesuaikan konfigurasi database di file `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=gradin_courier
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

### 4. Jalankan Migration Database

```bash
php artisan migrate
```

### 5. Jalankan Development Server

```bash
php artisan serve
```

API akan berjalan pada `http://127.0.0.1:8000/api/couriers`.

---

## 📑 Dokumentasi API Endpoint

### Ringkasan Endpoint

| Method   | Endpoint             | Deskripsi                                                 |
| :------- | :------------------- | :-------------------------------------------------------- |
| `GET`    | `/api/couriers`      | Mengambil daftar kurir (Pagination, Search, Filter, Sort) |
| `GET`    | `/api/couriers/{id}` | Mengambil detail 1 kurir                                  |
| `POST`   | `/api/couriers`      | Menambahkan data kurir baru                               |
| `PUT`    | `/api/couriers/{id}` | Memperbarui data kurir                                    |
| `DELETE` | `/api/couriers/{id}` | Menghapus data kurir                                      |

---

### Detail & Contoh Request/Response API

#### 1. List Courier (`GET /api/couriers`)

Mengambil daftar kurir dengan opsi pagination, search, filter level, dan sorting.

**Query Parameters (Opsional):**

- `search` (string): Kata kunci nama (contoh: `?search=budi+agung`)
- `level` (string / array): Saring level kurir (contoh: `?level=2,3`)
- `sort_by` (string): `full_name` (default) atau `created_at`
- `sort_dir` (string): `asc` (default) atau `desc`
- `per_page` (integer): Jumlah item per halaman (default: 10)

**Contoh Request (cURL):**

```bash
curl -X GET "http://127.0.0.1:8000/api/couriers?search=budi+agung&level=2,3&sort_by=created_at&sort_dir=desc" \
  -H "Accept: application/json"
```

**Contoh Response (HTTP 200 OK):**

```json
{
    "data": [
        {
            "id": 1,
            "full_name": "Budiono Hadi Agung",
            "email": "budiono@example.com",
            "phone": "081234567890",
            "address": "Jl. Sudirman No. 12, Jakarta",
            "vechile_type": "Motor",
            "license_plate": "B 1234 ABC",
            "level": 3,
            "rating": 4.8,
            "task_status": "available",
            "courier_status": "active",
            "is_active": true,
            "created_at": "2026-08-09T10:00:00.000000Z",
            "updated_at": "2026-08-09T10:00:00.000000Z"
        }
    ],
    "links": {
        "first": "http://127.0.0.1:8000/api/couriers?page=1",
        "last": "http://127.0.0.1:8000/api/couriers?page=1"
    },
    "meta": {
        "current_page": 1,
        "total": 1,
        "per_page": 10
    }
}
```

---

#### 2. Detail Courier (`GET /api/couriers/{id}`)

**Contoh Response (HTTP 200 OK):**

```json
{
    "status": "success",
    "message": "Courier details retrieved successfully.",
    "data": {
        "id": 1,
        "full_name": "Budiono Hadi Agung",
        "email": "budiono@example.com",
        "phone": "081234567890",
        "address": "Jl. Sudirman No. 12, Jakarta",
        "vechile_type": "Motor",
        "license_plate": "B 1234 ABC",
        "level": 3,
        "rating": 4.8,
        "task_status": "available",
        "courier_status": "active",
        "is_active": true,
        "created_at": "2026-08-09T10:00:00.000000Z",
        "updated_at": "2026-08-09T10:00:00.000000Z"
    }
}
```

---

#### 3. Create Courier (`POST /api/couriers`)

**Request Body (JSON):**

```json
{
    "full_name": "Bambang Pamungkas",
    "email": "bambang@example.com",
    "phone": "081298765432",
    "address": "Jl. Merdeka No. 45, Jakarta",
    "vechile_type": "Motor",
    "license_plate": "B 9999 XYZ",
    "level": 2,
    "rating": 4.5
}
```

**Contoh Response (HTTP 201 Created):**

```json
{
    "status": "success",
    "message": "Courier successfully created.",
    "data": {
        "id": 2,
        "full_name": "Bambang Pamungkas",
        "email": "bambang@example.com",
        "phone": "081298765432",
        "address": "Jl. Merdeka No. 45, Jakarta",
        "vechile_type": "Motor",
        "license_plate": "B 9999 XYZ",
        "level": 2,
        "rating": 4.5,
        "task_status": "available",
        "courier_status": "active",
        "is_active": true,
        "created_at": "2026-08-09T10:05:00.000000Z",
        "updated_at": "2026-08-09T10:05:00.000000Z"
    }
}
```

---

#### 4. Update Courier (`PUT /api/couriers/{id}`)

**Request Body (JSON):**

```json
{
    "full_name": "Bambang Pamungkas Update",
    "level": 4
}
```

**Contoh Response (HTTP 200 OK):**

```json
{
    "status": "success",
    "message": "Courier successfully updated.",
    "data": {
        "id": 2,
        "full_name": "Bambang Pamungkas Update",
        "level": 4
    }
}
```

---

#### 5. Delete Courier (`DELETE /api/couriers/{id}`)

**Contoh Response (HTTP 200 OK):**

```json
{
    "status": "success",
    "message": "Courier successfully deleted."
}
```

---

## 🧪 Jalankan Automated Testing (PHPUnit)

Proyek ini dilengkapi dengan Feature Testing komprehensif yang menguji seluruh fungsionalitas API dan memastikan persistensi database.

Untuk menjalankan suite testing:

```bash
php artisan test
```

### Coverage Pengujian (`tests/Feature/CourierApiTest.php`):

- `test_can_list_couriers_with_default_sorting_by_name`: Memastikan default sorting A-Z.
- `test_can_sort_couriers_by_registered_date`: Memastikan override sort berdasarkan `created_at`.
- `test_can_search_courier_by_name_matching_partial_and_multi_word`: Memastikan pencarian `budi agung` mencocokkan `Budiono Hadi Agung`.
- `test_can_filter_couriers_by_specific_levels`: Memastikan penyaringan level `?level=2,3`.
- `test_can_show_single_courier_details`: Memastikan detail kurir tunggal.
- `test_can_store_new_courier_and_verify_in_database`: Memastikan penyimpanan data dan `assertDatabaseHas`.
- `test_store_fails_validation_when_level_is_invalid`: Memastikan penolakan validasi jika level tidak pada rentang 1-5.
- `test_can_update_courier_and_verify_in_database`: Memastikan update data dan `assertDatabaseHas`.
- `test_can_destroy_courier_and_verify_database_deletion`: Memastikan penghapusan data dan `assertDatabaseMissing`.

---

## 📁 Struktur Berkas Penting

```text
app/
├── Http/
│   ├── Controllers/
│   │   └── Api/
│   │       └── CourierController.php    # Logika REST API CRUD & Query Builder
│   ├── Requests/
│   │   ├── StoreCourierRequest.php      # Validasi input simpan kurir (Level 1-5)
│   │   └── UpdateCourierRequest.php     # Validasi input update kurir
│   └── Resources/
│       └── CourierResource.php          # Serialization JSON API Response
└── Models/
    └── Courier.php                      # Model Eloquent Kurir & Attribute Casts

database/
├── factories/
│   └── CourierFactory.php               # Factory untuk seeding/testing data kurir
└── migrations/
    └── 2026_08_09_101045_create_couriers_table.php  # Schema tabel couriers

routes/
└── api.php                              # Registrasi Route API (apiResource)

tests/
└── Feature/
    └── CourierApiTest.php               # Automated Feature Test Suite
```
