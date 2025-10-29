@extends('layouts.app')

@section('content')
<div class="w-full px-4 py-8">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-blue-900">Manage Services</h1>
        <p class="text-gray-600 mt-2">Add, edit, or remove services from your system.</p>
    </div>

    <!-- Add Service Form -->
    <div class="bg-white rounded-md shadow p-8 mb-10">
        <h2 class="text-2xl font-semibold mb-6 text-blue-900">Add New Service</h2>
        <form id="addServiceForm" action="{{ route('services.store') }}" method="POST" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div>
                    <label for="service_name" class="block text-sm font-medium text-gray-700 mb-1">Service Name</label>
                    <input type="text" name="service_name" id="service_name" required
                           class="block w-full rounded-lg border-gray-200 border-2 p-2 shadow-sm focus:border-blue-600 focus:ring-blue-600">
                </div>

                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Price ($)</label>
                    <input type="number" name="price" id="price" step="0.01" min="0" required
                           class="block w-full rounded-lg border-gray-200 border-2 p-2 shadow-sm focus:border-blue-600 focus:ring-blue-600">
                </div>

                <div>
                    <label for="duration" class="block text-sm font-medium text-gray-700 mb-1">Duration (minutes)</label>
                    <input type="number" name="duration" id="duration" min="1" required
                           class="block w-full rounded-lg border-gray-200 border-2 p-2 shadow-sm focus:border-blue-600 focus:ring-blue-600">
                </div>

                <div class="flex items-end">
                    <button type="submit" 
                            class="w-full bg-blue-800 hover:bg-blue-900 text-white  font-medium py-3 rounded-md transition">
                        Add Service
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Services Table -->
    <div class="bg-white rounded-t-md shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-gradient-to-r from-blue-800 to-blue-900">
            <h2 class="text-xl font-semibold text-white">All Services</h2>
            <span class="text-sm text-white">Total: {{ $services->count() }}</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Service Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Price</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Duration</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200" id="servicesTableBody">
                    @foreach($services as $service)
                    <tr id="service-{{ $service->id }}" class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $service->service_name }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            ${{ $service->price }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $service->duration }} minutes
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                            <button onclick="openEditModal({{ $service->id }}, '{{ $service->service_name }}', {{ $service->price }}, {{ $service->duration }})"
                                    class="text-blue-600 hover:text-blue-900 font-medium">Edit</button>
                            <button onclick="confirmDelete('{{ route('services.destroy', $service) }}', '{{ $service->service_name }}', 'service')"
                                    class="text-red-600 hover:text-red-900 font-medium">Delete</button>
                        </td>
                    </tr>
                    @endforeach
                    @if ($services->isEmpty())
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">
                            No staff found.
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Edit Service Modal -->
<div id="editModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-8 max-w-md w-full shadow-lg">
        <h3 class="text-lg font-bold mb-4 text-gray-800">Edit Service</h3>
        <form id="editServiceForm" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Service Name</label>
                    <input type="text" name="service_name" id="edit_service_name" required
                           class="mt-1 block w-full rounded-lg border border-gray-300 p-3 shadow-sm focus:border-blue-600 focus:ring-blue-600">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Price ($)</label>
                    <input type="number" name="price" id="edit_price" step="0.01" min="0" required
                           class="mt-1 block w-full rounded-lg border border-gray-300 p-3 shadow-sm focus:border-blue-600 focus:ring-blue-600">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Duration (minutes)</label>
                    <input type="number" name="duration" id="edit_duration" min="1" required
                           class="mt-1 block w-full rounded-lg border border-gray-300 p-3 shadow-sm focus:border-blue-600 focus:ring-blue-600">
                </div>
            </div>
            <div class="flex justify-end space-x-2 mt-6">
                <button type="button" onclick="closeEditModal()" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">Cancel</button>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Update</button>
            </div>
        </form>
    </div>
</div>

<script>
$(document).ready(function() {
    // Add Service Form AJAX
    $('#addServiceForm').on('submit', function(e) {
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
                    text: 'Service created successfully!',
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

    // Edit Service Form AJAX
    $('#editServiceForm').on('submit', function(e) {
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
                    text: 'Service updated successfully!',
                    timer: 3000,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
                closeEditModal();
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

function openEditModal(id, serviceName, price, duration) {
    const form = document.getElementById('editServiceForm');
    form.action = `/admin/services/${id}`;
    document.getElementById('edit_service_name').value = serviceName;
    document.getElementById('edit_price').value = price;
    document.getElementById('edit_duration').value = duration;
    document.getElementById('editModal').classList.remove('hidden');
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
}

// Close modal when clicking outside
document.addEventListener('click', function(event) {
    const editModal = document.getElementById('editModal');
    if (event.target === editModal) {
        closeEditModal();
    }
});
</script>
@endsection