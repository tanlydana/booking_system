@extends('layouts.app')

@section('content')
<div class="w-full px-8 py-10">

    <!-- Page Header -->
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Manage Services</h1>
    </div>

    <!-- Add Service Form -->
    <div class="bg-white rounded-2xl shadow-md p-8 mb-10">
        <h2 class="text-2xl font-semibold mb-6 text-gray-800">Add New Service</h2>
        <form action="{{ route('services.store') }}" method="POST" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div>
                    <label for="service_name" class="block text-sm font-medium text-gray-700 mb-1">Service Name</label>
                    <input type="text" name="service_name" id="service_name" required
                           class="block w-full rounded-lg border-gray-200 border-2 p-3 shadow-sm focus:border-blue-600 focus:ring-blue-600">
                </div>

                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Price ($)</label>
                    <input type="number" name="price" id="price" step="0.01" min="0" required
                           class="block w-full rounded-lg border-gray-200 border-2 p-3 shadow-sm focus:border-blue-600 focus:ring-blue-600">
                </div>

                <div>
                    <label for="duration" class="block text-sm font-medium text-gray-700 mb-1">Duration (minutes)</label>
                    <input type="number" name="duration" id="duration" min="1" required
                           class="block w-full rounded-lg border-gray-200 border-2 p-3 shadow-sm focus:border-blue-600 focus:ring-blue-600">
                </div>

                <div class="flex items-end">
                    <button type="submit" 
                            class="w-full bg-blue-700 hover:bg-blue-800 text-white border-gray-200 border-2 font-medium py-3 rounded-lg transition">
                        Add Service
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Services Table -->
    <div class="bg-white rounded-2xl shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-800">All Services</h2>
            <span class="text-sm text-gray-500">Total: {{ $services->count() }}</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left font-medium text-gray-600 uppercase">Service Name</th>
                        <th class="px-6 py-3 text-left font-medium text-gray-600 uppercase">Price</th>
                        <th class="px-6 py-3 text-left font-medium text-gray-600 uppercase">Duration</th>
                        <th class="px-6 py-3 text-left font-medium text-gray-600 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($services as $service)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $service->service_name }}</td>
                        <td class="px-6 py-4 text-gray-700">${{ $service->price }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $service->duration }} minutes</td>
                        <td class="px-6 py-4 space-x-3">
                            <button onclick="openEditServiceModal({{ $service->id }}, '{{ $service->service_name }}', {{ $service->price }}, {{ $service->duration }})" 
                                    class="text-blue-600 hover:text-blue-900 font-medium">
                                Edit
                            </button>
                            <form action="{{ route('services.destroy', $service) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        onclick="return confirm('Are you sure you want to delete this service?')"
                                        class="text-red-600 hover:text-red-800 font-medium">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-6 text-center text-gray-500">No services found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Edit Service Modal -->
<div id="editServiceModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-8 w-full max-w-md shadow-lg">
        <h3 class="text-xl font-bold text-gray-800 mb-6">Edit Service</h3>
        <form id="editServiceForm" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Service Name</label>
                    <input type="text" name="service_name" id="edit_service_name" required
                           class="block w-full rounded-lg border-gray-300 p-3 shadow-sm focus:border-blue-600 focus:ring-blue-600">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Price ($)</label>
                    <input type="number" name="price" id="edit_price" step="0.01" min="0" required
                           class="block w-full rounded-lg border-gray-300 p-3 shadow-sm focus:border-blue-600 focus:ring-blue-600">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Duration (minutes)</label>
                    <input type="number" name="duration" id="edit_duration" min="1" required
                           class="block w-full rounded-lg border-gray-300 p-3 shadow-sm focus:border-blue-600 focus:ring-blue-600">
                </div>
            </div>
            <div class="flex justify-end space-x-3 mt-8">
                <button type="button" onclick="closeEditServiceModal()" 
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
function openEditServiceModal(id, name, price, duration) {
    document.getElementById('editServiceForm').action = `/admin/services/${id}`;
    document.getElementById('edit_service_name').value = name;
    document.getElementById('edit_price').value = price;
    document.getElementById('edit_duration').value = duration;
    document.getElementById('editServiceModal').classList.remove('hidden');
    document.getElementById('editServiceModal').classList.add('flex');
}

function closeEditServiceModal() {
    document.getElementById('editServiceModal').classList.add('hidden');
    document.getElementById('editServiceModal').classList.remove('flex');
}
</script>
@endsection
