<?php

namespace App\Providers;

use App\ControllersList;
use App\Models\AboutUs;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Organization;
use App\Models\OrganizationLocation;

use App\Models\SecondaryServices;
use App\Models\SubSecondaryServices;
use App\Models\Home;
use DB;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\OpenGraph;
use Artesaos\SEOTools\Facades\TwitterCard;
use Artesaos\SEOTools\Facades\JsonLd;
use Artesaos\SEOTools\Facades\JsonLdMulti;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Facades\Schema;
use stdClass;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
        $this->app->bind('path.public', function () {
            return base_path() . '/public_html';
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        if ($this->app->runningInConsole()) {
            return;
        }

        $navServices = Schema::hasTable('services')
            ? \App\Models\Service::where('status', 1)->orderBy('sort_order')->orderBy('id')->get()
            : collect();
        $blockedPortfolioRoutes = [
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
        ];
        $navPortfolios = Schema::hasTable('portfolios')
            ? \App\Models\Portfolio::where('status', 1)
                ->whereNotIn('page_route', $blockedPortfolioRoutes)
                ->orderBy('id')
                ->get()
            : collect();
        View::share(compact('navServices', 'navPortfolios'));

        $general_pages = collect();

        $organization = Organization::first();
        $page_meta = null;
        $webdata = null;
        $route = $this->app->request->getRequestUri();
        $current_route = str_replace("/", "", $route);
        $cmsroute = substr($route, 0, 6);
        $blogroute = explode('/', $route);

        $websiteroutes = [
            'privacy-policy' => 'static_pages',
            'terms-of-use' => 'static_pages',
        ];

        // Get Blog Title
        $prefix = "/blogs/blog-details/";
        $index = strpos($route, $prefix) + strlen($prefix);
        $blog_title = "";
        if (($blogroute[1] == "blogs" && isset($blogroute[2]) && $blogroute[2] == "blog-details" && isset($blogroute[3]))) {
            $blog_title = $blogroute[3];
        } else if ($blogroute != '' && $blogroute[1] == "career" && isset($blogroute[2])) {
            $blog_title = $blogroute[2];
        }
        error_reporting(0);
        if (in_array($current_route, array_keys($websiteroutes)) && strtolower($this->app->request->getMethod()) == 'get') {
            ;
            if ($current_route == 'privacy-policy') {
                $webdata = DB::table($websiteroutes[$current_route])->where('page_id', '1')->first(['page_meta_tags', 'meta_og_image']);
                $webdata->is_indexable = 1;
                $webdata->is_followable = 1;
                $page_meta = json_decode(@$webdata->page_meta_tags);
            } elseif ($current_route == 'terms-of-use') {
                $webdata = DB::table($websiteroutes[$current_route])->where('page_id', '2')->first(['page_meta_tags', 'meta_og_image']);
                $page_meta = json_decode(@$webdata->page_meta_tags);
            } else {
                $webdata = DB::table(@$websiteroutes[$current_route])->first(['page_meta_tags', 'meta_og_image']);
                if ($webdata) {
                    $page_meta = json_decode(@$webdata->page_meta_tags);
                }

            }
        } elseif ($blogroute[1] == "blogs" && isset($blogroute[2]) && $blogroute[2] == "blog-details" && isset($blogroute[3])) {
            $webdata = DB::table('blogs')->where('slug', $blog_title)->first(['title', 'page_meta_tags', 'meta_og_image']);
            if ($webdata) {
                $page_meta = json_decode(@$webdata->page_meta_tags);
            }

        } else if ($blogroute[1] == 'career' && isset($blogroute[2])) {
            $webdata = DB::table('careers')->where('slug', $blogroute[2])->first(['title', 'page_meta_tags', 'meta_og_image']);

            $page_meta = json_decode(@$webdata->page_meta_tags);
        } elseif ($cmsroute != '/admin' && $current_route != 'login' && $current_route != 'mylogin' && $current_route != 'logout' && $blogroute[1] != "blogs" && !isset($blogroute[2])) {
            if ($current_route == "") {
                $route = "/home";
            }
            $webdata = null;
            $page_meta_array = json_decode(@$webdata->page_meta_tags, true);
            $page_meta = is_array($page_meta_array) && count($page_meta_array) > 0 ? (object) $page_meta_array[0] : (object) [];
            if ($page_meta) {
                $page_meta->meta_og_image = $webdata->meta_og_image;
                $page_meta->is_followable = $webdata->is_followable;
                $page_meta->is_indexable = $webdata->is_indexable;
                $page_meta->title = $webdata->title;
            }
        }
        $default_tags = json_decode(@$organization->page_meta_tags);
        $og_image = isset($page_meta->meta_og_image) && $page_meta->meta_og_image != ''
            ? url('/storage/' . $page_meta->meta_og_image)
            : ($default_tags->meta_og_image ? $default_tags->meta_og_image : '/images/dottscale-logo-alt.png');

        OpenGraph::addImage($og_image, ['height' => 1000, 'width' => 1000]);
        $meta_structure_tags = $page_meta->meta_structure_tags;
        OpenGraph::setDescription(
            isset($page_meta->meta_og_description)
                ? $page_meta->meta_og_description
                : (isset($default_tags->meta_og_description)
                    ? $default_tags->meta_og_description
                    : 'Your technology success partner for local SEO, paid ads, web design, and digital marketing that drives real leads.')
        );

        SEOMeta::setDescription(
            $page_meta->meta_description ??
            $page_meta->meta_content_description ??
            $default_tags->meta_description ??
            'DottScale helps local businesses get found on Google and grow with SEO, Google Ads, websites, and social media marketing.'
        )->addKeyword(
            $page_meta->meta_keywords ??
            $page_meta->meta_content_keywords ??
            $default_tags->meta_keywords
        );

        if ($blogroute != '' && $blogroute[1] == "blogs" && isset($blogroute[2]) && $blogroute[2] == "blog-details") {
            SEOTools::setCanonical(env('WEB_URL') . ($blogroute[1] . '/' . $blogroute[2] . '/' . $blogroute[3]));
        } else if ($blogroute != '' && $blogroute[1] == "career" && isset($blogroute[2])) {
            SEOTools::setCanonical(env('WEB_URL') . ($blogroute[1] . '/' . $blogroute[2]));
        } else {
            SEOTools::setCanonical(env('WEB_URL') . ($current_route != '' ? '/' . $current_route : ''));
        }

        SEOMeta::addMeta('article:publisher', $organization->fb_link);

        $robotsContent = '';
        if (env('APP_ENV') === 'production') {
            if (isset($page_meta->is_indexable) && isset($page_meta->is_followable)) {
                $robotsContent = $page_meta->is_indexable == 0 ? 'noindex, ' : 'index, ';
                $robotsContent .= $page_meta->is_followable == 0 ? 'nofollow' : 'follow';
            } else {
                if (isset($default_tags->is_indexable) && isset($default_tags->is_followable)) {
                    $robotsContent = $page_meta->is_indexable == 0 ? 'noindex, ' : 'index, ';
                    $robotsContent .= $page_meta->is_followable == 0 ? 'nofollow' : 'follow';
                } else {
                    $robotsContent = 'noindex, nofollow';
                }
            }
        } else {
            $robotsContent = 'noindex, nofollow';
        }
        SEOMeta::setRobots($robotsContent);
        SEOTools::opengraph()->addProperty('type', 'website');
        if ($current_route != '' && $blog_title == '') {
            $page_title = ucwords(str_replace(['-'], ' ', $current_route));
            $title = $webdata->title ?? ($current_route ? $page_title : 'DottScale | Boost Your Digital Impact');
            SEOMeta::setTitle($title);
        } else if (!$blog_title == '') {
            $blog_title = ucwords(str_replace(['-'], ' ', $blog_title));
            SEOMeta::setTitle($blog_title);
        } else {
            $page_title = ucwords(str_replace('-', ' ', $current_route));
            SEOMeta::setTitle($webdata->title ? $webdata->title : ($current_route ? $page_title : 'DottScale | Boost Your Digital Impact'));
        }

        TwitterCard::setTitle(
            $webdata->title != '' && $webdata->title
                ? $webdata->title
                : ($current_route ? $current_route : 'DottScale | Boost Your Digital Impact')
        );

        TwitterCard::setDescription(
            $page_meta && $page_meta->meta_og_description
                ? $page_meta->meta_og_description
                : ($default_tags && $default_tags->meta_content_description
                    ? $default_tags->meta_og_description
                    : 'Your technology success partner for local SEO, paid ads, web design, and digital marketing that drives real leads.')
        );

        if ($organization->twitter_link) {
            TwitterCard::setSite($organization->twitter_link);
            TwitterCard::addValue('creator', $organization->twitter_link);
        }

        TwitterCard::addValue('image',
            $page_meta->meta_og_image
                ? url('/storage/' . $page_meta->meta_og_image)
                : ($default_tags->meta_og_image
                    ? url('/storage/' . $default_tags->meta_og_image)
                    : url('/images/dottscale-logo-alt.png'))
        );

        TwitterCard::addValue('label1', 'Time to read');
        TwitterCard::addValue('data1', 'Less than a minute');

        $imagePath = $page_meta->meta_og_image
            ? url('/storage/' . $page_meta->meta_og_image)
            : ($default_tags->meta_og_image
                ? url('/storage/' . $default_tags->meta_og_image)
                : url('/images/dottscale-logo-alt.png'));

        $imageInfo = pathinfo($imagePath);
        $extension = isset($imageInfo['extension']) ? $imageInfo['extension'] : 'png';

        SEOTools::opengraph()->addProperty('image:alt', 'DottScale');
        SEOTools::opengraph()->addProperty('image:type', 'image/' . $extension);

        app('view')->composer('layouts.app', function ($view) {
            $action = app('request')->route() ? app('request')->route()->getAction() : ['controller' => 'HomeController@index'];
            $controller = class_basename($action['controller'] ?? 'HomeController@index');
            if (str_contains($controller, '@')) {
                list($controller, $action) = explode('@', $controller);
            } else {
                $action = 'index';
            }

            $userPermissions = ['admin/index', 'admin/profile'];
            $allControllers = Schema::hasTable('controllers')
                ? ControllersList::orderBy('parent_module_priority')->get()
                : collect();
            $guard = GetActiveGuardDetail();
            $loginId = $guard->id ?? null;

            if (Auth::guard('web')->check()) {
                if (($guard->super ?? 0) == 1) {
                    foreach ($allControllers as $controllers) {
                        if ($controllers->controller != 'index') {
                            $userPermissions[] = 'admin/' . $controllers->controller;
                        }
                    }
                } elseif ($loginId) {
                    $objects = FacadesDB::table('access_rights')->select('controller_right')->where('admin_id', $loginId)->get();
                    foreach ($objects as $object) {
                        $userPermissions[] = 'admin/' . $object->controller_right;
                    }
                }
            }

            $isWeb = $guard->is_web ?? 1;
            $view->with(compact(
                'controller',
                'action',
                'userPermissions',
                'allControllers',
                'organization',
                'general_pages',
                'page_meta',
                'webdata',
                'isWeb',
            ) + [
                'notif_data' => $notif_data ?? collect(),
                'all_notifications' => $all_notifications ?? collect(),
                'primary_services' => $primary_services ?? collect(),
                'home_blade_data' => $home_blade_data ?? null,
                'customersFromProvider' => $customersFromProvider ?? collect(),
                'empsForCentralizedTask' => $empsForCentralizedTask ?? collect(),
            ]);
        });

        if (in_array($_SERVER['HTTP_HOST'] ?? '', ['localhost', '127.0.0.1', '127.0.0.1:8000']) || in_array($_SERVER['HTTP_HOST'] ?? '', [env('WEB_URL', 'demo.demo.allomate.solutions'), env('WEB_URL', 'demo.allomate.solutions'), 'www.demo.allomate.solutions'])) {
            $tagManager = DB::table('gateways')->whereRaw("section = 'tag_manager' AND type = 'googleTag' AND status = 'active'")->first();
            $tagManagerHeader = "";
            $tagManagerBody = "";
            if ($tagManager) {
                $detailManager = JSON_decode($tagManager->setting);
                $liveDetailTag = $detailManager->live;
                $tagManagerHeader = $liveDetailTag->google_tag_header;
                $tagManagerBody = $liveDetailTag->google_tag_body;
            } else {
                $tagManagerHeader = "";
                $tagManagerBody = "";
            }
            View::share([
                'general_pages' => $general_pages,
                'page_meta' => $page_meta,
                'webdata' => $webdata,
                'meta_structure_tags' => $meta_structure_tags,
                'tagManagerHeader' => $tagManagerHeader,
                'tagManagerBody' => $tagManagerBody
            ]);
        } elseif (in_array($_SERVER['HTTP_HOST'], ['localhost', '127.0.0.1', '127.0.0.1:8002']) || in_array($_SERVER['HTTP_HOST'], [env('INVESTOR_URL', 'investor.demo.allomate.solutions'), 'www.investor.demo.allomate.solutions'])) {
            app('view')->composer('layouts.investor-app', function ($view) {
                $action = app('request')->route()->getAction();


                $controller = class_basename($action['controller']);
                list($controller, $action) = explode('@', $controller);
                $userPermissions = array();
                $allControllers = ControllersList::orderBy('parent_module_priority')->get();
                $loginId = GetActiveGuardDetail()->id; {
                    $userPermissions[] = 'admin/index';
                    if (Auth::guard('investor')->check()) {
                        $userPermissions[] = "admin/reports";
                        $userPermissions[] = "admin/profile";
                        $objects = FacadesDB::table('access_rights')->select('controller_right')->where('investor_id', $loginId)->get();
                    }
                    foreach ($objects as $object) {
                        $userPermissions[] = 'investor/' . $object->controller_right;
                    }
                }
                $isWeb = GetActiveGuardDetail()->is_web;
                $view->with(compact(
                    'controller',
                    'action',
                    'userPermissions',
                    'notif_data',
                    'all_notifications',
                    'allControllers',
                    'primary_services',
                    'organization',
                    'home_blade_data',
                    'general_pages',
                    'page_meta',
                    'webdata',
                    'customersFromProvider',
                    'empsForCentralizedTask',
                    'isWeb',
                ));
            });
        }
    }
}
