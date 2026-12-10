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
            'our-work/smoknic',
            'our-work/disposable-vaping',
            'our-work/danpak',
            'our-work/iron-horse-residential',
            'our-work/al-khair-distribution',
            'our-work/astorion',
            'our-work/masaj',
            'our-work/picpax',
            'our-work/h-shippers',
            'our-work/pocket-help',
        ])->delete();
    }

    public function down()
    {
        // intentionally empty
    }
}
