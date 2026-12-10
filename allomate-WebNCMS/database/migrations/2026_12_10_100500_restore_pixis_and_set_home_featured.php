<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class RestorePixisAndSetHomeFeatured extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('portfolios')) {
            return;
        }

        $destDir = storage_path('app/public/portfolios');
        if (!File::isDirectory($destDir)) {
            File::makeDirectory($destDir, 0755, true);
        }
        $publicStorage = public_path('storage/portfolios');
        if (!File::isDirectory($publicStorage)) {
            File::makeDirectory($publicStorage, 0755, true);
        }

        foreach (['pixis-thumb.png', 'pixis-logo.png'] as $file) {
            $src = public_path('images/portfolios/' . $file);
            if (File::exists($src)) {
                File::copy($src, $destDir . '/' . $file);
                File::copy($src, $publicStorage . '/' . $file);
            }
        }

        $now = now();
        $pixis = [
            'portfolio_name' => 'Pixis',
            'page_route' => 'our-work/pixis',
            'page_title' => 'AI SaaS',
            'thumbnail' => 'portfolios/pixis-thumb.png',
            'meta_og_image' => 'portfolios/pixis-logo.png',
            'status' => 1,
            'is_slider_show' => 1,
            'categories' => null,
            'page_meta_tags' => null,
            'created_by' => 1,
            'updated_by' => 1,
            'updated_at' => $now,
        ];

        if (DB::table('portfolios')->where('page_route', 'our-work/pixis')->exists()) {
            unset($pixis['created_by']);
            DB::table('portfolios')->where('page_route', 'our-work/pixis')->update($pixis);
        } else {
            $pixis['created_at'] = $now;
            DB::table('portfolios')->insert($pixis);
        }

        $home = [
            'our-work/protego-ai',
            'our-work/sellerfuse',
            'our-work/clickronix',
            'our-work/pixis',
            'our-work/miami-rental',
            'our-work/safir-tech',
        ];

        DB::table('portfolios')->update(['is_slider_show' => 0, 'updated_at' => $now]);
        DB::table('portfolios')->whereIn('page_route', $home)->update([
            'is_slider_show' => 1,
            'updated_at' => $now,
        ]);
    }

    public function down()
    {
        if (!Schema::hasTable('portfolios')) {
            return;
        }
        DB::table('portfolios')->where('page_route', 'our-work/pixis')->delete();
        DB::table('portfolios')->update(['is_slider_show' => 1]);
    }
}
