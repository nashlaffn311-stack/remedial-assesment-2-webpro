# SmartFlood Sensor
**Sistem Monitoring Ketinggian Air Sungai – Smart City**

## Cara Instalasi

### 1. Copy Project
Salin folder `smartflood_sensor` ke `C:/xampp/htdocs/`

### 2. Import Database
1. Buka `http://localhost/phpmyadmin`
2. Klik **Import** → pilih file `database/smartflood_sensor.sql`
3. Klik **Go**

### 3. Konfigurasi Database (jika perlu)
Edit file `config/database.php`:
```php
define('DB_USER', 'root');   // username MySQL
define('DB_PASS', '');       // password MySQL (kosong jika default XAMPP)
```

### 4. Jalankan Aplikasi
Buka: `http://localhost/smartflood_sensor`

---

## Akun Demo
- Email: `admin@demo.com`
- Password: `password`

---

## Struktur MVC
```
smartflood_sensor/
├── api/                  ← RESTful API endpoint
│   ├── index.php
│   └── .htaccess
├── Assets/
│   ├── css/style.css     ← Tema utama
│   └── js/
├── config/
│   └── database.php      ← Konfigurasi DB
├── Controllers/
│   ├── AuthController.php
│   ├── DashboardController.php
│   └── MonitoringController.php
├── database/
│   └── smartflood_sensor.sql  ← File SQL
├── Models/
│   ├── UserModel.php
│   └── MonitoringModel.php
├── Uploads/              ← Foto bukti disimpan di sini
├── Views/
│   ├── auth/
│   │   ├── login.php
│   │   └── register.php
│   ├── dashboard/
│   │   └── index.php
│   ├── layouts/
│   │   └── sidebar.php
│   └── monitoring/
│       ├── index.php
│       ├── create.php
│       └── edit.php
├── .htaccess
└── index.php             ← Front Controller / Router
```

---

## RESTful API Endpoints

| Method | Endpoint | Keterangan |
|--------|----------|------------|
| GET    | `/api/monitoring` | Semua data |
| GET    | `/api/monitoring/{id}` | Detail satu data |
| POST   | `/api/monitoring` | Tambah data baru |
| PUT    | `/api/monitoring/{id}` | Update data |
| DELETE | `/api/monitoring/{id}` | Hapus data |

### Contoh Request Body (POST/PUT – JSON)
```json
{
  "user_id": 1,
  "lokasi_sungai": "Sungai Citarum",
  "waktu_pengukuran": "2024-12-01 08:00:00",
  "tinggi_air": 75,
  "deskripsi": "Air mulai naik akibat hujan deras semalam",
  "foto_bukti": "api_upload.jpg"
}
```

---

## Logika Status Banjir (Otomatis)
| Tinggi Air | Status |
|------------|--------|
| 0 – 50 cm | ✅ Aman |
| 51 – 100 cm | ⚠️ Waspada |
| > 100 cm | 🚨 Bahaya |
