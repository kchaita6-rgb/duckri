<?php

namespace App\Http\Controllers\NewBackend;

use App\Http\Controllers\Controller;
use App\Models\MachineSchedule;
use App\Models\solution;
use App\Models\solution_picture;
use App\Services\NewBackend\AuditLogger;
use App\Services\NewBackend\UploadHardeningService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MachineController extends Controller
{
    /**
     * @var UploadHardeningService
     */
    protected $uploadService;

    public function __construct(UploadHardeningService $uploadService)
    {
        $this->uploadService = $uploadService;
    }

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        $query = solution::query();

        if ($q !== '') {
            $like = '%' . $q . '%';
            $query->where(function ($sub) use ($like) {
                $sub->where('name', 'like', $like)
                    ->orWhere('about', 'like', $like);
            });
        }

        if ($status === '0' || $status === '1') {
            $query->where('status', (int) $status);
        }

        $machines = $query->orderByDesc('id')
            ->paginate(15)
            ->appends($request->query());

        $machineCovers = [];
        $machineImageCounts = [];
        $machineIds = $machines->pluck('id')->all();
        if (!empty($machineIds)) {
            $pictures = solution_picture::whereIn('solution_id', $machineIds)
                ->orderBy('id')
                ->get();
            foreach ($pictures as $pic) {
                if (!isset($machineCovers[$pic->solution_id])) {
                    $machineCovers[$pic->solution_id] = $pic->name;
                }
                if (!isset($machineImageCounts[$pic->solution_id])) {
                    $machineImageCounts[$pic->solution_id] = 0;
                }
                $machineImageCounts[$pic->solution_id]++;
            }
        }

        return view('new-backend.products.machines', [
            'machines' => $machines,
            'machineCovers' => $machineCovers,
            'machineImageCounts' => $machineImageCounts,
            'filters' => [
                'q' => $q,
                'status' => $status,
            ],
        ]);
    }

    public function create()
    {
        return view('new-backend.products.machine_create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateMachine($request);

        $machine = solution::create([
            'name' => $validated['name'],
            'name_en' => $validated['name_en'] ?? null,
            'about' => (string) ($validated['about'] ?? ''),
            'about_en' => $validated['about_en'] ?? null,
            'description' => (string) ($validated['description'] ?? ''),
            'description_en' => $validated['description_en'] ?? null,
            'price' => (float) $validated['price'],
            'status' => (int) $validated['status'],
        ]);

        AuditLogger::log('machine_created', 'solution', $machine->id, [
            'name' => $machine->name,
            'status' => (int) $machine->status,
        ], $request);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'machine' => $machine,
            ], 201);
        }

        return redirect()
            ->route('new-backend.machines.edit', ['id' => $machine->id])
            ->with('red_status', 'เพิ่มเครื่องจักร "' . $machine->name . '" เรียบร้อยแล้ว');
    }

    public function show($id)
    {
        $machine = solution::findOrFail($id);
        $images = solution_picture::where('solution_id', $machine->id)
            ->orderBy('id')
            ->get();

        return view('new-backend.products.machine_show', [
            'machine' => $machine,
            'images' => $images,
        ]);
    }

    public function edit($id)
    {
        $machine = solution::findOrFail($id);
        $images = solution_picture::where('solution_id', $machine->id)
            ->orderBy('id')
            ->get();

        return view('new-backend.products.machine_edit', [
            'machine' => $machine,
            'images' => $images,
        ]);
    }

    public function update(Request $request, $id)
    {
        $machine = solution::findOrFail($id);
        $validated = $this->validateMachine($request);

        $machine->update([
            'name' => $validated['name'],
            'name_en' => $validated['name_en'] ?? null,
            'about' => (string) ($validated['about'] ?? ''),
            'about_en' => $validated['about_en'] ?? null,
            'description' => (string) ($validated['description'] ?? ''),
            'description_en' => $validated['description_en'] ?? null,
            'price' => (float) $validated['price'],
            'status' => (int) $validated['status'],
        ]);

        AuditLogger::log('machine_updated', 'solution', $machine->id, [
            'name' => $machine->name,
            'status' => (int) $machine->status,
        ], $request);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'machine' => $machine->fresh(),
            ]);
        }

        return redirect()
            ->route('new-backend.machines.edit', ['id' => $machine->id])
            ->with('red_status', 'อัปเดตข้อมูลเครื่องจักร "' . $machine->name . '" เรียบร้อยแล้ว');
    }

    public function destroy(Request $request, $id)
    {
        $machine = solution::findOrFail($id);
        $machineId = (int) $machine->id;
        $machineName = (string) $machine->name;
        $pictures = [];

        DB::transaction(function () use ($machine, $machineId, &$pictures) {
            $pictures = solution_picture::where('solution_id', $machineId)->get()->all();
            solution_picture::where('solution_id', $machineId)->delete();
            MachineSchedule::where('solution_id', $machineId)->update(['solution_id' => null]);
            $machine->delete();
        });

        foreach ($pictures as $pic) {
            $this->uploadService->deletePublicFile('solutions/solution_' . $machineId . '/' . $pic->name);
        }

        @rmdir(public_path('backend/img/solutions/solution_' . $machineId));

        AuditLogger::log('machine_deleted', 'solution', $machineId, [
            'name' => $machineName,
        ], $request);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return redirect()
            ->route('new-backend.machines')
            ->with('red_status', 'ลบเครื่องจักร "' . $machineName . '" เรียบร้อยแล้ว');
    }

    public function uploadImage(Request $request, $id)
    {
        $machine = solution::findOrFail($id);

        $request->validate([
            'file' => 'required|file|max:5120',
        ]);

        $relativeDir = 'backend/img/solutions/solution_' . $machine->id;
        $filename = $this->uploadService->storeUploadedFile(
            $request->file('file'),
            $relativeDir,
            ['jpg', 'jpeg', 'png', 'webp'],
            5120
        );

        $picture = solution_picture::create([
            'solution_id' => $machine->id,
            'name' => $filename,
        ]);

        AuditLogger::log('machine_image_uploaded', 'solution_picture', $picture->id, [
            'solution_id' => (int) $machine->id,
            'filename' => $filename,
        ], $request);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'picture' => $picture,
                'url' => '/' . $relativeDir . '/' . $filename,
            ], 201);
        }

        return redirect()
            ->route('new-backend.machines.edit', ['id' => $machine->id])
            ->with('red_status', 'อัปโหลดรูปภาพเครื่องจักรเรียบร้อยแล้ว');
    }

    public function deleteImage(Request $request, $id, $imageId)
    {
        $machine = solution::findOrFail($id);
        $picture = solution_picture::where('id', $imageId)
            ->where('solution_id', $machine->id)
            ->firstOrFail();

        $filename = (string) $picture->name;
        $deletedPictureId = (int) $picture->id;

        $picture->delete();
        $this->uploadService->deletePublicFile('solutions/solution_' . $machine->id . '/' . $filename);

        AuditLogger::log('machine_image_deleted', 'solution_picture', $deletedPictureId, [
            'solution_id' => (int) $machine->id,
            'filename' => $filename,
        ], $request);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return redirect()
            ->route('new-backend.machines.edit', ['id' => $machine->id])
            ->with('red_status', 'ลบรูปภาพเครื่องจักรเรียบร้อยแล้ว');
    }

    /**
     * Validate machine metadata.
     *
     * @param  Request $request
     * @return array
     */
    protected function validateMachine(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:256',
            'name_en' => 'nullable|string|max:256',
            'about' => 'nullable|string|max:1024',
            'about_en' => 'nullable|string|max:1024',
            'description' => 'nullable|string',
            'description_en' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'status' => 'required|integer|in:0,1',
        ]);
    }
}
