<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\View;

/**
 * Middleware กำหนดภาษาที่ใช้แสดงผลฝั่งหน้าเว็บ (Frontend) รองรับ 'th' และ 'en'
 * ข้ามการทำงานทั้งหมดสำหรับ URL ฝั่งหลังบ้าน (/backend*) เพื่อคงภาษาไทยเป็นหลัก
 */
class SetFrontendLocale
{
    /**
     * คำนวณและตั้งค่าภาษาปัจจุบันของฝั่งหน้าเว็บ พร้อมแชร์ตัวแปร $currentLocale ให้ทุก View
     * ลำดับความสำคัญ: ?lang= ใน URL -> session('locale') -> cookie('dr_locale') -> ค่าเริ่มต้น 'th'
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // ข้ามการเปลี่ยนภาษาสำหรับหน้าหลังบ้านทั้งหมด
        if ($request->is('backend*')) {
            return $next($request);
        }

        $supported = dr_supported_locales();
        $locale = 'th';

        $queryLang = $request->query('lang');
        if (is_string($queryLang) && in_array($queryLang, $supported, true)) {
            // ถ้าผู้ใช้กดสลับภาษาผ่าน ?lang= ให้จำค่าลงทั้ง session และ cookie (อายุ 1 ปี)
            $locale = $queryLang;
            if ($request->hasSession()) {
                $request->session()->put('locale', $locale);
            }
            Cookie::queue('dr_locale', $locale, 60 * 24 * 365);
        } elseif ($request->hasSession() && in_array($request->session()->get('locale'), $supported, true)) {
            $locale = $request->session()->get('locale');
        } elseif (in_array($request->cookie('dr_locale'), $supported, true)) {
            $locale = $request->cookie('dr_locale');
            if ($request->hasSession()) {
                $request->session()->put('locale', $locale);
            }
        }

        App::setLocale($locale);
        View::share('currentLocale', $locale);

        return $next($request);
    }
}
