# 05. Refleksi Nilai AIK Berkemajuan

Pengembangan platform **SmartStore (BAWARA)** di Universitas Muhammadiyah Cirebon (UMC) tidak hanya berorientasi pada kecakapan teknis rekayasa perangkat lunak, tetapi juga menginternalisasi nilai-nilai **Al-Islam dan Kemuhammadiyahan (AIK) Berkemajuan** dalam setiap fitur dan proses kerja tim Scrum.

---

## 1. Amanah dan Kejujuran (*Shiddiq*) dalam Transaksi & Pelaporan
Dalam pengelolaan usaha ritel maupun warung sembako, pencatatan transaksi tunai, kasbon/piutang pelanggan, serta mutasi keluar-masuk barang sangat rentan terhadap kelalaian maupun kecurangan.
- **Implementasi Teknis:** Sistem menyediakan pencatatan otomatis pada `riwayat_stok`, `riwayat_aktivitas` (audit trail operator), serta pemisahan hak akses berbasis peran (`admin`, `kasir`, `gudang`). Pembatalan transaksi tidak menghapus data secara diam-diam, melainkan membalik stok secara transparan melalui alur retur dan mencatat alasan pembatalannya.
- **Refleksi Scrum:** Pada catatan *Daily Stand-up* dan riwayat commit Git, setiap progres, kekurangan (misalnya temuan 103 isu SonarCloud dan belum tersedianya migrasi Laravel), serta perbaikannya dilaporkan secara jujur tanpa ditutup-tutupi.

## 2. Itqan (Profesionalitas & Kesungguhan dalam Berkarya)
Islam mengajarkan agar setiap pekerjaan dilakukan secara *itqan*—rapi, teliti, dan berkualitas tinggi.
- **Implementasi Teknis:** Ketika analisis statis **SonarCloud** menunjukkan kegagalan *Quality Gate* (Reliability Rating C), perbaikan dilakukan secara menyeluruh pada 29 file (memperbaiki promise handling di `bot-wa/bot.js`, struktur header tabel PDF, dan aksesibilitas label form pada Blade) hingga memenuhi standar kualitas **Rating A**, serta dilengkapi pengujian otomatis PHPUnit untuk memastikan logika FEFO, RBAC, piutang, dan chatbot berjalan andal.
- **Refleksi Kerja:** Penataan commit menggunakan konvensi *Conventional Commits* mencerminkan kedisiplinan profesional agar kode mudah dipelihara oleh pengembang lain di masa depan.

## 3. Ta'awun (Tolong-Menolong & Kebermanfaatan Nyata bagi UMKM)
Semangat Islam Berkemajuan menekankan bahwa ilmu pengetahuan harus menghadirkan kemaslahatan (*rahmatan lil 'alamin*), termasuk memberdayakan pelaku UMKM dan warung tradisional.
- **Implementasi Teknis:** Fitur **Predictive Restock (Moving Average)** membantu pemilik warung menghindari kehabisan stok barang pokok maupun penumpukan modal berlebih. Fitur **Multi-Batch FEFO** mencegah kerugian akibat barang kedaluwarsa, sedangkan **WhatsApp Chatbot Zero-Cost** memungkinkan pelaku UMKM memanfaatkan otomasi layanan pelanggan tanpa terbebani biaya API komersial.

## 4. Tajdid (Pembaruan & Inovasi Berkelanjutan)
Nilai *tajdid* mendorong transformasi digital dari sistem pencatatan manual menuju tata kelola modern yang adaptif.
- **Implementasi Teknis:** Penggabungan manajemen POS, pelacakan batch FEFO, peramalan permintaan, laporan PDF/Excel otomatis, dan chatbot WhatsApp dalam satu platform web merupakan wujud pembaruan teknologi tepat guna yang tetap mudah digunakan oleh kasir maupun pengelola warung sehari-hari.
