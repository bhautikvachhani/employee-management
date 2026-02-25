<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Manager;
use App\Services\EmployeeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class EmployeeController extends Controller
{
    public function __construct(private EmployeeService $employeeService)
    {
    }

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'department_id', 'manager_id', 'date_from', 'date_to']);
        $employees = $this->employeeService->getEmployees($filters);

        if ($request->ajax()) {
            return view('employees.partials.table', compact('employees'))->render();
        }

        $departments = Department::all();
        $managers = Manager::with('user')->get();
        return view('employees.index', compact('employees', 'departments', 'managers'));
    }

    public function store(StoreEmployeeRequest $request)
    {
        try {
            DB::beginTransaction();
            $this->employeeService->createEmployee($request->validated());
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Employee created successfully']);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Failed to create employee: ' . $e->getMessage()], 422);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'message' => 'Validation failed', 'errors' => $e->errors()], 422);
        }
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee)
    {
        try {
            DB::beginTransaction();
            $this->employeeService->updateEmployee($employee, $request->validated());
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Employee updated successfully']);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Failed to update employee: ' . $e->getMessage()], 422);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'message' => 'Validation failed', 'errors' => $e->errors()], 422);
        }
    }

    public function destroy(Employee $employee)
    {
        try {
            DB::beginTransaction();
            $this->employeeService->deleteEmployee($employee);
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Employee deleted successfully']);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Failed to delete employee: ' . $e->getMessage()], 422);
        }
    }
}
