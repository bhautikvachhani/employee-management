<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class EmployeeService
{
    public function createEmployee(array $data): Employee
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make('password123'),
                'role' => 'employee',
            ]);

            return Employee::create([
                'user_id' => $user->id,
                'employee_code' => $data['employee_code'],
                'department_id' => $data['department_id'],
                'manager_id' => $data['manager_id'] ?? null,
                'joining_date' => $data['joining_date'],
                'phone_number' => $data['phone_number'],
                'address' => $data['address'],
            ]);
        });
    }

    public function updateEmployee(Employee $employee, array $data): Employee
    {
        return DB::transaction(function () use ($employee, $data) {
            $employee->user->update([
                'name' => $data['name'],
                'email' => $data['email'],
            ]);

            $employee->update([
                'employee_code' => $data['employee_code'],
                'department_id' => $data['department_id'],
                'manager_id' => $data['manager_id'] ?? null,
                'joining_date' => $data['joining_date'],
                'phone_number' => $data['phone_number'],
                'address' => $data['address'],
            ]);

            return $employee->fresh();
        });
    }

    public function deleteEmployee(Employee $employee): bool
    {
        return DB::transaction(function () use ($employee) {
            $user = $employee->user;
            $employee->delete();
            return $user->delete();
        });
    }

    public function getEmployees(array $filters = [])
    {
        $query = Employee::with(['user', 'department', 'manager.user'])->orderBy('created_at', 'desc');

        if (!empty($filters['search'])) {
            $query->whereHas('user', function ($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['search'] . '%');
            });
        }

        if (!empty($filters['department_id'])) {
            $query->where('department_id', $filters['department_id']);
        }

        if (!empty($filters['manager_id'])) {
            $query->where('manager_id', $filters['manager_id']);
        }

        if (!empty($filters['date_from'])) {
            $query->where('joining_date', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->where('joining_date', '<=', $filters['date_to']);
        }

        return $query->paginate(config('pagination.per_page', 10));
    }
}
