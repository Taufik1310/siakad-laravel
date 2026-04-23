# 📚 Sistem Informasi Akademik (SIAKAD)

## ⚙️ Cara Menjalankan Project

### 1. Clone Repository
```bash
git clone https://github.com/Taufik1310/siakad-laravel.git
cd siakad-laravel
```

### 2. Install Dependency
```bash
composer install
npm install
```

### 3. Copy File Environment
```bash
cp .env.example .env
```

### 4. Konfigurasi Database

Edit file `.env`:

```env
DB_DATABASE=siakad
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Generate App Key
```bash
php artisan key:generate
```

### 6. Migrasi & Seeder Database
```bash
php artisan migrate --seed
```

### 7. Jalankan Server Laravel
```bash
php artisan serve
```

Akses di browser:
```
http://127.0.0.1:8000
```

---

## 🎨 Setup Tailwind CSS

Project ini menggunakan Tailwind CSS via Vite.

### ▶️ Jalankan Tailwind (Development)
```bash
npm run dev
```

### 🚀 Build untuk Production
```bash
npm run build
```

### 💡 Menjalankan Project (2 Terminal)

Jalankan bersamaan:

Terminal 1:
```bash
php artisan serve
```

Terminal 2:
```bash
npm run dev
```

---

## 👤 Akun Login Default (Seeder)

```
Email: taufik@example.com
Password: taufik123
```

---


## 📌 Catatan

- Pastikan MySQL aktif
- Gunakan Laragon
- Jalankan migrate sebelum digunakan

---

## ✨ Author

Taufik Ismail
