<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use RuntimeException;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'superadmin')->first();

        $categories = [
            ['name' => 'Tips Event', 'slug' => 'tips-event'],
            ['name' => 'Panduan Sewa',   'slug' => 'panduan-sewa'],
            ['name' => 'Inspirasi Acara','slug' => 'inspirasi-acara'],
            ['name' => 'Info Produk',    'slug' => 'info-produk'],
        ];
        foreach ($categories as $cat) {
            BlogCategory::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        if (! $admin) {
            $this->command?->warn('Artikel blog dilewati karena belum ada admin. Atur ADMIN_EMAIL dan ADMIN_PASSWORD, jalankan seeder admin, lalu ulangi seeding blog.');

            return;
        }

        $tipsCategory = BlogCategory::where('slug', 'tips-event')->first();
        $panduanCategory = BlogCategory::where('slug', 'panduan-sewa')->first();

        $posts = [
            [
                'user_id'          => $admin->id,
                'blog_category_id' => $tipsCategory->id,
                'title'            => 'Checklist Memilih Tenda untuk Acara Outdoor',
                'slug'             => '7-tips-memilih-tenda-event-outdoor',
                'excerpt'          => 'Ukuran tenda yang tepat berawal dari denah acara, kondisi venue, dan alur tamu. Gunakan checklist ini untuk menyiapkan kebutuhan sebelum meminta penawaran.',
                'content'          => <<<'ARTICLE'
Tenda yang sesuai membantu area acara terasa nyaman dan tertata. Agar pilihan ukuran dan konfigurasi tidak hanya berdasarkan perkiraan jumlah tamu, mulai perencanaan dari kebutuhan ruang dan kondisi lokasi.

1. Petakan seluruh area yang akan digunakan

Catat area untuk tamu, panggung, meja registrasi, katering, dokumentasi, dan ruang kerja panitia. Perhitungkan juga jalur masuk-keluar serta ruang gerak di antara area tersebut. Denah sederhana dengan ukuran perkiraan akan membantu penyedia memahami kebutuhan Anda.

2. Ukur lokasi dan periksa kondisi permukaannya

Sampaikan panjang dan lebar area yang tersedia, termasuk bagian yang tidak dapat dipakai karena pohon, bangunan, saluran, atau fasilitas venue. Informasikan apakah permukaannya berupa tanah, paving, atau lantai keras, serta apakah ada perubahan elevasi. Kondisi ini memengaruhi pilihan tenda dan metode pemasangannya.

3. Bahas akses pemasangan sejak awal

Periksa jalur kendaraan pengangkut, waktu akses venue, dan batasan bongkar-muat. Beri tahu penyedia jika ada pintu sempit, tangga, jam kerja terbatas, atau aturan khusus dari pengelola lokasi. Informasi ini membantu tim menyusun kebutuhan tenaga dan jadwal pemasangan.

4. Sesuaikan konfigurasi dengan kenyamanan tamu

Pertimbangkan tata letak kursi dan meja, arah pergerakan tamu, sirkulasi udara, pencahayaan, serta kebutuhan lantai atau karpet. Untuk acara yang berlangsung hingga malam, bahas pencahayaan dan pembagian area sejak perencanaan, bukan setelah tenda terpasang.

5. Siapkan rencana menghadapi cuaca

Untuk acara luar ruang, diskusikan paparan hujan dan angin, kebutuhan penutup sisi, serta langkah pengamanan yang sesuai dengan permukaan lokasi. Jangan menentukan metode pengangkuran sendiri; mintalah penyedia memeriksa kondisi venue dan menjelaskan rencana pemasangannya.

6. Konfirmasikan jadwal dan kebutuhan lainnya

Cantumkan tanggal acara, waktu acara dimulai, jadwal persiapan, waktu pembongkaran, dan perlengkapan lain yang perlu dipasang di area yang sama. Koordinasi ini mengurangi risiko pekerjaan saling menghalangi di venue.

Checklist sebelum meminta penawaran

Siapkan tanggal dan alamat acara, denah atau ukuran lokasi, perkiraan jumlah tamu, susunan area, foto venue, waktu akses, dan daftar perlengkapan terkait. Jika informasi belum lengkap, tandai sebagai perkiraan agar dapat dikonfirmasi saat survei.

Setiap venue memiliki kondisi yang berbeda. Tim Aliman Pilar Production dapat membantu membahas kebutuhan tenda dan perlengkapan pendukung berdasarkan detail acara Anda. Kirimkan informasi lokasi dan jadwal agar rencana awal dapat diperiksa bersama.
ARTICLE,
                'featured_image'   => 'tenda-konvensional.jpg',
                'is_featured'      => true,
                'is_published'     => true,
                'published_at'     => now()->subDays(10),
                'meta_title'       => 'Checklist Memilih Tenda Acara Outdoor | Aliman Pilar',
                'meta_description' => 'Panduan menyiapkan kebutuhan tenda outdoor: denah, ukuran venue, akses pemasangan, kenyamanan tamu, dan koordinasi jadwal.',
                'focus_keyword'    => 'tenda acara outdoor',
            ],
            [
                'user_id'          => $admin->id,
                'blog_category_id' => $panduanCategory->id,
                'title'            => 'Persiapan Kebutuhan Genset untuk Acara',
                'slug'             => 'panduan-sewa-genset-event-hitung-kebutuhan-daya',
                'excerpt'          => 'Rencana daya yang matang dimulai dari daftar peralatan, kebutuhan listrik venue, dan jadwal pemakaian. Siapkan informasi ini sebelum memilih genset.',
                'content'          => <<<'ARTICLE'
Genset dapat menjadi sumber daya utama atau cadangan untuk acara, tetapi kapasitas dan penempatannya perlu disesuaikan dengan kebutuhan teknis di lokasi. Menjumlahkan angka daya tanpa memeriksa cara pemakaian peralatan dapat menghasilkan perkiraan yang keliru. Gunakan langkah berikut sebagai bahan koordinasi dengan tim teknis.

1. Buat daftar semua peralatan

Catat perangkat yang membutuhkan listrik, termasuk sound system, lampu, layar LED, pendingin, meja registrasi, dan fasilitas pendukung. Untuk setiap perangkat, sertakan jumlah unit, informasi daya pada label atau spesifikasi, serta siapa yang mengoperasikannya.

2. Jelaskan kapan peralatan digunakan

Susunan acara membantu tim memahami beban yang mungkin bekerja bersamaan. Tandai perangkat yang menyala sepanjang acara, yang hanya dipakai pada segmen tertentu, serta perangkat bermotor yang dapat memiliki kebutuhan saat mulai beroperasi. Sampaikan perubahan rencana pemakaian jika rundown masih dapat berubah.

3. Periksa sumber listrik yang tersedia di venue

Mintalah informasi mengenai kapasitas dan karakteristik sambungan listrik lokasi, titik distribusi, serta aturan teknis venue. Jika belum ada data, jadwalkan pemeriksaan bersama pengelola lokasi dan penyedia peralatan. Jangan mengandalkan perkiraan tanpa memeriksa kondisi sumber listrik.

4. Minta perhitungan dan konfigurasi dari tenaga teknis

Pemilihan kapasitas genset perlu mempertimbangkan jenis beban, kebutuhan saat perangkat mulai bekerja, pembagian jalur, dan faktor teknis lainnya. Sampaikan daftar peralatan kepada penyedia agar kapasitas, distribusi beban, kabel, dan kebutuhan proteksi dapat diperiksa oleh tim yang kompeten.

5. Rencanakan penempatan dan jalur kabel

Tentukan lokasi genset bersama pengelola venue dan tim teknis. Area harus mendukung ventilasi, aman dari jangkauan tamu, dan tidak mengganggu akses maupun aktivitas acara. Jalur kabel, perlindungan dari cuaca, serta pengamanan area perlu dibahas sebelum pemasangan.

6. Atur waktu uji dan operasional

Sisihkan waktu untuk pemasangan, pemeriksaan, dan uji fungsi sebelum tamu hadir. Sepakati siapa yang memantau perangkat, bagaimana koordinasi dilakukan saat acara berlangsung, dan rencana pengisian bahan bakar atau penanganan gangguan sesuai kebutuhan serta ketentuan lokasi.

Informasi yang perlu disiapkan

Saat meminta penawaran, kirimkan tanggal dan alamat acara, rundown, daftar peralatan beserta jumlahnya, data listrik venue jika tersedia, waktu akses pemasangan, serta kontak penanggung jawab teknis. Foto area penempatan dan denah distribusi listrik juga dapat membantu proses pemeriksaan awal.

Setiap acara memiliki kombinasi beban dan kondisi lokasi yang berbeda, sehingga kapasitas tidak sebaiknya ditentukan dari contoh acara lain. Aliman Pilar Production dapat membantu meninjau kebutuhan genset berdasarkan daftar perangkat dan informasi venue Anda sebelum konfigurasi disepakati.
ARTICLE,
                'featured_image'   => 'genset-40-300-kva-1.jpg',
                'is_featured'      => false,
                'is_published'     => true,
                'published_at'     => now()->subDays(5),
                'meta_title'       => 'Persiapan Genset untuk Acara | Aliman Pilar Production',
                'meta_description' => 'Siapkan daftar perangkat, data listrik venue, jadwal pemakaian, dan lokasi pemasangan sebelum mengoordinasikan kebutuhan genset acara.',
                'focus_keyword'    => 'kebutuhan genset acara',
            ],
        ];

        foreach ($posts as $post) {
            $featuredImage = $post['featured_image'];
            unset($post['featured_image']);

            $blogPost = BlogPost::updateOrCreate(['slug' => $post['slug']], $post);
            $imagePath = __DIR__.'/assets/products/'.$featuredImage;

            if (! is_file($imagePath)) {
                throw new RuntimeException("Foto artikel tidak ditemukan: {$imagePath}");
            }

            $existingMedia = $blogPost->getMedia('featured_image')->first(
                fn ($media) => $media->getCustomProperty('source_file') === $featuredImage
            );
            $requiredConversion = config('media.conversions_enabled', true) ? 'large' : '';

            if ($existingMedia && is_file($existingMedia->getPath($requiredConversion))) {
                continue;
            }

            $blogPost->clearMediaCollection('featured_image');
            $blogPost->addMedia($imagePath)
                ->preservingOriginal()
                ->withCustomProperties(['source_file' => $featuredImage])
                ->toMediaCollection('featured_image');
        }
    }
}
