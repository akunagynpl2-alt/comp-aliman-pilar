<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('site_settings')
            ->where('key', 'email')
            ->where(function ($query) {
                $query->whereNull('value')->orWhere('value', '');
            })
            ->update(['value' => 'pilarproduction@gmail.com']);
    }

    public function down(): void
    {
    }
};
