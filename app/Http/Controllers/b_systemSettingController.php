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
use App\Models\link_program;
use App\Models\blog;
use Carbon\Carbon;

class b_systemSettingController extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    /* link_program */
    public function link_program(Request $request)
    {
        $data = null;

        $data['items'] = link_program::select();
        $data['level'] = null;
        $data['status'] = null;

        if(isset($request->status)) {
           
            $data['status'] = $request->status;

            if($request->status == 2) {
                $data['items']->where('status',0);
            }else{
                $data['items']->where('status',$request->status);
            }
            
        }
        if(isset($request->level)) {
            $data['level'] = $request->level;
            $data['items']->where('level',$request->level);
        }
        $data['items'] = $data['items']->get();
       
        return view('backend/system/link_program')->with($data);
    }
    public function add_link_program(Request $request) {
        return view('backend/system/add_link_program');
    }
    public function edit_link_program($id) {
        try{
            $data['item'] = link_program::where('id',$id)->first();
            if(!isset($data['item'])) 
            {
                return redirect('/backend/link_program')->with("fail_status","ไม่พบรายการ");
            }
        }catch(Exception $ex) {
            return redirect('/backend/link_program')->with("fail_status",$ex->getMessage());
        }
    
        return view('backend/system/edit_link_program')->with($data);
    }    
    public function store_link_program(Request $request)
    {
        if ($request->isMethod('post'))
        {
            $validatedData = $request->validate([                                            
                'link' => 'required|max:512',                
                'level' => 'required|numeric',
                'program_name' => 'required|max:256',
                'status' => 'required|numeric',     
            ]); 

            try{
               
                $item = new link_program();
                $item->link = $request->link;               
                $item->level = $request->level;
                $item->program_name = $request->program_name;
                $item->status = $request->status;          
                $item->save();
                
            }catch(Exception $ex) {
                
                return redirect('/backend/add_link_program')->with("fail_status",$ex->getMessage());
            }

            return redirect('/backend/link_program')->with("red_status","เพิ่ม ข้อมูลเรียบร้อย");   
        }else{
            return redirect('/backend/link_program')->with("fail_status","เพิ่มข้อมูล สินค้า ล้มเหลว");   
        }
    }
    public function update_link_program(Request $request)
    {
        if ($request->isMethod('post'))
        {
            $validatedData = $request->validate([                                            
                'link' => 'required|max:512',                
                'level' => 'required|numeric',
                'program_name' => 'required|max:256',
                'status' => 'required|numeric',     
            ]); 

            try{
               
                $item = link_program::where('id', $request->id)->first();
                if(isset($item)) {
                    $item->link = $request->link;               
                    $item->level = $request->level;
                    $item->program_name = $request->program_name;
                    $item->status = $request->status;          
                    $item->update();
                }else{
                    return redirect('/backend/link_program')->with("fail_status","ไม่พบ link program");   
                }
                
            }catch(Exception $ex) {
                
                return redirect('/backend/add_link_program')->with("fail_status",$ex->getMessage());
            }

            return redirect('/backend/link_program')->with("red_status","บันทึกข้อมูลเรียบร้อย");   
        }else{
            return redirect('/backend/link_program')->with("fail_status","update ข้อมูล ล้มเหลว");   
        }  
    }
    public function delete_link_program(Request $request)
    {
        if ($request->isMethod('get'))
        {                                              
            try{                           
                $data = link_program::where('id',$request->id)->first();
                $data->delete();
                
                return redirect('/backend/link_program')->with("red_status","ลบรายการ เสร็จสิ้น");   
            }catch(Exception $ex) {                
                return redirect('/backend/link_program')->with("fail_status",$ex->getMessage());
            }            
        }else{
            return redirect('/backend/link_program')->with("fail_status","บันทึกไม่สำเร็จ");
        }   
        
    }

    /* article */
    public function list_article(Request $request)
    {
        $data = null;
        $data['status'] = null;
        $data['items'] = blog::select();

        if(isset($request->status)) {
           
            $data['status'] = $request->status;

            if($request->status == 2) {
                $data['items']->where('status',0);
            }else{
                $data['items']->where('status',$request->status);
            }
            
        }

        $data['items'] = $data['items']->get();
        return view('backend/system/list_article')->with($data);
    }
    public function add_article(Request $request) {
        return view('backend/system/add_article');
    }
    public function edit_article($id) {

        try{
            $data['item'] = blog::where('id',$id)->first();
            if(!isset($data['item'])) 
            {
                return redirect('/backend/list_article')->with("fail_status","ไม่พบรายการ");
            }
        }catch(Exception $ex) {
            return redirect('/backend/list_article')->with("fail_status",$ex->getMessage());
        }

        return view('backend/system/edit_article')->with($data);
    }
    public function add_img_article($id) {

        try{
            $data['item'] = blog::where('id',$id)->first();
            
            if(!isset($data['item'])) 
            {
                return redirect('/backend/list_article')->with("fail_status","ไม่พบรายการ");
            }
        }catch(Exception $ex) {
            return redirect('/backend/list_article')->with("fail_status",$ex->getMessage());
        }

        return view('backend/system/filedrop_article')->with($data);;
    }
    
    public function store_article(Request $request)
    {
        if ($request->isMethod('post'))
        {
            $validatedData = $request->validate([                                            
                'description' => 'required|max:1024',
                'content' => 'required',
                'title' => 'required|max:256',
                'status' => 'required|numeric',     
            ]); 

            try{
               
                $item = new blog();
                $item->title = $request->title;               
                $item->description = $request->description;
                $item->content = $request->content;
                $item->status = $request->status;          
                $item->save();
                
            }catch(Exception $ex) {
                
                return redirect('/backend/add_article')->with("fail_status",$ex->getMessage());
            }
            return redirect('/backend/list_article')->with("red_status","เพิ่ม ข้อมูลเรียบร้อย");    
        }else{
            return redirect('/backend/list_article')->with("fail_status","เพิ่มข้อมูล สินค้า ล้มเหลว");   
        }
        
    }
    public function update_article(Request $request)
    {
        if ($request->isMethod('post'))
        {
            $validatedData = $request->validate([                                            
                'description' => 'required|max:1024',
                'content' => 'required',
                'title' => 'required|max:256',
                'status' => 'required|numeric',     
            ]); 

            try{
               
                $item = blog::where('id',$request->id)->first();
                if(isset($item)) {

                    $item->title = $request->title;               
                    $item->description = $request->description;
                    $item->content = $request->content;
                    $item->status = $request->status;          
                    $item->update();
                }
                
            }catch(Exception $ex) {
                
                return redirect('/backend/edit_article')->with("fail_status",$ex->getMessage());
            }
            return redirect('/backend/list_article')->with("red_status","บันทึกข้อมูลเรียบร้อย"); 
        }else{
            return redirect('/backend/list_article')->with("fail_status","เพิ่มข้อมูล สินค้า ล้มเหลว");   
        }

          
    }
    public function delete_article(Request $request)
    {
        if ($request->isMethod('get'))
        {                                              
            try{                           
                $data = blog::where('id',$request->id)->first();
                $data->delete();
                
                return redirect('/backend/list_article')->with("red_status","ลบรายการ เสร็จสิ้น");   
            }catch(Exception $ex) {                
                return redirect('/backend/list_article')->with("fail_status",$ex->getMessage());
            }            
        }else{
            return redirect('/backend/list_article')->with("fail_status","บันทึกไม่สำเร็จ");
        }   
       
    }
    public function article_upload_img(Request $request)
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
            $image->move($path."/backend/img/blogs/blog_".$request->id,$imageName); 
            
            $data_picture = blog::where('id',$request->id)->first();
            $data_picture->img = $imageName;            
            $data_picture->update();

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
    public function delete_article_img(Request $request)
    {
        if(isset($request->id)) {
           
            try{
                $data = blog::where('id',$request->id)->first();
               
                if(isset($data)) {
                    $data->img = "";
                    $data->update();

                    return redirect('/backend/edit_article/'.$request->id)->with("red_status","ลบ Image Product สำเร็จ");   
                    
                }                
            }catch(Exception $ex) {
                return redirect('/backend/edit_article/'.$request->id)->with($ex->getMessage());
            }                 
        }
        
        return redirect('/backend/edit_article/'.$request->id)->with("fail_status","ลบ Image Product ผิดพลาด");
    }
}



