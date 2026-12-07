<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        Client::query()
            ->whereIn('name', [
                '[CONTOH] Nama klien 01',
                '[CONTOH] Nama mitra 02',
                '[CONTOH] Nama klien 03',
            ])
            ->update(['is_active' => false]);
    }
}
