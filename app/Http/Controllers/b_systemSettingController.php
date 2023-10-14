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

class b_systemSettingController extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function link_program(Request $request)
    {
        return view('backend/system/link_program');
    }
    public function add_link_program(Request $request) {
        return view('backend/system/add_link_program');
    }
    public function edit_link_program($id) {
        return view('backend/system/edit_link_program');
    }    
    public function store_link_program(Request $request)
    {
        return redirect('/backend/link_program')->with("red_status","เพิ่ม ข้อมูลเรียบร้อย");   
    }
    public function update_link_program(Request $request)
    {
        return redirect('/backend/link_program')->with("red_status","บันทึกข้อมูลเรียบร้อย");   
    }
    public function delete_link_program(Request $request)
    {
        return redirect('/backend/link_program')->with("red_status","ลบรายการ เสร็จสิ้น");   
    }


    public function list_article(Request $request)
    {
        return view('backend/system/list_article');
    }
    public function add_article(Request $request) {
        return view('backend/system/add_article');
    }
    public function edit_article($id) {
        return view('backend/system/edit_article');
    }
    public function add_img_article($id) {
        return view('backend/system/filedrop_article');
    }
    
    public function store_article(Request $request)
    {
        //dd($request->content);
        return redirect('/backend/list_article')->with("red_status","เพิ่ม ข้อมูลเรียบร้อย");   
    }
    public function update_article(Request $request)
    {
        return redirect('/backend/list_article')->with("red_status","บันทึกข้อมูลเรียบร้อย");   
    }
    public function delete_article(Request $request)
    {
        return redirect('/backend/list_article')->with("red_status","ลบรายการ เสร็จสิ้น");   
    }
    public function article_upload_img(Request $request)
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
        $image->move($path."/backend/img/article",$imageName); 
                        
        /* return to json */
        return response()->json([
            'success' => $imageName,
            "debug" => $fileClient,
            "storage_path" => storage_path(),
            "public_path" => public_path(),
            "html_public" => $path
        ]);
        
    }

}



