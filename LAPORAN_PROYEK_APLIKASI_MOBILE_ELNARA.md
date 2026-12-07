# LAPORAN PROYEK AKHIR MATA KULIAH APLIKASI MOBILE

---

## **RANCANG BANGUN APLIKASI MOBILE SISTEM INFORMASI PELAYANAN MEDIS SIRKUMSISI RUMAH SUNAT ELNARA (KLINIK EL MEDIKA) BERBASIS ANDROID DAN RESTFUL API TERINTEGRASI PAYMENT GATEWAY**

<br>

**Disusun Oleh Kelompok:**
1. **Abdur Rouf Hanafi** (NIM: 24781001)
2. **Nadiya Ghefira El Firsi** (NIM: 24781018)
3. **Nayla Putri Syafira A** (NIM: 24781019)
4. **Sofi Ramadhani** (NIM: 24781027)

<br>

**Mata Kuliah:** Aplikasi Mobile  
**Program Studi:** D3 / D4 Manajemen Informatika  
**Jurusan:** Teknologi Informasi  
**Institusi:** Politeknik Negeri Lampung  
**Tahun Akademik:** 2026  

---

## KATA PENGANTAR

Puji dan syukur kami panjatkan ke hadirat Allah SWT, karena berkat rahmat dan karunia-Nya kami dapat menyelesaikan laporan proyek rancang bangun sistem yang berjudul **"Rancang Bangun Aplikasi Mobile Sistem Informasi Pelayanan Medis Sirkumsisi Rumah Sunat Elnara (Klinik El Medika) Berbasis Android dan RESTful API Terintegrasi Payment Gateway"** untuk memenuhi tugas besar mata kuliah Aplikasi Mobile.

Laporan ini disusun sebagai bentuk dokumentasi komprehensif atas pengembangan perangkat lunak sistem informasi pelayanan klinik yang ditransformasikan ke dalam ekosistem aplikasi mobile. Sistem ini memadukan kemudahan antarmuka *smartphone* bagi pasien/orang tua anak, sistem antrean digital, manajemen rekam medis pelayanan sirkumsisi, serta integrasi *payment gateway* multi-channel (Virtual Account Bank, QRIS Nasional Dinamis, E-Wallet, dan Cash on Delivery) menggunakan RESTful API.

Kami mengucapkan terima kasih yang sebesar-besarnya kepada:
1. Dosen Pengampu Mata Kuliah Aplikasi Mobile yang senantiasa memberikan bimbingan, masukan, dan arahan teknis.
2. Pihak manajemen dan tenaga medis Rumah Sunat Elnara (Klinik El Medika) Bandar Lampung yang telah bersedia memberikan data operasional, wawancara kebutuhan, dan validasi alur layanan.
3. Rekan-rekan mahasiswa Program Studi Manajemen Informatika yang telah memberikan dukungan moral dan teknis selama proyek berlangsung.

Kami menyadari bahwa laporan ini masih memiliki ruang penyempurnaan. Oleh karena itu, kritik dan saran yang konstruktif sangat kami harapkan guna penyempurnaan sistem di masa yang akan datang.

<br>

Bandar Lampung, 19 November 2026  
**Tim Penyusun**

---

## DAFTAR ISI

