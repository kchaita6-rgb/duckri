<?php

namespace Tests\E2E\Products;

use Illuminate\Support\Facades\DB;
use Tests\E2E\E2ETestCase;
use Tests\E2E\Fixtures\CatalogSettingsFixtures;

class Tier2ProductsBoundaryTest extends E2ETestCase
{
    /* =========================================================================
     *  FEATURE #15: Products CRUD & Media Boundaries (6 tests)
     * ========================================================================= */

    public function test_feature15_product_create_rejects_missing_required_fields_and_negative_values(): void
    {
        $this->actingAsMaster();
        $typeId = CatalogSettingsFixtures::createProductType();
        $catId = CatalogSettingsFixtures::createProductCategory($typeId);
        $brandId = CatalogSettingsFixtures::createProductBrand();

        $storeEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.products.store', 'new-backend.product.store'],
            [],
            ['/new-backend/products'],
            ['POST']
        );

        $response = $this->call($storeEndpoint['method'], $storeEndpoint['uri'], [
            '_token' => $this->csrfToken(),
            'name' => '',
            'product_type_id' => $typeId,
            'product_category_id' => $catId,
            'product_brand_id' => $brandId,
            'amount_units' => -5,
            'model_name' => '',
            'original_price' => -100,
            'sale_price' => -10,
            'about' => '',
            'description' => '',
            'status' => 1,
        ]);

