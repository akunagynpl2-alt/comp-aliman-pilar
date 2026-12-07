<?php

namespace Tests\Feature;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Client;
use App\Models\Portfolio;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\BlogSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ClientSeeder;
use Database\Seeders\PortfolioSeeder;
use Database\Seeders\ProductPhotoSeeder;
use Database\Seeders\ProductSeeder;
use Database\Seeders\SiteSettingSeeder;
use Database\Seeders\TestimonialSeeder;
use Database\Seeders\WhatsappSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_without_seed_content(): void
    {
        $this->withoutVite();

        foreach ([
            '/',
            '/katalog',
            '/portofolio',
            '/blog',
            '/tentang-kami',
            '/cara-pemesanan',
            '/kontak',
            '/kebijakan-privasi',
            '/syarat-layanan',
            '/robots.txt',
        ] as $path) {
            $this->get($path)->assertOk();
        }

        $this->get(route('home'))->assertSee('images/logo.jpeg');
    }

    public function test_contact_form_saves_a_valid_inquiry(): void
    {
        $this->withoutVite();

        $response = $this->post('/kontak', [
            'name' => 'Nadia Event',
            'phone' => '+6281234567890',
            'event_type' => 'Corporate event',
            'event_date' => now()->addDays(10)->toDateString(),
            'event_location' => 'Jakarta',
            'needs' => 'Membutuhkan tenda, sound system, dan dukungan teknis.',
        ]);

        $response->assertRedirect(route('contact.index'));
        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Nadia Event',
            'event_location' => 'Jakarta',
        ]);
    }

    public function test_products_without_images_are_hidden_from_the_public_catalog(): void
    {
        $this->withoutVite();
        $category = Category::create([
            'name' => 'Peralatan',
            'slug' => 'peralatan',
            'is_active' => true,
        ]);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Produk Tanpa Foto',
            'slug' => 'produk-tanpa-foto',
            'description' => 'Produk yang belum memiliki foto.',
            'is_active' => true,
        ]);

        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertDontSee('Produk Tanpa Foto');
        $this->get(route('catalog.show', $product))->assertNotFound();
    }

    public function test_inactive_portfolios_and_scheduled_articles_are_not_publicly_accessible(): void
    {
        $this->withoutVite();
        $portfolio = Portfolio::create([
            'title' => 'Acara Arsip',
            'slug' => 'acara-arsip',
            'event_type' => 'Pameran',
            'location' => 'Jakarta',
            'event_date' => '2025-01-15',
            'description' => 'Portofolio nonaktif.',
            'is_active' => false,
        ]);
        $post = BlogPost::create([
            'user_id' => User::factory()->create()->id,
            'title' => 'Artikel Terjadwal',
            'slug' => 'artikel-terjadwal',
            'content' => 'Artikel belum terbit.',
            'is_published' => true,
            'published_at' => now()->addDay(),
        ]);

        $this->get(route('portfolio.show', $portfolio))->assertNotFound();
        $this->get(route('blog.show', $post))->assertNotFound();
        $this->get('/api/whatsapp/numbers')->assertNotFound();
    }

    public function test_portfolios_without_event_photos_are_not_published(): void
    {
        $this->withoutVite();
        $portfolio = Portfolio::create([
            'title' => 'Acara Tanpa Dokumentasi',
            'slug' => 'acara-tanpa-dokumentasi',
            'event_type' => 'Pameran',
            'location' => 'Jakarta',
            'event_date' => '2025-01-15',
            'description' => 'Acara yang belum memiliki foto dokumentasi.',
            'is_active' => true,
        ]);

        $this->get(route('portfolio.index'))
            ->assertOk()
            ->assertDontSee('Acara Tanpa Dokumentasi')
            ->assertSee('Belum ada dokumentasi event yang dapat ditampilkan.');
        $this->get(route('portfolio.show', $portfolio))->assertNotFound();
        $this->get('/sitemap.xml')->assertOk()->assertDontSee('acara-tanpa-dokumentasi');
    }

    public function test_sample_portfolio_testimonial_and_client_records_are_deactivated(): void
    {
        $portfolio = Portfolio::create([
            'title' => '[CONTOH] Wedding Ballroom — isi nama acara sebenarnya',
            'slug' => 'grand-wedding-siti-budi-sheraton-jakarta',
            'client' => '[CONTOH KLIEN] Ganti dengan nama dan izin publikasi',
            'event_type' => 'Wedding',
            'location' => '[CONTOH LOKASI] Isi venue dan kota sebenarnya',
            'event_date' => '2024-09-15',
            'description' => '[KONTEN CONTOH — GANTI] Contoh ringkasan acara.',
            'content' => 'PLACEHOLDER PORTOFOLIO — Ganti dengan dokumentasi acara.',
            'is_featured' => true,
            'is_active' => true,
        ]);
        $testimonial = Testimonial::create([
            'client_name' => '[CONTOH] Nama klien 1',
            'client_title' => 'Placeholder — ganti dengan identitas berizin',
            'event_type' => 'Wedding',
            'content' => 'PLACEHOLDER TESTIMONI — Ganti dengan kutipan asli.',
            'rating' => 5,
            'is_featured' => true,
            'is_active' => true,
        ]);
        Testimonial::create([
            'client_name' => 'Klien Terverifikasi',
            'client_title' => 'Penyelenggara acara',
            'event_type' => 'Corporate',
            'content' => 'Kutipan testimoni yang telah disetujui.',
            'rating' => 5,
            'is_featured' => true,
            'is_active' => true,
        ]);
        $client = Client::create([
            'name' => '[CONTOH] Nama klien 01',
            'is_active' => true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('PLACEHOLDER TESTIMONI')
            ->assertDontSee('[CONTOH] Nama klien 01')
            ->assertDontSee('Cerita pelanggan')
            ->assertDontSee('Kutipan testimoni yang telah disetujui.')
            ->assertDontSee('Rencana produksi dimulai dari kebutuhan Anda.');

        $this->seed([
            PortfolioSeeder::class,
            TestimonialSeeder::class,
            ClientSeeder::class,
        ]);

        $this->assertFalse($portfolio->fresh()->is_active);
        $this->assertFalse($testimonial->fresh()->is_active);
        $this->assertFalse($client->fresh()->is_active);
    }

    public function test_seeded_public_catalog_content_and_sitemap_render(): void
    {
        $this->withoutVite();
        User::factory()->create(['role' => 'superadmin']);
        $this->seed([
            SiteSettingSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
            ProductPhotoSeeder::class,
            PortfolioSeeder::class,
            BlogSeeder::class,
            TestimonialSeeder::class,
            ClientSeeder::class,
        ]);

        $this->assertCount(
            2,
            Product::where('slug', 'ac-standing-5-pk')->firstOrFail()->getMedia('images')
        );
        $this->assertSame('24 jam, setiap hari', SiteSetting::get('operating_hours'));
        $this->assertSame('Jabodetabek', SiteSetting::get('service_areas'));
        $this->assertSame(2, BlogPost::published()->count());
        $this->assertSame(0, Portfolio::active()->count());
        $this->assertSame(0, Testimonial::active()->count());
        $this->assertSame(0, Client::active()->count());
        $tentPost = BlogPost::published()->where('title', 'like', '%Tenda%')->firstOrFail();
        $generatorPost = BlogPost::published()->where('title', 'like', '%Genset%')->firstOrFail();
        $this->assertTrue($tentPost->hasMedia('featured_image'));
        $this->assertTrue($generatorPost->hasMedia('featured_image'));
        $home = $this->get('/')
            ->assertOk()
            ->assertDontSee('[CONTOH]')
            ->assertDontSee('PLACEHOLDER')
            ->assertSee('24/7')
            ->assertSee('Jabodetabek');
        foreach ([
            'AC Standing 5 PK',
            'AC Portable 1.5 PK',
            'Genset 40–300 KVA',
            'Meja IBM dan Kursi Futura',
            'Misty Fan',
            'Tenda Konvensional',
        ] as $productName) {
            $home->assertSee($productName);
        }
        $home->assertDontSee('Line Array System 10.000 Watt')
            ->assertDontSee('Placeholder foto kategori');
        $catalog = $this->get(route('catalog.index'))->assertOk();
        foreach ([
            'AC Standing 5 PK',
            'AC Portable 1.5 PK',
            'Genset 40–300 KVA',
            'Meja IBM dan Kursi Futura',
            'Misty Fan',
            'Tenda Konvensional',
        ] as $productName) {
            $catalog->assertSee($productName);
        }
        $catalog->assertDontSee('Sound System Portable Meeting');
        $catalog->assertSee('/storage/', false);
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Peta lokasi Aliman Pilar Production')
            ->assertSee('Jalan Serut No.78 Pondok Ranggon, Cipayung Jakarta Timur');
        $this->get(route('catalog.show', Product::withImages()->firstOrFail()))->assertOk();
        $this->get(route('portfolio.index'))
            ->assertOk()
            ->assertSee('Belum ada dokumentasi event yang dapat ditampilkan.')
            ->assertSee('Jelajahi katalog perlengkapan');
        $this->get(route('blog.show', BlogPost::published()->firstOrFail()))->assertOk();
        $this->get(route('blog.index'))
            ->assertOk()
            ->assertSee('Panduan acara')
            ->assertDontSee('[CONTOH] 7 Tips')
            ->assertDontSee('[CONTOH] Panduan Menghitung');
        $this->get(route('privacy-policy'))
            ->assertOk()
            ->assertDontSee('Draf contoh')
            ->assertDontSee('Ganti seluruh keterangan contoh');
        $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml');
    }

    public function test_product_photo_seeder_restores_missing_media_files(): void
    {
        $this->seed([CategorySeeder::class, ProductSeeder::class, ProductPhotoSeeder::class]);

        $product = Product::where('slug', 'tenda-konvensional')->firstOrFail();
        $media = $product->getFirstMedia('images');
        $this->assertNotNull($media);

        Storage::disk($media->disk)->deleteDirectory(dirname($media->getPathRelativeToRoot()));
        $this->assertFileDoesNotExist($media->getPath());

        $this->seed(ProductPhotoSeeder::class);

        $restoredMedia = $product->fresh()->getMedia('images')->first(
            fn ($item) => $item->getCustomProperty('source_file') === 'tenda-konvensional.jpg'
        );
        $this->assertNotNull($restoredMedia);
        $this->assertFileExists($restoredMedia->getPath());
        if (config('media.conversions_enabled', true)) {
            $this->assertFileExists($restoredMedia->getPath('large'));
        }
    }

    public function test_blog_seeder_skips_posts_with_a_clear_warning_when_no_admin_exists(): void
    {
        Artisan::call('db:seed', ['--class' => BlogSeeder::class]);

        $this->assertSame(4, BlogCategory::count());
        $this->assertSame(0, BlogPost::count());
        $this->assertStringContainsString('Artikel blog dilewati', Artisan::output());
    }

    public function test_contact_page_shows_the_configured_phone_address_and_map(): void
    {
        $this->withoutVite();
        $this->seed([SiteSettingSeeder::class, WhatsappSeeder::class]);

        $this->get(route('contact.index'))
            ->assertOk()
            ->assertSee('628119275730')
            ->assertSee('pilarproduction@gmail.com')
            ->assertSee('Jalan Serut No.78 Pondok Ranggon, Cipayung Jakarta Timur')
            ->assertSee('24 jam, setiap hari')
            ->assertSee('https://www.google.com/maps?q=')
            ->assertSee('Buka petunjuk arah di Google Maps');

        $this->assertDatabaseHas('whatsapp_numbers', [
            'number' => '628119275730',
            'is_active' => true,
        ]);
    }

    public function test_footer_shows_only_the_official_tiktok_social_link(): void
    {
        $this->withoutVite();

        $this->assertDatabaseHas('site_settings', [
            'key' => 'tiktok',
            'value' => 'https://www.tiktok.com/@alimanpilarproduction?_r=1&_t=ZS-9C1Y3Yg6d68',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('aria-label="TikTok"', false)
            ->assertSee('www.tiktok.com/@alimanpilarproduction', false)
            ->assertDontSee('aria-label="Instagram"', false)
            ->assertDontSee('aria-label="Facebook"', false)
            ->assertDontSee('aria-label="YouTube"', false);
    }

    public function test_homepage_browser_title_contains_only_the_company_name(): void
    {
        $this->withoutVite();
        $this->seed(SiteSettingSeeder::class);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<title>Aliman Pilar Production</title>', false)
            ->assertDontSee("It's Over 9000!", false)
            ->assertDontSee('Pilar Penopang Acara Anda</title>', false);
    }

    public function test_whatsapp_cta_links_directly_to_active_number_without_a_popup(): void
    {
        $this->withoutVite();
        $this->seed([SiteSettingSeeder::class, WhatsappSeeder::class]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('https://wa.me/628119275730?text=', false)
            ->assertSee('<svg class="h-5 w-5 shrink-0"', false)
            ->assertDontSee('Pilih tim tujuan')
            ->assertDontSee('whatsapp-dialog-title');
    }
}
