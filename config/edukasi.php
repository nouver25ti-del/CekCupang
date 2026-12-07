<?php

/*
|--------------------------------------------------------------------------
| ISI HALAMAN EDUKASI (/edukasi)
|--------------------------------------------------------------------------
| Semua teks dan video halaman Edukasi diatur di file ini.
| - Mau ganti/tambah VIDEO YouTube: salin ID dari link
|   (youtube.com/watch?v=XXXXXXXXXXX -> yang ditulis cukup XXXXXXXXXXX).
| - Mau pakai file video sendiri: taruh .mp4 di public/videos lalu isi 'file'.
| Setelah mengubah file ini di server, jalankan: php artisan config:clear
*/

return [

    // Angka kunci di bagian atas halaman
    'angka' => [
        ['nilai' => '26–28°C', 'label' => 'Suhu air ideal'],
        ['nilai' => 'pH 6,5–7,5', 'label' => 'Keasaman air'],
        ['nilai' => '≥ 5 liter', 'label' => 'Wadah per ekor'],
        ['nilai' => '2–3 hari', 'label' => 'Ganti sebagian air'],
    ],

    'perawatan' => [
        [
            'judul' => 'Wadah dan air',
            'ringkas' => 'Rumah yang luas dan air yang matang adalah dasar cupang sehat.',
            'isi' => [
                'Pakai wadah minimal 3 liter; 5–10 liter jauh lebih stabil dan lebih jarang berubah kualitas airnya.',
                'Air keran diendapkan 24 jam di wadah terbuka, atau tambahkan penetral klorin (anti-klorin).',
                'Cupang bernapas lewat permukaan, jadi aerator tidak wajib. Tutup sebagian wadah supaya ikan tidak melompat keluar.',
                'Daun ketapang kering membantu menurunkan pH dan membuat air lebih bersih. Rendam dulu sebelum dimasukkan.',
            ],
        ],
        [
            'judul' => 'Ganti air',
            'ringkas' => 'Ganti sebagian saja, jangan menguras total.',
            'isi' => [
                'Wadah kecil (di bawah 5 liter): ganti 25–50% air setiap 2–3 hari.',
                'Wadah besar atau berfilter: ganti sekitar 25–30% air setiap minggu.',
                'Suhu air baru disamakan dengan air lama. Perubahan suhu mendadak membuat cupang stres.',
                'Sedot kotoran dan sisa pakan di dasar saat mengganti air.',
            ],
        ],
        [
            'judul' => 'Pakan',
            'ringkas' => 'Lebih baik kurang daripada berlebihan.',
            'isi' => [
                'Beri makan 2 kali sehari, sejumlah yang habis dalam sekitar 2 menit. Cupang berperut kecil.',
                'Pelet berprotein tinggi sebagai pakan utama. Selingi sesekali dengan jentik, kutu air, atau cacing sutra beku.',
                'Buang sisa pakan yang tidak termakan agar air tidak cepat kotor.',
                'Puasakan 1 hari dalam seminggu untuk menjaga pencernaan.',
            ],
        ],
        [
            'judul' => 'Ikan baru datang',
            'ringkas' => 'Dua puluh menit pertama menentukan.',
            'isi' => [
                'Apungkan kantong tertutup di wadah baru selama 15–20 menit agar suhunya sama.',
                'Tambahkan sedikit air wadah ke dalam kantong, lalu pindahkan ikan dengan serokan. Jangan tuang air kantong ke wadah.',
                'Taruh di tempat tenang dan redup. Beri makan setelah ikan terlihat tenang.',
            ],
        ],
        [
            'judul' => 'Suhu dan cahaya',
            'ringkas' => 'Stabil lebih penting daripada hangat.',
            'isi' => [
                'Suhu 24–30°C masih aman, 26–28°C paling nyaman.',
                'Cahaya matahari pagi sebentar boleh. Hindari terik siang karena wadah kecil cepat panas.',
                'Jauhkan dari kipas angin, AC, dan tempat yang sering berubah suhu.',
            ],
        ],
        [
            'judul' => 'Satu ikan, satu wadah',
            'ringkas' => 'Cupang jantan akan berkelahi.',
            'isi' => [
                'Jangan satukan dua cupang jantan. Jantan dan betina juga hanya disatukan untuk pemijahan.',
                'Dekorasi dipilih yang halus. Tanaman plastik bersirip tajam bisa merobek sirip, terutama pada Halfmoon.',
            ],
        ],
    ],

    // Kunci 'nama' harus sama dengan jenis di App\Models\StokIkan::JENIS
    'jenis' => [
        [
            'nama' => 'Plakat',
            'warna' => 'Merah',
            'tingkat' => 'Mudah',
            'ciri' => 'Sirip dan ekor pendek, badan padat, gerakannya lincah dan agresif.',
            'tips' => 'Paling tahan banting, cocok untuk pemula. Tetap satu ikan per wadah.',
        ],
        [
            'nama' => 'Halfmoon',
            'warna' => 'Biru',
            'tingkat' => 'Sulit',
            'ciri' => 'Ekor mengembang hingga 180° seperti huruf D, siripnya lebar dan indah.',
            'tips' => 'Siripnya mudah robek. Hindari arus kuat dan dekorasi tajam, jaga air selalu bersih.',
        ],
        [
            'nama' => 'Crowntail',
            'warna' => 'Hitam',
            'tingkat' => 'Sedang',
            'ciri' => 'Ujung jari-jari sirip menjorok keluar seperti mahkota atau garpu.',
            'tips' => 'Sirip bergerigi mudah membusuk jika air kotor. Ganti air teratur.',
        ],
        [
            'nama' => 'Giant',
            'warna' => 'Kuning',
            'tingkat' => 'Sedang',
            'ciri' => 'Ukurannya jauh lebih besar dari cupang biasa, bisa melewati 8 cm saat dewasa.',
            'tips' => 'Butuh wadah lebih luas (minimal 10 liter) dan pakan lebih banyak.',
        ],
        [
            'nama' => 'Double Tail',
            'warna' => 'Ungu',
            'tingkat' => 'Sedang',
            'ciri' => 'Ekor bercabang dua, sirip punggung lebar, badan lebih pendek.',
            'tips' => 'Rentan gangguan pencernaan dan gelembung renang jika pakan berlebihan.',
        ],
    ],

    'penyakit' => [
        ['gejala' => 'Bintik putih seperti butiran garam', 'tindakan' => 'Kemungkinan white spot. Pisahkan ikan, ganti sebagian air, naikkan suhu perlahan ke sekitar 29–30°C, dan beri obat white spot sesuai petunjuk kemasan.'],
        ['gejala' => 'Sirip atau ekor geripis dan memendek', 'tindakan' => 'Kemungkinan sirip membusuk akibat air kotor. Ganti air lebih rutin, tambahkan daun ketapang, dan beri garam ikan sesuai petunjuk kemasan.'],
        ['gejala' => 'Ikan lemas, diam di dasar, tidak mau makan', 'tindakan' => 'Cek suhu dan kebersihan air, ganti sebagian air, dan puasakan sehari. Amati beberapa hari.'],
        ['gejala' => 'Berenang miring atau sulit turun', 'tindakan' => 'Sering karena pakan berlebihan atau terlalu banyak udara tertelan. Puasakan 1–2 hari, lalu beri pakan lebih sedikit.'],
        ['gejala' => 'Perut membesar dan sisik mengembang', 'tindakan' => 'Pisahkan ikan dan jaga air tetap bersih. Kondisi ini sering sulit sembuh, tanyakan ke penjual atau peternak.'],
    ],

    /*
    | VIDEO. 'youtube' = ID video. Kalau 'youtube' kosong dan 'file' diisi,
    | video diputar dari public/videos/<file>.
    | Video dipilih dari YouTube; cek berkala karena pemilik video bisa
    | menghapus atau menutup fitur sematnya.
    */
    'video' => [
        ['judul' => 'Cara Merawat Ikan Cupang bagi Pemula: Panduan Lengkap dari Nol', 'topik' => 'Dasar', 'youtube' => 'g8TFkkievbQ', 'file' => null],
        ['judul' => 'Cara Sederhana Merawat Ikan Cupang: Ganti Air dan Memindahkan Ikan', 'topik' => 'Air', 'youtube' => 'OspERFDLvoc', 'file' => null],
        ['judul' => 'Pakan Terbaik untuk Ikan Hias Air Tawar, Termasuk Cupang', 'topik' => 'Pakan', 'youtube' => 'uvL-uuw_1rg', 'file' => null],
        ['judul' => 'Perbedaan Cupang Halfmoon dan Halfmoon Plakat', 'topik' => 'Jenis', 'youtube' => 'sLRFy93WkEw', 'file' => null],
        ['judul' => 'Cara Merawat Cupang Halfmoon: Ekor dan Sirip Patah atau Rusak', 'topik' => 'Halfmoon', 'youtube' => '3s4e4vQ5BvE', 'file' => null],
        ['judul' => 'Merawat Cupang Kontes Jenis Crowntail dan Halfmoon', 'topik' => 'Crowntail', 'youtube' => 'Xt5IBgbB7Rw', 'file' => null],
    ],
];
