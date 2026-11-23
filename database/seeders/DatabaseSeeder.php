<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
<<<<<<< HEAD
            RoleSeeder::class,
=======
            SabanaMenuSeeder::class,
>>>>>>> ec3bc61fee61ea1cdbce8a691343186257f38a42
        ]);
    }
}