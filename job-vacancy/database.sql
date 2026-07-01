CREATE DATABASE IF NOT EXISTS jobdb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE jobdb;

DROP TABLE IF EXISTS jobs;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(50)     NOT NULL UNIQUE,
    email       VARCHAR(100)    NOT NULL UNIQUE,
    password    VARCHAR(255)    NOT NULL,
    role        ENUM('admin', 'pengunjung') NOT NULL DEFAULT 'pengunjung',
    created_at  TIMESTAMP       DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE jobs (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    posisi          VARCHAR(100)    NOT NULL,
    perusahaan      VARCHAR(100)    NOT NULL,
    lokasi          VARCHAR(100)    NOT NULL,
    gaji            DECIMAL(15,2)   NULL DEFAULT NULL,
    jenis_pekerjaan ENUM('Full Time','Part Time','Magang','Kontrak') NOT NULL DEFAULT 'Full Time',
    deadline        DATE            NOT NULL,
    deskripsi       TEXT            NULL,
    kualifikasi     TEXT            NULL,
    tanggung_jawab  TEXT            NULL,
    logo            VARCHAR(255)    NOT NULL,
    created_at      TIMESTAMP       DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE applications (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    job_id          INT NOT NULL,
    user_id         INT NOT NULL,
    cover_letter    TEXT NOT NULL,
    cv_path         VARCHAR(255) NOT NULL,
    status          ENUM('pending', 'reviewed', 'accepted', 'rejected') NOT NULL DEFAULT 'pending',
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Data contoh akun (Password admin123 & user123)
INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@karirin.com', '$2y$10$8eGllFl/Hu0XogW0qCVK9OWgX5AhmS41ugjVWGsY2jkq6sAH22FDy', 'admin'),
('user', 'user@karirin.com', '$2y$10$k7asyApXqu52YmcAaN4i4uFrS.8mHjTn/QgEZzQNa4tK/fCwPkNUK', 'pengunjung');

-- Data contoh lowongan
INSERT INTO jobs (posisi, perusahaan, lokasi, gaji, jenis_pekerjaan, deadline, deskripsi, kualifikasi, tanggung_jawab, logo) VALUES
('Software Engineer', 'PT Teknologi Maju', 'Jakarta Selatan', 12000000, 'Full Time', '2026-08-01',
 'Mengembangkan dan memelihara aplikasi web berbasis PHP dan JavaScript.',
 'Minimal S1 Teknik Informatika, menguasai PHP dan MySQL, pengalaman 2 tahun',
 'Menulis kode bersih, code review, kolaborasi tim, deploy aplikasi',
 'uploads/logo/logo-default.png'),

('UI/UX Designer', 'PT Kreasi Digital', 'Bandung', 8500000, 'Full Time', '2026-07-20',
 'Merancang antarmuka pengguna untuk aplikasi mobile dan web.',
 'Menguasai Figma/Adobe XD, pemahaman UX research, portofolio desain',
 'Membuat wireframe, prototyping, user testing, design system',
 'uploads/logo/logo-default.png'),

('Data Entry Staff', 'CV Sumber Data', 'Surabaya', 4500000, 'Kontrak', '2026-07-15',
 'Memasukkan dan memverifikasi data ke sistem informasi perusahaan.',
 'Minimal SMA/SMK, teliti, menguasai Microsoft Office',
 'Input data harian, verifikasi dokumen, laporan mingguan',
 'uploads/logo/logo-default.png');
