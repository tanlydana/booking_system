@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Dashboard Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-blue-900 mb-2">Admin Dashboard</h1>
        <p class="text-gray-600">Manage appointments, staff, and services</p>
    </div>
    
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class=" text-white rounded-md shadow-md p-6 border-amber-500 border-2">
            <h3 class="text-lg text-amber-500 font-semibold">Total Appointments</h3>
            <p class="text-3xl text-amber-500 font-bold mt-2">{{ $totalAppointments }}</p>
        </div>
        <div class=" text-white rounded-md shadow-md p-6 border-red-600 border-2">
            <h3 class="text-lg text-red-500 font-semibold ">Pending Appointments</h3>
            <p class="text-3xl text-red-500 font-bold mt-2">{{ $pendingAppointments }}</p>
        </div>
        <div class=" text-white rounded-md shadow-md p-6 border-green-700 border-2">
            <h3 class="text-lg text-green-600 font-semibold">Approved Appointments</h3>
            <p class="text-3xl text-green-600 font-bold mt-2">{{ $approvedAppointments }}</p>
        </div>
        <div class=" text-white rounded-md shadow-md p-6 border-blue-800 border-2">
            <h3 class="text-lg text-blue-900 font-semibold">Total Staff</h3>
            <p class="text-3xl text-blue-900 font-bold mt-2">{{ $totalStaff }}</p>
        </div>
    </div>

    <!-- Pending Appointments Table -->
    <div class="bg-white rounded-md shadow">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-gradient-to-r from-blue-800 to-blue-900 rounded-t-md">
            <h2 class="text-xl font-semibold text-white">Pending Appointments</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50 text-blue-800">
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

                    @if ($pendingAppointmentsList->isEmpty())
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                                No appointments found.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Approve Modal -->
<div id="approveModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-8 max-w-md w-full shadow-lg">
        <h3 class="text-lg font-bold mb-4 text-blue-900">Approve Appointment</h3>
        <form id="approveForm" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Select Staff</label>
                <select name="staff_id" id="approve_staff_id" class="mt-1 block w-full rounded-lg border border-gray-300 shadow-sm p-2" required>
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
<div id="rejectModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-8 max-w-md w-full shadow-lg">
        <h3 class="text-lg font-bold mb-4 text-red-700">Reject Appointment</h3>
        <form id="rejectForm" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Reason for Rejection</label>
                <textarea name="rejection_reason" id="reject_reason" rows="3" class="mt-1 block w-full rounded-lg border border-gray-300 shadow-sm p-2" required></textarea>
            </div>
            <div class="flex justify-end space-x-2">
                <button type="button" onclick="closeRejectModal()" class="bg-gray-500 text-white px-4 py-2 rounded-lg">Cancel</button>
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg">Reject</button>
            </div>
        </form>
    </div>
</div>

<script>
$(document).ready(function() {
    // Approve Form AJAX
    $('#approveForm').on('submit', function(e) {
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
                    text: 'Appointment approved successfully!',
                    timer: 3000,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
                closeApproveModal();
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

    // Reject Form AJAX
    $('#rejectForm').on('submit', function(e) {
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
                    text: 'Appointment rejected successfully!',
                    timer: 3000,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
                closeRejectModal();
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

function openApproveModal(appointmentId) {
    document.getElementById('approveForm').action = `/admin/appointments/${appointmentId}/approve`;
    document.getElementById('approve_staff_id').value = '';
    document.getElementById('approveModal').classList.remove('hidden');
}

function closeApproveModal() {
    document.getElementById('approveModal').classList.add('hidden');
}

function openRejectModal(appointmentId) {
    document.getElementById('rejectForm').action = `/admin/appointments/${appointmentId}/reject`;
    document.getElementById('reject_reason').value = '';
    document.getElementById('rejectModal').classList.remove('hidden');
}

function closeRejectModal() {
    document.getElementById('rejectModal').classList.add('hidden');
}

// Close modals when clicking outside
document.addEventListener('click', function(event) {
    const approveModal = document.getElementById('approveModal');
    const rejectModal = document.getElementById('rejectModal');
    
    if (event.target === approveModal) {
        closeApproveModal();
    }
    if (event.target === rejectModal) {
        closeRejectModal();
    }
});
</script>
@endsection