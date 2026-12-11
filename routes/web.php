<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Middleware\CheckMaster;
use App\Http\Middleware\CheckNewMaster;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

/*

███████╗██████╗░░█████╗░███╗░░██╗████████╗███████╗███╗░░██╗██████╗░
██╔════╝██╔══██╗██╔══██╗████╗░██║╚══██╔══╝██╔════╝████╗░██║██╔══██╗
█████╗░░██████╔╝██║░░██║██╔██╗██║░░░██║░░░█████╗░░██╔██╗██║██║░░██║
██╔══╝░░██╔══██╗██║░░██║██║╚████║░░░██║░░░██╔══╝░░██║╚████║██║░░██║
██║░░░░░██║░░██║╚█████╔╝██║░╚███║░░░██║░░░███████╗██║░╚███║██████╔╝
╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═╝░░╚══╝░░░╚═╝░░░╚══════╝╚═╝░░╚══╝╚═════╝░
*/
/* Frontend routes */
Route::get('/lang/{locale}', function (\Illuminate\Http\Request $request, string $locale) {
    if (!in_array($locale, ['th', 'en'], true)) {
        abort(404);
    }

    $request->session()->put('locale', $locale);
    $cookie = cookie('dr_locale', $locale, 60 * 24 * 365);

    $previous = url()->previous();
    $redirectTarget = ($previous && strpos($previous, '/lang/') === false) ? $previous : '/';
    $redirectTarget = preg_replace('/([?&])lang=(th|en)(&|$)/i', '$1', (string) $redirectTarget);
    $redirectTarget = rtrim((string) $redirectTarget, '?&');
    if ($redirectTarget === '') {
        $redirectTarget = '/';
    }

    return redirect($redirectTarget)->withCookie($cookie);
})->where('locale', 'th|en')->name('frontend.lang.switch');

Route::get('/', 'fn_page_control@home');
Route::get('/home', 'fn_page_control@home');
Route::get('/solutions', 'fn_page_control@solutions');
// Route::get('/product', 'fn_page_control@product');
Route::get('/product/{id}', 'fn_page_control@product');
Route::get('/products', 'fn_page_control@products');
Route::get('/fujimac', function () {
    return redirect('/products?type=fujimac');
});
Route::get('/service', 'fn_page_control@service');
Route::redirect('/services', '/service', 301);
Route::get('/blogs', 'fn_page_control@blogs');
Route::get('/blog/{id}', 'fn_page_control@blog');
Route::get('/contact', 'fn_page_control@contact');
Route::get('/cart', 'fn_page_control@cart');
Route::get('/request-quote', 'fn_page_control@request_quote');
Route::post('/request-quote', 'fn_page_control@submit_quote')->middleware(['throttle:5,1', 'antibot']);
Route::get('/checkout', 'fn_page_control@checkout');
Route::get('/about', 'fn_page_control@about');
Route::get('/solution/{id}', 'fn_page_control@solution');
Route::get('/downloads', 'fn_page_control@downloads');
Route::get('/profile', 'fn_page_control@profile');
Route::get('/security', 'fn_page_control@security');
Route::get('/purchase_history', 'fn_page_control@purchase_history');
Route::get('/quotation/download/{id}', 'fn_page_control@download_quotation_pdf');
Route::post('/notifications/read/{id}', 'fn_page_control@mark_notification_read');
Route::get('/order_detail/{id}', 'fn_page_control@order_detail');

Route::post('/upload_pay_slip', 'fn_page_control@upload_pay_slip');

Route::post('/save_profile', 'fn_page_control@save_profile');
Route::post('/update_password', 'fn_page_control@update_password');
Route::post('/confirm_order', 'fn_page_control@confirm_order');
Route::post('/request_solution', 'fn_page_control@request_solution')->middleware(['throttle:5,1', 'antibot']);


Route::post('/login', 'fn_page_control@login');
Route::post('/register', 'fn_page_control@register');
Route::post('/forget_password', 'fn_page_control@forget_password');
Route::post('/addToCart', 'fn_page_control@addToCart');
Route::post('/processCart', 'fn_page_control@processCart');

