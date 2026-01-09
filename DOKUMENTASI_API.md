# DOKUMENTASI API 
## Autentikasi

Semua endpoint API memerlukan autentikasi melalui session. User harus login terlebih dahulu.

### Headers
```
Cookie: PHPSESSID=<session_id>
```

### Session Variables
```php
$_SESSION['id_user']   // ID user
$_SESSION['nik']       // NIK user
$_SESSION['role']      // 'admin' atau 'user'
$_SESSION['username']  // Username
$_SESSION['status']    // 'active', 'inactive', 'pending'
```

---

## 📊 Dashboard

**Endpoint:** `GET /api/dashboard.php`

**Deskripsi:** Mendapatkan statistik dashboard untuk admin dan user

**Permission:** Admin & User (data berbeda per role)

### Response (Admin)
```json
{
  "success": true,
  "data": {
    "stats": {
      "total_warga": 150,
      "total_warga_aktif": 140,
      "total_warga_pending": 5,
      "total_keluarga": 50,
      "total_pengajuan": 200,
      "pengajuan_pending": 10,
      "pengajuan_diproses": 15,
      "pengajuan_disetujui": 150,
      "pengajuan_ditolak": 25,
      "registrasi_minggu_ini": 3
    },
    "recent_pengajuan": [],
    "pending_users": [],
    "demographics": {
      "gender": [],
      "age": []
    },
    "monthly_registrations": []
  }
}
```

### Response (User)
```json
{
  "success": true,
  "data": {
    "stats": {
      "total_pengajuan": 5,
      "pengajuan_pending": 1,
      "pengajuan_diproses": 2,
      "pengajuan_disetujui": 2,
      "pengajuan_ditolak": 0,
      "total_anggota_keluarga": 4,
      "profile_completed": true
    },
    "recent_pengajuan": [],
    "profile": {},
    "data_pribadi": {},
    "ketua_rt_rw": []
  }
}
```

---

## Data Pribadi

**Base URL:** `/api/data_pribadi.php`

**Permission:** User (own data), Admin (all data)

### 1. Get Data Pribadi
**Method:** `GET`

**Query Parameters:**
- `nik` (optional, admin only) - NIK warga yang ingin dilihat

**Response:**
```json
{
  "success": true,
  "data": {
    "id_pribadi": 1,
    "nik": "1234567890123456",
    "nama_lengkap": "John Doe",
    "tempat_lahir": "Jakarta",
    "tanggal_lahir": "1990-01-01",
    "jenis_kelamin": "Laki-laki",
    "agama": "Islam",
    "status_perkawinan": "Kawin",
    "pekerjaan": "Pegawai Swasta",
    "pendidikan_terakhir": "S1",
    "kewarganegaraan": "WNI",
    "golongan_darah": "A"
  }
}
```

### 2. Create Data Pribadi
**Method:** `POST`

**Request Body:**
```json
{
  "nama_lengkap": "John Doe",
  "tempat_lahir": "Jakarta",
  "tanggal_lahir": "1990-01-01",
  "jenis_kelamin": "Laki-laki",
  "agama": "Islam",
  "status_perkawinan": "Kawin",
  "pekerjaan": "Pegawai Swasta",
  "pendidikan_terakhir": "S1",
  "kewarganegaraan": "WNI",
  "golongan_darah": "A"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Data pribadi berhasil disimpan",
  "id": 1
}
```

### 3. Update Data Pribadi
**Method:** `PUT`

**Request Body:**
```json
{
  "nama_lengkap": "John Doe Updated",
  "pekerjaan": "Wiraswasta"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Data pribadi berhasil diupdate"
}
```

---

## 👨‍👩‍👧‍👦 Data Keluarga

**Base URL:** `/api/data_keluarga.php`

**Permission:** User (own data), Admin (all data)

### 1. Get Data Keluarga
**Method:** `GET`

**Query Parameters:**
- `id` (optional) - ID keluarga spesifik
- `nik` (optional, admin only) - NIK kepala keluarga

