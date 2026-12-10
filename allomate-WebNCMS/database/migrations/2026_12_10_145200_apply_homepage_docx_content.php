<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ApplyHomepageDocxContent extends Migration
{
    public function up()
    {
        if (Schema::hasTable('services')) {
            $updates = [
                2 => [
                    'sort_order' => 1,
                    'service_name' => 'Local SEO',
                    'description' => 'Help nearby customers discover your business when they search for the services you offer. We focus on local search visibility, relevant search terms, and the signals that help your business compete in its service area.',
                ],
                3 => [
                    'sort_order' => 2,
                    'service_name' => 'Google Ads & PPC',
                    'description' => 'Reach people actively looking for your services with targeted paid campaigns. Build a more focused advertising strategy around relevant searches, locations, and customer intent.',
                ],
                1 => [
                    'sort_order' => 3,
                    'service_name' => 'Website Design & Development',
                    'description' => 'Give potential customers a reason to trust your business and take the next step. We build clear, user-friendly websites designed around your services, your audience, and conversions.',
                ],
                6 => [
                    'sort_order' => 4,
                    'service_name' => 'Google Business Profile Optimization',
                    'description' => 'Improve how your business appears in local search and Google Maps. Strengthen your business profile with accurate information, relevant services, and a better customer experience.',
                ],
                4 => [
                    'sort_order' => 5,
                    'service_name' => 'Social Media Marketing',
                    'description' => 'Build a consistent presence where your audience spends time. Use relevant content and purposeful social media activity to strengthen awareness and keep your business visible.',
                ],
                5 => [
                    'sort_order' => 6,
                    'service_name' => 'Branding & Creative Design',
                    'description' => 'Create a more consistent and recognizable brand across your digital touchpoints. From visual assets to marketing creatives, make every interaction feel connected to your business.',
                ],
                7 => ['sort_order' => 7],
                8 => ['sort_order' => 8],
            ];

            foreach ($updates as $id => $data) {
                DB::table('services')->where('id', $id)->update($data + ['updated_at' => now()]);
            }
        }

        if (Schema::hasTable('testimonials')) {
            DB::table('testimonials')->update(['status' => 0, 'updated_at' => now()]);
        }

        if (!Schema::hasTable('home')) {
            return;
        }

        $payload = [
            'heading_1' => 'Ads and Websites That Turn Clicks Into Clients.',
            'heading_2' => 'Your next customer is already searching. Make sure they find your business, trust what they see, and know exactly how to get in touch.',
            'hero_cta_primary' => 'Book a Growth Call',
            'hero_cta_secondary' => 'Explore Our Services',
            'large_heading' => 'Digital Marketing for Businesses Ready to Grow.',
            'paragraph' => 'Growing a local business online takes more than having a website or running a few ads. It takes a connected approach to getting found, earning trust, and turning interest into action.',
            'about_eyebrow' => 'Get to Know Dott Scale',
            'award_heading' => 'More About Dott Scale',
            'services_eyebrow' => 'What We Do',
            'services_heading' => 'Digital Marketing Services for Austin Businesses',
            'why_eyebrow' => 'A Different Kind of Growth Partner',
            'why_heading' => 'A Growth Partner, Not Just Another Marketing Agency.',
            'process_eyebrow' => 'Our Approach',
            'process_heading' => 'A Clearer Process. A Smarter Way to Grow.',
            'industries_eyebrow' => 'Who We Work With',
            'industries_heading' => 'Digital Growth for Businesses That Serve Local Customers.',
            'visibility_eyebrow' => 'Be Visible When It Matters',
            'visibility_heading' => 'Get Found Where Austin Customers Are Searching.',
            'visibility_cta_text' => 'Improve Your Local Visibility',
            'cta_heading' => 'Ready to Turn More Searches Into Business Opportunities?',
            'cta_paragraph' => "Your next stage of growth starts with understanding what's working, what's missing, and where the best opportunities are.",
            'cta_primary_text' => 'Book a Strategy Call',
            'cta_secondary_text' => 'Contact Our Team',
            'updated_at' => now(),
        ];

        $cols = Schema::getColumnListing('home');
        $payload = array_intersect_key($payload, array_flip($cols));
        DB::table('home')->update($payload);
    }

    public function down()
    {
        // content migration; no automatic rollback
    }
}
