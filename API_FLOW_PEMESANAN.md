# Flow API untuk Pelanggan Memesan

Dokumentasi ini menjelaskan alur lengkap API untuk seorang pelanggan yang ingin memesan di restoran.

> **📌 Status: FULLY IMPLEMENTED** ✅
> Semua endpoint sudah diimplementasikan dan siap digunakan. Lihat dokumentasi testing di `API_TESTING_GUIDE.md` untuk panduan lengkap testing.

## Overview Flow

```
1. Pelanggan Registrasi/Masuk
2. Melihat Daftar Menu
3. Membuat Pesanan Baru (Draft)
4. Menambah Item ke Pesanan
5. Checkout/Confirm Pesanan
6. Melihat Status Pesanan
```

---

## 1. Registrasi/Masuk Pelanggan

### Endpoint: POST `/api/create`

Pelanggan mendaftar dengan informasi dasar mereka.

**Request Body:**
```json
{
  "nama_pelanggan": "Budi Santoso",
  "nomor_meja": "5",
  "no_telepon": "081234567890"
}
```

**Response Success (201):**
```json
{
  "id_pelanggan": 6,
  "nama_pelanggan": "Budi Santoso",
  "nomor_meja": "5",
  "no_telepon": "081234567890",
  "created_at": "2026-01-10T10:30:00.000000Z",
  "updated_at": "2026-01-10T10:30:00.000000Z"
}
```

**Simpan `id_pelanggan` untuk penggunaan di request berikutnya**

---

## 2. Melihat Daftar Menu

### Endpoint: GET `/api/menu/get`

Menampilkan semua menu yang tersedia.

**Response Success (200):**
```json
[
  {
    "id_menu": 1,
    "nama_menu": "Nasi Goreng",
    "harga": 35000,
    "id_kategori": 1,
    "kategori": "Makanan"
  },
  {
    "id_menu": 2,
    "nama_menu": "Mie Goreng",
    "harga": 30000,
    "id_kategori": 1,
    "kategori": "Makanan"
  },
  {
    "id_menu": 4,
    "nama_menu": "Es Jeruk",
    "harga": 8000,
    "id_kategori": 2,
    "kategori": "Minuman"
  }
]
```

### Endpoint: GET `/api/menu/get/{id_menu}`

Melihat detail menu spesifik.

**Request:**
```
GET /api/menu/get/1
```

**Response Success (200):**
```json
{
  "id_menu": 1,
  "nama_menu": "Nasi Goreng",
  "harga": 35000,
  "id_kategori": 1,
  "kategori": "Makanan"
}
```

---

## 3. Membuat Pesanan Baru (Draft)

### Endpoint: POST `/api/pesanan/create` ✅ SUDAH DIIMPLEMENTASIKAN

Membuat pesanan baru dengan status "Draft".

**Request Body:**
```json
{
  "id_pelanggan": 6,
  "tanggal_pesanan": "2026-01-10T10:35:00",
  "total_bayar": 0,
  "status_pesanan": "Draft"
}
```

**Response Success (201):**
```json
{
  "id_pesanan": 10,
  "id_pelanggan": 6,
  "tanggal_pesanan": "2026-01-10T10:35:00",
  "total_bayar": 0,
  "status_pesanan": "Draft"
}
```

---

## 4. Menambah Item ke Pesanan

Untuk ini, kita perlu table `detail_pesanan` yang menghubungkan pesanan dengan menu items. Struktur tabel:

