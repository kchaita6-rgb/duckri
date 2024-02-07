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
use File;
use App\Models\product;
use App\Models\product_type;
use App\Models\product_brand;
use App\Models\product_category;
use App\Models\product_picture;

use Carbon\Carbon;

class b_goodsController extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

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
    public function newproduct(Request $request)
    {       
        $data = null;
        $data['product_type'] = product_type::get();
        $data['product_category'] = product_category::get();
        $data['product_brand'] = product_brand::get();
        return view('backend/goods/add_product')->with($data);
    }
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
        $data['images'] = product_picture::where('product_id',$id)
        ->where('type',1)
        ->get();
        
        $data['specs'] = product_picture::where('product_id',$id)
        ->where('type',2)
        ->get();
        
        return view('backend/goods/view_product')->with($data);
    }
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
        $data['images'] = product_picture::where('product_id',$id)
        ->where('type',1)
        ->get();
        
        $data['specs'] = product_picture::where('product_id',$id)
        ->where('type',2)
        ->get();
      
        return view('backend/goods/edit_product')->with($data);
    }
    public function add_img_product($id, Request $request)
    {
        $data = null;
        $data['item'] = product::where('id',$id)->first();
        $data['type']  = "product_image";
        $data['title'] = "Image";
        return view('backend/goods/filedrop_product2')->with($data);
        
    }
    public function add_img_spec_product($id, Request $request)
    {
        $data = null;
        $data['item'] = product::where('id',$id)->first();
        $data['type']  = "product_spec";
        $data['title'] = "Spec";
        return view('backend/goods/filedrop_product2')->with($data);
        
    }    
    public function manage_type_product(Request $request)
    {
        $data = null;
        $data['items'] = product_type::get();        
        return view('backend/goods/manage_type_product')->with($data);        
    }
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
    public function manage_brand_product(Request $request)
    {
        $data = null;
        $data['items'] = product_brand::get();
        return view('backend/goods/manage_brand_product')->with($data);           
    }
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
    public function type_update(Request $request)
    {
        if ($request->isMethod('post'))
        {                        
            $validatedData = $request->validate([                                            
                'name' => 'required|max:64'          
            ]); 
            
            try{                           
                $user = new product_type();
                $user->name = $request->name;
                $user->save();

                return redirect('/backend/manage_type_product')->with("red_status","เพิ่มประเภทสินค้า เรียบร้อย");  
            }catch(Exception $ex) {                
                return redirect('/backend/manage_type_product')->with("fail_status",$ex->getMessage());
            }            
        }else{
            return redirect('/backend/manage_type_product')->with("fail_status","บันทึกไม่สำเร็จ");
        }              
    }
    public function type_update_name(Request $request)
    {
        if ($request->isMethod('post'))
        {                        
            $validatedData = $request->validate([                                            
                'id' => 'required',
                'name' => 'required|max:64'          
            ]); 
            
            try{                           
                $user = product_type::where('id',$request->id)->first();
                if(isset($user)) {
                    $user->name = $request->name;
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
    public function edit_type_product(Request $request)
    {
        $data = null;
        $data['item'] = product_type::where('id',$request->id)->first();  
        return view('backend/goods/edit_type_product')->with($data);        
    }
    public function delete_type_product(Request $request)
    {
        if ($request->isMethod('get'))
        {                                              
            try{          
                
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
    public function edit_category_product(Request $request)
    {
        $data = null;
        $data['item'] = product_category::where('id',$request->id)->first();  
        $data['product_type'] = product_type::get();
        return view('backend/goods/edit_category_product')->with($data);        
    }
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
    public function edit_brand_product(Request $request)
    {
        $data = null;
        $data['item'] = product_brand::where('id',$request->id)->first();  
        return view('backend/goods/edit_brand_product')->with($data);        
    }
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



