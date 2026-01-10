# Ringkasan Implementasi API Flow Pemesanan

Dokumen ini merangkum semua perubahan yang telah dilakukan untuk mengimplementasikan flow API pemesanan sesuai dengan dokumentasi.

## ✅ Apa yang Sudah Dilakukan

### 1. Models Dibuat/Diupdate

#### **DetailPesanan** (Baru)
- File: `app/Models/DetailPesanan.php`
- Berisi mapping antara Pesanan dan Menu
- Fields: `id`, `id_pesanan`, `id_menu`, `jumlah`, `catatan_khusus`
- Relationships: 
  - `belongsTo(Pesanan)`
  - `belongsTo(Menu)`

#### **Pesanan** (Diupdate)
- File: `app/Models/Pesanan.php`
- Ditambah relationships:
  - `pelanggan()` → `belongsTo(Pelanggan)`
  - `items()` → `hasMany(DetailPesanan)`

### 2. Controllers Dibuat

#### **PesananController** (Baru)
- File: `app/Http/Controllers/PesananController.php`
- Methods:
  - `getAll()` - Ambil semua pesanan (dengan filter id_pelanggan opsional)
  - `getItem($id_pesanan)` - Ambil detail pesanan + items
  - `create()` - Buat pesanan baru (status Draft)
  - `addItem()` - Tambah item ke pesanan
  - `getItems()` - Ambil semua items dalam pesanan
  - `deleteItem()` - Hapus item dari pesanan
  - `updateItem()` - Update item (jumlah/catatan)
  - `checkout()` - Konfirmasi pesanan (ubah status)
  - `updateTotalBayar()` - Helper untuk update total

**Features:**
- ✅ Auto-merge items jika menambah menu yang sama
- ✅ Auto-calculate total_bayar
- ✅ Validation input
- ✅ Error handling
- ✅ Relationship loading

### 3. Routes Diupdate

File: `routes/api.php`

**Tambah imports:**
```php
use App\Http\Controllers\PesananController;
```

**Tambah routes (8 endpoints baru):**
```php
Route::get('/pesanan/get', [PesananController::class, 'getAll']);
Route::get('/pesanan/get/{id_pesanan}', [PesananController::class, 'getItem']);
Route::post('/pesanan/create', [PesananController::class, 'create']);
Route::post('/pesanan/{id_pesanan}/items', [PesananController::class, 'addItem']);
Route::get('/pesanan/{id_pesanan}/items', [PesananController::class, 'getItems']);
Route::put('/pesanan/{id_pesanan}/items/{id_detail}', [PesananController::class, 'updateItem']);
Route::delete('/pesanan/{id_pesanan}/items/{id_detail}', [PesananController::class, 'deleteItem']);
Route::put('/pesanan/{id_pesanan}/checkout', [PesananController::class, 'checkout']);
```

### 4. Database Table Sudah Tersedia

**detail_pesanan** table sudah ada dari migration sebelumnya:
```sql
CREATE TABLE detail_pesanan (
  id INT PRIMARY KEY AUTO_INCREMENT,
  id_pesanan INT NOT NULL (FK → pesanan),
  id_menu INT NOT NULL (FK → menu),
  jumlah INT NOT NULL,
  catatan_khusus VARCHAR(255),
  FOREIGN KEY (id_pesanan) REFERENCES pesanan(id_pesanan) ON DELETE CASCADE,
  FOREIGN KEY (id_menu) REFERENCES menu(id_menu) ON DELETE CASCADE
);
```

---

## 📋 Complete API Endpoints

### Pelanggan Management
| Method | Endpoint | Controller | Status |
|--------|----------|-----------|--------|
| GET | `/api/get` | PelangganController@getAll | ✅ |
| GET | `/api/get/{id}` | PelangganController@getItem | ✅ |
| POST | `/api/create` | PelangganController@create | ✅ |
| POST | `/api/update/{id_pelanggan}` | PelangganController@update | ✅ |
| DELETE | `/api/delete/{id_pelanggan}` | PelangganController@delete | ✅ |

