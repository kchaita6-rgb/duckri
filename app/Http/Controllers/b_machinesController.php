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
use App\Models\solution;
use App\Models\solution_picture;

use Carbon\Carbon;

/**
 * Controller ฝั่งหลังบ้านสำหรับจัดการข้อมูลเครื่องจักร/โซลูชัน (ตาราง solution) และรูปภาพประกอบ (solution_picture)
 */
class b_machinesController extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    /** แสดงรายการเครื่องจักร/โซลูชันทั้งหมดพร้อมดึงรูปภาพแรก (MIN) มาแสดงเป็น thumbnail */
    public function listmachine(Request $request)
    {
        $data['items'] = solution::select(
            'solution.id',
            'solution.name',
            'solution.about',
            'solution.price',
            'solution.status',
            'solution.created_at',
            'solution.updated_at',
            DB::raw('MIN(solution_picture.name) as img')
        )
        ->leftJoin('solution_picture', 'solution_picture.solution_id', '=', 'solution.id')
        ->groupBy(
            'solution.id',
            'solution.name',
            'solution.about',
            'solution.price',
            'solution.status',
            'solution.created_at',
            'solution.updated_at'
        )
        ->orderBy('solution.id', 'desc')
        ->get();
        
        return view('backend/machines/list_machine')->with($data);
    }
    /** แสดงฟอร์มเพิ่มเครื่องจักร/โซลูชันใหม่ */
    public function newmachine(Request $request)
    {
        return view('backend/machines/add_machine');
    }
    /** แสดงหน้ารายละเอียดเครื่องจักร/โซลูชันพร้อมรูปภาพทั้งหมดตาม id */
    public function viewmachine($id, Request $request)
    {
        $data['item'] = solution::select('solution.id',
        'solution.name',
        'solution.about',
        'solution.status',
        'solution.description',
        'solution.price',
        'solution.created_at',
        'solution.updated_at',      
        )     
        ->where('solution.id',$id)
        ->first();
       
        $data['images'] = solution_picture::where('solution_id',$id)->get();
        
        return view('backend/machines/view_machine')->with($data);
    }
    /** แสดงฟอร์มแก้ไขข้อมูลและจัดการรูปภาพของเครื่องจักร/โซลูชันตาม id */
    public function editmachine($id, Request $request)
    {
        $data['item'] = solution::select('solution.id',
        'solution.name',
        'solution.about',
        'solution.description',
        'solution.status',
        'solution.price',
        'solution.created_at',
        'solution.updated_at'   
        )     
        ->where('solution.id',$id)
        ->first();

        $data['images'] = solution_picture::where('solution_id',$id)->get();
        
        return view('backend/machines/edit_machine')->with($data);
    }
    /** แสดงหน้าอัปโหลดรูปภาพแบบ Dropzone สำหรับเครื่องจักร/โซลูชันตาม id */
    public function add_img_machine($id, Request $request)
    {
      
        $data = null;
        $data['item'] = solution::where('id',$id)->first();
        $data['type']  = "product_image";
        $data['title'] = "Image";
        return view('backend/machines/filedrop_machine')->with($data);
    }
    /** ตรวจสอบความถูกต้องและบันทึกข้อมูลเครื่องจักร/โซลูชันใหม่ลงฐานข้อมูล (รองรับ POST) */
    public function machine_insert(Request $request)
    {
        if ($request->isMethod('post'))
        {
            $validatedData = $request->validate([                                            
                'name' => 'required|max:256',
                'about' => 'required|max:256',        
                'description' => 'required',
                'price' => 'required',
                'status' => 'required|numeric',     
            ]); 

            try{                            
                $item = new solution();                
                $item->name = $request->name;               
                $item->about = $request->about;
                $item->price = $request->price;
                $item->description = $request->description;
                $item->status = $request->status;                          
                $item->save();
            
                
            }catch(Exception $ex) {
                
                return redirect('/backend/listmachine')->with("fail_status",$ex->getMessage());
            }

            return redirect('/backend/listmachine')->with("red_status","บันทึกข้อมูลเรียบร้อย");      
        }  
        return redirect('/backend/listmachine')->with("fail_status","เเก้ไขข้อมูล solution ล้มเหลว");         
    }
    /** ตรวจสอบความถูกต้องและอัปเดตข้อมูลเครื่องจักร/โซลูชันเดิมตาม id (รองรับ POST) */
    public function machine_update(Request $request)
    {
        if ($request->isMethod('post'))
        {
            $validatedData = $request->validate([                                            
                'name' => 'required|max:256',
                'about' => 'required|max:256',        
                'description' => 'required',
                'price' => 'required',
                'status' => 'required|numeric',     
            ]); 

            try{
            
                
                $item = solution::where('id',$request->id)->first();
                if(isset($item)) {
                    $item->name = $request->name;               
                    $item->about = $request->about;
                    $item->price = $request->price;
                    $item->description = $request->description;
                    $item->status = $request->status;          
                    
                    $item->update();
                }else{
                    return redirect('/backend/listmachine')->with("fail_status","ไม่พบข้อมูล");   
                }
                
            }catch(Exception $ex) {
                
                return redirect('/backend/listmachine')->with("fail_status",$ex->getMessage());
            }

            return redirect('/backend/listmachine')->with("red_status","บันทึกข้อมูลเรียบร้อย");      
        }  
        return redirect('/backend/listmachine')->with("fail_status","เเก้ไขข้อมูล solution ล้มเหลว");   
    }
    /**
     * รับไฟล์รูปภาพจาก Dropzone บันทึกไว้ใต้ public/backend/img/solutions/solution_{id}
     * ตั้งชื่อไฟล์ใหม่ด้วย timestamp + uniqid เพื่อป้องกันชื่อไฟล์ซ้ำ แล้วคืนข้อมูลผลลัพธ์เป็น JSON
     */
    public function machine_upload_img(Request $request)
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
            $image->move($path."/backend/img/solutions/solution_".$request->id,$imageName); 
            
            $data_picture = new solution_picture();
            $data_picture->solution_id = $request->id;
            $data_picture->name = $imageName;
            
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
    /** ลบรายการรูปภาพเครื่องจักร/โซลูชันออกจากตาราง solution_picture (คงไฟล์จริงบนดิสก์ไว้ตามพฤติกรรมเดิม) */
    public function delete_solution_img(Request $request)
    {
        if(isset($request->id)) {

            try{
                $data = solution_picture::where('id',$request->id)->first();
                if(isset($data)) {
                    $data->delete();
                    return redirect('/backend/editmachine/'.$request->product_id)->with("red_status","ลบ Image Product สำเร็จ");   
                    
                }                
            }catch(Exception $ex) {
                return redirect('/backend/editmachine/'.$request->product_id)->with($ex->getMessage());
            }                 
        }
        
        return redirect('/backend/editmachine/'.$request->product_id)->with("fail_status","ลบ Image Product ผิดพลาด");
    }
    /** ลบข้อมูลเครื่องจักร/โซลูชันตาม id ออกจากตาราง solution */
    public function machine_delete($id, Request $request)
    {
        if ($request->isMethod('get'))
        {
            try{
            
                
                $item = solution::where('id',$id)->first();
                if(isset($item)) {

                    $item->delete();
                }else{
                    return redirect('/backend/listmachine')->with("fail_status","ไม่พบข้อมูล");   
                }
                
            }catch(Exception $ex) {
                
                return redirect('/backend/listmachine')->with("fail_status",$ex->getMessage());
            }

            return redirect('/backend/listmachine')->with("red_status","ลบข้อมูลเรียบร้อย");      
        }  
        return redirect('/backend/listmachine')->with("fail_status","เเก้ไขข้อมูล solution ล้มเหลว");   
    }
}



