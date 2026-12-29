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
Akun demo (dibuat oleh UserSeeder, ganti password sebelum dipakai sungguhan):
- Admin     : admin@jaya.test / admin12345        -> pesanan masuk, produk dan stok, kategori, data toko, akun kasir
- Pemilik   : pemilik@jaya.test / pemilik12345    -> dashboard, laporan penjualan, tambah stok
- Kasir     : kasir@jaya.test / kasir12345        -> pesanan masuk, scan nota, cetak nota, tambah stok
- Pelanggan : pelanggan@jaya.test / pelanggan12345 -> belanja dan riwayat pesanan

Setelah menarik pembaruan kode (git pull), jalankan lagi:
   php spark migrate
   php spark db:seed UserSeeder

Data toko (nama, alamat, WhatsApp, jam buka, ongkir, tutup sementara) diatur
admin di menu Toko > Data toko, tidak perlu mengubah kode.

Kirim email lupa password lewat Gmail (gratis):
1. Akun Google toko harus memakai Verifikasi 2 Langkah.
2. Buka https://myaccount.google.com/apppasswords, buat "App password"
   bernama Jaya Store, salin 16 hurufnya.
3. Tambahkan di .env (jangan pernah di-commit):
   email.fromEmail  = 'emailtoko@gmail.com'
   email.fromName   = 'Jaya Store'
   email.protocol   = 'smtp'
   email.SMTPHost   = 'smtp.gmail.com'
   email.SMTPUser   = 'emailtoko@gmail.com'
   email.SMTPPass   = 'abcd efgh ijkl mnop'
   email.SMTPPort   = 587
   email.SMTPCrypto = 'tls'
   email.mailType   = 'html'
Tanpa pengaturan ini, saat CI_ENVIRONMENT = development link reset
ditampilkan di layar "Cek email Anda" supaya tetap bisa dicoba.

Scan Nota memakai kamera, yang hanya bisa dinyalakan lewat https atau
localhost. Di HP lewat Wi-Fi (http://192.168.x.x) pakai "Atau pakai foto
kode QR", atau ketik kodenya.