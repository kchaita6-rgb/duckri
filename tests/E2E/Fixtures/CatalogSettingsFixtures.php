<?php

namespace Tests\E2E\Fixtures;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

class CatalogSettingsFixtures
{
    /**
     * @var int
     */
    private static $seq = 1;

    private static function nextSeq(): int
    {
        return self::$seq++;
    }

    /**
     * Resolve first matching named route (using positional params so {id}/{product}/{link} all bind)
     * or first matching candidate URI+method via Laravel's Route::matches(), falling back to $fallbackUri.
     *
     * @param  array<int, string>  $candidateNames
     * @param  array<int, mixed>   $params
     * @param  array<int, string>  $candidateUris
     * @param  array<int, string>  $preferredMethods
     * @return array{uri: string, method: string}
     */
    public static function resolveEndpoint(
        array $candidateNames,
        array $params = [],
        array $candidateUris = [],
        array $preferredMethods = ['GET']
    ): array {
        $positionalParams = array_values($params);

        foreach ($candidateNames as $name) {
            if (Route::has($name)) {
                $uri = route($name, $positionalParams, false);
                $method = self::detectWriteMethod($uri, $preferredMethods);

                return [
                    'uri' => $uri,
                    'method' => $method,
                ];
            }
        }

        foreach ($candidateUris as $uri) {
            foreach ($preferredMethods as $method) {
                if (self::routeExistsForUri($uri, $method)) {
                    return [
                        'uri' => $uri,
                        'method' => strtoupper($method),
                    ];
                }
            }
        }

        $fallbackUri = !empty($candidateUris) ? $candidateUris[0] : '/';

        return [
            'uri' => $fallbackUri,
            'method' => strtoupper($preferredMethods[0]),
        ];
    }

    /**
     * Detect which HTTP method from $preferredMethods matches a registered route (supports /{id} params).
     *
     * @param  array<int, string>  $preferredMethods
     */
    public static function detectWriteMethod(string $uri, array $preferredMethods = ['PUT', 'PATCH', 'POST']): string
    {
        foreach ($preferredMethods as $candidate) {
            $method = strtoupper($candidate);
            if (self::routeExistsForUri($uri, $method)) {
                return $method;
            }
        }

        return strtoupper($preferredMethods[0]);
    }

