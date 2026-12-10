<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PurgeAllomateBlogsAndSeedCategories extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('blogs')) {
            return;
        }

        // Remove leftover Allomate / Khan Law blog content and images
        DB::table('blogs')
            ->where(function ($q) {
                $q->where('image', 'like', 'blog-images/%')
                    ->orWhere('image', 'like', '%/blog-images/%')
                    ->orWhere('after_header_image', 'like', 'blog-images/%')
                    ->orWhere('cover_image', 'like', 'blog-images/%')
                    ->orWhere('title', 'like', '%Khan%')
                    ->orWhere('title', 'like', '%Allomate%')
                    ->orWhere('slug', 'like', '%lawyer%')
                    ->orWhere('slug', 'like', '%divorce%')
                    ->orWhere('slug', 'like', '%real-estate%')
                    ->orWhere('slug', 'like', '%mortgage%')
                    ->orWhere('slug', 'like', '%title-transfer%')
                    ->orWhere('slug', 'like', '%custody%')
                    ->orWhere('slug', 'like', '%separation%')
                    ->orWhere('blog_details', 'like', '%Khan Law%')
                    ->orWhere('blog_details', 'like', '%Allomate%');
            })
            ->delete();

        if (!Schema::hasTable('blog_categories')) {
            return;
        }

        $categories = [
            'Website Design & Development',
            'Local SEO',
            'PPC Advertising',
            'Social Media Marketing',
            'Graphic Design & Branding',
            'Google Business Profile',
            'Reputation Management',
            'AI Automation',
        ];

        foreach ($categories as $name) {
            $exists = DB::table('blog_categories')->where('service_name', $name)->exists();
            if ($exists) {
                DB::table('blog_categories')->where('service_name', $name)->update([
                    'publish' => 1,
                    'updated_at' => now(),
                ]);
            } else {
                $row = [
                    'service_name' => $name,
                    'publish' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                if (Schema::hasColumn('blog_categories', 'created_by')) {
                    $row['created_by'] = 1;
                }
                DB::table('blog_categories')->insert($row);
            }
        }

        $cat = function (string $name) {
            return (int) DB::table('blog_categories')->where('service_name', $name)->value('id');
        };

        $dottscale = [
            'local-seo-checklist-for-service-businesses-2026' => [
                'category' => 'Local SEO',
                'image' => '/images/blogs/ds-local-seo.jpg',
            ],
            'google-ads-that-bring-buyers-not-just-clicks' => [
                'category' => 'PPC Advertising',
                'image' => '/images/blogs/ds-ppc.webp',
            ],
            'website-design-that-turns-visitors-into-leads' => [
                'category' => 'Website Design & Development',
                'image' => '/images/blogs/ds-web.jpg',
            ],
            'reputation-management-win-trust-before-the-first-call' => [
                'category' => 'Reputation Management',
                'image' => '/images/blogs/ds-thumb-seo.webp',
            ],
            'social-media-that-supports-seo-and-sales' => [
                'category' => 'Social Media Marketing',
                'image' => '/images/blogs/ds-social.jpg',
            ],
            'how-us-local-businesses-scale-with-dottscale' => [
                'category' => 'Local SEO',
                'image' => '/images/blogs/featured-img-listing-1504x550.webp',
            ],
            'local-seo-austin-map-pack-guide' => [
                'category' => 'Local SEO',
                'image' => '/images/blogs/ds-local-seo.jpg',
            ],
            'google-ads-cost-per-lead-austin' => [
                'category' => 'PPC Advertising',
                'image' => '/images/blogs/ds-thumb-ppc.webp',
            ],
            'ai-automation-for-local-businesses' => [
                'category' => 'AI Automation',
                'image' => '/images/blogs/ds-thumb-ai.webp',
            ],
            'website-design-that-converts-calls' => [
                'category' => 'Website Design & Development',
                'image' => '/images/blogs/ds-web.jpg',
            ],
            'social-media-marketing-that-supports-sales' => [
                'category' => 'Social Media Marketing',
                'image' => '/images/blogs/ds-social.jpg',
            ],
            'graphic-design-branding-for-local-trust' => [
                'category' => 'Graphic Design & Branding',
                'image' => '/images/blogs/ds-brand.jpg',
            ],
            'google-business-profile-optimization-austin' => [
                'category' => 'Google Business Profile',
                'image' => '/images/blogs/ds-gbp.jpg',
            ],
            'reputation-management-more-reviews' => [
                'category' => 'Reputation Management',
                'image' => '/images/blogs/ds-thumb-seo.webp',
            ],
        ];

        foreach ($dottscale as $slug => $meta) {
            $categoryId = $cat($meta['category']);
            $payload = [
                'published' => '1',
                'blog_category_id' => $categoryId ?: null,
                'image' => $meta['image'],
                'updated_at' => now(),
            ];
            if (Schema::hasColumn('blogs', 'after_header_image')) {
                $payload['after_header_image'] = $meta['image'];
            }
            if (Schema::hasColumn('blogs', 'cover_image')) {
                $payload['cover_image'] = $meta['image'];
            }
            DB::table('blogs')->where('slug', $slug)->update($payload);
        }

        // Any remaining non-DottScale published rows: unpublish
        DB::table('blogs')
            ->where('published', '1')
            ->where(function ($q) {
                $q->whereNull('image')
                    ->orWhere('image', 'not like', '/images/%');
            })
            ->update(['published' => '0', 'updated_at' => now()]);
    }

    public function down()
    {
        // irreversible content purge
    }
}
