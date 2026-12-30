-- ============================================================
-- Sindu Wisata - Struktur database MySQL
-- Import lewat phpMyAdmin / cPanel > MySQL Databases
-- ============================================================

CREATE TABLE IF NOT EXISTS settings (
  k   VARCHAR(60) PRIMARY KEY,
  v   TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS users (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(100) NOT NULL,
  username    VARCHAR(60) NOT NULL UNIQUE,
  email      VARCHAR(120) NOT NULL DEFAULT '',
  password   VARCHAR(255) NOT NULL,
  role       VARCHAR(20) NOT NULL DEFAULT 'admin',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS categories (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(120) NOT NULL,
  slug        VARCHAR(140) NOT NULL UNIQUE,   -- contoh: paket-wisata-1-hari  -> URL paket-wisata-1-hari.html
  tagline     VARCHAR(190) NOT NULL DEFAULT '',
  description TEXT,
  icon        VARCHAR(40) NOT NULL DEFAULT 'sunset',
  image       VARCHAR(190) NOT NULL DEFAULT '',
  sort        INT NOT NULL DEFAULT 10,
  seo_title   VARCHAR(190) NOT NULL DEFAULT '',
  seo_desc    VARCHAR(320) NOT NULL DEFAULT '',
  article     TEXT                                   -- artikel panjang kategori (HTML)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS packages (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  category_id  INT NOT NULL,
  title        VARCHAR(150) NOT NULL,
  slug         VARCHAR(170) NOT NULL UNIQUE,
  duration     VARCHAR(60) NOT NULL DEFAULT '',       -- contoh: 12 Jam / 2 Hari 1 Malam
  price_type   ENUM('per_orang','per_mobil','per_pasangan','per_malam') NOT NULL DEFAULT 'per_orang',
  price        DECIMAL(12,2) NOT NULL DEFAULT 0,       -- harga terkecil / harga "mulai"
  is_from      TINYINT(1) NOT NULL DEFAULT 1,          -- tampilkan kata "mulai"
  price_tiers  TEXT,                                  -- daftar harga per jumlah peserta (per baris)
  highlights   VARCHAR(255) NOT NULL DEFAULT '',       -- destinasi utama, dipisah koma
  excerpt      VARCHAR(320) NOT NULL DEFAULT '',
  itinerary    TEXT,                                  -- rute per hari (per baris)
  includes     TEXT,                                  -- fasilitas (per baris)
  excludes     TEXT,                                   -- tidak termasuk (per baris)
  notes        TEXT,                                  -- catatan (per baris)
  meta_title   VARCHAR(190) NOT NULL DEFAULT '',      -- judul SEO (kosongkan = otomatis)
  meta_desc    VARCHAR(320) NOT NULL DEFAULT '',       -- deskripsi SEO (kosongkan = otomatis)
  article      TEXT,                                  -- artikel panjang (HTML, tombol Selengkapnya)
  image        VARCHAR(190) NOT NULL DEFAULT '',
  featured     TINYINT(1) NOT NULL DEFAULT 0,          -- tampil di Beranda
  sort         INT NOT NULL DEFAULT 10,
  status       ENUM('publish','draft') NOT NULL DEFAULT 'publish',
  created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS articles (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  title        VARCHAR(160) NOT NULL,
  slug         VARCHAR(180) NOT NULL UNIQUE,
  excerpt      VARCHAR(320) NOT NULL DEFAULT '',
  body         LONGTEXT,
  image        VARCHAR(190) NOT NULL DEFAULT '',
  author       VARCHAR(80) NOT NULL DEFAULT 'Sindu Wisata',
  status       ENUM('publish','draft') NOT NULL DEFAULT 'publish',
  views        INT NOT NULL DEFAULT 0,
  created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS slides (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  eyebrow     VARCHAR(60) NOT NULL DEFAULT '',
  title       VARCHAR(160) NOT NULL,
  subtitle    VARCHAR(320) NOT NULL DEFAULT '',
  image       VARCHAR(190) NOT NULL DEFAULT '',
  button_text VARCHAR(40) NOT NULL DEFAULT 'Lihat Paket',
  button_link VARCHAR(190) NOT NULL DEFAULT '',
  sort        INT NOT NULL DEFAULT 10,
  status      TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS testimonials (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  name      VARCHAR(80) NOT NULL,
  city      VARCHAR(60) NOT NULL DEFAULT '',
  text      TEXT NOT NULL,
  rating    TINYINT NOT NULL DEFAULT 5,
  sort      INT NOT NULL DEFAULT 10,
  status    TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS bookings (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  package_id  INT NULL,
  code        VARCHAR(20) NOT NULL UNIQUE,       -- contoh: SW-20261229-0001
  name        VARCHAR(100) NOT NULL,
  phone       VARCHAR(30) NOT NULL,
  whatsapp     VARCHAR(30) NOT NULL DEFAULT '',
  email       VARCHAR(120) NOT NULL DEFAULT '',
  travel_date DATE NULL,
  pax         INT NOT NULL DEFAULT 1,
  note        TEXT,
  status      ENUM('baru','dikonfirmasi','selesai','batal') NOT NULL DEFAULT 'baru',
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS messages (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(100) NOT NULL,
  email      VARCHAR(120) NOT NULL DEFAULT '',
  phone      VARCHAR(30) NOT NULL DEFAULT '',
  subject    VARCHAR(160) NOT NULL DEFAULT '',
  body       TEXT NOT NULL,
  is_read    TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS click_events (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  kind        VARCHAR(20) NOT NULL,                 -- wa | booking | kontak
  source      VARCHAR(200) NOT NULL DEFAULT '',     -- tombol / halaman asal klik
  item        VARCHAR(150) NOT NULL DEFAULT '',     -- judul paket / kategori / armada
  message     VARCHAR(255) NOT NULL DEFAULT '',     -- pesan WhatsApp / kode booking
  referrer    VARCHAR(300) NOT NULL DEFAULT '',
  landing     VARCHAR(300) NOT NULL DEFAULT '',     -- halaman pertama + ?gclid / utm (first touch)
  ip          VARCHAR(45) NOT NULL DEFAULT '',
  user_agent  VARCHAR(200) NOT NULL DEFAULT '',
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_events_kind (kind),
  KEY idx_events_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS faqs (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  question VARCHAR(190) NOT NULL,
  answer   TEXT NOT NULL,
  sort     INT NOT NULL DEFAULT 10,
  status   TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE utf8mb4_unicode_ci;
