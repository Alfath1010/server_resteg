# Testing API Flow Pemesanan

Panduan lengkap untuk testing API flow pemesanan dengan contoh request dan response sebenarnya.

## Prerequisites

1. Server Laravel harus running: `php artisan serve`
2. Database sudah di-migrate: `php artisan migrate`
3. Database sudah di-seed (opsional): `php artisan db:seed`

---

## Test Flow Lengkap

### 1. Register Pelanggan Baru

**Endpoint:** `POST /api/create`

```bash
curl -X POST http://localhost:8000/api/create \
  -H "Content-Type: application/json" \
  -d '{
    "nama_pelanggan": "Budi Santoso",
    "nomor_meja": "5",
    "no_telepon": "081234567890"
  }'
```

**Expected Response (201):**
```json
{
  "message": "Pelanggan dibuat"
}
```

**Ambil id_pelanggan** dari database atau dari response response. Untuk contoh ini kita gunakan `id_pelanggan = 6`

---

### 2. Lihat Daftar Menu

**Endpoint:** `GET /api/menu/get`

```bash
curl -X GET http://localhost:8000/api/menu/get
```

**Expected Response (200):**
```json
[
  {
    "id_menu": 1,
    "nama_menu": "Nasi Goreng",
    "harga": 35000,
    "id_kategori": 1,
    "created_at": null,
    "updated_at": null
  },
  {
    "id_menu": 2,
    "nama_menu": "Mie Goreng",
    "harga": 30000,
    "id_kategori": 1,
    "created_at": null,
    "updated_at": null
  }
]
```

---

### 3. Buat Pesanan Baru (Draft)

**Endpoint:** `POST /api/pesanan/create`

```bash
curl -X POST http://localhost:8000/api/pesanan/create \
  -H "Content-Type: application/json" \
  -d '{
    "id_pelanggan": 6,
    "tanggal_pesanan": "2026-01-10T10:35:00",
    "status_pesanan": "Draft"
  }'
```

**Expected Response (201):**
```json
{
  "id_pesanan": 10,
  "id_pelanggan": 6,
  "tanggal_pesanan": "2026-01-10T10:35:00",
  "total_bayar": 0,
  "status_pesanan": "Draft",
  "message": "Pesanan berhasil dibuat"
}
```

**Simpan id_pesanan = 10**

---

### 4. Tambah Item Pertama ke Pesanan

**Endpoint:** `POST /api/pesanan/{id_pesanan}/items`

```bash
curl -X POST http://localhost:8000/api/pesanan/10/items \
  -H "Content-Type: application/json" \
  -d '{
    "id_menu": 1,
    "jumlah": 2,
    "catatan_khusus": "Nasi goreng tidak terlalu pedas"
  }'
```

**Expected Response (201):**
```json
{
  "id_detail": 1,
  "id_pesanan": 10,
  "id_menu": 1,
  "nama_menu": "Nasi Goreng",
  "jumlah": 2,
  "harga_satuan": 35000,
  "subtotal": 70000,
  "catatan_khusus": "Nasi goreng tidak terlalu pedas",
  "message": "Item berhasil ditambahkan"
}
```

---

### 5. Tambah Item Kedua ke Pesanan

**Endpoint:** `POST /api/pesanan/{id_pesanan}/items`

```bash
curl -X POST http://localhost:8000/api/pesanan/10/items \
  -H "Content-Type: application/json" \
  -d '{
    "id_menu": 4,
    "jumlah": 2
  }'
```

**Expected Response (201):**
```json
{
  "id_detail": 2,
  "id_pesanan": 10,
  "id_menu": 4,
  "nama_menu": "Es Jeruk",
  "jumlah": 2,
  "harga_satuan": 8000,
  "subtotal": 16000,
  "catatan_khusus": "",
  "message": "Item berhasil ditambahkan"
}
```

---

### 6. Lihat Semua Item dalam Pesanan

**Endpoint:** `GET /api/pesanan/{id_pesanan}/items`

```bash
curl -X GET http://localhost:8000/api/pesanan/10/items
```

