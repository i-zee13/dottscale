<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class UseWebsiteMockupsForPortfolioCards extends Migration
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

        $rows = [
            [
                'page_route' => 'our-work/v-fix-phone-repair',
                'thumbnail' => 'portfolios/v-fix-phone-repair-mockup.jpg',
                'meta_og_image' => 'portfolios/v-fix-phone-repair-logo.webp',
                'files' => ['v-fix-phone-repair-mockup.jpg', 'v-fix-phone-repair-logo.webp'],
            ],
            [
                'page_route' => 'our-work/tywi-valley-paving',
                'thumbnail' => 'portfolios/tywi-valley-paving-mockup.jpg',
                'meta_og_image' => 'portfolios/tywi-valley-paving-logo.jpg',
                'files' => ['tywi-valley-paving-mockup.jpg', 'tywi-valley-paving-logo.jpg'],
            ],
            [
                'page_route' => 'our-work/affordable-towing',
                'thumbnail' => 'portfolios/affordable-towing-mockup.jpg',
                'meta_og_image' => 'portfolios/affordable-towing-logo.png',
                'files' => ['affordable-towing-mockup.jpg', 'affordable-towing-logo.png'],
            ],
            [
                'page_route' => 'our-work/topstar-air-pros',
                'thumbnail' => 'portfolios/topstar-air-pros-mockup.jpg',
                'meta_og_image' => 'portfolios/topstar-air-pros-thumb.png',
                'files' => ['topstar-air-pros-mockup.jpg', 'topstar-air-pros-thumb.png'],
            ],
            [
                'page_route' => 'our-work/security-locksmith-okc',
                'thumbnail' => 'portfolios/security-locksmith-okc-mockup.jpg',
                'meta_og_image' => 'portfolios/security-locksmith-thumb.png',
                'files' => ['security-locksmith-okc-mockup.jpg', 'security-locksmith-thumb.png'],
            ],
            [
                'page_route' => 'our-work/moda-kitchen-and-bath',
                'thumbnail' => 'portfolios/moda-kitchen-and-bath-mockup.jpg',
                'meta_og_image' => 'portfolios/moda-kitchen-thumb.png',
                'files' => ['moda-kitchen-and-bath-mockup.jpg', 'moda-kitchen-thumb.png'],
            ],
            [
                'page_route' => 'our-work/boxstar-movers',
                'thumbnail' => 'portfolios/boxstar-movers-mockup.jpg',
                'meta_og_image' => 'portfolios/boxstar-movers-thumb.png',
                'files' => ['boxstar-movers-mockup.jpg', 'boxstar-movers-thumb.png'],
            ],
            [
                'page_route' => 'our-work/miran-motors',
                'thumbnail' => 'portfolios/miran-motors-mockup.jpg',
                'meta_og_image' => 'portfolios/miran-motors-thumb.png',
                'files' => ['miran-motors-mockup.jpg', 'miran-motors-thumb.png'],
            ],
        ];

        foreach ($rows as $row) {
            foreach ($row['files'] as $file) {
                $src = public_path('images/portfolios/' . $file);
                if (!File::exists($src)) {
                    continue;
                }
                File::copy($src, $destDir . '/' . $file);
                File::copy($src, $publicStorage . '/' . $file);
            }

            DB::table('portfolios')->where('page_route', $row['page_route'])->update([
                'thumbnail' => $row['thumbnail'],
                'meta_og_image' => $row['meta_og_image'],
                'updated_at' => now(),
            ]);
        }
    }

    public function down()
    {
        // no-op: previous thumbnails intentionally replaced with website mockups
    }
}
