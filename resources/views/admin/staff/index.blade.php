@extends('layouts.app')

@section('content')
<div class="w-full px-8 py-10">

    <!-- Page Header -->
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Manage Staff</h1>
    </div>

    <!-- Add Staff Form -->
    <div class="bg-white rounded-2xl shadow-md p-8 mb-10">
        <h2 class="text-2xl font-semibold mb-6 text-gray-800">Add New Staff</h2>
        <form action="{{ route('staff.store') }}" method="POST" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div>
                    <label for="staff_name" class="block text-sm font-medium text-gray-700 mb-1">Staff Name</label>
                    <input type="text" name="staff_name" id="staff_name" required
                           class="block w-full rounded-lg border-gray-200 border-2 p-3 shadow-sm focus:border-blue-600 focus:ring-blue-600">
                </div>

                <div>
                    <label for="skill" class="block text-sm font-medium text-gray-700 mb-1">Skill</label>
                    <input type="text" name="skill" id="skill" required
                           class="block w-full rounded-lg border-gray-200 border-2 p-3 shadow-sm focus:border-blue-600 focus:ring-blue-600">
                </div>

                <div>
                    <label for="availability" class="block text-sm font-medium text-gray-700 mb-1 ">Availability</label>
                    <select name="availability" id="availability" required
                            class="block w-full rounded-lg border-gray-200 border-2 p-3 shadow-sm focus:border-blue-600 focus:ring-blue-600">
                        <option value="available">Available</option>
                        <option value="unavailable">Unavailable</option>
                    </select>
                </div>

                <div class="flex items-end">
                    <button type="submit" 
                            class="w-full bg-blue-700 hover:bg-blue-800 text-white border-gray-200 border-2 font-medium py-3 rounded-lg transition">
                        Add Staff
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Staff Table -->
    <div class="bg-white rounded-2xl shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-800">All Staff</h2>
            <span class="text-sm text-gray-500">Total: {{ $staff->count() }}</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left font-medium text-gray-600 uppercase">Staff Name</th>
                        <th class="px-6 py-3 text-left font-medium text-gray-600 uppercase">Skill</th>
                        <th class="px-6 py-3 text-left font-medium text-gray-600 uppercase">Availability</th>
                        <th class="px-6 py-3 text-left font-medium text-gray-600 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($staff as $staffMember)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $staffMember->staff_name }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $staffMember->skill }}</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                {{ $staffMember->availability === 'available' 
                                    ? 'bg-green-100 text-green-800' 
                                    : 'bg-red-100 text-red-800' }}">
                                {{ ucfirst($staffMember->availability) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 space-x-3">
                            <button onclick="openEditStaffModal({{ $staffMember->id }}, '{{ $staffMember->staff_name }}', '{{ $staffMember->skill }}', '{{ $staffMember->availability }}')" 
                                    class="text-blue-600 hover:text-blue-900 font-medium">
                                Edit
                            </button>
                            <form action="{{ route('staff.destroy', $staffMember) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        onclick="return confirm('Are you sure you want to delete this staff member?')"
                                        class="text-red-600 hover:text-red-800 font-medium">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-6 text-center text-gray-500">No staff members found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Edit Staff Modal -->
<div id="editStaffModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-8 w-full max-w-md shadow-lg">
        <h3 class="text-xl font-bold text-gray-800 mb-6">Edit Staff</h3>
        <form id="editStaffForm" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Staff Name</label>
                    <input type="text" name="staff_name" id="edit_staff_name" required
                           class="block w-full rounded-lg border-gray-300 p-3 shadow-sm focus:border-blue-600 focus:ring-blue-600">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Skill</label>
                    <input type="text" name="skill" id="edit_skill" required
                           class="block w-full rounded-lg border-gray-300 p-3 shadow-sm focus:border-blue-600 focus:ring-blue-600">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Availability</label>
                    <select name="availability" id="edit_availability" required
                            class="block w-full rounded-lg border-gray-300 p-3 shadow-sm focus:border-blue-600 focus:ring-blue-600">
                        <option value="available">Available</option>
                        <option value="unavailable">Unavailable</option>
                    </select>
                </div>
            </div>
            <div class="flex justify-end space-x-3 mt-8">
                <button type="button" onclick="closeEditStaffModal()" 
                        class="px-5 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
                    Cancel
                </button>
                <button type="submit" 
                        class="px-5 py-2 bg-blue-700 text-white rounded-lg hover:bg-blue-800 transition">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditStaffModal(id, staffName, skill, availability) {
    document.getElementById('editStaffForm').action = `/admin/staff/${id}`;
    document.getElementById('edit_staff_name').value = staffName;
    document.getElementById('edit_skill').value = skill;
    document.getElementById('edit_availability').value = availability;
    document.getElementById('editStaffModal').classList.remove('hidden');
    document.getElementById('editStaffModal').classList.add('flex');
}

function closeEditStaffModal() {
    document.getElementById('editStaffModal').classList.add('hidden');
    document.getElementById('editStaffModal').classList.remove('flex');
}
</script>
@endsection
