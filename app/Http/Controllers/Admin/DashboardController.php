<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\User;
use App\Models\Employee;
use App\Models\Enquiry;
use App\Models\CareerEnquiry;
use App\Models\Role;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $today = Carbon::today();

        // Key Counts
        $totalContactEnquiries = Enquiry::count();
        $todayContactEnquiries = Enquiry::whereDate('created_at', $today)->count();

        $totalCareerEnquiries = CareerEnquiry::count();
        $todayCareerEnquiries = CareerEnquiry::whereDate('created_at', $today)->count();

        $employees = Employee::count();
        $rolesCount = Role::count();

        // Latest Enquiries (Leads)
        $latestContactEnquiries = Enquiry::latest()->take(5)->get();
        $latestCareerEnquiries = CareerEnquiry::latest()->take(5)->get();

        // Department breakdown for careers
        $departmentStats = CareerEnquiry::select('department', \DB::raw('count(*) as count'))
            ->groupBy('department')
            ->orderByDesc('count')
            ->take(5)
            ->get();

        return view('Admin.Dashboard.index', compact(
            'totalContactEnquiries',
            'todayContactEnquiries',
            'totalCareerEnquiries',
            'todayCareerEnquiries',
            'employees',
            'rolesCount',
            'latestContactEnquiries',
            'latestCareerEnquiries',
            'departmentStats'
        ));
    }
}
