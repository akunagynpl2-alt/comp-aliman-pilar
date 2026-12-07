<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        Portfolio::query()
            ->whereIn('slug', [
                'grand-wedding-siti-budi-sheraton-jakarta',
                'pameran-industri-nasional-2024-jcc',
                'festival-musik-indie-soundscape-2024-malang',
                'corporate-annual-gathering-pt-energi-nusantara',
            ])
            ->where(function ($query) {
                $query->where('title', 'like', '[CONTOH]%')
                    ->orWhere('client', 'like', '[CONTOH KLIEN]%')
                    ->orWhere('location', 'like', '[CONTOH LOKASI]%')
                    ->orWhere('description', 'like', '[KONTEN CONTOH%')
                    ->orWhere('content', 'like', 'PLACEHOLDER PORTOFOLIO%');
            })
            ->update([
                'is_active' => false,
                'is_featured' => false,
            ]);
    }
}
