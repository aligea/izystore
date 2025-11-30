- Setel koneksi database di file config.php
- database nya sesuai dengan yg ko steven download di wietravel
- untuk pengembangan program, cukup tambah folder2 yang ada di adminweb/modules
- jika url mngarah ke -> misal http://localhost/adminweb/user berarti file2 yg berhubungan ada di folder adminweb/modules/user ; lalu skrip otomatis mengakses semua file php yg ada di folder tsb (saya bikin 1 folder cuma 1 file php saja per folder module)









$app->get('/user', 'getview')->name('user-view');

bagian get = setel router url nya
bagian name = itu saya bikin agar url tsb di namai sebagai modul untuk keperluan otorisasi.