```sqltabel `detail_pesanan` sudah tersedia di database. Struktur tabel:

```sql
CREATE TABLE detail_pesanan (
  id INT PRIMARY KEY AUTO_INCREMENT,
  id_pesanan INT NOT NULL,
  id_menu INT NOT NULL,
  jumlah INT NOT NULL,
  catatan_khusus VARCHAR(255),
  FOREIGN KEY (id_pesanan) REFERENCES pesanan(id_pesanan) ON DELETE CASCADE,
  FOREIGN KEY (id_menu) REFERENCES menu(id_menu) ON DELETE CASCADE
);
```

### Endpoint: POST `/api/pesanan/{id_pesanan}/items` ✅ SUDAH DIIMPLEMENTASIKAN

**Request:**
```
POST /api/pesanan/10/items
```

**Request Body:**
```json
{
  "id_menu": 1,
  "jumlah": 2
}
```

**Response Success (201):**
```json
{
  "id_detail": 15,
  "id_pesanan": 10,
  "id_menu": 1,
  "nama_menu": "Nasi Goreng",
  "jumlah": 2,
  "harga_satuan": 35000,
  "subtotal": 70000
}
```

### Endpoint: GET `/api/pesanan/{id_pesanan}/items`

Melihat semua item dalam pesanan.
 ✅ SUDAH DIIMPLEMENTASIKAN
**Request:**
```
GET /api/pesanan/10/items
```

**Response Success (200):**
```json
[
  {
    "id_detail": 15,
    "id_pesanan": 10,
    "id_menu": 1,
    "nama_menu": "Nasi Goreng",
    "jumlah": 2,
    "harga_satuan": 35000,
    "subtotal": 70000
  },
  {
    "id_detail": 16,
    "id_pesanan": 10,
    "id_menu": 4,
    "nama_menu": "Es Jeruk",
    "jumlah": 2,
    "harga_satuan": 8000,
    "subtotal": 16000
  }
]
```

### Endpoint: DELETE `/api/pesanan/{id_pesanan}/items/{id_detail}` (PERLU DITAMBAHKAN)
✅ SUDAH DIIMPLEMENTASIKAN
Menghapus item dari pesanan.

**Request:**
```
DELETE /api/pesanan/10/items/15
```

**Response Success (200):**
```json
{
  "message": "Item berhasil dihapus"
}
```

---

## 5. Checkout/Confirm Pesanan

### Endpoint: PUT `/api/pesanan/{id_pesanan}/checkout` (PERLU DITAMBAHKAN)
✅ SUDAH DIIMPLEMENTASIKAN
Mengubah status pesanan dari Draft menjadi Proses (konfirmasi pesanan).

**Request:**
```
PUT /api/pesanan/10/checkout
```

**Request Body:**
```json
{
  "status_pesanan": "Proses"
}
```

**Response Success (200):**
```json
{
  "id_pesanan": 10,
  "id_pelanggan": 6,
  "tanggal_pesanan": "2026-01-10T10:35:00",
  "total_bayar": 86000,
  "status_pesanan": "Proses",
  "items": [
    {
      "id_menu": 1,
      "nama_menu": "Nasi Goreng",
      "jumlah": 2,
      "harga_satuan": 35000,
      "subtotal": 70000
    },
    {
      "id_menu": 4,
      "nama_menu": "Es Jeruk",
      "jumlah": 2,
      "harga_satuan": 8000,
      "subtotal": 16000
    }
  ],
  "message": "Pesanan berhasil dikonfirmasi"
}
```

---

## 6. Melihat Status Pesanan

### Endpoint: GET `/api/pesanan/get` (PERLU DITAMBAHKAN)
✅ SUDAH DIIMPLEMENTASIKAN
Melihat semua pesanan pelanggan (opsional filter by status).

**Request:**
```
GET /api/pesanan/get?id_pelanggan=6
```

**Response Success (200):**
```json
[
  {
    "id_pesanan": 10,
    "id_pelanggan": 6,
    "nama_pelanggan": "Budi Santoso",
    "tanggal_pesanan": "2026-01-10T10:35:00",
    "total_bayar": 86000,
    "status_pesanan": "Proses",
    "items_count": 2
  }
]
```

### Endpoint: GET `/api/pesanan/get/{id_pesanan}`
 ✅ SUDAH DIIMPLEMENTASIKAN
Melihat detail pesanan spesifik.

**Request:**
```
GET /api/pesanan/get/10
```

**Response Success (200):**
```json
{
  "id_pesanan": 10,
  "id_pelanggan": 6,
  "nama_pelanggan": "Budi Santoso",
  "nomor_meja": "5",
  "tanggal_pesanan": "2026-01-10T10:35:00",
  "total_bayar": 86000,
  "status_pesanan": "Proses",
  "items": [
    {
      "id_detail": 15,
      "id_menu": 1,
      "nama_menu": "Nasi Goreng",
      "jumlah": 2,
      "harga_satuan": 35000,
      "subtotal": 70000
    },
    {
      "id_detail": 16,
      "id_menu": 4,
      "nama_menu": "Es Jeruk",
      "jumlah": 2,
      "harga_satuan": 8000,
      "subtotal": 16000
    }
  ]
}
```

---

## Contoh Flow Lengkap (cURL)

### Step 1: Registrasi Pelanggan
```bash
curl -X POST http://localhost:8000/api/create \
  -H "Content-Type: application/json" \
  -d '{
    "nama_pelanggan": "Budi Santoso",
    "nomor_meja": "5",
    "no_telepon": "081234567890"
  }'
