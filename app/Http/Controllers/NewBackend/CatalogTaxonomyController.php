<?php

namespace App\Http\Controllers\NewBackend;

use App\Http\Controllers\Controller;
use App\Models\product;
use App\Models\product_brand;
use App\Models\product_category;
use App\Models\product_type;
use App\Services\NewBackend\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CatalogTaxonomyController extends Controller
{
    public function index()
    {
        $types = product_type::orderBy('name')->get();
        $categories = product_category::select(
            'product_category.*',
            'product_type.name as type_name'
        )
            ->leftJoin('product_type', 'product_type.id', '=', 'product_category.product_type_id')
            ->orderBy('product_type.name')
            ->orderBy('product_category.name')
            ->get();
        $brands = product_brand::orderBy('name')->get();

        $catByTypeCounts = product_category::select('product_type_id', DB::raw('COUNT(*) as cnt'))
            ->groupBy('product_type_id')
            ->pluck('cnt', 'product_type_id');

        $prodByTypeCounts = product::select('product_type_id', DB::raw('COUNT(*) as cnt'))
            ->groupBy('product_type_id')
            ->pluck('cnt', 'product_type_id');

        $prodByCatCounts = product::select('product_category_id', DB::raw('COUNT(*) as cnt'))
            ->groupBy('product_category_id')
            ->pluck('cnt', 'product_category_id');

        $prodByBrandCounts = product::select('product_brand_id', DB::raw('COUNT(*) as cnt'))
            ->groupBy('product_brand_id')
            ->pluck('cnt', 'product_brand_id');

        foreach ($types as $t) {
            $t->categories_count = (int) ($catByTypeCounts[$t->id] ?? 0);
            $t->products_count = (int) ($prodByTypeCounts[$t->id] ?? 0);
        }

        foreach ($categories as $c) {
            $c->products_count = (int) ($prodByCatCounts[$c->id] ?? 0);
        }

        foreach ($brands as $b) {
            $b->products_count = (int) ($prodByBrandCounts[$b->id] ?? 0);
        }

        return view('new-backend.products.taxonomies', [
            'types' => $types,
            'categories' => $categories,
            'brands' => $brands,
        ]);
    }

    public function categoriesByType(Request $request)
    {
        $rawTypeId = $request->query('product_type_id', $request->input('type_id', $request->input('id', 0)));
        $typeId = (int) $rawTypeId;

        $categories = $typeId > 0
            ? product_category::where('product_type_id', $typeId)
                ->orderBy('name')
                ->get(['id', 'product_type_id', 'name'])
            : collect();

        return response()->json([
            'ok' => true,
            'categories' => $categories,
        ]);
    }

    public function storeType(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:64',
            'name_en' => 'nullable|string|max:64',
        ]);

        $type = product_type::create([
            'name' => trim($validated['name']),
            'name_en' => isset($validated['name_en']) && trim($validated['name_en']) !== '' ? trim($validated['name_en']) : null,
        ]);

        AuditLogger::log('product_type_created', 'product_type', $type->id, [
            'name' => $type->name,
        ], $request);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'type' => $type], 201);
        }

        return redirect()
            ->route('new-backend.taxonomies')
            ->with('red_status', 'เพิ่มประเภทสินค้า "' . $type->name . '" เรียบร้อยแล้ว');
    }

    public function updateType(Request $request, $id)
    {
        $type = product_type::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:64',
            'name_en' => 'nullable|string|max:64',
        ]);

        $type->update([
            'name' => trim($validated['name']),
            'name_en' => isset($validated['name_en']) && trim($validated['name_en']) !== '' ? trim($validated['name_en']) : null,
        ]);

        AuditLogger::log('product_type_updated', 'product_type', $type->id, [
            'name' => $type->name,
        ], $request);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'type' => $type->fresh()]);
        }

        return redirect()
            ->route('new-backend.taxonomies')
            ->with('red_status', 'แก้ไขประเภทสินค้า "' . $type->name . '" เรียบร้อยแล้ว');
    }

    public function destroyType(Request $request, $id)
    {
        $type = product_type::findOrFail($id);

        if (
            product::where('product_type_id', $type->id)->exists() ||
            product_category::where('product_type_id', $type->id)->exists()
        ) {
            $message = 'ไม่สามารถลบประเภทสินค้า "' . $type->name . '" ได้ เนื่องจากมีหมวดหมู่หรือสินค้าอ้างอิงอยู่';
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => $message], 422);
            }
            return redirect()->route('new-backend.taxonomies')->with('fail_status', $message);
        }

        $typeId = (int) $type->id;
        $typeName = (string) $type->name;
        $type->delete();

        AuditLogger::log('product_type_deleted', 'product_type', $typeId, [
            'name' => $typeName,
        ], $request);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return redirect()
            ->route('new-backend.taxonomies')
            ->with('red_status', 'ลบประเภทสินค้า "' . $typeName . '" เรียบร้อยแล้ว');
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:64',
            'name_en' => 'nullable|string|max:64',
            'product_type_id' => 'required|integer|exists:product_type,id',
        ]);

        $category = product_category::create([
            'name' => trim($validated['name']),
            'name_en' => isset($validated['name_en']) && trim($validated['name_en']) !== '' ? trim($validated['name_en']) : null,
            'product_type_id' => (int) $validated['product_type_id'],
        ]);

        AuditLogger::log('product_category_created', 'product_category', $category->id, [
            'name' => $category->name,
            'product_type_id' => (int) $category->product_type_id,
        ], $request);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'category' => $category], 201);
        }

        return redirect()
            ->route('new-backend.taxonomies')
            ->with('red_status', 'เพิ่มหมวดหมู่สินค้า "' . $category->name . '" เรียบร้อยแล้ว');
    }

    public function updateCategory(Request $request, $id)
    {
        $category = product_category::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:64',
            'name_en' => 'nullable|string|max:64',
            'product_type_id' => 'required|integer|exists:product_type,id',
        ]);

        $category->update([
            'name' => trim($validated['name']),
            'name_en' => isset($validated['name_en']) && trim($validated['name_en']) !== '' ? trim($validated['name_en']) : null,
            'product_type_id' => (int) $validated['product_type_id'],
        ]);

        AuditLogger::log('product_category_updated', 'product_category', $category->id, [
            'name' => $category->name,
            'product_type_id' => (int) $category->product_type_id,
        ], $request);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'category' => $category->fresh()]);
        }

        return redirect()
            ->route('new-backend.taxonomies')
            ->with('red_status', 'แก้ไขหมวดหมู่สินค้า "' . $category->name . '" เรียบร้อยแล้ว');
    }

    public function destroyCategory(Request $request, $id)
    {
        $category = product_category::findOrFail($id);

        if (product::where('product_category_id', $category->id)->exists()) {
            $message = 'ไม่สามารถลบหมวดหมู่ "' . $category->name . '" ได้ เนื่องจากมีสินค้าอ้างอิงอยู่';
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => $message], 422);
            }
            return redirect()->route('new-backend.taxonomies')->with('fail_status', $message);
        }

        $categoryId = (int) $category->id;
        $categoryName = (string) $category->name;
        $category->delete();

        AuditLogger::log('product_category_deleted', 'product_category', $categoryId, [
            'name' => $categoryName,
        ], $request);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return redirect()
            ->route('new-backend.taxonomies')
            ->with('red_status', 'ลบหมวดหมู่สินค้า "' . $categoryName . '" เรียบร้อยแล้ว');
    }

    public function storeBrand(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:64',
            'name_en' => 'nullable|string|max:64',
        ]);

        $brand = product_brand::create([
            'name' => trim($validated['name']),
            'name_en' => isset($validated['name_en']) && trim($validated['name_en']) !== '' ? trim($validated['name_en']) : null,
        ]);

        AuditLogger::log('product_brand_created', 'product_brand', $brand->id, [
            'name' => $brand->name,
        ], $request);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'brand' => $brand], 201);
        }

        return redirect()
            ->route('new-backend.taxonomies')
            ->with('red_status', 'เพิ่มแบรนด์ "' . $brand->name . '" เรียบร้อยแล้ว');
    }

    public function updateBrand(Request $request, $id)
    {
        $brand = product_brand::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:64',
            'name_en' => 'nullable|string|max:64',
        ]);

        $brand->update([
            'name' => trim($validated['name']),
            'name_en' => isset($validated['name_en']) && trim($validated['name_en']) !== '' ? trim($validated['name_en']) : null,
        ]);

        AuditLogger::log('product_brand_updated', 'product_brand', $brand->id, [
            'name' => $brand->name,
        ], $request);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'brand' => $brand->fresh()]);
        }

        return redirect()
            ->route('new-backend.taxonomies')
            ->with('red_status', 'แก้ไขแบรนด์ "' . $brand->name . '" เรียบร้อยแล้ว');
    }

    public function destroyBrand(Request $request, $id)
    {
        $brand = product_brand::findOrFail($id);

        if (product::where('product_brand_id', $brand->id)->exists()) {
            $message = 'ไม่สามารถลบแบรนด์ "' . $brand->name . '" ได้ เนื่องจากมีสินค้าอ้างอิงอยู่';
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => $message], 422);
            }
            return redirect()->route('new-backend.taxonomies')->with('fail_status', $message);
        }

        $brandId = (int) $brand->id;
        $brandName = (string) $brand->name;
        $brand->delete();

        AuditLogger::log('product_brand_deleted', 'product_brand', $brandId, [
            'name' => $brandName,
        ], $request);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return redirect()
            ->route('new-backend.taxonomies')
            ->with('red_status', 'ลบแบรนด์ "' . $brandName . '" เรียบร้อยแล้ว');
    }
}