### Menu Management
| Method | Endpoint | Controller | Status |
|--------|----------|-----------|--------|
| GET | `/api/menu/get` | MenuController@index | ✅ |
| GET | `/api/menu/get/{id_menu}` | MenuController@show | ✅ |
| POST | `/api/menu/create` | MenuController@store | ✅ |
| POST | `/api/menu/update/{id_menu}` | MenuController@update | ✅ |
| DELETE | `/api/menu/delete/{id_menu}` | MenuController@destroy | ✅ |

### **Pesanan Management (BARU)**
| Method | Endpoint | Controller | Status |
|--------|----------|-----------|--------|
| GET | `/api/pesanan/get` | PesananController@getAll | ✅ Baru |
| GET | `/api/pesanan/get/{id_pesanan}` | PesananController@getItem | ✅ Baru |
| POST | `/api/pesanan/create` | PesananController@create | ✅ Baru |
| GET | `/api/pesanan/{id_pesanan}/items` | PesananController@getItems | ✅ Baru |
| POST | `/api/pesanan/{id_pesanan}/items` | PesananController@addItem | ✅ Baru |
| PUT | `/api/pesanan/{id_pesanan}/items/{id_detail}` | PesananController@updateItem | ✅ Baru |
| DELETE | `/api/pesanan/{id_pesanan}/items/{id_detail}` | PesananController@deleteItem | ✅ Baru |
| PUT | `/api/pesanan/{id_pesanan}/checkout` | PesananController@checkout | ✅ Baru |

### Auth
| Method | Endpoint | Controller | Status |
|--------|----------|-----------|--------|
| POST | `/api/auth/login` | AuthController@login | ✅ |
| POST | `/api/auth/logout` | AuthController@logout | ✅ |

---

## 🔄 Complete Customer Ordering Flow

```
1. Customer Registration
   POST /api/create
   → id_pelanggan (simpan)

2. View Menu
   GET /api/menu/get
   → pilih menu yang diinginkan (catat id_menu)

3. Create Order (Draft)
   POST /api/pesanan/create
   → id_pesanan (simpan)

4. Add Items to Order
   POST /api/pesanan/{id_pesanan}/items
   (bisa diulang untuk multiple items)
   
5. View/Manage Items
   GET /api/pesanan/{id_pesanan}/items
   PUT /api/pesanan/{id_pesanan}/items/{id_detail}
   DELETE /api/pesanan/{id_pesanan}/items/{id_detail}

6. Checkout/Confirm
   PUT /api/pesanan/{id_pesanan}/checkout
   → status = "Proses"

7. View Order Status
   GET /api/pesanan/get/{id_pesanan}
   GET /api/pesanan/get?id_pelanggan={id}
```

---

## 📝 Key Features Implemented

### Auto-Calculation
- ✅ Total bayar otomatis di-update saat add/update/delete item
- ✅ Subtotal dihitung dari jumlah × harga_satuan

### Smart Item Management
- ✅ Jika menambah menu yang sama → increment jumlah (bukan buat item baru)
- ✅ Support catatan_khusus per item (misal: "tidak pedas", "extra es")

### Validation
- ✅ Pesanan harus punya items sebelum konfirmasi
- ✅ ID pelanggan, menu harus valid (ada di database)
- ✅ Status pesanan harus salah satu: Draft, Proses, Selesai, Batal

### Error Handling
- ✅ 404 jika pesanan tidak ditemukan
- ✅ 404 jika item tidak ditemukan
- ✅ 400 jika pesanan kosong saat checkout
- ✅ 422 jika validation error

### Relationships
- ✅ Pesanan → Pelanggan (show nama_pelanggan, nomor_meja)
- ✅ DetailPesanan → Menu (show nama_menu, harga)
- ✅ DetailPesanan → Pesanan

---

## 📚 Documentation Files

### API_FLOW_PEMESANAN.md
- Overview lengkap setiap step flow
- Expected request/response
- Contoh cURL untuk setiap endpoint
- Tabel ringkasan endpoint

### API_TESTING_GUIDE.md
- Step-by-step testing instructions
- Real request/response examples
- Skenario alternatif (merge items)
- Error handling examples
- Postman collection format

