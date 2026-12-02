<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('zhpicture.marketing_channels', function (Blueprint $t) {
            $t->id();
            $t->string('code')->unique();      // nilai yang disimpan di customers.channel
            $t->string('name');                // label tampilan
            $t->unsignedInteger('sort_order')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        $now = now();
        $rows = [];

        // 1) channel bawaan
        foreach (['instagram' => 'Instagram', 'whatsapp' => 'WhatsApp', 'tiktok' => 'TikTok',
                  'facebook' => 'Facebook', 'google' => 'Google', 'website' => 'Website',
                  'referral' => 'Referral', 'offline' => 'Offline'] as $code => $name) {
            $rows[$code] = $name;
        }

        // 2) channel yang sudah terlanjur dipakai di data customer (supaya tidak hilang)
        DB::table('zhpicture.customers')->whereNotNull('channel')->where('channel', '!=', '')
            ->whereNotIn(DB::raw('LOWER(TRIM(channel))'), ['none', 'null', '-'])
            ->distinct()->pluck('channel')
            ->each(function ($code) use (&$rows) {
                $rows[$code] ??= Str::title(str_replace('_', ' ', $code));
            });

        $i = 0;
        foreach ($rows as $code => $name) {
            DB::table('zhpicture.marketing_channels')->insert([
                'code' => $code, 'name' => $name, 'sort_order' => ++$i,
                'is_active' => true, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('zhpicture.marketing_channels');
    }
};