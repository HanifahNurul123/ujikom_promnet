--
-- File: sims.sql
-- Dibuat berdasarkan tangkapan layar phpMyAdmin
--

-- Hapus database jika sudah ada
DROP DATABASE IF EXISTS `sims`;

-- Buat database baru
CREATE DATABASE IF NOT EXISTS `sims` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `sims`;

-- --------------------------------------------------------

--
-- Struktur Tabel `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` INT(11) NOT NULL,
  `nama_kategori` VARCHAR(255) NOT NULL,
  `deskripsi` TEXT,
  `tanggal` DATE NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `deskripsi`, `tanggal`) VALUES
(1, 'Horor', 'Mengandung kesan yang menyeramkan dan menakutkan', '2025-11-26'),
(2, 'Romantis', 'Berfokus pada kisah percintaan', '2025-11-26'),
(3, 'Fantasi', 'Berkisar di dunia khayalan dengan elemen sihir atau supernatural', '2025-11-26'),
(4, 'Misteri', 'Berisi tentang pemecahan kejahatan', '2025-11-26'),
(5, 'Sejarah', 'Menceritakan peristiwa masa lalu', '2025-11-26'),
(6, 'Biografi', 'Kisah hidup seseorang yang ditulis oleh orang lain', '2025-11-26');

-- --------------------------------------------------------

--
-- Struktur Tabel `user`
--

CREATE TABLE `user` (
  `id` INT(11) NOT NULL,
  `username` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--
-- Catatan: Password di gambar terlihat seperti '12345678', tapi ini **TIDAK AMAN**.
-- Dalam aplikasi nyata, gunakan hashing (seperti SHA-256 atau Argon2) untuk password.
--

INSERT INTO `user` (`id`, `username`, `email`, `password`) VALUES
(1, 'ryzh', 'ryzh@gmail.com', '12345678');

-- --------------------------------------------------------

--
-- Struktur Tabel `buku`
--

CREATE TABLE `buku` (
  `id_buku` INT(11) NOT NULL,
  `id_kategori` INT(11) NOT NULL,
  `judul` VARCHAR(255) NOT NULL,
  `penulis` VARCHAR(200) NOT NULL,
  `penerbit` VARCHAR(200) NOT NULL,
  `tahun_terbit` YEAR(4) NOT NULL,
  `gambar_buku` VARCHAR(200) DEFAULT NULL,
  `stok` INT(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tidak ada data `buku` yang terlihat di tangkapan layar, jadi tabel ini akan kosong.
-- Anda bisa menambahkannya nanti dengan INSERT INTO `buku` (...).
--

-- --------------------------------------------------------

--
-- Menambahkan Primary Keys dan Auto Increment
--

-- Tabel `kategori`
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

ALTER TABLE `kategori`
  MODIFY `id_kategori` INT(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

-- Tabel `user`
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `user`
  MODIFY `id` INT(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

-- Tabel `buku`
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`),
  ADD KEY `fk_id_kategori` (`id_kategori`); -- Ini adalah Foreign Key

ALTER TABLE `buku`
  MODIFY `id_buku` INT(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1; -- Atur sesuai kebutuhan

--
-- Menambahkan Foreign Key Constraint
--

ALTER TABLE `buku`
  ADD CONSTRAINT `fk_id_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE RESTRICT ON UPDATE CASCADE;

COMMIT;

