@extends('layouts.app')

@section('title', 'Employees List')

@section('content')
<div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-semibold text-gray-800">Employees List</h2>
        <button onclick="openAddModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-md font-medium transition flex items-center gap-2">
            <span class="text-lg">+</span> Add Employee
        </button>
    </div>

    <div class="mb-6 grid grid-cols-1 md:grid-cols-5 gap-3">
        <input type="text" id="searchInput" placeholder="Search by Name" 
               class="border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
        
        <select id="departmentFilter" class="border border-gray-300 rounded-md px-3 py-2 text-sm text-gray-600 focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
            <option value="">All Departments</option>
            @foreach($departments as $dept)
                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
            @endforeach
        </select>

        <select id="managerFilter" class="border border-gray-300 rounded-md px-3 py-2 text-sm text-gray-600 focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
            <option value="">All Managers</option>
            @foreach($managers as $mgr)
                <option value="{{ $mgr->id }}">{{ $mgr->user->name }}</option>
            @endforeach
        </select>

        <input type="text" id="dateRange" placeholder="Select Date Range" readonly
               class="border border-gray-300 rounded-md px-3 py-2 text-sm text-gray-600 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 cursor-pointer">
        
        <button onclick="clearFilters()" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-md text-sm font-medium transition">
            Clear
        </button>
    </div>

    <div id="employeeTableContainer">
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr class="border-b border-gray-200">
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-600">Employee Name</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-600">Employee Code</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-600">Department</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-600">Manager</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-600">Joined Date</th>
                        <th class="px-6 py-3 text-center text-sm font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white" id="employeeTableBody">
                    @forelse($employees as $employee)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                        <td class="px-6 py-3.5">
                            <div class="text-sm font-medium text-blue-600">{{ $employee->user->name }}</div>
                        </td>
                        <td class="px-6 py-3.5 text-sm text-gray-700">{{ $employee->employee_code }}</td>
                        <td class="px-6 py-3.5 text-sm text-gray-700">{{ $employee->department->name }}</td>
                        <td class="px-6 py-3.5 text-sm text-gray-700">{{ $employee->manager?->user->name ?? '-' }}</td>
                        <td class="px-6 py-3.5 text-sm text-gray-700">{{ $employee->joining_date->format('m/d/Y') }}</td>
                        <td class="px-6 py-3.5 text-center">
                            <button onclick='openEditModal(@json($employee))' class="text-blue-600 hover:text-blue-800 mr-3" title="Edit">
                                <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </button>
                            <button onclick="deleteEmployee({{ $employee->id }})" class="text-red-600 hover:text-red-800" title="Delete">
                                <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">No employees found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6" id="paginationContainer">
            {{ $employees->links() }}
        </div>
    </div>
</div>

<!-- Add/Edit Employee Modal -->
<div id="employeeModal" class="hidden fixed inset-0 bg-black bg-opacity-30 overflow-y-auto h-full w-full z-50">
    <div class="relative top-10 mx-auto p-6 border w-full max-w-lg shadow-xl rounded-lg bg-white">
        <div class="flex justify-between items-center mb-5">
            <h3 id="modalTitle" class="text-xl font-semibold text-gray-800">Add Employee</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 text-3xl leading-none">&times;</button>
        </div>
        
        <form id="employeeForm" onsubmit="submitForm(event)">
            @csrf
            <input type="hidden" id="employeeId" name="employee_id">
            <input type="hidden" id="formMethod" name="_method">
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Name <span class="text-red-500">*</span></label>
                    <input type="text" id="name" name="name"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    <span class="text-red-500 text-xs" id="nameError"></span>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Employee Code <span class="text-red-500">*</span></label>
                    <input type="text" id="employee_code" name="employee_code"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    <span class="text-red-500 text-xs" id="codeError"></span>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Department <span class="text-red-500">*</span></label>
                    <select id="department_id" name="department_id"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Department</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                        @endforeach
                    </select>
                    <span class="text-red-500 text-xs" id="deptError"></span>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Manager</label>
                    <select id="manager_id" name="manager_id"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Manager</option>
                        @foreach($managers as $mgr)
                            <option value="{{ $mgr->id }}">{{ $mgr->user->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Joining Date <span class="text-red-500">*</span></label>
                    <input type="date" id="joining_date" name="joining_date"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    <span class="text-red-500 text-xs" id="dateError"></span>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Address <span class="text-red-500">*</span></label>
                    <input type="email" id="email" name="email"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    <span class="text-red-500 text-xs" id="emailError"></span>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Phone Number <span class="text-red-500">*</span></label>
                    <input type="tel" id="phone_number" name="phone_number"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    <span class="text-red-500 text-xs" id="phoneError"></span>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Address <span class="text-red-500">*</span></label>
                    <textarea id="address" name="address" rows="2"
                              class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-1 focus:ring-blue-500 focus:border-blue-500"></textarea>
                    <span class="text-red-500 text-xs" id="addressError"></span>
                </div>
            </div>
            
            <div class="flex justify-end gap-3 mt-6">
                <button type="button" onclick="closeModal()" 
                        class="px-6 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-md font-medium transition">
                    Cancel
                </button>
                <button type="submit" id="submitBtn"
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md font-medium transition">
                    Save Employee
                </button>
            </div>
        </form>
    </div>
</div>

<script src="{{ asset('js/employee-management.js') }}"></script>
@endsection
