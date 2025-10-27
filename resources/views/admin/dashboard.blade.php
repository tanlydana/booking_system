@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">

    <!-- Dashboard Header -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-blue-900 mb-2">Admin Dashboard</h1>
        <p class="text-gray-600">Manage appointments, staff, and services</p>
    </div>
    
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-gradient-to-r from-blue-800 to-blue-900 text-white rounded-2xl shadow-lg p-6">
            <h3 class="text-lg font-semibold">Total Appointments</h3>
            <p class="text-3xl font-bold mt-2">{{ $totalAppointments }}</p>
        </div>
        <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 text-white rounded-2xl shadow-lg p-6">
            <h3 class="text-lg font-semibold">Pending Appointments</h3>
            <p class="text-3xl font-bold mt-2">{{ $pendingAppointments }}</p>
        </div>
        <div class="bg-gradient-to-r from-green-500 to-green-600 text-white rounded-2xl shadow-lg p-6">
            <h3 class="text-lg font-semibold">Approved Appointments</h3>
            <p class="text-3xl font-bold mt-2">{{ $approvedAppointments }}</p>
        </div>
        <div class="bg-gradient-to-r from-purple-600 to-purple-700 text-white rounded-2xl shadow-lg p-6">
            <h3 class="text-lg font-semibold">Total Staff</h3>
            <p class="text-3xl font-bold mt-2">{{ $totalStaff }}</p>
        </div>
    </div>

    <!-- Pending Appointments Table -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-x-auto">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-800 to-blue-900 rounded-t-2xl">
            <h2 class="text-xl font-semibold text-white">Pending Appointments</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-blue-100 sticky top-0 z-10">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                            Customer
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                            Service
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                            Date & Time
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($pendingAppointmentsList as $appointment)
                    <tr class="hover:bg-blue-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $appointment->customer_name }}</div>
                            <div class="text-sm text-gray-500">{{ $appointment->phone }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $appointment->service->service_name }}</div>
                            <div class="text-sm text-gray-500">${{ $appointment->service->price }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $appointment->appointment_date->format('M d, Y h:i A') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                            <button onclick="openApproveModal({{ $appointment->id }})" 
                                    class="text-green-600 hover:text-green-900 font-semibold">Approve</button>
                            <button onclick="openRejectModal({{ $appointment->id }})" 
                                    class="text-red-600 hover:text-red-900 font-semibold">Reject</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Approve Modal -->
<div id="approveModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden flex items-center justify-center">
    <div class="bg-white rounded-2xl p-8 max-w-md w-full shadow-lg">
        <h3 class="text-lg font-bold mb-4 text-blue-900">Approve Appointment</h3>
        <form id="approveForm" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Select Staff</label>
                <select name="staff_id" class="mt-1 block w-full rounded-lg border border-gray-300 shadow-sm p-2" required>
                    <option value="">Select Staff</option>
                    @foreach(App\Models\Staff::where('availability', 'available')->get() as $staff)
                        <option value="{{ $staff->id }}">{{ $staff->staff_name }} - {{ $staff->skill }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex justify-end space-x-2">
                <button type="button" onclick="closeApproveModal()" class="bg-gray-500 text-white px-4 py-2 rounded-lg">Cancel</button>
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg">Approve</button>
            </div>
        </form>
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden flex items-center justify-center">
    <div class="bg-white rounded-2xl p-8 max-w-md w-full shadow-lg">
        <h3 class="text-lg font-bold mb-4 text-red-700">Reject Appointment</h3>
        <form id="rejectForm" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Reason for Rejection</label>
                <textarea name="rejection_reason" rows="3" class="mt-1 block w-full rounded-lg border border-gray-300 shadow-sm p-2" required></textarea>
            </div>
            <div class="flex justify-end space-x-2">
                <button type="button" onclick="closeRejectModal()" class="bg-gray-500 text-white px-4 py-2 rounded-lg">Cancel</button>
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg">Reject</button>
            </div>
        </form>
    </div>
</div>

<script>
function openApproveModal(appointmentId) {
    document.getElementById('approveForm').action = `/admin/appointments/${appointmentId}/approve`;
    document.getElementById('approveModal').classList.remove('hidden');
}

function closeApproveModal() {
    document.getElementById('approveModal').classList.add('hidden');
}

function openRejectModal(appointmentId) {
    document.getElementById('rejectForm').action = `/admin/appointments/${appointmentId}/reject`;
    document.getElementById('rejectModal').classList.remove('hidden');
}

function closeRejectModal() {
    document.getElementById('rejectModal').classList.add('hidden');
}
</script>
@endsection
