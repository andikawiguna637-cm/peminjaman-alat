# Sistem Peminjaman Alat

Aplikasi web untuk manajemen peminjaman alat dengan 3 jenis akun: Admin, Petugas, dan Peminjam.

## Fitur

### Admin Features
- **Login/Logout**: Autentikasi dengan role-based access
- **CRUD Users**: Kelola pengguna (admin, petugas, peminjam)
- **CRUD Tools**: Kelola data alat dan stok
- **CRUD Categories**: Kelola kategori alat
- **CRUD Loans**: Monitor dan kelola semua peminjaman
- **CRUD Returns**: Kelola pengembalian alat
- **Activity Logs**: Pantau semua aktivitas sistem

### Petugas Features  
- **Login/Logout**: Autentikasi khusus petugas
- **Loan Approval**: Menyetujui/menolak permintaan peminjaman
- **Return Monitoring**: Memantau dan memproses pengembalian
- **Report Generation**: Mencetak laporan (PDF)
- **Overdue Tracking**: Monitor peminjaman terlambat

### Peminjam Features
- **Login/Logout**: Autentikasi khusus peminjam
- **Browse Tools**: Melihat daftar alat yang tersedia
- **Loan Requests**: Mengajukan permintaan peminjaman
- **Return Tools**: Mengembalikan alat yang dipinjam
- **Loan History**: Melihat riwayat peminjaman

## Teknologi
- **Backend**: Laravel 13.0
- **Frontend**: Bootstrap 5.3
- **Database**: MySQL/SQLite
- **Authentication**: Laravel Sanctum (Role-based)

## Installation

### Prerequisites
- PHP 8.3+
- Composer
- MySQL/SQLite
- Node.js & NPM (untuk assets)

### Setup Steps

1. **Clone Repository**
```bash
git clone <repository-url>
cd peminjaman-alat
```

2. **Install Dependencies**
```bash
composer install
npm install
```

3. **Environment Setup**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Database Configuration**
Edit `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=peminjaman_alat
DB_USERNAME=root
DB_PASSWORD=
```

5. **Run Migrations & Seeders**
```bash
php artisan migrate
php artisan db:seed
```

6. **Build Assets**
```bash
npm run build
```

7. **Start Development Server**
```bash
php artisan serve
```

## Default Accounts

### Admin
- **Email**: admin@gmail.com
- **Password**: admin123

### Petugas
- **Email**: petugas@gmail.com  
- **Password**: petugas123

### Peminjam
- **Email**: peminjam@gmail.com
- **Password**: peminjam123

## Database Schema

### Tables
- **users**: Data pengguna dengan role (admin, petugas, peminjam)
- **categories**: Kategori alat
- **tools**: Data alat dengan stok dan kondisi
- **loans**: Data peminjaman alat
- **returns**: Data pengembalian alat
- **activity_logs**: Log aktivitas sistem
- **password_reset_tokens**: Token reset password
- **sessions**: Session management

## Routes Structure

### Admin Routes (`/admin/*`)
- `/dashboard` - Dashboard admin
- `/users` - CRUD users
- `/categories` - CRUD kategori
- `/tools` - CRUD alat
- `/loans` - Manajemen peminjaman
- `/returns` - Manajemen pengembalian
- `/activity-logs` - Log aktivitas

### Petugas Routes (`/petugas/*`)
- `/dashboard` - Dashboard petugas
- `/loans/pending` - Peminjaman menunggu approval
- `/loans/overdue` - Peminjaman terlambat
- `/returns` - Proses pengembalian
- `/reports` - Generate laporan

### Peminjam Routes (`/peminjam/*`)
- `/dashboard` - Dashboard peminjam
- `/tools` - Browse alat
- `/loans` - Riwayat peminjaman
- `/returns/history` - Riwayat pengembalian

## Security Features

- **Role-based Authentication**: Middleware untuk setiap role
- **CSRF Protection**: Built-in Laravel CSRF
- **Input Validation**: Validasi data pada semua form
- **SQL Injection Prevention**: Eloquent ORM protection
- **Activity Logging**: Tracking semua aktivitas penting

## File Structure

```
app/
- Http/Controllers/
  - Admin/          # Admin controllers
  - Petugas/        # Petugas controllers  
  - Peminjam/       # Peminjam controllers
- Models/           # Eloquent models
- Http/Middleware/  # Custom middleware

database/
- migrations/       # Database migrations
- seeders/         # Database seeders

resources/views/
- layouts/         # Layout templates
- admin/           # Admin views
- petugas/         # Petugas views
- peminjam/        # Peminjam views
- auth/            # Authentication views
```

## Development Notes

### Middleware
- `AdminMiddleware`: Hanya admin yang bisa akses
- `PetugasMiddleware`: Admin & petugas bisa akses
- `PeminjamMiddleware`: Semua user yang login bisa akses

### Model Relationships
- User hasMany Loans, ActivityLogs
- Category hasMany Tools
- Tool belongsTo Category, hasMany Loans
- Loan belongsTo User, Tool, approvedBy
- Return belongsTo Loan, processedBy

### Status Values
- **Loan Status**: pending, approved, rejected, borrowed, returned
- **Tool Condition**: good, fair, poor
- **Return Condition**: good, damaged, lost

## Contributing

1. Fork the repository
2. Create feature branch
3. Commit changes
4. Push to branch
5. Create Pull Request

## License

This project is licensed under the MIT License.
