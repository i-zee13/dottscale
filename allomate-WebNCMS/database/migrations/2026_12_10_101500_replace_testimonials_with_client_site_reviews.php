<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ReplaceTestimonialsWithClientSiteReviews extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('testimonials')) {
            return;
        }

        DB::table('testimonials')->delete();

        $now = now();
        $items = [
            [
                'author_name' => 'Jason Rice',
                'author_description' => 'Local Guide',
                'review_content' => 'Great experience with Dott Scale! Professional team and excellent service. Highly recommended!',
                'rating' => 5,
            ],
            [
                'author_name' => 'Akhunzada',
                'author_description' => 'Owner, V-Fix Phone Repair',
                'review_content' => 'Our Berkeley phone repair shop needed a site that makes screen and battery repairs easy to find. DottScale built a clean, mobile-first website that turns searchers into calls and walk-ins.',
                'rating' => 5,
            ],
            [
                'author_name' => 'Owen Richards',
                'author_description' => 'Owner, Tywi Valley Paving',
                'review_content' => 'As a family-run paving company in Swansea, we needed a website that shows finished driveways and makes free quotes simple. DottScale delivered exactly that — clear services, trust signals, and leads.',
                'rating' => 5,
            ],
            [
                'author_name' => 'Marcus Hale',
                'author_description' => 'Owner, Affordable Towing',
                'review_content' => 'When people need a tow in Sacramento, they search fast on their phone. DottScale gave us a site built for that moment — clear coverage, strong CTAs, and a professional look that matches the work we do.',
                'rating' => 5,
            ],
            [
                'author_name' => 'Daniel Ortiz',
                'author_description' => 'Owner, Top Star Air Pros',
                'review_content' => 'Our air duct and HVAC site finally explains every service the way Houston homeowners search. Calls are clearer, the pages look trustworthy, and the team kept everything practical.',
                'rating' => 5,
            ],
            [
                'author_name' => 'Elena Brooks',
                'author_description' => 'Owner, Moda Kitchen and Bath',
                'review_content' => 'We wanted a website that feels as refined as our kitchen and bath work. DottScale nailed the design, layout, and lead flow without making it complicated for our team.',
                'rating' => 5,
            ],
            [
                'author_name' => 'Ryan Cole',
                'author_description' => 'Owner, BoxStar Movers',
                'review_content' => 'Moving companies live and die by phone calls. DottScale built a fast site with clear services and booking paths — it looks sharp and it helps us convert the traffic we already pay for.',
                'rating' => 5,
            ],
        ];

        foreach ($items as $item) {
            DB::table('testimonials')->insert($item + [
                'review_type' => 1,
                'status' => 1,
                'user_image' => null,
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down()
    {
        // no-op
    }
}
