-- e-Asrama AI : skema MySQL. Import melalui cPanel > phpMyAdmin > Import.
-- Pilih pangkalan data anda dahulu. Enjin InnoDB, utf8mb4.

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS files (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(190) NOT NULL,
  cat VARCHAR(60) NOT NULL,
  icon VARCHAR(40) NOT NULL DEFAULT 'fa-file',
  description TEXT NOT NULL,
  url VARCHAR(500) NULL,
  sort_order INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS siska_records (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kod VARCHAR(20) NOT NULL UNIQUE,
  jenis VARCHAR(190) NOT NULL,
  markah INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS routines (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  waktu TIME NOT NULL,
  aktiviti VARCHAR(190) NOT NULL,
  icon VARCHAR(40) NOT NULL DEFAULT 'fa-clock',
  wajib TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS food_items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  label VARCHAR(60) NOT NULL,
  icon VARCHAR(40) NOT NULL DEFAULT 'fa-utensils',
  kg_per_50 DECIMAL(6,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS wbb_slots (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kod VARCHAR(10) NOT NULL,
  waktu VARCHAR(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- grp: kecemasan | prokem | hr
CREATE TABLE IF NOT EXISTS sops (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  grp VARCHAR(20) NOT NULL,
  title VARCHAR(190) NOT NULL,
  value VARCHAR(60) NULL,
  body TEXT NULL,
  icon VARCHAR(40) NOT NULL DEFAULT 'fa-circle-info',
  sort_order INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===== DATA CONTOH =====
INSERT INTO files (name, cat, icon, description, url, sort_order) VALUES
('Buku Panduan SKPA 2015','Audit','fa-file-signature','Panduan instrumen kualiti asrama harian merangkumi 5 Standard utama.',NULL,1),
('Modul ProKEM 2022','Keselamatan','fa-bacteria','Manual Program Keselamatan Makanan KKM untuk dapur asrama sekolah.',NULL,2),
('Modul SisKA 2018','Disiplin','fa-users','Panduan Sistem Keluarga Asrama untuk pembangunan sahsiah dan In Loco Parentis.',NULL,3),
('Garis Panduan HR & WBB 2018','HR','fa-clock','Panduan waktu bekerja shif, WBB, dan huraian tugas PA serta PPM Asrama.',NULL,4),
('Menu dan Resepi Standard 2018','Sajian','fa-utensils','Koleksi resepi rasmi, sukatan hidangan, sasaran kalori dan formula bancuhan minuman KPM.',NULL,5),
('Buku Panduan AMal','Perpaduan','fa-flag','Modul Asrama Malaysia: perpaduan kaum, profil sekolah perintis dan kepimpinan murid.',NULL,6),
('Borang Permohonan Program Asrama','Borang','fa-file-pdf','Borang permohonan kemasukan ke Program Asrama Malaysia (AMal) untuk murid Tingkatan 1.','https://drive.google.com/file/d/1mBqaNty1Xwy0fk66pK7G97Wz7iAftDud/view?usp=drive_link',7);

INSERT INTO siska_records (kod, jenis, markah) VALUES
('B101','Buli Lisan',100),('B102','Buli Fizikal',300),('R101','Menghisap Rokok',150),
('V101','Vandalisme',100),('D101','Lewat Roll Call',10),('K102','Keluar Dorm Tanpa Izin',50),
('A101','Biadap kepada Guru atau Warden',200),('M101','Mencuri',300);

INSERT INTO routines (waktu, aktiviti, icon, wajib) VALUES
('05:00:00','Bangun Pagi','fa-sun',0),('05:30:00','Solat Subuh (Wajib)','fa-pray',1),
('06:15:00','Pemeriksaan Dorm','fa-clipboard-check',0),('06:30:00','Sarapan Pagi','fa-coffee',0),
('07:00:00','Persekolahan','fa-school',0),('20:45:00','Prep Berfokus (Wajib)','fa-book-open',1),
('23:15:00','Tidur (Lights Out)','fa-bed',0);

INSERT INTO food_items (label, icon, kg_per_50) VALUES
('Ayam','fa-drumstick-bite',6),('Daging','fa-bone',5),('Ikan','fa-fish',8),('Beras','fa-seedling',5.5);

INSERT INTO wbb_slots (kod, waktu) VALUES
('WP1','07:30 - 16:30'),('WP2','08:00 - 17:00'),('WP3','08:30 - 17:30'),('WP4','09:00 - 18:00');

INSERT INTO sops (grp, title, value, body, icon, sort_order) VALUES
('kecemasan','Kebakaran',NULL,'Bunyikan loceng kecemasan segera tanpa henti. Warden & PPM arahkan murid keluar ke zon selamat (Roll Call Point). Pastikan semua dorm kosong. Hubungi 999/Bomba segera.','fa-fire-extinguisher',1),
('kecemasan','Keracunan Makanan',NULL,'Asingkan murid sakit. Hantar ke klinik/hospital segera. Simpan sampel makanan dalam chiller untuk kegunaan PKD. Lapor JPN/PPD dalam tempoh 24 jam mengikut SOP KPM.','fa-biohazard',2),
('prokem','Peti Sejuk (Chiller)','0°C - 4°C',NULL,'fa-temperature-low',1),
('prokem','Pembeku (Freezer)','< -18°C',NULL,'fa-snowflake',2),
('hr','Peranan PA (Penyelia Asrama)',NULL,'Bertanggungjawab dalam pengurusan kontrak, aset, stok bekalan makanan, dan memantau kebersihan fizikal dewan makan serta premis asrama.','fa-user-tie',1),
('hr','Peranan PPM (Pembantu Pengurusan Murid)',NULL,'Menumpukan kepada asuhan murid, kebajikan, kesihatan, serta memastikan persekitaran dorm sentiasa kondusif dan selamat.','fa-child',2);
