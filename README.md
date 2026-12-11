# PrintGo

Aplikasi pemesanan jasa print online berbasis web (Laravel).

## Fitur
- Pemesanan dan upload dokumen
- Pilihan hitam putih atau berwarna, perkiraan harga otomatis
- Cek status pesanan dengan kode pesanan
- Login admin dan kelola status pesanan

## Cara menjalankan
1. composer install
2. Salin .env.example menjadi .env, lalu atur database
3. php artisan key:generate
4. php artisan migrate
5. php artisan db:seed
6. php artisan storage:link
7. php artisan serve

Akun admin: admin@printgo.test / admin123