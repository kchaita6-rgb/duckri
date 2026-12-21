<?php

namespace App\Http\Middleware;

use Fideloper\Proxy\TrustProxies as Middleware;
use Illuminate\Http\Request;

/**
 * Middleware กำหนด Proxy ที่เชื่อถือได้ เพื่อให้ Laravel อ่าน IP จริงและ protocol (https) จาก header X-Forwarded-* ได้ถูกต้อง
 */
class TrustProxies extends Middleware
{
    /**
     * รายการ Proxy ที่เชื่อถือได้ ('*' หมายถึงเชื่อถือ Proxy ต้นทางทั้งหมด เช่น Load Balancer / Cloudflare)
     *
     * @var array|string
     */
    protected $proxies = '*';

    /**
     * ชุด header ที่ใช้ตรวจสอบข้อมูลจริงจาก Reverse Proxy
     *
     * @var int
     */
    protected $headers = Request::HEADER_X_FORWARDED_ALL;
}
