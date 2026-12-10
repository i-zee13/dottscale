<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class AddPriorWorkPortfolios extends Migration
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

        $files = [
            'topstar-air-pros-mockup.jpg',
            'topstar-air-pros-thumb.png',
            'security-locksmith-okc-mockup.jpg',
            'security-locksmith-thumb.png',
            'moda-kitchen-and-bath-mockup.jpg',
            'moda-kitchen-thumb.png',
            'boxstar-movers-mockup.jpg',
            'boxstar-movers-thumb.png',
            'miran-motors-mockup.jpg',
            'miran-motors-thumb.png',
        ];
        foreach ($files as $file) {
            $src = public_path('images/portfolios/' . $file);
            if (!File::exists($src)) {
                continue;
            }
            File::copy($src, $destDir . '/' . $file);
            File::copy($src, $publicStorage . '/' . $file);
        }

        $rows = [
            [
                'portfolio_name' => 'Top Star Air Pros',
                'page_route' => 'our-work/topstar-air-pros',
                'page_title' => 'Top Star Air Pros',
                'thumbnail' => 'portfolios/topstar-air-pros-mockup.jpg',
                'meta_og_image' => 'portfolios/topstar-air-pros-thumb.png',
            ],
            [
                'portfolio_name' => 'Security Locksmith OKC',
                'page_route' => 'our-work/security-locksmith-okc',
                'page_title' => 'Security Locksmith OKC',
                'thumbnail' => 'portfolios/security-locksmith-okc-mockup.jpg',
                'meta_og_image' => 'portfolios/security-locksmith-thumb.png',
            ],
            [
                'portfolio_name' => 'Moda Kitchen and Bath',
                'page_route' => 'our-work/moda-kitchen-and-bath',
                'page_title' => 'Moda Kitchen and Bath',
                'thumbnail' => 'portfolios/moda-kitchen-and-bath-mockup.jpg',
                'meta_og_image' => 'portfolios/moda-kitchen-thumb.png',
            ],
            [
                'portfolio_name' => 'BoxStar Movers',
                'page_route' => 'our-work/boxstar-movers',
                'page_title' => 'BoxStar Movers',
                'thumbnail' => 'portfolios/boxstar-movers-mockup.jpg',
                'meta_og_image' => 'portfolios/boxstar-movers-thumb.png',
            ],
            [
                'portfolio_name' => 'Miran Motors',
                'page_route' => 'our-work/miran-motors',
                'page_title' => 'Miran Motors',
                'thumbnail' => 'portfolios/miran-motors-mockup.jpg',
                'meta_og_image' => 'portfolios/miran-motors-thumb.png',
            ],
        ];

        $now = now();
        foreach ($rows as $row) {
            $exists = DB::table('portfolios')->where('page_route', $row['page_route'])->exists();
            $payload = $row + [
                'status' => 1,
                'is_slider_show' => 1,
                'categories' => null,
                'page_meta_tags' => null,
                'created_by' => 1,
                'updated_by' => 1,
                'updated_at' => $now,
            ];
            if ($exists) {
                DB::table('portfolios')->where('page_route', $row['page_route'])->update($payload);
            } else {
                $payload['created_at'] = $now;
                DB::table('portfolios')->insert($payload);
            }
        }
    }

    public function down()
    {
        if (!Schema::hasTable('portfolios')) {
            return;
        }
        DB::table('portfolios')->whereIn('page_route', [
            'our-work/topstar-air-pros',
            'our-work/security-locksmith-okc',
            'our-work/moda-kitchen-and-bath',
            'our-work/boxstar-movers',
            'our-work/miran-motors',
        ])->delete();
    }
}
