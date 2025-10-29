<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index()
    {
        $staff = Staff::latest()->get();
        return view('admin.staff.index', compact('staff'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'staff_name' => 'required|string|max:255',
            'skill' => 'required|string|max:255',
            'availability' => 'required|in:available,unavailable',
        ]);

        Staff::create($request->all());

        return back()->with('success', 'Staff created successfully!');
    }

    public function update(Request $request, Staff $staff)
    {
        $request->validate([
            'staff_name' => 'required|string|max:255',
            'skill' => 'required|string|max:255',
            'availability' => 'required|in:available,unavailable',
        ]);

        $staff->update($request->all());

        return back()->with('success', 'Staff updated successfully!');
    }

    public function destroy(Staff $staff)
    {
        $staff->delete();
        
        return request()->ajax() 
            ? response()->json(['success' => true, 'message' => 'Staff member deleted successfully!'])
            : redirect()->back()->with('success', 'Staff member deleted successfully!');
    }
}