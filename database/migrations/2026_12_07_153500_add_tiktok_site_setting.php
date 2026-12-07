<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const TIKTOK_URL = 'https://www.tiktok.com/@alimanpilarproduction?_r=1&_t=ZS-9C1Y3Yg6d68';

    public function up(): void
    {
        $now = now();

        DB::table('site_settings')->updateOrInsert(
            ['key' => 'tiktok'],
            [
                'value' => self::TIKTOK_URL,
                'group' => 'contact',
                'type' => 'text',
                'label' => 'TikTok resmi',
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        Cache::forget('site_setting:tiktok');
    }

    public function down(): void
    {
        DB::table('site_settings')
            ->where('key', 'tiktok')
            ->where('value', self::TIKTOK_URL)
            ->delete();

        Cache::forget('site_setting:tiktok');
    }
};
