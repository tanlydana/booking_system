@extends('layouts.app')

@section('content')
<div class="h-auto bg-gradient-to-br from-gray-50 to-blue-50 py-8">
    <div class="container mx-auto px-4">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-blue-900 mb-2">User Dashboard</h1>
            <p class="text-gray-600">Manage your appointments and book new services</p>
        </div>
        
        <div class="grid grid-cols-1 gap-8">
            <!-- Booking Form - Takes 2 columns on large screens -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-900 to-blue-800 px-8 py-6">
                        <div class="flex items-center">
                            <div class="p-3 bg-amber-500 rounded-lg mr-4">
                                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-white">Book an Appointment</h2>
                                <p class="text-blue-100 text-sm">Fill in the details to schedule your visit</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-8">
                        <form action="{{ route('booking.store') }}" method="POST">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label for="customer_name" class="block text-sm font-semibold text-gray-700">
                                        <span class="flex items-center">
                                            <svg class="h-4 w-4 mr-2 text-blue-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                            Full Name
                                        </span>
                                    </label>
                                    <input 
                                        type="text" 
                                        name="customer_name" 
                                        id="customer_name" 
                                        required
                                        value="{{ auth()->user()->username }}"
                                        class="block w-full rounded-lg border border-gray-300 bg-white shadow-sm 
                                                focus:border-amber-500 focus:ring-amber-500 transition-colors 
                                                px-4 py-3"
                                        >

                                </div>
                                
                                <div class="space-y-2">
                                    <label for="phone" class="block text-sm font-semibold text-gray-700">
                                        <span class="flex items-center">
                                            <svg class="h-4 w-4 mr-2 text-blue-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                            </svg>
                                            Phone Number
                                        </span>
                                    </label>
                                    <input type="tel" name="phone" id="phone" required
                                        class="block w-full rounded-lg border border-gray-300 bg-white shadow-sm 
                                                focus:border-amber-500 focus:ring-amber-500 transition-colors 
                                                px-4 py-3"                                           placeholder="Enter your phone number">
                                </div>
                                
                                <div class="space-y-2">
                                    <label for="service_id" class="block text-sm font-semibold text-gray-700">
                                        <span class="flex items-center">
                                            <svg class="h-4 w-4 mr-2 text-blue-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0-5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z" />
                                            </svg>
                                            Service
                                        </span>
                                    </label>
                                        <select 
                                        name="service_id" 
                                        id="service_id" 
                                        required
                                        class="block w-full rounded-lg border border-gray-300 bg-white shadow-sm 
                                            focus:border-amber-500 focus:ring-amber-500 transition-colors 
                                            px-3 py-3"
                                            >
                                        <option value="">Select a Service</option>
                                        @foreach($services as $service)
                                            <option value="{{ $service->id }}">
                                            {{ $service->service_name }} - ${{ $service->price }} ({{ $service->duration }} mins)
                                            </option>
                                        @endforeach
                                        </select>

                                </div>
                                
                                <div class="space-y-2">
                                <label for="appointment_date" class="block text-sm font-semibold text-gray-700">
                                    <span class="flex items-center">
                                    <svg 
                                        class="h-4 w-4 mr-2 text-blue-900" 
                                        fill="none" 
                                        stroke="currentColor" 
                                        viewBox="0 0 24 24"
                                    >
                                        <path 
                                        stroke-linecap="round" 
                                        stroke-linejoin="round" 
                                        stroke-width="2" 
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" 
                                        />
                                    </svg>
                                    Date & Time
                                    </span>
                                </label>

                                <input 
                                    type="datetime-local" 
                                    name="appointment_date" 
                                    id="appointment_date" 
                                    required
                                    min="{{ now()->format('Y-m-d\TH:i') }}"
                                    class="block w-full rounded-lg border border-gray-300 bg-white shadow-sm 
                                        focus:border-amber-500 focus:ring-amber-500 transition-colors 
                                        px-4 py-3"
                                >
                                </div>
                            </div>
                            
                            <div class="mt-8 flex justify-end">
                                <button type="submit" 
                                        class="bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-white px-8 py-3 rounded-lg font-semibold shadow-lg  flex items-center">
                                    <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Book Appointment
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>


        </div>

        <!-- User's Appointments -->
        <div class="mt-8 bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-900 to-blue-800 px-8 py-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="p-3 bg-amber-500 rounded-lg mr-4">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-white">My Appointments</h2>
                            <p class="text-blue-100 text-sm">View and track all your bookings</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                Service
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                Date & Time
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                Status
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                Price
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($userAppointments as $appointment)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="p-2 bg-blue-100 rounded-lg mr-3">
                                        <svg class="h-5 w-5 text-blue-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0-5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z" />
                                        </svg>
                                    </div>
                                    <div class="text-sm font-semibold text-gray-900">{{ $appointment->service->service_name }}</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center text-sm text-gray-700">
                                    <svg class="h-4 w-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    {{ $appointment->appointment_date->format('M d, Y h:i A') }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1.5 inline-flex items-center text-xs font-bold rounded-full 
                                    @if($appointment->status == 'approved') bg-green-100 text-green-800
                                    @elseif($appointment->status == 'rejected') bg-red-100 text-red-800
                                    @else bg-yellow-100 text-yellow-800 @endif">
                                    @if($appointment->status == 'approved')
                                        <svg class="h-3 w-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                    @elseif($appointment->status == 'rejected')
                                        <svg class="h-3 w-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                        </svg>
                                    @else
                                        <svg class="h-3 w-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                                        </svg>
                                    @endif
                                    {{ ucfirst($appointment->status) }}
                                </span>
                                @if($appointment->status == 'rejected' && $appointment->rejection_reason)
                                    <div class="flex items-start mt-2 p-2 bg-red-50 rounded-lg border border-red-100">
                                        <svg class="h-4 w-4 text-red-500 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span class="text-xs text-red-700">{{ $appointment->rejection_reason }}</span>
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-bold text-gray-900 flex items-center">
                                    <span class="text-amber-500 text-lg">$</span>
                                    <span class="ml-1">{{ $appointment->service->price }}</span>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="p-4 bg-gray-100 rounded-full mb-4">
                                        <svg class="h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                        </svg>
                                    </div>
                                    <p class="text-gray-500 font-medium">No appointments found</p>
                                    <p class="text-sm text-gray-400 mt-1">Book your first appointment above to get started</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection