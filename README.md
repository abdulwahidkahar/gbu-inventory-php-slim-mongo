# GBU Inventory API

Simple REST API CRUD untuk mengelola inventory items PT. Gemilang Bisnis Universal dengan **PHP Slim Framework** dan **MongoDB**.

## 🎯 Fitur

- ✅ Health check endpoint
- ✅ List semua inventory items
- ✅ Cari item berdasarkan ID
- ✅ Buat item baru (dengan validasi lengkap)
- ✅ Update item (partial fields support)
- ✅ Hapus item
- ✅ Docker Compose ready
- ✅ MongoDB integration

## 🚀 Quick Start dengan Docker

### Prasyarat

- Docker & Docker Compose terinstall

### Setup & Run

```bash
# Clone dan masuk ke direktori
cd gbu-inventory-php-slim-mongo

# Jalankan container
docker compose up --build -d

# API siap di http://localhost:8080
# MongoDB di mongodb://localhost:27017
```

## 📡 API Endpoints

Semua request menggunakan JSON format.

### Health Check

```
GET /health
```

**Response:**

```json
{
  "success": true,
  "data": {
    "status": "ok",
    "service": "php-slim-mongo"
  }
}
```

### List All Items

```
GET /api/inventory-items
```

### Get Item by ID

```
GET /api/inventory-items/{id}
```

### Create Item

```
POST /api/inventory-items
Content-Type: application/json

{
  "sku": "GBU-001",
  "name": "Printer Thermal",
  "category": "Office Equipment",
  "supplier_name": "PT Sumber Jaya Abadi",
  "purchase_price": 850000,
  "selling_price": 975000,
  "stock": 20,
  "reorder_level": 5,
  "is_active": true
}
```

### Update Item

```
PUT /api/inventory-items/{id}
Content-Type: application/json

{
  "stock": 25,
  "selling_price": 1000000
}
```

_Note: Hanya kirim field yang ingin diubah_

### Delete Item

```
DELETE /api/inventory-items/{id}
```

## 📸 API Testing dengan Postman

Import `GBU_Inventory_API.postman_collection.json` untuk pre-configured requests.

### Health Check

![Health Check](public/health.png)

### List Items

![List Items](public/list.png)

### Get by ID

![Get by ID](public/getbyid.png)

### Create Item

![Create Item](public/create.png)

### Update Item

![Update Item](public/update.png)

### Delete Item

![Delete Item](public/delete.png)

## 🛠 Local Setup (Tanpa Docker)

### Prasyarat

- PHP 8.1+
- Composer
- MongoDB running locally

### Steps

1. Install dependencies:

```bash
composer install
```

2. Setup environment:

```bash
cp .env.example .env
```

3. Run development server:

```bash
composer start
```

## 📁 Project Structure

```
src/
├── Controllers/       # HTTP request handlers
├── Repositories/      # Database operations
├── Services/          # Business logic
└── Support/           # Validators & helpers
public/
└── index.php         # Router entry point
vendor/               # Composer dependencies
```

## ⚙️ Docker Compose Configuration

- **PHP 8.2**: Runtime environment
- **MongoDB 7**: Database
- **Volumes**: `mongo_data` untuk persist database

## 🔧 Customization

Environment variables di `.env`:

- `MONGO_URI`: MongoDB connection string (default: `mongodb://mongo:27017`)
- Server runs on port `8080`

## 📝 Notes

- Validasi penuh untuk CREATE (semua field required)
- UPDATE support partial fields (flexible)
- Error handling dengan pesan yang jelas
- Response format konsisten dengan `success` flag
