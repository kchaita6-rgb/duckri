<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        require_once __DIR__ . '/OperationalSeeder.php';
        require_once __DIR__ . '/LocalDrdSeeder.php';
        require_once __DIR__ . '/EnglishCatalogTranslationSeeder.php';
        $this->call(OperationalSeeder::class);
        $this->call(LocalDrdSeeder::class);
        $this->call(EnglishCatalogTranslationSeeder::class);
    }
}