    /**
     * Check whether any registered route matches the given concrete URI and HTTP method.
     */
    public static function routeExistsForUri(string $uri, string $method = 'GET'): bool
    {
        $request = Request::create($uri, strtoupper($method));

        foreach (Route::getRoutes() as $route) {
            if ($route->matches($request, true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Resolve a route URL by candidate names (supporting positional params) or fallback URI.
     *
     * @param  array<int, string>  $candidateNames
     * @param  array<int, mixed>   $params
     */
    public static function resolveUrl(array $candidateNames, string $fallbackUri, array $params = []): string
    {
        $positional = array_values($params);
        foreach ($candidateNames as $name) {
            if (Route::has($name)) {
                return route($name, $positional, false);
            }
        }

        return $fallbackUri;
    }

    /* =========================================================================
     *  DB Fixture Builders (Schema-guarded, PHP 7.2.5+ & SQLite/MySQL parity)
     * ========================================================================= */

    public static function createProductType(array $overrides = []): int
    {
        $n = self::nextSeq();
        $data = FoundationFixtures::filterColumns('product_type', array_merge([
            'name' => 'Pump Type ' . $n,
        ], $overrides));

        return (int) DB::table('product_type')->insertGetId($data);
    }

    public static function createProductCategory(int $typeId = 0, array $overrides = []): int
    {
        $n = self::nextSeq();
        if ($typeId <= 0) {
            $typeId = self::createProductType();
        }

        $data = FoundationFixtures::filterColumns('product_category', array_merge([
            'product_type_id' => $typeId,
            'name' => 'Aerator Cat ' . $n,
        ], $overrides));

        return (int) DB::table('product_category')->insertGetId($data);
    }

    public static function createProductBrand(array $overrides = []): int
    {
        $n = self::nextSeq();
        $data = FoundationFixtures::filterColumns('product_brand', array_merge([
            'name' => 'DuckBrand ' . $n,
        ], $overrides));

        return (int) DB::table('product_brand')->insertGetId($data);
    }

    public static function createProduct(array $overrides = []): int
    {
        $n = self::nextSeq();
        $now = Carbon::now();

        $typeId = isset($overrides['product_type_id'])
            ? (int) $overrides['product_type_id']
            : self::createProductType();

        $categoryId = isset($overrides['product_category_id'])
            ? (int) $overrides['product_category_id']
            : self::createProductCategory($typeId);

        $brandId = isset($overrides['product_brand_id'])
            ? (int) $overrides['product_brand_id']
            : self::createProductBrand();

        $data = FoundationFixtures::filterColumns('product', array_merge([
            'product_type_id' => $typeId,
            'product_category_id' => $categoryId,
            'product_brand_id' => $brandId,
            'name' => 'E2E Product ' . $n,
            'amount_units' => 12,
            'model_name' => 'DR-MOD-' . $n,
            'original_price' => 15000,
            'sale_price' => 12500,
            'about' => 'E2E test product summary ' . $n,
            'description' => 'Detailed description for E2E product ' . $n,
            'status' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ], $overrides));

        return (int) DB::table('product')->insertGetId($data);
    }

    public static function createProductPicture(int $productId, int $type = 1, string $filename = ''): int
    {
        $n = self::nextSeq();
        if ($filename === '') {
            $filename = 'fixture_' . $n . ($type === 2 ? '.pdf' : '.png');
        }

        $data = FoundationFixtures::filterColumns('product_picture', [
            'product_id' => $productId,
            'type' => $type,
            'name' => $filename,
        ]);

        return (int) DB::table('product_picture')->insertGetId($data);
    }

    /**
     * Create a product_picture DB row AND physical file in public/backend/img/products/product_{id}/...
     *
     * @return array{id: int, filename: string, path: string}
     */
    public static function createProductMediaOnDisk(int $productId, int $type = 1, string $filename = ''): array
    {
        $n = self::nextSeq();
        $ext = ($type === 2) ? 'pdf' : 'png';
        if ($filename === '') {
            $filename = 'e2e_media_' . $n . '.' . $ext;
        }

        $folder = ($type === 2) ? ('product_spec_' . $productId) : ('product_image_' . $productId);
        $dir = public_path('backend/img/products/product_' . $productId . '/' . $folder);
        File::ensureDirectoryExists($dir, 0755, true);

        $fullPath = $dir . DIRECTORY_SEPARATOR . $filename;
        if ($ext === 'pdf') {
            file_put_contents($fullPath, self::minimalPdfBytes());
        } else {
            file_put_contents($fullPath, self::minimalPngBytes());
        }

        $pictureId = self::createProductPicture($productId, $type, $filename);

        return [
            'id' => $pictureId,
            'filename' => $filename,
            'path' => realpath($fullPath) ?: $fullPath,
        ];
    }

    public static function createSolution(array $overrides = []): int
    {
        $n = self::nextSeq();
        $now = Carbon::now();

        $data = FoundationFixtures::filterColumns('solution', array_merge([
            'name' => 'E2E Machine ' . $n,
            'price' => 95000,
            'about' => 'Automated solution ' . $n,
            'description' => 'Detailed machine solution description ' . $n,
            'status' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ], $overrides));

        return (int) DB::table('solution')->insertGetId($data);
    }

    public static function createSolutionPicture(int $solutionId, string $filename = ''): int
    {
        $n = self::nextSeq();
        if ($filename === '') {
            $filename = 'machine_' . $n . '.png';
        }

        $data = FoundationFixtures::filterColumns('solution_picture', [
            'solution_id' => $solutionId,
            'name' => $filename,
        ]);

        return (int) DB::table('solution_picture')->insertGetId($data);
    }

    /**
     * Create a solution_picture DB row AND physical file in public/backend/img/solutions/solution_{id}/...
     *
     * @return array{id: int, filename: string, path: string}
     */
    public static function createSolutionMediaOnDisk(int $solutionId, string $filename = ''): array
    {
        $n = self::nextSeq();
        if ($filename === '') {
            $filename = 'e2e_solution_' . $n . '.png';
        }

        $dir = public_path('backend/img/solutions/solution_' . $solutionId);
        File::ensureDirectoryExists($dir, 0755, true);

        $fullPath = $dir . DIRECTORY_SEPARATOR . $filename;
        file_put_contents($fullPath, self::minimalPngBytes());

        $pictureId = self::createSolutionPicture($solutionId, $filename);

        return [
            'id' => $pictureId,
            'filename' => $filename,
            'path' => realpath($fullPath) ?: $fullPath,
        ];
    }

    public static function createLinkProgram(array $overrides = []): int
    {
        $n = self::nextSeq();
        $now = Carbon::now();

        $data = FoundationFixtures::filterColumns('link_program', array_merge([
            'program_name' => 'Program Download ' . $n,
            'link' => 'https://downloads.duckriders.test/pkg-' . $n . '.zip',
            'level' => 1,
            'status' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ], $overrides));

        return (int) DB::table('link_program')->insertGetId($data);
    }

    public static function createArticle(array $overrides = []): int
    {
        $n = self::nextSeq();
        $now = Carbon::now();

        $data = FoundationFixtures::filterColumns('blog', array_merge([
            'title' => 'E2E Article Title ' . $n,
            'description' => 'E2E Article Summary ' . $n,
            'content' => '<p>E2E Article Content Body ' . $n . '</p>',
            'status' => 1,
            'img' => '',
            'created_at' => $now,
            'updated_at' => $now,
        ], $overrides));

        return (int) DB::table('blog')->insertGetId($data);
    }

    /**
     * Create a blog row AND cover image file under public/backend/img/blogs/blog_{id}/...
     *
     * @return array{id: int, filename: string, path: string}
     */
    public static function createArticleWithCoverOnDisk(array $overrides = []): array
    {
        $n = self::nextSeq();
        $filename = $overrides['img'] ?? ('e2e_blog_' . $n . '.png');
        unset($overrides['img']);

        $id = self::createArticle(array_merge($overrides, ['img' => $filename]));
        $dir = public_path('backend/img/blogs/blog_' . $id);
        File::ensureDirectoryExists($dir, 0755, true);

        $fullPath = $dir . DIRECTORY_SEPARATOR . $filename;
        file_put_contents($fullPath, self::minimalPngBytes());

        return [
            'id' => $id,
            'filename' => $filename,
            'path' => realpath($fullPath) ?: $fullPath,
        ];
    }

    public static function createContact(array $overrides = []): int
    {
        $n = self::nextSeq();
        $now = Carbon::now();

        $data = FoundationFixtures::filterColumns('contacts', array_merge([
            'name' => 'Contact Person ' . $n,
            'email' => 'contact' . $n . '@duckriders.test',
            'phone' => '08190000' . str_pad((string) ($n % 100), 2, '0', STR_PAD_LEFT),
            'created_at' => $now,
            'updated_at' => $now,
        ], $overrides));

        return (int) DB::table('contacts')->insertGetId($data);
    }

    public static function createAuditLog(array $overrides = []): int
    {
        $n = self::nextSeq();
        $now = Carbon::now();

        $details = $overrides['details'] ?? json_encode(['note' => 'fixture_' . $n]);
        if (is_array($details)) {
            $details = json_encode($details);
        }

        $data = FoundationFixtures::filterColumns('audit_logs', array_merge([
            'user_id' => 1,
            'user_type' => 8,
            'action' => 'fixture_event_' . $n,
            'target_type' => 'system',
            'target_id' => (string) $n,
            'details' => $details,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'PHPUnit-E2E',
            'created_at' => $now,
            'updated_at' => $now,
        ], $overrides));

        return (int) DB::table('audit_logs')->insertGetId($data);
    }

    /* =========================================================================
     *  Payload Builders
     * ========================================================================= */

    public static function validProductPayload(
        int $typeId,
        int $categoryId,
        int $brandId,
        array $overrides = []
    ): array {
        $n = self::nextSeq();

        return array_merge([
            'name' => 'New Duck Blower ' . $n,
            'product_type_id' => $typeId,
            'product_category_id' => $categoryId,
            'product_brand_id' => $brandId,
            'amount_units' => 25,
            'model_name' => 'DR-NEW-' . $n,
            'original_price' => 18000,
            'sale_price' => 15900,
            'about' => 'Quiet industrial blower ' . $n,
            'description' => 'Full specification overview for New Duck Blower ' . $n,
            'status' => 1,
        ], $overrides);
    }

    public static function validSolutionPayload(array $overrides = []): array
    {
        $n = self::nextSeq();

        return array_merge([
            'name' => 'Smart Packaging Line ' . $n,
            'price' => 125000,
            'about' => 'Turnkey automated line ' . $n,
            'description' => 'High-throughput machine solution ' . $n,
            'status' => 1,
        ], $overrides);
    }

    public static function validLinkPayload(array $overrides = []): array
    {
        $n = self::nextSeq();

        return array_merge([
            'program_name' => 'Firmware Tool v' . $n,
            'link' => 'https://cdn.duckriders.test/tools/v' . $n . '.exe',
            'level' => 2,
            'status' => 1,
        ], $overrides);
    }

    public static function validArticlePayload(array $overrides = []): array
    {
        $n = self::nextSeq();

        return array_merge([
            'title' => 'Industrial Maintenance Guide ' . $n,
            'description' => 'Summary of preventative maintenance steps ' . $n,
            'content' => '<p>Detailed maintenance article content ' . $n . '</p>',
            'status' => 1,
        ], $overrides);
    }

    public static function validContactPayload(array $overrides = []): array
    {
        $n = self::nextSeq();

        return array_merge([
            'name' => 'Somsak Contact ' . $n,
            'email' => 'somsak.' . $n . '@duckriders.test',
            'phone' => '08911122' . str_pad((string) ($n % 100), 2, '0', STR_PAD_LEFT),
        ], $overrides);
    }

    /* =========================================================================
     *  Fake Upload Factories (Valid & Adversarial Payloads)
     * ========================================================================= */

    public static function fakePng(string $name = 'sample.png', int $width = 20, int $height = 20): UploadedFile
    {
        return UploadedFile::fake()->image($name, $width, $height);
    }

    public static function fakeJpg(string $name = 'sample.jpg', int $width = 20, int $height = 20): UploadedFile
    {
        return UploadedFile::fake()->image($name, $width, $height);
    }

    public static function fakeWebp(string $name = 'sample.webp', int $width = 20, int $height = 20): UploadedFile
    {
        $bytes = self::minimalWebpBytes($width, $height);

        return UploadedFile::fake()->createWithContent($name, $bytes);
    }

    public static function fakePdf(string $name = 'spec.pdf'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, self::minimalPdfBytes());
    }

    public static function fakePhpDisguisedAsJpg(string $name = 'shell.jpg'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, "<?php echo 'pwned'; ?>");
    }

    public static function fakeSvg(string $name = 'xss.svg'): UploadedFile
    {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" onload="alert(1)"><circle cx="10" cy="10" r="5"/></svg>';

        return UploadedFile::fake()->createWithContent($name, $svg);
    }

    public static function fakeHtml(string $name = 'evil.html'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, '<html><body><script>alert(1)</script></body></html>');
    }

    public static function fakeDoubleExtJpg(string $name = 'shell.php.jpg'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, self::minimalJpgBytes());
    }

