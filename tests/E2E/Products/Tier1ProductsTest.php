<?php

namespace Tests\E2E\Products;

use App\Services\NewBackend\UploadHardeningService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Tests\E2E\E2ETestCase;
use Tests\E2E\Fixtures\CatalogSettingsFixtures;

class Tier1ProductsTest extends E2ETestCase
{
    /* =========================================================================
     *  FEATURE #15: Products CRUD & Media (6 tests)
     * ========================================================================= */

    public function test_feature15_role_4_and_8_can_list_paginate_and_filter_products(): void
    {
        $typeA = CatalogSettingsFixtures::createProductType(['name' => 'FilterTypeA']);
        $catA = CatalogSettingsFixtures::createProductCategory($typeA, ['name' => 'FilterCatA']);
        $brandA = CatalogSettingsFixtures::createProductBrand(['name' => 'FilterBrandA']);

        $typeB = CatalogSettingsFixtures::createProductType(['name' => 'FilterTypeB']);
        $catB = CatalogSettingsFixtures::createProductCategory($typeB, ['name' => 'FilterCatB']);
        $brandB = CatalogSettingsFixtures::createProductBrand(['name' => 'FilterBrandB']);

        $targetName = 'TargetBlowerAlpha-991';
        $excludedName = 'ExcludedPumpBeta-772';

        CatalogSettingsFixtures::createProduct([
            'product_type_id' => $typeA,
            'product_category_id' => $catA,
            'product_brand_id' => $brandA,
            'name' => $targetName,
            'status' => 1,
        ]);

        CatalogSettingsFixtures::createProduct([
            'product_type_id' => $typeB,
            'product_category_id' => $catB,
            'product_brand_id' => $brandB,
            'name' => $excludedName,
            'status' => 0,
        ]);

        for ($i = 1; $i <= 18; $i++) {
            CatalogSettingsFixtures::createProduct([
                'product_type_id' => $typeB,
                'product_category_id' => $catB,
                'product_brand_id' => $brandB,
                'name' => 'PaginatedItem-' . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                'status' => 1,
            ]);
        }

        foreach ([4, 8] as $role) {
            $this->actingAsRole($role);

            $page2 = $this->get('/new-backend/products?page=2');
            $page2->assertStatus(200);
            $page2->assertSee('?page=1', false);

            $filtered = $this->get('/new-backend/products?' . http_build_query([
                'product_type_id' => $typeA,
                'product_category_id' => $catA,
                'product_brand_id' => $brandA,
                'status' => 1,
                'search' => 'TargetBlowerAlpha',
            ]));
            $filtered->assertStatus(200);
            $filtered->assertSee($targetName);
            $filtered->assertDontSee($excludedName);
        }
    }

    public function test_feature15_staff_can_create_product_and_record_audit_log(): void
    {
        $staff = $this->actingAsMaster();
        $typeId = CatalogSettingsFixtures::createProductType();
        $catId = CatalogSettingsFixtures::createProductCategory($typeId);
        $brandId = CatalogSettingsFixtures::createProductBrand();

        $createPage = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.products.create', 'new-backend.product.create'],
            '/new-backend/products/create'
        );
        $this->get($createPage)->assertStatus(200)->assertSee('name="_token"', false);

