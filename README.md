# Employee Management Backend API

## 📂 Struktur Tabel Database

### `positions`
| Kolom      | Tipe Data | Keterangan          |
|------------|-----------|---------------------|
| id         | int       | Primary key         |
| name       | string    | Nama jabatan        |
| created_at | timestamp |                     |
| updated_at | timestamp |                     |

### `employees`
| Kolom       | Tipe Data | Keterangan                  |
|-------------|-----------|-----------------------------|
| id          | int       | Primary key                 |
| name        | string    | Nama karyawan               |
| email       | string    | Unik                        |
| phone       | string    | Nomor HP                    |
| address     | text      | Alamat lengkap              |
| position_id | int       | Foreign key ke `positions`  |
| created_at  | timestamp |                             |
| updated_at  | timestamp |                             |

### `attendances`
| Kolom       | Tipe Data | Keterangan                       |
|-------------|-----------|----------------------------------|
| id          | int       | Primary key                      |
| employee_id | int       | Foreign key ke `employees`       |
| date        | date      | Tanggal absensi                  |
| status      | enum      | hadir / izin / sakit / alfa      |
| created_at  | timestamp |                                  |
| updated_at  | timestamp |                                  |

---

## ⚙️ Instalasi

1.  Clone repository  
    ```bash
    git clone https://github.com/your-company/employee-api.git
    cd employee-api
    ```

2.  Copy `.env.example` → `.env`
    ```bash
    cp .env.example .env
    ```

3.  Generate application key
    ```bash
    php artisan key:generate
    ```


4.  Setup database di `.env`, lalu jalankan migrasi:
    ```bash
    php artisan migrate
    ```

5.  (Opsional) Jalankan seeder:
    ```bash
    php artisan db:seed --class=UserSeeder
    ```

6.  Jalankan server lokal:
    ```bash
    php artisan serve
    ```

---

## Autentikasi (Laravel Sanctum + Breeze API)

Gunakan endpoint berikut untuk autentikasi:

*   **Register**
    `POST /api/register`
    Body (JSON):
    ```json
    {
      "name": "Admin User",
      "email": "admin@example.com",
      "password": "password"
    }
    ```

*   **Login**
    `POST /api/login`
    Body (JSON):
    ```json
    {
      "email": "admin@example.com",
      "password": "password"
    }
    ```
    Response: token Sanctum.
    Gunakan token ini di Postman:
    ```
    Authorization: Bearer <token>
    ```

---

## Endpoint Utama

### Positions
* `GET /api/positions` → list jabatan
* `POST /api/positions` → tambah jabatan
* `GET /api/positions/{id}` → detail jabatan
* `PUT /api/positions/{id}` → update jabatan
* `DELETE /api/positions/{id}` → hapus jabatan

### Employees
* `GET /api/employees` → list karyawan (dengan jabatan)
* `POST /api/employees` → tambah karyawan
* `GET /api/employees/{id}` → detail karyawan
* `PUT /api/employees/{id}` → update karyawan
* `DELETE /api/employees/{id}` → hapus karyawan

### Attendances
* `GET /api/attendances` → list absensi
* `POST /api/attendances` → input absensi
* `GET /api/attendances/{id}` → detail absensi
* `PUT /api/attendances/{id}` → update absensi
* `DELETE /api/attendances/{id}` → hapus absensi

---

## Sample Request (Postman)

**Tambah Jabatan**
```
POST /api/positions
Authorization: Bearer <token>
Content-Type: application/json

{
  "name": "Supervisor"
}
```

**Tambah Karyawan**
```
POST /api/employees
Authorization: Bearer <token>
Content-Type: application/json

{
  "name": "Budi",
  "email": "budi@example.com",
  "phone": "08123456789",
  "address": "Jl. Merdeka No. 10",
  "position_id": 1
}
```

**Tambah Karyawan**
```
POST /api/attendances
Authorization: Bearer <token>
Content-Type: application/json

{
  "employee_id": 1,
  "date": "2025-09-27",
  "status": "hadir"
}
```

## Dummy Login
Gunakan akun dummy berikut untuk uji coba:
```
Email: admin@example.com
Password: password
```