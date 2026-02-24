<?php

namespace Database\Seeders;

use App\Models\Manager;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ManagerSeeder extends Seeder
{
    public function run(): void
    {
        $managers = [
            ['name' => 'Michael Lee', 'email' => 'michael.lee@company.com', 'department_id' => 1],
            ['name' => 'Sarah Miller', 'email' => 'sarah.miller@company.com', 'department_id' => 2],
            ['name' => 'David Clark', 'email' => 'david.clark@company.com', 'department_id' => 3],
            ['name' => 'Emily White', 'email' => 'emily.white@company.com', 'department_id' => 4],
            ['name' => 'Robert Hall', 'email' => 'robert.hall@company.com', 'department_id' => 5],
            ['name' => 'Anna King', 'email' => 'anna.king@company.com', 'department_id' => 6],
            ['name' => 'James Carter', 'email' => 'james.carter@company.com', 'department_id' => 1],
            ['name' => 'Laura Scott', 'email' => 'laura.scott@company.com', 'department_id' => 2],
        ];

        foreach ($managers as $managerData) {
            $user = User::updateOrCreate(
                ['email' => $managerData['email']],
                [
                    'name' => $managerData['name'],
                    'password' => Hash::make('password123'),
                    'role' => 'manager',
                ]
            );

            Manager::updateOrCreate(
                ['user_id' => $user->id],
                ['department_id' => $managerData['department_id']]
            );
        }
    }
}