Route::get('/removeToCart/{id}', 'fn_page_control@removeToCart');
Route::get('/cancel_order/{id}', 'fn_page_control@cancel_order');

Route::get('/logout', 'fn_page_control@logout');



/*

██████╗░░█████╗░░█████╗░██╗░░██╗███████╗███╗░░██╗██████╗░
██╔══██╗██╔══██╗██╔══██╗██║░██╔╝██╔════╝████╗░██║██╔══██╗
██████╦╝███████║██║░░╚═╝█████═╝░█████╗░░██╔██╗██║██║░░██║
██╔══██╗██╔══██║██║░░██╗██╔═██╗░██╔══╝░░██║╚████║██║░░██║
██████╦╝██║░░██║╚█████╔╝██║░╚██╗███████╗██║░╚███║██████╔╝
╚═════╝░╚═╝░░╚═╝░╚════╝░╚═╝░░╚═╝╚══════╝╚═╝░░╚══╝╚═════╝░
*/
/* Backend routes */
Route::get('/backend-login', 'b_dashboardController@login')->name('backend.login');
Route::post('/backend-login', 'b_dashboardController@login')->middleware('throttle:5,1');
Route::match(['get', 'post'], '/verify_email', 'b_dashboardController@verify_email');
Route::get('/backend-logout', function (\Illuminate\Http\Request $request) {
    if ($request->session()->get('backend_logined') === true) {
        return redirect('/backend/dashboard');
    }

    return redirect('/backend-login');
});
Route::post('/backend-logout', 'b_dashboardController@logout')->name('backend.logout');

