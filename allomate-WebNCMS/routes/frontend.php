<?php

use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;

/*
| DottScale public frontend (scraped Tailwind HTML → Blade).
| CMS content binding is the next phase; these views are static copies for now.
*/

Route::get('/', [FrontendController::class, 'page'])->defaults('page', 'home')->name('home');
Route::get('/home', [FrontendController::class, 'page'])->defaults('page', 'home');

Route::get('/about-us', [FrontendController::class, 'page'])->defaults('page', 'about-us')->name('about-us');
Route::get('/our-team', [FrontendController::class, 'page'])->defaults('page', 'our-team')->name('our-team');
Route::get('/the-next-horizon', [FrontendController::class, 'page'])->defaults('page', 'the-next-horizon');
Route::get('/blogs', [FrontendController::class, 'page'])->defaults('page', 'blogs')->name('blogs');
Route::get('/contact-us', [FrontendController::class, 'page'])->defaults('page', 'contact-us')->name('contact-us');
Route::get('/privacy-policy', [FrontendController::class, 'page'])->defaults('page', 'privacy-policy')->name('privacy-policy');
Route::get('/terms-of-use', [FrontendController::class, 'page'])->defaults('page', 'terms-of-use')->name('terms-of-use');
Route::get('/sitemap', [FrontendController::class, 'page'])->defaults('page', 'sitemap')->name('sitemap');

Route::get('/our-work', [FrontendController::class, 'page'])->defaults('page', 'our-work.index')->name('our-work');
Route::get('/our-work/bni-inks', [FrontendController::class, 'page'])->defaults('page', 'our-work.bni-inks');
Route::get('/our-work/green-earth-recyling', [FrontendController::class, 'page'])->defaults('page', 'our-work.green-earth-recyling');
Route::get('/our-work/khan-law', [FrontendController::class, 'page'])->defaults('page', 'our-work.khan-law');
Route::get('/our-work/psl', [FrontendController::class, 'page'])->defaults('page', 'our-work.psl');
Route::get('/our-work/source-code-academia', [FrontendController::class, 'page'])->defaults('page', 'our-work.source-code-academia');
Route::get('/our-work/vape-suite', [FrontendController::class, 'page'])->defaults('page', 'our-work.vape-suite');
Route::get('/our-work/topstar-air-pros', [FrontendController::class, 'page'])->defaults('page', 'our-work.topstar-air-pros');
Route::get('/our-work/security-locksmith-okc', [FrontendController::class, 'page'])->defaults('page', 'our-work.security-locksmith-okc');
Route::get('/our-work/moda-kitchen-and-bath', [FrontendController::class, 'page'])->defaults('page', 'our-work.moda-kitchen-and-bath');
Route::get('/our-work/boxstar-movers', [FrontendController::class, 'page'])->defaults('page', 'our-work.boxstar-movers');
Route::get('/our-work/miran-motors', [FrontendController::class, 'page'])->defaults('page', 'our-work.miran-motors');
Route::get('/our-work/v-fix-phone-repair', [FrontendController::class, 'page'])->defaults('page', 'our-work.v-fix-phone-repair');
Route::get('/our-work/tywi-valley-paving', [FrontendController::class, 'page'])->defaults('page', 'our-work.tywi-valley-paving');
Route::get('/our-work/affordable-towing', [FrontendController::class, 'page'])->defaults('page', 'our-work.affordable-towing');
Route::get('/our-work/emdify', [FrontendController::class, 'page'])->defaults('page', 'our-work.emdify');
Route::get('/our-work/it-firm', [FrontendController::class, 'page'])->defaults('page', 'our-work.it-firm');
Route::get('/our-work/storeeo-pos', [FrontendController::class, 'page'])->defaults('page', 'our-work.storeeo-pos');
Route::get('/our-work/safir-tech', [FrontendController::class, 'page'])->defaults('page', 'our-work.safir-tech');
Route::get('/our-work/miami-rental', [FrontendController::class, 'page'])->defaults('page', 'our-work.miami-rental');
Route::get('/our-work/pixis', [FrontendController::class, 'page'])->defaults('page', 'our-work.pixis');
Route::get('/our-work/clickronix', [FrontendController::class, 'page'])->defaults('page', 'our-work.clickronix');
Route::get('/our-work/sellerfuse', [FrontendController::class, 'page'])->defaults('page', 'our-work.sellerfuse');
Route::get('/our-work/protego-ai', [FrontendController::class, 'page'])->defaults('page', 'our-work.protego-ai');

Route::get('/services/enterprise-solutions', [FrontendController::class, 'page'])->defaults('page', 'services.enterprise-solutions');
Route::get('/services/local-seo', [FrontendController::class, 'page'])->defaults('page', 'services.local-seo');
Route::get('/services/ai-and-automation', [FrontendController::class, 'page'])->defaults('page', 'services.ai-and-automation');
Route::get('/services/mvp-design-and-development', [FrontendController::class, 'page'])->defaults('page', 'services.mvp-design-and-development');
Route::get('/services/web-and-mobile-development', [FrontendController::class, 'page'])->defaults('page', 'services.web-and-mobile-development');
Route::get('/services/quality-assurance', [FrontendController::class, 'page'])->defaults('page', 'services.quality-assurance');
Route::get('/services/dedicated-teams', [FrontendController::class, 'page'])->defaults('page', 'services.dedicated-teams');