**Expected Response (200):**
```json
[
  {
    "id_detail": 1,
    "id_pesanan": 10,
    "id_menu": 1,
    "nama_menu": "Nasi Goreng",
    "jumlah": 2,
    "harga_satuan": 35000,
    "subtotal": 70000,
    "catatan_khusus": "Nasi goreng tidak terlalu pedas"
  },
  {
    "id_detail": 2,
    "id_pesanan": 10,
    "id_menu": 4,
    "nama_menu": "Es Jeruk",
    "jumlah": 2,
    "harga_satuan": 8000,
    "subtotal": 16000,
    "catatan_khusus": ""
  }
]
```

---

### 7. Update Item dalam Pesanan

**Endpoint:** `PUT /api/pesanan/{id_pesanan}/items/{id_detail}`

```bash
curl -X PUT http://localhost:8000/api/pesanan/10/items/1 \
  -H "Content-Type: application/json" \
  -d '{
    "jumlah": 3,
    "catatan_khusus": "Nasi goreng pedas sedikit saja"
  }'
```

**Expected Response (200):**
```json
{
  "id_detail": 1,
  "id_pesanan": 10,
  "id_menu": 1,
  "nama_menu": "Nasi Goreng",
  "jumlah": 3,
  "harga_satuan": 35000,
  "subtotal": 105000,
  "catatan_khusus": "Nasi goreng pedas sedikit saja",
  "message": "Item berhasil diupdate"
}
```

**Total bayar sekarang: 105000 + 16000 = 121000**

---

### 8. Hapus Item dari Pesanan

**Endpoint:** `DELETE /api/pesanan/{id_pesanan}/items/{id_detail}`

```bash
curl -X DELETE http://localhost:8000/api/pesanan/10/items/2
```

**Expected Response (200):**
```json
{
  "message": "Item berhasil dihapus"
}
```

**Total bayar sekarang: 105000**

---

### 9. Checkout/Konfirmasi Pesanan

**Endpoint:** `PUT /api/pesanan/{id_pesanan}/checkout`

```bash
curl -X PUT http://localhost:8000/api/pesanan/10/checkout \
  -H "Content-Type: application/json" \
  -d '{
    "status_pesanan": "Proses"
  }'
```

**Expected Response (200):**
```json
{
  "id_pesanan": 10,
  "id_pelanggan": 6,
  "nama_pelanggan": "Budi Santoso",
  "tanggal_pesanan": "2026-01-10T10:35:00",
  "total_bayar": 105000,
  "status_pesanan": "Proses",
  "items": [
    {
      "id_menu": 1,
      "nama_menu": "Nasi Goreng",
      "jumlah": 3,
      "harga_satuan": 35000,
      "subtotal": 105000
    }
  ],
  "message": "Pesanan berhasil dikonfirmasi"
}
```

---

### 10. Lihat Detail Pesanan

**Endpoint:** `GET /api/pesanan/get/{id_pesanan}`

```bash
curl -X GET http://localhost:8000/api/pesanan/10
```

**Expected Response (200):**
```json
{
  "id_pesanan": 10,
  "id_pelanggan": 6,
  "nama_pelanggan": "Budi Santoso",
  "nomor_meja": "5",
  "tanggal_pesanan": "2026-01-10T10:35:00",
  "total_bayar": 105000,
  "status_pesanan": "Proses",
  "items": [
    {
      "id_detail": 1,
      "id_menu": 1,
      "nama_menu": "Nasi Goreng",
      "jumlah": 3,
      "harga_satuan": 35000,
      "subtotal": 105000,
      "catatan_khusus": "Nasi goreng pedas sedikit saja"
    }
  ]
}
```

---

### 11. Lihat Semua Pesanan Pelanggan

**Endpoint:** `GET /api/pesanan/get?id_pelanggan={id_pelanggan}`

```bash
curl -X GET "http://localhost:8000/api/pesanan/get?id_pelanggan=6"
```

