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
use App\Models\purchase_order;
use App\Models\relate_order_product;
use App\Models\quatation;
use Carbon\Carbon;

class b_purchaseorderController extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function list_purchaseorder(Request $request)
    {
        $data = null;
        $data['order_status_text'] = Config::get('globalconfig.order_status_text');
        /* get amount status */
        $data['status_neworder'] = purchase_order::where('status',0)->count();
        $data['status_paymentsuccess'] = purchase_order::where('status',1)->count();
        $data['status_preparesuccess'] = purchase_order::where('status',2)->count();
        $data['status_ordersuccess'] = purchase_order::where('status',3)->count();
      
        /* get order */
        $data['check0'] = true;
        $data['check1'] = true;
        $data['check2'] = true;
        $data['check3'] = true;
        $data['check4'] = true;
        $data['order_number'] = null;        
        $data['daterange'] = null;

        $data['items'] = purchase_order::select();

        if ($request->isMethod('post')) {
            if(isset($request->daterange)) {
                $data['daterange'] = $request->daterange;
                $dateArray = explode('-', $request->daterange);
            
                $outputString = trim(str_replace('/', '-', $dateArray[0]));
                // Create a DateTime object from the input date
                $dateObject = \DateTime::createFromFormat('m-d-Y', $outputString);
                // Format the date in YYYY-MM-DD format
                $outputDateFrom = $dateObject->format('Y-m-d');

                $outputString = trim(str_replace('/', '-', $dateArray[1]));
                // Create a DateTime object from the input date
                $dateObject = \DateTime::createFromFormat('m-d-Y', $outputString);
                // Format the date in YYYY-MM-DD format
                $outputDateTo = $dateObject->format('Y-m-d');
                
                $data['items']->whereBetween('updated_at',[$outputDateFrom." 00:00:00",$outputDateTo." 23:59:59"]);
            }
            if(isset($request->order_number)) {
                $data['order_number'] = $request->order_number;
                $numericString = (int)preg_replace('/[^0-9]/', '', $request->order_number);           
                //dd($numericString);
                $data['items']->where('id',$numericString);
            }
            if(!isset($request->check0)) {
                //dd($request->check0);
                $data['check0'] = $request->check0;
                $data['items']->where('status','!=',0);
            }
            if(!isset($request->check1)) {
                $data['check1'] = $request->check1;
                $data['items']->where('status','!=',1);
            }
            if(!isset($request->check2)) {
                $data['check2'] = $request->check2;
                $data['items']->where('status','!=',2);
            }
            if(!isset($request->check3)) {
                $data['check3'] = $request->check3;
                $data['items']->where('status','!=',3);
            }
            if(!isset($request->check4)) {
                $data['check4'] = $request->check4;
                $data['items']->where('status','!=',4);
            }
        }
        $data['items'] = $data['items']->get();
        
        return view('backend/purchaseorder/list_purchaseorder')->with($data);
    }
    public function purchaseorder_view($id, Request $request)
    {
        $data = null;
        $data['order_status_text'] = Config::get('globalconfig.order_status_text');

        $data['item'] = purchase_order::where('id',$id)->first();

        $data['products'] = relate_order_product::select('product.id',
        'product.name',
        'product.model_name',
        'product.about',
        'relate_order_product.amount',
        'relate_order_product.price',
        )
        ->where('purchase_order_id',$id)
        ->leftJoin('product','product.id','=','relate_order_product.product_id')
        ->get();
        
        return view('backend/purchaseorder/purchaseorder_view')->with($data);
    }
    public function purchaseorder_update(Request $request)
    {
        if ($request->isMethod('post')) {

            $item = purchase_order::where('id',$request->id)->first();
            
            if(isset($item)) {
                try{
                    $item->status = $request->status;
                    $item->update();
                    return redirect('/backend/list_purchaseorder')->with("red_status","บันทึกข้อมูลเรียบร้อย");   
                }catch(Exception $ex) {
                    return redirect('/backend/list_purchaseorder')->with("red_fail",$ex->getMessage());
                }
                
            }else{
                return redirect('/backend/list_purchaseorder')->with("red_fail","ผิดพลาด ไม่พบ order");
            }

                 
        }else{
            return redirect('/backend/list_purchaseorder')->with("red_fail","ผิดพลาด");
        }        
    }
    public function list_quotation(Request $request)
    {
        $data['status'] = -1;
        $data['items'] = quatation::select('quatation.id',
        'quatation.name', 
        'quatation.phone',
        'quatation.email',
        'quatation.status',
        'quatation.created_at',
        'solution.name as solution_name',
        );
        
        if(isset($request->status)) {
            $data['status'] = $request->status;
            if($request->status != "-1") {
                $data['items']->where('quatation.status',$request->status);
            }
            
        }
        $data['items'] = $data['items']->leftJoin('solution','solution.id','=','quatation.solution_id')
        ->get();

        return view('backend/purchaseorder/list_quatation')->with($data);
    }
    public function view_quotation($id, Request $request)
    {
        $data = null;

        $data['item'] = quatation::select('quatation.id',
        'quatation.name',
        'quatation.user_id',
        'quatation.email',
        'quatation.phone',
        'quatation.status',
        'quatation.detail',
        'quatation.created_at',
        'quatation.updated_at',
        'solution.name as solution_name',
        'solution.id as solution_id',       
        )
        ->where('quatation.id',$id)
        ->leftJoin('solution','solution.id','=','quatation.solution_id')
        ->first();
        if(isset($data['item'])) {
            return view('backend/purchaseorder/view_quatation')->with($data);   
        }else{
            return redirect('/backend/list_quotation')->with("red_fail", "ไม่พบ ใบร้องขอ");
        }
            
    }
    public function update_quotation(Request $request)
    {
        $validatedData = $request->validate([                                            
            'id' => 'required|numeric',                             
            'status' => 'required|numeric',              
        ]); 
        try{
            $item = quatation::where('id',$request->id)->first();
            if(isset($item)) {
                $item->status = $request->status;
                $item->update();
            }else{
                return redirect('/backend/list_quotation')->with("red_fail", "ไม่พบ ใบร้องขอ");   
            }
        }catch(Exception $ex) {
            return redirect('/backend/list_quotation')->with("red_fail",$ex->getMessage());   
        }
        

        return redirect('/backend/list_quotation')->with("red_status","บันทึกข้อมูลเรียบร้อย");        
    }
}



 