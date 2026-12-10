<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RemoveAllomateStoreeoPixisPortfolios extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('portfolios')) {
            return;
        }

        DB::table('portfolios')->whereIn('page_route', [
            'our-work/khan-law',
            'our-work/vape-suite',
            'our-work/bni-inks',
            'our-work/source-code-academia',
            'our-work/green-earth-recyling',
            'our-work/psl',
            'our-work/storeeo-pos',
            'our-work/pixis',
        ])->delete();
    }

    public function down()
    {
        // intentionally empty
    }
}
