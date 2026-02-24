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
        <tbody class="bg-white">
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
