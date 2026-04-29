# Rencana Pengembangan Aplikasi Mobile (Capacitor) - Bird Farm MIS

## 1. Pendahuluan
Dokumen ini berisi perencanaan pengembangan aplikasi mobile pendamping untuk Bird Farm MIS menggunakan framework Capacitor. Aplikasi ini akan berdiri sebagai proyek terpisah (frontend) yang berkomunikasi dengan sistem backend Laravel yang sudah ada. Aplikasi ini melayani dua peran utama: **Admin** dan **Karyawan**, dengan fokus pada kolaborasi *real-time* dan kemudahan akses di lapangan.

---

## 2. Arsitektur Sistem
- **Frontend**: Pure HTML, CSS, JS (Vanilla). Dibungkus menjadi aplikasi native Android/iOS menggunakan Capacitor.
- **Backend API**: REST API berbasis Laravel (menggunakan Laravel Sanctum untuk Autentikasi).
- **Real-time Engine**: WebSockets (Laravel Reverb atau Pusher) untuk update status papan tugas secara instan ke semua perangkat.
- **Push Notifications**: Firebase Cloud Messaging (FCM) untuk pengiriman notifikasi pengingat dan peringatan.

---

## 3. Detail Fitur Mobile

### 3.1. 👨‍💼 Mobile (Admin)
*Versi ringkas dari web, memungkinkan pemantauan dari mana saja.*
- **Dashboard Ringkas**: Menampilkan metrik utama peternakan (produksi telur hari ini, status kesehatan burung, progres tugas).
- **Monitoring Tugas Real-time**: Melihat daftar tugas karyawan hari ini. Dapat memantau siapa yang sudah klik *Done* dan tugas mana yang masih menggantung.
- **Notifikasi Peringatan**: Menerima *Push Notification* otomatis jika ada tugas yang sudah melewati batas waktu jadwal namun belum diselesaikan oleh Karyawan mana pun.

### 3.2. 👷 Mobile (Karyawan)
*Aplikasi operasional lapangan yang difokuskan pada kecepatan dan koordinasi.*
- **Papan Tugas Bersama (Beranda)**: 
  - Menampilkan daftar semua tugas hari ini yang bersifat *shared* (untuk semua karyawan).
  - Tampilan *real-time*: Jika Karyawan A klik *Done*, status di HP Karyawan B akan otomatis berubah menjadi ✅ Selesai tanpa perlu *refresh*.
  - Menghindari duplikasi pekerjaan.
- **Tombol Cepat "Done"**:
  - Tombol aksi tunggal di setiap tugas *Pending*.
  - Saat ditekan: Mencatat waktu aktual penyelesaian, mencatat nama karyawan pelaksana, merubah status tugas di seluruh sistem, dan meng-update dashboard Admin.
- **Riwayat Tugas Saya**:
  - Tab khusus untuk melihat *history* pekerjaan yang diselesaikan oleh karyawan yang sedang login.
  - Menampilkan tanggal, waktu, jenis tugas, dan status penyelesaian (Tepat Waktu / Terlambat).
- **Lapor Kesehatan Burung**:
  - Form darurat di lapangan.
  - Karyawan memilih Kandang ➔ Burung ➔ Kondisi (Sakit/Cedera/Mati) ➔ Catatan Singkat.
  - *Submit* laporan akan langsung memicu notifikasi *real-time* ke Dashboard Admin.
- **Notifikasi Push Otomatis**:
  - Menerima pengingat sesuai jadwal (Contoh: 🔔 *"Waktunya memberi pakan Kandang A!"*).

---

## 4. Alur Kerja Sistem (Workflow) Keseluruhan

1. **Perencanaan (Web)**: Admin membuat/mengatur jadwal operasional di sistem Web.
2. **Broadcasting Notifikasi**: Sistem secara otomatis mengirimkan *Push Notification* ke HP seluruh karyawan sesuai waktu jadwal.
3. **Papan Tugas Bersama**: Semua karyawan membuka aplikasi dan melihat papan daftar tugas yang sama.
4. **Eksekusi & Sinkronisasi**:
   - Karyawan A menyelesaikan tugas "Pakan Kandang A" dan menekan tombol **Done**.
   - Sistem merespons seketika: Mengubah status tugas tersebut di HP Karyawan A, Karyawan B, Karyawan C, dan Dashboard Admin menjadi ✅ Selesai.
5. **Fokus Lanjutan**: Karyawan B melihat tugas "Pakan Kandang A" sudah selesai, sehingga ia langsung beralih mengerjakan tugas lain (misal: "Pembersihan Kandang B").
6. **Pemantauan Admin**: Admin dapat melihat progres pekerjaan lapangan secara *real-time* dari aplikasi Mobile-nya.

---

## 5. Kebutuhan API (Sudah Tersedia di Backend)
Aplikasi mobile ini akan mengkonsumsi Endpoint API yang sudah disiapkan di backend Laravel:
- **Autentikasi & Profil**:
  - `POST /api/auth/login` (Login mendapatkan token).
  - `POST /api/auth/logout` (Logout hapus token).
  - `GET /api/auth/profile` (Melihat data user aktif).
  - `PUT /api/profile/fcm-token` (Mendaftarkan token perangkat untuk Push Notification).
- **Tugas (Tasks)**:
  - `GET /api/tasks` (Mengambil Papan Tugas Bersama hari ini).
  - `PATCH /api/tasks/{task}/done` (Aksi menyelesaikan tugas, memicu sinkronisasi).
- **Laporan Kesehatan**:
  - `GET /api/health-reports` (Melihat daftar laporan).
  - `POST /api/health-reports` (Submit laporan kesehatan dari lapangan).
- **Notifikasi In-App**:
  - `GET /api/notifications` (Melihat notifikasi).
  - `PATCH /api/notifications/{notification}/read` (Menandai notifikasi telah dibaca).
  - `PATCH /api/notifications/read-all` (Menandai semua notifikasi telah dibaca).

---

## 6. Langkah Implementasi (Next Steps)
1. **Setup Environment Mobile**: Buat folder terpisah (misal: `mobile-app`), inisialisasi file `index.html`, `style.css`, dan `app.js`.
2. **Integrasi Capacitor**: Jalankan `npm i @capacitor/core @capacitor/cli` dan konfigurasikan Capacitor untuk membungkus kode web ke Android/iOS.
3. **Mobile UI/UX Development**: Membangun tampilan menggunakan Vanilla HTML/CSS.
4. **API Fetching**: Menulis fungsi Javascript `fetch()` untuk mengkonsumsi API yang disebutkan di atas dan menyimpan token di `localStorage`.
5. **WebSockets Configuration**: Menggunakan library Javascript tambahan (seperti Laravel Echo) di sisi client untuk menangkap *event real-time* dari backend.
6. **FCM Integration**: Menambahkan fitur *Push Notification* menggunakan `@capacitor/push-notifications`.
7. **Testing Postman**: Menguji coba API menggunakan koleksi Postman yang telah disediakan sebelum diimplementasikan di kode JavaScript.
