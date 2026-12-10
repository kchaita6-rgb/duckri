<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    /** @var string|null Isolated public path so tests never touch real uploaded assets. */
    protected $isolatedPublicPath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->isolatedPublicPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'duckriders_public_' . uniqid('', true);
        mkdir($this->isolatedPublicPath . DIRECTORY_SEPARATOR . 'backend' . DIRECTORY_SEPARATOR . 'img', 0777, true);
        $this->app->instance('path.public', $this->isolatedPublicPath);
    }

    protected function tearDown(): void
    {
        $path = $this->isolatedPublicPath;
        $this->isolatedPublicPath = null;

        parent::tearDown();

        if ($path && is_dir($path)) {
            $it = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($path, \FilesystemIterator::SKIP_DOTS),
                \RecursiveIteratorIterator::CHILD_FIRST
            );
            foreach ($it as $f) {
                $f->isDir() ? @rmdir($f->getPathname()) : @unlink($f->getPathname());
            }
            @rmdir($path);
        }
    }
}
