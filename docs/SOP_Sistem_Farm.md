# Panduan Operasional Sistem (SOP) - Bird Farm MIS

Dokumen ini menjelaskan alur kerja (flow) dan aturan penggunaan sistem untuk peran **Admin** dan **Karyawan**.

---

## 1. Alur Login & Hak Akses
*   **Login**: Semua pengguna masuk melalui halaman login yang sama menggunakan Email dan Password.
*   **Hak Akses**:
    *   **Admin**: Memiliki akses penuh ke manajemen data master, pengaturan jadwal, monitoring seluruh operasional, dan pengelolaan akun karyawan.
    *   **Karyawan**: Memiliki akses terbatas pada kegiatan operasional harian (Tugas, Produksi, dan Laporan Kesehatan).

---

## 2. Alur Manajemen Jadwal & Tugas
Sistem ini membedakan antara **Master Jadwal** (Template) dan **Daftar Tugas** (Realisasi).

### Alur Kerja:
1.  **Admin** membuat "Master Jadwal Rutin" (Contoh: Pakan Pagi jam 08:00, Perulangan: Harian).
2.  **Sistem** secara otomatis men-generate (membuat) daftar tugas nyata untuk 7 hari ke depan segera setelah Master Jadwal disimpan.
3.  **Karyawan** melihat daftar tugas tersebut di menu **"Tugas Saya"**.
4.  **Karyawan** mengerjakan tugas dan menekan tombol **"SELESAI"**.
5.  **Admin** dapat memantau progres tugas di menu **"Monitoring Tugas"**.

---

## 3. Alur Produksi Telur (Harian)
Digunakan untuk mencatat hasil panen telur dari setiap kandang.

### Ketentuan & Alur:
1.  **Karyawan** masuk ke menu **"Input Produksi"**.
2.  **Karyawan** memilih Kandang, Tanggal, dan mengisi Jumlah Telur.
3.  **Multi-Input**: Karyawan dapat menginput lebih dari satu kali untuk kandang yang sama di hari yang sama (misal: panen pagi dan panen sore). Sistem akan menjumlahkan totalnya secara otomatis di Dashboard.
4.  **Admin** melihat grafik tren produksi di Dashboard untuk memantau performa peternakan.

---

## 4. Alur Laporan Kesehatan & Penanganan
Digunakan jika ditemukan burung yang sakit, cedera, atau mati.

### Alur Kerja:
1.  **Karyawan** menemukan burung bermasalah dan masuk ke menu **"Lapor Kesehatan"**.
2.  **Karyawan** memilih Burung (berdasarkan Kode), Kondisi (Sakit/Cedera/Mati), dan mengisi Detail Keluhan.
3.  **Sistem** otomatis mengubah status kesehatan burung tersebut di database sesuai laporan.
4.  **Admin** melihat laporan masuk di menu **"Kesehatan Burung"** dengan status **PENDING**.
5.  **Admin** melakukan pengecekan dan mengubah status menjadi **PROSES** (Kondisi burung otomatis berubah menjadi `PERAWATAN`).
6.  **Admin** menyelesaikan penanganan dan mengubah status menjadi **SELESAI** (Kondisi burung otomatis kembali menjadi `SEHAT`, kecuali jika burung mati).

---

## 5. Alur Manajemen Data Master (Admin Only)
Admin bertanggung jawab menjaga keakuratan data fundamental:
*   **Kandang**: Menambah atau mengubah data kandang.
*   **Data Burung**: Menambah burung baru, memindahkan kandang, atau melihat riwayat medis burung.
*   **Data Karyawan**: Mengelola akun login untuk staf lapangan.

---

## 6. Ketentuan Teknis Penting
*   **Pembaruan Tugas Otomatis**: Setiap tengah malam (00:00), sistem menjalankan perintah otomatis untuk men-generate tugas baru untuk 7 hari ke depan.
*   **Keamanan**: Jangan membagikan akun Admin kepada Karyawan karena Admin memiliki wewenang untuk menghapus seluruh data produksi dan laporan kesehatan.