**Response (List):**
```json
{
  "success": true,
  "data": [
    {
      "id_keluarga": 1,
      "nik_kepala": "1234567890123456",
      "no_kk": "1234567890123456",
      "nik_anggota": "9876543210987654",
      "nama_anggota": "Jane Doe",
      "hubungan_keluarga": "Istri",
      "tempat_lahir": "Jakarta",
      "tanggal_lahir": "1992-01-01",
      "jenis_kelamin": "Perempuan",
      "agama": "Islam",
      "pekerjaan": "Ibu Rumah Tangga",
      "pendidikan": "SMA",
      "status_perkawinan": "Kawin"
    }
  ],
  "total": 4
}
```

### 2. Create Data Keluarga
**Method:** `POST`

**Request Body:**
```json
{
  "no_kk": "1234567890123456",
  "nik_anggota": "9876543210987654",
  "nama_anggota": "Jane Doe",
  "hubungan_keluarga": "Istri",
  "tempat_lahir": "Jakarta",
  "tanggal_lahir": "1992-01-01",
  "jenis_kelamin": "Perempuan",
  "agama": "Islam",
  "pekerjaan": "Ibu Rumah Tangga",
  "pendidikan": "SMA",
  "status_perkawinan": "Kawin"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Data keluarga berhasil ditambahkan",
  "id": 1
}
```

### 3. Update Data Keluarga
**Method:** `PUT`

**Request Body:**
```json
{
  "id_keluarga": 1,
  "pekerjaan": "Pegawai Swasta"
}
```

### 4. Delete Data Keluarga
**Method:** `DELETE`

**Query Parameters:**
- `id` (required) - ID keluarga yang akan dihapus

**Response:**
```json
{
  "success": true,
  "message": "Data keluarga berhasil dihapus"
}
```

---

## Pengajuan Surat

**Base URL:** `/api/pengajuan_surat.php`

**Permission:** User (own data), Admin (all data + processing)

### 1. Get Pengajuan
**Method:** `GET`

**Query Parameters:**
- `id` (optional) - ID pengajuan spesifik
- `status` (optional) - Filter by status: pending, diproses, disetujui, ditolak
- `nik` (optional, admin only) - Filter by NIK
- `limit` (optional) - Limit results

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id_pengajuan": 1,
      "nik": "1234567890123456",
      "username": "John Doe",
      "alamat": "Jl. Contoh No. 123",
      "no_hp": "081234567890",
      "jenis_surat": "Surat Keterangan Domisili",
      "keperluan": "Keperluan bank",
      "keterangan": "Segera",
      "file_pendukung": "file123.pdf",
      "status": "pending",
      "catatan_admin": null,
      "file_hasil": null,
      "tanggal_pengajuan": "2026-01-09 10:00:00",
      "tanggal_proses": null,
      "tanggal_selesai": null,
      "diproses_oleh": null
    }
  ],
  "stats": {
    "total": 5,
    "pending": 2,
    "diproses": 1,
    "disetujui": 1,
    "ditolak": 1
  }
}
```

### 2. Create Pengajuan
**Method:** `POST`

**Content-Type:** `multipart/form-data` (jika ada file) atau `application/json`

**Request Body:**
```json
{
  "jenis_surat": "Surat Keterangan Domisili",
  "keperluan": "Keperluan bank",
  "keterangan": "Segera"
}
```

**With File:**
```
POST /api/pengajuan_surat.php
Content-Type: multipart/form-data

jenis_surat: "Surat Keterangan Domisili"
keperluan: "Keperluan bank"
keterangan: "Segera"
file_pendukung: [binary file]
```

**Response:**
```json
{
  "success": true,
  "message": "Pengajuan surat berhasil dikirim",
  "id": 1
}
```

### 3. Update/Process Pengajuan (Admin Only)
**Method:** `PUT`

**Request Body:**
```json
{
  "id_pengajuan": 1,
  "status": "diproses",
  "catatan_admin": "Sedang diproses"
}
```

**Approve with file:**
```
PUT /api/pengajuan_surat.php
Content-Type: multipart/form-data