Route::middleware([CheckMaster::class])->group(function () {

    /* staff */
    Route::get('/backend/staff_profile', 'b_dashboardController@staff_profile');
    Route::get('/backend/global-search', 'b_dashboardController@global_search');
    /* member */
    Route::get('/backend/dashboard', 'DrdBackendController@dashboard');
    Route::post('/backend/api', 'DrdBackendController@api');
    Route::get('/backend/member', 'b_dashboardController@list_member');
    Route::get('/backend/member_add', 'b_dashboardController@member_add');
    Route::get('/backend/member_edit/{id}', 'b_dashboardController@member_edit');
    Route::get('/backend/member_reset_password/{id}', 'b_dashboardController@member_reset_password');
    Route::get('/backend/member_address/{id}', 'b_dashboardController@member_address');
    /* member query */
    Route::match(['get', 'post'], '/backend/member_create', 'b_dashboardController@member_create');
    Route::match(['get', 'post'], '/backend/member_update', 'b_dashboardController@member_update');
    Route::match(['get', 'post'], '/backend/member_add_address', 'b_dashboardController@member_add_address');
    Route::match(['get', 'post'], '/backend/member_update_password', 'b_dashboardController@member_update_password');
    Route::post('/backend/staff_update_password', 'b_dashboardController@staff_update_password');

    Route::get('/backend/member_address_delete/{id}', 'b_dashboardController@member_address_delete');
    Route::get('/backend/member_delete/{id}', 'b_dashboardController@member_delete');

    /* product */
    Route::get('/backend/listproduct', 'b_goodsController@listproduct');
    Route::get('/backend/newproduct', 'b_goodsController@newproduct');
    Route::get('/backend/viewproduct/{id}', 'b_goodsController@viewproduct');
    Route::get('/backend/editproduct/{id}', 'b_goodsController@editproduct');
    Route::get('/backend/add_img_product/{id}', 'b_goodsController@add_img_product');
    Route::get('/backend/add_img_spec_product/{id}', 'b_goodsController@add_img_spec_product');
    Route::get('/backend/manage_type_product', 'b_goodsController@manage_type_product');
    Route::get('/backend/manage_category_product', 'b_goodsController@manage_category_product');
    Route::get('/backend/manage_brand_product', 'b_goodsController@manage_brand_product');
    Route::post('/backend/get_category', 'b_goodsController@get_category');

    /* product query */
    Route::match(['get', 'post'], '/backend/product_update', 'b_goodsController@product_update');
    Route::match(['get', 'post'], '/backend/product_insert', 'b_goodsController@product_insert');
    Route::match(['get', 'post'], '/backend/type_update', 'b_goodsController@type_update');
    Route::match(['get', 'post'], '/backend/type_update_name', 'b_goodsController@type_update_name');
    Route::match(['get', 'post'], '/backend/category_update', 'b_goodsController@category_update');
    Route::match(['get', 'post'], '/backend/category_update_name', 'b_goodsController@category_update_name');
    Route::match(['get', 'post'], '/backend/brand_update', 'b_goodsController@brand_update');
    Route::match(['get', 'post'], '/backend/brand_update_name', 'b_goodsController@brand_update_name');
    Route::get('/backend/edit_type_product/{id}', 'b_goodsController@edit_type_product');
    Route::get('/backend/edit_category_product/{id}', 'b_goodsController@edit_category_product');
    Route::get('/backend/edit_brand_product/{id}', 'b_goodsController@edit_brand_product');
    Route::get('/backend/delete_type_product/{id}', 'b_goodsController@delete_type_product');
    Route::get('/backend/delete_category_product/{id}', 'b_goodsController@delete_category_product');
    Route::get('/backend/delete_brand_product/{id}', 'b_goodsController@delete_brand_product');
    Route::match(['get', 'post'], '/backend/product_upload_img', 'b_goodsController@product_upload_img');
    Route::match(['get', 'post'], '/backend/delete_product_img', 'b_goodsController@delete_product_img');

    /* solution */
    Route::get('/backend/listmachine', 'b_machinesController@listmachine');
    Route::get('/backend/newmachine', 'b_machinesController@newmachine');
    Route::get('/backend/viewmachine/{id}', 'b_machinesController@viewmachine');
    Route::get('/backend/editmachine/{id}', 'b_machinesController@editmachine');
    Route::get('/backend/add_img_machine/{id}', 'b_machinesController@add_img_machine');

    /* solution query */
    Route::match(['get', 'post'], '/backend/machine_update', 'b_machinesController@machine_update');
    Route::match(['get', 'post'], '/backend/machine_insert', 'b_machinesController@machine_insert');
    Route::match(['get', 'post'], '/backend/machine_upload_img', 'b_machinesController@machine_upload_img');
    Route::get('/backend/machine_delete/{id}', 'b_machinesController@machine_delete');
    Route::match(['get', 'post'], '/backend/delete_solution_img', 'b_machinesController@delete_solution_img');

    /* purchaseorder */
    Route::match(['get', 'post'], '/backend/list_purchaseorder', 'b_purchaseorderController@list_purchaseorder');
    Route::get('/backend/purchaseorder_view/{id}', 'b_purchaseorderController@purchaseorder_view');
    Route::match(['get', 'post'], '/backend/purchaseorder_update', 'b_purchaseorderController@purchaseorder_update');
    Route::get('/backend/tracking-sync', 'b_purchaseorderController@tracking_sync');

    /* quotation */
    Route::get('/backend/list_quotation', 'b_purchaseorderController@list_quotation');
    Route::match(['get', 'post'], '/backend/view_quatation/{id}', 'b_purchaseorderController@view_quotation');
    Route::match(['get', 'post'], '/backend/update_quotation', 'b_purchaseorderController@update_quotation');
    Route::get('/backend/quotation-builder/{id}', 'b_purchaseorderController@quotation_builder');
    Route::post('/backend/quotation-builder/{id}/save', 'b_purchaseorderController@save_quotation_canvas');
    Route::post('/backend/quotation-builder/{id}/send', 'b_purchaseorderController@send_quotation_to_customer');

    /* link program */
    Route::get('/backend/link_program', 'b_systemSettingController@link_program');
    Route::get('/backend/add_link_program', 'b_systemSettingController@add_link_program');
    Route::get('/backend/edit_link_program/{id}', 'b_systemSettingController@edit_link_program');
    Route::match(['get', 'post'], '/backend/store_link_program', 'b_systemSettingController@store_link_program');
    Route::match(['get', 'post'], '/backend/update_link_program', 'b_systemSettingController@update_link_program');
    Route::get('/backend/delete_link_program/{id}', 'b_systemSettingController@delete_link_program');

    /* article */
    Route::get('/backend/list_article', 'b_systemSettingController@list_article');
    Route::get('/backend/add_article', 'b_systemSettingController@add_article');
    Route::get('/backend/edit_article/{id}', 'b_systemSettingController@edit_article');
    Route::get('/backend/add_img_article/{id}', 'b_systemSettingController@add_img_article');
    Route::match(['get', 'post'], '/backend/update_article', 'b_systemSettingController@update_article');
    Route::match(['get', 'post'], '/backend/store_article', 'b_systemSettingController@store_article');
    Route::get('/backend/delete_article/{id}', 'b_systemSettingController@delete_article');
    Route::match(['get', 'post'], '/backend/article_upload_img', 'b_systemSettingController@article_upload_img');
    Route::post('/backend/article_upload_media', 'b_systemSettingController@article_upload_media');
    Route::match(['get', 'post'], '/backend/delete_article_img', 'b_systemSettingController@delete_article_img');

    /* Mail */
    Route::get('/backend/mail', 'b_mailController@index');
    Route::get('/backend/sendmail', 'b_mailController@sendMail');
    Route::get('/backend/audit-logs', 'b_systemSettingController@audit_logs');
    Route::get('/backend/manual', 'b_systemSettingController@manual')->name('backend.manual');
    Route::get('/backend/sandbox-guide', 'b_systemSettingController@sandbox_guide')->name('backend.sandbox');

    /* Typhoon AI & Automation */
    Route::get('/backend/ai-assistant', 'b_typhoonController@index')->name('backend.ai_assistant');
    Route::post('/backend/ai-assistant/briefing', 'b_typhoonController@dailyBriefing')->middleware('throttle:30,1');
    Route::post('/backend/ai-assistant/draft-note', 'b_typhoonController@draftCustomerNote')->middleware('throttle:30,1');
    Route::post('/backend/ai-assistant/generate-copy', 'b_typhoonController@generateCopy')->middleware('throttle:30,1');
    Route::post('/backend/ai-assistant/chat', 'b_typhoonController@chat')->middleware('throttle:30,1');
    Route::post('/backend/ai-assistant/autofill-project', 'b_typhoonController@autofillProject')->middleware('throttle:30,1');

    Route::resource('/backend/contacts', 'ContactController');
});

