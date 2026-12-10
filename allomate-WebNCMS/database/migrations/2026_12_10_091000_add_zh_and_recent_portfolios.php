<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class AddZhAndRecentPortfolios extends Migration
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
            "affordable-towing-logo.png",
            "affordable-towing-thumb.png",
            "clickronix-logo.png",
            "clickronix-thumb.png",
            "emdify-logo.jpg",
            "emdify-thumb.jpg",
            "it-firm-logo.jpg",
            "it-firm-thumb.jpg",
            "miami-rental-logo.png",
            "miami-rental-thumb.png",
            "pixis-logo.png",
            "pixis-thumb.png",
            "protego-ai-logo.png",
            "protego-ai-thumb.png",
            "safir-tech-logo.png",
            "safir-tech-thumb.png",
            "sellerfuse-logo.png",
            "sellerfuse-thumb.png",
            "storeeo-pos-logo.jpg",
            "storeeo-pos-thumb.jpg",
            "tywi-valley-paving-logo.jpg",
            "tywi-valley-paving-thumb.jpg",
            "v-fix-phone-repair-logo.webp",
            "v-fix-phone-repair-thumb.webp"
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
                'portfolio_name' => "V-Fix Phone Repair",
                'page_route' => "our-work/v-fix-phone-repair",
                'page_title' => "Phone Repair",
                'thumbnail' => "portfolios/v-fix-phone-repair-thumb.webp",
                'meta_og_image' => "portfolios/v-fix-phone-repair-logo.webp",
            ],
            [
                'portfolio_name' => "Tywi Valley Paving",
                'page_route' => "our-work/tywi-valley-paving",
                'page_title' => "Driveways & Paving",
                'thumbnail' => "portfolios/tywi-valley-paving-thumb.jpg",
                'meta_og_image' => "portfolios/tywi-valley-paving-logo.jpg",
            ],
            [
                'portfolio_name' => "Affordable Towing",
                'page_route' => "our-work/affordable-towing",
                'page_title' => "Towing & Roadside",
                'thumbnail' => "portfolios/affordable-towing-thumb.png",
                'meta_og_image' => "portfolios/affordable-towing-logo.png",
            ],
            [
                'portfolio_name' => "Emdify",
                'page_route' => "our-work/emdify",
                'page_title' => "Business Website",
                'thumbnail' => "portfolios/emdify-thumb.jpg",
                'meta_og_image' => "portfolios/emdify-logo.jpg",
            ],
            [
                'portfolio_name' => "IT FIRM Solutions",
                'page_route' => "our-work/it-firm",
                'page_title' => "Business Website",
                'thumbnail' => "portfolios/it-firm-thumb.jpg",
                'meta_og_image' => "portfolios/it-firm-logo.jpg",
            ],
            [
                'portfolio_name' => "Storeeo POS",
                'page_route' => "our-work/storeeo-pos",
                'page_title' => "SaaS / POS",
                'thumbnail' => "portfolios/storeeo-pos-thumb.jpg",
                'meta_og_image' => "portfolios/storeeo-pos-logo.jpg",
            ],
            [
                'portfolio_name' => "Safir Tech",
                'page_route' => "our-work/safir-tech",
                'page_title' => "IT Services",
                'thumbnail' => "portfolios/safir-tech-thumb.png",
                'meta_og_image' => "portfolios/safir-tech-logo.png",
            ],
            [
                'portfolio_name' => "Miami Rental",
                'page_route' => "our-work/miami-rental",
                'page_title' => "Luxury Rentals",
                'thumbnail' => "portfolios/miami-rental-thumb.png",
                'meta_og_image' => "portfolios/miami-rental-logo.png",
            ],
            [
                'portfolio_name' => "Pixis",
                'page_route' => "our-work/pixis",
                'page_title' => "AI SaaS",
                'thumbnail' => "portfolios/pixis-thumb.png",
                'meta_og_image' => "portfolios/pixis-logo.png",
            ],
            [
                'portfolio_name' => "Clickronix",
                'page_route' => "our-work/clickronix",
                'page_title' => "SaaS Platform",
                'thumbnail' => "portfolios/clickronix-thumb.png",
                'meta_og_image' => "portfolios/clickronix-logo.png",
            ],
            [
                'portfolio_name' => "Sellerfuse",
                'page_route' => "our-work/sellerfuse",
                'page_title' => "Amazon SP-API",
                'thumbnail' => "portfolios/sellerfuse-thumb.png",
                'meta_og_image' => "portfolios/sellerfuse-logo.png",
            ],
            [
                'portfolio_name' => "Protego AI",
                'page_route' => "our-work/protego-ai",
                'page_title' => "Amazon SP-API",
                'thumbnail' => "portfolios/protego-ai-thumb.png",
                'meta_og_image' => "portfolios/protego-ai-logo.png",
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
        DB::table('portfolios')->whereIn('page_route', ["our-work/v-fix-phone-repair", "our-work/tywi-valley-paving", "our-work/affordable-towing", "our-work/emdify", "our-work/it-firm", "our-work/storeeo-pos", "our-work/safir-tech", "our-work/miami-rental", "our-work/pixis", "our-work/clickronix", "our-work/sellerfuse", "our-work/protego-ai"])->delete();
    }
}
