# 📚 Dokumentasi API Buyer (Pembeli)

## 🔐 Cara Akses sebagai Buyer

### 1. Register (Pendaftaran)
**Endpoint:** `POST /api/register`

**Request Body:**
```json
{
  "name": "John Doe",
  "email": "buyer@example.com",
  "password": "password123"
}
```

**Response (201):**
```json
{
  "success": true,
  "message": "Registrasi berhasil, menunggu persetujuan admin",
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "buyer@example.com",
      "role": "buyer",
      "status": "pending"
    }
  }
}
```

**Catatan:** Setelah register, status akan `pending` dan harus menunggu approval dari admin.

---

### 2. Login
**Endpoint:** `POST /api/login`

**Request Body:**
```json
{
  "email": "buyer@example.com",
  "password": "password123"
}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Login berhasil",
  "data": {
    "token": "1|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx",
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "buyer@example.com",
      "role": "buyer",
      "status": "approved"
    }
  }
}
```

**Catatan:** 
- Jika status belum `approved`, akan return 403 dengan pesan "Akun belum disetujui admin"
- Simpan token untuk digunakan di header Authorization

---

### 3. Menggunakan Token
Setelah login, gunakan token di header setiap request:

```
Authorization: Bearer {token}
```

**Contoh dengan cURL:**
```bash
curl -X GET http://localhost:8000/api/buyer/dashboard \
  -H "Authorization: Bearer 1|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx" \
  -H "Accept: application/json"
```

**Contoh dengan Postman:**
- Type: Bearer Token
- Token: paste token dari response login

---

## 📍 Semua Route Buyer

Semua route buyer memerlukan:
- Header: `Authorization: Bearer {token}`
- User harus sudah `approved` (status = approved)

### 🏠 Dashboard
**GET** `/api/buyer/dashboard`
- Lihat statistik buyer (cart items, total transaksi, pending transaksi)

**Response:**
```json
{
  "success": true,
  "message": "Data dashboard berhasil diambil",
  "data": {
    "user": {...},
    "statistics": {
      "cart_items": 5,
      "total_transactions": 10,
      "pending_transactions": 2
    }
  }
}
```

---

### 👤 Profile
**GET** `/api/buyer/profile`
- Lihat profil buyer yang sedang login

**PUT** `/api/buyer/profile`
- Update profil (name, email, password)

**Request Body (PUT):**
```json
{
  "name": "John Updated",
  "email": "newemail@example.com",
  "password": "newpassword123",
  "password_confirmation": "newpassword123"
}
```

---

### 🏪 Toko (Location-Based Service)

#### 1. Daftar Semua Toko
**GET** `/api/buyer/tokos`
- Lihat semua toko yang sudah terverifikasi

**Response:**
```json
{
  "success": true,
  "message": "Daftar toko berhasil diambil",
  "data": {
    "tokos": [...],
    "total": 10
  }
}
```

#### 2. Toko Terdekat (Location-Based)
**GET** `/api/buyer/tokos/nearby?latitude=-5.1477&longitude=119.4327&radius=5`

**Query Parameters:**
- `latitude` (required): Latitude lokasi buyer
- `longitude` (required): Longitude lokasi buyer
- `radius` (optional): Radius dalam km (default: 5km, max: 50km)

**Contoh:**
```
GET /api/buyer/tokos/nearby?latitude=-5.1477&longitude=119.4327&radius=10
```

**Response:**
```json
{
  "success": true,
  "message": "Daftar toko terdekat berhasil diambil",
  "data": {
    "tokos": [
      {
        "id": 1,
        "nama_toko": "Toko Jaya",
        "alamat": "Makassar",
        "latitude": -5.1477,
        "longitude": 119.4327,
        "distance": 2.5,
        "barangs": [...]
      }
    ],
    "user_location": {
      "latitude": -5.1477,
      "longitude": 119.4327
    },
    "radius_km": 10,
    "total": 3
  }
}
```

#### 3. Detail Toko
**GET** `/api/buyer/tokos/{id}`
- Lihat detail toko beserta produknya

---

### 📦 Produk

#### 1. Detail Produk
**GET** `/api/buyer/products/{id}`
- Lihat detail produk lengkap

**Response:**
```json
{
  "success": true,
  "message": "Detail produk berhasil diambil",
  "data": {
    "barang": {
      "id": 1,
      "nama_barang": "Produk A",
      "harga": 50000,
      "deskripsi": "Deskripsi produk",
      "stok": 10,
      "gambar": "path/to/image.jpg",
      "toko": {...}
    }
  }
}
```

#### 2. Produk Berdasarkan Toko
**GET** `/api/buyer/products/store/{tokoId}`
- Lihat semua produk dari toko tertentu

#### 3. Pencarian Produk
**GET** `/api/buyer/products/search?keyword=nama produk`
- Cari produk berdasarkan nama atau deskripsi

---

### 🛒 Keranjang (Cart)

#### 1. Lihat Keranjang
**GET** `/api/buyer/cart`
- Lihat semua item di keranjang

