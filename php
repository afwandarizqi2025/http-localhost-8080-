CREATE DATABASE IF NOT EXISTS db_reformasi1998 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_reformasi1998;

CREATE TABLE IF NOT EXISTS tuntutan_reformasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tuntutan VARCHAR(255) NOT NULL,
    keterangan TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS linimasa_peristiwa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    peristiwa VARCHAR(255) NOT NULL,
    lokasi VARCHAR(150) NOT NULL,
    deskripsi TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS korban_gugur (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    institusi VARCHAR(150) NOT NULL,
    fakultas VARCHAR(100) NOT NULL,
    peristiwa VARCHAR(150) NOT NULL,
    tanggal_gugur DATE NOT NULL
);

CREATE TABLE IF NOT EXISTS tokoh_penting (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    peran TEXT NOT NULL
);

INSERT INTO tuntutan_reformasi (tuntutan, keterangan) VALUES
('Adili Soeharto dan kroni-kroninya', 'Menegakkan supremasi hukum atas dugaan penyalahgunaan kekuasaan dan praktik KKN.'),
('Amandemen UUD 1945', 'Membatasi masa jabatan presiden dan memperkuat mekanisme checks and balances antarlembaga negara.'),
('Otonomi daerah yang seluas-luasnya', 'Mengakhiri sentralisasi kekuasaan pemerintah pusat dan memberikan kewenangan pengelolaan daerah.'),
('Hapuskan Dwifungsi ABRI', 'Mengembalikan fungsi militer murni sebagai alat pertahanan dan keamanan negara, bukan kekuatan sosial-politik.'),
('Hapuskan praktik Korupsi, Kolusi, dan Nepotisme (KKN)', 'Menciptakan tata kelola pemerintahan yang bersih, transparan, dan akuntabel.'),
('Tegakkan supremasi hukum', 'Menjamin keadilan dan kesetaraan setiap warga negara di hadapan hukum tanpa intervensi kekuasaan.');

INSERT INTO linimasa_peristiwa (tanggal, peristiwa, lokasi, deskripsi) VALUES
('1998-03-10', 'Sidang Umum MPR Menetapkan Soeharto Kembali Menjadi Presiden', 'Gedung MPR/DPR, Jakarta', 'Soeharto terpilih kembali untuk ketujuh kalinya dengan B.J. Habibie sebagai Wakil Presiden, memicu eskalasi aksi demonstrasi mahasiswa.'),
('1998-05-08', 'Peristiwa Gejayan', 'Yogyakarta', 'Bentrokan antara mahasiswa dan aparat keamanan dalam aksi unjuk rasa di kawasan Gejayan yang menewaskan Moses Gatutkaca.'),
('1998-05-12', 'Tragedi Trisakti', 'Kampus Universitas Trisakti, Jakarta Barat', 'Penembakan oleh aparat terhadap mahasiswa yang berunjuk rasa damai menuju Gedung DPR/MPR, menewaskan empat mahasiswa Trisakti.'),
('1998-05-13', 'Kerusuhan Mei 1998', 'Jakarta, Solo, dan beberapa kota besar', 'Gelombang kerusuhan sosial, penjarahan, dan pembakaran yang berlangsung hingga 15 Mei 1998 pasca pemakaman korban Trisakti.'),
('1998-05-18', 'Pendudukan Gedung DPR/MPR oleh Mahasiswa', 'Kompleks Parlemen Senayan, Jakarta', 'Puluhan ribu mahasiswa menduduki atap dan halaman Gedung DPR/MPR menuntut pengunduran diri Soeharto.'),
('1998-05-21', 'Pengunduran Diri Presiden Soeharto', 'Istana Merdeka, Jakarta', 'Pukul 09.05 WIB, Soeharto membacakan pernyataan berhenti dari jabatan Presiden RI, dilanjutkan pelantikan B.J. Habibie sebagai Presiden ke-3 RI.');

INSERT INTO korban_gugur (nama, institusi, fakultas, peristiwa, tanggal_gugur) VALUES
('Elang Mulia Lesmana', 'Universitas Trisakti', 'Arsitektur', 'Tragedi Trisakti', '1998-05-12'),
('Heri Hertanto', 'Universitas Trisakti', 'Teknik Mesin', 'Tragedi Trisakti', '1998-05-12'),
('Hafidin Royan', 'Universitas Trisakti', 'Teknik Sipil', 'Tragedi Trisakti', '1998-05-12'),
('Hendriawan Sie', 'Universitas Trisakti', 'Ekonomi', 'Tragedi Trisakti', '1998-05-12'),
('Moses Gatutkaca', 'Universitas Sanata Dharma (Alumni)', 'MIPA', 'Peristiwa Gejayan', '1998-05-08');

INSERT INTO tokoh_penting (nama, peran) VALUES
('Soeharto', 'Presiden ke-2 RI yang mengundurkan diri pada 21 Mei 1998 setelah 32 tahun menjabat.'),
('B.J. Habibie', 'Wakil Presiden yang dilantik menjadi Presiden ke-3 RI dan membuka keran kebebasan pers serta pemilu demokratis.'),
('Amien Rais', 'Tokoh reformasi dan Ketua PP Muhammadiyah yang aktif menyuarakan suksesi kepemimpinan nasional.'),
('Abdurrahman Wahid (Gus Dur)', 'Tokoh Nahdlatul Ulama dan gerakan pro-demokrasi dalam Forum Demokrasi.'),
('Megawati Soekarnoputri', 'Pemimpin PDI Perjuangan yang menjadi simbol oposisi terhadap rezim Orde Baru.'),
('Harmoko', 'Ketua DPR/MPR RI yang pada 18 Mei 1998 secara terbuka meminta Presiden Soeharto mengundurkan diri.');
