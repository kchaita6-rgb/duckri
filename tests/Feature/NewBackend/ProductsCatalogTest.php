<?php

namespace Tests\Feature\NewBackend;

use App\Http\Middleware\VerifyCsrfToken;
use App\Models\AuditLog;
use App\Models\InventoryStock;
use App\Models\MachineSchedule;
use App\Models\ProductionQueue;
use App\Models\product;
use App\Models\product_brand;
use App\Models\product_category;
use App\Models\product_picture;
use App\Models\product_type;
use App\Models\relate_order_product;
use App\Models\solution;
use App\Models\solution_picture;
use App\Models\users;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProductsCatalogTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        $productsBase = public_path('backend/img/products');
        if (File::isDirectory($productsBase)) {
            foreach (File::directories($productsBase) as $dir) {
                $base = basename($dir);
                if (preg_match('/^product_(\d+)$/', $base, $matches) && (int) $matches[1] >= 99001) {
                    File::deleteDirectory($dir);
                }
            }
        }

        $solutionsBase = public_path('backend/img/solutions');
        if (File::isDirectory($solutionsBase)) {
            foreach (File::directories($solutionsBase) as $dir) {
                $base = basename($dir);
                if (preg_match('/^solution_(\d+)$/', $base, $matches) && (int) $matches[1] >= 99001) {
                    File::deleteDirectory($dir);
                }
            }
        }

        parent::tearDown();
    }

    protected function createUser(array $overrides = []): users
    {
        $defaults = [
            'name' => '',
            'username' => 'staff_' . uniqid(),
            'email' => 'staff_' . uniqid() . '@duckriders.test',
            'password' => Hash::make('SecretPass123!'),
            'prefix' => 'คุณ',
            'firstname' => 'ทดสอบ',
            'surname' => 'แคตตาล็อก',
            'phone' => '0812345678',
            'level' => 1,
            'user_type' => 4,
            'status' => 1,
            'email_verify' => 1,
        ];

        return users::create(array_merge($defaults, $overrides));
    }

    protected function actingAsStaff(users $user): self
    {
        return $this->withSession([
            'backend_user_id' => $user->id,
            'backend_username' => $user->username,
            'backend_user_type' => (int) $user->user_type,
            'backend_email' => $user->email,
            'backend_logined' => true,
        ]);
    }

    protected function createTaxonomyFixture(): array
    {
        $typeA = product_type::create(['name' => 'Air Pump']);
        $typeB = product_type::create(['name' => 'Diffuser']);
        $catA1 = product_category::create(['product_type_id' => $typeA->id, 'name' => 'Diaphragm']);
        $catA2 = product_category::create(['product_type_id' => $typeA->id, 'name' => 'Rotary']);
        $catB1 = product_category::create(['product_type_id' => $typeB->id, 'name' => 'Disc Diffuser']);
        $brand1 = product_brand::create(['name' => 'FujiMAC']);
        $brand2 = product_brand::create(['name' => 'Duckriders']);

        return [
            'typeA' => $typeA,
            'typeB' => $typeB,
            'catA1' => $catA1,
            'catA2' => $catA2,
            'catB1' => $catB1,
            'brand1' => $brand1,
            'brand2' => $brand2,
        ];
    }

    protected function createSafeProduct(int $id, array $overrides = []): product
    {
        $defaults = [
            'id' => $id,
            'product_type_id' => 1,
            'product_category_id' => 1,
            'product_brand_id' => 1,
            'name' => 'Product ' . $id,
            'amount_units' => 10,
            'model_name' => 'MOD-' . $id,
            'original_price' => 1200,
            'sale_price' => 1000,
            'about' => 'About ' . $id,
            'description' => 'Description ' . $id,
            'status' => 1,
        ];

        $model = new product();
        $model->forceFill(array_merge($defaults, $overrides));
        $model->save();

        return $model;
    }

    protected function createSafeMachine(int $id, array $overrides = []): solution
    {
        $defaults = [
            'id' => $id,
            'name' => 'Machine ' . $id,
            'price' => 55000,
            'about' => 'Machine summary ' . $id,
            'description' => 'Machine detail ' . $id,
            'status' => 1,
        ];

        $model = new solution();
        $model->forceFill(array_merge($defaults, $overrides));
        $model->save();

        return $model;
    }

    protected function makeFakePng(string $filename = 'photo.png'): UploadedFile
    {
        return UploadedFile::fake()->image($filename, 60, 60);
    }

    protected function makeFakeJpg(string $filename = 'photo.jpg'): UploadedFile
    {
        return UploadedFile::fake()->image($filename, 60, 60);
    }

    protected function makeFakePdf(string $filename = 'spec.pdf'): UploadedFile
    {
        $pdfContent = "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\ntrailer\n<< /Root 1 0 R >>\n%%EOF\n";

        return UploadedFile::fake()->createWithContent($filename, $pdfContent);
    }

    public function test_role_access_allows_role_4_and_8_and_denies_guest_and_customer()
    {
        $tax = $this->createTaxonomyFixture();
        $prod = $this->createSafeProduct(99001, [
            'product_type_id' => $tax['typeA']->id,
            'product_category_id' => $tax['catA1']->id,
            'product_brand_id' => $tax['brand1']->id,
        ]);
        $machine = $this->createSafeMachine(99001);

        $urls = [
            '/new-backend/products',
            '/new-backend/products/create',
            '/new-backend/products/' . $prod->id,
            '/new-backend/products/' . $prod->id . '/edit',
            '/new-backend/machines',
            '/new-backend/machines/create',
            '/new-backend/machines/' . $machine->id,
            '/new-backend/machines/' . $machine->id . '/edit',
            '/new-backend/products/taxonomies',
            '/new-backend/categories/by-type?product_type_id=' . $tax['typeA']->id,
        ];

        // Guest denied
        $this->get('/new-backend/products')->assertRedirect('/new-backend-login');
        $this->getJson('/new-backend/products')->assertStatus(401);

        // Customer (user_type = 1) denied
        $customer = $this->createUser(['user_type' => 1]);
        $this->actingAsStaff($customer)->get('/new-backend/products')->assertRedirect('/new-backend-login');
        $this->actingAsStaff($customer)->getJson('/new-backend/machines')->assertStatus(403);
        $this->actingAsStaff($customer)->getJson('/new-backend/products/taxonomies')->assertStatus(403);

        // Role 4 & Role 8 allowed
        $role4 = $this->createUser(['user_type' => 4]);
        $role8 = $this->createUser(['user_type' => 8]);

        foreach ([$role4, $role8] as $staff) {
            foreach ($urls as $url) {
                $this->actingAsStaff($staff)->get($url)->assertStatus(200);
            }
        }
    }

    public function test_products_crud_validation_xss_escaping_and_audit_logs()
    {
        $staff = $this->createUser(['user_type' => 4]);
        $tax = $this->createTaxonomyFixture();

        // Seed base ID 99000 so auto-increment stays >= 99001
        $this->createSafeProduct(99000, [
            'product_type_id' => $tax['typeA']->id,
            'product_category_id' => $tax['catA1']->id,
            'product_brand_id' => $tax['brand1']->id,
        ]);

        // Mismatched category vs type must fail validation
        $this->actingAsStaff($staff)
            ->from('/new-backend/products/create')
            ->post('/new-backend/products', [
                'name' => 'Invalid Category Match',
                'product_type_id' => $tax['typeA']->id,
                'product_category_id' => $tax['catB1']->id,
                'product_brand_id' => $tax['brand1']->id,
                'amount_units' => 5,
                'original_price' => 100,
                'sale_price' => 90,
                'status' => 1,
            ])
            ->assertSessionHasErrors('product_category_id');

        // Store with nullable model_name/about/description coerced safely
        $res = $this->actingAsStaff($staff)->post('/new-backend/products', [
            'name' => 'FujiMAC 40R2',
            'product_type_id' => $tax['typeA']->id,
            'product_category_id' => $tax['catA1']->id,
            'product_brand_id' => $tax['brand1']->id,
            'amount_units' => 12,
            'model_name' => null,
            'original_price' => 4500,
            'sale_price' => 3900,
            'about' => null,
            'description' => '<script>alert("xss")</script>' . "\nLine 2",
            'status' => 1,
        ]);

        $created = product::where('name', 'FujiMAC 40R2')->first();
        $this->assertNotNull($created);
        $this->assertSame('', $created->model_name);
        $this->assertSame('', $created->about);
        $res->assertRedirect('/new-backend/products/' . $created->id . '/edit');

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'product_created',
            'target_type' => 'product',
            'target_id' => (string) $created->id,
        ]);

        // Show view renders safely with 0 images/specs and escapes HTML/XSS in description
        $showRes = $this->actingAsStaff($staff)->get('/new-backend/products/' . $created->id);
        $showRes->assertStatus(200);
        $showRes->assertDontSee('<script>alert("xss")</script>', false);
        $showRes->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false);

        // Update product
        $this->actingAsStaff($staff)
            ->put('/new-backend/products/' . $created->id, [
                'name' => 'FujiMAC 40R2 Pro',
                'product_type_id' => $tax['typeA']->id,
                'product_category_id' => $tax['catA2']->id,
                'product_brand_id' => $tax['brand2']->id,
                'amount_units' => 25,
                'model_name' => 'FM-40R2P',
                'original_price' => 5000,
                'sale_price' => 4200,
                'about' => 'Quiet blower',
                'description' => 'Updated spec details',
                'status' => 0,
            ])
            ->assertRedirect('/new-backend/products/' . $created->id . '/edit');

        $created->refresh();
        $this->assertSame('FujiMAC 40R2 Pro', $created->name);
        $this->assertSame(0, (int) $created->status);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'product_updated',
            'target_type' => 'product',
            'target_id' => (string) $created->id,
        ]);
    }

    public function test_products_server_pagination_and_filters_work()
    {
        $staff = $this->createUser(['user_type' => 4]);
        $tax = $this->createTaxonomyFixture();

        for ($i = 1; $i <= 17; $i++) {
            $this->createSafeProduct(99000 + $i, [
                'product_type_id' => $tax['typeA']->id,
                'product_category_id' => $tax['catA1']->id,
                'product_brand_id' => $tax['brand1']->id,
                'name' => 'Blower Unit ' . $i,
                'status' => 1,
            ]);
        }

        $targetHidden = $this->createSafeProduct(99018, [
            'product_type_id' => $tax['typeB']->id,
            'product_category_id' => $tax['catB1']->id,
            'product_brand_id' => $tax['brand2']->id,
            'name' => 'Special Disc Diffuser',
            'model_name' => 'DISC-X9',
            'status' => 0,
        ]);

        // Page 1 has 15 items; Page 2 has 3 items
        $page1 = $this->actingAsStaff($staff)->get('/new-backend/products');
        $page1->assertStatus(200);
        $this->assertSame(15, $page1->viewData('products')->count());
        $this->assertSame(18, $page1->viewData('products')->total());

        $page2 = $this->actingAsStaff($staff)->get('/new-backend/products?page=2');
        $page2->assertStatus(200);
        $this->assertSame(3, $page2->viewData('products')->count());

        // Filter by keyword + type + status=0
        $filtered = $this->actingAsStaff($staff)->get(
            '/new-backend/products?q=DISC-X9&product_type_id=' . $tax['typeB']->id . '&status=0'
        );
        $filtered->assertStatus(200);
        $this->assertSame(1, $filtered->viewData('products')->total());
        $this->assertSame($targetHidden->id, $filtered->viewData('products')->first()->id);

        // Filter by status=1 excludes hidden item
        $activeOnly = $this->actingAsStaff($staff)->get('/new-backend/products?status=1');
        $activeOnly->assertStatus(200);
        $this->assertSame(17, $activeOnly->viewData('products')->total());
    }

    public function test_product_media_upload_delete_idor_and_destroy_guard_and_cleanup()
    {
        $staff = $this->createUser(['user_type' => 4]);
        $tax = $this->createTaxonomyFixture();

        $prod1 = $this->createSafeProduct(99021, [
            'product_type_id' => $tax['typeA']->id,
            'product_category_id' => $tax['catA1']->id,
            'product_brand_id' => $tax['brand1']->id,
        ]);
        $prod2 = $this->createSafeProduct(99022, [
            'product_type_id' => $tax['typeA']->id,
            'product_category_id' => $tax['catA1']->id,
            'product_brand_id' => $tax['brand1']->id,
        ]);

        // Upload valid product image (type=1)
        $imgRes = $this->actingAsStaff($staff)->postJson('/new-backend/products/' . $prod1->id . '/media', [
            'media_type' => 'product_image',
            'file' => $this->makeFakeJpg('pump.jpg'),
        ])->assertStatus(201)->assertJson(['ok' => true]);

        $imgName = $imgRes->json('picture.name');
        $imgId = $imgRes->json('picture.id');
        $this->assertRegExp('/^[0-9a-f\-]{36}\.jpg$/', $imgName);
        $imgPath = public_path('backend/img/products/product_' . $prod1->id . '/product_image_' . $prod1->id . '/' . $imgName);
        $this->assertFileExists($imgPath);

        // Upload valid PDF product spec (type=2)
        $specRes = $this->actingAsStaff($staff)->postJson('/new-backend/products/' . $prod1->id . '/media', [
            'media_type' => 'product_spec',
            'file' => $this->makeFakePdf('datasheet.pdf'),
        ])->assertStatus(201)->assertJson(['ok' => true]);

        $specName = $specRes->json('picture.name');
        $specId = $specRes->json('picture.id');
        $this->assertRegExp('/^[0-9a-f\-]{36}\.pdf$/', $specName);
        $specPath = public_path('backend/img/products/product_' . $prod1->id . '/product_spec_' . $prod1->id . '/' . $specName);
        $this->assertFileExists($specPath);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'product_media_uploaded',
            'target_type' => 'product_picture',
            'target_id' => (string) $specId,
        ]);

        // Show page renders PDF spec link safely
        $this->actingAsStaff($staff)
            ->get('/new-backend/products/' . $prod1->id)
            ->assertStatus(200)
            ->assertSee($specName);

        // IDOR attempt: delete prod1's picture via prod2 endpoint must return 404 and keep file
        $this->actingAsStaff($staff)
            ->deleteJson('/new-backend/products/' . $prod2->id . '/media/' . $imgId)
            ->assertStatus(404);
        $this->assertFileExists($imgPath);

        // Delete prod1 image legitimately -> unlinks disk file & deletes DB row
        $this->actingAsStaff($staff)
            ->deleteJson('/new-backend/products/' . $prod1->id . '/media/' . $imgId)
            ->assertStatus(200)
            ->assertJson(['ok' => true]);
        $this->assertDatabaseMissing('product_picture', ['id' => $imgId]);
        $this->assertFileNotExists($imgPath);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'product_media_deleted',
            'target_type' => 'product_picture',
            'target_id' => (string) $imgId,
        ]);

        // Reference guard: block destroy when relate_order_product exists
        relate_order_product::create([
            'purchase_order_id' => 500,
            'product_id' => $prod1->id,
            'amount' => 1,
            'price' => 1000,
        ]);
        $this->actingAsStaff($staff)
            ->deleteJson('/new-backend/products/' . $prod1->id)
            ->assertStatus(422)
            ->assertJson(['ok' => false]);
        $this->assertDatabaseHas('product', ['id' => $prod1->id]);

        // Remove order reference, attach InventoryStock & ProductionQueue, then destroy succeeds and cleans spec file
        relate_order_product::where('product_id', $prod1->id)->delete();
        $stock = InventoryStock::create([
            'product_id' => $prod1->id,
            'sku' => 'SKU-99021',
            'item_name' => $prod1->name,
            'current_qty' => 5,
            'min_qty' => 2,
            'unit' => 'ชิ้น',
            'location' => 'A1',
        ]);
        $queue = ProductionQueue::create([
            'queue_code' => 'PQ-99021',
            'product_id' => $prod1->id,
            'title' => 'Build 99021',
            'qty' => 5,
            'completed_qty' => 0,
            'status' => 'queued',
            'priority' => 'normal',
        ]);

        $this->actingAsStaff($staff)
            ->deleteJson('/new-backend/products/' . $prod1->id)
            ->assertStatus(200)
            ->assertJson(['ok' => true]);

        $this->assertDatabaseMissing('product', ['id' => $prod1->id]);
        $this->assertDatabaseMissing('product_picture', ['id' => $specId]);
        $this->assertFileNotExists($specPath);
        $this->assertNull($stock->fresh()->product_id);
        $this->assertNull($queue->fresh()->product_id);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'product_deleted',
            'target_type' => 'product',
            'target_id' => (string) $prod1->id,
        ]);
    }

    public function test_machines_crud_pagination_media_idor_and_cascade_delete()
    {
        $staff = $this->createUser(['user_type' => 4]);

        // Seed 16 machines starting at 99030
        for ($i = 0; $i < 16; $i++) {
            $this->createSafeMachine(99030 + $i, [
                'name' => 'Aeration Machine ' . $i,
                'status' => ($i === 15) ? 0 : 1,
            ]);
        }

        $page1 = $this->actingAsStaff($staff)->get('/new-backend/machines');
        $page1->assertStatus(200);
        $this->assertSame(15, $page1->viewData('machines')->count());
        $this->assertSame(16, $page1->viewData('machines')->total());

        $filtered = $this->actingAsStaff($staff)->get('/new-backend/machines?q=Machine+15&status=0');
        $filtered->assertStatus(200);
        $this->assertSame(1, $filtered->viewData('machines')->total());

        // Store new machine (auto-increment after 99045 -> 99046)
        $storeRes = $this->actingAsStaff($staff)->post('/new-backend/machines', [
            'name' => 'CNC Waterjet System',
            'price' => 250000,
            'about' => null,
            'description' => '<script>alert(2)</script>Industrial cutter',
            'status' => 1,
        ]);
        $machine = solution::where('name', 'CNC Waterjet System')->first();
        $this->assertNotNull($machine);
        $this->assertGreaterThanOrEqual(99046, (int) $machine->id);
        $storeRes->assertRedirect('/new-backend/machines/' . $machine->id . '/edit');

        // Show escapes XSS and handles 0 images
        $this->actingAsStaff($staff)
            ->get('/new-backend/machines/' . $machine->id)
            ->assertStatus(200)
            ->assertDontSee('<script>alert(2)</script>', false)
            ->assertSee('&lt;script&gt;alert(2)&lt;/script&gt;', false);

        // Update allows editing name
        $this->actingAsStaff($staff)
            ->put('/new-backend/machines/' . $machine->id, [
                'name' => 'CNC Waterjet V2',
                'price' => 275000,
                'about' => 'Updated about',
                'description' => 'Updated description',
                'status' => 1,
            ])
            ->assertRedirect('/new-backend/machines/' . $machine->id . '/edit');
        $this->assertSame('CNC Waterjet V2', $machine->fresh()->name);

        // Upload machine image
        $uploadRes = $this->actingAsStaff($staff)->postJson('/new-backend/machines/' . $machine->id . '/images', [
            'file' => $this->makeFakePng('machine.png'),
        ])->assertStatus(201)->assertJson(['ok' => true]);

        $picName = $uploadRes->json('picture.name');
        $picId = $uploadRes->json('picture.id');
        $picPath = public_path('backend/img/solutions/solution_' . $machine->id . '/' . $picName);
        $this->assertFileExists($picPath);

        // IDOR delete via another machine ID must return 404
        $this->actingAsStaff($staff)
            ->deleteJson('/new-backend/machines/99030/images/' . $picId)
            ->assertStatus(404);
        $this->assertFileExists($picPath);

        // Upload second image, delete first explicitly
        $uploadRes2 = $this->actingAsStaff($staff)->postJson('/new-backend/machines/' . $machine->id . '/images', [
            'file' => $this->makeFakeJpg('machine2.jpg'),
        ])->assertStatus(201);
        $pic2Id = $uploadRes2->json('picture.id');
        $pic2Path = public_path('backend/img/solutions/solution_' . $machine->id . '/' . $uploadRes2->json('picture.name'));

        $this->actingAsStaff($staff)
            ->deleteJson('/new-backend/machines/' . $machine->id . '/images/' . $picId)
            ->assertStatus(200);
        $this->assertFileNotExists($picPath);
        $this->assertFileExists($pic2Path);

        // Attach MachineSchedule, then destroy machine -> cascades picture unlink + nulls schedule.solution_id
        $schedule = MachineSchedule::create([
            'solution_id' => $machine->id,
            'machine_code' => 'MC-99046',
            'machine_name' => $machine->name,
            'task_title' => 'Run test',
            'task_type' => 'production',
            'status' => 'scheduled',
        ]);

        $this->actingAsStaff($staff)
            ->deleteJson('/new-backend/machines/' . $machine->id)
            ->assertStatus(200)
            ->assertJson(['ok' => true]);

        $this->assertDatabaseMissing('solution', ['id' => $machine->id]);
        $this->assertDatabaseMissing('solution_picture', ['id' => $pic2Id]);
        $this->assertFileNotExists($pic2Path);
        $this->assertNull($schedule->fresh()->solution_id);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'machine_deleted',
            'target_type' => 'solution',
            'target_id' => (string) $machine->id,
        ]);
    }

    public function test_catalog_taxonomies_crud_ajax_and_reference_guards()
    {
        $staff = $this->createUser(['user_type' => 4]);

        // Create type, category, brand
        $this->actingAsStaff($staff)->post('/new-backend/types', ['name' => 'Pipe'])
            ->assertRedirect('/new-backend/products/taxonomies');
        $type = product_type::where('name', 'Pipe')->first();
        $this->assertNotNull($type);

        $this->actingAsStaff($staff)->post('/new-backend/categories', [
            'product_type_id' => $type->id,
            'name' => 'PVC Pipe',
        ])->assertRedirect('/new-backend/products/taxonomies');
        $category = product_category::where('name', 'PVC Pipe')->first();
        $this->assertNotNull($category);

        $this->actingAsStaff($staff)->post('/new-backend/brands', ['name' => 'SCG'])
            ->assertRedirect('/new-backend/products/taxonomies');
        $brand = product_brand::where('name', 'SCG')->first();
        $this->assertNotNull($brand);

        // AJAX categories/by-type
        $this->actingAsStaff($staff)
            ->getJson('/new-backend/categories/by-type?product_type_id=' . $type->id)
            ->assertStatus(200)
            ->assertJson(['ok' => true])
            ->assertJsonFragment(['name' => 'PVC Pipe']);

        // Update type, category, brand
        $this->actingAsStaff($staff)->put('/new-backend/types/' . $type->id, ['name' => 'Pipe Updated'])
            ->assertRedirect('/new-backend/products/taxonomies');
        $this->assertSame('Pipe Updated', $type->fresh()->name);

        $this->actingAsStaff($staff)->put('/new-backend/categories/' . $category->id, [
            'product_type_id' => $type->id,
            'name' => 'HDPE Pipe',
        ])->assertRedirect('/new-backend/products/taxonomies');
        $this->assertSame('HDPE Pipe', $category->fresh()->name);

        $this->actingAsStaff($staff)->put('/new-backend/brands/' . $brand->id, ['name' => 'SCG Pro'])
            ->assertRedirect('/new-backend/products/taxonomies');
        $this->assertSame('SCG Pro', $brand->fresh()->name);

        // Reference guard: deleting type with child category is blocked even with 0 products
        $this->actingAsStaff($staff)
            ->deleteJson('/new-backend/types/' . $type->id)
            ->assertStatus(422)
            ->assertJson(['ok' => false]);
        $this->assertDatabaseHas('product_type', ['id' => $type->id]);

        // Attach product -> category and brand deletes are blocked
        $prod = $this->createSafeProduct(99050, [
            'product_type_id' => $type->id,
            'product_category_id' => $category->id,
            'product_brand_id' => $brand->id,
        ]);

        $this->actingAsStaff($staff)->deleteJson('/new-backend/categories/' . $category->id)->assertStatus(422);
        $this->actingAsStaff($staff)->deleteJson('/new-backend/brands/' . $brand->id)->assertStatus(422);
        $this->assertDatabaseHas('product_category', ['id' => $category->id]);
        $this->assertDatabaseHas('product_brand', ['id' => $brand->id]);

        // Delete product -> now category, brand, and type can be deleted in order
        $prod->delete();

        $this->actingAsStaff($staff)->deleteJson('/new-backend/categories/' . $category->id)->assertStatus(200);
        $this->actingAsStaff($staff)->deleteJson('/new-backend/brands/' . $brand->id)->assertStatus(200);
        $this->actingAsStaff($staff)->deleteJson('/new-backend/types/' . $type->id)->assertStatus(200);

        $this->assertDatabaseMissing('product_category', ['id' => $category->id]);
        $this->assertDatabaseMissing('product_brand', ['id' => $brand->id]);
        $this->assertDatabaseMissing('product_type', ['id' => $type->id]);

        $this->assertDatabaseHas('audit_logs', ['action' => 'product_type_deleted']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'product_category_deleted']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'product_brand_deleted']);
    }

    public function test_upload_hardening_rejects_malicious_spoofed_double_ext_and_oversized_uploads()
    {
        $staff = $this->createUser(['user_type' => 8]);
        $tax = $this->createTaxonomyFixture();
        $prod = $this->createSafeProduct(99060, [
            'product_type_id' => $tax['typeA']->id,
            'product_category_id' => $tax['catA1']->id,
            'product_brand_id' => $tax['brand1']->id,
        ]);
        $machine = $this->createSafeMachine(99060);

        $realJpg = $this->makeFakeJpg('real.jpg');
        $realJpgBytes = file_get_contents($realJpg->getRealPath());

        $badProductImages = [
            UploadedFile::fake()->createWithContent('shell.jpg', '<?php system($_GET["x"]); ?>'),
            UploadedFile::fake()->createWithContent('xss.svg', '<svg onload="alert(1)"></svg>'),
            UploadedFile::fake()->createWithContent('evil.html', '<html><script>alert(1)</script></html>'),
            UploadedFile::fake()->createWithContent('shell.php.jpg', $realJpgBytes),
            $this->makeFakePdf('not_an_image.pdf'),
            UploadedFile::fake()->create('huge.jpg', 6000, 'image/jpeg'),
        ];

        foreach ($badProductImages as $badFile) {
            $this->actingAsStaff($staff)
                ->postJson('/new-backend/products/' . $prod->id . '/media', [
                    'media_type' => 'product_image',
                    'file' => $badFile,
                ])
                ->assertStatus(422)
                ->assertJsonValidationErrors('file');
        }

        // PDF rejected on machine image endpoint; PHP disguised rejected too
        foreach ([
            $this->makeFakePdf('manual.pdf'),
            UploadedFile::fake()->createWithContent('payload.png', '<?php echo "pwn"; ?>'),
            UploadedFile::fake()->createWithContent('poly.php.png', $realJpgBytes),
            UploadedFile::fake()->create('oversize.png', 5200, 'image/png'),
        ] as $badMachineFile) {
            $this->actingAsStaff($staff)
                ->postJson('/new-backend/machines/' . $machine->id . '/images', [
                    'file' => $badMachineFile,
                ])
                ->assertStatus(422)
                ->assertJsonValidationErrors('file');
        }

        $this->assertSame(0, product_picture::where('product_id', $prod->id)->count());
        $this->assertSame(0, solution_picture::where('solution_id', $machine->id)->count());
    }

    public function test_http_method_enforcement_and_csrf_protection_cover_m4_routes()
    {
        $staff = $this->createUser(['user_type' => 4]);

        // GET to POST-only taxonomy endpoints falls through to 404 fallback without mutating
        $this->actingAsStaff($staff)->get('/new-backend/types?name=Evil')->assertStatus(404);
        $this->actingAsStaff($staff)->get('/new-backend/categories?name=Evil')->assertStatus(404);
        $this->actingAsStaff($staff)->get('/new-backend/brands?name=Evil')->assertStatus(404);
        $this->assertSame(0, product_type::count());
        $this->assertSame(0, product_category::count());
        $this->assertSame(0, product_brand::count());

        // Wrong mutating HTTP methods rejected with 405
        $this->actingAsStaff($staff)->put('/new-backend/types', [])->assertStatus(405);
        $this->actingAsStaff($staff)->delete('/new-backend/brands')->assertStatus(405);
        $this->actingAsStaff($staff)->post('/new-backend/products/99001', [])->assertStatus(405);
        $this->actingAsStaff($staff)->post('/new-backend/machines/99001', [])->assertStatus(405);
        $this->actingAsStaff($staff)->post('/new-backend/products/taxonomies', [])->assertStatus(405);

        // Verify VerifyCsrfToken has zero exclusions
        $csrf = $this->app->make(VerifyCsrfToken::class);
        $ref = new \ReflectionProperty($csrf, 'except');
        $ref->setAccessible(true);
        $this->assertSame([], $ref->getValue($csrf));
    }
}
