<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Testimonial;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        Testimonial::query()
            ->where('client_name', 'like', '[CONTOH] Nama klien %')
            ->where(function ($query) {
                $query->where('client_title', 'like', 'Placeholder%')
                    ->orWhere('content', 'like', 'PLACEHOLDER TESTIMONI%');
            })
            ->update([
                'is_active' => false,
                'is_featured' => false,
            ]);
    }
}
