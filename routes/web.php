<?php

/*
|--------------------------------------------------------------------------
| สรุปโครงสร้าง Web Routes ของระบบ DuckRiders (routes/web.php)
|--------------------------------------------------------------------------
| ไฟล์นี้แบ่งออกเป็น 4 โซนหลักเพื่อให้หา route ได้ง่าย:
|   1. หน้าบ้านลูกค้า (Frontend): สลับภาษา, หน้าแรก/สินค้า/โซลูชัน/บทความ, เกม FujiMAC,
|      ตะกร้าสินค้า/ขอใบเสนอราคา (มี throttle + antibot), และบัญชีสมาชิก/ยืนยันตัวตนลูกค้า
|   2. หลังบ้าน (Backend) - ยืนยันตัวตน: /backend-login, /verify_email, /backend-logout
|   3. หลังบ้าน (Backend) - ป้องกันด้วย CheckMaster และสิทธิ์ backend.access:*:
|      Dashboard & DRD API, โปรไฟล์ทีมงาน, จัดการพนักงาน, สมาชิกลูกค้า, สินค้า/เครื่องจักร,
|      คำสั่งซื้อ/ใบเสนอราคา, ของรางวัลเกม, คอนเทนต์/เมล/ผู้ติดต่อ, Audit Logs, คู่มือ, Typhoon AI
|   4. กฎหมาย/PDPA (/terms, /privacy) และ Fallback 404 (แยกหน้าบ้าน/หลังบ้าน)
|
| ข้อควรระวัง:
| - ห้ามลบ route redirect เดิม (เช่น /fujimac, /services, /blog/9, /blog/15) เพื่อรักษาลิงก์และ SEO
| - ทุก route ใหม่ฝั่งหลังบ้านควรอยู่ภายใต้กลุ่ม CheckMaster และระบุ backend.access:<module>
| - route เก่าบางตัวเปิด match(['get', 'post']) เพื่อรองรับฟอร์มเดิม หากจะปรับเป็น POST อย่างเดียวต้องเช็ก Blade ก่อน
*/

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Middleware\CheckMaster;
use App\Http\Middleware\CheckMasterII;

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
// --- 1.1 สลับภาษาหน้าบ้าน (th / en) โดยบันทึกทั้ง session และ cookie dr_locale ---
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

// --- 1.2 หน้าข้อมูลหลัก สินค้า โซลูชัน บริการ และบทความ (รวม 301 redirect เพื่อ SEO) ---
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
Route::redirect('/blog/9', '/blog/fujimac_drd', 301);
Route::redirect('/blog/15', '/blog/ElectricActuator', 301);
Route::get('/blog/{id}', 'fn_page_control@blog');
// --- 1.3 โซนมินิเกม FujiMAC (หน้าเล่นเต็ม, Embed iframe, และ API แจกของรางวัลพร้อม rate limit) ---
Route::get('/games/fujimac-air-flow', 'fn_page_control@fujimac_air_flow')->name('games.fujimac_air_flow');
Route::get('/games/fujimac-match-pull', 'fn_page_control@fujimac_match_pull')->name('games.fujimac_match_pull');
Route::get('/games/embed/fujimac-air-flow', 'fn_page_control@fujimac_air_flow_embed')->name('games.fujimac_air_flow.embed');
Route::get('/games/embed/fujimac-match-pull', 'fn_page_control@fujimac_match_pull_embed')->name('games.fujimac_match_pull.embed');
Route::post('/games/session', 'GameRewardController@startSession')->middleware('throttle:20,1');
Route::get('/games/gifts', 'GameRewardController@listGifts')->middleware('throttle:30,1');
Route::post('/games/claim-gift', 'GameRewardController@claimGift')->middleware('throttle:5,1');
// --- 1.4 หน้าติดต่อ ตะกร้าสินค้า ขอใบเสนอราคา เช็กเอาต์ และข้อมูลบริษัท ---
// หมายเหตุ: POST /request-quote ป้องกันสแปมด้วย throttle + antibot (Cloudflare Turnstile)
Route::get('/contact', 'fn_page_control@contact');
Route::get('/cart', 'fn_page_control@cart');
Route::get('/request-quote', 'fn_page_control@request_quote');
Route::post('/request-quote', 'fn_page_control@submit_quote')->middleware(['throttle:5,1', 'antibot:request_quote']);
Route::get('/checkout', 'fn_page_control@checkout');
Route::get('/about', 'fn_page_control@about');
Route::get('/solution/{id}', 'fn_page_control@solution');
Route::get('/downloads', 'fn_page_control@downloads');
// --- 1.5 พื้นที่สมาชิกลูกค้า ประวัติการซื้อ ดาวน์โหลดใบเสนอราคา PDF และการแจ้งเตือน ---
Route::get('/profile', 'fn_page_control@profile');
Route::get('/security', 'fn_page_control@security');
Route::get('/purchase_history', 'fn_page_control@purchase_history');
Route::get('/quotation/download/{id}', 'fn_page_control@download_quotation_pdf');
Route::post('/notifications/read/{id}', 'fn_page_control@mark_notification_read');
Route::get('/order_detail/{id}', 'fn_page_control@order_detail');

