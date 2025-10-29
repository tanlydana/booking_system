@extends('layouts.app')

@section('content')
<div class="w-full px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-blue-900">Role Management</h1>
        <p class="text-gray-600 mt-2">Manage user roles, promote or demote users easily.</p>
    </div>

    <div class="bg-white rounded-t-md shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center rounded-t-md bg-gradient-to-r from-blue-800 to-blue-900">
            <h2 class="text-xl font-semibold text-white">All Users</h2>
            <span class="text-sm text-white">Total: {{ $users->count() }}</span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Username</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Role</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($users as $user)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $user->username }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $user->email }}</td>
                        <td class="px-6 py-4 text-sm">
                            @if($user->isAdmin())
                                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-medium">Admin</span>
                            @else
                                <span class="bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-xs font-medium">User</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <select onchange="updateRole({{ $user->id }}, this.value)"
                                    class="border border-gray-300 rounded-md p-2 ml-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
                                <option value="0" {{ !$user->isAdmin() ? 'selected' : '' }}>User</option>
                                <option value="1" {{ $user->isAdmin() ? 'selected' : '' }}>Admin</option>
                            </select>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function updateRole(userId, role) {
    $.ajax({
        url: `/admin/roles/${userId}`,
        type: 'PUT',
        data: { role },
        success: function(response) {
            Swal.fire({
                icon: 'success',
                title: 'Updated!',
                text: response.message,
                toast: true,
                timer: 2000,
                position: 'top-end',
                showConfirmButton: false
            });
            setTimeout(() => location.reload(), 1000);
        },
        error: function(xhr) {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: xhr.responseJSON?.message || 'Something went wrong!',
                toast: true,
                position: 'top-end'
            });
        }
    });
}
</script>
@endsection
