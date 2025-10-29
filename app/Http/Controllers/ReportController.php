<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\User;
use App\Models\Service;
use App\Models\Staff;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Date range filters (default to last 30 days)
        $startDate = $request->get('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));

        // Customer appointments for the table
        $customerAppointments = Appointment::with(['user', 'service', 'staff'])
            ->where('status', 'approved')
            ->whereBetween('appointment_date', [$startDate, $endDate . ' 23:59:59'])
            ->latest()
            ->get();

        return view('admin.reports.index', compact(
            'customerAppointments',
            'startDate',
            'endDate'
        ));
    }

    public function export(Request $request)
    {
        $startDate = $request->get('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));

        $appointments = Appointment::with(['user', 'service', 'staff'])
            ->where('status', 'approved')
            ->whereBetween('appointment_date', [$startDate, $endDate . ' 23:59:59'])
            ->get();

        $fileName = 'reports-' . $startDate . '-to-' . $endDate . '.csv';
        
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Customer Name', 'Email', 'Service', 'Staff', 'Date', 'Price', 'Status'];

        $callback = function() use($appointments, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($appointments as $appointment) {
                $row = [
                    $appointment->customer_name,
                    $appointment->user->email,
                    $appointment->service->service_name,
                    $appointment->staff ? $appointment->staff->staff_name : 'N/A',
                    $appointment->appointment_date->format('Y-m-d H:i'),
                    '$' . number_format($appointment->service->price, 2),
                    ucfirst($appointment->status)
                ];

                fputcsv($file, $row);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}