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
use App\Services\AuditLogger;
use App\Services\UploadHardeningService;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Controller ฝั่งหลังบ้านสำหรับจัดการตั้งค่าระบบและเครื่องมือสนับสนุน:
 * - ลิงก์ดาวน์โหลดโปรแกรม/เอกสาร (link_program)
 * - บทความ/บล็อก 2 ภาษา ทั้งโหมด Canvas และ HTML พร้อมอัปโหลดรูปภาพ/วิดีโออย่างปลอดภัย
 * - บันทึกการใช้งาน (Audit Logs), คู่มือการใช้งาน (Manual) และ Sandbox แนะนำผู้เรียนใหม่
 */
class b_systemSettingController extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    /**
     * @var UploadHardeningService
     */
    protected $uploadService;

    /** รับ UploadHardeningService สำหรับตรวจและบันทึกไฟล์อัปโหลดอย่างปลอดภัย */
    public function __construct(UploadHardeningService $uploadService = null)
    {
        $this->uploadService = $uploadService ?: app(UploadHardeningService::class);
    }

    /* link_program */
    /** แสดงรายการลิงก์ดาวน์โหลดโปรแกรม พร้อมตัวกรองตามสถานะและระดับสมาชิก (level) */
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
    /** แสดงฟอร์มเพิ่มลิงก์ดาวน์โหลดโปรแกรมใหม่ */
    public function add_link_program(Request $request) {
        return view('backend/system/add_link_program');
    }
    /** แสดงฟอร์มแก้ไขลิงก์ดาวน์โหลดโปรแกรมตาม id */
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
    /** ตรวจสอบความถูกต้องและบันทึกลิงก์ดาวน์โหลดโปรแกรมใหม่ลงตาราง link_program */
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
    /** ตรวจสอบความถูกต้องและอัปเดตลิงก์ดาวน์โหลดโปรแกรมเดิมตาม id */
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
    /** ลบลิงก์ดาวน์โหลดโปรแกรมตาม id */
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
    /** แสดงรายการบทความทั้งหมด พร้อมรองรับกรองสถานะ (status = 2 แทน status 0 ใน DB) */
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
    /** แสดงฟอร์มสร้างบทความใหม่ */
    public function add_article(Request $request) {
        return view('backend/system/add_article');
    }
    /** แสดงฟอร์มแก้ไขบทความตาม id */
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
    /** แสดงหน้าอัปโหลดรูปภาพหน้าปกบทความตาม id */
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
    
    /**
     * บันทึกบทความใหม่ (รองรับทั้งภาษาไทยอย่างเดียวหรือเปิด 2 ภาษา enable_en และโหมด canvas/html)
     * ดำเนินการภายใน DB::transaction พร้อมอัปโหลดรูปปกผ่าน UploadHardeningService และบันทึก Audit Log
     */
    public function store_article(Request $request)
    {
        if (!$request->isMethod('post')) {
            return redirect('/backend/list_article')->with("fail_status", "เพิ่มข้อมูล บทความ ล้มเหลว");
        }

        $enableEn = $request->boolean('enable_en');
        $validatedData = $this->validateCanvasArticleRequest($request, $enableEn);

        try {
            $coverFile = $this->resolveCoverUpload($request);

            $isHtmlMode = ($validatedData['editor_mode'] ?? 'canvas') === 'html';

            $item = DB::transaction(function () use ($validatedData, $enableEn, $coverFile, $request, $isHtmlMode) {
                $item = new blog();
                $item->title = $validatedData['title'];
                $item->description = $validatedData['description'];
                $item->content = $validatedData['content'];
                $item->canvas_json = $isHtmlMode ? null : ($validatedData['canvas_json'] ?? null);
                $item->enable_en = $enableEn ? 1 : 0;

                if ($enableEn) {
                    $item->title_en = $validatedData['title_en'];
                    $item->description_en = $validatedData['description_en'];
                    $item->content_en = $validatedData['content_en'];
                    $item->canvas_json_en = $isHtmlMode ? null : ($validatedData['canvas_json_en'] ?? null);
                } else {
                    $item->title_en = null;
                    $item->description_en = null;
                    $item->content_en = null;
                    $item->canvas_json_en = null;
                }

                $item->status = (int) $validatedData['status'];
                $item->img = '';
                $item->save();

                if ($coverFile !== null) {
                    $filename = $this->uploadService->storeUploadedFile(
                        $coverFile,
                        'backend/img/blogs/blog_' . $item->id,
                        ['jpg', 'jpeg', 'png', 'webp'],
                        5120
                    );
                    $item->img = $filename;
                    $item->save();
                }

                AuditLogger::log('article_created', 'blog', $item->id, [
                    'title' => $item->title,
                    'status' => (int) $item->status,
                    'enable_en' => (bool) $enableEn,
                    'has_image' => $item->img !== '',
                ], $request);

                return $item;
            });
        } catch (ValidationException $ex) {
            throw $ex;
        } catch (Exception $ex) {
            return redirect('/backend/add_article')
                ->withInput()
                ->with("fail_status", $ex->getMessage());
        }

        return redirect('/backend/list_article')->with("red_status", "เพิ่ม ข้อมูลเรียบร้อย");
    }

    /**
     * อัปเดตบทความเดิมตาม id หากมีการอัปโหลดรูปหน้าปกใหม่จะลบรูปเก่าออกหลังบันทึก DB สำเร็จ
     * และบันทึกการเปลี่ยนแปลงลง Audit Log
     */
    public function update_article(Request $request)
    {
        if (!$request->isMethod('post')) {
            return redirect('/backend/list_article')->with("fail_status", "บันทึกข้อมูล บทความ ล้มเหลว");
        }

        $articleId = (int) $request->input('id', 0);
        $enableEn = $request->boolean('enable_en');
        $validatedData = $this->validateCanvasArticleRequest($request, $enableEn);

        try {
            $item = blog::where('id', $articleId)->first();
            if (!isset($item)) {
                return redirect('/backend/list_article')->with("fail_status", "ไม่พบรายการ");
            }

            $coverFile = $this->resolveCoverUpload($request);
            $oldImg = (string) $item->img;
            $newFilename = null;

            if ($coverFile !== null) {
                $newFilename = $this->uploadService->storeUploadedFile(
                    $coverFile,
                    'backend/img/blogs/blog_' . $item->id,
                    ['jpg', 'jpeg', 'png', 'webp'],
                    5120
                );
            }

            $isHtmlMode = ($validatedData['editor_mode'] ?? 'canvas') === 'html';

            $item->title = $validatedData['title'];
            $item->description = $validatedData['description'];
            $item->content = $validatedData['content'];
            $item->canvas_json = $isHtmlMode ? null : ($validatedData['canvas_json'] ?? null);
            $item->enable_en = $enableEn ? 1 : 0;

            if ($enableEn) {
                $item->title_en = $validatedData['title_en'];
                $item->description_en = $validatedData['description_en'];
                $item->content_en = $validatedData['content_en'];
                $item->canvas_json_en = $isHtmlMode ? null : ($validatedData['canvas_json_en'] ?? null);
            } else {
                $item->title_en = null;
                $item->description_en = null;
                $item->content_en = null;
                $item->canvas_json_en = null;
            }

            $item->status = (int) $validatedData['status'];
            if ($newFilename !== null) {
                $item->img = $newFilename;
            } elseif ($item->img === null) {
                $item->img = '';
            }
            $item->update();

            if ($newFilename !== null && $oldImg !== '' && $oldImg !== $newFilename) {
                $this->uploadService->deletePublicFile('backend/img/blogs/blog_' . $item->id . '/' . $oldImg);
            }

            AuditLogger::log('article_updated', 'blog', $item->id, [
                'title' => $item->title,
                'status' => (int) $item->status,
                'enable_en' => (bool) $enableEn,
                'image_updated' => $newFilename !== null,
            ], $request);
        } catch (ValidationException $ex) {
            throw $ex;
        } catch (Exception $ex) {
            return redirect('/backend/edit_article/' . $articleId)
                ->withInput()
                ->with("fail_status", $ex->getMessage());
        }

        return redirect('/backend/list_article')->with("red_status", "บันทึกข้อมูลเรียบร้อย");
    }

    /**
     * AJAX media upload endpoint for the Canvas Article Editor (images & MP4/WebM videos).
     */
    /**
     * Endpoint AJAX สำหรับอัปโหลดสื่อ (รูปภาพ jpg/jpeg/png/webp หรือวิดีโอ mp4/webm) จาก Canvas Article Editor
     */
    public function article_upload_media(Request $request)
    {
        $file = $request->file('file') ?: $request->file('media');
        if (!($file instanceof UploadedFile)) {
            return response()->json([
                'ok' => false,
                'message' => 'กรุณาเลือกไฟล์ที่ต้องการอัปโหลด',
            ], 422);
        }

        $ext = strtolower((string) $file->getClientOriginalExtension());
        $requestedType = strtolower((string) $request->input('media_type', ''));
        $isVideo = ($requestedType === 'video') || in_array($ext, ['mp4', 'webm'], true);

        try {
            if ($isVideo) {
                $filename = $this->storeUploadedVideo($file, 'backend/media/blogs/videos', 51200);
                $url = '/backend/media/blogs/videos/' . $filename;
                $mediaType = 'video';
            } else {
                $filename = $this->uploadService->storeUploadedFile(
                    $file,
                    'backend/media/blogs/images',
                    ['jpg', 'jpeg', 'png', 'webp'],
                    5120
                );
                $url = '/backend/media/blogs/images/' . $filename;
                $mediaType = 'image';
            }
        } catch (ValidationException $ex) {
            $errors = $ex->errors();
            $firstMessage = collect($errors)->flatten()->first() ?: 'อัปโหลดไฟล์ไม่สำเร็จ';
            return response()->json([
                'ok' => false,
                'message' => $firstMessage,
                'errors' => $errors,
            ], 422);
        } catch (Exception $ex) {
            return response()->json([
                'ok' => false,
                'message' => $ex->getMessage(),
            ], 500);
        }

        return response()->json([
            'ok' => true,
            'mediaType' => $mediaType,
            'filename' => $filename,
            'url' => $url,
        ]);
    }

    /** ตรวจสอบข้อมูลบทความจากฟอร์ม โดยเพิ่มกฎบังคับฟิลด์ภาษาอังกฤษเมื่อเปิด enable_en = true */
    protected function validateCanvasArticleRequest(Request $request, bool $enableEn): array
    {
        $rules = [
            'title' => 'required|string|max:256',
            'description' => 'required|string|max:1024',
            'content' => 'required|string',
            'canvas_json' => 'nullable|string',
            'editor_mode' => 'nullable|in:canvas,html',
            'status' => 'required|integer|in:0,1',
        ];

        $messages = [
            'title.required' => 'กรุณากรอก Title บทความภาษาไทย',
            'description.required' => 'กรุณากรอก Description SEO ภาษาไทย',
            'content.required' => 'กรุณาเพิ่มเนื้อหาบน Canvas ภาษาไทย',
            'status.required' => 'กรุณาเลือกสถานะบทความ',
        ];

        if ($enableEn) {
            $rules['title_en'] = 'required|string|max:256';
            $rules['description_en'] = 'required|string|max:1024';
            $rules['content_en'] = 'required|string';
            $rules['canvas_json_en'] = 'nullable|string';

            $messages['title_en.required'] = 'กรุณากรอก Title (English) เมื่อเปิดใช้งานภาษาอังกฤษ';
            $messages['description_en.required'] = 'กรุณากรอก Description SEO (English) เมื่อเปิดใช้งานภาษาอังกฤษ';
            $messages['content_en.required'] = 'กรุณาเพิ่มเนื้อหาบน Canvas (English) เมื่อเปิดใช้งานภาษาอังกฤษ';
        }

        return $request->validate($rules, $messages);
    }

    /** ค้นหาไฟล์รูปหน้าปกจากหลายชื่อฟิลด์ที่เป็นไปได้ (cover_image, image, img, file) เพื่อรองรับฟอร์มเก่าและใหม่ */
    protected function resolveCoverUpload(Request $request)
    {
        foreach (['cover_image', 'image', 'img', 'file'] as $field) {
            $uploaded = $request->file($field);
            if ($uploaded instanceof UploadedFile) {
                return $uploaded;
            }
        }

        return null;
    }

    /**
     * Validate and store an uploaded MP4/WebM video file with randomized UUID filename.
     *
     * @throws ValidationException
     */
    /**
     * ตรวจสอบความปลอดภัยและบันทึกไฟล์วิดีโอ (.mp4/.webm) โดยตั้งชื่อไฟล์ใหม่เป็น UUID
     * ตรวจทั้งขนาดไฟล์, นามสกุลซ้อนอันตราย, MIME type, magic bytes (ftyp/EBML), สคริปต์แฝง และ finfo
     *
     * @throws ValidationException
     */
    protected function storeUploadedVideo(UploadedFile $file, string $relativeDir, int $maxKb = 51200): string
    {
        if (!$file->isValid()) {
            throw ValidationException::withMessages([
                'file' => ['การอัปโหลดไฟล์วีดีโอไม่สมบูรณ์ กรุณาลองใหม่อีกครั้ง'],
            ]);
        }

        $size = (int) $file->getSize();
        if ($size <= 0 || $size > ($maxKb * 1024)) {
            throw ValidationException::withMessages([
                'file' => ['ขนาดไฟล์วีดีโอต้องมากกว่า 0 และไม่เกิน ' . round($maxKb / 1024) . ' MB'],
            ]);
        }

        $originalName = strtolower((string) $file->getClientOriginalName());
        $nameParts = explode('.', basename(str_replace('\\', '/', $originalName)));
        if (count($nameParts) > 2) {
            $blockedSubExts = [
                'php', 'php3', 'php4', 'php5', 'php7', 'pht', 'phtml', 'phar',
                'html', 'htm', 'svg', 'js', 'exe', 'sh', 'bat', 'cgi', 'pl',
                'asp', 'aspx', 'jsp',
            ];
            for ($i = 1; $i < count($nameParts) - 1; $i++) {
                if (in_array(trim($nameParts[$i]), $blockedSubExts, true)) {
                    throw ValidationException::withMessages([
                        'file' => ['ชื่อไฟล์มีนามสกุลซ้อนที่ไม่ได้รับอนุญาต'],
                    ]);
                }
            }
        }

        $ext = strtolower((string) $file->getClientOriginalExtension());
        $allowedMimes = [
            'mp4' => ['video/mp4'],
            'webm' => ['video/webm'],
        ];
        if (!isset($allowedMimes[$ext])) {
            throw ValidationException::withMessages([
                'file' => ['รองรับเฉพาะไฟล์วีดีโอ .mp4 และ .webm เท่านั้น'],
            ]);
        }

        $reportedMime = strtolower((string) $file->getMimeType());
        if ($reportedMime === '' || !in_array($reportedMime, $allowedMimes[$ext], true)) {
            throw ValidationException::withMessages([
                'file' => ['ประเภทไฟล์วีดีโอ (MIME) ไม่ถูกต้อง'],
            ]);
        }

        $realPath = $file->getRealPath();
        if ($realPath !== false && is_file($realPath)) {
            $head = @file_get_contents($realPath, false, null, 0, 512);
            if ($head === false || preg_match('/<\?php|<\?=|<script|<html|<svg/i', $head) === 1) {
                throw ValidationException::withMessages([
                    'file' => ['ตรวจพบเนื้อหาที่อาจเป็นอันตรายภายในไฟล์'],
                ]);
            }

            if ($ext === 'mp4' && strpos(substr($head, 0, 32), 'ftyp') === false) {
                throw ValidationException::withMessages([
                    'file' => ['ไฟล์ MP4 ไม่ถูกต้องหรือเสียหาย'],
                ]);
            }
            if ($ext === 'webm' && substr($head, 0, 4) !== "\x1A\x45\xDF\xA3") {
                throw ValidationException::withMessages([
                    'file' => ['ไฟล์ WebM ไม่ถูกต้องหรือเสียหาย'],
                ]);
            }

            if (function_exists('finfo_open')) {
                $finfo = @finfo_open(FILEINFO_MIME_TYPE);
                if ($finfo !== false) {
                    $detectedMime = strtolower((string) @finfo_file($finfo, $realPath));
                    @finfo_close($finfo);
                    $allowedDetected = array_merge($allowedMimes[$ext], ['application/octet-stream']);
                    if ($detectedMime === '' || !in_array($detectedMime, $allowedDetected, true)) {
                        throw ValidationException::withMessages([
                            'file' => ['เนื้อหาไฟล์ไม่ตรงกับประเภทวีดีโอที่อนุญาต'],
                        ]);
                    }
                }
            }
        }

        $targetDir = public_path(trim(str_replace('\\', '/', $relativeDir), '/'));
        File::ensureDirectoryExists($targetDir, 0755, true);

        $filename = Str::uuid()->toString() . '.' . $ext;
        $file->move($targetDir, $filename);

        return $filename;
    }
    /** ลบบทความออกจากตาราง blog ตาม id */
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
    /** รับไฟล์รูปหน้าปกบทความจาก Dropzone บันทึกใต้ public/backend/img/blogs/blog_{id} แล้วอัปเดตคอลัมน์ img */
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
    /** ล้างค่ารูปหน้าปก (img = "") ของบทความตาม id */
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

    /**
     * แสดงหน้าประวัติการใช้งานระบบ (Audit Logs) แบบแบ่งหน้า 25 รายการ พร้อมกรอง action, user_type, คำค้น และช่วงวันที่
     * เช็กชื่อคอลัมน์ที่มีอยู่จริงก่อน query เพื่อรองรับตารางที่อาจมีโครงสร้างต่างกันในแต่ละ environment
     */
    public function audit_logs(Request $request)
    {
        $dateFrom = trim((string) $request->query('date_from', ''));
        if ($dateFrom !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom) !== 1) {
            $dateFrom = '';
        }

        $dateTo = trim((string) $request->query('date_to', ''));
        if ($dateTo !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo) !== 1) {
            $dateTo = '';
        }

        $userType = trim((string) $request->query('user_type', ''));
        if ($userType !== '' && !ctype_digit($userType)) {
            $userType = '';
        }

        $filters = [
            'action' => trim((string) $request->query('action', '')),
            'user_type' => $userType,
            'search' => trim((string) $request->query('search', $request->query('q', ''))),
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
        ];

        $logs = collect();
        $actions = collect();
        $auditError = null;

        try {
            if (AuditLogger::ensureTable()) {
                $columns = array_flip(array_map('strtolower', \Illuminate\Support\Facades\Schema::getColumnListing('audit_logs')));
                $hasCol = static function (string $col) use ($columns): bool {
                    return isset($columns[strtolower($col)]);
                };

                $query = DB::table('audit_logs');
                if ($hasCol('id')) {
                    $query->orderByDesc('id');
                } elseif ($hasCol('created_at')) {
                    $query->orderByDesc('created_at');
                }

                if ($filters['action'] !== '' && $hasCol('action')) {
                    $query->where('action', $filters['action']);
                }
                if ($filters['user_type'] !== '' && $hasCol('user_type')) {
                    $query->where('user_type', (int) $filters['user_type']);
                }
                if ($filters['date_from'] !== '' && $hasCol('created_at')) {
                    $query->where('created_at', '>=', $filters['date_from'] . ' 00:00:00');
                }
                if ($filters['date_to'] !== '' && $hasCol('created_at')) {
                    $query->where('created_at', '<=', $filters['date_to'] . ' 23:59:59');
                }
                if ($filters['search'] !== '') {
                    $like = '%' . $filters['search'] . '%';
                    $searchable = array_values(array_filter(['action', 'target_type', 'target_id', 'ip_address'], $hasCol));
                    if (!empty($searchable)) {
                        $query->where(function ($sub) use ($like, $searchable) {
                            foreach ($searchable as $idx => $col) {
                                if ($idx === 0) {
                                    $sub->where($col, 'like', $like);
                                } else {
                                    $sub->orWhere($col, 'like', $like);
                                }
                            }
                        });
                    }
                }

                $paginator = $query->paginate(25)->appends($filters);
                $paginator->getCollection()->transform(function ($row) {
                    $rawDetails = $row->details ?? null;
                    if (is_string($rawDetails) && $rawDetails !== '') {
                        $decoded = json_decode($rawDetails, true);
                        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                            $rawDetails = $decoded;
                        }
                    }

                    $row->user_id = $row->user_id ?? null;
                    $row->user_type = $row->user_type ?? null;
                    $row->action = $row->action ?? '-';
                    $row->target_type = $row->target_type ?? null;
                    $row->target_id = $row->target_id ?? null;
                    $row->details = $rawDetails;
                    $row->ip_address = $row->ip_address ?? null;
                    $row->created_at = $row->created_at ?? null;

                    return $row;
                });
                $logs = $paginator;

                if ($hasCol('action')) {
                    $actions = DB::table('audit_logs')
                        ->select('action')
                        ->whereNotNull('action')
                        ->where('action', '!=', '')
                        ->distinct()
                        ->orderBy('action')
                        ->pluck('action');
                }
            }
        } catch (\Throwable $e) {
            \Log::error('Failed loading /backend/audit-logs: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            $logs = collect();
            $actions = collect();
            $auditError = 'ไม่สามารถโหลดข้อมูลบันทึกการใช้งาน (Audit Logs) ได้ในขณะนี้ กรุณาตรวจสอบโครงสร้างฐานข้อมูล';
        }

        return view('backend/system/audit_logs', [
            'logs' => $logs,
            'actions' => $actions,
            'filters' => $filters,
            'auditError' => $auditError,
        ]);
    }

    /**
     * Render the detailed /backend operations & administration user manual.
     */
    /**
     * แสดงคู่มือการใช้งานและการดูแลระบบ /backend โดยปรับข้อมูลบทบาทให้ตรงกับผู้ใช้ปัจจุบัน
     */
    public function manual(Request $request)
    {
        $userType = (int) $request->session()->get('backend_user_type', 4);
        $drdRole = \App\Support\BackendRole::currentFromSession();
        $staffName = (string) ($request->session()->get('backend_display_name')
            ?: ($request->session()->get('backend_username') ?: 'Admin'));

        return view('backend/system/manual', [
            'userType' => $userType,
            'drdRole' => $drdRole,
            'roleLabel' => \App\Support\BackendRole::shortLabel($drdRole),
            'staffPosition' => (string) $request->session()->get('backend_position', ''),
            'staffName' => $staffName,
        ]);
    }

    /**
     * Render the zero-DB-impact interactive step-by-step guided sandbox for beginners.
     */
    /**
     * แสดงหน้า Sandbox ฝึกใช้งานระบบทีละขั้นตอนสำหรับผู้เริ่มต้น (ไม่แก้ไขข้อมูลจริงในฐานข้อมูล)
     */
    public function sandbox_guide(Request $request)
    {
        $backendRole = \App\Support\BackendRole::currentFromSession();
        $staffName = (string) ($request->session()->get('backend_display_name')
            ?: ($request->session()->get('backend_username') ?: 'ผู้เรียนใหม่'));

        return view('backend/system/sandbox_guide', [
            'staffName' => $staffName,
            'userType' => (int) $request->session()->get('backend_user_type', 4),
            'backendRole' => $backendRole,
            'roleLabel' => \App\Support\BackendRole::shortLabel($backendRole),
        ]);
    }
}