        $storeEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.products.store', 'new-backend.product.store', 'new-backend.products.save'],
            [],
            ['/new-backend/products', '/new-backend/products/save'],
            ['POST']
        );

        $payload = CatalogSettingsFixtures::validProductPayload($typeId, $catId, $brandId, [
            '_token' => $this->csrfToken(),
            'name' => 'Created Industrial Aerator X1',
            'model_name' => 'DR-AX1',
            'original_price' => 25000,
            'sale_price' => 22000,
        ]);

        $response = $this->call($storeEndpoint['method'], $storeEndpoint['uri'], $payload);
        $this->assertTrue(
            in_array($response->getStatusCode(), [200, 201, 302], true),
            'Expected product create to succeed with 200/201/302, got ' . $response->getStatusCode()
        );
        if ($response->getStatusCode() === 302) {
            $response->assertSessionHasNoErrors();
        }

        $this->assertDatabaseHas('product', [
            'name' => 'Created Industrial Aerator X1',
            'model_name' => 'DR-AX1',
            'product_type_id' => $typeId,
            'product_category_id' => $catId,
            'product_brand_id' => $brandId,
            'sale_price' => 22000,
        ]);

        $this->assertGreaterThanOrEqual(
            1,
            DB::table('audit_logs')->where('user_id', $staff->id)->count(),
            'Expected product creation to write an audit log entry.'
        );
    }

    public function test_feature15_staff_can_view_show_edit_and_update_product(): void
    {
        $staff = $this->actingAsProgrammer();
        $productId = CatalogSettingsFixtures::createProduct(['name' => 'BeforeUpdateProduct']);

        $showUrl = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.products.show', 'new-backend.product.show'],
            '/new-backend/products/' . $productId,
            [$productId]
        );
        $this->get($showUrl)->assertStatus(200)->assertSee('BeforeUpdateProduct');

        $editUrl = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.products.edit', 'new-backend.product.edit'],
            '/new-backend/products/' . $productId . '/edit',
            [$productId]
        );
        $this->get($editUrl)->assertStatus(200)->assertSee('BeforeUpdateProduct');

        $row = DB::table('product')->where('id', $productId)->first();
        $updateEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.products.update', 'new-backend.product.update'],
            [$productId],
            ['/new-backend/products/' . $productId],
            ['PUT', 'PATCH', 'POST']
        );

        $response = $this->call($updateEndpoint['method'], $updateEndpoint['uri'], [
            '_token' => $this->csrfToken(),
            'name' => 'AfterUpdateProduct',
            'product_type_id' => $row->product_type_id,
            'product_category_id' => $row->product_category_id,
            'product_brand_id' => $row->product_brand_id,
            'amount_units' => 40,
            'model_name' => 'DR-UPDATED-40',
            'original_price' => 30000,
            'sale_price' => 27500,
            'about' => 'Updated summary',
            'description' => 'Updated full description',
            'status' => 0,
        ]);

        $this->assertTrue(
            in_array($response->getStatusCode(), [200, 302], true),
            'Expected product update to succeed, got ' . $response->getStatusCode()
        );
        if ($response->getStatusCode() === 302) {
            $response->assertSessionHasNoErrors();
        }

        $this->assertDatabaseHas('product', [
            'id' => $productId,
            'name' => 'AfterUpdateProduct',
            'model_name' => 'DR-UPDATED-40',
            'amount_units' => 40,
            'sale_price' => 27500,
            'status' => 0,
        ]);

        $this->assertGreaterThanOrEqual(
            1,
            DB::table('audit_logs')->where('user_id', $staff->id)->count(),
            'Expected product update to write an audit log entry.'
        );
    }

    public function test_feature15_staff_can_upload_product_image_and_spec_pdf_with_uuid_filenames(): void
    {
        $this->actingAsMaster();
        $productId = CatalogSettingsFixtures::createProduct();

        $uploadEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.products.media.upload', 'new-backend.products.media.store', 'new-backend.products.upload'],
            [$productId],
            [
                '/new-backend/products/' . $productId . '/media',
                '/new-backend/products/' . $productId . '/media',
            ],
            ['POST']
        );

        $imgFile = CatalogSettingsFixtures::fakePng('original_name_ignored.png', 40, 40);
        $imgRes = $this->post($uploadEndpoint['uri'], [
            '_token' => $this->csrfToken(),
            'media_type' => 'product_image',
            'file' => $imgFile,
        ]);

        $this->assertTrue(
            in_array($imgRes->getStatusCode(), [200, 201, 302], true),
            'Expected product image upload to succeed, got ' . $imgRes->getStatusCode()
        );

        $imgRecord = DB::table('product_picture')
            ->where('product_id', $productId)
            ->where('type', 1)
            ->first();
        $this->assertNotNull($imgRecord, 'Expected product_picture row with type=1.');
        $this->assertNotSame('original_name_ignored.png', $imgRecord->name);
        $this->assertRegExp('/^[0-9a-f-]{36}\.png$/i', $imgRecord->name);

        $imgDiskPath = public_path('backend/img/products/product_' . $productId . '/product_image_' . $productId . '/' . $imgRecord->name);
        $this->registerUploadedPath(realpath($imgDiskPath) ?: $imgDiskPath);
        $this->assertFileExists($imgDiskPath);

        $specFile = CatalogSettingsFixtures::fakePdf('datasheet_original.pdf');
        $specRes = $this->post($uploadEndpoint['uri'], [
            '_token' => $this->csrfToken(),
            'media_type' => 'product_spec',
            'file' => $specFile,
        ]);

        $this->assertTrue(
            in_array($specRes->getStatusCode(), [200, 201, 302], true),
            'Expected product spec PDF upload to succeed, got ' . $specRes->getStatusCode()
        );

        $specRecord = DB::table('product_picture')
            ->where('product_id', $productId)
            ->where('type', 2)
            ->first();
        $this->assertNotNull($specRecord, 'Expected product_picture row with type=2.');
        $this->assertRegExp('/^[0-9a-f-]{36}\.pdf$/i', $specRecord->name);

        $specDiskPath = public_path('backend/img/products/product_' . $productId . '/product_spec_' . $productId . '/' . $specRecord->name);
        $this->registerUploadedPath(realpath($specDiskPath) ?: $specDiskPath);
        $this->assertFileExists($specDiskPath);
    }

    public function test_feature15_deleting_single_product_media_removes_row_and_unlinks_disk_file(): void
    {
        $this->actingAsMaster();
        $productId = CatalogSettingsFixtures::createProduct();
        $media = CatalogSettingsFixtures::createProductMediaOnDisk($productId, 1);
        $this->registerUploadedPath($media['path']);

        $this->assertFileExists($media['path']);

        $deleteEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.products.media.delete', 'new-backend.products.media.destroy'],
            [$productId, $media['id']],
            [
                '/new-backend/products/' . $productId . '/images/' . $media['id'],
                '/new-backend/products/' . $productId . '/media/' . $media['id'],
            ],
            ['DELETE', 'POST']
        );

        $response = $this->call($deleteEndpoint['method'], $deleteEndpoint['uri'], [
            '_token' => $this->csrfToken(),
        ]);

        $this->assertTrue(
            in_array($response->getStatusCode(), [200, 302], true),
            'Expected media delete to succeed, got ' . $response->getStatusCode()
        );
        $this->assertDatabaseMissing('product_picture', ['id' => $media['id']]);
        $this->assertFileNotExists($media['path']);
    }

    public function test_feature15_deleting_product_removes_product_and_cascades_media_rows_and_disk_files(): void
    {
        $this->actingAsProgrammer();
        $productId = CatalogSettingsFixtures::createProduct(['name' => 'CascadeDeleteProduct']);
        $img = CatalogSettingsFixtures::createProductMediaOnDisk($productId, 1);
        $spec = CatalogSettingsFixtures::createProductMediaOnDisk($productId, 2);
        $this->registerUploadedPath($img['path']);
        $this->registerUploadedPath($spec['path']);

        $deleteEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.products.destroy', 'new-backend.product.destroy'],
            [$productId],
            ['/new-backend/products/' . $productId],
            ['DELETE', 'POST']
        );

        $response = $this->call($deleteEndpoint['method'], $deleteEndpoint['uri'], [
            '_token' => $this->csrfToken(),
        ]);

        $this->assertTrue(
            in_array($response->getStatusCode(), [200, 302], true),
            'Expected product delete to succeed, got ' . $response->getStatusCode()
        );
        $this->assertDatabaseMissing('product', ['id' => $productId]);
        $this->assertSame(0, DB::table('product_picture')->where('product_id', $productId)->count());
        $this->assertFileNotExists($img['path']);
        $this->assertFileNotExists($spec['path']);
    }

    /* =========================================================================
     *  FEATURE #16: Machines (solution) CRUD & Media (5 tests)
     * ========================================================================= */

    public function test_feature16_role_4_and_8_can_list_and_filter_machines(): void
    {
        CatalogSettingsFixtures::createSolution(['name' => 'ActiveSolutionAlpha', 'status' => 1]);
        CatalogSettingsFixtures::createSolution(['name' => 'InactiveSolutionBeta', 'status' => 0]);

        foreach ([4, 8] as $role) {
            $this->actingAsRole($role);

            $list = $this->get('/new-backend/machines');
            $list->assertStatus(200);
            $list->assertSee('ActiveSolutionAlpha');
            $list->assertSee('InactiveSolutionBeta');

            $filtered = $this->get('/new-backend/machines?status=1&search=ActiveSolutionAlpha');
            $filtered->assertStatus(200);
            $filtered->assertSee('ActiveSolutionAlpha');
            $filtered->assertDontSee('InactiveSolutionBeta');
        }
    }

    public function test_feature16_staff_can_create_machine_persisted_in_solution_and_audited(): void
    {
        $staff = $this->actingAsMaster();

        $createPage = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.machines.create', 'new-backend.machine.create'],
            '/new-backend/machines/create'
        );
        $this->get($createPage)->assertStatus(200)->assertSee('name="_token"', false);

        $storeEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.machines.store', 'new-backend.machine.store'],
            [],
            ['/new-backend/machines'],
            ['POST']
        );

        $payload = CatalogSettingsFixtures::validSolutionPayload([
            '_token' => $this->csrfToken(),
            'name' => 'Created Automated Conveyor Z9',
            'price' => 240000,
        ]);

        $response = $this->call($storeEndpoint['method'], $storeEndpoint['uri'], $payload);
        $this->assertTrue(
            in_array($response->getStatusCode(), [200, 201, 302], true),
            'Expected machine create to succeed, got ' . $response->getStatusCode()
        );
        if ($response->getStatusCode() === 302) {
            $response->assertSessionHasNoErrors();
        }

        $this->assertDatabaseHas('solution', [
            'name' => 'Created Automated Conveyor Z9',
            'price' => 240000,
        ]);
        $this->assertGreaterThanOrEqual(
            1,
            DB::table('audit_logs')->where('user_id', $staff->id)->count()
        );
    }

    public function test_feature16_staff_can_view_edit_and_update_machine(): void
    {
        $staff = $this->actingAsProgrammer();
        $solutionId = CatalogSettingsFixtures::createSolution(['name' => 'BeforeMachineName']);

        $showUrl = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.machines.show'],
            '/new-backend/machines/' . $solutionId,
            [$solutionId]
        );
        $this->get($showUrl)->assertStatus(200)->assertSee('BeforeMachineName');

        $editUrl = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.machines.edit'],
            '/new-backend/machines/' . $solutionId . '/edit',
            [$solutionId]
        );
        $this->get($editUrl)->assertStatus(200)->assertSee('BeforeMachineName');

        $updateEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.machines.update'],
            [$solutionId],
            ['/new-backend/machines/' . $solutionId],
            ['PUT', 'PATCH', 'POST']
        );

        $response = $this->call($updateEndpoint['method'], $updateEndpoint['uri'], [
            '_token' => $this->csrfToken(),
            'name' => 'AfterMachineName',
            'price' => 310000,
            'about' => 'Updated machine about',
            'description' => 'Updated machine description',
            'status' => 0,
        ]);

        $this->assertTrue(
            in_array($response->getStatusCode(), [200, 302], true),
            'Expected machine update to succeed, got ' . $response->getStatusCode()
        );
        $this->assertDatabaseHas('solution', [
            'id' => $solutionId,
            'name' => 'AfterMachineName',
            'price' => 310000,
            'status' => 0,
        ]);
        $this->assertGreaterThanOrEqual(
            1,
            DB::table('audit_logs')->where('user_id', $staff->id)->count()
        );
    }

    public function test_feature16_staff_can_upload_machine_image_with_uuid_filename_on_disk(): void
    {
        $this->actingAsMaster();
        $solutionId = CatalogSettingsFixtures::createSolution();

        $uploadEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.machines.images.store', 'new-backend.machines.media.store'],
            [$solutionId],
            ['/new-backend/machines/' . $solutionId . '/images'],
            ['POST']
        );

        $response = $this->post($uploadEndpoint['uri'], [
            '_token' => $this->csrfToken(),
            'file' => CatalogSettingsFixtures::fakeJpg('factory_photo.jpg', 30, 30),
        ]);

        $this->assertTrue(
            in_array($response->getStatusCode(), [200, 201, 302], true),
            'Expected machine image upload to succeed, got ' . $response->getStatusCode()
        );

        $picture = DB::table('solution_picture')->where('solution_id', $solutionId)->first();
        $this->assertNotNull($picture, 'Expected solution_picture row to be inserted.');
        $this->assertNotSame('factory_photo.jpg', $picture->name);
        $this->assertRegExp('/^[0-9a-f-]{36}\.(jpg|jpeg)$/i', $picture->name);

        $diskPath = public_path('backend/img/solutions/solution_' . $solutionId . '/' . $picture->name);
        $this->registerUploadedPath(realpath($diskPath) ?: $diskPath);
        $this->assertFileExists($diskPath);
    }

    public function test_feature16_deleting_machine_image_and_deleting_machine_cascade_unlink_disk_files(): void
    {
        $this->actingAsProgrammer();
        $solutionId = CatalogSettingsFixtures::createSolution();
        $img1 = CatalogSettingsFixtures::createSolutionMediaOnDisk($solutionId);
        $img2 = CatalogSettingsFixtures::createSolutionMediaOnDisk($solutionId);
        $this->registerUploadedPath($img1['path']);
        $this->registerUploadedPath($img2['path']);

        $imgDelete = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.machines.images.destroy'],
            [$solutionId, $img1['id']],
            ['/new-backend/machines/' . $solutionId . '/images/' . $img1['id']],
            ['DELETE', 'POST']
        );

        $resImg = $this->call($imgDelete['method'], $imgDelete['uri'], ['_token' => $this->csrfToken()]);
        $this->assertTrue(in_array($resImg->getStatusCode(), [200, 302], true));
        $this->assertDatabaseMissing('solution_picture', ['id' => $img1['id']]);
        $this->assertFileNotExists($img1['path']);
        $this->assertFileExists($img2['path']);

        $machineDelete = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.machines.destroy'],
            [$solutionId],
            ['/new-backend/machines/' . $solutionId],
            ['DELETE', 'POST']
        );

        $resMachine = $this->call($machineDelete['method'], $machineDelete['uri'], ['_token' => $this->csrfToken()]);
        $this->assertTrue(in_array($resMachine->getStatusCode(), [200, 302], true));
        $this->assertDatabaseMissing('solution', ['id' => $solutionId]);
        $this->assertSame(0, DB::table('solution_picture')->where('solution_id', $solutionId)->count());
        $this->assertFileNotExists($img2['path']);
    }

    /* =========================================================================
     *  FEATURE #17: Catalog Taxonomies (6 tests)
     * ========================================================================= */

    public function test_feature17_staff_can_view_taxonomies_and_create_type_category_brand(): void
    {
        $staff = $this->actingAsMaster();

        $taxUrl = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.taxonomies', 'new-backend.products.taxonomies'],
            '/new-backend/products/taxonomies'
        );
        $this->get($taxUrl)->assertStatus(200);

        $typeStore = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.types.store'],
            [],
            ['/new-backend/types'],
            ['POST']
        );
        $this->call($typeStore['method'], $typeStore['uri'], [
            '_token' => $this->csrfToken(),
            'name' => 'TaxoTypeCreated',
        ])->assertStatus(302);
        $this->assertDatabaseHas('product_type', ['name' => 'TaxoTypeCreated']);
        $typeId = (int) DB::table('product_type')->where('name', 'TaxoTypeCreated')->value('id');

        $catStore = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.categories.store'],
            [],
            ['/new-backend/categories'],
            ['POST']
        );
        $this->call($catStore['method'], $catStore['uri'], [
            '_token' => $this->csrfToken(),
            'product_type_id' => $typeId,
            'name' => 'TaxoCatCreated',
        ])->assertStatus(302);
        $this->assertDatabaseHas('product_category', [
            'product_type_id' => $typeId,
            'name' => 'TaxoCatCreated',
        ]);

        $brandStore = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.brands.store'],
            [],
            ['/new-backend/brands'],
            ['POST']
        );
        $this->call($brandStore['method'], $brandStore['uri'], [
            '_token' => $this->csrfToken(),
            'name' => 'TaxoBrandCreated',
        ])->assertStatus(302);
        $this->assertDatabaseHas('product_brand', ['name' => 'TaxoBrandCreated']);

        $this->assertGreaterThanOrEqual(
            3,
            DB::table('audit_logs')->where('user_id', $staff->id)->count()
        );
    }

    public function test_feature17_staff_can_update_type_category_and_brand(): void
    {
        $this->actingAsProgrammer();

        $type1 = CatalogSettingsFixtures::createProductType(['name' => 'OldType']);
        $type2 = CatalogSettingsFixtures::createProductType(['name' => 'TargetParentType']);
        $catId = CatalogSettingsFixtures::createProductCategory($type1, ['name' => 'OldCategory']);
        $brandId = CatalogSettingsFixtures::createProductBrand(['name' => 'OldBrand']);

        $typeUpdate = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.types.update'],
            [$type1],
            ['/new-backend/types/' . $type1],
            ['PUT', 'PATCH', 'POST']
        );
        $resType = $this->call($typeUpdate['method'], $typeUpdate['uri'], [
            '_token' => $this->csrfToken(),
            'name' => 'NewTypeName',
        ]);
        $this->assertTrue(in_array($resType->getStatusCode(), [200, 302], true));
        $this->assertDatabaseHas('product_type', ['id' => $type1, 'name' => 'NewTypeName']);

        $catUpdate = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.categories.update'],
            [$catId],
            ['/new-backend/categories/' . $catId],
            ['PUT', 'PATCH', 'POST']
        );
        $resCat = $this->call($catUpdate['method'], $catUpdate['uri'], [
            '_token' => $this->csrfToken(),
            'product_type_id' => $type2,
            'name' => 'NewCatName',
        ]);
        $this->assertTrue(in_array($resCat->getStatusCode(), [200, 302], true));
        $this->assertDatabaseHas('product_category', [
            'id' => $catId,
            'product_type_id' => $type2,
            'name' => 'NewCatName',
        ]);

        $brandUpdate = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.brands.update'],
            [$brandId],
            ['/new-backend/brands/' . $brandId],
            ['PUT', 'PATCH', 'POST']
        );
        $resBrand = $this->call($brandUpdate['method'], $brandUpdate['uri'], [
            '_token' => $this->csrfToken(),
            'name' => 'NewBrandName',
        ]);
        $this->assertTrue(in_array($resBrand->getStatusCode(), [200, 302], true));
        $this->assertDatabaseHas('product_brand', ['id' => $brandId, 'name' => 'NewBrandName']);
    }

    public function test_feature17_ajax_categories_by_type_returns_json_scoped_to_requested_type(): void
    {
        $this->actingAsMaster();

        $typeA = CatalogSettingsFixtures::createProductType(['name' => 'AjaxTypeA']);
        $typeB = CatalogSettingsFixtures::createProductType(['name' => 'AjaxTypeB']);
        CatalogSettingsFixtures::createProductCategory($typeA, ['name' => 'CatForA_1']);
        CatalogSettingsFixtures::createProductCategory($typeA, ['name' => 'CatForA_2']);
        CatalogSettingsFixtures::createProductCategory($typeB, ['name' => 'CatForB_Only']);

        $ajaxEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.categories.by_type', 'new-backend.categories.by-type'],
            [],
            ['/new-backend/categories/by-type'],
            ['GET', 'POST']
        );

        if ($ajaxEndpoint['method'] === 'GET') {
            $res = $this->getJson($ajaxEndpoint['uri'] . '?product_type_id=' . $typeA . '&id=' . $typeA);
        } else {
            $res = $this->postJson($ajaxEndpoint['uri'], [
                '_token' => $this->csrfToken(),
                'product_type_id' => $typeA,
                'id' => $typeA,
            ]);
        }

        $res->assertStatus(200);
        $body = $res->getContent();
        $this->assertStringContainsString('CatForA_1', $body);
        $this->assertStringContainsString('CatForA_2', $body);
        $this->assertStringNotContainsString('CatForB_Only', $body);
    }

    public function test_feature17_staff_can_delete_unused_product_type(): void
    {
        $this->actingAsMaster();
        $typeId = CatalogSettingsFixtures::createProductType(['name' => 'UnusedTypeDelete']);

        $deleteEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.types.destroy'],
            [$typeId],
            ['/new-backend/types/' . $typeId],
            ['DELETE', 'POST']
        );

        $response = $this->call($deleteEndpoint['method'], $deleteEndpoint['uri'], ['_token' => $this->csrfToken()]);
        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));
        $this->assertDatabaseMissing('product_type', ['id' => $typeId]);
    }

    public function test_feature17_staff_can_delete_unused_product_category(): void
    {
        $this->actingAsMaster();
        $catId = CatalogSettingsFixtures::createProductCategory(0, ['name' => 'UnusedCatDelete']);

        $deleteEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.categories.destroy'],
            [$catId],
            ['/new-backend/categories/' . $catId],
            ['DELETE', 'POST']
        );

        $response = $this->call($deleteEndpoint['method'], $deleteEndpoint['uri'], ['_token' => $this->csrfToken()]);
        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));
        $this->assertDatabaseMissing('product_category', ['id' => $catId]);
    }

    public function test_feature17_staff_can_delete_unused_product_brand(): void
    {
        $this->actingAsMaster();
        $brandId = CatalogSettingsFixtures::createProductBrand(['name' => 'UnusedBrandDelete']);

        $deleteEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.brands.destroy'],
            [$brandId],
            ['/new-backend/brands/' . $brandId],
            ['DELETE', 'POST']
        );

        $response = $this->call($deleteEndpoint['method'], $deleteEndpoint['uri'], ['_token' => $this->csrfToken()]);
        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));
        $this->assertDatabaseMissing('product_brand', ['id' => $brandId]);
    }

    /* =========================================================================
     *  FEATURE #18: Upload Hardening (5 tests)
     * ========================================================================= */

    public function test_feature18_upload_hardening_service_accepts_jpg_png_webp_and_pdf_with_uuid_names(): void
    {
        /** @var UploadHardeningService $service */
        $service = $this->app->make(UploadHardeningService::class);
        $relativeDir = 'backend/img/products/e2e_hardening_unit';

        $jpgName = $service->storeUploadedFile(CatalogSettingsFixtures::fakeJpg('orig.jpg'), $relativeDir);
        $jpgPath = public_path($relativeDir . '/' . $jpgName);
        $this->registerUploadedPath(realpath($jpgPath) ?: $jpgPath);
        $this->assertRegExp('/^[0-9a-f-]{36}\.jpg$/i', $jpgName);
        $this->assertFileExists($jpgPath);

        $pngName = $service->storeUploadedFile(CatalogSettingsFixtures::fakePng('orig.png'), $relativeDir);
        $pngPath = public_path($relativeDir . '/' . $pngName);
        $this->registerUploadedPath(realpath($pngPath) ?: $pngPath);
        $this->assertRegExp('/^[0-9a-f-]{36}\.png$/i', $pngName);
        $this->assertFileExists($pngPath);

        $webpName = $service->storeUploadedFile(CatalogSettingsFixtures::fakeWebp('orig.webp'), $relativeDir);
        $webpPath = public_path($relativeDir . '/' . $webpName);
        $this->registerUploadedPath(realpath($webpPath) ?: $webpPath);
        $this->assertRegExp('/^[0-9a-f-]{36}\.webp$/i', $webpName);
        $this->assertFileExists($webpPath);

        $pdfName = $service->storeUploadedFile(
            CatalogSettingsFixtures::fakePdf('manual.pdf'),
            $relativeDir,
            ['jpg', 'jpeg', 'png', 'webp', 'pdf']
        );
        $pdfPath = public_path($relativeDir . '/' . $pdfName);
        $this->registerUploadedPath(realpath($pdfPath) ?: $pdfPath);
        $this->assertRegExp('/^[0-9a-f-]{36}\.pdf$/i', $pdfName);
        $this->assertFileExists($pdfPath);
    }

    public function test_feature18_upload_hardening_service_delete_public_file_unlinks_and_blocks_traversal(): void
    {
        /** @var UploadHardeningService $service */
        $service = $this->app->make(UploadHardeningService::class);
        $dir = public_path('backend/img/products/e2e_delete_guard');
        File::ensureDirectoryExists($dir, 0755, true);

        $targetFile = $dir . DIRECTORY_SEPARATOR . 'removable.png';
        file_put_contents($targetFile, CatalogSettingsFixtures::minimalPngBytes());
        $this->registerUploadedPath(realpath($targetFile) ?: $targetFile);

        $this->assertTrue($service->deletePublicFile('products/e2e_delete_guard/removable.png'));
        $this->assertFileNotExists($targetFile);

        $this->assertFalse($service->deletePublicFile('../../.env'));
        $this->assertFalse($service->deletePublicFile('backend/img/../../artisan'));
        $this->assertFalse($service->deletePublicFile("products/foo\0.png"));
        $this->assertFileExists(base_path('artisan'));
    }

    public function test_feature18_product_image_endpoint_stores_uuid_webp_and_png_under_public_backend_img(): void
    {
        $this->actingAsMaster();
        $productId = CatalogSettingsFixtures::createProduct();

        $uploadEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.products.media.upload', 'new-backend.products.media.store'],
            [$productId],
            ['/new-backend/products/' . $productId . '/media'],
            ['POST']
        );

        $response = $this->post($uploadEndpoint['uri'], [
            '_token' => $this->csrfToken(),
            'media_type' => 'product_image',
            'file' => CatalogSettingsFixtures::fakeWebp('client_hero_image.webp', 32, 32),
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 201, 302], true));

        $row = DB::table('product_picture')->where('product_id', $productId)->where('type', 1)->first();
        $this->assertNotNull($row);
        $this->assertNotSame('client_hero_image.webp', $row->name);
        $this->assertRegExp('/^[0-9a-f-]{36}\.webp$/i', $row->name);

        $fullPath = public_path('backend/img/products/product_' . $productId . '/product_image_' . $productId . '/' . $row->name);
        $this->registerUploadedPath(realpath($fullPath) ?: $fullPath);
        $this->assertFileExists($fullPath);
    }

    public function test_feature18_product_spec_endpoint_accepts_valid_pdf_and_stores_under_public_backend_img(): void
    {
        $this->actingAsProgrammer();
        $productId = CatalogSettingsFixtures::createProduct();

        $uploadEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.products.media.upload', 'new-backend.products.media.store'],
            [$productId],
            ['/new-backend/products/' . $productId . '/media'],
            ['POST']
        );

        $response = $this->post($uploadEndpoint['uri'], [
            '_token' => $this->csrfToken(),
            'media_type' => 'product_spec',
            'file' => CatalogSettingsFixtures::fakePdf('product_spec_sheet.pdf'),
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 201, 302], true));

        $row = DB::table('product_picture')->where('product_id', $productId)->where('type', 2)->first();
        $this->assertNotNull($row);
        $this->assertNotSame('product_spec_sheet.pdf', $row->name);
        $this->assertRegExp('/^[0-9a-f-]{36}\.pdf$/i', $row->name);

        $fullPath = public_path('backend/img/products/product_' . $productId . '/product_spec_' . $productId . '/' . $row->name);
        $this->registerUploadedPath(realpath($fullPath) ?: $fullPath);
        $this->assertFileExists($fullPath);
    }

    public function test_feature18_machine_image_endpoint_accepts_webp_with_uuid_name_and_unlinks_on_delete(): void
    {
        $this->actingAsMaster();
        $solutionId = CatalogSettingsFixtures::createSolution();

        $uploadEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.machines.images.store', 'new-backend.machines.media.store'],
            [$solutionId],
            ['/new-backend/machines/' . $solutionId . '/images'],
            ['POST']
        );

        $res = $this->post($uploadEndpoint['uri'], [
            '_token' => $this->csrfToken(),
            'file' => CatalogSettingsFixtures::fakeWebp('machine_render.webp', 30, 30),
        ]);
        $this->assertTrue(in_array($res->getStatusCode(), [200, 201, 302], true));

        $row = DB::table('solution_picture')->where('solution_id', $solutionId)->first();
        $this->assertNotNull($row);
        $this->assertRegExp('/^[0-9a-f-]{36}\.webp$/i', $row->name);

        $diskPath = public_path('backend/img/solutions/solution_' . $solutionId . '/' . $row->name);
        $this->registerUploadedPath(realpath($diskPath) ?: $diskPath);
        $this->assertFileExists($diskPath);

        $deleteEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.machines.images.destroy'],
            [$solutionId, $row->id],
            ['/new-backend/machines/' . $solutionId . '/images/' . $row->id],
            ['DELETE', 'POST']
        );

        $delRes = $this->call($deleteEndpoint['method'], $deleteEndpoint['uri'], ['_token' => $this->csrfToken()]);
        $this->assertTrue(in_array($delRes->getStatusCode(), [200, 302], true));
        $this->assertFileNotExists($diskPath);
    }
}