---

## 🚀 Next Steps (Opsional)

Untuk lebih lengkap, Anda bisa tambahkan:

1. **Validation Middleware** - Validasi token/authentication
2. **DetailPesanan Migration** - Tambah fields: `harga_satuan`, `subtotal`
3. **Pembayaran API** - Integration dengan payment gateway
4. **Order History** - Filter by date range
5. **Admin Dashboard** - View all orders, manage status
6. **Real-time Notification** - Notify customer order status
7. **Rating/Review** - Customer bisa review pesanan
8. **Kitchen Display** - Real-time order display di dapur

---

## Files Changed/Created

### Created:
- ✅ `app/Models/DetailPesanan.php`
- ✅ `app/Http/Controllers/PesananController.php`
- ✅ `API_FLOW_PEMESANAN.md`
- ✅ `API_TESTING_GUIDE.md`

### Modified:
- ✅ `app/Models/Pesanan.php` (added relationships)
- ✅ `routes/api.php` (added 8 new routes)

### Existing (No Changes):
- ✅ `database/migrations/2025_10_26_055841_create_pesanans_table.php`
  (table detail_pesanan sudah ada)

---

## Testing Checklist

```
□ Database migration sudah run
□ Server Laravel running (php artisan serve)
□ Create pelanggan baru - POST /api/create
□ View menu - GET /api/menu/get
□ Create pesanan - POST /api/pesanan/create
□ Add item - POST /api/pesanan/{id}/items
□ View items - GET /api/pesanan/{id}/items
□ Update item - PUT /api/pesanan/{id}/items/{id_detail}
□ Delete item - DELETE /api/pesanan/{id}/items/{id_detail}
□ Checkout - PUT /api/pesanan/{id}/checkout
□ View detail pesanan - GET /api/pesanan/get/{id}
□ View all pesanan - GET /api/pesanan/get
□ Filter by pelanggan - GET /api/pesanan/get?id_pelanggan=6
```

---

## Architecture Diagram

```
┌─────────────────────────────────────────────────────────┐
│                     REST API Client                      │
│                  (Web/Mobile App)                        │
└────────────────────┬────────────────────────────────────┘
                     │
        ┌────────────▼────────────┐
        │   API Routes (api.php)   │
        │  ┌─ Pelanggan Routes     │
        │  ├─ Menu Routes          │
        │  ├─ Pesanan Routes (NEW) │
        │  └─ Auth Routes          │
        └────────────┬─────────────┘
                     │
        ┌────────────▼──────────────────┐
        │     Controllers               │
        │  ┌─ PelangganController       │
        │  ├─ MenuController            │
        │  ├─ PesananController (NEW)   │
        │  └─ AuthController            │
        └────────────┬──────────────────┘
                     │
        ┌────────────▼──────────────────┐
        │     Models                    │
        │  ┌─ Pelanggan                 │
        │  ├─ Menu                      │
        │  ├─ Pesanan (Updated)         │
        │  ├─ DetailPesanan (NEW)       │
        │  ├─ Staff                     │
        │  └─ User                      │
        └────────────┬──────────────────┘
                     │
        ┌────────────▼──────────────────┐
        │     Database                  │
        │  ┌─ pelanggan                 │
        │  ├─ menu                      │
        │  ├─ kategori_menu             │
        │  ├─ pesanan                   │
        │  ├─ detail_pesanan (NEW)      │
        │  ├─ pembayaran                │
        │  ├─ staff                     │
        │  └─ users                     │
        └───────────────────────────────┘
```

---

## API Response Format Standard

### Success Response
```json
{
  "id_pesanan": 10,
  "id_pelanggan": 6,
  "status_pesanan": "Proses",
  "total_bayar": 105000,
  "message": "Pesanan berhasil dikonfirmasi"
}
```

### Error Response
```json
{
  "message": "Pesanan tidak ditemukan"
}
```

### Validation Error
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "id_menu": ["The selected id_menu is invalid."]
  }
}
```

---

✅ **API sudah sepenuhnya implementasi flow pemesanan sesuai dokumentasi!**
