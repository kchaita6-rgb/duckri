<?php

namespace App\Http\Controllers\NewBackend;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\blog;
use App\Models\contact;
use App\Models\link_program;
use App\Models\users;
use App\Services\NewBackend\AuditLogger;
use App\Services\NewBackend\UploadHardeningService;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class SettingsController extends Controller
{
    /**
     * @var UploadHardeningService
     */
    protected $uploadService;

    public function __construct(UploadHardeningService $uploadService)
    {
        $this->uploadService = $uploadService;
    }

    public function index()
    {
        $userId = (int) session('backend_user_id', 0);
        $activeUser = $userId > 0
            ? users::where('id', $userId)->where('status', 1)->first()
            : null;
        $isProgrammer = $activeUser && (int) $activeUser->user_type === 8;

        $links = $isProgrammer ? link_program::orderByDesc('id')->get() : collect();
        $articles = blog::orderByDesc('id')->get();
        $contacts = contact::orderByDesc('id')->get();

        return view('new-backend.settings', [
            'links' => $links,
            'articles' => $articles,
            'contacts' => $contacts,
            'isProgrammer' => $isProgrammer,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Link Program CRUD (Role 8)
    |--------------------------------------------------------------------------
    */

    public function links(Request $request)
    {
        $query = link_program::query();

        $statusInput = (string) $request->input('status', '');
        if ($statusInput !== '' && in_array($statusInput, ['0', '1', '2'], true)) {
            $mappedStatus = ($statusInput === '2') ? 0 : (int) $statusInput;
            $query->where('status', $mappedStatus);
        }

        $levelInput = (string) $request->input('level', '');
        if ($levelInput !== '' && in_array($levelInput, ['1', '2', '3'], true)) {
            $query->where('level', (int) $levelInput);
        }

        $search = trim((string) $request->input('search', $request->input('q', '')));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('program_name', 'like', '%' . $search . '%')
                    ->orWhere('link', 'like', '%' . $search . '%');
            });
        }

        $links = $query->orderByDesc('id')->paginate(15)->appends($request->query());

        return view('new-backend.settings.links', [
            'links' => $links,
            'filters' => [
                'status' => $statusInput,
                'level' => $levelInput,
                'search' => $search,
            ],
        ]);
    }

    public function createLink()
    {
        return view('new-backend.settings.link_create');
    }

    public function storeLink(Request $request)
    {
        $validated = $this->validateLink($request);

        $link = new link_program();
        $link->program_name = $validated['program_name'];
        $link->program_name_en = $validated['program_name_en'] ?? null;
        $link->link = $validated['link'];
        $link->level = (int) $validated['level'];
        $link->status = (int) $validated['status'];
        $link->save();

        AuditLogger::log('link_program_created', 'link_program', $link->id, [
            'program_name' => $link->program_name,
            'level' => (int) $link->level,
            'status' => (int) $link->status,
        ], $request);

        return redirect()
            ->route('new-backend.settings.links')
            ->with('red_status', 'เพิ่มลิ้งโปรแกรมเรียบร้อยแล้ว');
    }

    public function editLink($id)
    {
        $link = link_program::findOrFail((int) $id);

        return view('new-backend.settings.link_edit', [
            'link' => $link,
        ]);
    }

    public function updateLink(Request $request, $id)
    {
        $link = link_program::findOrFail((int) $id);
        $validated = $this->validateLink($request);

        $link->program_name = $validated['program_name'];
        $link->program_name_en = $validated['program_name_en'] ?? null;
        $link->link = $validated['link'];
        $link->level = (int) $validated['level'];
        $link->status = (int) $validated['status'];
        $link->save();

        AuditLogger::log('link_program_updated', 'link_program', $link->id, [
            'program_name' => $link->program_name,
            'level' => (int) $link->level,
            'status' => (int) $link->status,
        ], $request);

        return redirect()
            ->route('new-backend.settings.links')
            ->with('red_status', 'อัปเดตลิ้งโปรแกรมเรียบร้อยแล้ว');
    }

    public function destroyLink(Request $request, $id)
    {
        $link = link_program::findOrFail((int) $id);
        $linkId = $link->id;
        $programName = (string) $link->program_name;
        $link->delete();

        AuditLogger::log('link_program_deleted', 'link_program', $linkId, [
            'program_name' => $programName,
        ], $request);

        return redirect()
            ->route('new-backend.settings.links')
            ->with('red_status', 'ลบลิ้งโปรแกรมเรียบร้อยแล้ว');
    }

    /*
    |--------------------------------------------------------------------------
    | Blog / Articles CRUD & Hardened Cover Image (Roles 4 & 8)
    |--------------------------------------------------------------------------
    */

    public function articles(Request $request)
    {
        $query = blog::query();

        $statusInput = (string) $request->input('status', '');
        if ($statusInput !== '' && in_array($statusInput, ['0', '1', '2'], true)) {
            $mappedStatus = ($statusInput === '2') ? 0 : (int) $statusInput;
            $query->where('status', $mappedStatus);
        }

        $search = trim((string) $request->input('search', $request->input('q', '')));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        $articles = $query->orderByDesc('id')->paginate(15)->appends($request->query());

        return view('new-backend.settings.articles', [
            'articles' => $articles,
            'filters' => [
                'status' => $statusInput,
                'search' => $search,
            ],
        ]);
    }

    public function createArticle()
    {
        return view('new-backend.settings.article_create');
    }

    public function storeArticle(Request $request)
    {
        $validated = $this->validateArticle($request);
        $file = $this->resolveArticleUpload($request);

        $article = DB::transaction(function () use ($validated, $file, $request) {
            $article = new blog();
            $article->title = $validated['title'];
            $article->title_en = $validated['title_en'] ?? null;
            $article->description = $validated['description'];
            $article->description_en = $validated['description_en'] ?? null;
            $article->content = $validated['content'];
            $article->content_en = $validated['content_en'] ?? null;
            $article->status = (int) $validated['status'];
            $article->img = '';
            $article->save();

            if ($file !== null) {
                $filename = $this->uploadService->storeUploadedFile(
                    $file,
                    'backend/img/blogs/blog_' . $article->id,
                    ['jpg', 'jpeg', 'png', 'webp'],
                    5120
                );
                $article->img = $filename;
                $article->save();
            }

            AuditLogger::log('article_created', 'blog', $article->id, [
                'title' => $article->title,
                'status' => (int) $article->status,
                'has_image' => $article->img !== '',
            ], $request);

            return $article;
        });

        return redirect()
            ->route('new-backend.settings.articles')
            ->with('red_status', 'สร้างบทความ #' . $article->id . ' เรียบร้อยแล้ว');
    }

    public function editArticle($id)
    {
        $article = blog::findOrFail((int) $id);

        return view('new-backend.settings.article_edit', [
            'article' => $article,
        ]);
    }

    public function updateArticle(Request $request, $id)
    {
        $article = blog::findOrFail((int) $id);
        $validated = $this->validateArticle($request);
        $file = $this->resolveArticleUpload($request);

        $oldImg = (string) $article->img;
        $newFilename = null;

        if ($file !== null) {
            $newFilename = $this->uploadService->storeUploadedFile(
                $file,
                'backend/img/blogs/blog_' . $article->id,
                ['jpg', 'jpeg', 'png', 'webp'],
                5120
            );
        }

        $article->title = $validated['title'];
        $article->title_en = $validated['title_en'] ?? null;
        $article->description = $validated['description'];
        $article->description_en = $validated['description_en'] ?? null;
        $article->content = $validated['content'];
        $article->content_en = $validated['content_en'] ?? null;
        $article->status = (int) $validated['status'];
        if ($newFilename !== null) {
            $article->img = $newFilename;
        } elseif ($article->img === null) {
            $article->img = '';
        }
        $article->save();

        if ($newFilename !== null && $oldImg !== '' && $oldImg !== $newFilename) {
            $this->uploadService->deletePublicFile('backend/img/blogs/blog_' . $article->id . '/' . $oldImg);
        }

        AuditLogger::log('article_updated', 'blog', $article->id, [
            'title' => $article->title,
            'status' => (int) $article->status,
            'image_updated' => $newFilename !== null,
        ], $request);

        return redirect()
            ->route('new-backend.settings.articles.edit', $article->id)
            ->with('red_status', 'อัปเดตบทความเรียบร้อยแล้ว');
    }

    public function uploadArticleImage(Request $request, $id)
    {
        $article = blog::findOrFail((int) $id);
        $file = $this->resolveArticleUpload($request);

        if ($file === null) {
            throw ValidationException::withMessages([
                'image' => ['กรุณาเลือกไฟล์รูปภาพที่ต้องการอัปโหลด'],
            ]);
        }

        $newFilename = $this->uploadService->storeUploadedFile(
            $file,
            'backend/img/blogs/blog_' . $article->id,
            ['jpg', 'jpeg', 'png', 'webp'],
            5120
        );

        $oldImg = (string) $article->img;
        $article->img = $newFilename;
        $article->save();

        if ($oldImg !== '' && $oldImg !== $newFilename) {
            $this->uploadService->deletePublicFile('backend/img/blogs/blog_' . $article->id . '/' . $oldImg);
        }

        AuditLogger::log('article_image_uploaded', 'blog', $article->id, [
            'filename' => $newFilename,
        ], $request);

        return redirect()
            ->route('new-backend.settings.articles.edit', $article->id)
            ->with('red_status', 'อัปโหลดรูปปกบทความเรียบร้อยแล้ว');
    }

    public function destroyArticleImage(Request $request, $id)
    {
        $article = blog::findOrFail((int) $id);
        $oldImg = (string) $article->img;

        if ($oldImg !== '') {
            $this->uploadService->deletePublicFile('backend/img/blogs/blog_' . $article->id . '/' . $oldImg);
        }

        $article->img = '';
        $article->save();

        AuditLogger::log('article_image_deleted', 'blog', $article->id, [
            'deleted_file' => $oldImg,
        ], $request);

        return redirect()
            ->route('new-backend.settings.articles.edit', $article->id)
            ->with('red_status', 'ลบรูปปกบทความเรียบร้อยแล้ว');
    }

    public function destroyArticle(Request $request, $id)
    {
        $article = blog::findOrFail((int) $id);
        $articleId = $article->id;
        $title = (string) $article->title;
        $oldImg = (string) $article->img;

        $article->delete();

        if ($oldImg !== '') {
            $this->uploadService->deletePublicFile('backend/img/blogs/blog_' . $articleId . '/' . $oldImg);
        }

        $dir = public_path('backend/img/blogs/blog_' . $articleId);
        clearstatcache(true, $dir);
        if (File::isDirectory($dir)) {
            $remaining = array_filter(File::files($dir), function ($file) {
                return is_file($file->getPathname());
            });
            if (count($remaining) === 0 && count(File::directories($dir)) === 0) {
                File::deleteDirectory($dir);
            }
        }

        AuditLogger::log('article_deleted', 'blog', $articleId, [
            'title' => $title,
        ], $request);

        return redirect()
            ->route('new-backend.settings.articles')
            ->with('red_status', 'ลบบทความเรียบร้อยแล้ว');
    }

    /*
    |--------------------------------------------------------------------------
    | Contacts CRUD (Roles 4 & 8)
    |--------------------------------------------------------------------------
    */

    public function contacts(Request $request)
    {
        $query = contact::query();

        $search = trim((string) $request->input('search', $request->input('q', '')));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%');
            });
        }

        $contacts = $query->orderByDesc('id')->paginate(15)->appends($request->query());

        return view('new-backend.settings.contacts', [
            'contacts' => $contacts,
            'filters' => [
                'search' => $search,
            ],
        ]);
    }

    public function createContact()
    {
        return view('new-backend.settings.contact_create');
    }

    public function storeContact(Request $request)
    {
        $validated = $this->validateContact($request);

        $contact = new contact();
        $contact->name = $validated['name'];
        $contact->email = $validated['email'];
        $contact->phone = $validated['phone'];
        $contact->save();

        AuditLogger::log('contact_created', 'contact', $contact->id, [
            'name' => $contact->name,
            'email' => $contact->email,
            'phone' => $contact->phone,
        ], $request);

        return redirect()
            ->route('new-backend.settings.contacts')
            ->with('red_status', 'เพิ่มข้อมูลผู้ติดต่อเรียบร้อยแล้ว');
    }

    public function editContact($id)
    {
        $contact = contact::findOrFail((int) $id);

        return view('new-backend.settings.contact_edit', [
            'contact' => $contact,
        ]);
    }

    public function updateContact(Request $request, $id)
    {
        $contact = contact::findOrFail((int) $id);
        $validated = $this->validateContact($request);

        $contact->name = $validated['name'];
        $contact->email = $validated['email'];
        $contact->phone = $validated['phone'];
        $contact->save();

        AuditLogger::log('contact_updated', 'contact', $contact->id, [
            'name' => $contact->name,
            'email' => $contact->email,
            'phone' => $contact->phone,
        ], $request);

        return redirect()
            ->route('new-backend.settings.contacts')
            ->with('red_status', 'อัปเดตข้อมูลผู้ติดต่อเรียบร้อยแล้ว');
    }

    public function destroyContact(Request $request, $id)
    {
        $contact = contact::findOrFail((int) $id);
        $contactId = $contact->id;
        $contactName = (string) $contact->name;
        $contact->delete();

        AuditLogger::log('contact_deleted', 'contact', $contactId, [
            'name' => $contactName,
        ], $request);

        return redirect()
            ->route('new-backend.settings.contacts')
            ->with('red_status', 'ลบข้อมูลผู้ติดต่อเรียบร้อยแล้ว');
    }

    /*
    |--------------------------------------------------------------------------
    | Audit Log Viewer (Role 8)
    |--------------------------------------------------------------------------
    */

    public function auditLogs(Request $request)
    {
        $action = trim((string) $request->input('action', ''));
        $userType = trim((string) $request->input('user_type', ''));
        $dateFrom = trim((string) $request->input('date_from', ''));
        if ($dateFrom !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom) !== 1) {
            $dateFrom = '';
        }

        $dateTo = trim((string) $request->input('date_to', ''));
        if ($dateTo !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo) !== 1) {
            $dateTo = '';
        }

        $search = trim((string) $request->input('search', $request->input('q', '')));

        $logs = collect();
        $actions = collect();

        try {
            if (AuditLogger::ensureTable()) {
                $query = AuditLog::orderByDesc('id');

                if ($action !== '') {
                    $query->where('action', $action);
                }
                if ($userType !== '' && in_array($userType, ['4', '8'], true)) {
                    $query->where('user_type', (int) $userType);
                }
                if ($dateFrom !== '') {
                    $query->where('created_at', '>=', $dateFrom . ' 00:00:00');
                }
                if ($dateTo !== '') {
                    $query->where('created_at', '<=', $dateTo . ' 23:59:59');
                }
                if ($search !== '') {
                    $query->where(function ($q) use ($search) {
                        $q->where('action', 'like', '%' . $search . '%')
                            ->orWhere('target_type', 'like', '%' . $search . '%')
                            ->orWhere('target_id', 'like', '%' . $search . '%')
                            ->orWhere('ip_address', 'like', '%' . $search . '%');
                    });
                }

                $logs = $query->paginate(25)->appends($request->query());
                $actions = AuditLog::select('action')->distinct()->orderBy('action')->pluck('action');
            }
        } catch (\Throwable $e) {
            \Log::error('Failed loading /new-backend/audit-logs: ' . $e->getMessage());
            $logs = collect();
            $actions = collect();
        }

        return view('new-backend.settings.audit_logs', [
            'logs' => $logs,
            'actions' => $actions,
            'filters' => [
                'action' => $action,
                'user_type' => $userType,
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
                'search' => $search,
            ],
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Validation Helpers
    |--------------------------------------------------------------------------
    */

    protected function validateLink(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'program_name' => 'required|string|max:256',
            'program_name_en' => 'nullable|string|max:256',
            'link' => 'required|string|max:512',
            'level' => 'required|integer|in:1,2,3',
            'status' => 'required|integer|in:0,1',
        ], [
            'program_name.required' => 'กรุณากรอกชื่อโปรแกรม',
            'link.required' => 'กรุณากรอก URL หรือ Path ของไฟล์โปรแกรม',
            'level.required' => 'กรุณาเลือกระดับสิทธิ์ดาวน์โหลด',
            'level.in' => 'ระดับสิทธิ์ดาวน์โหลดต้องเป็น 1, 2 หรือ 3',
            'status.required' => 'กรุณาเลือกสถานะ',
            'status.in' => 'สถานะต้องเป็น 0 หรือ 1',
        ]);

        $validator->after(function ($validator) use ($request) {
            $rawLink = trim((string) $request->input('link', ''));
            if ($rawLink === '') {
                return;
            }

            if (!$this->isSafeProgramLink($rawLink)) {
                $validator->errors()->add('link', 'รูปแบบลิงก์ไม่ปลอดภัยหรือไม่ได้รับอนุญาต (รองรับเฉพาะ http/https หรือ path ภายในที่ขึ้นต้นด้วย /)');
            }
        });

        return $validator->validate();
    }

    protected function isSafeProgramLink(string $link): bool
    {
        $trimmed = trim($link);
        if ($trimmed === '' || preg_match('/[\r\n\0]/', $trimmed) === 1) {
            return false;
        }

        // Normalize control characters / whitespace before checking schemes like "java\tscript:"
        $collapsed = preg_replace('/[\x00-\x20]+/', '', $trimmed);
        if (preg_match('/^(javascript|data|vbscript|file):/i', (string) $collapsed) === 1) {
            return false;
        }

        if (strpos($trimmed, '/') === 0) {
            // Allow root-relative paths like "/downloads/tool.zip" but reject protocol-relative "//evil.com"
            return strpos($trimmed, '//') !== 0;
        }

        if (filter_var($trimmed, FILTER_VALIDATE_URL) !== false) {
            $scheme = strtolower((string) parse_url($trimmed, PHP_URL_SCHEME));
            return in_array($scheme, ['http', 'https'], true);
        }

        return false;
    }

    protected function validateArticle(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:256',
            'title_en' => 'nullable|string|max:256',
            'description' => 'required|string|max:1024',
            'description_en' => 'nullable|string|max:1024',
            'content' => 'required|string',
            'content_en' => 'nullable|string',
            'status' => 'required|integer|in:0,1',
        ], [
            'title.required' => 'กรุณากรอกหัวข้อบทความ',
            'description.required' => 'กรุณากรอกคำอธิบายย่อ',
            'content.required' => 'กรุณากรอกเนื้อหาบทความ',
            'status.required' => 'กรุณาเลือกสถานะบทความ',
            'status.in' => 'สถานะบทความต้องเป็น 0 หรือ 1',
        ]);
    }

    protected function validateContact(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:255',
        ], [
            'name.required' => 'กรุณากรอกชื่อผู้ติดต่อ',
            'email.required' => 'กรุณากรอกอีเมลผู้ติดต่อ',
            'email.email' => 'รูปแบบอีเมลไม่ถูกต้อง',
            'phone.required' => 'กรุณากรอกเบอร์โทรศัพท์',
        ]);
    }

    /**
     * Resolve uploaded article cover image from supported field names.
     *
     * @param  Request $request
     * @return UploadedFile|null
     */
    protected function resolveArticleUpload(Request $request)
    {
        foreach (['image', 'img', 'file'] as $field) {
            $uploaded = $request->file($field);
            if ($uploaded instanceof UploadedFile) {
                return $uploaded;
            }
        }

        return null;
    }
}
