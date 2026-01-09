# SIPWARGA - Sistem Informasi Pelayanan Warga


## Instalasi Cepat

1. **Extract & Copy**
   ```bash
   unzip sipwarga.zip -d /path/to/webserver/
   ```

2. **Create Database**
   ```sql
   CREATE DATABASE asiap_warga;
   ```

3. **Import Database**
   ```bash
   mysql -u root -p asiap_warga < assets/database/asiap_warga_complete.sql
   ```

4. **Configure**
   Edit `includes/config.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'asiap_warga');
   ```

5. **Setup Permissions**
   ```bash
   chmod -R 777 uploads/
   ```

6. **Access**
   ```
   http://localhost/sipwarga/
   ```

### 🔑 Default Admin
```
NIK:      1234567890123456
Password: admin123
```

---

## Keamanan

- Password encryption dengan bcrypt
- SQL injection prevention
- XSS protection
- CSRF token validation
- Session security
- File upload validation
- Role-based access control


## 🚀 API Overview

### Authentication
```http
POST /login.php
nik=1234567890123456&password=admin123
```

### Get Dashboard Stats
```http
GET /api/dashboard.php
Cookie: PHPSESSID=abc123
```

### Create Submission
```http
POST /api/pengajuan_surat.php
Content-Type: application/json

{
  "jenis_surat": "Surat Keterangan Domisili",
  "keperluan": "Keperluan bank"
}
```
## Troubleshooting

### Database Connection Failed
```php

// Check: includes/config.php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### Upload Not Working
```bash
chmod -R 777 uploads/
```

### Session Issues
```php
echo session_save_path(); // Check writable
```
