# ADN Travel Booking - Laravel

Project nay la phien ban `Laravel-only` duoc chuyen doi tu de tai web dat tour cua nhom. He thong hien tai dung:

- `Laravel 12`
- `Blade + Tailwind`
- `MySQL`
- `Laravel Breeze` cho auth

## Pham vi da hoan thanh

Public:

- Trang chu
- Danh sach tour
- Chi tiet tour
- Dang ky / dang nhap
- Tao booking tu trang chi tiet tour
- Lich su booking cua user
- Payment demo tren booking
- Review cho booking `COMPLETED`

Admin:

- Dashboard tong quan
- Quan ly tours
- Quan ly bookings
- Quan ly payments
- Quan ly reviews
- Quan ly users va role

## Luong nghiep vu chinh

1. User dang ky hoac dang nhap.
2. User vao danh sach tour, mo chi tiet tour.
3. User tao booking, he thong luu `PENDING`.
4. User tao payment demo cho booking `PENDING`.
5. Admin xac nhan payment:
   Booking chuyen sang `CONFIRMED`
   Payment chuyen sang `PAID`
6. Khi booking duoc cap nhat sang `COMPLETED`, user moi co quyen gui review.

## Cau truc chuc nang

- `app/Http/Controllers/TourController.php`
- `app/Http/Controllers/BookingController.php`
- `app/Http/Controllers/PaymentController.php`
- `app/Http/Controllers/ReviewController.php`
- `app/Http/Controllers/Admin/DashboardController.php`
- `app/Http/Controllers/Admin/TourController.php`
- `app/Http/Controllers/Admin/BookingController.php`
- `app/Http/Controllers/Admin/PaymentController.php`
- `app/Http/Controllers/Admin/ReviewController.php`
- `app/Http/Controllers/Admin/UserController.php`

## Database chinh

- `users`
- `tours`
- `bookings`
- `booking_customers`
- `payments`
- `reviews`

## Tai khoan demo

Admin:

- `admin@adntravel.vn` / `admin123`
- `ops@adntravel.vn` / `ops12345`

Staff:

- `staff1@gmail.com` / `123456`

User:

- `user1@gmail.com` / `123456`
- `user2@gmail.com` / `123456`
- `user3@gmail.com` / `123456`

## Cai dat local

Yeu cau:

- `PHP 8.2+`
- `Composer`
- `Node.js`
- `MySQL`

### 1. Tao database

```sql
CREATE DATABASE travel_booking_laravel
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

### 2. Cai dependencies

```bash
composer install
npm install
```

### 3. Cau hinh environment

File `.env.example` da duoc chinh san cho MySQL. Copy sang `.env` neu can:

```bash
copy .env.example .env
php artisan key:generate
```

### 4. Migrate va seed

```bash
php artisan migrate:fresh --seed
```

### 5. Build asset

```bash
npm run build
```

Neu dung PowerShell tren Windows va gap loi execution policy voi `npm`, co the dung:

```bash
npm.cmd run build
```

Neu muon chay dev dong thoi PHP + Vite:

```bash
composer run dev
```

Hoac chay rieng:

```bash
php artisan serve
npm run dev
```

## Lenh huu ich

```bash
php artisan route:list
php artisan test
php artisan migrate:fresh --seed
```

## Truoc khi push len Git

Project da cau hinh `.gitignore` de khong dua cac file/thuc muc sau len repo:

- `.env`
- `vendor/`
- `node_modules/`
- `public/build/`
- `.phpunit.result.cache`
- cac file IDE/cache/log thong dung

Nen commit `.env.example`, `composer.lock` va `package-lock.json` de nguoi khac cai dat dung phien ban dependency.

Lenh kiem tra nen chay truoc khi push:

```bash
php artisan test
npm.cmd run build
```

## Tinh trang hien tai

Da verify:

- auth hoat dong
- tour public/admin hoat dong
- booking hoat dong
- payment demo hoat dong
- review hoat dong
- admin dashboard + booking/user/payment/review management hoat dong

Test suite hien tai:

- `42 passed`

## Ghi chu cho buoi demo

- Booking moi tao mac dinh la `PENDING`
- Payment demo khong ket noi cong thanh toan that
- Admin phai vao `Payment Management` de xac nhan payment
- User chi review duoc khi booking da `COMPLETED`

## Huong phat trien tiep

- Them upload anh that cho tour thay vi URL
- Them admin CRUD chi tiet hon cho booking customers
- Them bieu do thong ke doanh thu
- Tach `Form Request` cho cac module lon
- Bo sung README/slide theo yeu cau mon hoc cua giang vien
