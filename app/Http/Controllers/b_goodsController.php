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
use Illuminate\Database\Schema\Blueprint;
use Exception;

/* My include */
use File;
use App\Models\product;
use App\Models\product_type;
use App\Models\product_brand;
use App\Models\product_category;
use App\Models\product_picture;

use Carbon\Carbon;

/**
 * Controller ฝั่งหลังบ้านสำหรับจัดการสินค้า, รูปภาพ/สเปคสินค้า และข้อมูลหลัก (Type / Category / Brand)
 * รวมถึง endpoint AJAX ดึงหมวดหมู่ตามประเภทสินค้า และการอัปโหลดรูปภาพสินค้า
 */
class b_goodsController extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    /** แสดงรายการสินค้าทั้งหมด พร้อมรองรับกรองตามประเภท, หมวดหมู่, แบรนด์ และสถานะ (status = 2 หมายถึงแสดงทั้งหมด) */
    public function listproduct(Request $request)
    {
        $data['product_type'] = product_type::get();
        $data['product_category'] = product_category::get();
        $data['product_brand'] = product_brand::get();
        $data['product_type_id'] = "";
        $data['product_category_id'] = "";
        $data['product_brand_id'] = "";
        $data['status'] = "2";

        $data['items'] = product::select('product.id',
        'product.name',
        'product.model_name',
        'product.sale_price',
        'product.status',
        'product_type.name as type_name',
        'product_category.name as category_name',
        'product_brand.name as brand_name'
        )
        ->leftJoin('product_type','product_type.id','=','product.product_type_id')
        ->leftJoin('product_category','product_category.id','=','product.product_category_id')
        ->leftJoin('product_brand','product_brand.id','=','product.product_brand_id');

        if(isset($request->product_type_id)) {     
            
            $data['product_type_id'] = $request->product_type_id;
            $data['items']->where('product.product_type_id', $request->product_type_id);

            $data['product_category'] = product_category::where('product_type_id',$request->product_type_id)->get();
        }
        if(isset($request->product_category_id)) {   
            $data['product_category_id'] = $request->product_category_id;         
            $data['items']->where('product.product_category_id', $request->product_category_id);
        }
        if(isset($request->product_brand_id)) {
            $data['product_brand_id'] = $request->product_brand_id;
            $data['items']->where('product.product_brand_id', $request->product_brand_id);
        }
        // status = 2 คือค่า sentinel ของฟอร์มหลังบ้านที่หมายถึง "แสดงทุกสถานะ"
        if(isset($request->status)) {
            if(2 != ($request->status)) {
                $data['status'] = $request->status;
                $data['items']->where('status', $request->status);
            }
        }
        
        $data['items'] = $data['items']->get();

        //dd($data['items']);

        return view('backend/goods/list_product')->with($data);
    }
    /** แสดงฟอร์มเพิ่มสินค้าใหม่พร้อมโหลดตัวเลือก Type / Category / Brand */
    public function newproduct(Request $request)
    {       
        $data = null;
        $data['product_type'] = product_type::get();
        $data['product_category'] = product_category::get();
        $data['product_brand'] = product_brand::get();
        return view('backend/goods/add_product')->with($data);
    }
    /** แสดงหน้ารายละเอียดสินค้า รูปสินค้า (type = 1) และรูปสเปค (type = 2) ตาม id */
    public function viewproduct($id, Request $request)
    {
        $data = array();
        
        $data['model'] = "S7200A200-GHR";
        $data['name'] = "High Power Igniter";
        $data['brand'] = "Flame Safeguard system";
        $data['image_amount'] = 5;
        $data['spec_amount'] = 2;
        //////////////
        
        $data['item'] = product::select('product.id',
        'product.name',
        'product.amount_units',
        'product.model_name',
        'product.original_price',
        'product.sale_price',
        'product.about',
        'product.description',
        'product.status',
        'product.updated_at',
        'product_type.name as type_name',
        'product_category.name as category_name',
        'product_brand.name as brand_name',
        )
        ->where('product.id',$id)
        ->leftJoin('product_type','product_type.id','=','product.product_type_id')
        ->leftJoin('product_category','product_category.id','=','product.product_category_id')
        ->leftJoin('product_brand','product_brand.id','=','product.product_brand_id')
        ->first();

        if(false == isset($data['item'])) {
            return redirect('/backend/listproduct')->with("fail_status","ไม่พบ Product");
        }
        /* get image */
        // ฝั่งหน้าบ้านอ้างอิง type = 1 เป็นรูปสินค้าหลัก และ type = 2 เป็นรูปสเปคสินค้า
        $data['images'] = product_picture::where('product_id',$id)
        ->where('type',1)
        ->get();
        
        $data['specs'] = product_picture::where('product_id',$id)
        ->where('type',2)
        ->get();
        
        return view('backend/goods/view_product')->with($data);
    }
    /** แสดงฟอร์มแก้ไขสินค้า โดยกรองตัวเลือกหมวดหมู่ให้ตรงกับ product_type_id ของสินค้านั้น */
    public function editproduct($id, Request $request)
    {

        $data = null;

        $data['product_type'] = product_type::get();
        $data['product_category'] = product_category::get();
        $data['product_brand'] = product_brand::orderBy('name','asc')->get();
        $data['item'] = product::where('id',$id)->first();
        if(false == isset($data['item'])) {
            return redirect('/backend/listproduct')->with("fail_status","ไม่พบ Product");
        }
        $data['product_category'] = product_category::where('product_type_id',$data['item']->product_type_id)->get();

        /* get image */
        // ฝั่งหน้าบ้านอ้างอิง type = 1 เป็นรูปสินค้าหลัก และ type = 2 เป็นรูปสเปคสินค้า
        $data['images'] = product_picture::where('product_id',$id)
        ->where('type',1)
        ->get();
        
        $data['specs'] = product_picture::where('product_id',$id)
        ->where('type',2)
        ->get();
      
        return view('backend/goods/edit_product')->with($data);
    }
    /** แสดงหน้าอัปโหลดรูปภาพสินค้าหลัก (type = product_image) */
    public function add_img_product($id, Request $request)
    {
        $data = null;
        $data['item'] = product::where('id',$id)->first();
        $data['type']  = "product_image";
        $data['title'] = "Image";
        return view('backend/goods/filedrop_product2')->with($data);
        
    }
    /** แสดงหน้าอัปโหลดรูปภาพสเปคสินค้า (type = product_spec) */
    public function add_img_spec_product($id, Request $request)
    {
        $data = null;
        $data['item'] = product::where('id',$id)->first();
        $data['type']  = "product_spec";
        $data['title'] = "Spec";
        return view('backend/goods/filedrop_product2')->with($data);
        
    }    
    /** แสดงหน้าจัดการประเภทสินค้า (product_type) */
    public function manage_type_product(Request $request)
    {
        $data = null;
        $data['items'] = product_type::get();        
        return view('backend/goods/manage_type_product')->with($data);        
    }
    /** แสดงหน้าจัดการหมวดหมู่สินค้า (product_category) พร้อมชื่อประเภทสินค้าหลัก */
    public function manage_category_product(Request $request)
    {
        $data = null;
        $data['product_type'] = product_type::get();
        $data['items'] = product_category::select('product_category.id',
        'product_category.name',
        'product_type.name as product_type_name',
        )
        ->leftJoin('product_type','product_type.id','=','product_category.product_type_id')
        ->orderBy('product_type.id',"ASC")
        ->get();

        return view('backend/goods/manage_category_product')->with($data);        
    }
    /** แสดงหน้าจัดการแบรนด์สินค้า (product_brand) */
    public function manage_brand_product(Request $request)
    {
        $data = null;
        $data['items'] = product_brand::get();
        return view('backend/goods/manage_brand_product')->with($data);           
    }
    /** ตรวจสอบความถูกต้องและเพิ่มข้อมูลสินค้าใหม่ลงตาราง product (รองรับ POST) */
    public function product_insert(Request $request)
    {
        if ($request->isMethod('post'))
        {
            $validatedData = $request->validate([                                            
                'name' => 'required|max:256',
                'product_type_id' => 'required',
                'product_category_id' => 'required',
                'product_brand_id' => 'required',
                'amount_units' => 'required|numeric',
                'model_name' => 'required|max:256',
                'original_price' => 'required|numeric',
                'sale_price' => 'required|numeric',
                'about' => 'required|max:256',
                'description' => 'required',
                'status' => 'required|numeric',     
            ]); 

            try{
                $user = new product();
                $user->product_type_id = $request->product_type_id;               
                $user->product_category_id = $request->product_category_id;
                $user->product_brand_id = $request->product_brand_id;
                $user->name = $request->name;
                $user->amount_units = $request->amount_units;
                $user->model_name = $request->model_name;
                $user->original_price = $request->original_price;
                $user->sale_price = $request->sale_price;
                $user->about = $request->about;
                $user->description = $request->description;
                $user->status = $request->status;          
                $user->save();
                
            }catch(Exception $ex) {
                
                return redirect('/backend/listproduct')->with("fail_status",$ex->getMessage());
            }

            return redirect('/backend/listproduct')->with("red_status","เพิ่มข้อมูล สินค้า เรียบร้อย");        
        }else{
            return redirect('/backend/listproduct')->with("fail_status","เพิ่มข้อมูล สินค้า ล้มเหลว");   
        }

        
    }    
    /** ตรวจสอบความถูกต้องและอัปเดตข้อมูลสินค้าเดิมตาม id (รองรับ POST) */
    public function product_update(Request $request)
    {        
        if ($request->isMethod('post'))
        {
            $validatedData = $request->validate([                                            
                'name' => 'required|max:256',
                'product_type_id' => 'required',
                'product_category_id' => 'required',
                'product_brand_id' => 'required',
                'amount_units' => 'required|numeric',
                'model_name' => 'required|max:256',
                'original_price' => 'required|numeric',
                'sale_price' => 'required|numeric',
                'about' => 'required|max:256',
                'description' => 'required',
                'status' => 'required|numeric',     
            ]); 

            try{
                
                $item = product::where('id',$request->id)->first();
                if(isset($item)) {
                    $item->product_type_id = $request->product_type_id;               
                    $item->product_category_id = $request->product_category_id;
                    $item->product_brand_id = $request->product_brand_id;
                    $item->name = $request->name;
                    $item->amount_units = $request->amount_units;
                    $item->model_name = $request->model_name;
                    $item->original_price = $request->original_price;
                    $item->sale_price = $request->sale_price;
                    $item->about = $request->about;
                    $item->description = $request->description;
                    $item->status = $request->status;          
                    $item->update();
                }else{
                    return redirect('/backend/listproduct')->with("fail_status","ไม่พบสินค้า");   
                }
                
            }catch(Exception $ex) {
                
                return redirect('/backend/listproduct')->with("fail_status",$ex->getMessage());
            }

            return redirect('/backend/listproduct')->with("red_status","บันทึกข้อมูลเรียบร้อย");        
        }else{
            return redirect('/backend/listproduct')->with("fail_status","เเก้ไขข้อมูล สินค้า ล้มเหลว");   
        }       
    }
    /* Type, Category, Brand */
    /**
     * ตรวจสอบว่าตาราง product_type มีคอลัมน์ sidebar_style หรือยัง หากยังไม่มีจะพยายามสร้างเพิ่มให้
     * เพื่อให้รองรับการกำหนดสไตล์เมนูด้านข้างฝั่งหน้าเว็บโดยไม่ล้มเหลวบนฐานข้อมูลเก่า
     */
    private function hasTypeStyleColumn(): bool
    {
        if (!Schema::hasTable('product_type')) {
            return false;
        }
        if (!Schema::hasColumn('product_type', 'sidebar_style')) {
            try {
                Schema::table('product_type', function (Blueprint $table) {
                    $table->text('sidebar_style')->nullable();
                });
            } catch (Exception $e) {
                return false;
            }
        }
        return Schema::hasColumn('product_type', 'sidebar_style');
    }

    /** เพิ่มประเภทสินค้าใหม่พร้อม sanitize ค่า sidebar_style ก่อนบันทึก */
    public function type_update(Request $request)
    {
        if ($request->isMethod('post'))
        {                        
            $validatedData = $request->validate([                                            
                'name' => 'required|max:64',
                'sidebar_style' => 'nullable|string|max:1000',
            ]); 
            
            try{                           
                $user = new product_type();
                $user->name = $request->name;
                if ($this->hasTypeStyleColumn()) {
                    $cleanStyle = product_type::sanitizeSidebarStyle($request->input('sidebar_style'));
                    $user->sidebar_style = $cleanStyle !== '' ? $cleanStyle : null;
                }
                $user->save();

                return redirect('/backend/manage_type_product')->with("red_status","เพิ่มประเภทสินค้า เรียบร้อย");  
            }catch(Exception $ex) {                
                return redirect('/backend/manage_type_product')->with("fail_status",$ex->getMessage());
            }            
        }else{
            return redirect('/backend/manage_type_product')->with("fail_status","บันทึกไม่สำเร็จ");
        }              
    }
    /** แก้ไขชื่อและค่า sidebar_style ของประเภทสินค้าที่มีอยู่แล้วตาม id */
    public function type_update_name(Request $request)
    {
        if ($request->isMethod('post'))
        {                        
            $validatedData = $request->validate([                                            
                'id' => 'required',
                'name' => 'required|max:64',
                'sidebar_style' => 'nullable|string|max:1000',
            ]); 
            
            try{                           
                $user = product_type::where('id',$request->id)->first();
                if(isset($user)) {
                    $user->name = $request->name;
                    if ($this->hasTypeStyleColumn() && $request->has('sidebar_style')) {
                        $cleanStyle = product_type::sanitizeSidebarStyle($request->input('sidebar_style'));
                        $user->sidebar_style = $cleanStyle !== '' ? $cleanStyle : null;
                    }
                    $user->update();
                }else{
                    return redirect('/backend/manage_type_product')->with("fail_status","ไม่พบ type");
                }
                

                return redirect('/backend/manage_type_product')->with("red_status","บันทึกเรียบร้อย");  
            }catch(Exception $ex) {                
                return redirect('/backend/manage_type_product')->with("fail_status",$ex->getMessage());
            }            
        }else{
            return redirect('/backend/manage_type_product')->with("fail_status","บันทึกไม่สำเร็จ");
        }              
    }
    
    /** เพิ่มหมวดหมู่สินค้าใหม่ภายใต้ product_type_id ที่เลือก */
    public function category_update(Request $request)
    {
        if ($request->isMethod('post'))
        {                        
            $validatedData = $request->validate([                                            
                'name' => 'required|max:64',
                'product_type_id' => 'required'
            ]); 
            
            try{                           
                $user = new product_category();
                $user->name = $request->name;
                $user->product_type_id = $request->product_type_id;
                $user->save();

                return redirect('/backend/manage_category_product')->with("red_status","เพิ่มประเภทสินค้า เรียบร้อย");  
            }catch(Exception $ex) {                
                return redirect('/backend/manage_category_product')->with("fail_status",$ex->getMessage());
            }            
        }else{
            return redirect('/backend/manage_category_product')->with("fail_status","บันทึกไม่สำเร็จ");
        }              
    }
    /** แก้ไขชื่อและประเภทสินค้าหลักของหมวดหมู่สินค้าตาม id */
    public function category_update_name(Request $request)
    {
        if ($request->isMethod('post'))
        {                        
            $validatedData = $request->validate([                                            
                'id' => 'required',
                'product_type_id' => 'required',
                'name' => 'required|max:64'          
            ]); 
            
            try{                           
                $user = product_category::where('id',$request->id)->first();
                if(isset($user)) {
                    $user->name = $request->name;
                    $user->product_type_id = $request->product_type_id;
                    $user->update();
                }else{
                    return redirect('/backend/manage_category_product')->with("fail_status","ไม่พบ category");
                }
                

                return redirect('/backend/manage_category_product')->with("red_status","บันทึกเรียบร้อย");  
            }catch(Exception $ex) {                
                return redirect('/backend/manage_category_product')->with("fail_status",$ex->getMessage());
            }            
        }else{
            return redirect('/backend/manage_category_product')->with("fail_status","บันทึกไม่สำเร็จ");
        }              
    }
    /** เพิ่มแบรนด์สินค้าใหม่ลงตาราง product_brand */
    public function brand_update(Request $request)
    {
        if ($request->isMethod('post'))
        {                        
            $validatedData = $request->validate([                                            
                'name' => 'required|max:64'          
            ]); 
            
            try{                           
                $user = new product_brand();
                $user->name = $request->name;
                $user->save();

                return redirect('/backend/manage_brand_product')->with("red_status","เพิ่มประเภทสินค้า เรียบร้อย");  
            }catch(Exception $ex) {                
                return redirect('/backend/manage_brand_product')->with("fail_status",$ex->getMessage());
            }            
        }else{
            return redirect('/backend/manage_brand_product')->with("fail_status","บันทึกไม่สำเร็จ");
        }              
    }    
    /** แก้ไขชื่อแบรนด์สินค้าที่มีอยู่แล้วตาม id */
    public function brand_update_name(Request $request)
    {
        if ($request->isMethod('post'))
        {                        
            $validatedData = $request->validate([                                            
                'id' => 'required',
                'name' => 'required|max:64'          
            ]); 
            
            try{                           
                $user = product_brand::where('id',$request->id)->first();
                if(isset($user)) {
                    $user->name = $request->name;
                    $user->update();
                }else{
                    return redirect('/backend/manage_brand_product')->with("fail_status","ไม่พบ brand");
                }
                

                return redirect('/backend/manage_brand_product')->with("red_status","บันทึกเรียบร้อย");  
            }catch(Exception $ex) {                
                return redirect('/backend/manage_brand_product')->with("fail_status",$ex->getMessage());
            }            
        }else{
            return redirect('/backend/manage_brand_product')->with("fail_status","บันทึกไม่สำเร็จ");
        }              
    }
    /** แสดงฟอร์มแก้ไขประเภทสินค้าตาม id */
    public function edit_type_product(Request $request)
    {
        $data = null;
        $data['item'] = product_type::where('id',$request->id)->first();  
        if (!isset($data['item'])) {
            return redirect('/backend/manage_type_product')->with("fail_status","ไม่พบประเภทสินค้า");
        }
        $data['items'] = product_type::get();
        return view('backend/goods/edit_type_product')->with($data);        
    }
    /** ลบประเภทสินค้า (บล็อกการลบหากยังมีสินค้าใช้งานประเภทนี้อยู่เพื่อรักษาความสมบูรณ์ของข้อมูล) */
    public function delete_type_product(Request $request)
    {
        if ($request->isMethod('get'))
        {                                              
            try{          
                
                // เช็กก่อนลบว่ามีสินค้าใดอ้างอิง product_type นี้อยู่หรือไม่ เพื่อไม่ให้เกิดข้อมูลกำพร้า
                $product = product::select('name')->where('product_type_id',$request->id)->first();
                if(isset($product)) {
                    $msg = "ไม่สามารถลบได้ เนื่องจากยังมี product ที่ใช้งานประเภทนี้อยู่!!";
                    return redirect('/backend/manage_type_product')->with("fail_status",$msg);
                }
               
                $data = product_type::where('id',$request->id)->first();
                $data->delete();
                
                return redirect('/backend/manage_type_product')->with("red_status","เพิ่มประเภทสินค้า เรียบร้อย");  
            }catch(Exception $ex) {                
                return redirect('/backend/manage_type_product')->with("fail_status",$ex->getMessage());
            }            
        }else{
            return redirect('/backend/manage_type_product')->with("fail_status","บันทึกไม่สำเร็จ");
        }              
    }
    /** แสดงฟอร์มแก้ไขหมวดหมู่สินค้าตาม id */
    public function edit_category_product(Request $request)
    {
        $data = null;
        $data['item'] = product_category::where('id',$request->id)->first();  
        $data['product_type'] = product_type::get();
        return view('backend/goods/edit_category_product')->with($data);        
    }
    /** ลบหมวดหมู่สินค้า (บล็อกการลบหากยังมีสินค้าใช้งานหมวดหมู่นี้อยู่) */
    public function delete_category_product(Request $request)
    {
        if ($request->isMethod('get'))
        {                                              
            try{        
                
                $temp = product::select('name')->where('product_category_id',$request->id)->first();
                if(isset($temp)) {
                    $msg = "ไม่สามารถลบได้ เนื่องจากยังมี product ที่ใช้งานหมวดหมู่นี้อยู่!!";
                    return redirect('/backend/manage_category_product')->with("fail_status",$msg);
                }

                $data = product_category::where('id',$request->id)->first();
                $data->delete();
                
                return redirect('/backend/manage_category_product')->with("red_status","เพิ่มประเภทสินค้า เรียบร้อย");  
            }catch(Exception $ex) {                
                return redirect('/backend/manage_category_product')->with("fail_status",$ex->getMessage());
            }            
        }else{
            return redirect('/backend/manage_category_product')->with("fail_status","บันทึกไม่สำเร็จ");
        }              
    }
    /** แสดงฟอร์มแก้ไขแบรนด์สินค้าตาม id */
    public function edit_brand_product(Request $request)
    {
        $data = null;
        $data['item'] = product_brand::where('id',$request->id)->first();  
        return view('backend/goods/edit_brand_product')->with($data);        
    }
    /** ลบแบรนด์สินค้า (บล็อกการลบหากยังมีสินค้าใช้งานแบรนด์นี้อยู่) */
    public function delete_brand_product(Request $request)
    {
        if ($request->isMethod('get'))
        {                                              
            try{        
                
                $temp = product::select('name')->where('product_brand_id',$request->id)->first();
                if(isset($temp)) {
                    $msg = "ไม่สามารถลบได้ เนื่องจากยังมี product ที่ใช้งานแบรนด์นี้อยู่!!";
                    return redirect('/backend/manage_brand_product')->with("fail_status",$msg);
                }

                $data = product_brand::where('id',$request->id)->first();
                $data->delete();
                
                return redirect('/backend/manage_brand_product')->with("red_status","เพิ่มประเภทสินค้า เรียบร้อย");  
            }catch(Exception $ex) {                
                return redirect('/backend/manage_brand_product')->with("fail_status",$ex->getMessage());
            }            
        }else{
            return redirect('/backend/manage_brand_product')->with("fail_status","บันทึกไม่สำเร็จ");
        }              
    }   
    /** Endpoint AJAX (POST) คืนรายการหมวดหมู่สินค้าตาม product_type_id ที่ส่งมา */
    public function get_category(Request $request)
    {
        if ($request->isMethod('post'))
        {       
            $item = product_category::where('product_type_id',$request->id)->get()->toArray();
            
            return $item;
        }else{
            return "error";
        }              
    }    
    
    /* End Type, Category, Brand */    
    /**
     * รับไฟล์อัปโหลดรูปสินค้าหรือรูปสเปคจาก Dropzone
     * แยกโฟลเดอร์ตาม product id และ type (1 = รูปสินค้า, 2 = รูปสเปค, 0 = อื่นๆ) แล้วบันทึกชื่อไฟล์ลง product_picture
     */
    public function product_upload_img(Request $request)
    {
        try{
            /* check filename */
            $image = $request->file('file');
            $fileClient = $image->getClientOriginalName();        
            $splitName = explode("_",$fileClient);
            $fileImgName = $splitName[0];

            /* get date */
            $date = new \Carbon\Carbon;
            $dateNow = $date->now()->format('ymd_His'); 
                            
            /* re name to increate number of file */
            $imageName = $dateNow."_".uniqid().'.'. $image->extension();

            /* put in public */
            $path = getcwd(); /* This code can use in real server and local host*/        
            $image->move($path."/backend/img/products/product_".$request->id."/".$request->type."_".$request->id,$imageName); 
            
            $data_picture = new product_picture();
            $data_picture->product_id = $request->id;
            $data_picture->name = $imageName;

            if($request->type == "product_image") {
                $data_picture->type = 1;
            }else if($request->type == "product_spec"){
                $data_picture->type = 2;
            }else{
                $data_picture->type = 0;
            }
            
            $data_picture->save();

        }catch(Exception $ex) {           
            return response()->json([
                'success' => $ex->getMessage()
            ]);
        }

        /* return to json */
        return response()->json([
            'success' => $imageName,
            "debug" => $fileClient,
            "storage_path" => storage_path(),
            "public_path" => public_path(),
            "html_public" => $path
        ]);
        
    }
    /** ลบรายการรูปภาพ/สเปคสินค้าออกจากตาราง product_picture ตาม id */
    public function delete_product_img(Request $request)
    {
        if(isset($request->id)) {

            try{
                $data = product_picture::where('id',$request->id)->first();
                if(isset($data)) {
                    $data->delete();
                    return redirect('/backend/editproduct/'.$request->product_id)->with("red_status","ลบ Image Product สำเร็จ");   
                    
                }                
            }catch(Exception $ex) {
                return redirect('/backend/editproduct/'.$request->product_id)->with($ex->getMessage());
            }                 
        }
        
        return redirect('/backend/editproduct/'.$request->product_id)->with("fail_status","ลบ Image Product ผิดพลาด");
    }
    /* Not used : uploader image with count length */
    /** เมธอดเก่าที่ไม่ได้ใช้งานแล้ว — เก็บไว้เพื่ออ้างอิงวิธีอัปโหลดไฟล์แบบนับจำนวนไฟล์เดิม */
    public function old_product_upload_img(Request $request)
    {
        $local = false;
        /* check filename */
        $image = $request->file('file');
        $fileClient = $image->getClientOriginalName();        
        $splitName = explode("_",$fileClient);
        $fileImgName = $splitName[0];

        /* get folder img */
        $getLength = 0;
        $filesInFolder = "dummy";
        try{
            $filesInFolder = File::files('backend\img\products\testProduct'); 
            /* get length file */
            $getLength = sizeof($filesInFolder) + 1; 
        }catch(Exception $ex) {
            
            if(strpos($ex->getMessage(), "directory does not exist")) {
                
                $filesInFolder = "testProduct";                
                $path = public_path().'/backend/img/products/' . $filesInFolder;
                
                File::makeDirectory($path, $mode = 0777, true, true);  
                $getLength = 1;         
            }
        }
                        
        /* re name to increate number of file */
        $imageName = $fileImgName."_".$getLength. '.'. $image->extension();

        /* put in public */

        if($local) {
            /* Local server */
            $image->move(public_path('backend\img\products\\'.$fileImgName),$imageName);
        }else{
            /* Server duckrider */
            $image->move(storage_path('app/public/img/product'),$imageName);
        }
                
        /* return to json */
        return response()->json([
            'success'=>$imageName,
            "debug"=>$fileClient,
            "filesInFolder"=>$filesInFolder,
            "getLength"=>$getLength,
            "publicPath"=>public_path()
        ]);
        
    }
}



