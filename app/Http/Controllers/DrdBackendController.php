<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

class DrdBackendController extends BaseController
{
    public function dashboard(Request $request)
    {
        return view('backend.drd.dashboard');
    }

    public function api(Request $request)
    {
        if (!defined('DRD_LARAVEL_BRIDGE')) {
            define('DRD_LARAVEL_BRIDGE', true);
        }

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
