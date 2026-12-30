<?php
/* Data contoh Sindu Wisata. Dipakai install.php saat database masih kosong. */
require_once __DIR__ . '/seed_articles.php';
require_once __DIR__ . '/seed_pkg.php';



function sindu_seed(): array {

$incMobil = "Mobil dengan AC (Avanza / Innova / Hiace sesuai jumlah peserta)
Sopir berpengalaman + BBM
Parkir & retribusi di lokasi wisata
Air mineral selama perjalanan
Antar-jemput area kota Yogyakarta (radius 15 km)";
$excMobil = "Tiket masuk objek wisata
Makan & minum
Tip sopir (sukarela)
Tiket pesawat / kereta";
$incOrang = "Transportasi AC + sopir + BBM
Tiket masuk destinasi sesuai rute
Parkir & retribusi
Air mineral & snack
Antar-jemput area kota Yogyakarta
 dokumentasi spot foto
Asuransi perjalanan";
$excOrang = "Makan (kecuali disebutkan)
Tiket pesawat / kereta
Keperluan pribadi
Tip sopir (sukarela)";
$noteMobil = "Private trip, tidak digabung dengan peserta lain
Harga berlaku untuk maksimal 5 orang (Avanza) / 7 orang (Innova)
Rute bisa dimodifikasi sesuai permintaan
Berlaku surcharge untuk tanggal merah & libur nasional";

$packages = [];

/* ---------------- 1 HARI ---------------- */
$packages = array_merge($packages, [
 ['cat' => 'h1', 'title' => 'Jogja City Tour – Keraton, Taman Sari & Malioboro', 'slug' => 'jogja-city-tour-keraton-taman-sari-malioboro', 'duration' => '12 Jam', 'type' => 'per_mobil', 'price' => 550000, 'tiers' => "Avanza (maks 5 orang): Rp550.000 / mobil
Innova (maks 7 orang): Rp700.000 / mobil
Hiace (maks 14 orang): Rp1.400.000 / mobil", 'highlights' => 'Keraton Yogyakarta, Taman Sari, Malioboro, Titik Nol', 'image' => 'keraton.jpg', 'featured' => 1,
  'excerpt' => 'Keliling ikon budaya Yogyakarta dalam satu hari bersama sopir yang paham sejarah kota.',
  'itinerary' => "08.00 – Antar-jemput hotel / rumah (area kota Jogja)
09.00 – Keraton Yogyakarta & Alun-alun Utara
11.00 – Taman Sari (Sumur Gumuling & Lorong Mungkang)
12.30 – Makan siang (biaya sendiri)
14.00 – Malioboro & Titik Nol Kilometer
16.00 – Tugu Yogyakarta (foto)
17.00 – Selesai, antar kembali ke hotel",
  'includes' => $incMobil, 'excludes' => $excMobil, 'notes' => $noteMobil],

 ['cat' => 'h1', 'title' => 'Borobudur Sunrise via Setumbu + Jeep Merapi', 'slug' => 'borobudur-sunrise-setumbu-merapi-jeep', 'duration' => '14 Jam', 'type' => 'per_orang', 'price' => 350000, 'tiers' => "2 orang: Rp480.000 / orang
3–4 orang: Rp390.000 / orang
5–8 orang: Rp350.000 / orang
> 8 orang: hubungi admin", 'highlights' => 'Puncak Setumbu, Candi Borobudur, Jeep Merapi, Museum Sisa Hartaku', 'image' => 'setumbu.jpg', 'featured' => 1,
  'excerpt' => 'Paket terlaris: matahari terbit di Setumbu, Borobudur, lalu seru-seruan naik jeep lava tour Merapi.',
  'itinerary' => "03.30 – Antar-jemput area kota Jogja
04.30 – Treking singkat ke Puncak Setumbu, menunggu sunrise
06.00 – Menuju Candi Borobudur, mengelilingi tingkat candi
09.00 – Sarapan (disajikan)
10.30 – Jeep Merapi lava tour: Museum Sisa Hartaku, Batu Alien, Alien Stone
13.00 – Selesai, antar kembali ke hotel",
  'includes' => $incOrang . "
Sarapan pagi
Sewa jeep Merapi (4–6 orang per jeep)", 'excludes' => $excOrang, 'notes' => "Private trip
Sunrise tidak dijamin saat langit mendung
Bawa jaket, karena suhu Puncak Setumbu 15–18°C"],

 ['cat' => 'h1', 'title' => 'Prambanan Sunset – Tebing Breksi & Candi Ijo', 'slug' => 'prambanan-sunset-tebing-breksi-candi-ijo', 'duration' => '10 Jam', 'type' => 'per_orang', 'price' => 390000, 'tiers' => "2 orang: Rp480.000 / orang
3–4 orang: Rp390.000 / orang
5–8 orang: Rp350.000 / orang
> 8 orang: hubungi admin", 'highlights' => 'Candi Prambanan, Tebing Breksi, Candi Ijo, Tebing Binkaew', 'image' => 'prambanan-sunset.jpg', 'featured' => 0,
  'excerpt' => 'Candi Hindu terbesar di Indonesia, batu kapur Tebing Breksi, dan senja dari Candi Ijo.',
  'itinerary' => "13.00 – Antar-jemput area kota Jogja
14.00 – Tebing Breksi & Tebing Binkaew
16.00 – Candi Ijo (bukit dengan pemandangan di ketinggian 200 mdpl)
17.30 – Candi Prambanan, menikmati senja di pelataran
19.30 – Opsional Sendratari Ramayana (tiket tambahan)
20.30 – Selesai, antar kembali ke hotel",
  'includes' => $incOrang, 'excludes' => $excOrang, 'notes' => "Private trip
Sendratari Ramayana hanya berjalan beberapa malam, konfirmasi admin"],

 ['cat' => 'h1', 'title' => 'Pantai Parangtritis, Gumuk Pasir & Pantai Depok', 'slug' => 'pantai-parangtritis-gumuk-pasir-pantai-depok', 'duration' => '8 Jam', 'type' => 'per_mobil', 'price' => 500000, 'tiers' => "Avanza (maks 5 orang): Rp500.000 / mobil
Innova (maks 7 orang): Rp650.000 / mobil
Hiace (maks 14 orang): Rp1.250.000 / mobil", 'highlights' => 'Pantai Parangtritis, Gumuk Pasir Parangkusumo, Pantai Depok', 'image' => 'parangtritis.jpg', 'featured' => 0,
  'excerpt' => 'Hari santai di pesisir selatan Jogja: sunset, gumuk pasir, dan seafood segar.',
  'itinerary' => "09.00 – Antar-jemput area kota Jogja
10.00 – Gumuk Pasir Parangkusumo (opsional ATV, tiket sendiri)
12.00 – Pantai Depok (makan seafood, biaya sendiri)
15.00 – Pantai Parangtritis, menikmati senja
18.00 – Selesai, antar kembali ke hotel",
  'includes' => $incMobil, 'excludes' => $excMobil . "
ATV / ride gajah / perahu", 'notes' => $noteMobil],

 ['cat' => 'h1', 'title' => 'Goa Pindul, Pantai Drini & Gunung Sepanjang', 'slug' => 'goa-pindul-pantai-drini-gunung-sepanjang', 'duration' => '11 Jam', 'type' => 'per_orang', 'price' => 330000, 'tiers' => "2 orang: Rp420.000 / orang
3–4 orang: Rp390.000 / orang
5–8 orang: Rp350.000 / orang
9–14 orang: Rp330.000 / orang", 'highlights' => 'Body rafting Goa Pindul, Pantai Drini, Gunung Sepanjang, Sungai Oyo', 'image' => 'pindul.jpg', 'featured' => 1,
  'excerpt' => 'Body rafting di Goa Pindul dan menyusuri bibir pantai Gunung Sepanjang, satu hari penuh petualangan Gunungkidul.',
  'itinerary' => "07.30 – Antar-jemput area kota Jogja
09.00 – Goa Pindul, body rafting (perahu & pelampung disediakan)
11.30 – Sungai Oyo / Gua Tiring (tergantung kondisi air)
13.00 – Makan siang (disajikan)
14.30 – Pantai Drini & Gunung Sepanjang
17.00 – Selesai, kembali ke Yogyakarta",
  'includes' => $incOrang . "
Sewa perahu & body rafting Goa Pindul
Makan siang", 'excludes' => $excOrang, 'notes' => "Private trip
Tutup saat hujan lebat / debit Sungai Oyo tinggi
Bawa baju ganti & pembungkus HP"],

 ['cat' => 'h1', 'title' => 'Jeep Merapi Lava Tour + Puncak Telomoyo', 'slug' => 'jeep-merapi-lava-tour-puncak-telomoyo', 'duration' => '9 Jam', 'type' => 'per_orang', 'price' => 410000, 'tiers' => "2 orang: Rp450.000 / orang
3–4 orang: Rp410.000 / orang
5–8 orang: Rp370.000 / orang", 'highlights' => 'Jeep Merapi, Museum Sisa Hartaku, Puncak Telomoyo', 'image' => 'merapi-jeep.jpg', 'featured' => 0,
  'excerpt' => 'Jeep kerenangi trek lava Merapi, lawang Kaliadem, lalu minum kopi di Puncak Telomoyo.',
  'itinerary' => "08.00 – Antar-jemput area kota Jogja
09.30 – Jeep lava tour: Museum Sisa Hartaku, Batu Alien, Lawang Kaliadem, bunker Kaliadem
12.00 – Makan siang (biaya sendiri) di Kopi Klotok, Sawangan
14.00 – Puncak Telomoyo (spot foto & coffee)
16.30 – Selesai, antar kembali ke hotel",
  'includes' => $incOrang . "
Sewa jeep Merapi (4–6 orang per jeep)", 'excludes' => $excOrang, 'notes' => "Private trip
Pakai sandal/gunung & bawa masker (debu)"],

 ['cat' => 'h1', 'title' => 'Kalibiru & Puncak Panguk Kediwo', 'slug' => 'kalibiru-puncak-panguk-kediwo', 'duration' => '10 Jam', 'type' => 'per_orang', 'price' => 385000, 'tiers' => "2 orang: Rp480.000 / orang
3–4 orang: Rp410.000 / orang
5–8 orang: Rp385.000 / orang", 'highlights' => 'Kalibiru, Puncak Panguk Kediwo, Waduk Sermo', 'image' => 'kalibiru.jpg', 'featured' => 0,
  'excerpt' => 'Hutan pinus, spot foto di atas pohon, dan curug Panguk Kediwo yang viral.',
  'itinerary' => "08.00 – Antar-jemput area kota Jogja
09.30 – Kalibiru, hutan pinus dengan spot foto di atas pohon
12.00 – Makan siang (biaya sendiri) dengan view Waduk Sermo
14.00 – Puncak Panguk Kediwo, curug & flying spot
16.30 – Selesai, antar kembali ke hotel",
  'includes' => $incOrang, 'excludes' => $excOrang . "
Tiket wahana foto (hanging bike, flying fox)", 'notes' => "Private trip
Jalan menuju lokasi menanjak, mudik saat hujan"],

 ['cat' => 'h1', 'title' => 'Umbul Ponggok, Pinus Pengger & Sunset Breksi', 'slug' => 'umbul-ponggok-pinus-pengger-sunset-breksi', 'duration' => '10 Jam', 'type' => 'per_orang', 'price' => 400000, 'tiers' => "2 orang: Rp450.000 / orang
3–4 orang: Rp400.000 / orang
5–8 orang: Rp365.000 / orang", 'highlights' => 'Umbul Ponggok, Hutan Pinus Pengger, Tebing Breksi', 'image' => 'ponggok.jpg', 'featured' => 0,
  'excerpt' => 'Berenang di umbul jernih, foto-foto di pinus Pengger, tutup hari dengan senja Breksi.',
  'itinerary' => "08.00 – Antar-jemput area kota Jogja
09.30 – Umbul Ponggok (bebas berenang & foto air terjun)
12.30 – Makan siang (biaya sendiri)
14.00 – Hutan Pinus Pengger
17.00 – Sunset di Tebing Breksi
19.00 – Selesai, antar kembali ke hotel",
  'includes' => $incOrang, 'excludes' => $excOrang . "
Sewa pelampung & sideslip", 'notes' => "Private trip
Bawa baju renang & baju ganti"],
]);

/* ---------------- 2 HARI ---------------- */
$t2 = "2 orang: Rp730.000 / orang
3–4 orang: Rp640.000 / orang
5–8 orang: Rp590.000 / orang
9–14 orang: Rp540.000 / orang";
$inc2 = "Transportasi AC + sopir + BBM selama 2 hari
Tiket masuk destinasi sesuai rute
Parkir & retribusi
Air mineral & snack
Menginap homestay / hotel kelas melati 1 malam (1 kamar / 2 orang)
Sarapan hari kedua";
$note2 = "Private trip
Menginap hotel bintang 3 tersedia dengan penyesuaian harga
Itinerary bisa dimodifikasi, diskusikan dengan admin
Surcharge menginap hari Minggu & tanggal merah";

$packages = array_merge($packages, [
 ['cat' => 'h2', 'title' => 'Paket Wisata Jogja 2 Hari – Borobudur, Merapi & Malioboro', 'slug' => 'paket-wisata-jogja-2-hari-borobudur-merapi-malioboro', 'duration' => '2 Hari 1 Malam', 'type' => 'per_orang', 'price' => 540000, 'tiers' => $t2, 'highlights' => 'Borobudur, Jeep Merapi, Malioboro, Tugu Jogja', 'image' => 'borobudur.jpg', 'featured' => 1,
  'excerpt' => 'Paket best seller untuk first timer: candi, gunung, dan belanja dalam 2 hari.',
  'itinerary' => "Hari 1:
08.00 – Antar-jemput stasiun / bandara / hotel
09.30 – Candi Borobudur (pelataran & museum Samudraraksa)
13.00 – Makan siang & check-in hotel
15.00 – Jeep Merapi lava tour
19.00 – Malioboro & Tugu Yogyakarta, makan malam (biaya sendiri)
Hari 2:
07.00 – Sarapan, check-out
08.30 – Candi Prambanan
11.30 – Belanja oleh-oleh
13.00 – Antar ke stasiun / bandara. Selesai.",
  'includes' => $inc2 . "
Sewa jeep Merapi", 'excludes' => $excOrang . "
Makan siang & malam
Tiket kereta / pesawat", 'notes' => $note2],

 ['cat' => 'h2', 'title' => 'Paket Wisata Jogja 2 Hari – Pantai Timang & Goa Pindul', 'slug' => 'paket-wisata-jogja-2-hari-timang-pindul', 'duration' => '2 Hari 1 Malam', 'type' => 'per_orang', 'price' => 590000, 'tiers' => $t2, 'highlights' => 'Pantai Timang, Goa Pindul, Pantai Drini, Pantai Sepanjang', 'image' => 'timang.jpg', 'featured' => 0,
  'excerpt' => 'Dua hari penuh petualangan di pesisir selatan: gondola Timang dan body rafting Pindul.',
  'itinerary' => "Hari 1:
08.00 – Antar-jemput, menuju Gunungkidul
10.00 – Goa Pindul body rafting
13.00 – Makan siang (biaya sendiri), check-in homestay
15.00 – Pantai Sepanjang & Pantai Drini
18.30 – Kembali homestay, istirahat
Hari 2:
08.00 – Sarapan, check-out
09.30 – Pantai Timang, gondola & jembatan (tiket tambahan)
13.00 – Makan siang (biaya sendiri)
15.00 – Pulang ke Yogyakarta. Selesai.",
  'includes' => $inc2 . "
Body rafting Goa Pindul", 'excludes' => $excOrang . "
Gondola & jembatan Pantai Timang
Makan siang & malam", 'notes' => $note2],

 ['cat' => 'h2', 'title' => 'Paket Wisata Jogja 2 Hari – City Tour & Parangtritis', 'slug' => 'paket-wisata-jogja-2-hari-city-tour-parangtritis', 'duration' => '2 Hari 1 Malam', 'type' => 'per_orang', 'price' => 620000, 'tiers' => "2 orang: Rp730.000 / orang
3–4 orang: Rp650.000 / orang
5–8 orang: Rp600.000 / orang
9–14 orang: Rp550.000 / orang", 'highlights' => 'Keraton, Taman Sari, Pantai Parangtritis, De Mata Museum', 'image' => 'taman-sari.jpg', 'featured' => 0,
  'excerpt' => 'Untuk keluarga: budaya kota Jogja hari pertama, pantai dan main hari kedua.',
  'itinerary' => "Hari 1:
09.00 – Antar-jemput
10.00 – Keraton Yogyakarta & Alun-alun (naik odong-odong)
12.30 – Makan siang (biaya sendiri)
14.00 – Taman Sari & Malioboro
19.00 – Check-in hotel, acara bebas
Hari 2:
07.00 – Sarapan, check-out
09.00 – Gumuk Pasir Parangkusumo
13.00 – Makan siang (biaya sendiri)
15.00 – Pantai Parangtritis, senja
18.30 – Selesai, antar kembali.",
  'includes' => $inc2, 'excludes' => $excOrang . "
Makan siang & malam
Tiket wahana", 'notes' => $note2],

 ['cat' => 'h2', 'title' => 'Paket Wisata Jogja 2 Hari – Sunset di Dieng (Via Wonosobo)', 'slug' => 'paket-wisata-jogja-2-hari-sunset-dieng', 'duration' => '2 Hari 1 Malam', 'type' => 'per_orang', 'price' => 730000, 'tiers' => "2 orang: Rp990.000 / orang
3–4 orang: Rp840.000 / orang
5–8 orang: Rp790.000 / orang
9–14 orang: Rp730.000 / orang", 'highlights' => 'Dieng Plateau, Kawah Sikidang, Telaga Warna, Candi Arjuna', 'image' => 'sikunir.jpg', 'featured' => 0,
  'excerpt' => 'Nikmati sunrise, Telaga Warna, dan fenomena anak gunung di Dieng Plateau, surga di atas awan.',
  'itinerary' => "Hari 1:
07.00 – Antar-jemput, perjalanan ke Wonosobo (± 2,5 jam)
11.00 – Telaga Warna, Telaga Pengilon, Kawah Sikidang
15.00 – Candi Arjuna & Candi Bima
17.00 – Sunset di Bukit Candi Dvaravati / Tieng
19.00 – Check-in penginapan Dieng / Wonosobo, makan malam (biaya sendiri)
Hari 2:
05.30 – Matahari terbit di Sikunir (naik ± 30 menit)
08.00 – Sarapan, check-out
09.30 – Sumur Jalatunda & Bukit Batu Pandang Ratapan Angin
13.00 – Makan siang (biaya sendiri), pulang
17.00 – Tiba Yogyakarta. Selesai.",
  'includes' => $inc2 . "
Tiket Kawah Sikidang & Sikunir", 'excludes' => $excOrang . "
Makan siang & malam
Tiket wahana", 'notes' => "Private trip
Suhu Dieng pagi 5–10°C, bawa jaket tebal & sarung tangan"],

 ['cat' => 'h2', 'title' => 'Paket Wisata Jogja 2 Hari – Jeep Merapi & Sunset Borobudur', 'slug' => 'paket-wisata-jogja-2-hari-jeep-merapi-borobudur', 'duration' => '2 Hari 1 Malam', 'type' => 'per_orang', 'price' => 560000, 'tiers' => "2 orang: Rp740.000 / orang
3–4 orang: Rp650.000 / orang
5–8 orang: Rp600.000 / orang
9–14 orang: Rp560.000 / orang", 'highlights' => 'Jeep Merapi, Borobudur, Taman Sari, Tugu Jogja', 'image' => 'merapi-jeep.jpg', 'featured' => 0,
  'excerpt' => 'Kombinasi olahraga jeep lava tour dan sore santai di Candi Borobudur.',
  'itinerary' => "Hari 1:
08.00 – Antar-jemput
09.30 – Jeep Merapi lava tour & Museum Sisa Hartaku
13.00 – Makan siang (biaya sendiri), check-in hotel, istirahat
15.30 – Candi Borobudur, mengelilingi tingkat candi
19.00 – Malioboro & Tugu Yogyakarta, makan malam (biaya sendiri)
Hari 2:
07.00 – Sarapan, check-out
08.30 – Taman Sari, Keraton Yogyakarta (Jumat tutup lebih awal)
11.30 – Belanja oleh-oleh
13.00 – Antar stasiun / bandara. Selesai.",
  'includes' => $inc2 . "
Sewa jeep Merapi", 'excludes' => $excOrang . "
Makan siang & malam
Tiket kereta / pesawat", 'notes' => $note2],

 ['cat' => 'h2', 'title' => 'Paket Wisata Jogja 2 Hari – Kasunanan Solo & Tawangmangu', 'slug' => 'paket-wisata-jogja-2-hari-solo-tawangmangu', 'duration' => '2 Hari 1 Malam', 'type' => 'per_orang', 'price' => 590000, 'tiers' => "2 orang: Rp780.000 / orang
3–4 orang: Rp660.000 / orang
5–8 orang: Rp620.000 / orang
9–14 orang: Rp590.000 / orang", 'highlights' => 'Keraton Surakarta, Candi Cetho, Air Terjun Tawangmangu, Grobogan', 'image' => 'solo.jpg', 'featured' => 0,
  'excerpt' => 'Keluar dari Jogja sebentar: keraton Kasunanan, candi di lereng Lawu, dan air terjun Tawangmangu.',
  'itinerary' => "Hari 1:
08.00 – Antar-jemput, perjalanan ke Solo
10.00 – Keraton Surakarta & Pasar Gede
12.00 – Makan siang (biaya sendiri) – coba sate kere & nasi liwet
14.00 – Museum Batik Danar Hadi
17.00 – Check-in hotel Solo, acara bebas
Hari 2:
07.00 – Sarapan, check-out
08.30 – Candi Cetho & Candi Sukuh di lereng Lawu
12.00 – Air Terjun Grobogan / Tawangmangu
15.00 – Pulang ke Yogyakarta. Selesai.",
  'includes' => $inc2, 'excludes' => $excOrang . "
Makan siang & malam
Tiket wahana", 'notes' => $note2],

 ['cat' => 'h2', 'title' => 'Paket Wisata Jogja 2 Hari – Family Fun & kids', 'slug' => 'paket-wisata-jogja-2-hari-family-fun', 'duration' => '2 Hari 1 Malam', 'type' => 'per_orang', 'price' => 540000, 'tiers' => "2 orang: Rp700.000 / orang
3–4 orang: Rp620.000 / orang
5–8 orang: Rp570.000 / orang
9–14 orang: Rp540.000 / orang", 'highlights' => 'Taman Pintar, Gembira Loka, De Mata Museum, Kaliurang', 'image' => 'taman-pintar.jpg', 'featured' => 0,
  'excerpt' => 'Dibuat untuk keluarga dengan anak: edukasi, taman bermain, dan udara sejuk Kaliurang.',
  'itinerary' => "Hari 1:
08.00 – Antar-jemput
09.00 – Taman Pintar Yogyakarta
12.00 – Makan siang (biaya sendiri)
13.30 – De Mata Museum (illusion & 3D)
16.30 – Check-in hotel, istirahat
Hari 2:
07.00 – Sarapan, check-out
08.30 – Kebun Binatang Gembira Loka
12.00 – Makan siang (biaya sendiri)
14.00 – Taman Rekreasi Kaliurang & Ullen Sentalu (opsional)
17.00 – Selesai, antar kembali.",
  'includes' => $inc2, 'excludes' => $excOrang . "
Makan siang & malam
Tiket wahana & Ullen Sentalu", 'notes' => $note2],
]);

/* ---------------- 3 HARI ---------------- */
$t3 = "2 orang: Rp1.015.000 / orang
3–4 orang: Rp920.000 / orang
5–8 orang: Rp870.000 / orang
9–14 orang: Rp850.000 / orang";
$inc3 = "Transportasi AC + sopir + BBM selama 3 hari
Tiket masuk destinasi sesuai rute
Parkir & retribusi
Air mineral & snack
Menginap hotel / homestay 2 malam (1 kamar / 2 orang)
Sarapan hari kedua & ketiga";
$note3 = "Private trip
Itinerary bisa dimodifikasi, diskusikan dengan admin
Surcharge menginap hari Minggu & tanggal merah";

$packages = array_merge($packages, [
 ['cat' => 'h3', 'title' => 'Paket Wisata Jogja 3 Hari 2 Malam – Best of Jogja', 'slug' => 'paket-wisata-jogja-3-hari-best-of-jogja', 'duration' => '3 Hari 2 Malam', 'type' => 'per_orang', 'price' => 850000, 'tiers' => $t3, 'highlights' => 'Borobudur, Prambanan, Jeep Merapi, Pantai Parangtritis, Malioboro', 'image' => 'borobudur.jpg', 'featured' => 1,
  'excerpt' => 'Paket lengkap: candi dunia, gunung berapi, pantai, dan budaya kota dalam 3 hari.',
  'itinerary' => "Hari 1:
08.00 – Antar-jemput stasiun / bandara / hotel
09.30 – Candi Borobudur
13.00 – Makan siang (biaya sendiri), check-in hotel
15.00 – Jeep Merapi lava tour
19.00 – Malioboro & Tugu Yogyakarta, makan malam (biaya sendiri)
Hari 2:
07.00 – Sarapan
08.30 – Keraton & Taman Sari
11.30 – Makan siang (biaya sendiri)
13.30 – Pantai Parangtritis & Gumuk Pasir
18.00 – Kembali hotel, istirahat
Hari 3:
07.00 – Sarapan, check-out
08.30 – Candi Prambanan
11.30 – Belanja oleh-oleh
13.00 – Antar ke stasiun / bandara. Selesai.",
  'includes' => $inc3 . "
Sewa jeep Merapi", 'excludes' => $excOrang . "
Makan siang & malam
Tiket kereta / pesawat", 'notes' => $note3],

 ['cat' => 'h3', 'title' => 'Paket Wisata Jogja 3 Hari 2 Malam – Adventure Gunungkidul', 'slug' => 'paket-wisata-jogja-3-hari-adventure-gunungkidul', 'duration' => '3 Hari 2 Malam', 'type' => 'per_orang', 'price' => 890000, 'tiers' => "2 orang: Rp1.050.000 / orang
3–4 orang: Rp960.000 / orang
5–8 orang: Rp920.000 / orang
9–14 orang: Rp890.000 / orang", 'highlights' => 'Pantai Timang, Goa Pindul, Pantai Sepanjang, Pantai Siung', 'image' => 'sepanjang.jpg', 'featured' => 0,
  'excerpt' => 'Tiga hari penuh untuk menjelajah pesisir karst Gunungkidul, dari timur sampai barat.',
  'itinerary' => "Hari 1:
08.00 – Antar-jemput, menuju Gunungkidul
10.00 – Pantai Sepanjang & Pantai Drini
13.00 – Makan siang (biaya sendiri), check-in homestay
15.00 – Pantai Siung & Watu Lumbung, senja
19.00 – Makan malam (biaya sendiri), istirahat
Hari 2:
07.30 – Sarapan
09.00 – Goa Pindul body rafting
12.00 – Makan siang (biaya sendiri)
14.00 – Pantai Timang, gondola (tiket sendiri)
17.00 – Kembali homestay
Hari 3:
07.00 – Sarapan, check-out
09.00 – Pantai Ngrenehan / Ngobaran
12.00 – Makan siang (biaya sendiri), pulang
17.00 – Tiba Yogyakarta. Selesai.",
  'includes' => $inc3 . "
Body rafting Goa Pindul", 'excludes' => $excOrang . "
Gondola Pantai Timang
Makan siang & malam", 'notes' => $note3],

 ['cat' => 'h3', 'title' => 'Paket Wisata Jogja 3 Hari 2 Malam – Sunrise & Sunset', 'slug' => 'paket-wisata-jogja-3-hari-sunrise-sunset', 'duration' => '3 Hari 2 Malam', 'type' => 'per_orang', 'price' => 870000, 'tiers' => "2 orang: Rp1.015.000 / orang
3–4 orang: Rp920.000 / orang
5–8 orang: Rp880.000 / orang
9–14 orang: Rp870.000 / orang", 'highlights' => 'Setumbu, Borobudur, Puncak Telomoyo, Candi Ijo, Prambanan', 'image' => 'prambanan-sunset.jpg', 'featured' => 0,
  'excerpt' => 'Buru matahari terbit dan terbenam terindah Jogja: Setumbu, Telomoyo, Candi Ijo, Prambanan.',
  'itinerary' => "Hari 1:
13.00 – Antar-jemput
14.00 – Tebing Breksi
16.00 – Candi Ijo
17.30 – Prambanan sunset
19.30 – Makan malam (biaya sendiri), check-in hotel
Hari 2:
03.30 – Berangkat ke Puncak Setumbu
05.30 – Sunrise di Setumbu
07.00 – Candi Borobudur
11.00 – Kembali hotel, istirahat
16.00 – Puncak Telomoyo, kopi & senja
20.00 – Kembali hotel
Hari 3:
07.00 – Sarapan, check-out
08.30 – Taman Sari & Malioboro, belanja oleh-oleh
13.00 – Antar stasiun / bandara. Selesai.",
  'includes' => $inc3, 'excludes' => $excOrang . "
Makan siang & malam
Tiket kereta / pesawat", 'notes' => $note3],

 ['cat' => 'h3', 'title' => 'Paket Wisata Jogja 3 Hari 2 Malam – Dieng & Jogja', 'slug' => 'paket-wisata-jogja-3-hari-dieng-jogja', 'duration' => '3 Hari 2 Malam', 'type' => 'per_orang', 'price' => 1200000, 'tiers' => "2 orang: Rp1.480.000 / orang
3–4 orang: Rp1.290.000 / orang
5–8 orang: Rp1.250.000 / orang
9–14 orang: Rp1.200.000 / orang", 'highlights' => 'Dieng Plateau, Sikunir, Telaga Warna, Borobudur, Prambanan', 'image' => 'telaga-warna.jpg', 'featured' => 0,
  'excerpt' => 'Gabungan dataran tinggi Dieng dengan candi dunia, lengkap untuk 3 hari.',
  'itinerary' => "Hari 1:
08.00 – Antar-jemput, menuju Dieng via Wonosobo
11.30 – Telaga Warna & Kawah Sikidang
15.00 – Candi Arjuna, sunset di Bukit Candi Dvaravati
19.00 – Check-in penginapan Dieng, makan malam (biaya sendiri)
Hari 2:
05.00 – Sunrise Bukit Sikunir
09.00 – Sarapan, check-out
10.30 – Bukit Batu Pandang Ratapan Angin
13.00 – Makan siang (biaya sendiri), kembali ke Jogja
17.00 – Check-in hotel Yogyakarta, Malioboro
Hari 3:
07.00 – Sarapan, check-out
08.30 – Candi Borobudur
12.00 – Makan siang (biaya sendiri)
13.30 – Candi Prambanan
16.30 – Antar stasiun / bandara. Selesai.",
  'includes' => $inc3, 'excludes' => $excOrang . "
Makan siang & malam
Tiket kereta / pesawat", 'notes' => $note3],
]);

/* ---------------- 4 HARI ---------------- */
$t4 = "2 orang: Rp1.550.000 / orang
3–4 orang: Rp1.390.000 / orang
5–8 orang: Rp1.320.000 / orang
9–14 orang: Rp1.250.000 / orang";
$inc4 = "Transportasi AC + sopir + BBM selama 4 hari
Tiket masuk destinasi sesuai rute
Parkir & retribusi
Air mineral & snack
Menginap hotel kelas melati 3 malam (1 kamar / 2 orang)
Sarapan setiap pagi
Sewa jeep Merapi";
$note4 = "Private trip
Itinerary bisa dimodifikasi, diskusikan dengan admin
Surcharge menginap hari Minggu & tanggal merah
Sudah termasuk Tiket masuk, belum termasuk makan";

$packages = array_merge($packages, [
 ['cat' => 'h4', 'title' => 'Paket Wisata Jogja 4 Hari 3 Malam – Best of Jogja', 'slug' => 'paket-wisata-jogja-4-hari-best-of-jogja', 'duration' => '4 Hari 3 Malam', 'type' => 'per_orang', 'price' => 1250000, 'tiers' => $t4, 'highlights' => 'Borobudur, Prambanan, Jeep Merapi, Pantai Timang, Keraton', 'image' => 'merapi-jeep.jpg', 'featured' => 1,
  'excerpt' => 'Empat hari menikmati semua yang membuat Jogja spesial, cocok untuk liburan panjang.',
  'itinerary' => "Hari 1:
08.00 – Antar-jemput stasiun / bandara / hotel
09.30 – Candi Borobudur
13.00 – Makan siang (biaya sendiri), check-in hotel
15.00 – Keraton & Taman Sari
19.00 – Malioboro & Tugu Yogyakarta
Hari 2:
08.00 – Sarapan
09.00 – Jeep Merapi lava tour
12.30 – Makan siang (biaya sendiri)
14.00 – Puncak Telomoyo
17.00 – Kembali hotel, istirahat
Hari 3:
07.00 – Sarapan
08.30 – Goa Pindul body rafting
12.00 – Makan siang (biaya sendiri)
14.00 – Pantai Timang, senja di pesisir selatan
18.30 – Kembali hotel
Hari 4:
07.00 – Sarapan, check-out
08.30 – Candi Prambanan
11.30 – Belanja oleh-oleh
13.00 – Antar ke stasiun / bandara. Selesai.",
  'includes' => $inc4 . "
Body rafting Goa Pindul", 'excludes' => $excOrang . "
Gondola Pantai Timang
Makan siang & malam
Tiket kereta / pesawat", 'notes' => $note4],

 ['cat' => 'h4', 'title' => 'Paket Wisata Jogja 4 Hari 3 Malam – Jogja, Dieng & Solo', 'slug' => 'paket-wisata-jogja-4-hari-jogja-dieng-solo', 'duration' => '4 Hari 3 Malam', 'type' => 'per_orang', 'price' => 1450000, 'tiers' => "2 orang: Rp1.780.000 / orang
3–4 orang: Rp1.620.000 / orang
5–8 orang: Rp1.530.000 / orang
9–14 orang: Rp1.450.000 / orang", 'highlights' => 'Borobudur, Dieng, Sikunir, Keraton Surakarta, Candi Cetho', 'image' => 'dieng.jpg', 'featured' => 0,
  'excerpt' => 'Jelajahi dua kota sejarah dan dataran tinggi Dieng dalam satu perjalanan 4 hari.',
  'itinerary' => "Hari 1:
08.00 – Antar-jemput
09.30 – Candi Borobudur
13.00 – Makan siang (biaya sendiri), menuju Dieng
16.00 – Telaga Warna & Kawah Sikidang
19.00 – Check-in penginapan Dieng, makan malam (biaya sendiri)
Hari 2:
05.00 – Sunrise Bukit Sikunir
09.00 – Sarapan, check-out
10.30 – Candi Arjuna & Batu Pandang Ratapan Angin
13.00 – Makan siang (biaya sendiri), kembali ke Jogja
17.00 – Check-in hotel, Malioboro
Hari 3:
07.00 – Sarapan
08.30 – Menuju Solo, Keraton Surakarta & Pasar Gede
12.00 – Makan siang (biaya sendiri), nasi liwet & sate kere
14.30 – Candi Cetho / Sukuh
18.00 – Kembali Yogyakarta, istirahat
Hari 4:
07.00 – Sarapan, check-out
08.30 – Candi Prambanan
11.30 – Belanja oleh-oleh
13.00 – Antar stasiun / bandara. Selesai.",
  'includes' => $inc4, 'excludes' => $excOrang . "
Makan siang & malam
Tiket kereta / pesawat", 'notes' => $note4],

 ['cat' => 'h4', 'title' => 'Paket Wisata Jogja 4 Hari 3 Malam – Full Adventure', 'slug' => 'paket-wisata-jogja-4-hari-full-adventure', 'duration' => '4 Hari 3 Malam', 'type' => 'per_orang', 'price' => 1590000, 'tiers' => "2 orang: Rp1.980.000 / orang
3–4 orang: Rp1.800.000 / orang
5–8 orang: Rp1.700.000 / orang
9–14 orang: Rp1.590.000 / orang", 'highlights' => 'Jeep Merapi, Timang, Pindul, Parangtritis, Jomblang', 'image' => 'jomblang.jpg', 'featured' => 0,
  'excerpt' => 'Untuk pemburu adrenalin: lava tour, body rafting, gondola Timang, dan jurang Jomblang.',
  'itinerary' => "Hari 1:
08.00 – Antar-jemput
09.30 – Jeep Merapi lava tour
12.30 – Makan siang (biaya sendiri)
14.00 – Kalibiru, spot foto di atas pohon
17.00 – Check-in hotel
Hari 2:
07.00 – Sarapan
08.00 – Menuju Gunungkidul, Goa Jomblang (tiket & slot terbatas)
13.00 – Makan siang (biaya sendiri)
15.00 – Goa Pindul body rafting
18.00 – Kembali hotel
Hari 3:
07.00 – Sarapan
08.30 – Pantai Timang, gondola & trekking
13.00 – Makan siang (biaya sendiri)
15.00 – Pantai Sepanjang / Drini
18.30 – Kembali hotel
Hari 4:
07.00 – Sarapan, check-out
09.00 – Gumuk Pasir & Pantai Parangtritis
13.00 – Makan siang (biaya sendiri), antar stasiun / bandara. Selesai.",
  'includes' => $inc4 . "
Body rafting Goa Pindul
Tiket Goa Jomblang (paket 2 orang / slot)
Tiket gondola Pantai Timang", 'excludes' => $excOrang . "
Makan siang & malam
Tiket kereta / pesawat", 'notes' => $note4 . "
Slot Goa Jomblang terbatas, booking minimal 7 hari sebelumnya"],
]);

/* ---------------- GATHERING ---------------- */
$incG = "Bus pariwisata / Hiace AC sesuai jumlah peserta
Sopir & koordinator perjalanan
Tiket masuk & sewa venue sesuai rute
Konsumsi: makan siang, snack, & air mineral
Instruktur / game master & peralatan games
Dokumentasi foto kelompok
Asuransi perjalanan
Sound system portable untuk acara";
$excG = "Makan malam (kecuali disebutkan)
Tiket pesawat / kereta
Penginapan (kecuali disebutkan)
Keperluan pribadi
Tip sopir & instruktur (sukarela)";
$noteG = "Minimal 20 peserta per rombongan
Harga per orang, turun bila peserta lebih banyak
Rundown bisa disesuaikan dengan tema acara
Konfirmasi jumlah peserta akhir maksimal 7 hari sebelum acara";

$packages = array_merge($packages, [
 ['cat' => 'gt', 'title' => 'Paket Gathering Jogja 1 Hari – Outbound & Fun Games Pantai', 'slug' => 'paket-gathering-jogja-1-hari-outbound-fun-games-pantai', 'duration' => '12 Jam', 'type' => 'per_orang', 'price' => 325000, 'tiers' => "20–29 orang: Rp385.000 / orang
30–49 orang: Rp350.000 / orang
50–99 orang: Rp325.000 / orang
> 100 orang: hubungi admin", 'highlights' => 'Outbound team building, Fun games Pantai Sepanjang, Makan siang bersama, Foto kelompok', 'image' => 'sepanjang.jpg', 'featured' => 1,
  'excerpt' => 'Satu hari penuh tawa untuk komunitas, alumni, dan keluarga besar: outbound pagi, fun games di pantai, makan bersama.',
  'itinerary' => "07.00 – Kumpul & berangkat dari titik yang disepakati
08.30 – Outbound team building: ice breaking, games kerja sama, estafet air
11.30 – Makan siang bersama
13.00 – Menuju Pantai Sepanjang, fun games pantai: tarik tambang, voli pantai
16.30 – Foto kelompok & penutupan
17.00 – Pulang ke Yogyakarta. Selesai.",
  'includes' => $incG, 'excludes' => $excG, 'notes' => $noteG],

 ['cat' => 'gt', 'title' => 'Paket Gathering Jogja 2 Hari 1 Malam – Pinus Pengger & Malam Keakraban', 'slug' => 'paket-gathering-jogja-2-hari-1-malam-pinus-pengger-malam-keakraban', 'duration' => '2 Hari 1 Malam', 'type' => 'per_orang', 'price' => 575000, 'from' => 0, 'tiers' => "20–29 orang: Rp650.000 / orang
30–49 orang: Rp610.000 / orang
50–99 orang: Rp575.000 / orang
> 100 orang: hubungi admin", 'highlights' => 'Outbound Hutan Pinus Pengger, Umbul Ponggok, BBQ malam, Api unggun, Menginap villa / homestay', 'image' => 'pengger.jpg', 'featured' => 0,
  'excerpt' => 'Dua hari keakraban di bawah pinus: outbound pagi, bermain air di Umbul Ponggok, BBQ dan api unggun di malam hari.',
  'itinerary' => "Hari 1:
07.00 – Kumpul, berangkat ke Yogyakarta
09.30 – Outbound di Hutan Pinus Pengger: games kelompok & spot foto
12.00 – Makan siang
14.00 – Umbul Ponggok, bermain air & games air
17.30 – Check-in villa / homestay
19.00 – BBQ dinner, malam keakraban & api unggun
Hari 2:
07.30 – Sarapan & senam bersama
09.00 – Games penutup & penganugerahan
11.30 – Makan siang, check-out
13.00 – Pulang. Selesai.",
  'includes' => $incG . "
Menginap villa / homestay 1 malam (1 kamar / 4 orang)
BBQ dinner & api unggun
Sarapan hari kedua", 'excludes' => "Tiket pesawat / kereta
Keperluan pribadi
Tip sopir & instruktur (sukarela)", 'notes' => $noteG],

 ['cat' => 'gc', 'title' => 'Paket Gathering Perusahaan 1 Hari – Team Building & Gala Dinner', 'slug' => 'paket-gathering-perusahaan-1-hari-team-building-gala-dinner', 'duration' => '14 Jam', 'type' => 'per_orang', 'price' => 450000, 'from' => 0, 'tiers' => "20–29 orang: Rp525.000 / orang
30–49 orang: Rp485.000 / orang
50–99 orang: Rp450.000 / orang
> 100 orang: hubungi admin", 'highlights' => 'Team building karyawan, Outbound & games, Ballroom gala dinner, MC & sound system', 'image' => 'cat-gc.jpg', 'featured' => 1,
  'excerpt' => 'Company outing satu hari: outbound team building karyawan di pagi hari, dilanjutkan gala dinner dan apresiasi di ballroom hotel.',
  'itinerary' => "07.00 – Pickup karyawan di kantor / hotel
08.30 – Outbound team building: games komunikasi, kepemimpinan, kerja sama
11.30 – Makan siang bersama
13.30 – City tour singkat: Malioboro & Tugu Yogyakarta (opsional)
15.30 – Istirahat & persiapan di hotel
17.00 – Gala dinner di ballroom: sambutan, apresiasi karyawan, hiburan
21.00 – Selesai, antar ke kantor / hotel.",
  'includes' => $incG . "
Sewa ballroom hotel & sound system
MC professional
Gala dinner & konsumsi selama acara", 'excludes' => "Tiket pesawat / kereta
Penginapan
Keperluan pribadi
Tip sopir, MC & instruktur (sukarela)", 'notes' => $noteG . "
Rundown gala dinner dikirimkan minimal 7 hari sebelumnya"],

 ['cat' => 'gc', 'title' => 'Paket Gathering Perusahaan 2 Hari 1 Malam – Meeting, Outbound & Outing Pantai', 'slug' => 'paket-gathering-perusahaan-2-hari-1-malam-meeting-outbound-outing-pantai', 'duration' => '2 Hari 1 Malam', 'type' => 'per_orang', 'price' => 785000, 'from' => 0, 'tiers' => "20–29 orang: Rp950.000 / orang
30–49 orang: Rp850.000 / orang
50–99 orang: Rp785.000 / orang
> 100 orang: hubungi admin", 'highlights' => 'Meeting di ballroom, Outbound team building, Outing Pantai Drini, Gala dinner, Menginap hotel', 'image' => 'drini.jpg', 'featured' => 0,
  'excerpt' => 'Dua hari untuk perusahaan: meeting dan team building hari pertama, lalu outing ke pantai dan gala dinner sebelum pulang.',
  'itinerary' => "Hari 1:
07.00 – Pickup karyawan, menuju hotel Yogyakarta
09.00 – Meeting / seminar di ballroom hotel
12.00 – Makan siang
14.00 – Outbound team building di area hotel
17.00 – Istirahat, check-in hotel
19.00 – Gala dinner & apresiasi karyawan
Hari 2:
07.30 – Sarapan, check-out
09.00 – Outing Pantai Drini & Pantai Sepanjang, games pantai
13.00 – Makan siang
15.00 – Pulang, antar ke stasiun / bandara. Selesai.",
  'includes' => $incG . "
Sewa ballroom hotel, sound system & proyektor
MC professional
Menginap hotel 1 malam (1 kamar / 2 orang)
Gala dinner & sarapan", 'excludes' => "Tiket pesawat / kereta
Keperluan pribadi
Tip sopir, MC & instruktur (sukarela)", 'notes' => $noteG . "
Rundown gala dinner dikirimkan minimal 7 hari sebelumnya"],
]);

/* ---------------- OUTBOUND ---------------- */
$incOB = "Bus / Hiace antar-jemput dalam kota Yogyakarta
Tiket masuk & sewa area outbound
Instruktur outbound & game master
Peralatan games (ball, tali, drum, pelampung)
Makan siang, snack, & air mineral
Dokumentasi foto kelompok
Peralatan P3K & asuransi peserta";
$excOB = "Makan malam
Tiket pesawat / kereta
Penginapan
Keperluan pribadi
Tip instruktur & sopir (sukarela)";
$noteOB = "Minimal 15 peserta per rombongan
Harga per orang, turun bila peserta lebih banyak
Rundown games bisa disesuaikan dengan tujuan acara
Peserta sebaiknya memakai pakaian olahraga & sandal gunung";

$packages = array_merge($packages, [
 ['cat' => 'ob', 'title' => 'Paket Outbound Jogja 1 Hari – Team Building & Fun Games', 'slug' => 'paket-outbound-jogja-1-hari-team-building-fun-games', 'duration' => '10 Jam', 'type' => 'per_orang', 'price' => 185000, 'from' => 0, 'tiers' => "15–29 orang: Rp225.000 / orang
30–49 orang: Rp200.000 / orang
50–99 orang: Rp185.000 / orang
> 100 orang: hubungi admin", 'highlights' => 'Ice breaking, Games kerja sama, Estafet air, Flying fox ringan, Makan siang bersama', 'image' => 'outbound-1.jpg', 'featured' => 1,
  'excerpt' => 'Satu hari outbound ringan untuk melatih kerja sama dan komunikasi: ice breaking, games kelompok, estafet air, dan flying fox.',
  'itinerary' => "07.30 – Kumpul & antar-jemput dalam kota Jogja
08.30 – Tiba di area outbound, pembagian kelompok & ice breaking
09.30 – Games kerja sama: human knot, pipa bola, menara sedotan
11.00 – Estafet air & games air (bawa baju ganti)
12.00 – Makan siang bersama
13.30 – Flying fox & flying spider (opsional)
15.00 – Games penutup, refleksi & penganugerahan kelompok terbaik
16.00 – Foto kelompok, pulang ke Yogyakarta. Selesai.",
  'includes' => $incOB, 'excludes' => $excOB, 'notes' => $noteOB],

 ['cat' => 'ob', 'title' => 'Paket Outbound Jogja 2 Hari 1 Malam – Outbound & Malam Keakraban', 'slug' => 'paket-outbound-jogja-2-hari-1-malam-outbound-malam-keakraban', 'duration' => '2 Hari 1 Malam', 'type' => 'per_orang', 'price' => 465000, 'from' => 0, 'tiers' => "15–29 orang: Rp560.000 / orang
30–49 orang: Rp500.000 / orang
50–99 orang: Rp465.000 / orang
> 100 orang: hubungi admin", 'highlights' => 'Outbound team building, Fun games, BBQ dinner, Api unggun, Menginap villa / homestay', 'image' => 'outbound-2.jpg', 'featured' => 0,
  'excerpt' => 'Dua hari outbound yang lebih dalam: games team building siang hari, BBQ dan api unggun malam hari, ditutup games refleksi pagi berikutnya.',
  'itinerary' => "Hari 1:
07.30 – Kumpul & berangkat menuju lokasi outbound
09.00 – Pembagian kelompok, ice breaking
09.30 – Team building: games komunikasi, kepemimpinan, kepercayaan
12.00 – Makan siang
14.00 – Fun games & challenge kelompok
16.30 – Check-in villa / homestay, istirahat
19.00 – BBQ dinner, api unggun & malam keakraban
Hari 2:
07.30 – Sarapan & senam pagi
09.00 – Games penutup, refleksi & penganugerahan
11.30 – Makan siang, check-out
13.00 – Pulang ke Yogyakarta. Selesai.",
  'includes' => $incOB . "
Menginap villa / homestay 1 malam (1 kamar / 4 orang)
BBQ dinner, api unggun & sarapan hari kedua", 'excludes' => $excOB, 'notes' => $noteOB],
]);

/* ---------------- RENTAL MOBIL ---------------- */
$incRental = "Mobil dengan AC & kondisi terawat
Sopir berpengalaman + BBM
Parkir & tol selama pemakaian
Air mineral untuk penumpang
Antar-jemput dalam kota Yogyakarta
Asuransi penumpang";
$excRental = "Tiket masuk objek wisata
Makan & minum
Tip sopir (sukarela)
Surcharge luar kota / tanggal merah";
$noteRental = "Harga berlaku untuk 12 jam pemakaian dalam kota Yogyakarta
Tujuan luar kota (Dieng, Solo, Semarang) surcharge sesuai jarak
Surcharge Rp150.000 untuk tanggal merah & libur nasional
Lepas kunci tersedia untuk armada tertentu, syarat & ketentuan berlaku";

$packages = array_merge($packages, [
 ['cat' => 'rm', 'title' => 'Sewa Avanza Jogja', 'slug' => 'sewa-avanza-jogja', 'duration' => '12 Jam', 'type' => 'per_hari', 'price' => 500000, 'from' => 0, 'tiers' => "Dengan sopir (12 jam): Rp500.000 / hari
Lepas kunci (24 jam): Rp450.000 / hari
Luar kota / all-in: Rp750.000 / hari", 'highlights' => 'Toyota Avanza, 5–7 penumpang, AC, sopir + BBM', 'image' => 'car-avanza.jpg', 'featured' => 1,
  'excerpt' => 'MPV paling ekonomis untuk keluarga kecil: nyaman di kota, irit BBM, dan sopir sudah termasuk.',
  'itinerary' => "Layanan sewa:
Durasi 12 jam, mulai maksimal 06.00 dan selesai maksimal 22.00
Kapasitas 5–7 penumpang dengan bagasi
Area antar-jemput: seluruh kota Yogyakarta & sekitarnya (radius 15 km)
Tujuan luar kota tersedia dengan surcharge
Antar-jemput bandara / stasiun tersedia", 'includes' => $incRental, 'excludes' => $excRental, 'notes' => $noteRental],

 ['cat' => 'rm', 'title' => 'Sewa Innova Jogja', 'slug' => 'sewa-innova-jogja', 'duration' => '12 Jam', 'type' => 'per_hari', 'price' => 700000, 'from' => 0, 'tiers' => "Innova Reborn (12 jam): Rp700.000 / hari
Innova Zenix (12 jam): Rp850.000 / hari
Luar kota / all-in: Rp1.000.000 / hari", 'highlights' => 'Toyota Innova Reborn / Zenix, 6–7 penumpang, AC, sopir + BBM', 'image' => 'car-innova.jpg', 'featured' => 1,
  'excerpt' => 'MPV lega dengan suspensi nyaman, pilihan terbaik untuk perjalanan jauh dan rombongan 6–7 orang.',
  'itinerary' => "Layanan sewa:
Durasi 12 jam, mulai maksimal 06.00 dan selesai maksimal 22.00
Kapasitas 6–7 penumpang dengan bagasi besar
Area antar-jemput: seluruh kota Yogyakarta & sekitarnya (radius 15 km)
Cocok untuk rute luar kota: Dieng, Solo, Semarang
Antar-jemput bandara / stasiun tersedia", 'includes' => $incRental, 'excludes' => $excRental, 'notes' => $noteRental],

 ['cat' => 'rm', 'title' => 'Sewa HiAce Jogja', 'slug' => 'sewa-hiace-jogja', 'duration' => '12 Jam', 'type' => 'per_hari', 'price' => 1300000, 'from' => 0, 'tiers' => "HiAce Premio (12 jam): Rp1.300.000 / hari
HiAce Commuter (12 jam): Rp1.150.000 / hari
Luar kota / all-in: Rp1.800.000 / hari", 'highlights' => 'Toyota HiAce, 14 penumpang, AC, sopir + BBM', 'image' => 'car-hiace.jpg', 'featured' => 0,
  'excerpt' => 'Microbus 14 kursi untuk rombongan keluarga besar atau komunitas, dengan kabin lega dan bagasi luas.',
  'itinerary' => "Layanan sewa:
Durasi 12 jam, mulai maksimal 06.00 dan selesai maksimal 22.00
Kapasitas 14 penumpang dengan bagasi besar
Area antar-jemput: seluruh kota Yogyakarta & sekitarnya (radius 15 km)
Tersedia untuk rute luar kota dengan surcharge
Antar-jemput bandara / stasiun tersedia", 'includes' => $incRental, 'excludes' => $excRental, 'notes' => $noteRental],

 ['cat' => 'rm', 'title' => 'Sewa Elf Jogja', 'slug' => 'sewa-elf-jogja', 'duration' => '12 Jam', 'type' => 'per_hari', 'price' => 1500000, 'from' => 0, 'tiers' => "Elf short trip 16 kursi (12 jam): Rp1.500.000 / hari
Elf long trip 20 kursi (12 jam): Rp1.800.000 / hari
Luar kota / all-in: Rp2.400.000 / hari", 'highlights' => 'Isuzu Elf, 16–20 penumpang, AC, sopir + BBM', 'image' => 'car-elf.jpg', 'featured' => 0,
  'excerpt' => 'Microbus 16–20 kursi untuk rombongan menengah, pilihan hemat untuk gathering dan studi tour.',
  'itinerary' => "Layanan sewa:
Durasi 12 jam, mulai maksimal 06.00 dan selesai maksimal 22.00
Kapasitas 16–20 penumpang dengan bagasi luas
Area antar-jemput: seluruh kota Yogyakarta & sekitarnya (radius 15 km)
Tersedia untuk rute luar kota dengan surcharge
Antar-jemput bandara / stasiun tersedia", 'includes' => $incRental, 'excludes' => $excRental, 'notes' => $noteRental],

 ['cat' => 'rm', 'title' => 'Sewa Alphard Jogja', 'slug' => 'sewa-alphard-jogja', 'duration' => '12 Jam', 'type' => 'per_hari', 'price' => 2500000, 'from' => 0, 'tiers' => "Alphard G (12 jam): Rp2.500.000 / hari
Alphard X (12 jam): Rp3.000.000 / hari
Luar kota / all-in: Rp3.500.000 / hari", 'highlights' => 'Toyota Alphard, 6 penumpang, VIP, sopir + BBM', 'image' => 'car-alphard.jpg', 'featured' => 0,
  'excerpt' => 'MPV premium untuk tamu VIP, pengantin, atau keluarga yang mengutamakan kenyamanan.',
  'itinerary' => "Layanan sewa:
Durasi 12 jam, mulai maksimal 06.00 dan selesai maksimal 22.00
Kapasitas 6 penumpang dengan kabin premium
Area antar-jemput: seluruh kota Yogyakarta & sekitarnya (radius 15 km)
Sopir khusus dengan seragam
Tersedia untuk wedding, airport transfer, dan tamu perusahaan", 'includes' => $incRental, 'excludes' => $excRental, 'notes' => $noteRental],

 ['cat' => 'rm', 'title' => 'Sewa Bus Pariwisata Jogja', 'slug' => 'sewa-bus-pariwisata-jogja', 'duration' => '12 Jam', 'type' => 'per_hari', 'price' => 3500000, 'from' => 0, 'tiers' => "Bus 31 kursi (12 jam): Rp3.500.000 / hari
Bus 45–59 kursi (12 jam): Rp4.500.000 / hari
Luar kota / all-in: hubungi admin", 'highlights' => 'Bus pariwisata AC, 31–59 penumpang, sopir + BBM, kru', 'image' => 'car-bus.jpg', 'featured' => 0,
  'excerpt' => 'Bus pariwisata besar untuk rombongan tour, gathering perusahaan, dan studi tour dengan kru lengkap.',
  'itinerary' => "Layanan sewa:
Durasi 12 jam, mulai maksimal 06.00 dan selesai maksimal 22.00
Kapasitas 31, 45, atau 59 kursi dengan AC dingin
Area antar-jemput: seluruh kota Yogyakarta & sekitarnya (radius 15 km)
Sopir profesional dan kru kapal
Tersedia untuk rute luar kota dan antar provinsi", 'includes' => $incRental . "
Kru kapal (kondektur)", 'excludes' => $excRental, 'notes' => $noteRental],
]);

/* ---------------- HONEYMOON ---------------- */
$tH = "Per pasangan (2 orang):
Weekday: lihat harga
Weekend / tanggal merah: tambah Rp150.000 per malam";
$incH = " Antar-jemput bandara / stasiun selama paket
Mobil + sopir + BBM selama perjalanan
Menginap hotel / villa sesuai paket (1 kamar)
Dekorasi kamar bunga & hand bouquet
Sarapan untuk 2 orang
Dinner romantis 1 malam (keramaik dinner / private dinner sesuai paket)
Sesi foto pre-wedding / couple (10 edit foto)
Tiket masuk destinasi sesuai rute
Snack & air mineral";

$packages = array_merge($packages, [
 ['cat' => 'hm', 'title' => 'Honeymoon Jogja 2 Hari 1 Malam – Romantis Borobudur Sunrise', 'slug' => 'honeymoon-jogja-2-hari-1-malam-borobudur-sunrise', 'duration' => '2 Hari 1 Malam', 'type' => 'per_pasangan', 'price' => 1850000, 'tiers' => "Weekday (Senin–Kamis): Rp1.850.000 / pasangan
Weekend (Jumat–Minggu): Rp1.990.000 / pasangan
Tanggal merah: Rp2.150.000 / pasangan", 'highlights' => 'Sunrise di Setumbu, Borobudur, Dekorasi kamar, Dinner romantis', 'image' => 'setumbu.jpg', 'featured' => 1,
  'excerpt' => 'Bulan madu singkat tapi berkesan: sunrise berdua di Setumbu dan malam romantis di hotel.',
  'itinerary' => "Hari 1:
10.00 – Antar-jemput bandara / stasiun
11.30 – Check-in hotel, kamar sudah berisi dekorasi bunga
14.00 – Sesi foto couple di Taman Satya / Hotel
16.30 – Tea time berdua
19.00 – Dinner romantis private di hotel
Hari 2:
03.30 – Berangkat ke Puncak Setumbu
05.30 – Sunrise berdua di Setumbu
07.00 – Candi Borobudur
10.00 – Sarapan, check-out, antar bandara / stasiun. Selesai.",
  'includes' => "Antar-jemput bandara / stasiun
Transportasi + sopir + BBM
1 malam hotel bintang 3 (1 kamar, dekorasi bunga & hand bouquet)
Sarapan untuk 2 orang
Dinner romantis 1 malam
10 foto couple hasil edit
Tiket masuk sesuai rute", 'excludes' => "Tiket pesawat / kereta
Makan di luar program
Keperluan pribadi", 'notes' => "Private, hanya berdua
Pilih tanggal merah menyesuaikan harga
Boleh request tambahan dekorasi / cake (biaya tambahan)"],

 ['cat' => 'hm', 'title' => 'Honeymoon Jogja 3 Hari 2 Malam – Private Pool & Sunset', 'slug' => 'honeymoon-jogja-3-hari-2-malam-private-pool', 'duration' => '3 Hari 2 Malam', 'type' => 'per_pasangan', 'price' => 2950000, 'tiers' => "Weekday: Rp2.950.000 / pasangan
Weekend: Rp3.250.000 / pasangan
Tanggal merah: Rp3.500.000 / pasangan", 'highlights' => 'Villa private pool, Sunset Candi Ijo, Foto couple, Dinner romantis', 'image' => 'candi-ijo.jpg', 'featured' => 0,
  'excerpt' => 'Dua malam di villa ber-private pool, sore berkeliling candi, dan sesi foto pre-wedding.',
  'itinerary' => "Hari 1:
10.00 – Antar-jemput bandara / stasiun, check-in villa
13.00 – Makan siang (biaya sendiri)
15.00 – Sesi foto couple di Tebing Breksi
17.00 – Sunset di Candi Ijo
19.00 – Dinner romantis
Hari 2:
08.00 – Sarapan di villa
10.00 – Rileks di private pool (acara bebas)
15.00 – Spa / couples massage (opsional)
19.00 – Acara bebas
Hari 3:
05.30 – Sunrise di Puncak Setumbu
07.30 – Candi Borobudur
10.00 – Kembali villa, check-out
12.00 – Antar bandara / stasiun. Selesai.",
  'includes' => "Antar-jemput bandara / stasiun
Transportasi + sopir + BBM
2 malam villa private pool (1 kamar, dekorasi bunga)
Sarapan & dinner romantis 1 malam
15 foto couple hasil edit
Tiket masuk sesuai rute", 'excludes' => "Tiket pesawat / kereta
Spa & makan di luar program
Keperluan pribadi", 'notes' => "Private, hanya berdua
Tersedia upgrade villa / hotel bintang 4–5
Hubungi admin untuk request surprise (cake, bunga)"],

 ['cat' => 'hm', 'title' => 'Honeymoon Jogja 2 Hari 1 Malam – Beach Romantic', 'slug' => 'honeymoon-jogja-2-hari-1-malam-beach-romantic', 'duration' => '2 Hari 1 Malam', 'type' => 'per_pasangan', 'price' => 1700000, 'price_fix' => 1, 'tiers' => "Weekday: Rp1.700.000 / pasangan
Weekend: Rp1.850.000 / pasangan
Tanggal merah: Rp2.000.000 / pasangan", 'highlights' => 'Pantai Drini, Sunset Parangtritis, Dekorasi kamar, Dinner', 'image' => 'drini.jpg', 'featured' => 0,
  'excerpt' => 'Bulan madu penuh warna senja di pesisir selatan Jogja dengan menginap dekat pantai.',
  'itinerary' => "Hari 1:
10.00 – Antar-jemput, check-in resort dekat pantai / hotel
14.00 – Sesi foto couple di Pantai Drini
17.00 – Sunset di Pantai Parangtritis
19.00 – Dinner romantis seafood
Hari 2:
07.00 – Sarapan, acara bebas
10.00 – Gumuk Pasir Parangkusumo
12.00 – Check-out, antar bandara / stasiun. Selesai.",
  'includes' => "Antar-jemput bandara / stasiun
Transportasi + sopir + BBM
1 malam hotel / resort (1 kamar, dekorasi bunga)
Sarapan untuk 2 orang
Dinner romantis 1 malam
10 foto couple hasil edit
Tiket masuk sesuai rute", 'excludes' => "Tiket pesawat / kereta
Makan di luar program
Keperluan pribadi", 'notes' => "Private, hanya berdua
Sunset tergantung cuaca"],

 ['cat' => 'hm', 'title' => 'Honeymoon Jogja 4 Hari 3 Malam – Romantic Journey', 'slug' => 'honeymoon-jogja-4-hari-3-malam-romantic-journey', 'duration' => '4 Hari 3 Malam', 'type' => 'per_pasangan', 'price' => 3900000, 'tiers' => "Weekday: Rp3.900.000 / pasangan
Weekend: Rp4.250.000 / pasangan
Tanggal merah: Rp4.600.000 / pasangan", 'highlights' => 'Villa private pool, Borobudur, Dieng, Sesi foto, Dinner romantis', 'image' => 'sikunir.jpg', 'featured' => 0,
  'excerpt' => 'Perjalanan romantis 4 hari: villa private pool, sunrise Dieng, candi dunia, dan sesi foto lengkap.',
  'itinerary' => "Hari 1:
10.00 – Antar-jemput, check-in villa
15.00 – Sesi foto couple di Tebing Breksi
19.00 – Dinner romantis
Hari 2:
05.30 – Sunrise di Puncak Setumbu
07.30 – Candi Borobudur
11.00 – Kembali villa, rileks di pool
Hari 3:
04.00 – Berangkat ke Dieng
06.30 – Sunrise Sikunir, Telaga Warna
11.00 – Sarapan, kembali ke Jogja, istirahat
Hari 4:
08.00 – Sarapan, acara bebas sampai check-out
12.00 – Antar bandara / stasiun. Selesai.",
  'includes' => "Antar-jemput bandara / stasiun
Transportasi + sopir + BBM selama 4 hari
3 malam villa private pool (1 kamar, dekorasi bunga)
Sarapan & 2 dinner romantis
25 foto couple hasil edit
Tiket masuk sesuai rute
Couples spa 60 menit", 'excludes' => "Tiket pesawat / kereta
Makan di luar program
Keperluan pribadi", 'notes' => "Private, hanya berdua
Harga di atas berlaku untuk 2 orang (1 pasangan)
Boleh request tambahan dekorasi / cake (biaya tambahan)"],
]);

$ART = sindu_articles(); $PKGART = sindu_pkg_articles();
foreach ($packages as $i => $p) {
    $packages[$i]['art'] = $PKGART[$p['slug']] ?? '';
    $packages[$i]['meta_title'] = $p['title'] . ' – Harga & Rute Lengkap';
    $packages[$i]['meta_desc'] = $p['excerpt'];
}

$OUT = [
 'settings' => [
  'site_name' => 'Sindu Wisata', 'tagline' => 'Biro Perjalanan Wisata Jogja Terpercaya',
  'phone' => '0878-2960-9156', 'whatsapp' => '6287829609156', 'email' => 'halo@sinduwisata.id',
  'address' => 'Jl. Prawirotaman No. 10, Mergangsan, Yogyakarta 55153',
  'instagram' => 'https://instagram.com/sinduwisata', 'facebook' => 'https://facebook.com/sinduwisata', 'tiktok' => 'https://tiktok.com/@sinduwisata',
  'maps_embed' => '<iframe src="https://www.google.com/maps?q=-7.7956,110.3659&z=13&output=embed" width="100%" height="100%" style="border:0" loading="lazy" title="Lokasi Sindu Wisata"></iframe>',
  'meta_desc' => 'Sindu Wisata – biro perjalanan & paket wisata Jogja 1, 2, 3, 4 hari, honeymoon Jogja, city tour, dan rental. Private trip, harga terjangkau, sopir berpengalaman. Paket gathering Jogja & gathering perusahaan untuk rombongan.',
  'about' => 'Sindu Wisata adalah biro perjalanan wisata yang berbasis di Yogyakarta. Sejak 2015 kami membantu ribuan keluarga, pasangan, dan rombongan menjelajahi Jogja dan sekitarnya dengan private trip: rute fleksibel, harga transparan, dan tim lokal yang paham betul medannya.',
  'bank' => 'BCA 1234567890 a.n. Sindu Wisata',
  'color_primary' => '#189bc8', 'color_accent' => '#f5a93b', 'color_dark' => '#13294b',
  'color_footer' => '#13294b', 'color_label' => '#e8552f', 'color_text' => '#1e2a3a',
  'font_heading' => 'Poppins', 'font_body' => 'Inter', 'slider_h_mobile' => '260', 'slider_h_desktop' => '88',
  'logo' => '', 'favicon' => '',
  'meta_title_home' => 'Sindu Wisata – Paket Wisata Jogja 1, 2, 3, 4 Hari, Honeymoon & Gathering',
  'robots_index' => '1', 'analytics' => '', 'site_verification' => '',
 ],
 'categories' => [
  ['key' => 'h1', 'name' => 'Paket Wisata Jogja 1 Hari', 'slug' => 'paket-wisata-1-hari', 'tagline' => 'City tour, sunrise, jeep, pantai – pilih sesuai suasana hati', 'icon' => 'sun', 'image' => 'cat-h1.jpg',
   'description' => 'Paket wisata Jogja satu hari untuk Anda yang waktu liburannya terbatas. Semua paket bersifat private trip: harga per mobil atau per orang dengan tarif makin murah saat jumlah peserta bertambah.',
   'seo_title' => 'Paket Wisata Jogja 1 Hari Terbaik 2026 – Sindu Wisata', 'seo_desc' => '8 pilihan paket wisata Jogja 1 hari: Borobudur sunrise, Jeep Merapi, Parangtritis, Goa Pindul. Private trip, tiket & antar-jemput tersedia.'],
  ['key' => 'h2', 'name' => 'Paket Wisata Jogja 2 Hari', 'slug' => 'paket-wisata-2-hari', 'tagline' => 'Santai, tidak buru-buru, menginap 1 malam', 'icon' => 'moon', 'image' => 'cat-h2.jpg',
   'description' => 'Paket 2 hari 1 malam memberi waktu lebih untuk menikmati Jogja tanpa terburu-buru. Menginap, sarapan, dan transportasi sudah kami atur; Anda tinggal menikmati.',
   'seo_title' => 'Paket Wisata Jogja 2 Hari 1 Malam – Sindu Wisata', 'seo_desc' => 'Paket wisata Jogja 2 hari 1 malam: Borobudur, Merapi, Pantai Timang, Dieng. Sudah termasuk hotel, sopir, tiket.'],
  ['key' => 'h3', 'name' => 'Paket Wisata Jogja 3 Hari', 'slug' => 'paket-wisata-3-hari', 'tagline' => 'Best of Jogja dalam 3 hari 2 malam', 'icon' => 'route', 'image' => 'cat-h3.jpg',
   'description' => 'Tiga hari cukup untuk menjelajahi candi dunia, gunung, pantai, dan kota budaya tanpa perlu berpindah hotel setiap hari.',
   'seo_title' => 'Paket Wisata Jogja 3 Hari 2 Malam – Sindu Wisata', 'seo_desc' => 'Paket wisata Jogja 3 hari 2 malam lengkap dengan hotel, jeep Merapi, Borobudur, Prambanan, Pantai.'],
  ['key' => 'h4', 'name' => 'Paket Wisata Jogja 4 Hari', 'slug' => 'paket-wisata-4-hari', 'tagline' => 'Liburan panjang, semua spot kejar', 'icon' => 'compass', 'image' => 'cat-h4.jpg',
   'description' => 'Empat hari tiga malam untuk liburan panjang: Jogja, Dieng, hingga Solo dalam satu perjalanan nyaman.',
   'seo_title' => 'Paket Wisata Jogja 4 Hari 3 Malam – Sindu Wisata', 'seo_desc' => 'Paket wisata Jogja 4 hari 3 malam: Borobudur, Merapi, Dieng, Solo, Pantai Timang. Private trip all-in.'],
  ['key' => 'gt', 'name' => 'Paket Gathering Jogja', 'slug' => 'paket-gathering-jogja', 'tagline' => 'Outbound, fun games, dan keakraban untuk komunitas & keluarga besar', 'icon' => 'users', 'image' => 'cat-gt.jpg',
   'description' => 'Paket gathering Jogja untuk komunitas, alumni, organisasi, dan keluarga besar: outbound, fun games di pantai, makan bersama, dan malam keakraban. Instruktur, konsumsi, dan transportasi kami urus.',
   'seo_title' => 'Paket Gathering Jogja – Outbound & Family Gathering 2026 | Sindu Wisata', 'seo_desc' => 'Paket gathering Jogja untuk komunitas dan keluarga besar: outbound, fun games pantai, makan bersama. Instruktur, konsumsi & transportasi lengkap.'],
  ['key' => 'gc', 'name' => 'Paket Gathering Perusahaan', 'slug' => 'paket-gathering-perusahaan', 'tagline' => 'Company outing & team building karyawan, satu vendor untuk semua', 'icon' => 'shield', 'image' => 'cat-gc.jpg',
   'description' => 'Paket gathering perusahaan di Jogja untuk company outing, team building, dan year-end party. Meeting di ballroom, outbound karyawan, gala dinner, bus pariwisata, dan asuransi sudah kami tangani.',
   'seo_title' => 'Paket Gathering Perusahaan di Jogja – Company Outing & Team Building | Sindu Wisata', 'seo_desc' => 'Paket gathering perusahaan Jogja: company outing, team building karyawan, meeting ballroom, gala dinner. Proposal resmi untuk perusahaan.'],
  ['key' => 'ob', 'name' => 'Paket Outbound Jogja', 'slug' => 'paket-outbound-jogja', 'tagline' => 'Team building & fun games untuk sekolah, komunitas, dan kantor', 'icon' => 'users', 'image' => 'cat-ob.jpg',
   'description' => 'Paket outbound Jogja dengan instruktur dan peralatan lengkap: ice breaking, games kerja sama, estafet air, flying fox, dan malam keakraban. Untuk pelajar, mahasiswa, komunitas, dan karyawan.',
   'seo_title' => 'Paket Outbound Jogja – Team Building & Fun Games 2026 | Sindu Wisata', 'seo_desc' => 'Paket outbound Jogja 1 dan 2 hari: team building, fun games, flying fox, api unggun. Instruktur, konsumsi & transportasi lengkap.'],
  ['key' => 'rm', 'name' => 'Rental Mobil Jogja', 'slug' => 'rental-mobil-jogja', 'tagline' => 'Sewa mobil + sopir untuk keluarga hingga rombongan besar', 'icon' => 'car', 'image' => 'cat-rm.jpg',
   'description' => 'Rental mobil di Jogja dengan sopir dan BBM: Avanza, Innova, HiAce, Elf, Alphard, hingga bus pariwisata. Semua armada terawat, asuransi penumpang, dan antar-jemput bandara / stasiun.',
   'seo_title' => 'Rental Mobil Jogja – Sewa Avanza, Innova, HiAce, Elf, Alphard & Bus | Sindu Wisata', 'seo_desc' => 'Sewa mobil Jogja murah dengan sopir: Avanza, Innova, HiAce, Elf, Alphard, bus pariwisata. BBM & parkir termasuk, armada terawat.'],
  ['key' => 'hm', 'name' => 'Honeymoon Jogja', 'slug' => 'honeymoon-jogja', 'tagline' => 'Bulan madu romantis, private & berkesan', 'icon' => 'heart', 'image' => 'cat-hm.jpg',
   'description' => 'Paket honeymoon Jogja untuk pasangan baru: villa private pool, dekorasi bunga, dinner romantis, dan sesi foto couple. Semua sudah kami siapkan, Anda tinggal jatuh cinta lagi.',
   'seo_title' => 'Paket Honeymoon Jogja Romantis 2026 – Sindu Wisata', 'seo_desc' => 'Paket honeymoon Jogja 2–4 hari: villa private pool, dinner romantis, foto couple, sunrise Borobudur.'],
 ],
 'packages' => $packages,
 'slides' => [
  ['eyebrow' => 'Selamat datang di Yogyakarta', 'title' => 'Jelajahi Jogja Bersama Sindu Wisata', 'subtitle' => 'Paket wisata 1, 2, 3, 4 hari & honeymoon Jogja. Private trip, harga transparan, sopir lokal berpengalaman.', 'image' => 'slide-1.jpg', 'button_text' => 'Lihat Paket Wisata', 'button_link' => '#paket'],
  ['eyebrow' => 'Candi Dunia', 'title' => 'Sunrise Borobudur & Lava Tour Merapi', 'subtitle' => 'Buru matahari terbit di Puncak Setumbu, lalu tantang trek lava bersama jeep Merapi.', 'image' => 'slide-2.jpg', 'button_text' => 'Paket 1 Hari', 'button_link' => 'paket-wisata-1-hari.html'],
  ['eyebrow' => 'Untuk Berdua', 'title' => 'Honeymoon Romantis di Jogja', 'subtitle' => 'Villa private pool, dinner romantis, dan foto couple berbingkai senja. Tinggal datang, sisanya kami urus.', 'image' => 'slide-3.jpg', 'button_text' => 'Lihat Honeymoon', 'button_link' => 'honeymoon-jogja.html'],
 ],
 'testimonials' => [
  ['name' => 'Rina & Andi', 'city' => 'Jakarta', 'rating' => 5, 'text' => 'Paket honeymoonnya luar biasa. Kamar sudah berdekorasi bunga saat check-in, dinner romantisnya pun sungguh romantis. Terima kasih Sindu Wisata!'],
  ['name' => 'Bagus Prasetyo', 'city' => 'Bandung', 'rating' => 5, 'text' => 'Sopirnya ramah dan paham spot foto. Jeep Merapinya seru banget, anak-anak senang sekali. Recommended.'],
  ['name' => 'Sari Wulandari', 'city' => 'Surabaya', 'rating' => 5, 'text' => 'Paket 3 harinya padat tapi tidak melelahkan. Hotel bersih, itinerary jelas, harga sesuai.'],
  ['name' => 'Keluarga Hartono', 'city' => 'Semarang', 'rating' => 4, 'text' => 'Communicasinya cepat via WhatsApp, antar-jemput tepat waktu. Rute bisa disesuaikan, pelayanan top.'],
  ['name' => 'Maya & Fajar', 'city' => 'Malang', 'rating' => 5, 'text' => 'Sunrise di Setumbu tertutup kabut, tapi pandangannya tetap bagus. Tim Sindu Wisata sigap mengatur ulang jadwal.'],
 ],
 'articles' => [
  ['title' => '7 Destinasi Wajib di Yogyakarta untuk First Timer', 'slug' => 'destinasi-wajib-yogyakarta-first-timer', 'image' => 'art-1.jpg',
   'excerpt' => 'Baru pertama kali ke Jogja? Ini tujuh tempat yang tidak boleh dilewatkan, dari candi dunia sampai pesisir selatan.',
   'body' => "## Candi Borobudur\nCandi Buddha terbesar di dunia ini wajib masuk daftar. Datanglah pagi saat udara masih sejuk dan pelataran belum ramai. Sunrise dari Puncak Setumbu adalah cara paling populer untuk membuka hari.\n\n## Candi Prambanan\nRongga candi Hindu tinggi menjulang, paling indah dikunjungi menjelang senja. Jika beruntung, Anda bisa menonton Sendratari Ramayana di panggung terbuka.\n\n## Candi Keraton Yogyakarta\nKeraton Yogyakarta adalah jantung budaya kota. Naik odong-odong di Alun-alun Utara dan coba tebak banyan beringin dengan mata tertutup.\n\n## Pantai Parangtritis\nPesisir selatan dengan ombak besar dan pasir hitam. Sunset-nya jadi penutup yang sempurna untuk hari yang panjang.\n\n## Jeep Merapi\nNaik jeep menembus trek lava Gunung Merapi, mengunjungi Museum Sisa Hartaku dan Batu Alien. Olahraga yang seru untuk semua umur.\n\n## Goa Pindul\nBody rafting di dalam gua dengan stalaktit dan stalagmit. Airnya tenang, cocok untuk pemula.\n\n## Malioboro\nJalan belanja legendaris. Belanja oleh-oleh, lihat seni jalanan, dan coba angkringan di malam hari.\n\n## Tips\nMusim ramai adalah Juni–Juli dan libur nasional. Book paket wisata minimal dua minggu sebelumnya agar hotel dan jeep tersedia."],
  ['title' => 'Panduan Lengkap Jeep Merapi Lava Tour', 'slug' => 'panduan-jeep-merapi-lava-tour', 'image' => 'art-2.jpg',
   'excerpt' => 'Rute, harga tiket, dan tips naik jeep lava tour Merapi supaya pengalaman Anda maksimal.',
   'body' => "## Apa itu Lava Tour?\nLava tour adalah perjalanan dengan jeep 4x4 menyusuri jalur lava Gunung Merapi yang meleleh saat erupsi 2010. Treknya berupa pasir dan batu vulkanik yang menantang.\n\n## Rute Populer\nRute biasa meliputi Museum Sisa Hartaku, Batu Alien, dan bunker Kaliadem. Rute panjang menambah Puncak Merapi, Kaliurang Park, dan Rocky River.\n\n## Durasi & Harga\nSatu jeep muat 4–6 orang. Durasi 1–2 jam tergantung rute. Harga tiket resmi dibayar di lokasi, namun paket wisata Sindu Wisata biasanya sudah memasukkannya.\n\n## Tips\n- Pakai masker, jalanan berdebu.\n- Bawa kacamata hitam dan jaket tipis.\n- Kunci gadget Anda, medan cukup bergolak.\n- Datang pagi atau sore untuk cahaya terbaik."],
  ['title' => 'Paket Honeymoon Jogja: Pilihan Terbaik 2026', 'slug' => 'paket-honeymoon-jogja-terbaik', 'image' => 'cat-hm.jpg',
   'excerpt' => 'Dari villa private pool sampai dinner romantis di bawah bintang, inilah paket honeymoon Jogja yang layak dipilih tahun ini.',
   'body' => "## Kenapa Jogja untuk Bulan Madu?\nYogyakarta punya semua: pantai, gunung, candi, dan kuliner. Harga akomodasinya juga jauh lebih ramah dibanding Bali, tapi keromantisannya tidak kalah.\n\n## Villa Private Pool\nBeberapa villa di Prawirotaman dan area Borobudur menawarkan private pool dengan harga mulai Rp800 ribu per malam. Paket honeymoon Sindu Wisata sudah termasuk villa, dekorasi bunga, dan hand bouquet.\n\n## Momen Romantis yang Bisa Dibuat\nSunrise berdua di Puncak Setumbu, sunset di Candi Ijo, dan dinner romantis. Semua bisa Anda request ke kami.\n\n## Kapan Waktu Terbaik?\nApril–Oktober adalah musim kemarau, langit paling cerah. Book 2–4 minggu sebelumnya untuk tanggal weekend."],
  ['title' => 'Tips Hemat Liburan ke Jogja Saat Musim Ramai', 'slug' => 'tips-hemat-liburan-jogja-musim-ramai', 'image' => 'art-4.jpg',
   'excerpt' => 'Libur panjang tidak harus mahal. Ikuti tips ini untuk tetap hemat saat hotel dan tiket sedang ramai.',
   'body' => "## Pesan Lebih Awal\nHotel dan jeep di Jogja cepat penuh saat libur nasional. Pesan minimal 3 minggu sebelumnya untuk harga terbaik.\n\n## Datang di Hari Kerja\nSenin–Kamis harga hotel bisa Rp100–200 ribu lebih murah, dan objek wisata jauh lebih sepi.\n\n## Pakai Paket Wisata\nPaket wisata biasanya lebih murah daripada menyusun sendiri karena tiket, transportasi, dan hotel sudah dibundel. Paket grup semakin murah per orangnya.\n\n## Makan seperti Lokal\nAngkringan, gudeg, dan sate klathak harganya sangat terjangkau. Tidak perlu makan di restoran mahal setiap waktu."],
 ],
 ];
foreach ($OUT['categories'] as $i => $c) if (isset($ART[$c['key']])) $OUT['categories'][$i]['article'] = $ART[$c['key']];
return $OUT;
}
/** FAQ default untuk beranda (diisi installer saat tabel faqs masih kosong; editable di admin > FAQ). */
function sindu_seed_faqs(): array {
  return [
   ['q' => 'Apa saja isi Paket Wisata Jogja 1 hari?',
    'a' => "Paket 1 hari mencakup city tour Keraton, Taman Sari, dan Malioboro (12 jam, mulai Rp550.000/mobil) atau Borobudur Sunrise via Puncak Setumbu + Jeep Merapi (14 jam, mulai Rp350.000/orang). Semua paket private trip dan sudah termasuk mobil, sopir, dan BBM. Tiket masuk objek wisata bisa disertakan sesuai permintaan."],
   ['q' => 'Berapa harga Paket Wisata Jogja 2 hari 1 malam?',
    'a' => "Paket 2 hari 1 malam mulai sekitar Rp750.000 per orang untuk rombongan, sudah termasuk hotel, transportasi, sopir, dan rute per hari. Semakin banyak peserta, harga per orang semakin murah. Rute favorit: Borobudur – Merapi – Pantai Timang, atau Dieng – city tour."],
   ['q' => 'Apakah Paket Wisata Jogja 3 hari cocok untuk keluarga dengan anak?',
    'a' => "Sangat cocok. Rute 3 hari 2 malam dibuat santai: maksimal 2–3 destinasi per hari, hotel pusat kota atau dekat destinasi, dan waktu istirahat cukup. Pilihan ringan untuk anak: Malioboro, Taman Sari, kebun binatang Gembira Loka, pantai berpasir halus, serta jeep Merapi rute pendek."],
   ['q' => 'Apa perbedaan Paket Wisata Jogja 4 hari dan 5 hari?',
    'a' => "Paket 4 hari 3 malam menggabungkan Jogja + Dieng atau Solo. Paket 5 hari 4 malam menambah destinasi jauh seperti Pantai Timang/Tong Tounge, Jomblang Cave, atau cukup tempo lebih longgar tanpa berpindah hotel terlalu sering. Pilih 5 hari jika ingin liburan tanpa terburu-buru."],
   ['q' => 'Bagaimana itinerary Paket Honeymoon Jogja?',
    'a' => "Paket honeymoon mulai Rp1.850.000 per pasangan: villa private pool, dekorasi bunga dan hand bouquet, sunrise berdua di Puncak Setumbu, sunset di Candi Ijo, serta dinner romantis. Rute bisa di-custom sesuai keinginan, misalnya tambahan foto prewedding di Berbah atau pantai selatan."],
   ['q' => 'Apa saja pilihan Rental Mobil Jogja?',
    'a' => "Ada dua pilihan: lepas kunci mulai Rp300.000/hari (Toyota Avanza 7 kursi, manual) dan pakai sopir mulai Rp450.000/hari (sudah termasuk BBM untuk area Jogja). Armada lain: Xenia, Brio, Innova, Hiace, hingga ELF. Semua mobil terawat dan siap pakai."],
   ['q' => 'Apa isi Paket Gathering Jogja dan Paket Gathering Perusahaan?',
    'a' => "Paket gathering (komunitas/keluarga besar) berisi outbound, fun games di pantai, makan bersama, dan malam keakraban. Paket gathering perusahaan menambahkan meeting ballroom, team building karyawan, gala dinner, bus pariwisata, dokumentasi, dan asuransi. Penawaran (penawaran resmi) dibuat khusus sesuai jumlah peserta."],
   ['q' => 'Bagaimana cara booking paket di Sindu Wisata?',
    'a' => "Pilih paket, klik Book Now lalu isi form booking, atau langsung chat WhatsApp admin. Setelah jadwal disepakati, DP 30% mengunci mobil, hotel, dan tiket; pelunasan pada hari keberangkatan (bisa transfer atau cash)."],
   ['q' => 'Apakah bisa request rute custom?',
    'a' => "Bisa. Semua paket bersifat private trip sehingga rute, jam mulai, dan destinasi dapat disesuaikan. Ceritakan keinginan Anda lewat WhatsApp, tim kami menyusun itinerary dan penawaran harga gratis tanpa komitmen."],
   ['q' => 'Apakah harga sudah termasuk tiket masuk objek wisata?',
    'a' => "Harga paket umumnya mencakup transportasi, sopir, dan BBM; tiket masuk ditampilkan terpisah agar transparan (tidak ada biaya tersembunyi). Jika Anda ingin all-in termasuk tiket, pilih opsi \"termasuk tiket\" saat konsultasi dan kami hitungkan di penawaran."],
  ];
}
