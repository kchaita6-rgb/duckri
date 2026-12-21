<?php

namespace App\Http\Controllers;

use App\Models\GameGift;
use App\Models\GameGiftClaim;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Schema;

/**
 * Controller ฝั่งหลังบ้านสำหรับจัดการของแถมจากมินิเกม FujiMAC และติดตามรหัสรับสิทธิ์ (Claim)
 */
class b_gameGiftController extends BaseController
{
    /**
     * แสดงหน้าจัดการของแถมและรายการผู้รับสิทธิ์ พร้อมรองรับค้นหา (claim_code, contact_value, order_ref) และกรองตามสถานะ
     * เช็กความพร้อมของตารางด้วย Schema::hasTable ก่อน query เพื่อไม่ให้หน้าเว็บล่มหากยังไม่ได้รัน migration
     */
    public function index(Request $request)
    {
        $tablesReady = Schema::hasTable('game_gifts') && Schema::hasTable('game_gift_claims');
        $gifts = $tablesReady ? GameGift::orderBy('id', 'asc')->get() : collect();

        $search = trim((string) $request->query('search', ''));
        $status = trim((string) $request->query('status', ''));

        $claims = collect();
        if ($tablesReady) {
            $query = GameGiftClaim::with('gift')->orderBy('id', 'desc');
            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('claim_code', 'like', '%' . $search . '%')
                        ->orWhere('contact_value', 'like', '%' . $search . '%')
                        ->orWhere('order_ref', 'like', '%' . $search . '%');
                });
            }
            if ($status !== '') {
                $query->where('status', $status);
            }
            $claims = $query->paginate(25)->appends($request->query());
        }

        return view('backend.system.game_gifts', [
            'tablesReady' => $tablesReady,
            'gifts' => $gifts,
            'claims' => $claims,
            'filters' => [
                'search' => $search,
                'status' => $status,
            ],
        ]);
    }

    /**
     * อัปเดตสถานะของรหัสรับสิทธิ์ (issued / attached_to_order / fulfilled / expired) และเลขคำสั่งซื้อที่อ้างอิง
     */
    public function updateClaimStatus(Request $request, $id)
    {
        $claim = GameGiftClaim::findOrFail((int) $id);
        $validated = $request->validate([
            'status' => 'required|in:issued,attached_to_order,fulfilled,expired',
            'order_ref' => 'nullable|string|max:64',
        ]);

        $claim->status = $validated['status'];
        $claim->order_ref = trim((string) ($validated['order_ref'] ?? ''));
        $claim->save();

        return redirect()
            ->route('backend.game_gifts')
            ->with('success', 'อัปเดตสถานะรหัส ' . $claim->claim_code . ' เรียบร้อยแล้ว');
    }

    /**
     * ปรับจำนวนสต๊อกคงเหลือของของแถมและสลับสถานะเปิด/ปิดการแจก (is_active)
     */
    public function adjustStock(Request $request, $id)
    {
        $gift = GameGift::findOrFail((int) $id);
        $validated = $request->validate([
            'stock_remaining' => 'required|integer|min:0|max:10000',
            'is_active' => 'nullable|boolean',
        ]);

        $gift->stock_remaining = (int) $validated['stock_remaining'];
        $gift->is_active = $request->has('is_active') ? (bool) $request->input('is_active') : false;
        $gift->save();

        return redirect()
            ->route('backend.game_gifts')
            ->with('success', 'อัปเดตสต๊อกของแถม ' . $gift->name_th . ' เรียบร้อยแล้ว');
    }
}
