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
use Illuminate\Support\Facades\Schema;
use Exception;

/* My include */
use App\Models\purchase_order;
use App\Models\relate_order_product;
use App\Models\quatation;
use App\Models\CustomerNotification;
use App\Models\users;
use App\Mail\QuotationSentMail;
use App\Services\OrderTrackingService;
use Illuminate\Support\Facades\Mail;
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
                $rawOrderNo = ltrim(trim((string)$request->order_number), '#');
                $numericString = (int)preg_replace('/[^0-9]/', '', $rawOrderNo);
                $data['items']->where(function($q) use ($rawOrderNo, $numericString) {
                    $q->where('order_number', 'like', '%' . $rawOrderNo . '%');
                    if ($numericString > 0) {
                        $q->orWhere('id', $numericString);
                    }
                });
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
                    $existingCols = $this->getTableColumns('purchase_order');

                    $item->status = $request->status;
                    if ((empty($existingCols) || isset($existingCols['tracking_number'])) && $request->has('tracking_number')) {
                        $item->tracking_number = trim((string) $request->input('tracking_number', ''));
                    }
                    if ((empty($existingCols) || isset($existingCols['admin_note'])) && $request->has('admin_note')) {
                        $item->admin_note = trim((string) $request->input('admin_note', ''));
                    }
                    if (empty($existingCols) || isset($existingCols['order_number'])) {
                        if ($request->filled('order_number')) {
                            $item->order_number = substr(trim((string) $request->input('order_number')), 0, 16);
                        } elseif (empty($item->order_number)) {
                            $item->order_number = 'PO-' . str_pad((string) $item->id, 5, '0', STR_PAD_LEFT);
                        }
                    }
                    $item->update();
                    if ($request->input('redirect_to') === 'tracking-sync') {
                        return redirect('/backend/tracking-sync?code=' . urlencode($item->order_number))->with('red_status', 'บันทึกและซิงก์สถานะเรียบร้อยแล้ว');
                    }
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
    /**
     * Get flipped column names for a table to guard optional schema fields.
     */
    private function getTableColumns(string $table): array
    {
        try {
            return array_flip(Schema::getColumnListing($table));
        } catch (Exception $e) {
            return [];
        }
    }

    private function quotationSelectColumns(array $columns)
    {
        $existing = $this->getTableColumns('quatation');

        $selects = [];
        foreach ($columns as $col) {
            if (empty($existing) || isset($existing[$col])) {
                $selects[] = 'quatation.' . $col;
            } else {
                $selects[] = DB::raw('NULL as `' . $col . '`');
            }
        }

        return $selects;
    }

    public function list_quotation(Request $request)
    {
        $data['status'] = -1;
        $selects = $this->quotationSelectColumns([
            'id',
            'quote_number',
            'name',
            'phone',
            'company',
            'email',
            'quote_type',
            'items_json',
            'status',
            'admin_note',
            'pdf_path',
            'sent_at',
            'total_amount',
            'created_at',
        ]);
        $selects[] = 'solution.name as solution_name';

        $data['items'] = quatation::select($selects);
        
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
        $selects = $this->quotationSelectColumns([
            'id',
            'quote_number',
            'name',
            'user_id',
            'email',
            'phone',
            'company',
            'quote_type',
            'items_json',
            'status',
            'admin_note',
            'pdf_path',
            'sent_at',
            'total_amount',
            'detail',
            'created_at',
            'updated_at',
        ]);
        $selects[] = 'solution.name as solution_name';
        $selects[] = 'solution.id as solution_id';

        $data['item'] = quatation::select($selects)
        ->where('quatation.id',$id)
        ->leftJoin('solution','solution.id','=','quatation.solution_id')
        ->first();
        if(isset($data['item'])) {
            $data['quote_items'] = !empty($data['item']->items_json)
                ? (json_decode($data['item']->items_json, true) ?: [])
                : [];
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
                $existingCols = $this->getTableColumns('quatation');

                $item->status = $request->status;
                if ((empty($existingCols) || isset($existingCols['admin_note'])) && $request->has('admin_note')) {
                    $item->admin_note = trim((string) $request->input('admin_note', ''));
                }
                if (empty($existingCols) || isset($existingCols['quote_number'])) {
                    if ($request->filled('quote_number')) {
                        $item->quote_number = substr(trim((string) $request->input('quote_number')), 0, 32);
                    } elseif (empty($item->quote_number)) {
                        $item->quote_number = 'QT-' . str_pad((string) $item->id, 5, '0', STR_PAD_LEFT);
                    }
                }
                $item->update();
            }else{
                return redirect('/backend/list_quotation')->with("red_fail", "ไม่พบ ใบร้องขอ");   
            }
        }catch(Exception $ex) {
            return redirect('/backend/list_quotation')->with("red_fail",$ex->getMessage());   
        }
        

        if ($request->input('redirect_to') === 'tracking-sync') {
            $qCode = isset($item) ? ($item->quote_number ?: ('QT-' . str_pad((string) $item->id, 5, '0', STR_PAD_LEFT))) : '';
            return redirect('/backend/tracking-sync?code=' . urlencode($qCode))->with('red_status', 'บันทึกและซิงก์สถานะใบเสนอราคาเรียบร้อยแล้ว');
        }

        return redirect('/backend/list_quotation')->with("red_status","บันทึกข้อมูลเรียบร้อย");        
    }

    public function quotation_builder($id, Request $request)
    {
        $selects = $this->quotationSelectColumns([
            'id',
            'quote_number',
            'name',
            'user_id',
            'email',
            'phone',
            'company',
            'quote_type',
            'items_json',
            'status',
            'admin_note',
            'canvas_json',
            'pdf_path',
            'total_amount',
            'sent_at',
            'detail',
            'created_at',
            'updated_at',
        ]);
        $selects[] = 'solution.name as solution_name';
        $selects[] = 'solution.id as solution_id';

        $item = quatation::select($selects)
            ->where('quatation.id', $id)
            ->leftJoin('solution', 'solution.id', '=', 'quatation.solution_id')
            ->first();

        if (!$item) {
            return redirect('/backend/list_quotation')->with('red_fail', 'ไม่พบใบขอเสนอราคา');
        }

        $quoteItems = !empty($item->items_json)
            ? (json_decode($item->items_json, true) ?: [])
            : [];

        $qtCode = $item->quote_number ?: ('QT-' . str_pad((string) $item->id, 5, '0', STR_PAD_LEFT));

        return view('backend/purchaseorder/quotation_builder', [
            'item' => $item,
            'qtCode' => $qtCode,
            'quote_items' => is_array($quoteItems) ? $quoteItems : [],
        ]);
    }

    public function save_quotation_canvas($id, Request $request)
    {
        $item = quatation::where('id', $id)->first();
        if (!$item) {
            return response()->json(['ok' => false, 'message' => 'ไม่พบใบขอเสนอราคา'], 404);
        }

        $existingCols = $this->getTableColumns('quatation');
        if (empty($existingCols) || isset($existingCols['canvas_json'])) {
            $item->canvas_json = (string) $request->input('canvas_json', '');
        }
        if ((empty($existingCols) || isset($existingCols['total_amount'])) && $request->filled('total_amount')) {
            $item->total_amount = (float) $request->input('total_amount');
        }
        if ((empty($existingCols) || isset($existingCols['quote_number'])) && empty($item->quote_number)) {
            $item->quote_number = 'QT-' . str_pad((string) $item->id, 5, '0', STR_PAD_LEFT);
        }
        if ((empty($existingCols) || isset($existingCols['admin_note'])) && $request->has('admin_note')) {
            $item->admin_note = trim((string) $request->input('admin_note', ''));
        }
        $item->save();

        return response()->json([
            'ok' => true,
            'message' => 'บันทึกร่างใบเสนอราคาเรียบร้อยแล้ว',
            'quote_number' => $item->quote_number,
        ]);
    }

    public function send_quotation_to_customer($id, Request $request)
    {
        $request->validate([
            'pdf_file' => 'nullable|file|mimetypes:application/pdf|max:10240',
            'canvas_json' => 'nullable|string',
            'total_amount' => 'nullable|numeric',
            'admin_note' => 'nullable|string|max:1000',
            'quote_number' => 'nullable|string|max:32',
        ]);

        $item = quatation::where('id', $id)->first();
        if (!$item) {
            return response()->json(['ok' => false, 'message' => 'ไม่พบใบขอเสนอราคา'], 404);
        }

        $existingCols = $this->getTableColumns('quatation');
        $qtCode = trim((string) $request->input('quote_number', ''));
        if ($qtCode === '') {
            $qtCode = $item->quote_number ?: ('QT-' . str_pad((string) $item->id, 5, '0', STR_PAD_LEFT));
        }
        $qtCode = substr($qtCode, 0, 32);

        $pdfRelativePath = $item->pdf_path ?? null;
        $pdfAbsolutePath = null;
        if ($request->hasFile('pdf_file')) {
            $dir = public_path('uploads/quotations');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $safeCode = preg_replace('/[^A-Za-z0-9_-]/', '', $qtCode) ?: ('QT-' . $item->id);
            $filename = $safeCode . '_' . time() . '.pdf';
            $request->file('pdf_file')->move($dir, $filename);
            $pdfRelativePath = 'uploads/quotations/' . $filename;
            $pdfAbsolutePath = $dir . DIRECTORY_SEPARATOR . $filename;
        } elseif (!empty($pdfRelativePath) && is_file(public_path($pdfRelativePath))) {
            $pdfAbsolutePath = public_path($pdfRelativePath);
        }

        // Resolve registered (signed-up) member only
        $registeredUser = null;
        if ((int) $item->user_id > 0) {
            $registeredUser = users::where('id', (int) $item->user_id)->where('user_type', 1)->first();
        }
        if (!$registeredUser && !empty($item->email)) {
            $registeredUser = users::where('email', trim((string) $item->email))->where('user_type', 1)->first();
        }

        $item->status = 1;
        if (empty($existingCols) || isset($existingCols['quote_number'])) {
            $item->quote_number = $qtCode;
        }
        if ((empty($existingCols) || isset($existingCols['canvas_json'])) && $request->filled('canvas_json')) {
            $item->canvas_json = (string) $request->input('canvas_json');
        }
        if ((empty($existingCols) || isset($existingCols['pdf_path'])) && $pdfRelativePath) {
            $item->pdf_path = $pdfRelativePath;
        }
        if ((empty($existingCols) || isset($existingCols['total_amount'])) && $request->filled('total_amount')) {
            $item->total_amount = (float) $request->input('total_amount');
        }
        if (empty($existingCols) || isset($existingCols['sent_at'])) {
            $item->sent_at = Carbon::now();
        }
        if ((empty($existingCols) || isset($existingCols['admin_note'])) && $request->has('admin_note')) {
            $item->admin_note = trim((string) $request->input('admin_note', ''));
        }
        if ($registeredUser && (int) $item->user_id === 0) {
            $item->user_id = (int) $registeredUser->id;
        }
        $item->save();

        // Send email to customer
        $mailSent = false;
        $mailError = null;
        if (!empty($item->email)) {
            try {
                $details = [
                    'quote_number' => $qtCode,
                    'customer_name' => $item->name,
                    'company' => $item->company,
                    'total_amount' => $item->total_amount ?? null,
                    'admin_note' => $item->admin_note ?? '',
                    'is_registered_member' => (bool) $registeredUser,
                ];
                $subjectLine = "ใบเสนอราคา {$qtCode} จากบริษัท ดั๊กไรเดอร์ส จำกัด (DuckRiders)";
                $safeFilename = (preg_replace('/[^A-Za-z0-9_-]/', '', $qtCode) ?: 'quotation') . '.pdf';
                Mail::to($item->email)->send(new QuotationSentMail($details, $subjectLine, $pdfAbsolutePath, $safeFilename));
                $mailSent = true;
            } catch (Exception $e) {
                $mailError = $e->getMessage();
            }
        }

        // Create in-app notification ONLY for signed-up users
        $notifiedUser = false;
        if ($registeredUser && Schema::hasTable('customer_notifications')) {
            CustomerNotification::create([
                'user_id' => (int) $registeredUser->id,
                'type' => 'quotation_sent',
                'title' => "ได้รับใบเสนอราคา {$qtCode}",
                'message' => 'ทีมงานได้จัดทำและส่งใบเสนอราคาให้ท่านแล้ว สามารถเปิดดูหรือดาวน์โหลด PDF ได้ที่หน้าประวัติการสั่งซื้อ / โปรไฟล์',
                'link' => '/purchase_history?code=' . urlencode($qtCode),
                'reference_code' => $qtCode,
                'is_read' => false,
            ]);
            $notifiedUser = true;
        }

        return response()->json([
            'ok' => true,
            'qt_code' => $qtCode,
            'pdf_url' => $pdfRelativePath ? asset($pdfRelativePath) : null,
            'mail_sent' => $mailSent,
            'mail_error' => $mailError,
            'notified_user' => $notifiedUser,
            'message' => $notifiedUser
                ? 'ส่งใบเสนอราคาทางอีเมล หน้าโปรไฟล์ และแจ้งเตือนสมาชิกเรียบร้อยแล้ว'
                : 'ส่งใบเสนอราคาทางอีเมลเรียบร้อยแล้ว (ลูกค้าไม่ได้สมัครสมาชิก จึงไม่สร้างแจ้งเตือนในโปรไฟล์)',
        ]);
    }

    public function tracking_sync(Request $request)
    {
        $service = new OrderTrackingService();
        $code = trim((string) $request->query('code', ''));
        $previewMode = $request->query('preview', 'owner') === 'guest' ? 'guest' : 'owner';

        if ($code === '') {
            $latestOrder = purchase_order::orderByDesc('id')->first();
            if ($latestOrder) {
                $code = OrderTrackingService::formatOrderCode($latestOrder);
            } else {
                $latestQuote = quatation::orderByDesc('id')->first();
                if ($latestQuote) {
                    $code = OrderTrackingService::formatQuotationCode($latestQuote);
                }
            }
        }

        $ownerMatches = $code !== '' ? $service->searchByCode($code, null) : [];
        // For owner preview inside backend, build an owner-authenticated version using the record's user_id or forced owner view
        $activeRecord = $ownerMatches[0] ?? null;
        if ($activeRecord) {
            if ($previewMode === 'owner') {
                // Reload with owner visibility if user_id > 0, or force full details in preview
                $ownerId = $activeRecord['record_type'] === 'order'
                    ? (int) optional(purchase_order::find($activeRecord['id']))->user_id
                    : (int) optional(quatation::find($activeRecord['id']))->user_id;
                if ($ownerId > 0) {
                    $reloaded = $service->searchByCode($code, $ownerId);
                    if (!empty($reloaded[0])) {
                        $activeRecord = $reloaded[0];
                    }
                } else {
                    $activeRecord['is_owner'] = true;
                    if ($activeRecord['record_type'] === 'order') {
                        $activeRecord['detail_url'] = '/order_detail/' . $activeRecord['id'];
                    }
                }
            }
        }

        $recentOrders = purchase_order::orderByDesc('id')->take(5)->get();
        $recentQuotes = quatation::orderByDesc('id')->take(5)->get();

        return view('backend/purchaseorder/tracking_sync', [
            'code' => $code,
            'previewMode' => $previewMode,
            'activeRecord' => $activeRecord,
            'recentOrders' => $recentOrders,
            'recentQuotes' => $recentQuotes,
            'orderStatuses' => OrderTrackingService::ORDER_STATUS_META,
            'quoteStatuses' => OrderTrackingService::QUOTATION_STATUS_META,
        ]);
    }
}



 