id_pengajuan: 1
status: "disetujui"
catatan_admin: "Surat telah disetujui"
file_hasil: [binary PDF file]
```

### 4. Delete Pengajuan
**Method:** `DELETE`

**Query Parameters:**
- `id` (required) - ID pengajuan

**Note:** Hanya pengajuan dengan status pending/ditolak yang bisa dihapus

---

## Data Warga (Admin)

**Base URL:** `/api/data_warga.php`

**Permission:** Admin Only

### 1. Get Data Warga
**Method:** `GET`

**Query Parameters:**
- `nik` (optional) - Get specific warga
- `status` (optional) - Filter by status
- `role` (optional) - Filter by role
- `rt` (optional) - Filter by RT
- `rw` (optional) - Filter by RW
- `search` (optional) - Search by NIK, username, or nama
- `limit` (optional) - Limit results

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id_user": 1,
      "nik": "1234567890123456",
      "username": "John Doe",
      "email": "john@example.com",
      "no_hp": "081234567890",
      "alamat": "Jl. Contoh No. 123",
      "rt": "001",
      "rw": "001",
      "umur": 30,
      "role": "user",
      "status": "active",
      "nama_lengkap": "John Doe",
      "jenis_kelamin": "Laki-laki",
      "agama": "Islam",
      "pekerjaan": "Pegawai Swasta",
      "created_at": "2026-01-01 10:00:00"
    }
  ],
  "total": 150
}
```

### 2. Create Warga
**Method:** `POST`

**Request Body:**
```json
{
  "nik": "1234567890123456",
  "username": "John Doe",
  "password": "password123",
  "email": "john@example.com",
  "no_hp": "081234567890",
  "alamat": "Jl. Contoh No. 123",
  "rt": "001",
  "rw": "001",
  "kelurahan": "Kelurahan Contoh",
  "kecamatan": "Kecamatan Contoh",
  "umur": 30,
  "role": "user",
  "status": "active"
}
```

### 3. Update Warga
**Method:** `PUT`

**Request Body:**
```json
{
  "nik": "1234567890123456",
  "username": "John Doe Updated",
  "status": "active",
  "password": "newpassword123"
}
```

### 4. Delete Warga
**Method:** `DELETE`

**Query Parameters:**
- `nik` (required) - NIK warga yang akan dihapus

**Note:** Tidak bisa menghapus akun admin

---

## Ketua RT/RW

**Base URL:** `/api/ketua_rt.php`

**Permission:** All users (read), Admin (write)

### 1. Get Ketua RT/RW
**Method:** `GET`

**Query Parameters:**
- `id` (optional) - Get specific ketua
- `status` (optional) - Filter by status
- `rt` (optional) - Filter by RT
- `rw` (optional) - Filter by RW

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id_ketua": 1,
      "nik": "1234567890123456",
      "nama": "Pak RT",
      "jabatan": "Ketua RT",
      "rt": "001",
      "rw": "001",
      "alamat": "Jl. Contoh No. 1",
      "no_hp": "081234567890",
      "periode_mulai": "2024-01-01",
      "periode_selesai": "2027-01-01",
      "status": "active",
      "foto": "photo123.jpg"
    }
  ],
  "total": 5
}
```

### 2. Create Ketua RT/RW (Admin Only)
**Method:** `POST`

**Content-Type:** `multipart/form-data` (with photo) or `application/json`

**Request Body:**
```json
{
  "nik": "1234567890123456",
  "nama": "Pak RT",
  "jabatan": "Ketua RT",
  "rt": "001",
  "rw": "001",
  "alamat": "Jl. Contoh No. 1",
  "no_hp": "081234567890",
  "periode_mulai": "2024-01-01",
  "periode_selesai": "2027-01-01",
  "status": "active"
}
```

### 3. Update Ketua RT/RW (Admin Only)
**Method:** `PUT`

### 4. Delete Ketua RT/RW (Admin Only)
**Method:** `DELETE`

---

## Verifikasi Akun

**Base URL:** `/api/verifikasi_akun.php`

**Permission:** Admin Only

### 1. Get Pending Verifications
**Method:** `GET`

**Query Parameters:**
- `nik` (optional) - Get specific pending user

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id_user": 10,
      "nik": "9876543210987654",
      "username": "New User",
      "email": "newuser@example.com",
      "alamat": "Jl. Baru No. 456",
      "status": "pending",
      "created_at": "2026-01-09 08:00:00"
    }
  ],
  "total": 5
}
```

### 2. Verify/Reject User
**Method:** `PUT`