```
**Result: id_pelanggan = 6**

### Step 2: Lihat Daftar Menu
```bash
curl -X GET http://localhost:8000/api/menu/get
```

### Step 3: Buat Pesanan Baru (Draft)
```bash
curl -X POST http://localhost:8000/api/pesanan/create \
  -H "Content-Type: application/json" \
  -d '{
    "id_pelanggan": 6,
    "tanggal_pesanan": "2026-01-10T10:35:00",
    "total_bayar": 0,
    "status_pesanan": "Draft"
  }'
```
**Result: id_pesanan = 10**

### Step 4: Tambah Item ke Pesanan
```bash
curl -X POST http://localhost:8000/api/pesanan/10/items \
  -H "Content-Type: application/json" \
  -d '{
    "id_menu": 1,
    "jumlah": 2
  }'
```

```bash
curl -X POST http://localhost:8000/api/pesanan/10/items \
  -H "Content-Type: application/json" \
  -d '{
    "id_menu": 4,
    "jumlah": 2
  }'
```

### Step 5: Lihat Item dalam Pesanan
```bash
curl -X GET http://localhost:8000/api/pesanan/10/items
```

### Step 6: Checkout/Konfirmasi Pesanan
```bash
curl -X PUT http://localhost:8000/api/pesanan/10/checkout \
  -H "Content-Type: application/json" \
  -d '{
    "status_pesanan": "Proses"
  }'
```

### Step 7: Lihat Status Pesanan
```bash
curl -X GET http://localhost:8000/api/pesanan/get/10
```

---

## Ringkasan Endpoint yang Dibutuhkan

| Metode | Endpoint | Deskripsi | Status |
✅ **SEMUA ENDPOINT SUDAH DIIMPLEMENTASIKAN!**

| Metode | Endpoint | Deskripsi | Status |
|--------|----------|-----------|--------|
| GET | `/api/menu/get` | Lihat semua menu | ✅ Sudah ada |
| GET | `/api/menu/get/{id_menu}` | Lihat detail menu | ✅ Sudah ada |
| POST | `/api/create` | Registrasi pelanggan | ✅ Sudah ada |
| GET | `/api/get/{id}` | Lihat detail pelanggan | ✅ Sudah ada |
| POST | `/api/pesanan/create` | Buat pesanan baru | ✅ Diimplementasikan |
| GET | `/api/pesanan/get` | Lihat semua pesanan | ✅ Diimplementasikan |
| GET | `/api/pesanan/get/{id_pesanan}` | Lihat detail pesanan | ✅ Diimplementasikan |
| POST | `/api/pesanan/{id_pesanan}/items` | Tambah item pesanan | ✅ Diimplementasikan |
| GET | `/api/pesanan/{id_pesanan}/items` | Lihat items pesanan | ✅ Diimplementasikan |
| PUT | `/api/pesanan/{id_pesanan}/items/{id_detail}` | Update item pesanan | ✅ Diimplementasikan |
| DELETE | `/api/pesanan/{id_pesanan}/items/{id_detail}` | Hapus item pesanan | ✅ Diimplementasikan |
| PUT | `/api/pesanan/{id_pesanan}/checkout` | Konfirmasi pesanan | ✅ Diimplementasikan |

---

## Implementasi Details

### Komponen yang Dibuat:

1. **DetailPesanan Model** (`app/Models/DetailPesanan.php`)
   - Mapping antara Pesanan dan Menu items
   - Relationships dengan Pesanan dan Menu

2. **PesananController** (`app/Http/Controllers/PesananController.php`)
   - 8 methods untuk handle semua operasi pesanan
   - Auto-calculation total_bayar
   - Auto-merge items jika menu sama ditambah lagi
   - Validation dan error handling

3. **Routes Update** (`routes/api.php`)
   - Import PesananController
   - 8 route baru untuk semua endpoint pesanan

4. **Pesanan Model Update** (`app/Models/Pesanan.php`)
   - Relationship ke Pelanggan
   - Relationship ke DetailPesanan items

### Features Implementasi:

✅ Auto-calculation total_bayar saat add/update/delete item
✅ Auto-merge items jika menambah menu yang sama (increment jumlah)
✅ Support catatan_khusus per item
✅ Validation input lengkap
✅ Error handling (404, 400, 422)
✅ Eager loading relationships (pelanggan, menu)
✅ Filter by id_pelanggan untuk melihat pesanan spesifik