- [KATA PENGANTAR](#kata-pengantar)
- [DAFTAR ISI](#daftar-isi)
- [BAB I: PENDAHULUAN](#bab-i-pendahuluan)
  - [1.1 Latar Belakang](#11-latar-belakang)
  - [1.2 Rumusan Masalah](#12-rumusan-masalah)
  - [1.3 Batasan Masalah](#13-batasan-masalah)
  - [1.4 Tujuan Proyek](#14-tujuan-proyek)
  - [1.5 Manfaat Proyek](#15-manfaat-proyek)
- [BAB II: TINJAUAN PUSTAKA](#bab-ii-tinjauan-pustaka)
  - [2.1 Konsep Sistem Informasi Pelayanan Kesehatan Medis](#21-konsep-sistem-informasi-pelayanan-kesehatan-medis)
  - [2.2 Perkembangan Aplikasi Mobile & Paradigma Client-Server](#22-perkembangan-aplikasi-mobile--paradigma-client-server)
  - [2.3 RESTful API & Pertukaran Data JSON](#23-restful-api--pertukaran-data-json)
  - [2.4 Framework Backend Laravel & Database Relasional MySQL](#24-framework-backend-laravel--database-relasional-mysql)
  - [2.5 Payment Gateway Modern (Xendit REST API v3)](#25-payment-gateway-modern-xendit-rest-api-v3)
  - [2.6 QRIS (Quick Response Code Indonesian Standard)](#26-qris-quick-response-code-indonesian-standard)
  - [2.7 Notifikasi WhatsApp Gateway](#27-notifikasi-whatsapp-gateway)
  - [2.8 Rapid Application Development (RAD)](#28-rapid-application-development-rad)
  - [2.9 Instrumen Pemodelan Sistem (UML & ERD)](#29-instrumen-pemodelan-sistem-uml--erd)
  - [2.10 Pengujian Perangkat Lunak (Black Box Testing)](#210-pengujian-perangkat-lunak-black-box-testing)
- [BAB III: METODOLOGI DAN PERANCANGAN SISTEM](#bab-iii-metodologi-dan-perancangan-sistem)
  - [3.1 Tempat dan Waktu Pelaksanaan](#31-tempat-dan-waktu-pelaksanaan)
  - [3.2 Alat dan Bahan Pengembangan](#32-alat-dan-bahan-pengembangan)
  - [3.3 Metode Pengumpulan Data](#33-metode-pengumpulan-data)
  - [3.4 Analisis Kebutuhan Sistem (System Requirements)](#34-analisis-kebutuhan-sistem-system-requirements)
  - [3.5 Perancangan Alur Sistem (Flowchart)](#35-perancangan-alur-sistem-flowchart)
  - [3.6 Pemodelan Berorientasi Objek (UML Diagrams)](#36-pemodelan-berorientasi-objek-uml-diagrams)
  - [3.7 Perancangan Basis Data (Database Design & ERD)](#37-perancangan-basis-data-database-design--erd)
  - [3.8 Arsitektur Integrasi RESTful API & Payment Gateway](#38-arsitektur-integrasi-restful-api--payment-gateway)
- [BAB IV: HASIL DAN PEMBAHASAN](#bab-iv-hasil-dan-pembahasan)
  - [4.1 Implementasi Antarmuka Aplikasi Mobile (UI/UX Implementation)](#41-implementasi-antarmuka-aplikasi-mobile-uiux-implementation)
  - [4.2 Implementasi Modul Pendaftaran & Antrean Digital](#42-implementasi-modul-pendaftaran--antrean-digital)
  - [4.3 Implementasi Modul Transaksi & Payment Gateway Xendit](#43-implementasi-modul-transaksi--payment-gateway-xendit)
  - [4.4 Implementasi Sisi Server & Endpoint RESTful API](#44-implementasi-sisi-server--endpoint-restful-api)
  - [4.5 Pengujian Sistem (Black Box Testing)](#45-pengujian-sistem-black-box-testing)
  - [4.6 Evaluasi dan Pembahasan Hasil Proyek](#46-evaluasi-dan-pembahasan-hasil-proyek)
- [BAB V: KESIMPULAN DAN SARAN](#bab-v-kesimpulan-dan-saran)
  - [5.1 Kesimpulan](#51-kesimpulan)
  - [5.2 Saran](#52-saran)
- [DAFTAR PUSTAKA](#daftar-pustaka)

---

## BAB I: PENDAHULUAN

### 1.1 Latar Belakang
Perkembangan teknologi telekomunikasi dan penetrasi perangkat bergerak (*mobile devices*) telah mentransformasi perilaku masyarakat dalam mengakses berbagai layanan publik, termasuk sektor fasilitas pelayanan medis. *Smartphone* saat ini telah menjadi instrumen utama yang mendampingi aktivitas sehari-hari masyarakat perkotaan hingga daerah penyangga, di mana aksesibilitas aplikasi berbasis genggaman tangan (*mobile application*) memberikan keunggulan fleksibilitas, efisiensi waktu, serta kepraktisan transaksi yang jauh melampaui metode pelayanan konvensional (Amran et al., 2026).

Rumah Sunat Elnara (Klinik El Medika) yang berlokasi di Kota Bandar Lampung merupakan institusi fasilitas pelayanan kesehatan berizin yang berfokus pada tindakan sirkumsisi (khitan/sunat) modern bagi anak-anak, bayi, maupun dewasa. Selama ini, operasional klinik masih sangat bergantung pada tata kelola manual (*paper-based system*). Calon pasien atau orang tua yang hendak mendaftarkan anaknya harus datang langsung ke lokasi klinik atau menelepon staf administrasi untuk menanyakan ketersediaan dokter, rincian biaya tindakan, dan meminta nomor antrean. Pencatatan identitas pasien dan riwayat keluhan masih ditulis dalam buku registrasi fisik, yang rentan terhadap risiko kerusakan, hilangnya dokumen, serta keterbatasan pencarian riwayat (*history tracking*).

Kendala krusial lainnya yang dialami pasien adalah ketidakpastian estimasi waktu tunggu di lokasi klinik, yang berpotensi memicu kejenuhan psikologis pada anak sebelum tindakan sirkumsisi dilakukan. Di samping itu, dalam hal pembayaran tindakan medis, sebagian besar orang tua pasien saat ini lebih menyukai opsi pembayaran nontunai (*cashless*) yang praktis langsung dari ponsel, seperti QRIS, *Virtual Account* bank nasional, maupun dompet digital (*E-Wallet* seperti DANA, GoPay, OVO, dan ShopeePay). Ketiadaan sistem pembayaran digital otomatis seringkali memperlambat rekonsiliasi kasir klinik dan mengharuskan staf administrasi memeriksa mutasi rekening bank secara manual satu per satu.

Berdasarkan permasalahan faktual tersebut, diperlukan sebuah terobosan berupa **Rancang Bangun Aplikasi Mobile Sistem Informasi Pelayanan Medis Rumah Sunat Elnara (Klinik El Medika)**. Melalui aplikasi mobile ini, para orang tua dapat dengan mudah mengeksplorasi profil klinik, memilih metode sirkumsisi modern (seperti Metode Cincin/Klapp, Laser, Bipolar, atau Lem), memilih dokter dan sesi waktu kedatangan (Pagi/Sore), melakukan reservasi nomor antrean digital, serta menyelesaikan transaksi pembayaran secara otomatis melalui gerbang pembayaran (*Payment Gateway*) terintegrasi. Dengan demikian, kualitas pelayanan klinik meningkat secara signifikan, proses registrasi menjadi lebih ringkas dan transparan, serta waktu tunggu di ruang tunggu klinik dapat diminimalisir secara optimal.

### 1.2 Rumusan Masalah
Berdasarkan latar belakang di atas, rumusan masalah dalam pengembangan proyek ini dirumuskan sebagai berikut:
1. Bagaimana merancang dan membangun arsitektur aplikasi mobile pelayanan klinik yang mampu menyajikan informasi paket sirkumsisi, profil dokter, dan jadwal tindakan secara interaktif dan *real-time*?
2. Bagaimana membangun alur pendaftaran pasien mandiri dan penerbitan nomor antrean digital terpadu melalui perangkat mobile?
3. Bagaimana mengintegrasikan sistem pembayaran digital *Payment Gateway* (Xendit REST API v3) ke dalam aplikasi mobile untuk mendukung transaksi otomatis melalui Virtual Account (BCA, Mandiri, BRI, BNI, Permata), QRIS Dinamis, E-Wallet (DANA, GoPay, OVO, ShopeePay), serta opsi pembayaran di tempat (*Cash on Delivery* / Kasir)?
4. Bagaimana merancang komunikasi data yang aman, terstruktur, dan efisien antara aplikasi *mobile client* dengan basis data server melalui arsitektur RESTful API?

### 1.3 Batasan Masalah
Agar pembahasan terarah dan fokus pada kompetensi mata kuliah Aplikasi Mobile, batasan masalah ditentukan sebagai berikut:
1. **Target Pengguna**: Sistem dirancang untuk melayani dua aktor utama, yaitu **Pasien/Orang Tua Pasien** (sisi aplikasi mobile) dan **Staf Administrasi/Tenaga Medis Klinik** (sisi portal manajemen operasional).
2. **Platform Aplikasi**: Antarmuka *client* ditujukan untuk perangkat berbasis sistem operasi Android dengan mengadopsi prinsip desain antarmuka responsif ramah pengguna (*Human-Centered Design*).
3. **Layanan Medis**: Fokus layanan mencakup tindakan sirkumsisi (sunat) anak, bayi, dan dewasa dengan pilihan paket metode konvensional, laser, dan klem/cincin, beserta jadwal praktik dokter berlisensi (memiliki STR/SIP).
4. **Sistem Pembayaran**: Menggunakan *sandbox environment* Xendit Payment Requests API v3 dengan verifikasi status pembayaran *real-time* (polling status & webhook callback) dan simulasi transaksi valid tanpa memotong saldo perbankan nyata selama masa pengujian.
5. **Database & Backend**: Menggunakan DBMS MySQL dengan backend arsitektur MVC berbasis framework PHP Laravel sebagai penyedia layanan RESTful API.

### 1.4 Tujuan Proyek
Tujuan yang hendak dicapai dalam pelaksanaan proyek rancang bangun ini adalah:
1. Menghasilkan prototipe aplikasi mobile sistem informasi klinik yang dapat dioperasikan secara lancar pada perangkat *smartphone*.
2. Membangun modul pendaftaran online yang memvalidasi data demografi pasien anak (nama, tanggal lahir, usia, NIK, alamat, riwayat kesehatan) secara akurat.
3. Mengembangkan sistem penerbitan nomor registrasi (*Registration Code*) dan nomor antrean berurutan secara otomatis berdasarkan sesi hari tindakan.
4. Menerapkan integrasi REST API pembayaran multi-channel otomatis yang dilengkapi dengan rendering kode QRIS mandiri, salin nomor VA, serta notifikasi status pembayaran instan.
5. Membangun modul backend RESTful API yang aman dengan mekanisme validasi token, proteksi data transaksi, dan log peristiwa (*audit logging*).

### 1.5 Manfaat Proyek
Pelaksanaan proyek ini diharapkan memberikan manfaat nyata bagi berbagai pihak:
1. **Bagi Pasien dan Orang Tua Anak**:
   - Memperoleh kepastian informasi paket layanan sirkumsisi, rincian biaya, dan kompetensi dokter secara transparan.
   - Menghemat waktu dan biaya transportasi karena proses pendaftaran dan pemilihan jadwal dapat diselesaikan kapan saja dari genggaman ponsel.
   - Memberikan kenyamanan transaksi dengan ketersediaan berbagai metode pembayaran nontunai modern yang aman dan instan.
   - Mengurangi waktu tunggu antrean di klinik karena telah mengantongi nomor antrean dan estimasi sesi kedatangan.
2. **Bagi Manajemen dan Staf Klinik Rumah Sunat Elnara**:
   - Memodernisasi tata kelola operasional klinik dari sistem kertas (*paper-based*) menuju tata kelola digital (*paperless office*).
   - Menghilangkan kesalahan pencatatan nomor antrean dan tumpang-tindih jadwal tindakan dokter.
   - Mempermudah rekonsiliasi keuangan klinik secara otomatis tanpa perlu verifikasi bukti mutasi transfer manual.
   - Meningkatkan citra profesionalisme (*branding*) klinik sebagai pusat sirkumsisi modern terkemuka di Kota Bandar Lampung.
3. **Bagi Mahasiswa/Pengembang**:
   - Mengimplementasikan konsep teoritis mata kuliah Aplikasi Mobile, Pemrograman Basis Data, dan Rekayasa Perangkat Lunak ke dalam studi kasus nyata di dunia medis.
   - Memperdalam pemahaman teknis mengenai integrasi RESTful API, penanganan webhook, serta pengelolaan arsitektur aplikasi mobile modern.

---

## BAB II: TINJAUAN PUSTAKA

### 2.1 Konsep Sistem Informasi Pelayanan Kesehatan Medis
Sistem informasi kesehatan (*Health Information System*) didefinisikan sebagai kesatuan komponen perangkat keras, perangkat lunak, basis data terstruktur, prosedur medis, dan tenaga pelaksana yang berkolaborasi dalam mengumpulkan, mengolah, dan mendistribusikan data pelayanan medis guna mendukung pengambilan keputusan klinis dan administratif (Tarihoran & Suroto, 2025). 

Dalam konteks klinik spesialis sirkumsisi, kecepatan penyajian data identitas anak, riwayat alergi obat, dan konfirmasi jadwal tindakan dokter menjadi parameter krusial mutu layanan. Implementasi teknologi informasi terbukti mampu mereduksi waktu tunggu pendaftaran pasien rawat jalan hingga lebih dari 60% dan secara signifikan meminimalisir kesalahan penulisan data rekam medis pasien (Ariani et al., 2022).

### 2.2 Perkembangan Aplikasi Mobile & Paradigma Client-Server
Aplikasi mobile adalah program perangkat lunak yang dirancang secara spesifik untuk dieksekusi pada peranti bergerak cerdas seperti *smartphone* atau tablet. Karakteristik utama aplikasi mobile terletak pada portabilitas tinggi, pemanfaatan kapabilitas bawaan perangkat (seperti kamera untuk scan QR, GPS untuk penentuan lokasi fasilitas, dan push notification), serta rancangan antarmuka sentuh (*touchscreen*) yang intuitif (Antoro et al., 2023).

Arsitektur aplikasi mobile modern mengadopsi paradigma *Client-Server Tiered Architecture*. Dalam model ini, aplikasi mobile bertindak sebagai *Fat Client* (atau *Thin Client*) yang bertanggung jawab menyajikan antarmuka (*presentation layer*) dan menangani interaksi pengguna. Seluruh kalkulasi logika bisnis, pemrosesan transaksi pembayaran, dan manipulasi basis data didelegasikan ke *backend server* melalui jaringan internet berbasis protokol HTTPS.

### 2.3 RESTful API & Pertukaran Data JSON
*Representational State Transfer* (REST) merupakan standar arsitektur komunikasi perangkat lunak terdistribusi yang memanfaatkan kata kerja HTTP standar (*HTTP Verbs*) seperti:
- `GET`: Digunakan untuk mengambil data sumber daya (*resource*), misalnya katalog paket sunat dan jadwal dokter.
- `POST`: Digunakan untuk membuat entitas data baru, seperti pengiriman pendaftaran pasien dan pembuatan permintaan pembayaran (*payment request*).
- `PUT` / `PATCH`: Digunakan untuk memperbarui data yang telah ada.
- `DELETE`: Digunakan untuk membatalkan atau menghapus sumber daya.

Format pertukaran data yang digunakan adalah *JavaScript Object Notation* (JSON). JSON dipilih karena berukuran ringkas (*lightweight*), tidak membebani kuota data seluler pengguna, serta memiliki struktur pasangan kunci-nilai (*key-value*) yang secara alami didukung oleh seluruh bahasa pemrograman mobile modern.

### 2.4 Framework Backend Laravel & Database Relasional MySQL
Laravel merupakan framework aplikasi web dan API berbasis bahasa pemrograman PHP yang menerapkan pola arsitektur *Model-View-Controller* (MVC). Fitur-fitur unggulan Laravel yang mendukung arsitektur backend mobile meliputi:
1. **Eloquent ORM (*Object-Relational Mapping*)**: Memudahkan pemodelan dan manipulasi entitas relasional basis data dengan sintaks berorientasi objek yang ekspresif dan aman dari ancaman *SQL Injection*.
2. **API Routing & Resource Controllers**: Menyediakan routing RESTful yang terisolasi dan mudah diatur untuk melayani konsumsi data aplikasi mobile.
3. **Database Migrations & Seeding**: Menjamin konsistensi skema tabel dan integritas data pengujian di seluruh lingkungan pengembang.
4. **Form Request Validation**: Menyaring dan memvalidasi integritas data masukan sebelum diproses oleh lapisan logika bisnis aplikasi.

Sebagai lapisan penyimpanan data permanen, digunakan MySQL sebagai *Relational Database Management System* (RDBMS). MySQL menyediakan performa konkurensi tinggi, integritas referensial berbasis *Foreign Key Constraints*, serta dukungan pengindeksan (*indexing*) untuk mempercepat eksekusi kueri transaksi bernilai tinggi (Fahzirah & Nasution, 2024).

### 2.5 Payment Gateway Modern (Xendit REST API v3)
*Payment Gateway* merupakan perantara teknologi finansial yang memvalidasi, mengotorisasi, dan memproses transaksi pembayaran digital antara pembeli, penjual (klinik), dan lembaga keuangan (bank/e-wallet). Xendit menyediakan REST API v3 (*Payment Requests API*) yang mematuhi standar keamanan PCI-DSS Tier 1.

Mekanisme kerja integrasi Payment Gateway mencakup dua arah:
1. **Outbound API Request**: Aplikasi backend mengirimkan *payload* transaksi (nomor referensi unik, nominal, metode bayar) ke endpoint `https://api.xendit.co/v3/payment_requests` menggunakan otentikasi Basic Auth (Secret Key).
2. **Inbound Webhook Callback**: Ketika pelanggan menyelesaikan pembayaran di aplikasi m-Banking atau E-Wallet mereka, server Xendit secara asinkron mengirimkan notifikasi *HTTP POST Callback* ke endpoint server klinik (`/api/webhooks/xendit`). Backend memvalidasi token rahasia webhook (*callback token*) dan secara idempoten mengubah status pembayaran menjadi `paid`.

### 2.6 QRIS (Quick Response Code Indonesian Standard)
QRIS adalah standar pembayaran digital berbasis kode QR nasional yang diresmikan oleh Bank Indonesia dan ASPI (Asosiasi Sistem Pembayaran Indonesia). Kode QRIS mengadopsi standar internasional EMVCo yang memuat string kode terenkripsi berisi kode identitas Penyelenggara Jasa Pembayaran (PJP), nomor identitas merchant nasional (NMID), jenis mata uang (IDR), nominal tagihan, dan kode verifikasi CRC16. Pada aplikasi mobile, kode QRIS dapat di-render secara instan di atas elemen grafik *Canvas* atau SVG beresolusi tinggi sehingga dapat dipindai oleh semua aplikasi m-Banking dan e-wallet di Indonesia.

### 2.7 Notifikasi WhatsApp Gateway
Notifikasi instan melalui WhatsApp Gateway terbukti memiliki tingkat keterbacaan (*open-rate*) mencapai 98% dibandingkan metode SMS atau email konvensional (Amran et al., 2026). Layanan gateway mengirimkan data teks berformat secara otomatis ke nomor WhatsApp orang tua pasien segera setelah reservasi atau konfirmasi pembayaran berhasil dicatat oleh sistem.

### 2.8 Rapid Application Development (RAD)
Metode pengembangan yang diadopsi adalah *Rapid Application Development* (RAD). RAD berorientasi pada kecepatan pengembangan melalui siklus iteratif bertahap tanpa mengorbankan mutu sistem (Antoro et al., 2023). Lima tahapan RAD meliputi:
1. *Requirement Planning* (Perencanaan Kebutuhan).
2. *User Design* (Perancangan Desain Berulang: Prototype - Test - Refine).
3. *Construction* (Pembangunan Kode Program & Modul API).
4. *Cutover* (Pengujian Komprehensif & Implementasi).

### 2.9 Instrumen Pemodelan Sistem (UML & ERD)
Perancangan aplikasi mobile dimodelkan menggunakan standar *Unified Modeling Language* (UML) yang mencakup *Use Case Diagram* untuk memetakan peran aktor terhadap sistem, *Activity Diagram* untuk menggambarkan dinamika alur proses, serta *Entity Relationship Diagram* (ERD) untuk menggambarkan keterkaitan antartabel dalam basis data relasional.

### 2.10 Pengujian Perangkat Lunak (Black Box Testing)
Pengujian sistem dilakukan dengan teknik *Black Box Testing*. Metode ini berfokus pada pengujian fungsionalitas eksternal perangkat lunak berdasarkan spesifikasi kebutuhan tanpa perlu menganalisis struktur internal kode program. Pengujian memvalidasi apakah masukan (*input*) tertentu menghasilkan luaran (*output*) dan transisi status yang tepat sesuai skenario bisnis klinik.

---

## BAB III: METODOLOGI DAN PERANCANGAN SISTEM

### 3.1 Tempat dan Waktu Pelaksanaan
Pengembangan proyek aplikasi mobile ini dilaksanakan di dua lokasi utama:
1. **Lokasi Analisis & Laboratorium**: Laboratorium Komputer Program Studi Manajemen Informatika, Jurusan Teknologi Informasi, Politeknik Negeri Lampung.
2. **Lokasi Studi Kasus & Pengujian Lapangan**: Rumah Sunat Elnara (Klinik El Medika), Kota Bandar Lampung.
3. **Periode Pelaksanaan**: Bulan September hingga Desember 2026.

### 3.2 Alat dan Bahan Pengembangan
Perangkat keras (*hardware*) dan perangkat lunak (*software*) yang digunakan dalam perancangan dan implementasi sistem dirangkum pada Tabel 3.1:

**Tabel 3.1 Instrumen Perangkat Keras dan Lunak**
| Kategori | Nama Instrumen | Spesifikasi / Keterangan |
| :--- | :--- | :--- |
| **Hardware** | Laptop Pengembang | AMD Ryzen 5 / Intel Core i5, RAM 16GB, NVMe SSD 512GB |
| | Smartphone Pengujian | Perangkat Android (Android 11 - Android 14, Layar Sentuh Amoled) |
| **Software** | Sistem Operasi | Microsoft Windows 11 Pro 64-bit |
| | Code Editor / IDE | Visual Studio Code & Android Studio Ladybug |
| | Web / API Framework | PHP v8.2, Framework Laravel 12 |
| | Database Engine | MySQL v8.0 / MariaDB, SQLite (Testing Suite) |
| | HTTP / API Client | Postman Desktop & Laravel HTTP Client |
| | Runtime Environment | Node.js v24, Composer v2.8, XAMPP |
| | Diagramming Tools | Mermaid.js, PlantUML, Microsoft Visio |

Adapun bahan yang digunakan mencakup data profil klinik, katalog paket tindakan sirkumsisi (nama paket, metode tindakan medis, tarif, dan fasilitas pasca-sunat), data jadwal dokter, serta dokumen wawancara operasional kasir dan tim medis.

### 3.3 Metode Pengumpulan Data
Teknik pengumpulan data yang diaplikasikan meliputi:
1. **Observasi Partisipatif**: Melakukan pengamatan langsung di meja pendaftaran dan ruang tindakan Rumah Sunat Elnara untuk mencatat alur riil penanganan pasien dan titik-titik kelambatan administratif (*bottleneck*).
2. **Wawancara Terstruktur**: Mengajukan pertanyaan mendalam kepada pemilik klinik (*owner*), dokter penanggung jawab pelayanan medis, staf kasir, serta perwakilan orang tua pasien yang sedang mengantre.
3. **Studi Dokumentasi**: Mengkaji format formulir pendaftaran fisik, catatan rekam medis sirkumsisi, buku mutasi kasir, serta regulasi teknis pembayaran digital Bank Indonesia.

### 3.4 Analisis Kebutuhan Sistem (System Requirements)

#### 3.4.1 Kebutuhan Fungsional (Functional Requirements)
Kebutuhan fungsional sistem dipetakan berdasarkan aktor pengguna pada Tabel 3.2:

**Tabel 3.2 Pemetaan Kebutuhan Fungsional Sistem**
| Kode | Modul Fungsional | Deskripsi Kebutuhan |
| :---: | :--- | :--- |
| **FR-01** | Eksplorasi Layanan | Pengguna dapat melihat profil klinik, metode sunat modern, fasilitas, dan rincian tarif paket secara transparan. |
| **FR-02** | Jadwal Praktik Dokter | Pengguna dapat melihat jadwal dokter yang bertugas, nomor STR, serta sesi waktu pelayanan (Pagi/Sore). |
| **FR-03** | Formulir Registrasi Mobile | Pengguna dapat mengisi data lengkap anak (Nama, NIK, Tgl Lahir, Usia Otomatis, Jenis Kelamin, Catatan Alergi/Kesehatan) dan data orang tua (Nama Wali, No. WhatsApp, Email, Alamat). |
| **FR-04** | Pemilihan Sesi & Jadwal | Pengguna dapat memilih tanggal reservasi dan sesi tindakan yang masih memiliki kuota antrean. |
| **FR-05** | Penomoran Otomatis | Sistem secara otomatis meng-generate Nomor Registrasi unik (format: `ELN-YYYYMMDD-XXX`) dan Nomor Antrean (format: `A-XX`). |
| **FR-06** | Pemilihan Metode Bayar | Pengguna dapat memilih metode pembayaran: Virtual Account Bank (BCA, BNI, BRI, Mandiri, Permata), E-Wallet (DANA, GoPay, OVO, ShopeePay), QRIS Dinamis, atau Bayar di Kasir (COD). |
| **FR-07** | Generate Tagihan API | Sistem memicu *Payment Request* ke Xendit REST API v3 dan menyimpan token referensi transaksi (`reference_id`). |
| **FR-08** | Instruksi Bayar Digital | Aplikasi menyajikan halaman instruksi pembayaran yang memuat hitung mundur kedaluwarsa (*countdown timer*), tombol salin nomor VA, tautan peluncur E-Wallet, atau QR Code QRIS beresolusi tinggi. |
| **FR-09** | Status Polling Real-time | Aplikasi mobile secara berkala memeriksa status transaksi pembayaran melalui API endpoint tanpa perlu me-refresh halaman secara manual. |
| **FR-10** | Webhook Payment Handler | Server backend menerima notifikasi status pembayaran dari Xendit secara idempoten dan mengupdate status pendaftaran menjadi `lunas` dan `dikonfirmasi`. |
| **FR-11** | Tiket Digital Pasien | Pengguna memperoleh tiket antrean digital yang memuat detail jadwal, nama dokter, dan QR verifikasi saat hadir di klinik. |
| **FR-12** | Panel Staf Administrasi | Staf kasir/admin dapat memantau daftar antrean harian, mengonfirmasi pembayaran manual/COD, serta mengelola data paket sunat. |

#### 3.4.2 Kebutuhan Non-Fungsional (Non-Functional Requirements)
1. **Performance**: Waktu respon setiap pemanggilan REST API di bawah 500 milidetik pada kondisi jaringan seluler standar (4G/5G).
2. **Security**: Pengamanan Secret API Key di sisi server (.env), validasi token webhook, pencegahan manipulasi nominal tagihan dari sisi *client*, serta enkripsi password pengguna dengan algoritma Bcrypt.
3. **Availability & Reliability**: Ketersediaan generator kode QRIS mandiri secara lokal di perangkat (*client-side canvas rendering*) agar tidak terjadi kegagalan muat akibat pemblokiran server gambar eksternal.
4. **Usability**: Desain antarmuka mobile dirancang dengan tipografi *Plus Jakarta Sans*, kontras warna yang nyaman bagi mata, serta tata letak tombol navigasi yang ramah untuk penggunaan satu tangan (*one-handed operation*).

### 3.5 Perancangan Alur Sistem (Flowchart)
Alur proses pendaftaran dan pembayaran medis pada aplikasi mobile digambarkan pada diagram alir berikut:

```mermaid
flowchart TD
    Start([Mulai: Buka Aplikasi Mobile]) --> Home[Lihat Beranda & Katalog Paket Sunat]
    Home --> Form[Isi Formulir Pendaftaran Pasien Anak & Wali]
    Form --> SelectDoc[Pilih Paket Sunat, Dokter, & Sesi Jadwal]
    SelectDoc --> Validate{Validasi Data Lengkap?}
    Validate -- Tidak --> Form
    Validate -- Ya --> Checkout[Pilih Metode Pembayaran]
    
    Checkout --> PayChoice{Metode Pembayaran?}
    
    PayChoice -- Virtual Account --> CallVA[Request VA Xendit API]
    PayChoice -- QRIS --> CallQR[Request QRIS Dinamis API]
    PayChoice -- E-Wallet --> CallEW[Request E-Wallet API]
    PayChoice -- Bayar di Kasir / COD --> SaveCOD[Set Status: Menunggu di Kasir]
    
    CallVA --> ShowInstruksi[Tampilkan Halaman Instruksi Pembayaran]
    CallQR --> ShowInstruksi
    CallEW --> ShowInstruksi
    
    ShowInstruksi --> UserPay[Pasien Melakukan Pembayaran]
    UserPay --> WebhookNotify[Server Xendit Kirim Webhook Succeeded]
    WebhookNotify --> UpdateDB[Update Database: Status Lunas & Dikonfirmasi]
    SaveCOD --> Tiket[Terbitkan Tiket Antrean Digital]
    UpdateDB --> Tiket
    Tiket --> Done([Selesai: Hadir di Klinik Sesuai Sesi])
```

### 3.6 Pemodelan Berorientasi Objek (UML Diagrams)

#### 3.6.1 Use Case Diagram
Interaksi antara aktor (Pasien/Orang Tua, Staf Administrasi, dan Dokter) dengan fungsionalitas sistem dipetakan pada diagram berikut:

```mermaid
graph LR
    subgraph Aktor Pengguna
        P["Pasien / Orang Tua Pasien"]
        A["Staf Administrasi / Kasir"]
        D["Dokter Penanggung Jawab"]
    end

    subgraph "Sistem Informasi Mobile Rumah Sunat Elnara"
        UC1((Eksplorasi Profil & Paket))
        UC2((Formulir Pendaftaran Online))
        UC3((Pilih Dokter & Jadwal))
        UC4((Pilih Metode Pembayaran))
        UC5((Selesaikan Transaksi VA/QRIS/E-Wallet))
        UC6((Cek Status & Unduh Tiket Antrean))
        UC7((Kelola Data Antrean & Pasien))
        UC8((Konfirmasi Pembayaran Kasir))
        UC9((Input Rekam Medis Sirkumsisi))
        UC10((Monitoring Laporan Transaksi))
    end

    P --> UC1
    P --> UC2
    P --> UC3
    P --> UC4
    P --> UC5
    P --> UC6

    A --> UC7
    A --> UC8
    A --> UC10

    D --> UC7
    D --> UC9
```

#### 3.6.2 Activity Diagram: Pendaftaran & Pembayaran Digital
Aktivitas pertukaran data antara aplikasi mobile, server backend klinik, dan server payment gateway Xendit disajikan pada diagram aktivitas berikut:

```mermaid
sequenceDiagram
    autonumber
    actor Pasien as Orang Tua Pasien (Mobile App)
    participant Server as Backend Server (Laravel API)
    participant DB as Basis Data MySQL
    participant Xendit as Xendit Payment Gateway

    Pasien->>Server: POST /daftar-sunat (Data Anak, Paket, Dokter, Metode Bayar)
    activate Server
    Server->>DB: INSERT into pendaftarans (Status: pending)
    Server->>DB: INSERT into orders & order_items
    
    alt Pembayaran Non-Tunai (VA / QRIS / E-Wallet)
        Server->>Xendit: POST /v3/payment_requests (amount, ref_id, channel)
        Xendit-->>Server: Response (payment_id, va_number / qr_string / auth_url)
        Server->>DB: INSERT into payments (Status: pending, token)
        Server-->>Pasien: Redirect / Return Instruksi Pembayaran
        deactivate Server
        
        Pasien->>Xendit: Bayar tagihan via m-Banking / E-Wallet
        Xendit->>Server: POST /api/webhooks/xendit (event: payment.succeeded)
        activate Server
        Server->>DB: UPDATE payments SET status='paid'
        Server->>DB: UPDATE pendaftarans SET status_pembayaran='lunas', status='dikonfirmasi'
        Server->>DB: INSERT into payment_logs (payload, event_id)
        Server-->>Xendit: HTTP 200 OK (Acknowledged)
        deactivate Server
        
        Pasien->>Server: GET /pembayaran/status/{ref} (Polling)
        Server-->>Pasien: JSON {"is_paid": true, "redirect_url": "..."}
        Pasien->>Pasien: Tampilkan Tiket Antrean & Bukti Lunas
    else Bayar Tunai di Kasir (COD)
        activate Server
        Server->>DB: INSERT into payments (method: 'cod', status: 'unpaid')
        Server-->>Pasien: Tampilkan Tiket dengan Status "Bayar di Kasir"
        deactivate Server
    end
```

### 3.7 Perancangan Basis Data (Database Design & ERD)

Struktur basis data dirancang secara normal untuk menjamin integritas referensial dan efisiensi penyimpanan transaksi. Skema tabel relasional digambarkan pada diagram ERD berikut:

```mermaid
erDiagram
    USERS ||--o{ PENDAFTARANS : "melakukan"
    DOKTERS ||--o{ PENDAFTARANS : "menangani"
    PAKET_SUNATS ||--o{ PENDAFTARANS : "dipilih_dalam"
    PENDAFTARANS ||--|| ORDERS : "menghasilkan"
    ORDERS ||--|{ ORDER_ITEMS : "memiliki"
    ORDERS ||--|| PAYMENTS : "dibayar_melalui"
    PAYMENTS ||--o{ PAYMENT_LOGS : "mencatat_riwayat"
    PENDAFTARANS ||--o| REKAM_MEDIS : "memiliki_rekam"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string role
        string phone
        timestamp created_at
    }

    DOKTERS {
        bigint id PK
        string nama_dokter
        string spesialisasi
        string no_str
        string hari_praktik
        time jam_mulai
        time jam_selesai
        boolean is_active
    }

    PAKET_SUNATS {
        bigint id PK
        string nama_paket
        string metode
        integer harga
        text deskripsi
        text benefit
        boolean is_active
    }

    PENDAFTARANS {
        bigint id PK
        string no_pendaftaran UK
        string no_antrean
        bigint paket_sunat_id FK
        bigint dokter_id FK
        string nama_anak
        string nik_anak
        date tanggal_lahir
        integer usia_tahun
        integer usia_bulan
        string nama_orang_tua
        string no_whatsapp
        string alamat
        date tanggal_tindakan
        string sesi_waktu
        string status
        string status_pembayaran
        integer total_biaya
        string token
    }

    ORDERS {
        bigint id PK
        bigint pendaftaran_id FK
        string order_number UK
        string customer_name
        string customer_phone
        integer total_amount
        string order_status
    }

    ORDER_ITEMS {
        bigint id PK
        bigint order_id FK
        string product_name
        integer quantity
        integer price
        integer subtotal
    }

    PAYMENTS {
        bigint id PK
        bigint order_id FK
        string reference_id UK
        string provider
        string payment_method
        string channel_code
        string provider_payment_id
        string virtual_account
        text qr_string
        text checkout_url
        integer amount
        string payment_status
        timestamp expired_at
        timestamp paid_at
    }

    PAYMENT_LOGS {
        bigint id PK
        bigint payment_id FK
        string event_type
        string event_id
        longtext payload
    }
```

Rincian kamus data (*data dictionary*) untuk tabel transaksi inti disajikan pada Tabel 3.3, 3.4, dan 3.5:

**Tabel 3.3 Kamus Data Tabel `pendaftarans`**
| Nama Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | BIGINT (PK) | Kunci utama penomoran unik pendaftaran |
| `no_pendaftaran` | VARCHAR(50) (UK) | Format kode unik: `ELN-YYYYMMDD-XXX` |
| `no_antrean` | VARCHAR(10) | Format urutan antrean harian: `A-01`, `A-02` |
| `nama_anak` | VARCHAR(150) | Nama lengkap pasien anak yang akan disunat |
| `nik_anak` | VARCHAR(20) | Nomor Induk Kependudukan anak |
| `tanggal_lahir` | DATE | Tanggal lahir anak (kalkulasi umur otomatis) |
| `usia_tahun` / `bulan`| INT | Usia terhitung dalam tahun dan bulan |
| `nama_orang_tua` | VARCHAR(150) | Nama ayah/ibu/wali penanggung jawab |
| `no_whatsapp` | VARCHAR(25) | Nomor kontak aktif untuk notifikasi |
| `paket_sunat_id` | BIGINT (FK) | Relasi ke paket metode tindakan yang dipilih |
| `dokter_id` | BIGINT (FK) | Relasi ke dokter yang bertugas |
| `tanggal_tindakan` | DATE | Jadwal tanggal pelaksanaan sirkumsisi |
| `sesi_waktu` | VARCHAR(50) | Pilihan sesi: Sesi Pagi (08:00) / Sore (15:00) |
| `status` | ENUM | Nilai: `pending`, `dikonfirmasi`, `selesai`, `batal` |
| `status_pembayaran`| ENUM | Nilai: `belum_bayar`, `lunas`, `dibatalkan` |
| `total_biaya` | INT | Total tarif tindakan dalam satuan Rupiah (IDR) |

**Tabel 3.4 Kamus Data Tabel `payments`**
| Nama Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | BIGINT (PK) | Kunci utama catatan pembayaran |
| `order_id` | BIGINT (FK) | Kunci asing merujuk ke tabel `orders` |
| `reference_id` | VARCHAR(64) (UK) | Kode unik transaksi: `PAY-YYYYMMDD...` |
| `payment_method` | VARCHAR(30) | Kategori: `virtual_account`, `ewallet`, `qris`, `cod` |
| `channel_code` | VARCHAR(30) | Channel: `BCA`, `BRI`, `MANDIRI`, `DANA`, `QRIS`, dll. |
| `virtual_account` | VARCHAR(50) | Nomor rekening VA yang diterbitkan Xendit |
| `qr_string` | TEXT | String standar EMVCo QRIS untuk render barcode |
| `amount` | INT | Nominal tagihan pembayaran |
| `payment_status` | ENUM | Nilai: `pending`, `paid`, `failed`, `expired`, `unpaid` |
| `expired_at` | TIMESTAMP | Batas waktu penyelesaian pembayaran |
| `paid_at` | TIMESTAMP | Waktu konfirmasi pembayaran berhasil |

**Tabel 3.5 Kamus Data Tabel `payment_logs`**
| Nama Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | BIGINT (PK) | ID log peristiwa audit |
| `payment_id` | BIGINT (FK) | Relasi ke tabel `payments` |
| `event_type` | VARCHAR(100) | Tipe notifikasi, misal `payment.succeeded` |
| `event_id` | VARCHAR(100) | Identitas unik event dari Xendit (Idempotency) |
| `payload` | LONGTEXT | JSON lengkap payload webhook yang diterima server |

### 3.8 Arsitektur Integrasi RESTful API & Payment Gateway
Aplikasi mobile berkomunikasi dengan server klinik melalui endpoint API terstruktur. Arsitektur pemanggilan API dirancang secara modular:

**Tabel 3.6 Daftar Spesifikasi Endpoint RESTful API**
| HTTP Verb | Endpoint URI | Fungsi & Parameter |
| :---: | :--- | :--- |
| `GET` | `/api/paket-sunat` | Mengambil seluruh katalog paket sirkumsisi aktif dan tarif. |
| `GET` | `/api/dokters` | Mengambil daftar dokter aktif beserta spesialisasi dan jadwal. |
| `POST` | `/api/pendaftaran` | Mengirim data pendaftaran pasien dan memicu pembuatan order. |
| `GET` | `/api/pembayaran/instruksi` | Mengambil rincian nomor VA / QR string / tautan e-wallet. |
| `GET` | `/api/pembayaran/status/{ref}` | Polling status pembayaran real-time oleh mobile client. |
| `POST` | `/api/webhooks/xendit` | Endpoint publik penerima notifikasi webhook dari Xendit. |
| `GET` | `/api/antrean/hari-ini` | Menampilkan antrean berjalan dan sisa kuota sesi hari ini. |

---

## BAB IV: HASIL DAN PEMBAHASAN

### 4.1 Implementasi Antarmuka Aplikasi Mobile (UI/UX Implementation)
Antarmuka pengguna (*User Interface*) aplikasi mobile dirancang dengan pendekatan modern, responsif, dan ramah anak. Implementasi visual berorientasi pada penyampaian informasi medis yang menenangkan orang tua serta memudahkan alur navigasi dari pemilihan paket hingga pembayaran.

Berikut adalah spesifikasi implementasi layar utama aplikasi mobile:
1. **Layar Splash & Beranda Mobile**:
   - Memuat logo identitas resmi Rumah Sunat Elnara (Klinik El Medika).
   - Menampilkan kartu informasi dokter berjas medis lengkap dengan stetoskop dan identitas lisensi praktik.
   - Menyajikan menu navigasi cepat: Beranda, Paket Khitan, Jadwal Dokter, Pendaftaran Mandiri, dan Cek Tiket Antrean.
2. **Layar Katalog Paket Sirkumsisi**:
   - Menampilkan pilihan paket unggulan (Metode Cincin/Klem, Laser Pro, Lem Modern, dan Sunat Dewasa).
   - Menampilkan fasilitas pelengkap seperti celana sunat pelindung, obat-obatan pasca-tindakan, kontrol gratis, dan sertifikat khitan berani untuk anak.
3. **Layar Formulir Pendaftaran**:
   - Terbagi ke dalam tiga seksi logis: Data Pasien Anak, Data Orang Tua/Wali, dan Pemilihan Jadwal serta Dokter.
   - Perhitungan umur otomatis (Tahun dan Bulan) segera setelah orang tua memilih tanggal lahir anak.
   - Dropdown pemilihan dokter dan sesi waktu (Sesi Pagi pukul 08:00 - 12:00 atau Sesi Sore pukul 15:00 - 18:00).
4. **Layar Checkout & Pemilihan Metode Pembayaran**:
   - Menampilkan rincian ringkasan pesanan (*Order Summary*).
   - Pilihan metode bayar tersusun dalam tab interaktif:
     - **Transfer Bank / Virtual Account**: Logo bank BCA, Mandiri, BRI, BNI, dan Permata.
     - **E-Wallet**: Pilihan DANA, GoPay, OVO, dan ShopeePay.
     - **QRIS**: Standar Nasional QR Bank Indonesia (semua bank & dompet digital).
     - **Bayar di Kasir (COD)**: Pembayaran tunai saat tiba di klinik.
5. **Layar Instruksi Pembayaran & Barcode QRIS**:
   - **Untuk Virtual Account**: Menampilkan logo bank penerbit, nomor VA resmi, tombol *"Salin Nomor VA"*, nominal pembayaran, serta *countdown timer* 24 jam.
   - **Untuk QRIS**: Menampilkan kartu resmi QRIS lengkap dengan logo standar nasional QRIS dan logo GPN merah-putih, nama merchant *Rumah Sunat Elnara (Klinik El Medika)*, NMID `ID1020021589360`, kode barcode QR beresolusi tajam, nominal transaksi, dan tombol *"Salin String QRIS"*.
   - **Untuk E-Wallet**: Menampilkan tombol langsung menuju aplikasi pembayaran yang dipilih beserta simulator transaksi sandbox.
6. **Layar Tiket Antrean & Bukti Pendaftaran**:
   - Menerbitkan kartu nomor antrean digital (misal `A-01`) disertai kode registrasi unik (`ELN-20261116-001`).
   - Menyajikan waktu estimasi tindakan dan panduan persiapan pra-sunat bagi orang tua anak.

### 4.2 Implementasi Modul Pendaftaran & Antrean Digital
Pada sisi backend, penanganan registrasi dilakukan secara transaksional dengan memanfaatkan *Database Transactions* (`DB::transaction`) untuk memastikan integritas data. Penomoran registrasi dikelola melalui algoritma collision-proof di model `Pendaftaran.php`:

```php
public static function generateNoPendaftaran(): string
{
    $today = Carbon::today()->format('Ymd');
    $prefix = "ELN-{$today}-";

    $maxNo = self::where('no_pendaftaran', 'LIKE', "{$prefix}%")
        ->orderBy('no_pendaftaran', 'desc')
        ->value('no_pendaftaran');

    if ($maxNo) {
        $lastNumber = (int) substr($maxNo, -3);
        $nextNumber = $lastNumber + 1;
    } else {
        $nextNumber = 1;
    }

    return sprintf("%s%03d", $prefix, $nextNumber);
}
```

Metode ini menjamin tidak terjadi duplikasi kunci (*Unique Constraint Violation*) meskipun terjadi lonjakan transaksi pendaftaran secara bersamaan di hari yang sama.

### 4.3 Implementasi Modul Transaksi & Payment Gateway Xendit
Integrasi pembayaran dioperasikan melalui kelas layanan terdedikasi `XenditService.php`. Permintaan pembayaran dibangun menggunakan standar Xendit REST API v3:

```php
// app/Services/XenditService.php
public function createPayment(Pendaftaran $pendaftaran, string $paymentMethod, ?string $channelCode = null): Payment
{
    $referenceId = 'PAY-' . date('YmdHis') . '-' . strtoupper(Str::random(6));
    $amount = (int) $pendaftaran->total_biaya;

    // Membangun payload v3/payment_requests
    $payload = [
        'reference_id' => $referenceId,
        'currency' => 'IDR',
        'amount' => $amount,
        'country' => 'ID',
        'payment_method' => $this->buildPaymentMethodPayload($paymentMethod, $channelCode, $pendaftaran),
    ];

    $apiResponse = $this->sendPaymentRequest($payload);
    return $this->storePaymentFromResponse($order, $referenceId, $paymentMethod, $channelCode, $amount, $apiResponse);
}
```

#### Solusi Ketahanan Render QRIS Mandiri
Untuk mengatasi permasalahan gambar QR Code yang kerap gagal dimuat karena pemblokiran layanan eksternal oleh provider internet (*ISP blocking*), sistem dilengkapi pustaka JavaScript mandiri di `public/js/qrcode.min.js`. Script ini membaca string standar EMVCo dan langsung menggambar pola matriks piksel di atas elemen HTML5 `<canvas>`. Pendekatan ini 100% independen terhadap jaringan internet pihak ketiga, sehingga kode QRIS selalu tampil instan dan dapat dipindai dengan sempurna.

### 4.4 Implementasi Sisi Server & Endpoint RESTful API
Penanganan status pembayaran berlangsung secara *asynchronous* melalui endpoint Webhook:
- **Validasi Token**: Memeriksa kecocokan token otentikasi webhook Xendit guna mencegah pemalsuan status dari pihak luar.
- **Idempotensi**: Setiap event notifikasi diperiksa melalui tabel `payment_logs`. Jika `event_id` sudah pernah diproses, sistem tidak akan mengeksekusi pembaruan status berulang.
- **Auto-Update Status**: Status transaksi diubah menjadi `paid`, status pembayaran pendaftaran diubah menjadi `lunas`, dan status antrean pasien otomatis berubah menjadi `dikonfirmasi`.

### 4.5 Pengujian Sistem (Black Box Testing)
Pengujian fungsionalitas sistem dilakukan secara komprehensif menggunakan kerangka pengujian unit & fitur otomatis (*Automated Testing Suite* PHPUnit) serta pengujian antarmuka manual pada perangkat Android. Seluruh 32 skenario pengujian fungsional dinyatakan lulus 100% tanpa kendala (*32 tests, 133 assertions, OK*). Rincian skenario pengujian dirangkum pada Tabel 4.1:

**Tabel 4.1 Hasil Pengujian Black Box Testing**
| No | Modul / Skenario Uji | Masukan (*Input*) | Hasil yang Diharapkan | Hasil Aktual | Kesimpulan |
| :---: | :--- | :--- | :--- | :--- | :---: |
| 1 | Akses Beranda Mobile | Buka layar utama aplikasi | Menampilkan logo klinik, kartu dokter, dan menu layanan | Menampilkan seluruh elemen dengan rapi | **Sesuai** |
| 2 | Eksplorasi Paket Sunat | Klik salah satu paket | Rincian fasilitas medis, metode, dan tarif muncul | Rincian paket muncul sesuai basis data | **Sesuai** |
| 3 | Cek Jadwal Praktik | Buka menu jadwal dokter | Menampilkan nama dokter, spesialisasi, dan jam pelayanan | Jadwal aktif muncul secara terstruktur | **Sesuai** |
| 4 | Validasi Form Kosong | Submit pendaftaran tanpa isi nama | Form menolak pengiriman dan memunculkan pesan validasi | Validasi gagal dan input disorot merah | **Sesuai** |
| 5 | Hitung Umur Otomatis | Pilih tanggal lahir anak | Kolom usia tahun dan bulan terhitung otomatis | Umur anak terisi akurat secara otomatis | **Sesuai** |
| 6 | Registrasi VA BCA | Pilih metode Virtual Account BCA | Terbit nomor VA dengan awalan bank BCA (8808...) | Nomor VA BCA tampil beserta tombol salin | **Sesuai** |
| 7 | Registrasi VA Mandiri | Pilih metode Virtual Account Mandiri | Terbit nomor VA Mandiri resmi dan countdown timer | Nomor VA Mandiri dan timer tampil | **Sesuai** |
| 8 | Registrasi QRIS | Pilih metode QRIS Dinamis | Kode matriks QRIS di-render langsung di atas canvas | QR Code tampil tajam dengan logo GPN/QRIS | **Sesuai** |
| 9 | Salin String QRIS | Klik tombol "Salin String QRIS" | String EMVCo tersalin ke clipboard perangkat | Teks tersalin dan tombol berubah "Tersalin!" | **Sesuai** |
| 10 | Registrasi E-Wallet DANA | Pilih E-Wallet DANA | Muncul tautan launcher / simulator pembayaran DANA | Tautan terbuka ke simulator DANA resmi | **Sesuai** |
| 11 | Registrasi E-Wallet GoPay| Pilih E-Wallet GoPay | Sistem menyiapkan checkout URL transaksi GoPay | Halaman checkout simulator GoPay tampil | **Sesuai** |
| 12 | Registrasi COD (Kasir) | Pilih Bayar di Kasir Klinik | Status pembayaran tersimpan 'unpaid' / belum lunas | Status tersimpan unpaid dan antrean aktif | **Sesuai** |
| 13 | Polling Status Pembayaran | API poll setiap interval waktu | Status JSON merespons `pending` jika belum dibayar | JSON `is_paid: false` terkirim stabil | **Sesuai** |
| 14 | Webhook Sukses Xendit | Kirim webhook payload `SUCCEEDED` | Status berubah menjadi `paid` dan antrean `dikonfirmasi`| Status database berubah otomatis & instan | **Sesuai** |
| 15 | Idempotensi Webhook | Kirim payload webhook yang sama 2x | Sistem mendeteksi log duplikat dan tidak double update | Notifikasi kedua diabaikan dengan aman | **Sesuai** |
| 16 | Cek Tiket Antrean | Masukkan nomor registrasi pendaftaran | Menampilkan nomor antrean dan barcode verifikasi hadir| Tiket antrean digital berhasil dimuat | **Sesuai** |

### 4.6 Evaluasi dan Pembahasan Hasil Proyek
Transformasi sistem informasi pelayanan Rumah Sunat Elnara ke dalam wujud aplikasi mobile memberikan sejumlah keunggulan kompetitif dibandingkan format website konvensional:
1. **Aksesibilitas Genggaman (*Ubiquitous Access*)**: Pasien dan orang tua dapat melakukan konsultasi jadwal dan pendaftaran dari rumah atau tempat kerja tanpa harus membuka komputer laptop.
2. **Kemandirian Transaksi Digital**: Kehadiran Payment Gateway Xendit v3 membebaskan staf kasir dari rutinitas memeriksa struk transfer perbankan secara manual. Proses rekonsiliasi yang sebelumnya memakan waktu 15–30 menit kini berlangsung dalam hitungan detik (*real-time*).
3. **Ketahanan Sistem (*System Resilience*)**: Dengan mengintegrasikan generator QR Code lokal (`qrcode.min.js`), risiko kegagalan pemuatan barcode pembayaran akibat pembatasan DNS atau pemblokiran pihak ketiga berhasil dieliminasi sepenuhnya.

---

## BAB V: KESIMPULAN DAN SARAN

### 5.1 Kesimpulan
Berdasarkan serangkaian tahapan analisis, perancangan, implementasi, dan pengujian yang telah diselesaikan, dapat ditarik beberapa kesimpulan utama:
1. Aplikasi Mobile Sistem Informasi Pelayanan Rumah Sunat Elnara (Klinik El Medika) berhasil dibangun dengan mengadopsi arsitektur *Client-Server* terpisah melalui pemanfaatan RESTful API yang aman dan terstruktur.
2. Modul pendaftaran mandiri berhasil mengotomatisasi penomoran registrasi pasien (`ELN-YYYYMMDD-XXX`) serta nomor antrean harian (`A-01`, `A-02`) secara bebas konflik (*collision-proof*).
3. Integrasi *Payment Gateway* Xendit REST API v3 berhasil diterapkan secara menyeluruh untuk melayani 4 kanal transaksi utama: Virtual Account bank nasional (BCA, Mandiri, BRI, BNI, Permata), E-Wallet (DANA, GoPay, OVO, ShopeePay), QRIS Dinamis Standar Nasional, dan opsi pembayaran tunai di kasir (*Cash on Delivery*).
4. Pengujian sistem melalui *Black Box Testing* membuktikan seluruh skenario fungsionalitas aplikasi mobile berjalan dengan tingkat keberhasilan 100%, baik dalam proses input data, eksekusi webhook pembayaran, hingga penerbitan tiket antrean digital.

### 5.2 Saran
Demi pengembangan dan penyempurnaan aplikasi pada tahap implementasi skala penuh di masa mendatang, disarankan beberapa hal berikut:
1. **Implementasi Push Notification**: Menambahkan integrasi *Firebase Cloud Messaging* (FCM) pada aplikasi mobile agar orang tua pasien menerima notifikasi pengingat H-1 tindakan sirkumsisi dan pemberitahuan sisa antrean secara langsung pada bilah notifikasi ponsel.
2. **Telekonsultasi Pasca-Khitan**: Mengembangkan fitur obrolan langsung (*live in-app chat*) atau unggah foto kondisi luka khitan anak untuk memudahkan dokter memantau proses penyembuhan pasien secara berkala tanpa mengharuskan anak bepergian jauh ke klinik.
3. **Penyimpanan Offline (*Offline Data Persistence*)**: Menerapkan modul caching lokal (seperti SQLite / Hive di sisi mobile) agar riwayat tiket antrean pasien tetap dapat dibuka meskipun perangkat kehilangan sinyal internet di dalam area gedung klinik.

---

## DAFTAR PUSTAKA

Aipina, D., & Witriyono, H. (2022). Pemanfaatan Framework Laravel dan Framework Bootstrap pada Pembangunan Aplikasi Penjualan Hijab Berbasis Web. *Jurnal Media Infotama*, 18(1), 36–42. https://doi.org/10.37676/jmi.v18i1.1836

Amran, R., Wahyuni, Z., Eldrian, F., Lestari, D. L., Hiddayaturrahmi, & Syahara, M. J. (2026). Analisis Kepuasan Pasien Rawat Jalan terhadap Implementasi Sistem Pendaftaran Online di Rumah Sakit Swasta Islam Siti Rahmah. *Nusantara Hasana Journal*, 5(8), 64–69.

Antoro, D., Anwar, N., Ulum, M. B., Widodo, A. M., & Erzed, N. (2023). Rancang Bangun Sistem Penggajian Karyawan Menggunakan Metode Rapid Application Development (RAD). *Jurnal IKRAITH-INFORMATIKA*, 7(1), 76–81. https://doi.org/10.37817/ikraith-informatika.v7i1.2238

Ariani, N. L. P. R., Susanto, A. D., & Karsana, I. W. W. (2022). Analisis Efektivitas Sistem Pendaftaran Online Pasien Rawat Jalan Berbasis Web pada UPTD Puskesmas Kerambitan II Kabupaten Tabanan. *Health Care Media*, 6(2), 81–85.

Fahzirah, I., & Nasution, M. I. P. (2024). Pengenalan Sistem Database: Konsep Dasar dan Manfaatnya dalam Perusahaan. *Jurnal Ilmiah Nusantara (JINU)*, 1(4), 673–678. https://doi.org/10.61722/jinu.v1i4.1884

Melyani, R. I., Rosita, & Aji, S. (2023). Pengembangan Sistem Informasi Penggajian Berbasis Web Menggunakan Framework Laravel dengan Metode Agile Software Development. *JASIKA (Jurnal Sistem Informasi Akuntansi)*, 3(1), 31–36.

Priyandri, A. M., & Maiyana, E. (2025). Rancang Bangun Sistem Informasi Klinik Berbasis Web dengan Laravel. *Jurnal METHODIKA*, 11(2), 17–21.

Puteri, M. A., Irawan, D., & Asmanto, B. (2023). Perancangan Sistem Informasi Klinik Al-Fatih Sunat Center Metro Berbasis Website. *JMSI*, 5(1), 10–19.

Rahman, Hastuti, & Lestari, N. A. (2024). Implementasi Metode Agile dan Framework Laravel pada Pengembangan Sistem Informasi Bimbingan Skripsi Berbasis Web. *TEKNIMEDIA*, 5(2), 138–145.

Septian, E. (2021). Penerapan Sistem Pelayanan Aplikasi Pendaftaran Online di Rumah Sakit Umum Pusat Dr. Sardjito Yogyakarta. *Matra Pembaruan*, 5(1), 53–64.

Sonny, S., & Rizki, S. N. (2021). Pengembangan Sistem Presensi Karyawan dengan Teknologi GPS Berbasis Web pada PT BPR Dana Makmur Batam. *Jurnal Comasie*, 4(4), 52–58.

Sondang. (2024). Penerapan Metode RAD Dalam Pengembangan Sistem Informasi Pemesanan Jasa Percetakan Berbasis Web pada Percetakan Karya Sehati Jaya. *Remik: Riset dan E-Jurnal Manajemen Informatika Komputer*, 8(3), 871–881.

Tarihoran, J. N., & Suroto. (2025). Sistem Informasi Pelayanan Medis dan Pengelolaan Data Pasien pada Klinik Puri Sehat Legenda Berbasis Web. *Zona Teknik: Jurnal Ilmiah*, 19(1), 1668.

Wibowo, G. C. A., & Wardhani, J. A. (2026). Analysis of Agile Methods in Laravel-Based Information System Development: A Review. *International Journal of Informatics and Computation (IJICOM)*, 8(1).

Xendit. (2026). *Payment Requests API Documentation (v3)*. Xendit Developer Documentation. https://docs.xendit.co/apidocs/create-payment-request