// --- 1.6 การดำเนินการของลูกค้า (อัปโหลดสลิป, แก้ไขโปรไฟล์, ยืนยันออเดอร์, ขอโซลูชัน) ---
// หมายเหตุ: POST /request_solution ป้องกันสแปมด้วย throttle + antibot
Route::post('/upload_pay_slip', 'fn_page_control@upload_pay_slip');

Route::post('/save_profile', 'fn_page_control@save_profile');
Route::post('/update_password', 'fn_page_control@update_password');
Route::post('/confirm_order', 'fn_page_control@confirm_order');
Route::post('/request_solution', 'fn_page_control@request_solution')->middleware(['throttle:5,1', 'antibot:request_solution']);


// --- 1.7 ระบบยืนยันตัวตนลูกค้าหน้าบ้าน (Auth) และจัดการตะกร้า/ยกเลิกออเดอร์ ---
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
// --- 2. ระบบยืนยันตัวตนทีมงานหลังบ้าน (Auth) และยืนยันอีเมล ---
// หมายเหตุ: POST /backend-login จำกัด 5 ครั้ง/นาที เพื่อป้องกันการเดารหัสผ่าน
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

// --- 3. โซนหลังบ้านที่ต้องผ่านการล็อกอิน (CheckMaster) และแยกสิทธิ์ตาม backend.access:<module> ---
Route::middleware([CheckMaster::class])->group(function () {

    /* Dashboard & DRD API (แดชบอร์ดหลัก, API ระบบภายใน DRD และค้นหาทั้งระบบ — กรองสิทธิ์ซ้ำใน Controller) */
    Route::middleware('backend.access:dashboard')->group(function () {
        Route::get('/backend/dashboard', 'DrdBackendController@dashboard');
        Route::post('/backend/api', 'DrdBackendController@api');
        Route::get('/backend/global-search', 'b_dashboardController@global_search');
    });

    /* DRD Print Center & Schedule Excel Export (บาร์โค้ด 80x50, ฉลากที่อยู่, DO, Service Report, CSV) */
    Route::middleware('backend.access:documents')->group(function () {
        Route::get('/backend/drd/export/jobs.csv', 'DrdDocumentController@exportJobsCsv')->name('backend.drd.export_jobs_csv');
        Route::get('/backend/drd/print/barcode', 'DrdDocumentController@printBarcodeLabel')->name('backend.drd.print_barcode');
        Route::get('/backend/drd/print/address-label/{id}', 'DrdDocumentController@printAddressLabel')->name('backend.drd.print_address_label');
        Route::get('/backend/drd/print/delivery-order/{id}', 'DrdDocumentController@printDeliveryOrder')->name('backend.drd.print_delivery_order');
        Route::get('/backend/drd/print/service-report/{id}', 'DrdDocumentController@printServiceReport')->name('backend.drd.print_service_report');
    });

    /* DRD Schedule Excel Importer (Dry-run Preview & Commit — เฉพาะ ADMIN / PROGRAMMER) */
    Route::middleware('backend.access:staff')->group(function () {
        Route::post('/backend/drd/import-schedule-excel', 'DrdDocumentController@importScheduleExcel')->name('backend.drd.import_schedule_excel');
    });

    /* Staff Self-Profile (หน้าข้อมูลส่วนตัวและเปลี่ยนรหัสผ่านของพนักงานทุก role) */
    Route::middleware('backend.access:profile')->group(function () {
        Route::get('/backend/staff_profile', 'b_staffController@profile');
        Route::post('/backend/staff_profile/update', 'b_staffController@updateProfile');
        Route::post('/backend/staff_update_password', 'b_staffController@updateOwnPassword');
    });

    /* Backend Staff & Role Management (จัดการบัญชีพนักงานและสิทธิ์ — เฉพาะ ADMIN / PROGRAMMER) */
    Route::middleware('backend.access:staff')->group(function () {
        Route::get('/backend/staff', 'b_staffController@index')->name('backend.staff.index');
        Route::get('/backend/staff/create', 'b_staffController@create')->name('backend.staff.create');
        Route::post('/backend/staff', 'b_staffController@store')->name('backend.staff.store');
        Route::get('/backend/staff/{id}/edit', 'b_staffController@edit')->where('id', '[0-9]+')->name('backend.staff.edit');
        Route::post('/backend/staff/{id}', 'b_staffController@update')->where('id', '[0-9]+')->name('backend.staff.update');
        Route::post('/backend/staff/{id}/password', 'b_staffController@resetPassword')->where('id', '[0-9]+')->name('backend.staff.password');
        Route::post('/backend/staff/{id}/toggle-status', 'b_staffController@toggleStatus')->where('id', '[0-9]+')->name('backend.staff.toggle_status');
    });

    /* Frontend Customer Members (จัดการบัญชีสมาชิกและที่อยู่ลูกค้าหน้าเว็บ — ADMIN / PROGRAMMER) */
    Route::middleware('backend.access:members')->group(function () {
        Route::get('/backend/member', 'b_dashboardController@list_member');
        Route::get('/backend/member_add', 'b_dashboardController@member_add');
        Route::get('/backend/member_edit/{id}', 'b_dashboardController@member_edit');
        Route::get('/backend/member_reset_password/{id}', 'b_dashboardController@member_reset_password');
        Route::get('/backend/member_address/{id}', 'b_dashboardController@member_address');
        Route::match(['get', 'post'], '/backend/member_create', 'b_dashboardController@member_create');
        Route::match(['get', 'post'], '/backend/member_update', 'b_dashboardController@member_update');
        Route::match(['get', 'post'], '/backend/member_add_address', 'b_dashboardController@member_add_address');
        Route::match(['get', 'post'], '/backend/member_update_password', 'b_dashboardController@member_update_password');
        Route::get('/backend/member_address_delete/{id}', 'b_dashboardController@member_address_delete');
        Route::get('/backend/member_delete/{id}', 'b_dashboardController@member_delete');
    });

    /* Products, Machines & Taxonomies (จัดการสินค้า หมวดหมู่ แบรนด์ และเครื่องจักร/โซลูชัน) */
    Route::middleware('backend.access:products')->group(function () {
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

        Route::get('/backend/listmachine', 'b_machinesController@listmachine');
        Route::get('/backend/newmachine', 'b_machinesController@newmachine');
        Route::get('/backend/viewmachine/{id}', 'b_machinesController@viewmachine');
        Route::get('/backend/editmachine/{id}', 'b_machinesController@editmachine');
        Route::get('/backend/add_img_machine/{id}', 'b_machinesController@add_img_machine');

        Route::match(['get', 'post'], '/backend/machine_update', 'b_machinesController@machine_update');
        Route::match(['get', 'post'], '/backend/machine_insert', 'b_machinesController@machine_insert');
        Route::match(['get', 'post'], '/backend/machine_upload_img', 'b_machinesController@machine_upload_img');
        Route::get('/backend/machine_delete/{id}', 'b_machinesController@machine_delete');
        Route::match(['get', 'post'], '/backend/delete_solution_img', 'b_machinesController@delete_solution_img');
    });

    /* Purchase Orders & Quotations (คำสั่งซื้อ แจ้งเลขพัสดุ และ Quotation Builder ส่งเมลให้ลูกค้า) */
    Route::middleware('backend.access:orders')->group(function () {
        Route::match(['get', 'post'], '/backend/list_purchaseorder', 'b_purchaseorderController@list_purchaseorder');
        Route::get('/backend/purchaseorder_view/{id}', 'b_purchaseorderController@purchaseorder_view');
        Route::get('/backend/purchaseorder/{id}/quotation-builder', 'b_purchaseorderController@purchaseorder_quotation_builder');
        Route::match(['get', 'post'], '/backend/purchaseorder_update', 'b_purchaseorderController@purchaseorder_update');
        Route::get('/backend/tracking-sync', 'b_purchaseorderController@tracking_sync');

        Route::get('/backend/list_quotation', 'b_purchaseorderController@list_quotation');
        Route::match(['get', 'post'], '/backend/view_quatation/{id}', 'b_purchaseorderController@view_quotation');
        Route::match(['get', 'post'], '/backend/update_quotation', 'b_purchaseorderController@update_quotation');
        Route::get('/backend/quotation-builder/{id}', 'b_purchaseorderController@quotation_builder');
        Route::post('/backend/quotation-builder/{id}/save', 'b_purchaseorderController@save_quotation_canvas');
        Route::post('/backend/quotation-builder/{id}/send', 'b_purchaseorderController@send_quotation_to_customer');
    });

    /* FujiMAC Game Gifts (จัดการสต็อกของรางวัลและสถานะการเคลมจากมินิเกม) */
    Route::middleware('backend.access:gifts')->group(function () {
        Route::get('/backend/game-gifts', 'b_gameGiftController@index')->name('backend.game_gifts');
        Route::post('/backend/game-gifts/claims/{id}/status', 'b_gameGiftController@updateClaimStatus')->where('id', '[0-9]+')->name('backend.game_gifts.claim_status');
        Route::post('/backend/game-gifts/{id}/stock', 'b_gameGiftController@adjustStock')->where('id', '[0-9]+')->name('backend.game_gifts.stock');
    });

    /* Content, Contacts, Link Program & Mail (บทความ ลิงก์โปรแกรม ส่งเมล และรายชื่อผู้ติดต่อ) */
    Route::middleware('backend.access:content')->group(function () {
        Route::get('/backend/link_program', 'b_systemSettingController@link_program');
        Route::get('/backend/add_link_program', 'b_systemSettingController@add_link_program');
        Route::get('/backend/edit_link_program/{id}', 'b_systemSettingController@edit_link_program');
        Route::match(['get', 'post'], '/backend/store_link_program', 'b_systemSettingController@store_link_program');
        Route::match(['get', 'post'], '/backend/update_link_program', 'b_systemSettingController@update_link_program');
        Route::get('/backend/delete_link_program/{id}', 'b_systemSettingController@delete_link_program');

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

        Route::get('/backend/mail', 'b_mailController@index');
        Route::post('/backend/sendmail', 'b_mailController@sendMail');
        Route::resource('/backend/contacts', 'ContactController');
    });

    /* Audit Logs (ดูประวัติการใช้งานและกิจกรรมสำคัญย้อนหลัง — ADMIN / PROGRAMMER) */
    Route::middleware('backend.access:audit')->group(function () {
        Route::get('/backend/audit-logs', 'b_systemSettingController@audit_logs');
    });

    /* Manual & Sandbox (คู่มือการใช้งานและคำแนะนำระบบทดลอง — ทุก role หลังบ้าน) */
    Route::get('/backend/manual', 'b_systemSettingController@manual')->name('backend.manual')->middleware('backend.access:manual');
    Route::get('/backend/sandbox-guide', 'b_systemSettingController@sandbox_guide')->name('backend.sandbox')->middleware('backend.access:sandbox');

    /* Typhoon AI & Automation (ผู้ช่วย AI สรุปงาน ร่างข้อความ และช่วยกรอกโปรเจกต์ — จำกัด 30 ครั้ง/นาที) */
    Route::middleware('backend.access:ai')->group(function () {
        Route::get('/backend/ai-assistant', 'b_typhoonController@index')->name('backend.ai_assistant');
        Route::post('/backend/ai-assistant/briefing', 'b_typhoonController@dailyBriefing')->middleware('throttle:30,1');
        Route::post('/backend/ai-assistant/draft-note', 'b_typhoonController@draftCustomerNote')->middleware('throttle:30,1');
        Route::post('/backend/ai-assistant/generate-copy', 'b_typhoonController@generateCopy')->middleware('throttle:30,1');
        Route::post('/backend/ai-assistant/chat', 'b_typhoonController@chat')->middleware('throttle:30,1');
        Route::post('/backend/ai-assistant/autofill-project', 'b_typhoonController@autofillProject')->middleware('throttle:30,1');
        Route::post('/backend/ai-assistant/project-assist', 'b_typhoonController@projectAssist')->middleware('throttle:30,1');
    });
});