        $this->assertTrue(
            in_array($response->getStatusCode(), [302, 422], true),
            'Expected validation rejection (302/422), got ' . $response->getStatusCode()
        );
        if ($response->getStatusCode() === 302) {
            $response->assertSessionHasErrors();
        }
        $this->assertSame(0, DB::table('product')->count());
    }

    public function test_feature15_product_create_rejects_oversized_name_over_256_chars(): void
    {
        $this->actingAsProgrammer();
        $typeId = CatalogSettingsFixtures::createProductType();
        $catId = CatalogSettingsFixtures::createProductCategory($typeId);
        $brandId = CatalogSettingsFixtures::createProductBrand();

        $storeEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.products.store', 'new-backend.product.store'],
            [],
            ['/new-backend/products'],
            ['POST']
        );

        $payload = CatalogSettingsFixtures::validProductPayload($typeId, $catId, $brandId, [
            '_token' => $this->csrfToken(),
            'name' => str_repeat('X', 257),
        ]);

        $response = $this->call($storeEndpoint['method'], $storeEndpoint['uri'], $payload);
        $this->assertTrue(in_array($response->getStatusCode(), [302, 422], true));
        if ($response->getStatusCode() === 302) {
            $response->assertSessionHasErrors('name');
        }
        $this->assertSame(0, DB::table('product')->count());
    }

    public function test_feature15_product_status_filter_boundaries_and_nonexistent_id_return_404(): void
    {
        $this->actingAsMaster();
        CatalogSettingsFixtures::createProduct(['name' => 'ActiveProd99', 'status' => 1]);
        CatalogSettingsFixtures::createProduct(['name' => 'InactiveProd99', 'status' => 0]);

        $allRes = $this->get('/new-backend/products?status=2');
        $allRes->assertStatus(200);
        $allRes->assertSee('ActiveProd99');
        $allRes->assertSee('InactiveProd99');

        $inactiveRes = $this->get('/new-backend/products?status=0');
        $inactiveRes->assertStatus(200);
        $inactiveRes->assertSee('InactiveProd99');
        $inactiveRes->assertDontSee('ActiveProd99');

        $this->get('/new-backend/products/999999')->assertStatus(404);
        $this->get('/new-backend/products/999999/edit')->assertStatus(404);

        $updateEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.products.update'],
            [999999],
            ['/new-backend/products/999999'],
            ['PUT', 'PATCH', 'POST']
        );
        $this->call($updateEndpoint['method'], $updateEndpoint['uri'], [
            '_token' => $this->csrfToken(),
            'name' => 'Ghost',
        ])->assertStatus(404);
    }

    public function test_feature15_unauthenticated_and_customer_role_1_blocked_from_product_routes(): void
    {
        $productId = CatalogSettingsFixtures::createProduct(['name' => 'ProtectedProduct']);

        $this->get('/new-backend/products')->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->post('/new-backend/products', ['name' => 'UnauthProd'])->assertStatus(302)->assertRedirect('/new-backend-login');

        $this->actingAsCustomer();
        $this->get('/new-backend/products')->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->getJson('/new-backend/products')->assertStatus(403);
        $this->postJson('/new-backend/products', ['name' => 'CustProd'])->assertStatus(403);
        $this->deleteJson('/new-backend/products/' . $productId)->assertStatus(403);

        $this->assertDatabaseHas('product', ['id' => $productId, 'name' => 'ProtectedProduct']);
        $this->assertSame(1, DB::table('product')->count());
    }

    public function test_feature15_product_mutations_reject_missing_or_invalid_csrf_with_419(): void
    {
        $this->actingAsMaster();
        $typeId = CatalogSettingsFixtures::createProductType();
        $catId = CatalogSettingsFixtures::createProductCategory($typeId);
        $brandId = CatalogSettingsFixtures::createProductBrand();
        $productId = CatalogSettingsFixtures::createProduct([
            'product_type_id' => $typeId,
            'product_category_id' => $catId,
            'product_brand_id' => $brandId,
            'name' => 'CsrfOriginalProduct',
        ]);

        $this->withCsrfProtection();

        $storeEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.products.store'],
            [],
            ['/new-backend/products'],
            ['POST']
        );
        $this->call(
            $storeEndpoint['method'],
            $storeEndpoint['uri'],
            CatalogSettingsFixtures::validProductPayload($typeId, $catId, $brandId)
        )->assertStatus(419);

        $updateEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.products.update'],
            [$productId],
            ['/new-backend/products/' . $productId],
            ['PUT', 'PATCH', 'POST']
        );
        $this->call($updateEndpoint['method'], $updateEndpoint['uri'], [
            '_token' => 'tampered-csrf-token',
            'name' => 'HijackedProduct',
        ])->assertStatus(419);

        $deleteEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.products.destroy'],
            [$productId],
            ['/new-backend/products/' . $productId],
            ['DELETE', 'POST']
        );
        $this->call($deleteEndpoint['method'], $deleteEndpoint['uri'], [])->assertStatus(419);

        $this->assertDatabaseHas('product', ['id' => $productId, 'name' => 'CsrfOriginalProduct']);
        $this->assertSame(1, DB::table('product')->count());
    }

    public function test_feature15_wrong_http_methods_rejected_and_delete_preserves_other_product_media(): void
    {
        $this->actingAsProgrammer();
        $productA = CatalogSettingsFixtures::createProduct(['name' => 'DeleteTargetA']);
        $productB = CatalogSettingsFixtures::createProduct(['name' => 'KeepTargetB']);

        $mediaA = CatalogSettingsFixtures::createProductMediaOnDisk($productA, 1);
        $mediaB = CatalogSettingsFixtures::createProductMediaOnDisk($productB, 1);
        $this->registerUploadedPath($mediaA['path']);
        $this->registerUploadedPath($mediaB['path']);

        $uploadUri = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.products.media.upload'],
            '/new-backend/products/' . $productA . '/media',
            [$productA]
        );
        $this->assertTrue(CatalogSettingsFixtures::routeExistsForUri($uploadUri, 'POST'));
        $getUpload = $this->get($uploadUri);
        $this->assertTrue(in_array($getUpload->getStatusCode(), [404, 405], true));

        $deleteEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.products.destroy'],
            [$productA],
            ['/new-backend/products/' . $productA],
            ['DELETE', 'POST']
        );
        $res = $this->call($deleteEndpoint['method'], $deleteEndpoint['uri'], ['_token' => $this->csrfToken()]);
        $this->assertTrue(in_array($res->getStatusCode(), [200, 302], true));

        $this->assertFileNotExists($mediaA['path']);
        $this->assertFileExists($mediaB['path']);
        $this->assertDatabaseHas('product_picture', ['id' => $mediaB['id']]);
    }

    /* =========================================================================
     *  FEATURE #16: Machines (solution) CRUD & Media Boundaries (5 tests)
     * ========================================================================= */

    public function test_feature16_machine_validation_rejects_empty_fields_negative_price_and_oversized_name(): void
    {
        $this->actingAsMaster();
        $storeEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.machines.store'],
            [],
            ['/new-backend/machines'],
            ['POST']
        );

        $emptyRes = $this->call($storeEndpoint['method'], $storeEndpoint['uri'], [
            '_token' => $this->csrfToken(),
            'name' => '',
            'price' => -10,
            'about' => '',
            'description' => '',
            'status' => 'invalid',
        ]);
        $this->assertTrue(in_array($emptyRes->getStatusCode(), [302, 422], true));
        if ($emptyRes->getStatusCode() === 302) {
            $emptyRes->assertSessionHasErrors();
        }

        $longRes = $this->call(
            $storeEndpoint['method'],
            $storeEndpoint['uri'],
            CatalogSettingsFixtures::validSolutionPayload([
                '_token' => $this->csrfToken(),
                'name' => str_repeat('M', 257),
            ])
        );
        $this->assertTrue(in_array($longRes->getStatusCode(), [302, 422], true));
        if ($longRes->getStatusCode() === 302) {
            $longRes->assertSessionHasErrors('name');
        }

        $this->assertSame(0, DB::table('solution')->count());
    }

    public function test_feature16_nonexistent_machine_id_returns_404_on_show_edit_update_delete(): void
    {
        $this->actingAsProgrammer();

        $this->get('/new-backend/machines/999999')->assertStatus(404);
        $this->get('/new-backend/machines/999999/edit')->assertStatus(404);

        $updateEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.machines.update'],
            [999999],
            ['/new-backend/machines/999999'],
            ['PUT', 'PATCH', 'POST']
        );
        $this->call($updateEndpoint['method'], $updateEndpoint['uri'], [
            '_token' => $this->csrfToken(),
            'name' => 'MissingMachine',
        ])->assertStatus(404);

        $deleteEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.machines.destroy'],
            [999999],
            ['/new-backend/machines/999999'],
            ['DELETE', 'POST']
        );
        $this->call($deleteEndpoint['method'], $deleteEndpoint['uri'], [
            '_token' => $this->csrfToken(),
        ])->assertStatus(404);
    }

    public function test_feature16_unauthenticated_and_customer_role_1_blocked_from_machine_routes(): void
    {
        $solutionId = CatalogSettingsFixtures::createSolution(['name' => 'ProtectedMachine']);

        $this->get('/new-backend/machines')->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->post('/new-backend/machines', ['name' => 'UnauthMachine'])->assertStatus(302)->assertRedirect('/new-backend-login');

        $this->actingAsCustomer();
        $this->getJson('/new-backend/machines')->assertStatus(403);
        $this->postJson('/new-backend/machines', ['name' => 'CustMachine'])->assertStatus(403);
        $this->deleteJson('/new-backend/machines/' . $solutionId)->assertStatus(403);

        $this->assertDatabaseHas('solution', ['id' => $solutionId, 'name' => 'ProtectedMachine']);
    }

    public function test_feature16_machine_mutations_reject_missing_or_invalid_csrf_with_419(): void
    {
        $this->actingAsMaster();
        $solutionId = CatalogSettingsFixtures::createSolution(['name' => 'CsrfMachine']);

        $this->withCsrfProtection();

        $storeEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.machines.store'],
            [],
            ['/new-backend/machines'],
            ['POST']
        );
        $this->call(
            $storeEndpoint['method'],
            $storeEndpoint['uri'],
            CatalogSettingsFixtures::validSolutionPayload()
        )->assertStatus(419);

        $updateEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.machines.update'],
            [$solutionId],
            ['/new-backend/machines/' . $solutionId],
            ['PUT', 'PATCH', 'POST']
        );
        $this->call($updateEndpoint['method'], $updateEndpoint['uri'], [
            '_token' => 'bad-csrf',
            'name' => 'TamperedMachine',
        ])->assertStatus(419);

        $deleteEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.machines.destroy'],
            [$solutionId],
            ['/new-backend/machines/' . $solutionId],
            ['DELETE', 'POST']
        );
        $this->call($deleteEndpoint['method'], $deleteEndpoint['uri'], [])->assertStatus(419);

        $this->assertDatabaseHas('solution', ['id' => $solutionId, 'name' => 'CsrfMachine']);
    }

    public function test_feature16_machine_delete_cascade_unlinks_multiple_images_without_affecting_other_machines(): void
    {
        $this->actingAsProgrammer();
        $machineA = CatalogSettingsFixtures::createSolution(['name' => 'MachineDeleteA']);
        $machineB = CatalogSettingsFixtures::createSolution(['name' => 'MachineKeepB']);

        $aImg1 = CatalogSettingsFixtures::createSolutionMediaOnDisk($machineA);
        $aImg2 = CatalogSettingsFixtures::createSolutionMediaOnDisk($machineA);
        $bImg = CatalogSettingsFixtures::createSolutionMediaOnDisk($machineB);

        $this->registerUploadedPath($aImg1['path']);
        $this->registerUploadedPath($aImg2['path']);
        $this->registerUploadedPath($bImg['path']);

        $deleteEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.machines.destroy'],
            [$machineA],
            ['/new-backend/machines/' . $machineA],
            ['DELETE', 'POST']
        );
        $res = $this->call($deleteEndpoint['method'], $deleteEndpoint['uri'], ['_token' => $this->csrfToken()]);
        $this->assertTrue(in_array($res->getStatusCode(), [200, 302], true));

        $this->assertDatabaseMissing('solution', ['id' => $machineA]);
        $this->assertSame(0, DB::table('solution_picture')->where('solution_id', $machineA)->count());
        $this->assertFileNotExists($aImg1['path']);
        $this->assertFileNotExists($aImg2['path']);

        $this->assertDatabaseHas('solution', ['id' => $machineB]);
        $this->assertDatabaseHas('solution_picture', ['id' => $bImg['id']]);
        $this->assertFileExists($bImg['path']);
    }

    /* =========================================================================
     *  FEATURE #17: Catalog Taxonomies Boundaries (5 tests)
     * ========================================================================= */

    public function test_feature17_referential_guard_blocks_deleting_product_type_in_use(): void
    {
        $this->actingAsMaster();
        $typeId = CatalogSettingsFixtures::createProductType(['name' => 'ReferencedType']);
        $catId = CatalogSettingsFixtures::createProductCategory($typeId);
        $brandId = CatalogSettingsFixtures::createProductBrand();
        CatalogSettingsFixtures::createProduct([
            'product_type_id' => $typeId,
            'product_category_id' => $catId,
            'product_brand_id' => $brandId,
        ]);

        $deleteEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.types.destroy'],
            [$typeId],
            ['/new-backend/types/' . $typeId],
            ['DELETE', 'POST']
        );
        $this->assertTrue(
            CatalogSettingsFixtures::routeExistsForUri($deleteEndpoint['uri'], $deleteEndpoint['method']),
            'Expected taxonomy delete route to exist before verifying referential guard.'
        );

        $res = $this->call($deleteEndpoint['method'], $deleteEndpoint['uri'], ['_token' => $this->csrfToken()]);
        $this->assertTrue(in_array($res->getStatusCode(), [302, 409, 422], true));
        $this->assertDatabaseHas('product_type', ['id' => $typeId, 'name' => 'ReferencedType']);
    }

    public function test_feature17_referential_guard_blocks_deleting_category_and_brand_in_use(): void
    {
        $this->actingAsProgrammer();
        $typeId = CatalogSettingsFixtures::createProductType();
        $catId = CatalogSettingsFixtures::createProductCategory($typeId, ['name' => 'ReferencedCat']);
        $brandId = CatalogSettingsFixtures::createProductBrand(['name' => 'ReferencedBrand']);
        CatalogSettingsFixtures::createProduct([
            'product_type_id' => $typeId,
            'product_category_id' => $catId,
            'product_brand_id' => $brandId,
        ]);

        $catDelete = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.categories.destroy'],
            [$catId],
            ['/new-backend/categories/' . $catId],
            ['DELETE', 'POST']
        );
        $this->assertTrue(CatalogSettingsFixtures::routeExistsForUri($catDelete['uri'], $catDelete['method']));
        $resCat = $this->call($catDelete['method'], $catDelete['uri'], ['_token' => $this->csrfToken()]);
        $this->assertTrue(in_array($resCat->getStatusCode(), [302, 409, 422], true));
        $this->assertDatabaseHas('product_category', ['id' => $catId]);

        $brandDelete = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.brands.destroy'],
            [$brandId],
            ['/new-backend/brands/' . $brandId],
            ['DELETE', 'POST']
        );
        $this->assertTrue(CatalogSettingsFixtures::routeExistsForUri($brandDelete['uri'], $brandDelete['method']));
        $resBrand = $this->call($brandDelete['method'], $brandDelete['uri'], ['_token' => $this->csrfToken()]);
        $this->assertTrue(in_array($resBrand->getStatusCode(), [302, 409, 422], true));
        $this->assertDatabaseHas('product_brand', ['id' => $brandId]);
    }

    public function test_feature17_taxonomy_validation_rejects_empty_and_over_64_char_names_and_invalid_type_id(): void
    {
        $this->actingAsMaster();

        $typeStore = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.types.store'],
            [],
            ['/new-backend/types'],
            ['POST']
        );
        $resEmptyType = $this->call($typeStore['method'], $typeStore['uri'], [
            '_token' => $this->csrfToken(),
            'name' => '',
        ]);
        $this->assertTrue(in_array($resEmptyType->getStatusCode(), [302, 422], true));
        if ($resEmptyType->getStatusCode() === 302) {
            $resEmptyType->assertSessionHasErrors('name');
        }

        $resLongBrand = $this->call(
            'POST',
            CatalogSettingsFixtures::resolveUrl(['new-backend.brands.store'], '/new-backend/brands'),
            [
                '_token' => $this->csrfToken(),
                'name' => str_repeat('B', 65),
            ]
        );
        $this->assertTrue(in_array($resLongBrand->getStatusCode(), [302, 422], true));
        if ($resLongBrand->getStatusCode() === 302) {
            $resLongBrand->assertSessionHasErrors('name');
        }

        $resBadCat = $this->call(
            'POST',
            CatalogSettingsFixtures::resolveUrl(['new-backend.categories.store'], '/new-backend/categories'),
            [
                '_token' => $this->csrfToken(),
                'product_type_id' => 999999,
                'name' => 'OrphanCategory',
            ]
        );
        $this->assertTrue(in_array($resBadCat->getStatusCode(), [302, 422], true));
        if ($resBadCat->getStatusCode() === 302) {
            $resBadCat->assertSessionHasErrors();
        }

        $this->assertSame(0, DB::table('product_type')->count());
        $this->assertSame(0, DB::table('product_brand')->count());
        $this->assertSame(0, DB::table('product_category')->count());
    }

    public function test_feature17_ajax_categories_by_type_returns_empty_json_for_nonexistent_type(): void
    {
        $this->actingAsMaster();

        $ajaxEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.categories.by_type', 'new-backend.categories.by-type'],
            [],
            ['/new-backend/categories/by-type'],
            ['GET', 'POST']
        );

        $res = $ajaxEndpoint['method'] === 'GET'
            ? $this->getJson($ajaxEndpoint['uri'] . '?product_type_id=999999&id=999999')
            : $this->postJson($ajaxEndpoint['uri'], [
                '_token' => $this->csrfToken(),
                'product_type_id' => 999999,
                'id' => 999999,
            ]);

        $res->assertStatus(200);
        $decoded = $res->json();
        $this->assertIsArray($decoded);
        $this->assertTrue($decoded['ok']);
        $this->assertCount(0, $decoded['categories']);
    }

    public function test_feature17_unauthenticated_customer_and_missing_csrf_blocked_on_taxonomy_mutations(): void
    {
        $this->post('/new-backend/types', ['name' => 'UnauthType'])->assertStatus(302)->assertRedirect('/new-backend-login');

        $this->actingAsCustomer();
        $this->postJson('/new-backend/types', ['name' => 'CustType'])->assertStatus(403);
        $this->postJson('/new-backend/categories', ['product_type_id' => 1, 'name' => 'CustCat'])->assertStatus(403);
        $this->postJson('/new-backend/brands', ['name' => 'CustBrand'])->assertStatus(403);

        $this->actingAsMaster();
        $this->withCsrfProtection();
        $this->post('/new-backend/types', ['name' => 'NoCsrfType'])->assertStatus(419);
        $this->post('/new-backend/brands', ['_token' => 'bad', 'name' => 'BadCsrfBrand'])->assertStatus(419);

        $this->assertSame(0, DB::table('product_type')->count());
        $this->assertSame(0, DB::table('product_category')->count());
        $this->assertSame(0, DB::table('product_brand')->count());
    }

    /* =========================================================================
     *  FEATURE #18: Upload Hardening Boundaries (6 tests)
     * ========================================================================= */

    public function test_feature18_rejects_php_shell_disguised_as_jpg_on_product_and_machine_uploads(): void
    {
        $this->actingAsMaster();
        $productId = CatalogSettingsFixtures::createProduct();
        $solutionId = CatalogSettingsFixtures::createSolution();

        $prodUpload = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.products.media.upload'],
            '/new-backend/products/' . $productId . '/media',
            [$productId]
        );
        $machUpload = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.machines.images.store'],
            '/new-backend/machines/' . $solutionId . '/images',
            [$solutionId]
        );

        $resProd = $this->post($prodUpload, [
            '_token' => $this->csrfToken(),
            'media_type' => 'product_image',
            'file' => CatalogSettingsFixtures::fakePhpDisguisedAsJpg(),
        ]);
        $this->assertTrue(in_array($resProd->getStatusCode(), [302, 422], true));
        if ($resProd->getStatusCode() === 302) {
            $resProd->assertSessionHasErrors();
        }

        $resMach = $this->post($machUpload, [
            '_token' => $this->csrfToken(),
            'file' => CatalogSettingsFixtures::fakePhpDisguisedAsJpg(),
        ]);
        $this->assertTrue(in_array($resMach->getStatusCode(), [302, 422], true));
        if ($resMach->getStatusCode() === 302) {
            $resMach->assertSessionHasErrors();
        }

        $this->assertSame(0, DB::table('product_picture')->where('product_id', $productId)->count());
        $this->assertSame(0, DB::table('solution_picture')->where('solution_id', $solutionId)->count());
        $this->assertFalse(is_dir(public_path('backend/img/products/product_' . $productId)));
        $this->assertFalse(is_dir(public_path('backend/img/solutions/solution_' . $solutionId)));
    }

    public function test_feature18_rejects_svg_and_html_xss_uploads_on_product_and_machine_endpoints(): void
    {
        $this->actingAsProgrammer();
        $productId = CatalogSettingsFixtures::createProduct();
        $solutionId = CatalogSettingsFixtures::createSolution();

        $prodUpload = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.products.media.upload'],
            '/new-backend/products/' . $productId . '/media',
            [$productId]
        );
        $machUpload = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.machines.images.store'],
            '/new-backend/machines/' . $solutionId . '/images',
            [$solutionId]
        );

        $resSvg = $this->post($prodUpload, [
            '_token' => $this->csrfToken(),
            'media_type' => 'product_image',
            'file' => CatalogSettingsFixtures::fakeSvg(),
        ]);
        $this->assertTrue(in_array($resSvg->getStatusCode(), [302, 422], true));
        if ($resSvg->getStatusCode() === 302) {
            $resSvg->assertSessionHasErrors();
        }

        $resHtml = $this->post($machUpload, [
            '_token' => $this->csrfToken(),
            'file' => CatalogSettingsFixtures::fakeHtml(),
        ]);
        $this->assertTrue(in_array($resHtml->getStatusCode(), [302, 422], true));
        if ($resHtml->getStatusCode() === 302) {
            $resHtml->assertSessionHasErrors();
        }

        $this->assertSame(0, DB::table('product_picture')->count());
        $this->assertSame(0, DB::table('solution_picture')->count());
    }

    public function test_feature18_rejects_double_extension_and_polyglot_payload_past_byte_512(): void
    {
        $this->actingAsMaster();
        $productId = CatalogSettingsFixtures::createProduct();

        $prodUpload = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.products.media.upload'],
            '/new-backend/products/' . $productId . '/media',
            [$productId]
        );

        $resDoubleExt = $this->post($prodUpload, [
            '_token' => $this->csrfToken(),
            'media_type' => 'product_image',
            'file' => CatalogSettingsFixtures::fakeDoubleExtJpg('shell.php.jpg'),
        ]);
        $this->assertTrue(in_array($resDoubleExt->getStatusCode(), [302, 422], true));
        if ($resDoubleExt->getStatusCode() === 302) {
            $resDoubleExt->assertSessionHasErrors();
        }

        $resPolyglot = $this->post($prodUpload, [
            '_token' => $this->csrfToken(),
            'media_type' => 'product_image',
            'file' => CatalogSettingsFixtures::fakePolyglotPng('polyglot.png'),
        ]);
        $this->assertTrue(in_array($resPolyglot->getStatusCode(), [302, 422], true));
        if ($resPolyglot->getStatusCode() === 302) {
            $resPolyglot->assertSessionHasErrors();
        }

        $this->assertSame(0, DB::table('product_picture')->count());
    }

    public function test_feature18_rejects_oversized_file_over_5120kb_and_zero_byte_file(): void
    {
        $this->actingAsMaster();
        $productId = CatalogSettingsFixtures::createProduct();

        $prodUpload = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.products.media.upload'],
            '/new-backend/products/' . $productId . '/media',
            [$productId]
        );

        $resHuge = $this->post($prodUpload, [
            '_token' => $this->csrfToken(),
            'media_type' => 'product_image',
            'file' => CatalogSettingsFixtures::fakeOversizedJpg('huge.jpg', 5200),
        ]);
        $this->assertTrue(in_array($resHuge->getStatusCode(), [302, 422], true));
        if ($resHuge->getStatusCode() === 302) {
            $resHuge->assertSessionHasErrors();
        }

        $resZero = $this->post($prodUpload, [
            '_token' => $this->csrfToken(),
            'media_type' => 'product_image',
            'file' => \Illuminate\Http\UploadedFile::fake()->createWithContent('empty.png', ''),
        ]);
        $this->assertTrue(in_array($resZero->getStatusCode(), [302, 422], true));
        if ($resZero->getStatusCode() === 302) {
            $resZero->assertSessionHasErrors();
        }

        $this->assertSame(0, DB::table('product_picture')->count());
    }

    public function test_feature18_rejects_corrupted_non_pdf_spec_and_rejects_pdf_on_machine_image_endpoint(): void
    {
        $this->actingAsProgrammer();
        $productId = CatalogSettingsFixtures::createProduct();
        $solutionId = CatalogSettingsFixtures::createSolution();

        $prodUpload = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.products.media.upload'],
            '/new-backend/products/' . $productId . '/media',
            [$productId]
        );
        $machUpload = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.machines.images.store'],
            '/new-backend/machines/' . $solutionId . '/images',
            [$solutionId]
        );

        $resBadPdf = $this->post($prodUpload, [
            '_token' => $this->csrfToken(),
            'media_type' => 'product_spec',
            'file' => CatalogSettingsFixtures::fakeCorruptedPdf(),
        ]);
        $this->assertTrue(in_array($resBadPdf->getStatusCode(), [302, 422], true));
        if ($resBadPdf->getStatusCode() === 302) {
            $resBadPdf->assertSessionHasErrors();
        }

        $resPdfOnMachine = $this->post($machUpload, [
            '_token' => $this->csrfToken(),
            'file' => CatalogSettingsFixtures::fakePdf('not_allowed_on_machine.pdf'),
        ]);
        $this->assertTrue(in_array($resPdfOnMachine->getStatusCode(), [302, 422], true));
        if ($resPdfOnMachine->getStatusCode() === 302) {
            $resPdfOnMachine->assertSessionHasErrors();
        }

        $this->assertSame(0, DB::table('product_picture')->count());
        $this->assertSame(0, DB::table('solution_picture')->count());
    }

    public function test_feature18_unauthenticated_and_missing_csrf_upload_attempts_write_zero_files_to_disk(): void
    {
        $productId = CatalogSettingsFixtures::createProduct();
        $prodUpload = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.products.media.upload'],
            '/new-backend/products/' . $productId . '/media',
            [$productId]
        );

        $this->post($prodUpload, [
            'media_type' => 'product_image',
            'file' => CatalogSettingsFixtures::fakePng(),
        ])->assertStatus(302)->assertRedirect('/new-backend-login');

        $this->actingAsMaster();
        $this->withCsrfProtection();
        $this->post($prodUpload, [
            'media_type' => 'product_image',
            'file' => CatalogSettingsFixtures::fakePng(),
        ])->assertStatus(419);

        $this->assertSame(0, DB::table('product_picture')->count());
        $this->assertFalse(is_dir(public_path('backend/img/products/product_' . $productId)));
    }
}