    public static function fakePolyglotPng(string $name = 'polyglot.png'): UploadedFile
    {
        $payload = self::minimalPngBytes() . str_repeat("\0", 600) . '<?php system($_GET["c"]); ?>';

        return UploadedFile::fake()->createWithContent($name, $payload);
    }

    public static function fakeCorruptedImage(string $name = 'broken.png'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, 'NOT_A_REAL_PNG_BYTES_12345');
    }

    public static function fakeCorruptedPdf(string $name = 'broken.pdf'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, 'NOT_A_PDF_HEADER_CONTENT');
    }

    public static function fakeOversizedJpg(string $name = 'huge.jpg', int $kb = 5200): UploadedFile
    {
        return UploadedFile::fake()->create($name, $kb, 'image/jpeg');
    }

    public static function minimalPngBytes(): string
    {
        ob_start();
        $im = imagecreatetruecolor(10, 10);
        imagepng($im);
        imagedestroy($im);

        return (string) ob_get_clean();
    }

    public static function minimalJpgBytes(): string
    {
        ob_start();
        $im = imagecreatetruecolor(10, 10);
        imagejpeg($im);
        imagedestroy($im);

        return (string) ob_get_clean();
    }

    public static function minimalWebpBytes(int $width = 10, int $height = 10): string
    {
        ob_start();
        $im = imagecreatetruecolor($width, $height);
        imagewebp($im);
        imagedestroy($im);

        return (string) ob_get_clean();
    }

    public static function minimalPdfBytes(): string
    {
        return "%PDF-1.4\n1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 100 100] >>\nendobj\ntrailer\n<< /Root 1 0 R >>\n%%EOF\n";
    }
}
