<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            WorkspaceTypeSeeder::class,
            MembershipPlanSeeder::class,
            RatePlansSeeder::class,

            MembersSeeder::class,
            CustomersSeeder::class,

            OperatingHourSeeder::class,
            MenuCategorySeeder::class,
            CafeMenuItemsSeeder::class,
        ]);
    }
}