/*
|--------------------------------------------------------------------------
| New Backend Routes (/new-backend-login, /new-backend, /new-backend/dashboard)
|--------------------------------------------------------------------------
*/
Route::get('/new-backend-login', 'NewBackend\AuthController@login')->name('new-backend.login');
Route::post('/new-backend-login', 'NewBackend\AuthController@login')->middleware('throttle:5,1');
Route::post('/new-backend-logout', 'NewBackend\AuthController@logout')->name('new-backend.logout');
Route::get('/new-backend-logout', function (\Illuminate\Http\Request $request) {
    if ($request->session()->get('backend_logined') === true) {
        return redirect('/new-backend/dashboard');
    }
    return redirect('/new-backend-login');
});

if (file_exists(__DIR__ . '/new_backend/foundation.php') && class_exists(CheckNewMaster::class)) {
    Route::middleware([CheckNewMaster::class])->prefix('new-backend')->namespace('NewBackend')->group(function () {
        foreach (['foundation.php', 'orders.php', 'members.php', 'products.php', 'settings.php'] as $newBackendRouteFile) {
            $routePath = __DIR__ . '/new_backend/' . $newBackendRouteFile;
            if (file_exists($routePath)) {
                require $routePath;
            }
        }
    });
}

/**
 * Legal & Compliance (PDPA)
 */
Route::get('/terms', 'fn_page_control@terms');
Route::get('/privacy', 'fn_page_control@privacy');

/**
 * 404 Errors - Frontend & Backend Separation
 */
Route::fallback(function (\Illuminate\Http\Request $request) {
    if ($request->is('backend*') || $request->is('new-backend*')) {
        return response()->view('backend/dashboard/404', [], 404);
    }
    return response()->view('frontend/404', \App\Http\Controllers\fn_page_control::getWebInformation('404'), 404);
});