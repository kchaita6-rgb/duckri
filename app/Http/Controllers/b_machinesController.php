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

class b_machinesController extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function listmachine(Request $request)
    {
        return view('backend/machines/list_machine');
    }
    public function newmachine(Request $request)
    {
        return view('backend/machines/add_machine');
    }
    public function viewmachine($id, Request $request)
    {
        $data['name'] = "Auto Brazing";
        $data['description'] = "เครื่องเชื่อมอัตโนมัติ ที่มีความแม่นยำในการปรับค่า แก๊ส ออกซิเจน ไนโตรเจร ผ่านหน้าจอ HMI และควบคุมตำแหน่งด้วย SERVO MOTOR ละยังสามารถตรวจวัดอุณหภูมิเพื่อป้อนลวดได้ในเวลาที่เหมาะสมได้";
        return view('backend/machines/view_machine')->with($data);
    }
    public function editmachine($id, Request $request)
    {
        $data['name'] = "Auto Brazing";
        $data['description'] = "เครื่องเชื่อมอัตโนมัติ ที่มีความแม่นยำในการปรับค่า แก๊ส ออกซิเจน ไนโตรเจร ผ่านหน้าจอ HMI และควบคุมตำแหน่งด้วย SERVO MOTOR ละยังสามารถตรวจวัดอุณหภูมิเพื่อป้อนลวดได้ในเวลาที่เหมาะสมได้";
        return view('backend/machines/edit_machine')->with($data);
    }
    public function add_img_machine(Request $request)
    {
        $data['name'] = "Auto Brazing";
        $data['description'] = "เครื่องเชื่อมอัตโนมัติ ที่มีความแม่นยำในการปรับค่า แก๊ส ออกซิเจน ไนโตรเจร ผ่านหน้าจอ HMI และควบคุมตำแหน่งด้วย SERVO MOTOR ละยังสามารถตรวจวัดอุณหภูมิเพื่อป้อนลวดได้ในเวลาที่เหมาะสมได้";
        return view('backend/machines/filedrop_machine')->with($data);;
    }
    public function machine_insert(Request $request)
    {
        return redirect('/backend/listmachine')->with("red_status","เพิ่มข้อมูล สินค้า เรียบร้อย");        
    }
    public function machine_update(Request $request)
    {
        return redirect('/backend/listmachine')->with("red_status","บันทึกข้อมูลเรียบร้อย");        
    }
    public function machine_upload_img(Request $request)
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
        $image->move($path."/backend/img/solutions",$imageName); 
                        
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



