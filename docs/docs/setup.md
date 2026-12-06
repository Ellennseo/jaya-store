# Setup Jaya Store

Prasyarat: XAMPP (PHP 8.1+), Composer, Git.
Di C:\xampp\php\php.ini pastikan extension=intl aktif (tanpa tanda ;).

1. Clone ke folder htdocs
   cd C:\xampp\htdocs
   git clone https://github.com/USERNAME/jaya-store.git
   cd jaya-store

2. Pasang library
   composer install

3. Salin file "env" menjadi ".env", lalu isi:
   CI_ENVIRONMENT = development
   database.default.hostname = 127.0.0.1
   database.default.database = jaya-store
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi

   Pilih salah satu cara menjalankan:
   a) Apache XAMPP  -> app.baseURL = 'http://localhost/jaya-store/public/'
   b) php spark serve -> app.baseURL = 'http://localhost:8080/'

4. Nyalakan Apache dan MySQL di XAMPP.
   Buka http://localhost/phpmyadmin, buat database kosong bernama: jaya-store

5. Buat tabel dan data awal
   php spark migrate
   php spark db:seed UserSeeder
   php spark db:seed DemoUserSeeder
   php spark db:seed ProdukSeeder

6. Buka aplikasi
   a) http://localhost/jaya-store/public/
   b) jalankan "php spark serve", lalu buka http://localhost:8080

Akun demo:
- Admin     : admin@jaya.test / admin12345
- Kasir     : kasir@jaya.test / kasir12345
- Pelanggan : pelanggan@jaya.test / pelanggan12345