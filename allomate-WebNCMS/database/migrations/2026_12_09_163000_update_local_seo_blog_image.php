<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UpdateLocalSeoBlogImage extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('blogs')) {
            return;
        }

        DB::table('blogs')
            ->where('slug', 'local-seo-austin-map-pack-guide')
            ->orWhere('page_slug', 'local-seo-austin-map-pack-guide')
            ->update([
                'image' => '/images/blogs/ds-local-seo.jpg',
                'cover_image' => '/images/blogs/ds-local-seo.jpg',
                'updated_at' => now(),
            ]);
    }

    public function down()
    {
        // no-op
    }
}
