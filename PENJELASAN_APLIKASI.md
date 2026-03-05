# Marketplace Katering - Penjelasan Aplikasi

## 1. Gambaran Umum Aplikasi

Jadi, Marketplace Katering ini adalah platform yang menghubungkanvendor catering dengan kantor-kantor yang mau pesan makan siang. Jadi ceritanya ada dua jenis pengguna utama di sini: merchant alias vendor catering yang menjual makanan, dan customer yang biasanya mewakili kantor atau perusahaan yang mau pesan makan siang untuk karyawan mereka.

Ada juga admin yang ngatur semuanya, dari menyetujui merchant baru sampai memantau transaksi yang masuk.

Intinya begini: merchant daftar dan isi menu, customer pesan dari menu yang tersedia, lalu ada proses pembayaran dan verifikasi. Semuanya online dan tertata rapi.

---

## 2. Alur Pengguna Umum (Pengunjung)

Orang yang baru buka website ini akan langsung nemu halaman utama. Di sana ada banner-banner promosi yang bisa di-klik kalo misalnya admin lagi ada promo tertentu. Trus di bawahnya ada kumpulan menu-menu terbaru dari merchant-merchant yang sudah aktif dan disetujui admin.

Pengunjung bisa lihat-lihat dulu tanpa harus login. Kalo mau pesan atau lihat detail merchant, baru perlu login atau daftar.

---

## 3. Alur Customer

### Daftar dan Login

Jadi kalo seseorang mau mulai pesan makan siang, dia harus daftar dulu dengan klik tombol Register di halaman utama. Nanti dia isi nama, email, password, dan pilih role "customer". Kalo mau jadi merchant (penjual makanan), pilih role "merchant".

Setelah daftar, customer langsung bisa login dan masuk ke dashboard mereka.

### Melihat dan Memilih Merchant

Dari dashboard, customer bisa ke halaman browse merchant. Di situ mereka bisa cari merchant berdasarkan nama, kota, atau kategori makanan. Yang muncul di sini hanya merchant-merchant yang sudah disetujui admin dan tidak sedang di-suspend.

Kalo nemu merchant yang cocok, klik aja untuk lihat detail. Nanti akan muncul semua menu yang tersedia dari merchant tersebut beserta harganya.

### Checkout dan Pemesanan

Pilih menu yang diinginkan dengan memasukkan jumlah (qty), pilih tanggal pengantaran, boleh isi catatan kalo ada instruksi khusus, lalu klik checkout.

Sistem otomatis akan generate nomor order dan invoice. Invoice ini berfungsi sebagai tagihan yang harus dibayar oleh customer.

### Melihat Invoice

Setelah checkout berhasil, customer akan diarahkan ke halaman invoice. Di situ bisa lihat detail pesanan mulai dari menu apa aja yang dipesan, total harga, dan status pembayarannya.

### Upload Bukti Pembayaran

Kalo invoice masih berstatus unpaid, customer bisa upload bukti pembayaran. Mereka isi metode pembayaran (transfer atau cash), nama pengirim, nomor referensi kalo ada, dan upload foto bukti transfer. Setelah submit, status pembayaran akan jadi "submitted" dan tunggu verifikasi dari merchant.

Kalo merchant sudah approve pembayaran, status invoice akan berubah jadi "paid" dan pesanan otomatis dikonfirmasi.

---

## 4. Alur Merchant

### Daftar dan Menunggu Persetujuan

Merchant daftar melalui halaman register dengan memilih role "merchant". Mereka isi nama perusahaan, kota, dan nomor telepon.

Setelah daftar, merchant langsung bisa login ke dashboard mereka. Tapi ada bedanya: merchant baru belum bisa ditampilkan ke customer sebelum disetujui admin. Jadi ada pesan yang bilang "Menunggu persetujuan admin".

### Login dan Mengisi Profil

Merchant login seperti biasa. Di dashboard mereka bisa edit profil perusahaan, alamat, deskripsi, dan nomor telepon.

### Mengelola Menu

Di bagian menu, merchant bisa tambah menu baru dengan mengisi nama, deskripsi, harga, dan kategori. Bisa upload foto makanan juga. Menu yang ditambah bisa diaktifkan atau dinonaktifkan sewaktu-waktu.

Merchant juga bisa edit atau hapus menu yang sudah ada.

### Menerima Pesanan

