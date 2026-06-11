<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // ── ADMIN USER ────────────────────────────────────────────────────
        User::firstOrCreate(
            ['email' => 'admin@shopnews.com'],
            [
                'name'     => 'Admin ShopNews',
                'password' => Hash::make('admin123'),
            ]
        );

        // ── REAL NEWS POSTS WITH IMAGES ───────────────────────────────────
        $posts = [
            [
                'title'    => 'Shopee Masih Raja E-Commerce Indonesia 2026, Kuasai 73% Pengguna',
                'author'   => 'Budi Santoso',
                'category' => 'Marketplace',
                'image_url'=> 'https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?w=800&q=80',
                'content'  => "Persaingan industri e-commerce Indonesia pada 2026 masih didominasi oleh Shopee. Berdasarkan survei terbaru Snapcart yang dilakukan pada 17–21 April 2026 dengan melibatkan 888 responden, sebanyak 73% responden mengaku paling sering menggunakan Shopee untuk berbelanja online.\n\nDi posisi kedua terdapat TikTok Shop dengan 16%, disusul Tokopedia sebesar 7%. Sementara itu, Lazada dan Blibli masing-masing hanya memperoleh 3% dan 1%.\n\nKeunggulan Shopee tidak hanya terlihat dari total pengguna, tetapi juga dari distribusi pengguna berdasarkan kelompok usia. Data Snapcart menunjukkan Shopee menjadi platform belanja utama pada seluruh kelompok umur, mulai dari remaja hingga usia di atas 55 tahun.\n\nDari sisi metode pembayaran, sebanyak 44% responden memilih e-wallet sebagai metode utama saat bertransaksi di platform e-commerce, menempatkannya di posisi pertama mengalahkan transfer bank dan kartu kredit.\n\nShopee berhasil mempertahankan dominasinya berkat strategi agresif dalam ekosistem digital, program cashback yang konsisten, dan kemudahan bagi UMKM untuk bergabung. Banyak seller baru langsung mendapatkan traffic tinggi begitu membuka toko di platform ini.\n\nPara analis memperkirakan dominasi Shopee masih akan berlanjut setidaknya hingga akhir 2026, meskipun TikTok Shop terus mengejar dengan strategi social commerce yang semakin agresif.",
            ],
            [
                'title'    => 'TikTok Shop Kalahkan Tokopedia, GMV Melesat Dua Kali Lipat di 2025',
                'author'   => 'Sari Dewi',
                'category' => 'E-commerce',
                'image_url'=> 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=800&q=80',
                'content'  => "Laporan terbaru Ecommerce in Southeast Asia 2026 dari Momentum Works mengungkap fakta mengejutkan: Tokopedia kini berada di urutan paling bawah di antara pemain utama e-commerce Asia Tenggara.\n\nBerdasarkan data Gross Merchandise Value (GMV) 2025, Tokopedia hanya mencatat sekitar US\$9 miliar, menjadikannya posisi terbawah dalam persaingan platform besar di kawasan ini. Shopee masih memimpin jauh dengan US\$83,2 miliar, diikuti TikTok Shop sebesar US\$45,6 miliar, dan Lazada sekitar US\$18 miliar.\n\nYang paling mencolok adalah lonjakan TikTok Shop yang mencatat kenaikan GMV lebih dari dua kali lipat dibandingkan tahun 2024. Strategi social commerce yang menggabungkan hiburan dan transaksi dalam satu platform terbukti sangat efektif menarik pengguna muda Indonesia.\n\nSecara keseluruhan, pasar e-commerce Asia Tenggara mencapai nilai US\$157,6 miliar pada 2025, tumbuh 22,8% secara tahunan — pertumbuhan yang signifikan di tengah tekanan ekonomi global.\n\nMeski TikTok dan Tokopedia kini berada dalam satu grup bisnis pasca akuisisi senilai lebih dari US\$1,5 miliar pada 2024, keduanya masih beroperasi secara terpisah di mata konsumen.",
            ],
            [
                'title'    => 'Biaya Layanan Shopee, Tokopedia, TikTok Shop Naik Mei 2026, Seller Resah',
                'author'   => 'Arief Hidayat',
                'category' => 'Marketplace',
                'image_url'=> 'https://images.unsplash.com/photo-1563013544-824ae1b704d3?w=800&q=80',
                'content'  => "Kabar kurang menyenangkan datang bagi para penjual online. Memasuki awal Mei 2026, Shopee, Tokopedia, dan TikTok Shop kompak melakukan penyesuaian biaya layanan yang berdampak langsung pada seller di seluruh Indonesia.\n\nTokopedia dan TikTok Shop mulai menerapkan biaya layanan logistik pada setiap pesanan baru sejak 1 Mei 2026. Biaya tersebut dibebankan kepada penjual dan dihitung berdasarkan ongkos kirim yang dibayarkan pembeli saat checkout. TikTok Shop disebut menerapkan biaya logistik hingga sekitar Rp5 ribu per pesanan, sedangkan Tokopedia dapat mencapai lebih dari Rp10 ribu sebelum pajak.\n\nMulai 18 Mei 2026, Tokopedia juga memperbarui tarif komisi secara signifikan: batas maksimum komisi naik drastis dari Rp40.000 menjadi Rp650.000 per item. Kebijakan ini langsung memicu kehebohan di komunitas seller online.\n\nAkibatnya, sejumlah brand lokal memilih membangun website resmi sendiri untuk menjaga stabilitas bisnis serta menawarkan promo langsung tanpa potongan besar dari platform.",
            ],
            [
                'title'    => 'TikTok Shop Bebankan Biaya Retur ke Seller Mulai 1 Juni 2026',
                'author'   => 'Maya Puspita',
                'category' => 'E-commerce',
                'image_url'=> 'https://images.unsplash.com/photo-1534723328310-e82dad3ee43f?w=800&q=80',
                'content'  => "TikTok Shop resmi membebankan sebagian biaya retur kepada seller mulai 1 Juni 2026 pukul 10.00 WIB. Kebijakan baru ini berbeda dari Shopee yang masih mempertahankan kebijakan lama.\n\nDalam aturan baru TikTok Shop, seller kini wajib ikut menanggung biaya ongkos kirim pada transaksi retur yang diajukan oleh pembeli, dengan maksimal biaya Rp10.000 per transaksi. Artinya, jika pembeli berubah pikiran dan mengembalikan barang, ongkos kirim pulang-pergi tidak lagi sepenuhnya ditanggung pembeli atau platform.\n\nBahkan dalam kasus pengiriman gagal yang bukan disebabkan oleh seller, biaya ongkos kirim tetap dapat dibebankan sebagian kepada penjual. Kebijakan ini langsung memantik protes dari komunitas seller TikTok Shop.\n\nSementara itu, Shopee menerapkan kebijakan yang berbeda — biaya retur hanya dibebankan pada seller jika terjadi kelalaian yang terbukti dari pihak penjual.",
            ],
            [
                'title'    => '35 Brand Lokal Indonesia Siap Tembus Pasar Asia Tenggara Lewat TikTok Shop',
                'author'   => 'Rizki Pratama',
                'category' => 'Startup',
                'image_url'=> 'https://images.unsplash.com/photo-1521791136064-7986c2920216?w=800&q=80',
                'content'  => "TikTok Shop by Tokopedia mengumumkan bahwa 35 brand lokal Indonesia telah dinyatakan siap untuk melakukan ekspansi ke pasar Asia Tenggara melalui program #LokalMendunia.\n\n\"Melalui program ini, kami membantu brand berekspansi ke Asia Tenggara secara lebih terstruktur, didukung ekosistem, data, kolaborasi lintas negara, serta kekuatan discovery commerce,\" ujar Senior Director of Tokopedia and TikTok Shop Indonesia, Vonny Ernita Susamto, dalam konferensi pers di Jakarta, Selasa (12/5/2026).\n\nSejak diluncurkan pada Desember 2025, program ini telah merangkul 50 merek lokal. Dari jumlah tersebut, 35 di antaranya telah teridentifikasi siap melakukan ekspansi ke pasar regional seperti Malaysia, Thailand, Vietnam, dan Filipina.\n\nPara peserta melewati empat tahapan terstruktur yang meliputi seleksi, inkubasi, go-to-market, hingga perluasan ekspansi.",
            ],
            [
                'title'    => 'Era Sofistikasi E-Commerce 2026: AI, Regulasi, dan Efisiensi Jadi Kunci',
                'author'   => 'Siti Rahayu',
                'category' => 'Teknologi',
                'image_url'=> 'https://images.unsplash.com/photo-1677442135703-1787eea5ce01?w=800&q=80',
                'content'  => "Tahun 2026 menandai babak baru dalam sejarah e-commerce Indonesia yang oleh para analis disebut sebagai \"Era Sofistikasi\". Mereka yang bertahan adalah platform dan seller yang mampu menavigasi tiga tantangan utama: kepatuhan regulasi, adopsi teknologi AI, dan efisiensi operasional.\n\nJika 2024 adalah tahun live shopping dan 2025 adalah tahun konsolidasi, maka 2026 menjadi tahun AI. Shopee, Tokopedia, dan TikTok Shop berlomba mengimplementasikan kecerdasan buatan dalam sistem rekomendasi produk, deteksi penipuan, hingga personalisasi pengalaman belanja.\n\nDari sisi regulasi, pemerintah tengah menggodok revisi Permendag 31/2023 yang mengatur biaya admin platform e-commerce. Wacana ini menuai sorotan pelaku industri dan ekonom karena berpotensi menimbulkan efek domino pada ekosistem marketplace.\n\nIndonesia diproyeksikan menjadi pasar digital terbesar di Asia Tenggara dengan potensi mencapai USD 600 miliar pada 2030.",
            ],
            [
                'title'    => 'Shopee Siapkan 10.000 Afiliator Tersertifikasi BNSP Akhir 2026',
                'author'   => 'Budi Santoso',
                'category' => 'Promo & Diskon',
                'image_url'=> 'https://images.unsplash.com/photo-1559526324-4b87b5e36e44?w=800&q=80',
                'content'  => "Shopee Indonesia bersama Kementerian Ketenagakerjaan (Kemnaker) menargetkan program Training of Trainers: Shopee Affiliate Tersertifikasi Badan Nasional Sertifikasi Profesi (BNSP) menghasilkan 10.000 afiliator pada akhir 2026.\n\nProgram ini merupakan bagian dari komitmen Shopee untuk memperkuat literasi dan produktivitas ekonomi digital Indonesia. Shopee menghadirkan trainer Kampus UMKM Shopee bersertifikat BNSP untuk memberikan edukasi terstandar bagi pengajar di seluruh penjuru Indonesia.\n\nAfiliator yang tersertifikasi BNSP diharapkan dapat menjadi penggerak ekosistem ekonomi digital di daerah masing-masing, mendorong lebih banyak UMKM lokal untuk go digital.\n\nProgram sertifikasi ini mencakup modul pelatihan tentang strategi konten, analisis data penjualan, manajemen kampanye afiliasi, dan pemahaman algoritma platform.",
            ],
            [
                'title'    => 'Pemerintah Kaji Pajak Toko Online, Pelaku E-Commerce Minta Kehati-hatian',
                'author'   => 'Arief Hidayat',
                'category' => 'Teknologi',
                'image_url'=> 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?w=800&q=80',
                'content'  => "Menteri Keuangan Purbaya Yudhi Sadewa memberikan sinyal bahwa pemerintah tidak akan terburu-buru dalam mengimplementasikan kebijakan pajak toko online atau PPh Pasal 22 bagi pedagang di e-commerce.\n\nWacana pengenaan pajak ini telah lama beredar dan memicu kekhawatiran di kalangan seller, terutama UMKM yang baru merintis usaha online. Banyak pelaku usaha khawatir beban pajak tambahan akan menekan margin yang sudah semakin tipis akibat kenaikan biaya layanan platform.\n\nPurbaya mengakui pesatnya digitalisasi telah menjadi pintu masuk perusahaan teknologi asing untuk ekspansi langsung ke konsumen Indonesia. Hal ini menjadi pertimbangan penting dalam perumusan kebijakan yang harus melindungi pelaku usaha lokal.\n\nCelios, lembaga riset ekonomi digital, turut menyoroti minimnya transparansi asal barang impor di e-commerce Indonesia, di mana informasi origin of product seringkali tidak tersedia bagi konsumen.",
            ],
        ];

        // Buat folder posts di storage jika belum ada
        if (!is_dir(storage_path('app/public/posts'))) {
            mkdir(storage_path('app/public/posts'), 0755, true);
        }

        foreach ($posts as $postData) {
            $imageUrl  = $postData['image_url'];
            $imagePath = null;

            // Download gambar dari Unsplash
            try {
                $imageContent = @file_get_contents($imageUrl);
                if ($imageContent !== false) {
                    $filename  = 'posts/seed_' . Str::random(10) . '.jpg';
                    Storage::disk('public')->put($filename, $imageContent);
                    $imagePath = $filename;
                }
            } catch (\Exception $e) {
                // Lanjut tanpa gambar kalau gagal download
            }

            unset($postData['image_url']);
            $slug = Str::slug($postData['title']) . '-' . rand(1000, 9999);

            Post::firstOrCreate(
                ['slug' => $slug],
                array_merge($postData, [
                    'slug'  => $slug,
                    'image' => $imagePath,
                ])
            );
        }
    }
}
