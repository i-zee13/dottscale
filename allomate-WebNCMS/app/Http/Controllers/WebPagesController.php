<?php

namespace App\Http\Controllers;

use App\Models\AboutUs;
use App\Models\BlogCategory;
use App\Models\Staff;
use App\Models\Blogs;
use App\Models\City;
use App\Models\ClientReviews;
use App\Models\ContactForm;
use App\Models\ContactUs;
use App\Models\Faqs;
use App\Models\FooterPageContent;
use App\Models\PrContactForm;
use App\Models\StaticPages;
use App\Models\SubscribersList;
use Illuminate\Http\Request;
use DB;
use Carbon\Carbon;
use DateTime;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;

class WebPagesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getFrontEndIndexPage()
    {

        if ((in_array($_SERVER['HTTP_HOST'], ['localhost', '127.0.0.1', '127.0.0.1:8001', 'www.demo.crm.allomate.solutions', env('ADMIN_URL', 'demo.crm.allomate.solutions')])) && (Route::currentRouteName() == null || Route::currentRouteName() == 'home')
        ) {
            if (!Auth::guard('web')->check()) {
                return redirect(route('login'));
            } else {
                return redirect(route('index'));
            }
        }
        return view('frontend.home');
    }

    public function getFrontEndAboutusPage()
    {
        $data    =   AboutUs::first();
        $staff   =   Staff::all();
        return view("who-we-are", compact('data', 'staff'));
    }
    public function getClientsLogo(){
        $data = DB::table('client_logos')->orderBy('sequence', 'ASC')->get();
        return response()->JSON([
            'data'       =>  $data,
            'status'     =>  'success',
        ]);
    }
    public function getFrontEndBlogsPage()
    {
        $hasCategories = \Illuminate\Support\Facades\Schema::hasTable('blog_categories');
        $services = $hasCategories
            ? BlogCategory::where('publish', '1')
                ->whereIn('id', function ($query) {
                    $query->select('blog_category_id')
                        ->from('blogs')
                        ->where('published', '1')
                        ->whereNotNull('blog_category_id');
                })
                ->get()
            : collect();

        $query = Blogs::where('blogs.published', '1')->orderBy('blogs.id', 'DESC');
        if ($hasCategories) {
            $query->leftJoin('blog_categories', 'blog_categories.id', '=', 'blogs.blog_category_id')
                ->selectRaw('blogs.title,
                    blogs.short_description,
                    DATE_FORMAT(blogs.blog_date,"%d %b, %Y") as date,
                    blogs.blog_date,
                    blogs.slug,
                    blogs.blog_details,
                    blogs.blog_category_id,
                    blogs.image,
                    blogs.after_header_image,
                    blog_categories.service_name as category_name');
        } else {
            $query->selectRaw('blogs.title,
                blogs.short_description,
                DATE_FORMAT(blogs.blog_date,"%d %b, %Y") as date,
                blogs.blog_date,
                blogs.slug,
                blogs.blog_details,
                blogs.blog_category_id,
                blogs.image,
                blogs.after_header_image,
                NULL as category_name');
        }
        $all_blogs = $query->orderBy('blog_date', 'DESC')->get()->map(function ($blog) {
            $img = $blog->after_header_image ?: $blog->image;
            if ($img && !str_starts_with($img, 'http') && !str_starts_with($img, '/')) {
                $img = '/storage/' . ltrim($img, '/');
            }
            $img = $img ?: '/images/blogs/ds-thumb-seo.webp';
            $blog->after_header_image = $img;
            $blog->image = $img;
            $blog->thumbnail = $img;
            $blog->featured_image = $img;
            $blog->category_name = $blog->category_name ?: 'General';
            return $blog;
        });

        return response()->JSON([
            'categories' => $services,
            'all_blogs' => $all_blogs,
        ]);
    }
    public function getFrontEndPrivacyPage()
    {
        $privacy    =   StaticPages::where('page_id', '1')->value('document');
        return view("privacy-policy", compact('privacy'));
    }
    public function getFrontEndTermsPage()
    {
        $terms_of_use    =   StaticPages::where('page_id', '2')->value('document');
        return view("terms-of-use", compact('terms_of_use'));
    }
    public function getFrontEndFaqs(Request $request)
    {
        if ($request->faqs_for) {
            $where      =   " AND faq_type = 2 AND page_id = $request->faqs_for";
        } else {
            $where      =   " AND faq_type = 1";
        }
        $faqs           =   Faqs::whereRaw("status = 1 $where")->get();
        if(collect($faqs)->count() == 0){
            $faqs       =   Faqs::whereRaw("status = 1 AND faq_type = 1")->get();
        }
        return response()->JSON([
            'faqs'      =>  $faqs
        ]);
    }
    public function blog_details($page_slug)
    {
        $blog_details = Blogs::selectRaw("blogs.*,DATE_FORMAT(blogs.blog_date,'%d %b, %Y') as pdate")
            ->where('slug', $page_slug)
            ->first();
        if (!$blog_details) {
            abort(404);
        }

        $service_name = 'General';
        if (\Illuminate\Support\Facades\Schema::hasTable('blog_categories') && !empty($blog_details->blog_category_id)) {
            $service_name = BlogCategory::where('id', $blog_details->blog_category_id)->value('service_name') ?: $service_name;
        } elseif (!empty($blog_details->tags)) {
            $service_name = trim(explode(',', $blog_details->tags)[0]) ?: $service_name;
        }

        $relatedQuery = Blogs::where('published', '1')->where('id', '!=', $blog_details->id);
        if (!empty($blog_details->blog_category_id)) {
            $relatedQuery->where('blog_category_id', $blog_details->blog_category_id);
        }
        $all_related_blogs = $relatedQuery
            ->selectRaw("blogs.*,DATE_FORMAT(blogs.blog_date,'%d %b, %Y') as pdate")
            ->limit(3)
            ->orderBy('id', 'DESC')
            ->get();

        return view('insights-details', compact(['blog_details', 'service_name', 'all_related_blogs']));
    }
    public function get_in_touch()
    {
        $all_records            =   ContactUs::first();
        return view("get-in-touch", compact(['all_records', 'services']));
    }
    public function save_contact_form(Request $request)
    {
        $validate = $this->validate($request, [
            'name'        =>  'required',
            'email'             =>  'required',
            'phone'             =>  'required',
            'message'           =>  'required',
        ]);
        $save_contact                   =   new ContactForm();
        $save_contact->name             =   $request->name;
        $save_contact->email            =   $request->email;
        $save_contact->phone            =   $request->phone;
        $save_contact->subject          =   $request->subject;
        $save_contact->message          =   $request->message;
        $save_contact->page_reference   =   $request->page_reference;
        if($save_contact->save()){
            $receiverEmail              =   DB::table('organization')->selectRaw("IFNULL(notification_received_email,'') as notification_received_email")->value('notification_received_email');
            if($receiverEmail){
                Mail::send('emails.forms.contact-form', [
                    'name'              =>  $request->name,
                    'email'             =>  $request->email,
                    'phone'             =>  $request->phone,
                    'subject'           =>  $request->subject,
                    'note'              =>  $request->message,
                ],
                function ($message) use($receiverEmail) {
                    $message->from(env('MAIL_FROM_ADDRESS', 'contact@dottscale.com'), 'DottScale');
                    $message->to($receiverEmail, 'DottScale')->subject('New Contact Form Submission - '.date('d-m-Y'));
                });
            }
        }
        return response()->JSON([
            'status'                    =>  'success',
            'msg'                       =>  'form_submit'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getFrontEndWhatWeDo()
    {
        return view("what-we-do");
    }
    public function getFrontEndTheDifference()
    {
        return view("the-differences");
    }
    public function getFrontEndServices()
    {
        $all_blogs  =   Blogs::where('published', '1')->orderBy('id', 'DESC')->get();
        return view("services", compact('all_blogs'));
    }
    public function getTestimonialsList()
    {
        $records            =   DB::table('testimonials')->WHERE('status', 1)->get();
        return response()->JSON([
            'status'        =>  'success',
            'review_record' =>  $records
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        dd($request->all());
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\AboutUs  $aboutUs
     * @return \Illuminate\Http\Response
     */
    public function show(AboutUs $aboutUs)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\AboutUs  $aboutUs
     * @return \Illuminate\Http\Response
     */
    public function edit(AboutUs $aboutUs)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\AboutUs  $aboutUs
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, AboutUs $aboutUs)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AboutUs  $aboutUs
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        $id = intval($request->id);
        if ($id) {
            FooterPageContent::find($id)->delete();
            return response()->JSON([
                'status'            =>  'success',
                'msg'               =>  'Deleted'
            ]);
        } else {
            return response()->JSON([
                'status'            =>  'error',
                'msg'               =>  'invalid id'
            ]);
        }
    }
    public function footerContent()
    {
        $pages  =  [
            (object)['title' => 'Terms of Use', 'url' => '/terms-of-use'],
            (object)['title' => 'Privacy Policy', 'url' => '/privacy-policy'],
            (object)['title' => 'Investor Login', 'url' => env('INVESTOR_URL','https://investor.demo.allomate.solutions/investor-login')]
        ];
        $new_pages_cat = collect();

            $record = FooterPageContent::all();
            $record = $record->sortBy('id')->values()->all();


        return view('admin.footer-page', compact('record', 'pages', 'new_pages_cat'));
    }
    public function saveFooterContent(Request $request)
    {

        $footer_content = $request->footer_links;
        foreach ($footer_content as $key => $content) {
            $id             =   intval($content['id']);
            $page_link      =   $content['page_link'];
            $header_title   =   $content['header_title'];
            $save           =   FooterPageContent::find($id);
            if (!$save) {
                $save       =   new FooterPageContent();
                $save->created_by = GetActiveGuardDetail()->id;
                $save->created_at = Carbon::now();
                $save->updated_by = null;
                $save->updated_at = null;
            } else {
                $save->updated_by = GetActiveGuardDetail()->id;
                $save->updated_at = Carbon::now();
            }
            $isTitleAlreadyExist  = FooterPageContent::where('header_title', $header_title)->where('id', '!=', $id)->exists();
            if ($isTitleAlreadyExist) {
                $key = $key + 1;
                return response()->json([
                    'status' => 'duplicate',
                    'msg' => "Header title at row $key is already exist in someother row",
                ]);
            }
            $save->footer_menu    = json_encode($page_link);
            $save->header_title   = $header_title;
            $save->save();
        }
        return response()->JSON([
            'status'            =>  'success',
            'msg'               =>  'content added successfully'
        ]);
    }
    public function subscribersList()
    {
        return view('admin.web-inquiries-and-subscribers-list.subscribers-list');
    }
    public function subscriberListRecords()
    {
        $records        =   SubscribersList::selectRaw("subscribers_list.*,DATE_FORMAT(subscribers_list.created_at,'%d-%m-%Y %h:%i') as subscribed_at")->orderBy('id', 'DESC')->get();
        return response()->JSON([
            'status'    =>  'success',
            'records'   =>  $records
        ]);
    }
    // saveSubscriberForm
    public function saveSubscriberForm(Request $request)
    {
        if ($request->subscriber_email) {
            $alreadySubsc   =   DB::table("subscribers_list")->whereRaw("email = '$request->subscriber_email'")->first();
            if($alreadySubsc){
                return response()->JSON([
                    'status'=>  'failed',
                    'msg'   =>  'You have already subscribed!'
                ]);
            }
            $save           =   new SubscribersList();
            $save->email    =   $request->subscriber_email;
            if ($save->save()) {
                return response()->JSON([
                    'status' =>  'success',
                    'msg'   =>  'Subscribed successfully'
                ]);
            }
        } else {
            return response()->JSON([
                'status'    =>  'error',
                'msg'       =>  'An Error occured please try again later'
            ]);
        }
    }
    public function inquiriesList()
    {
        $records    =   DB::table('contact_us_forms')->orderBy('id','DESC')->get();
        return view('admin.web-inquiries-and-subscribers-list.web-inquiries-list',compact('records'));
    }
    // public function inquiriesListRecords()
    // {
    //     $records        =   SubscribersList::selectRaw("subscribers_list.*,DATE_FORMAT(subscribers_list.created_at,'%d-%m-%Y %h:%i') as subscribed_at")->orderBy('id', 'DESC')->get();
    //     return response()->JSON([
    //         'status'    =>  'success',
    //         'records'   =>  $records
    //     ]);
    // }

    public function save_pr_contact_form(Request $request)
    {
        $validate = $this->validate($request, [
            'first_name'        =>  'required',
            'last_name'         =>  'required',
            'email'             =>  'required',
            'phone'             =>  'required',
            'notes'             =>  'required',
            'state_id'          =>  'required',
            'city_name'         =>  'required',
            'street_address'    =>  'required',
        ]);
        $city_id                        =   null;
        if($request->city_name){
            $checkCity                  =   DB::table('cities')->selectRaw("id")->whereRaw("lower(name) = lower('$request->city_name')")->first();
            if($checkCity){
                $city_id                =   $checkCity->id;
            }else{
                $save_city              =   new City();
                $save_city->name        =   $request->city_name;
                $save_city->state_id    =   $request->state_id;
                if($save_city->save()){
                    $city_id            =   $save_city->id;
                }
            }
        }
        $save_contact                   =   new PrContactForm();
        $save_contact->first_name       =   $request->first_name;
        $save_contact->last_name        =   $request->last_name;
        $save_contact->email            =   $request->email;
        $save_contact->phone_no         =   $request->phone;
        $save_contact->street_address   =   $request->street_address;
        $save_contact->city_id          =   $city_id;
        $save_contact->state_id         =   $request->state_id;
        $save_contact->zip_code         =   $request->zip_code;
        $save_contact->asking_price     =   $request->asking_price;
        $save_contact->notes            =   $request->notes;
        $save_contact->page_reference   =   $request->page_reference;
        if($save_contact->save()){
            $receiverEmail              =   DB::table('organization')->selectRaw("IFNULL(notification_received_email,'') as notification_received_email")->value('notification_received_email');
            $city_name                  =   DB::table('cities')->whereRaw("id = $city_id")->value('name');
            $state_name                 =   DB::table('states')->whereRaw("id = $request->state_id")->value('name');
            if($receiverEmail){
                Mail::send('emails.forms.property-form', [
                    'first_name'        =>  $request->first_name,
                    'last_name'         =>  $request->last_name,
                    'email'             =>  $request->email,
                    'phone'             =>  $request->phone,
                    'street_address'    =>  $request->street_address,
                    'state_name'        =>  $state_name ? $state_name : '',
                    'city_name'         =>  $city_name ? $city_name : '',
                    'zip_code'          =>  $request->zip_code,
                    'asking_price'      =>  $request->asking_price ? $request->asking_price : '',
                    'page_reference'    =>  $request->page_reference ? $request->page_reference : '',
                    'notes'             =>  $request->notes,
                ],
                function ($message) use($receiverEmail) {
                    $message->from(env('MAIL_FROM_ADDRESS', 'contact@dottscale.com'), 'DottScale');
                    $message->to($receiverEmail, 'DottScale')->subject('New SFR Property Listing Request - '.date('d-m-Y'));
                });
            }
        }
        return response()->JSON([
            'status'                    =>  'success',
            'msg'                       =>  'form_submit'
        ]);
    }
    public function getLatestBlogs()
    {
        $blogs = Blogs::where('published', '1')->latest('blog_date')->take(3)->get();
        foreach ($blogs as $i => $blog) {
            $date = new DateTime($blog->blog_date);
            $category = 'General';
            if ((int) $blog->blog_type !== 1 && \Illuminate\Support\Facades\Schema::hasTable('blog_categories') && !empty($blog->blog_category_id)) {
                $category = DB::table('blog_categories')->where('id', $blog->blog_category_id)->value('service_name') ?: $category;
            } elseif (!empty($blog->tags)) {
                $category = explode(',', $blog->tags)[0];
            }
            $blog->category = trim($category);
            $blog->blog_date = $date->format('d F Y');
            $blog->sequence = $i + 1;
            $img = $blog->cover_image ?: $blog->image;
            if ($img && !str_starts_with($img, 'http') && !str_starts_with($img, '/')) {
                $img = '/storage/' . ltrim($img, '/');
            }
            $blog->homepage_thumbnail_image = $img ?: '/images/blogs/thumbnail-blog-card-744x550.webp';
            $blog->image = $img ?: '/images/blogs/thumbnail-blog-card200x200.jpg';
            if (empty($blog->slug) && !empty($blog->page_slug)) {
                $blog->slug = $blog->page_slug;
            }
        }
        return response()->json(['blogs' => $blogs]);
    }
    public function getTestimonials()
    {
        $reviews = \Illuminate\Support\Facades\Schema::hasTable('testimonials')
            ? ClientReviews::where('status', 1)->get()
            : collect();
        return response()->json(['status' => 'success', 'reviews' => $reviews]);
    }
    public function getServices($limit = null)
    {
        $query = \App\Models\Service::where('status', 1)->orderBy('sort_order')->orderBy('id');
        if ($limit !== null && $limit !== '' && is_numeric($limit)) {
            $query->limit((int) $limit);
        }
        $services = \Illuminate\Support\Facades\Schema::hasTable('services') ? $query->get() : collect();
        return response()->json(['status' => 'success', 'services' => $services]);
    }
    public function blogs_list()
    {
        $hasCategories = \Illuminate\Support\Facades\Schema::hasTable('blog_categories');
        $services = $hasCategories
            ? BlogCategory::where('publish', '1')->select('id', 'service_name')->get()
            : collect();
        if ($hasCategories) {
            $blogs = Blogs::where('published', '1')
                ->leftJoin('blog_categories', 'blog_categories.id', '=', 'blogs.blog_category_id')
                ->select('blogs.*', 'blog_categories.service_name')
                ->orderBy('blogs.created_at', 'desc')
                ->get();
        } else {
            $blogs = Blogs::where('published', '1')->orderBy('created_at', 'desc')->get();
        }

        return view("blogs-list", compact("services", "blogs"));
    }
    public function getFrontEndPortfolios($isLimit = null)
    {
        if (!\Illuminate\Support\Facades\Schema::hasTable('portfolios')) {
            return response()->json(['status' => 'success', 'data' => []]);
        }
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
        $query = \App\Models\Portfolio::where('status', 1)
            ->whereNotIn('page_route', $blockedPortfolioRoutes);
        if ($isLimit === 'latest') {
            $priority = [
                'our-work/protego-ai',
                'our-work/sellerfuse',
                'our-work/clickronix',
                'our-work/pixis',
                'our-work/miami-rental',
                'our-work/safir-tech',
            ];
            $featured = (clone $query)
                ->whereIn('page_route', $priority)
                ->orderByRaw(
                    'FIELD(page_route, ?, ?, ?, ?, ?, ?)',
                    $priority
                )
                ->limit(6)
                ->get();
            $rows = $featured;
        } else {
            if ($isLimit !== null && $isLimit !== '' && is_numeric($isLimit)) {
                $query->limit((int) $isLimit);
            }
            $rows = $query->orderByDesc('id')->get();
        }
        $rows = $rows->map(function ($p) {
            $thumb = $p->thumbnail ?: '';
            $logo = $p->meta_og_image ?: $thumb;
            return [
                'id' => $p->id,
                'portfolio_name' => $p->portfolio_name,
                'page_route' => $p->page_route,
                'route' => '/' . ltrim($p->page_route ?: 'our-work', '/'),
                'thumbnail' => $thumb,
                'logo' => $logo,
                'category_names' => $p->page_title ?: 'Case Study',
                'status' => $p->status,
            ];
        })->values();

        return response()->json(['status' => 'success', 'data' => $rows]);
    }

}
