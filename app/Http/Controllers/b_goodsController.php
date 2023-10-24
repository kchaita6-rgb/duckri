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

use Carbon\Carbon;

class b_goodsController extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function listproduct(Request $request)
    {

        $data['type'] = ['All',        
        'Automation system',
        'Machine system',
        'Maintenance tools',
        'Sensor & Vision'];



        $data['category'] = ['All'];


        return view('backend/goods/list_product')->with($data);
    }
    public function newproduct(Request $request)
    {
        return view('backend/goods/add_product');
    }
    public function viewproduct($id, Request $request)
    {
        $data = array();
        if($id == 1) {
            $data['model'] = "S7200A200-GHR";
            $data['name'] = "High Power Igniter";
            $data['brand'] = "Flame Safeguard system";
            $data['image_amount'] = 5;
            $data['spec_amount'] = 2;
        }else if($id == 2){
            $data['model'] = "FTH50K";
            $data['name'] = "Temperature Sensor Ultra-Compact digital Radiation";
            $data['brand'] = "Keyence";
            $data['image_amount'] = 2;
            $data['spec_amount'] = 3;
        }
        return view('backend/goods/view_product')->with($data);
    }
    public function editproduct($id, Request $request)
    {
        $data = array();
        if($id == 1) {
            $data['model'] = "S7200A200-GHR";
            $data['name'] = "High Power Igniter";
            $data['brand'] = "Flame Safeguard system";
            $data['image_amount'] = 5;
            $data['spec_amount'] = 2;
        }else if($id == 2){
            $data['model'] = "FTH50K";
            $data['name'] = "Temperature Sensor Ultra-Compact digital Radiation";
            $data['brand'] = "Keyence";
            $data['image_amount'] = 2;
            $data['spec_amount'] = 3;
        }

        return view('backend/goods/edit_product')->with($data);
        //return view('backend/goods/filedrop_product2')->with($data);
        
    }
    public function add_img_product(Request $request)
    {
        
        $data['model'] = "S7200A200-GHR";

        return view('backend/goods/filedrop_product2')->with($data);;
        
    }
    public function manage_type_product(Request $request)
    {
        
        return view('backend/goods/manage_type_product');
        
    }
    public function product_insert(Request $request)
    {
        return redirect('/backend/listproduct')->with("red_status","เพิ่มข้อมูล สินค้า เรียบร้อย");        
    }    
    public function type_update(Request $request)
    {
        return redirect('/backend/manage_type_product')->with("red_status","เพิ่มประเภทสินค้า เรียบร้อย");        
    }
    public function product_update(Request $request)
    {
        return redirect('/backend/listproduct')->with("red_status","บันทึกข้อมูลเรียบร้อย");        
    }
    public function product_upload_img(Request $request)
    {

        /* check filename */
        $image = $request->file('file');
        $fileClient = $image->getClientOriginalName();        
        $splitName = explode("_",$fileClient);
        $fileImgName = $splitName[0];

                        
        /* re name to increate number of file */
        $imageName = $fileImgName."_".uniqid(). '.'. $image->extension();

        /* put in public */
        $path = getcwd(); /* This code can use in real server and local host*/        
        $image->move($path."/backend/img/products",$imageName); 
                        
        /* return to json */
        return response()->json([
            'success' => $imageName,
            "debug" => $fileClient,
            "storage_path" => storage_path(),
            "public_path" => public_path(),
            "html_public" => $path
        ]);
        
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



