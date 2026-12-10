<?php

namespace App\Http\Controllers\NewBackend;

use App\Http\Controllers\Controller;
use App\Models\InventoryStock;
use App\Models\ProductionQueue;
use App\Models\product;
use App\Models\product_brand;
use App\Models\product_category;
use App\Models\product_picture;
use App\Models\product_type;
use App\Models\relate_order_product;
use App\Models\solution;
use App\Models\solution_picture;
use App\Services\NewBackend\AuditLogger;
use App\Services\NewBackend\UploadHardeningService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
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
        $typeId = (string) $request->query('product_type_id', '');
        $categoryId = (string) $request->query('product_category_id', '');
        $brandId = (string) $request->query('product_brand_id', '');
        $status = (string) $request->query('status', '');

        $query = product::select(
            'product.*',
            'product_type.name as type_name',
            'product_category.name as category_name',
            'product_brand.name as brand_name'
        )
            ->leftJoin('product_type', 'product_type.id', '=', 'product.product_type_id')
            ->leftJoin('product_category', 'product_category.id', '=', 'product.product_category_id')
            ->leftJoin('product_brand', 'product_brand.id', '=', 'product.product_brand_id');

        if ($q !== '') {
            $like = '%' . $q . '%';
            $query->where(function ($sub) use ($like) {
                $sub->where('product.name', 'like', $like)
                    ->orWhere('product.model_name', 'like', $like)
                    ->orWhere('product.about', 'like', $like);
            });
        }

        if ($typeId !== '' && ctype_digit($typeId) && (int) $typeId > 0) {
            $query->where('product.product_type_id', (int) $typeId);
        }

        if ($categoryId !== '' && ctype_digit($categoryId) && (int) $categoryId > 0) {
            $query->where('product.product_category_id', (int) $categoryId);
        }

        if ($brandId !== '' && ctype_digit($brandId) && (int) $brandId > 0) {
            $query->where('product.product_brand_id', (int) $brandId);
        }

        if ($status === '0' || $status === '1') {
            $query->where('product.status', (int) $status);
        }

        $products = $query->orderByDesc('product.id')
            ->paginate(15)
            ->appends($request->query());

        $productCovers = [];
        $productIds = $products->pluck('id')->all();
        if (!empty($productIds)) {
            $pics = product_picture::whereIn('product_id', $productIds)
                ->where('type', 1)
                ->orderBy('id')
                ->get();
            foreach ($pics as $pic) {
                if (!isset($productCovers[$pic->product_id])) {
                    $productCovers[$pic->product_id] = $pic->name;
                }
            }
        }

        $types = product_type::orderBy('name')->get();
        if ($typeId !== '' && ctype_digit($typeId) && (int) $typeId > 0) {
            $categories = product_category::where('product_type_id', (int) $typeId)->orderBy('name')->get();
        } else {
            $categories = product_category::orderBy('name')->get();
        }
        $brands = product_brand::orderBy('name')->get();

        $machines = solution::orderByDesc('id')->get();
        $machineCovers = [];
        $machineImageCounts = [];
        $machineIds = $machines->pluck('id')->all();
        if (!empty($machineIds)) {
            $machinePics = solution_picture::whereIn('solution_id', $machineIds)
                ->orderBy('id')
                ->get();
            foreach ($machinePics as $mPic) {
                if (!isset($machineCovers[$mPic->solution_id])) {
                    $machineCovers[$mPic->solution_id] = $mPic->name;
                }
                if (!isset($machineImageCounts[$mPic->solution_id])) {
                    $machineImageCounts[$mPic->solution_id] = 0;
                }
                $machineImageCounts[$mPic->solution_id]++;
            }
        }

        return view('new-backend.products', [
            'products' => $products,
            'productCovers' => $productCovers,
            'machines' => $machines,
            'machineCovers' => $machineCovers,
            'machineImageCounts' => $machineImageCounts,
            'types' => $types,
            'categories' => $categories,
            'brands' => $brands,
            'filters' => [
                'q' => $q,
                'product_type_id' => $typeId,
                'product_category_id' => $categoryId,
                'product_brand_id' => $brandId,
                'status' => $status,
            ],
        ]);
    }

    public function create(Request $request)
    {
        $types = product_type::orderBy('name')->get();
        $selectedTypeId = (int) $request->old('product_type_id', $types->isNotEmpty() ? $types->first()->id : 0);
        $categories = $selectedTypeId > 0
            ? product_category::where('product_type_id', $selectedTypeId)->orderBy('name')->get()
            : collect();
        $brands = product_brand::orderBy('name')->get();

        return view('new-backend.products.create', [
            'types' => $types,
            'categories' => $categories,
            'brands' => $brands,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateProduct($request);

        $product = product::create([
            'name' => $validated['name'],
            'name_en' => $validated['name_en'] ?? null,
            'product_type_id' => (int) $validated['product_type_id'],
            'product_category_id' => (int) $validated['product_category_id'],
            'product_brand_id' => (int) $validated['product_brand_id'],
            'amount_units' => (int) $validated['amount_units'],
            'model_name' => (string) ($validated['model_name'] ?? ''),
            'original_price' => (float) $validated['original_price'],
            'sale_price' => (float) $validated['sale_price'],
            'about' => (string) ($validated['about'] ?? ''),
            'about_en' => $validated['about_en'] ?? null,
            'description' => (string) ($validated['description'] ?? ''),
            'description_en' => $validated['description_en'] ?? null,
            'status' => (int) $validated['status'],
        ]);

        AuditLogger::log('product_created', 'product', $product->id, [
            'name' => $product->name,
            'status' => (int) $product->status,
        ], $request);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'product' => $product,
            ], 201);
        }

        return redirect()
            ->route('new-backend.products.edit', ['id' => $product->id])
            ->with('red_status', 'เพิ่มสินค้า "' . $product->name . '" เรียบร้อยแล้ว');
    }

    public function show($id)
    {
        $product = product::select(
            'product.*',
            'product_type.name as type_name',
            'product_category.name as category_name',
            'product_brand.name as brand_name'
        )
            ->leftJoin('product_type', 'product_type.id', '=', 'product.product_type_id')
            ->leftJoin('product_category', 'product_category.id', '=', 'product.product_category_id')
            ->leftJoin('product_brand', 'product_brand.id', '=', 'product.product_brand_id')
            ->where('product.id', $id)
            ->firstOrFail();

        $images = product_picture::where('product_id', $product->id)
            ->where('type', 1)
            ->orderBy('id')
            ->get();

        $specs = product_picture::where('product_id', $product->id)
            ->where('type', 2)
            ->orderBy('id')
            ->get();

        return view('new-backend.products.show', [
            'product' => $product,
            'images' => $images,
            'specs' => $specs,
        ]);
    }

    public function edit($id, Request $request)
    {
        $product = product::findOrFail($id);
        $types = product_type::orderBy('name')->get();
        $selectedTypeId = (int) $request->old('product_type_id', $product->product_type_id);
        $categories = product_category::where('product_type_id', $selectedTypeId)->orderBy('name')->get();
        $brands = product_brand::orderBy('name')->get();

        $images = product_picture::where('product_id', $product->id)
            ->where('type', 1)
            ->orderBy('id')
            ->get();

        $specs = product_picture::where('product_id', $product->id)
            ->where('type', 2)
            ->orderBy('id')
            ->get();

        return view('new-backend.products.edit', [
            'product' => $product,
            'types' => $types,
            'categories' => $categories,
            'brands' => $brands,
            'images' => $images,
            'specs' => $specs,
        ]);
    }

    public function update(Request $request, $id)
    {
        $product = product::findOrFail($id);
        $validated = $this->validateProduct($request);

        $product->update([
            'name' => $validated['name'],
            'name_en' => $validated['name_en'] ?? null,
            'product_type_id' => (int) $validated['product_type_id'],
            'product_category_id' => (int) $validated['product_category_id'],
            'product_brand_id' => (int) $validated['product_brand_id'],
            'amount_units' => (int) $validated['amount_units'],
            'model_name' => (string) ($validated['model_name'] ?? ''),
            'original_price' => (float) $validated['original_price'],
            'sale_price' => (float) $validated['sale_price'],
            'about' => (string) ($validated['about'] ?? ''),
            'about_en' => $validated['about_en'] ?? null,
            'description' => (string) ($validated['description'] ?? ''),
            'description_en' => $validated['description_en'] ?? null,
            'status' => (int) $validated['status'],
        ]);

        AuditLogger::log('product_updated', 'product', $product->id, [
            'name' => $product->name,
            'status' => (int) $product->status,
        ], $request);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'product' => $product->fresh(),
            ]);
        }

        return redirect()
            ->route('new-backend.products.edit', ['id' => $product->id])
            ->with('red_status', 'อัปเดตข้อมูลสินค้า "' . $product->name . '" เรียบร้อยแล้ว');
    }

    public function destroy(Request $request, $id)
    {
        $product = product::findOrFail($id);

        if (relate_order_product::where('product_id', $product->id)->exists()) {
            $message = 'ไม่สามารถลบสินค้า "' . $product->name . '" ได้ เนื่องจากมีรายการสั่งซื้ออ้างอิงอยู่';
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => $message], 422);
            }
            return redirect()->back()->with('fail_status', $message);
        }

        $productId = (int) $product->id;
        $productName = (string) $product->name;
        $pictures = [];

        DB::transaction(function () use ($product, $productId, &$pictures) {
            InventoryStock::where('product_id', $productId)->update(['product_id' => null]);
            ProductionQueue::where('product_id', $productId)->update(['product_id' => null]);
            $pictures = product_picture::where('product_id', $productId)->get()->all();
            product_picture::where('product_id', $productId)->delete();
            $product->delete();
        });

        foreach ($pictures as $pic) {
            $subDir = ((int) $pic->type === 2) ? 'product_spec_' . $productId : 'product_image_' . $productId;
            $this->uploadService->deletePublicFile('products/product_' . $productId . '/' . $subDir . '/' . $pic->name);
        }

        @rmdir(public_path('backend/img/products/product_' . $productId . '/product_image_' . $productId));
        @rmdir(public_path('backend/img/products/product_' . $productId . '/product_spec_' . $productId));
        @rmdir(public_path('backend/img/products/product_' . $productId));

        AuditLogger::log('product_deleted', 'product', $productId, [
            'name' => $productName,
        ], $request);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return redirect()
            ->route('new-backend.products')
            ->with('red_status', 'ลบสินค้า "' . $productName . '" เรียบร้อยแล้ว');
    }

    public function uploadMedia(Request $request, $id)
    {
        $product = product::findOrFail($id);

        $validated = $request->validate([
            'media_type' => 'required|in:product_image,product_spec',
            'file' => 'required|file|max:5120',
        ]);

        $mediaType = $validated['media_type'];
        $allowedExtensions = ($mediaType === 'product_spec')
            ? ['jpg', 'jpeg', 'png', 'webp', 'pdf']
            : ['jpg', 'jpeg', 'png', 'webp'];

        $relativeDir = 'backend/img/products/product_' . $product->id . '/' . $mediaType . '_' . $product->id;
        $filename = $this->uploadService->storeUploadedFile(
            $request->file('file'),
            $relativeDir,
            $allowedExtensions,
            5120
        );

        $picture = product_picture::create([
            'product_id' => $product->id,
            'type' => ($mediaType === 'product_spec') ? 2 : 1,
            'name' => $filename,
        ]);

        AuditLogger::log('product_media_uploaded', 'product_picture', $picture->id, [
            'product_id' => (int) $product->id,
            'media_type' => $mediaType,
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
            ->route('new-backend.products.edit', ['id' => $product->id])
            ->with('red_status', 'อัปโหลดไฟล์สื่อสินค้าเรียบร้อยแล้ว');
    }

    public function deleteMedia(Request $request, $id, $pictureId)
    {
        $product = product::findOrFail($id);
        $picture = product_picture::where('id', $pictureId)
            ->where('product_id', $product->id)
            ->firstOrFail();

        $subDir = ((int) $picture->type === 2)
            ? 'product_spec_' . $product->id
            : 'product_image_' . $product->id;
        $filename = (string) $picture->name;
        $deletedPictureId = (int) $picture->id;

        $picture->delete();
        $this->uploadService->deletePublicFile('products/product_' . $product->id . '/' . $subDir . '/' . $filename);

        AuditLogger::log('product_media_deleted', 'product_picture', $deletedPictureId, [
            'product_id' => (int) $product->id,
            'filename' => $filename,
        ], $request);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return redirect()
            ->route('new-backend.products.edit', ['id' => $product->id])
            ->with('red_status', 'ลบไฟล์สื่อสินค้าเรียบร้อยแล้ว');
    }

    /**
     * Validate product metadata and verify category belongs to type.
     *
     * @param  Request $request
     * @return array
     *
     * @throws ValidationException
     */
    protected function validateProduct(Request $request): array
    {
        $validated = $request->validate([
            'name' => 'required|string|max:256',
            'name_en' => 'nullable|string|max:256',
            'product_type_id' => 'required|integer|exists:product_type,id',
            'product_category_id' => 'required|integer|exists:product_category,id',
            'product_brand_id' => 'required|integer|exists:product_brand,id',
            'amount_units' => 'required|integer|min:0',
            'model_name' => 'nullable|string|max:256',
            'original_price' => 'required|numeric|min:0',
            'sale_price' => 'required|numeric|min:0',
            'about' => 'nullable|string|max:256',
            'about_en' => 'nullable|string|max:256',
            'description' => 'nullable|string',
            'description_en' => 'nullable|string',
            'status' => 'required|integer|in:0,1',
        ]);

        $categoryBelongsToType = product_category::where('id', (int) $validated['product_category_id'])
            ->where('product_type_id', (int) $validated['product_type_id'])
            ->exists();

        if (!$categoryBelongsToType) {
            throw ValidationException::withMessages([
                'product_category_id' => ['หมวดหมู่สินค้าที่เลือกไม่ได้อยู่ภายใต้ประเภทสินค้าที่ระบุ'],
            ]);
        }

        return $validated;
    }
}