/*
|--------------------------------------------------------------------------
| Backend II routes (DRD Schedule Plan & Operations Console)
|--------------------------------------------------------------------------
| โซนหลังบ้านยุคใหม่แทน Excel 20 ชีต ใช้ session/API/RBAC ร่วมกับ /backend เดิม
*/
Route::get('/backendII', 'BackendIIController@entry')->name('backend_ii.entry_alias');
Route::get('/backend_II', 'BackendIIController@entry')->name('backend_ii.entry');
Route::get('/backend_II/login', 'BackendIIController@showLogin')->name('backend_ii.login');
Route::post('/backend_II/login', 'BackendIIController@login')->middleware('throttle:5,1')->name('backend_ii.login.post');
Route::get('/backend_II/logout', function () {
    return redirect('/backend_II/login');
});
Route::post('/backend_II/logout', 'BackendIIController@logout')->name('backend_ii.logout');

Route::middleware([CheckMasterII::class])->group(function () {
    Route::get('/backend_II/dashboard', 'BackendIIController@dashboard')
        ->middleware('backend.access:dashboard')
        ->name('backend_ii.dashboard');
    Route::post('/backend_II/target', 'BackendIIController@saveTarget')
        ->name('backend_ii.save_target');
});

/**
 * Legal & Compliance (PDPA) — หน้าข้อกำหนดการใช้งานและนโยบายความเป็นส่วนตัว
 */
Route::get('/terms', 'fn_page_control@terms');
Route::get('/privacy', 'fn_page_control@privacy');

/**
 * 404 Errors - Frontend & Backend Separation — แยกหน้า 404 ตาม prefix /backend*
 */
Route::fallback(function (\Illuminate\Http\Request $request) {
    if ($request->is('backend*')) {
        return response()->view('backend/dashboard/404', [], 404);
    }
    return response()->view('frontend/404', \App\Http\Controllers\fn_page_control::getWebInformation('404'), 404);
});