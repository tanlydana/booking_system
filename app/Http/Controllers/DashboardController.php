<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Staff;
use App\Models\User;
use App\Models\Service;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function adminDashboard()
    {
        $totalAppointments = Appointment::count();
        $pendingAppointments = Appointment::where('status', 'pending')->count();
        $approvedAppointments = Appointment::where('status', 'approved')->count();
        $totalStaff = Staff::count();

        $pendingAppointmentsList = Appointment::with(['service', 'user'])
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('admin.dashboard', compact(
            'totalAppointments',
            'pendingAppointments',
            'approvedAppointments',
            'totalStaff',
            'pendingAppointmentsList'
        ));
    }

    public function userDashboard()
    {
        $services = Service::all();
        $userAppointments = Appointment::with('service')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('user.dashboard', compact('services', 'userAppointments'));
    }
}