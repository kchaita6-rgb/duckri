<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

/**
 * ตัวเชื่อม (Bridge Controller) ระหว่างระบบ Laravel กับโมดูล DRD Operations (Pure PHP เดิม)
 * ใช้แสดงหน้าแดชบอร์ด DRD และส่งต่อคำขอ API ไปให้ app/Services/Drd/api.php ประมวลผล
 */
class DrdBackendController extends BaseController
{
    /**
     * แสดงหน้าแดชบอร์ดหลักของระบบ DRD Operations (/backend/dashboard)
     */
    public function dashboard(Request $request)
    {
        return view('backend.drd.dashboard');
    }

    /**
     * สะพานเชื่อม API ไปยังไฟล์ procedural เดิมที่ app/Services/Drd/api.php
     * เหตุผลที่ใช้ ob_start()/GLOBALS: เพื่อให้ api.php เดิมทำงานร่วมกับ Routing, Middleware และ CSRF ของ Laravel
     * ได้โดยไม่ต้องเขียน logic หลายพันบรรทัดใหม่ทั้งหมด และแปลง output เป็น JSON Response พร้อม HTTP status ที่ถูกต้อง
     */
    public function api(Request $request)
    {
        // กำหนด flag ให้ไฟล์ api.php ทราบว่าถูกเรียกผ่าน Laravel bridge (ไม่เรียก header()/exit() เอง)
        if (!defined('DRD_LARAVEL_BRIDGE')) {
            define('DRD_LARAVEL_BRIDGE', true);
        }

        // ส่งผ่านพารามิเตอร์ action, request body ดิบ และค่า status เริ่มต้นให้ api.php ใช้งาน
        $GLOBALS['drd_action'] = (string) $request->query('action', '');
        $GLOBALS['drd_raw_input'] = $request->getContent();
        $GLOBALS['drd_http_status'] = 200;

        ob_start();
        try {
            require app_path('Services/Drd/api.php');
            $output = ob_get_clean();
            $status = (int) ($GLOBALS['drd_http_status'] ?? 200);

            return response($output, $status)
                ->header('Content-Type', 'application/json; charset=utf-8');
        } catch (\Throwable $e) {
            // เคลียร์ output buffer ที่อาจค้างอยู่ก่อนส่ง JSON error เพื่อไม่ให้ response ปนกับข้อความบางส่วน
            if (ob_get_level() > 0) {
                ob_end_clean();
            }
            \Log::error('DRD API Error: ' . $e->getMessage(), [
                'action' => $GLOBALS['drd_action'],
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json(['error' => $e->getMessage()], 400);
        }
    }
}