Kalo ada customer yang checkout, order akan masuk ke halaman orders merchant. Di situ merchant bisa lihat siapa yang pesan, menu apa saja, tanggal pengantaran, dan catatan dari customer.

Merchant bisa ubah status pesanan, mulai dari pending (menunggu), confirmed (dikonfirmasi), rejected (ditolak), delivered (dikirim), sampai completed (selesai). Kalo ada masalah, bisa cancel pesanan.

### Memverifikasi Pembayaran

Bagian yang penting adalah verifikasi pembayaran. Di halaman payments, merchant bisa lihat bukti-bukti pembayaran yang sudah di-upload customer.

Merchant bisa pilih untuk approve atau reject pembayaran. Kalo approve, otomatis invoice akan berubah jadi paid dan pesanan akan dikonfirmasi. Kalo reject, customer harus upload bukti pembayaran lagi.

### Melihat Invoice

Merchant juga bisa lihat invoice-invoice yang sudah dibuat untuk pesanan mereka, bisa download kalo perlu.

---

## 5. Alur Admin

### Login dan Dashboard

Admin login seperti biasa. Di dashboard ada ringkasan angka-angka penting: berapa uang yang masuk hari ini dan bulan ini, berapa jumlah order, berapa invoice yang belum dibayar, dan berapa merchant yang masih menunggu persetujuan.

### Mengelola Merchant

Di halaman merchants, admin bisa lihat semua merchant yang daftar. Ada filter untuk lihat yang pending (belum disetujui), yang sudah approved, atau yang lagi di-suspend.

Untuk approve merchant, klik tombol approve. Untuk suspend (nonaktifkan sementara), harus isi alasan suspension. Kalo merchant sudah di-suspend, admin bisa unsuspend kapan saja.

### Mengelola Banner

Admin bisa tambah, edit, atau hapus banner yang muncul di halaman utama. Banner bisa diaktifkan atau dinonaktifkan dengan toggle button.

### Monitor Sistem

Halaman monitor berfungsi untuk memantau semua aktivitas di sistem. Ada tiga bagian: daftar order terbaru, invoice yang belum dibayar, dan pembayaran yang masih menunggu verifikasi. Semua ini bisa di-filter dan di-search.

### Laporan

Di dashboard admin juga ada laporan sederhana yang menunjukkan performa: siapa merchant dengan penjualan tertinggi bulan ini, berapa total pendapatan, dan lain sebagainya.

---

## 6. Contoh Skenario Penggunaan

Begini ceritanya. Ada sebuah kantor ingin pesan makan siang untuk karyawan hari Senin.

**Langkah 1**: Admin kantor (sebut saja Budi) buka website Marketplace Katering. Dia lihat-lihat dulu menu di halaman utama, tertarik dengan beberapa vendor catering.

**Langkah 2**: Budi daftar sebagai customer dengan mengisi form registrasi. Setelah verifikasi email, dia langsung login.

**Langkah 3**: Budi browse merchant, cari yang menyediakan menu prasmanan karena banyak karyawan. Nemu "Catering Nusantara" yang cocok. Klik lihat detail, muncul berbagai menu yang tersedia.

**Langkah 4**: Budi pilih menu untuk 50 orang, masukkan jumlah porsinya di setiap menu, pilih tanggal pengantaran Senin depan, isi catatan "diantar jam 11 siang", lalu checkout.

**Langkah 5**: Sistem buat pesanan dengan nomor ORD-20240315-0001 dan invoice INV-20240315-0001. Budi diarahkan ke halaman invoice.

**Langkah 6**: Budi transfer uang sebesar total tagihan ke rekening catering, lalu upload bukti transfer di halaman invoice dengan mengisi metode transfer, nama pengirim, dan upload foto struk.

**Langkah 7**: Status pembayaran jadi "submitted". Merchant "Catering Nusantara" dapat notifikasi ada pembayaran baru, mereka cek bukti transfer Budi, lalu klik approve karena sudah sesuai.

**Langkah 8**: Invoice berubah jadi "paid" dan pesanan otomatis dikonfirmasi. Status order berubah dari pending jadi confirmed. Catering siap menyiapkan makanan untuk hari Senin.

**Langkah 9**: Hari Senin tiba, catering antar makanan, staff kantornya terima makanan. Merchant update status pesanan jadi "delivered", lalu setelah dikonfirmasi sampai, jadi "completed".

Selesai! Semua proses berjalan online dari awal sampai akhir tanpa perlu telepon atau datang langsung ke tempat catering.