**Expected Response (200):**
```json
[
  {
    "id_pesanan": 10,
    "id_pelanggan": 6,
    "tanggal_pesanan": "2026-01-10T10:35:00",
    "total_bayar": 105000,
    "status_pesanan": "Proses",
    "pelanggan": {
      "id_pelanggan": 6,
      "nama_pelanggan": "Budi Santoso",
      "nomor_meja": "5",
      "no_telepon": "081234567890",
      "created_at": "2026-01-10T10:25:00.000000Z",
      "updated_at": "2026-01-10T10:25:00.000000Z"
    },
    "items_count": 1
  }
]
```

---

## Skenario Alternatif: Menambah Item yang Sudah Ada

Jika Anda menambahkan item menu yang sama 2 kali, sistem akan **otomatis merge** dan menambah jumlah.

**Request 1:**
```bash
curl -X POST http://localhost:8000/api/pesanan/10/items \
  -H "Content-Type: application/json" \
  -d '{
    "id_menu": 1,
    "jumlah": 2
  }'
```

**Request 2 (item yang sama):**
```bash
curl -X POST http://localhost:8000/api/pesanan/10/items \
  -H "Content-Type: application/json" \
  -d '{
    "id_menu": 1,
    "jumlah": 3
  }'
```

**Hasil:** Jumlah akan menjadi 5 (2 + 3), bukan 2 entri terpisah. Subtotal juga akan ter-update otomatis.

---

## Skenario Error Handling

### Pesanan Tidak Ditemukan
```bash
curl -X GET http://localhost:8000/api/pesanan/get/999
```
**Response (404):**
```json
{
  "message": "Pesanan tidak ditemukan"
}
```

### Item Kosong Saat Checkout
```bash
curl -X PUT http://localhost:8000/api/pesanan/10/checkout \
  -H "Content-Type: application/json" \
  -d '{
    "status_pesanan": "Proses"
  }'
```
**Response (400) - jika pesanan kosong:**
```json
{
  "message": "Pesanan tidak memiliki items. Tambahkan item sebelum konfirmasi."
}
```

### ID Menu Tidak Valid
```bash
curl -X POST http://localhost:8000/api/pesanan/10/items \
  -H "Content-Type: application/json" \
  -d '{
    "id_menu": 999,
    "jumlah": 1
  }'
```
**Response (422):**
```json
{
  "message": "The selected id_menu is invalid.",
  "errors": {
    "id_menu": ["The selected id_menu is invalid."]
  }
}
```

---

## Quick Test dengan Postman/Insomnia

Anda dapat import collection berikut:

### Collections
1. **POST** `/api/create` - Create Customer
2. **GET** `/api/menu/get` - Get All Menus
3. **POST** `/api/pesanan/create` - Create Order
4. **POST** `/api/pesanan/{id_pesanan}/items` - Add Item
5. **GET** `/api/pesanan/{id_pesanan}/items` - View Items
6. **PUT** `/api/pesanan/{id_pesanan}/items/{id_detail}` - Update Item
7. **DELETE** `/api/pesanan/{id_pesanan}/items/{id_detail}` - Delete Item
8. **PUT** `/api/pesanan/{id_pesanan}/checkout` - Checkout Order
9. **GET** `/api/pesanan/get/{id_pesanan}` - View Order Detail
10. **GET** `/api/pesanan/get` - View All Orders

---

## Summary API Status

✅ **All endpoints are now functional!**

| Endpoint | Metode | Status |
|----------|--------|--------|
| `/api/menu/get` | GET | ✅ |
| `/api/menu/get/{id_menu}` | GET | ✅ |
| `/api/create` | POST | ✅ |
| `/api/get/{id}` | GET | ✅ |
| `/api/pesanan/create` | POST | ✅ Baru |
| `/api/pesanan/get` | GET | ✅ Baru |
| `/api/pesanan/get/{id_pesanan}` | GET | ✅ Baru |
| `/api/pesanan/{id_pesanan}/items` | POST | ✅ Baru |
| `/api/pesanan/{id_pesanan}/items` | GET | ✅ Baru |
| `/api/pesanan/{id_pesanan}/items/{id_detail}` | PUT | ✅ Baru |
| `/api/pesanan/{id_pesanan}/items/{id_detail}` | DELETE | ✅ Baru |
| `/api/pesanan/{id_pesanan}/checkout` | PUT | ✅ Baru |
