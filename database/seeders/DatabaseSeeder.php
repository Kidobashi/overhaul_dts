<?php

namespace Database\Seeders;

use App\Models\LackingDocuments;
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
        // \App\Models\User::factory(10)->create();
        $this->call([
            StatusSeeder::class,
            DocumentTypeSeeder::class,
            OfficeSeeder::class,
            PrimaryReasonSeeder::class,
            UserSeeder::class,
            RoleSeeder::class,
            RoleUserSeeder::class,
            LackingDocuments::class,
        ]);
    }
}