**Request Body:**
```json
{
  "nik": "9876543210987654",
  "status": "active",
  "catatan": "Akun disetujui"
}
```

**Status values:**
- `active` - Approve user
- `inactive` - Reject user

**Response:**
```json
{
  "success": true,
  "message": "Akun berhasil diaktifkan"
}
```

---

## Riwayat Administrasi

**Base URL:** `/api/riwayat.php`

**Permission:** User (own data), Admin (all data)

### Get Riwayat
**Method:** `GET`

**Query Parameters:**
- `id` (optional) - Get specific record
- `nik` (optional, admin only) - Get riwayat for specific NIK
- `dari` (optional) - Start date (YYYY-MM-DD)
- `sampai` (optional) - End date (YYYY-MM-DD)
- `jenis` (optional) - Filter by jenis_kegiatan (partial match)
- `limit` (optional) - Limit results

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id_riwayat": 1,
      "nik": "1234567890123456",
      "username": "John Doe",
      "jenis_kegiatan": "Pengajuan Surat Domisili",
      "keterangan": "Status: Pending",
      "tanggal_kegiatan": "2026-01-09 10:00:00"
    }
  ],
  "total": 25
}
```

---

## pengaturan Profil

**Base URL:** `/api/pengaturan.php`

**Permission:** User (own data)

### 1. Get Profile
**Method:** `GET`

**Response:**
```json
{
  "success": true,
  "data": {
    "id_user": 1,
    "nik": "1234567890123456",
    "username": "John Doe",
    "email": "john@example.com",
    "no_hp": "081234567890",
    "alamat": "Jl. Contoh No. 123",
    "rt": "001",
    "rw": "001",
    "kelurahan": "Kelurahan Contoh",
    "kecamatan": "Kecamatan Contoh",
    "umur": 30,
    "foto_profil": "photo123.jpg"
  }
}
```

### 2. Update Profile
**Method:** `PUT`

**Content-Type:** `multipart/form-data` (with photo) or `application/json`

**Request Body:**
```json
{
  "username": "John Doe Updated",
  "email": "john.new@example.com",
  "no_hp": "081234567899",
  "alamat": "Jl. Baru No. 456"
}
```

**Change Password:**
```json
{
  "password_lama": "oldpassword123",
  "password_baru": "newpassword123",
  "password_konfirmasi": "newpassword123"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Profil berhasil diupdate"
}
```

---

## Error Responses

All API endpoints return consistent error responses:

```json
{
  "success": false,
  "message": "Error message here"
}
```

### HTTP Status Codes
- `200` - Success
- `400` - Bad Request (validation error)
- `401` - Unauthorized (not logged in)
- `403` - Forbidden (insufficient permission)
- `404` - Not Found
- `405` - Method Not Allowed
- `500` - Internal Server Error

---

## File Upload

### Supported File Types
- **Documents:** pdf, doc, docx
- **Images:** jpg, jpeg, png

### Max File Size
5MB (configurable in `includes/config.php`)

### Upload Directory
`/uploads/` (relative to root)

### File Naming
Files are automatically renamed with format:
```
{uniqueid}_{timestamp}.{extension}
```

Example: `5f8a7b3c_1704787200.pdf`

---

## Testing API

### Using cURL

**GET Request:**
```bash
curl -X GET "http://localhost/sipwarga/api/dashboard.php" \
  -H "Cookie: PHPSESSID=your_session_id"
```

**POST Request:**
```bash
curl -X POST "http://localhost/sipwarga/api/data_pribadi.php" \
  -H "Cookie: PHPSESSID=your_session_id" \
  -H "Content-Type: application/json" \
  -d '{"nama_lengkap":"John Doe","jenis_kelamin":"Laki-laki","agama":"Islam"}'
```

**PUT Request:**
```bash
curl -X PUT "http://localhost/sipwarga/api/data_pribadi.php" \
  -H "Cookie: PHPSESSID=your_session_id" \
  -H "Content-Type: application/json" \
  -d '{"pekerjaan":"Wiraswasta"}'
```

**DELETE Request:**
```bash
curl -X DELETE "http://localhost/sipwarga/api/data_keluarga.php?id=1" \
  -H "Cookie: PHPSESSID=your_session_id"
```