**Response:**
```json
{
  "success": true,
  "message": "Data keranjang berhasil diambil",
  "data": {
    "carts": [
      {
        "id": 1,
        "jumlah": 2,
        "barang": {
          "id": 1,
          "nama_barang": "Produk A",
          "harga": 50000,
          "toko": {...}
        }
      }
    ],
    "total_price": 100000,
    "total_items": 2
  }
}
```

#### 2. Tambah ke Keranjang
**POST** `/api/buyer/cart`

**Request Body:**
```json
{
  "barang_id": 1,
  "jumlah": 2
}
```

**Response (201):**
```json
{
  "success": true,
  "message": "Produk berhasil ditambahkan ke keranjang",
  "data": {
    "cart": {...}
  }
}
```

**Catatan:** 
- Jika item sudah ada di keranjang, jumlah akan ditambah
- Validasi stok otomatis

#### 3. Update Jumlah Item
**PUT** `/api/buyer/cart/{id}`

**Request Body:**
```json
{
  "jumlah": 5
}
```

#### 4. Hapus Item dari Keranjang
**DELETE** `/api/buyer/cart/{id}`

#### 5. Kosongkan Keranjang
**DELETE** `/api/buyer/cart`
- Hapus semua item dari keranjang

---

### 💳 Checkout & Pembayaran

#### 1. Checkout dari Keranjang
**POST** `/api/buyer/checkout`
- Checkout semua item di keranjang
- Otomatis membuat transaksi dan mengurangi stok

**Response (201):**
```json
{
  "success": true,
  "message": "Checkout berhasil. Transaksi telah dibuat",
  "data": {
    "transactions": [
      {
        "id": 1,
        "user_id": 1,
        "barang_id": 1,
        "jumlah": 2,
        "total_harga": 100000,
        "status": "pending",
        "barang": {...}
      }
    ],
    "total_all": 100000,
    "total_items": 1
  }
}
```

**Catatan:**
- Setelah checkout, keranjang akan dikosongkan
- Stok produk otomatis berkurang
- Transaksi dibuat dengan status `pending`

#### 2. Pembelian Langsung (Tanpa Keranjang)
**POST** `/api/buyer/checkout/direct`

**Request Body:**
```json
{
  "barang_id": 1,
  "jumlah": 3
}
```

---

### 📋 Transaksi

#### 1. Daftar Transaksi
**GET** `/api/buyer/transactions`
- Lihat semua transaksi buyer

**Query Parameters (optional):**
- `status`: Filter berdasarkan status (pending, completed, rejected)

**Contoh:**
```
GET /api/buyer/transactions?status=pending
```

**Response:**
```json
{
  "success": true,
  "message": "Daftar transaksi berhasil diambil",
  "data": {
    "transactions": [...],
    "summary": {
      "total_pending": 200000,
      "total_completed": 500000,
      "total_transactions": 5
    }
  }
}
```

#### 2. Detail Transaksi
**GET** `/api/buyer/transactions/{id}`
- Lihat detail transaksi tertentu

---

## 🔄 Flow Lengkap Pembelian

1. **Register** → `POST /api/register`
2. **Tunggu Approval Admin** (status harus `approved`)
3. **Login** → `POST /api/login` → Dapatkan token
4. **Lihat Dashboard** → `GET /api/buyer/dashboard`
5. **Cari Toko Terdekat** → `GET /api/buyer/tokos/nearby?latitude=...&longitude=...`
6. **Lihat Produk** → `GET /api/buyer/products/{id}`
7. **Tambah ke Keranjang** → `POST /api/buyer/cart`
8. **Checkout** → `POST /api/buyer/checkout`
9. **Lihat Transaksi** → `GET /api/buyer/transactions`

---

## ⚠️ Error Responses

### 401 Unauthorized
```json
{
  "success": false,
  "message": "Unauthenticated."
}
```

### 403 Forbidden (Belum Approved)
```json
{
  "success": false,
  "message": "Akun belum disetujui admin"
}
```

### 400 Bad Request (Stok Tidak Cukup)
```json
{
  "success": false,
  "message": "Stok produk tidak mencukupi. Stok tersedia: 5"
}
```

---

## 📝 Catatan Penting

1. **Semua route buyer memerlukan token** di header Authorization
2. **User harus sudah approved** oleh admin sebelum bisa login
3. **Validasi stok** dilakukan otomatis saat tambah ke keranjang dan checkout
4. **Stok otomatis berkurang** saat checkout berhasil
5. **Location-based service** menggunakan Haversine formula untuk menghitung jarak
6. **Transaksi dibuat dengan status `pending`** dan bisa diupdate oleh admin

---

## 🧪 Testing dengan Postman

1. Buat collection baru
2. Set Authorization Type: Bearer Token
3. Register user baru
4. Login dan copy token
5. Set token di Authorization tab
6. Test semua endpoint buyer

---

## 🧪 Testing dengan cURL

```bash
# 1. Register
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{"name":"Buyer Test","email":"buyer@test.com","password":"password123"}'

# 2. Login
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"buyer@test.com","password":"password123"}'

# 3. Dashboard (ganti TOKEN dengan token dari login)
curl -X GET http://localhost:8000/api/buyer/dashboard \
  -H "Authorization: Bearer TOKEN" \
  -H "Accept: application/json"
```

