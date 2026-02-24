<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $employees = [
            ['name' => 'John Smith', 'email' => 'john.smith@company.com', 'code' => 'E001', 'dept' => 1, 'mgr' => 1, 'date' => '2020-02-15', 'phone' => '+1-555-0101', 'address' => '123 Main St, New York, NY 10001'],
            ['name' => 'Emma Johnson', 'email' => 'emma.johnson@company.com', 'code' => 'E002', 'dept' => 2, 'mgr' => 2, 'date' => '2019-05-10', 'phone' => '+1-555-0102', 'address' => '456 Oak Ave, Los Angeles, CA 90001'],
            ['name' => 'Michael Brown', 'email' => 'michael.brown@company.com', 'code' => 'E003', 'dept' => 3, 'mgr' => 3, 'date' => '2021-08-22', 'phone' => '+1-555-0103', 'address' => '789 Pine Rd, Chicago, IL 60601'],
            ['name' => 'Sophia Davis', 'email' => 'sophia.davis@company.com', 'code' => 'E004', 'dept' => 4, 'mgr' => 4, 'date' => '2018-11-05', 'phone' => '+1-555-0104', 'address' => '321 Elm St, Houston, TX 77001'],
            ['name' => 'Daniel Wilson', 'email' => 'daniel.wilson@company.com', 'code' => 'E005', 'dept' => 5, 'mgr' => 5, 'date' => '2022-03-18', 'phone' => '+1-555-0105', 'address' => '654 Maple Dr, Phoenix, AZ 85001'],
            ['name' => 'Olivia Martinez', 'email' => 'olivia.martinez@company.com', 'code' => 'E006', 'dept' => 6, 'mgr' => 6, 'date' => '2017-06-24', 'phone' => '+1-555-0106', 'address' => '987 Cedar Ln, Philadelphia, PA 19101'],
            ['name' => 'James Taylor', 'email' => 'james.taylor@company.com', 'code' => 'E007', 'dept' => 1, 'mgr' => 7, 'date' => '2020-09-30', 'phone' => '+1-555-0107', 'address' => '147 Birch Ct, San Antonio, TX 78201'],
            ['name' => 'Ava Thompson', 'email' => 'ava.thompson@company.com', 'code' => 'E008', 'dept' => 2, 'mgr' => 8, 'date' => '2019-12-12', 'phone' => '+1-555-0108', 'address' => '258 Spruce Way, San Diego, CA 92101'],
        ];

        foreach ($employees as $empData) {
            $user = User::updateOrCreate(
                ['email' => $empData['email']],
                [
                    'name' => $empData['name'],
                    'password' => Hash::make('password123'),
                    'role' => 'employee',
                ]
            );

            Employee::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'employee_code' => $empData['code'],
                    'department_id' => $empData['dept'],
                    'manager_id' => $empData['mgr'],
                    'joining_date' => $empData['date'],
                    'phone_number' => $empData['phone'],
                    'address' => $empData['address'],
                ]
            );
        }
    }
}
