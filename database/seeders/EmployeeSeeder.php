<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Employee;
use App\Models\Position;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('employees')->insert([
            [
                'firstname' => 'Kanza',
                'lastname' => 'Fabryan',
                'email' => 'kanza@example.com',
                'age' => 20,
                'position_id' => 1,
            ],
            [
                'firstname' => 'Andi',
                'lastname' => 'Pratama',
                'email' => 'andi@example.com',
                'age' => 21,
                'position_id' => 2,
            ],
            [
                'firstname' => 'Budi',
                'lastname' => 'Santoso',
                'email' => 'budi@example.com',
                'age' => 22,
                'position_id' => 3,
            ],
        ]);

        // FACTORY
        Employee::factory()
            ->count(10)
            ->recycle(Position::all())
            ->create();
    }
}
