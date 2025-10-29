@extends('layouts.app')

@section('content')
<div class="w-full px-4 py-8">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-blue-900">Manage Staff</h1>
        <p class="text-gray-600 mt-2">Add, edit, or remove staff members from your system.</p>
    </div>

    <!-- Add Staff Form -->
    <div class="bg-white rounded-md shadow p-8 mb-10">
        <h2 class="text-2xl font-semibold mb-6 text-blue-900">Add New Staff</h2>
        <form id="addStaffForm" action="{{ route('staff.store') }}" method="POST" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div>
                    <label for="staff_name" class="block text-sm font-medium text-gray-700 mb-1">Staff Name</label>
                    <input type="text" name="staff_name" id="staff_name" required
                           class="block w-full rounded-md border-gray-200 border-2 p-2 shadow-sm focus:border-blue-600 focus:ring-blue-600">
                </div>

                <div>
                    <label for="skill" class="block text-sm font-medium text-gray-700 mb-1">Skill</label>
                    <input type="text" name="skill" id="skill" required
                           class="block w-full rounded-md border-gray-200 border-2 p-2 shadow-sm focus:border-blue-600 focus:ring-blue-600">
                </div>

                <div>
                    <label for="availability" class="block text-sm font-medium text-gray-700 mb-1">Availability</label>
                    <select name="availability" id="availability" required
                            class="block w-full rounded-md border-gray-200 border-2 p-2 shadow-sm focus:border-blue-600 focus:ring-blue-600">
                        <option value="available">Available</option>
                        <option value="unavailable">Unavailable</option>
                    </select>
                </div>

                <div class="flex items-end">
                    <button type="submit" 
                            class="w-full bg-blue-800 hover:bg-blue-900 text-white font-medium py-3 rounded-md">
                        Add Staff
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Staff Table -->
    <div class="bg-white rounded-md shadow">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center rounded-t-md bg-gradient-to-r from-blue-800 to-blue-900">
            <h2 class="text-xl font-semibold text-white">All Staff</h2>
            <span class="text-sm text-white">Total: {{ $staff->count() }}</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Staff Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Skill</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Availability</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($staff as $staffMember)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $staffMember->staff_name }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $staffMember->skill }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                {{ $staffMember->availability === 'available' 
                                    ? 'bg-green-100 text-green-800' 
                                    : 'bg-red-100 text-red-800' }}">
                                {{ ucfirst($staffMember->availability) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                            <button onclick="openEditStaffModal({{ $staffMember->id }}, '{{ $staffMember->staff_name }}', '{{ $staffMember->skill }}', '{{ $staffMember->availability }}')" 
                                    class="text-blue-600 hover:text-blue-900 font-medium">Edit</button>
                            <button onclick="confirmDelete('{{ route('staff.destroy', $staffMember) }}', '{{ $staffMember->staff_name }}', 'staff member')"
                                    class="text-red-600 hover:text-red-900 font-medium">Delete</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">
                            No appointments found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Edit Staff Modal -->
<div id="editStaffModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-8 w-full max-w-md shadow-lg">
        <h3 class="text-xl font-bold text-gray-800 mb-6">Edit Staff</h3>
        <form id="editStaffForm" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Staff Name</label>
                    <input type="text" name="staff_name" id="edit_staff_name" required
                           class="block w-full rounded-lg border border-gray-300 p-3 shadow-sm focus:border-blue-600 focus:ring-blue-600">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Skill</label>
                    <input type="text" name="skill" id="edit_skill" required
                           class="block w-full rounded-lg border border-gray-300 p-3 shadow-sm focus:border-blue-600 focus:ring-blue-600">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Availability</label>
                    <select name="availability" id="edit_availability" required
                            class="block w-full rounded-lg border border-gray-300 p-3 shadow-sm focus:border-blue-600 focus:ring-blue-600">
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
                        class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>

<script>
$(document).ready(function() {
    // Add Staff Form AJAX
    $('#addStaffForm').on('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        
        $.ajax({
            url: this.action,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: 'Staff member added successfully!',
                    timer: 3000,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            },
            error: function(xhr) {
                let errorMessage = 'Something went wrong!';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    errorMessage = Object.values(xhr.responseJSON.errors).join('<br>');
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    html: errorMessage,
                });
            }
        });
    });

    // Edit Staff Form AJAX
    $('#editStaffForm').on('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        
        $.ajax({
            url: this.action,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: 'Staff member updated successfully!',
                    timer: 3000,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
                closeEditStaffModal();
            },
            error: function(xhr) {
                let errorMessage = 'Something went wrong!';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    errorMessage = Object.values(xhr.responseJSON.errors).join('<br>');
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    html: errorMessage,
                });
            }
        });
    });
});

function openEditStaffModal(id, staffName, skill, availability) {
    document.getElementById('editStaffForm').action = `/admin/staff/${id}`;
    document.getElementById('edit_staff_name').value = staffName;
    document.getElementById('edit_skill').value = skill;
    document.getElementById('edit_availability').value = availability;
    document.getElementById('editStaffModal').classList.remove('hidden');
}

function closeEditStaffModal() {
    document.getElementById('editStaffModal').classList.add('hidden');
}

// Close modal when clicking outside
document.addEventListener('click', function(event) {
    const editStaffModal = document.getElementById('editStaffModal');
    if (event.target === editStaffModal) {
        closeEditStaffModal();
    }
});
</script>
@endsection