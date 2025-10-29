<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\Staff;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with(['user', 'service', 'staff'])->latest()->get();
        return view('admin.appointments.index', compact('appointments'));
    }

    public function create()
    {
        $services = Service::all();
        return view('user.booking', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'service_id' => 'required|exists:services,id',
            'appointment_date' => 'required|date|after:now',
        ]);

        Appointment::create([
            'user_id' => auth()->id(),
            'service_id' => $request->service_id,
            'customer_name' => $request->customer_name,
            'phone' => $request->phone,
            'appointment_date' => $request->appointment_date,
            'status' => 'pending',
        ]);

        return redirect()->route('user.dashboard')->with('success', 'Appointment booked successfully! We will review your request soon.');
    }

    public function approve(Request $request, Appointment $appointment)
    {
        $request->validate([
            'staff_id' => 'required|exists:staff,id',
        ]);

        $appointment->update([
            'staff_id' => $request->staff_id,
            'status' => 'approved',
        ]);

        return back()->with('success', 'Appointment approved successfully! Staff has been assigned.');
    }

    public function reject(Request $request, Appointment $appointment)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $appointment->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

        return back()->with('success', 'Appointment rejected successfully. Customer has been notified.');
    }
}