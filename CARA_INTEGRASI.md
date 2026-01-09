# Panduan Integrasi Frontend dengan Backend

## File-file yang Sudah Dibuat

### Backend API (folder api/)
1. `data_pribadi.php` - Manajemen data pribadi
2. `data_keluarga.php` - Manajemen data keluarga  
3. `riwayat_pengajuan.php` - Manajemen pengajuan surat
4. `dashboard.php` - Statistik dashboard
5. `data_warga.php` - Manajemen data warga (admin)

### Helper Files (folder includes/)
1. `config.php` - Konfigurasi database
2. `functions.php` - Helper functions

## Cara Menggunakan API

### 1. Data Pribadi

#### Get Data Pribadi (GET)
```javascript
fetch('../../api/data_pribadi.php?action=get')
  .then(res => res.json())
  .then(data => {
    if(data.success) {
      console.log(data.data); // Data pribadi user
    }
  });
```

#### Update Data Pribadi (POST)
```javascript
const formData = new FormData();
formData.append('action', 'update');
formData.append('username', 'Nama User');
formData.append('alamat', 'Alamat');
formData.append('umur', '25');
formData.append('pekerjaan', 'Programmer');
formData.append('ttl', 'Jakarta, 1998-01-01');
formData.append('jenis_kelamin', 'Laki-Laki');
formData.append('agama', 'Islam');

fetch('../../api/data_pribadi.php', {
  method: 'POST',
  body: formData
})
.then(res => res.json())
.then(data => {
  if(data.success) {
    alert('Data berhasil diperbarui');
  }
});
```

### 2. Data Keluarga

#### Get Data Keluarga (GET)
```javascript
fetch('../../api/data_keluarga.php?action=get')
  .then(res => res.json())
  .then(data => {
    if(data.success) {
      // Loop data keluarga
      data.data.forEach(anggota => {
        console.log(anggota);
      });
    }
  });
```

#### Tambah Anggota Keluarga (POST)
```javascript
const formData = new FormData();
formData.append('action', 'add');
formData.append('no_kk', '1234567890123456');
formData.append('nama', 'Nama Anggota');
formData.append('umur', '20');
formData.append('jenis_kelamin', 'Laki-Laki');
formData.append('status_keluarga', 'Anak');
formData.append('ttl', 'Jakarta, 2003-05-15');
formData.append('agama', 'Islam');
formData.append('pekerjaan', 'Pelajar');

fetch('../../api/data_keluarga.php', {
  method: 'POST',
  body: formData
})
.then(res => res.json())
.then(data => {
  if(data.success) {
    alert('Anggota keluarga berhasil ditambahkan');
  }
});
```

### 3. Riwayat Pengajuan

#### Get Riwayat (GET)
```javascript
fetch('../../api/riwayat_pengajuan.php?action=get')
  .then(res => res.json())
  .then(data => {
    if(data.success) {
      // Loop riwayat
      data.data.forEach(pengajuan => {
        console.log(pengajuan);
      });
    }
  });
```

#### Tambah Pengajuan (POST)
```javascript
const formData = new FormData();
formData.append('action', 'add');
formData.append('jenis_surat', 'surat_domisili');
formData.append('keperluan', 'Untuk keperluan administrasi');
formData.append('keterangan', 'Keterangan tambahan');

fetch('../../api/riwayat_pengajuan.php', {
  method: 'POST',
  body: formData
})
.then(res => res.json())
.then(data => {
  if(data.success) {
    alert('Pengajuan berhasil diajukan');
  }
});
```

#### Update Status (Admin - POST)
```javascript
const formData = new FormData();
formData.append('action', 'update_status');
formData.append('id_riwayat', '1');
formData.append('status', 'selesai'); // pending, diproses, selesai, ditolak
formData.append('catatan_admin', 'Surat sudah selesai diproses');

fetch('../../api/riwayat_pengajuan.php', {
  method: 'POST',
  body: formData
})
.then(res => res.json())
.then(data => {
  if(data.success) {
    alert('Status berhasil diperbarui');
  }
});
```

### 4. Dashboard Statistik

#### Get Stats Warga (GET)
```javascript
fetch('../../api/dashboard.php?action=stats_warga')
  .then(res => res.json())
  .then(data => {
    if(data.success) {
      console.log(data.data.total_keluarga);
      console.log(data.data.total_pengajuan);
      console.log(data.data.profile_complete);
    }
  });
```

#### Get Stats Admin (GET)
```javascript
fetch('../../api/dashboard.php?action=stats_admin')
  .then(res => res.json())
  .then(data => {
    if(data.success) {
      console.log(data.data.total_warga);
      console.log(data.data.total_pengajuan);
      console.log(data.data.pengajuan_pending);
    }
  });
```

### 5. Data Warga (Admin Only)

#### Get All Warga (GET)
```javascript
fetch('../../api/data_warga.php?action=get_all')
  .then(res => res.json())
  .then(data => {
    if(data.success) {
      data.data.forEach(warga => {
        console.log(warga);
      });
    }
  });
```

#### Search Warga (GET)
```javascript
const params = new URLSearchParams({
  action: 'search',
  search: 'keyword',
  jenis_kelamin: 'Laki-Laki',
  agama: 'Islam',
  umur_min: 20,
  umur_max: 40
});

fetch('../../api/data_warga.php?' + params)
  .then(res => res.json())
  .then(data => {
    if(data.success) {
      // Display filtered results
    }
  });
```

## Contoh Implementasi Lengkap

### Halaman Data Pribadi
```javascript
// Load data saat halaman dimuat
window.addEventListener('DOMContentLoaded', function() {
  loadDataPribadi();
});

function loadDataPribadi() {
  fetch('../../api/data_pribadi.php?action=get')
    .then(res => res.json())
    .then(data => {
      if(data.success) {
        // Isi form dengan data
        document.getElementById('username').value = data.data.username || '';
        document.getElementById('nik').value = data.data.nik || '';
        document.getElementById('alamat').value = data.data.alamat || '';
        document.getElementById('umur').value = data.data.umur || '';
        document.getElementById('pekerjaan').value = data.data.pekerjaan || '';
        document.getElementById('ttl').value = data.data.ttl || '';
        document.getElementById('jenis_kelamin').value = data.data.jenis_kelamin || '';
        document.getElementById('agama').value = data.data.agama || '';
      }
    })
    .catch(err => console.error(err));
}

// Submit form
document.getElementById('formDataPribadi').addEventListener('submit', function(e) {
  e.preventDefault();
  
  const formData = new FormData(this);
  formData.append('action', 'update');
  
  fetch('../../api/data_pribadi.php', {
    method: 'POST',
    body: formData
  })
  .then(res => res.json())
  .then(data => {
    if(data.success) {
      alert('Data berhasil diperbarui!');
      loadDataPribadi(); // Reload data
    } else {
      alert('Error: ' + data.message);
    }
  })
  .catch(err => {
    alert('Terjadi kesalahan: ' + err);
  });
});
```

## Tips Integrasi

1. **Selalu cek response.success** sebelum menggunakan data
2. **Gunakan try-catch** untuk error handling
3. **Tampilkan loading indicator** saat fetch data
4. **Validate input** di frontend sebelum kirim ke backend
5. **Gunakan FormData** untuk POST request
6. **Reload data** setelah berhasil update/delete/create

## Response Format

Semua API mengembalikan format JSON:
```json
{
  "success": true/false,
  "message": "Pesan sukses/error",
  "data": {} // Data hasil query ( ini hanya opsional)
}
```
