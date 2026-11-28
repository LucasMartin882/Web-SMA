create database if not exists sma_pancasila_1_wonogiri;
use sma_pancasila_1_wonogiri;

create table if not exists categories(
  id int not null primary key AUTO_INCREMENT,
  name VARCHAR(100) not null,
  description text null,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

create table if not exists users(
  id int not null PRIMARY key AUTO_INCREMENT,
  username VARCHAR(50) not null UNIQUE,
  password VARCHAR(255) not null,
  name VARCHAR(255) not null,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

create table if not exists news(
  id int not null PRIMARY key AUTO_INCREMENT,
  title VARCHAR(255) not null,
  content text not null,
  id_category int not null,
  id_user int not null,
  image VARCHAR(255) null,
  slug VARCHAR(255) not null UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_category) REFERENCES categories(id),
  FOREIGN KEY (id_user) REFERENCES users(id)
);

create table if not exists extracurriculars(
  id int not null primary key AUTO_INCREMENT,
  name VARCHAR(100) not null,
  description text null,
  coach VARCHAR(150) null,
  schedule VARCHAR(150) null,
  image VARCHAR(255) null,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- login admin -> username: admin | password: admin123
insert into users (username, password, name) values
('admin', '$2y$10$AXCrTllUoPHsXyNkYgkpV.ONYxwRXGBVk0W2A2LsJtBApC8AQB3Wq', 'Administrator');

insert into categories (name, description) values
('Pengumuman', 'Informasi dan pengumuman resmi dari sekolah'),
('Kegiatan', 'Kabar kegiatan di lingkungan sekolah'),
('Prestasi', 'Prestasi peserta didik dan guru');

insert into news (title, content, id_category, id_user, image, slug) values
('Selamat Datang di Website SMA Pancasila 1 Wonogiri',
 'Website ini berisi berita dan informasi kegiatan ekstrakurikuler SMA Pancasila 1 Wonogiri.\n\nSilakan ikuti berita terbaru dari sekolah melalui halaman Berita Sekolah.',
 1, 1, 'sample_news_1.jpg', 'selamat-datang-di-website-sma-pancasila-1-wonogiri'),
('Informasi Penerimaan Peserta Didik Baru',
 'Informasi mengenai Penerimaan Peserta Didik Baru (PPDB) akan diumumkan melalui website ini.\n\n(Contoh berita, ganti lewat panel admin.)',
 1, 1, 'sample_news_2.jpg', 'informasi-penerimaan-peserta-didik-baru'),
('Penguatan Karakter Pelajar Pancasila di Sekolah',
 'Sekolah terus menanamkan nilai-nilai Pancasila dalam keseharian peserta didik melalui pembelajaran, upacara, kerja bakti, dan kegiatan ekstrakurikuler.\n\n(Contoh berita, ganti lewat panel admin.)',
 2, 1, 'sample_news_3.jpg', 'penguatan-karakter-pelajar-pancasila-di-sekolah');

insert into extracurriculars (name, description, coach, schedule) values
('Pramuka', 'Membentuk kedisiplinan, kemandirian, dan jiwa kepemimpinan.', null, null),
('Palang Merah Remaja (PMR)', 'Melatih kepedulian sosial dan keterampilan pertolongan pertama.', null, null),
('Paskibra', 'Melatih kedisiplinan, kekompakan, dan rasa cinta tanah air.', null, null),
('Basket', 'Mengembangkan sportivitas, kerja sama tim, dan kebugaran jasmani.', null, null),
('Bola Voli', 'Wadah bagi peserta didik yang gemar bermain voli.', null, null),
('Seni Musik', 'Mengasah bakat bermusik dan tampil percaya diri.', null, null),
('Karya Ilmiah Remaja', 'Melatih berpikir kritis, meneliti, dan menulis karya ilmiah.', null, null);
