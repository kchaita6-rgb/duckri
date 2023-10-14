<?php
namespace App\Http\Controllers;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Exception;

/* My include */

use Carbon\Carbon;

class b_purchaseorderController extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function list_purchaseorder(Request $request)
    {
        return view('backend/purchaseorder/list_purchaseorder');
    }
    public function purchaseorder_view($id, Request $request)
    {
        return view('backend/purchaseorder/purchaseorder_view');
    }
    public function purchaseorder_update(Request $request)
    {
        return redirect('/backend/list_purchaseorder')->with("red_status","บันทึกข้อมูลเรียบร้อย");        
    }
    public function purchaseorder_cancle(Request $request)
    {
        return redirect('/backend/list_purchaseorder')->with("red_fail","ยกเลิกคำสั่งออเดอร์");        
    }
    public function list_quotation(Request $request)
    {
        return view('backend/purchaseorder/list_quatation');
    }
    public function update_quotation(Request $request)
    {
        return redirect('/backend/list_quotation')->with("red_status","บันทึกข้อมูลเรียบร้อย");        
    }
}



