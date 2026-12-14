<?php

namespace App\Http\Controllers\Admin;

use App\Models\CareerEnquiry;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class CareerEnquiryController extends Controller
{
    public function index()
    {
        return view('Admin.CareerEnquiries.index');
    }

    public function data(Request $request)
    {
        $query = CareerEnquiry::where('id', '!=', 0)
            ->latest('created_at')
            ->latest('id'); // tie-breaker for rows created in the same second

        return DataTables::eloquent($query)
            ->editColumn('datetime', function ($career) {
                return toIndianDateTime($career->created_at);
            })
            ->editColumn('name', function ($career) {
                return $career->name;
            })
            ->editColumn('email', function ($career) {
                return $career->email;
            })
            ->editColumn('phone', function ($career) {
                return $career->phone;
            })
            ->editColumn('department', function ($career) {
                return '<span class="badge bg-primary fs-2">' . htmlspecialchars($career->department) . '</span>';
            })
            ->editColumn('location', function ($career) {
                return $career->location;
            })
            ->editColumn('resume', function ($career) {
                if ($career->resume) {
                    $url = asset('uploads/resumes/' . $career->resume);
                    return '<a href="' . $url . '" target="_blank" class="btn btn-sm btn-primary py-1 px-2 fs-2"><i class="ti ti-file-text me-1"></i> View Resume</a>';
                }
                return '<span class="badge bg-light-secondary text-secondary fs-1">No Resume</span>';
            })
            ->editColumn('message', function ($career) {
                return mb_strimwidth($career->message ?? '', 0, 80, '...');
            })
            ->addColumn('action', function ($career) {
                $show = '<a href="' . route('admin.career-enquiries.show', ['career_enquiry' => $career->route_key]) . '" class="badge bg-info fs-1 modal-one-btn" data-entity="career-enquiries" data-title="Career Application" data-route-key="' . $career->route_key . '"><i class="fa fa-eye"></i></a>';
                return $show;
            })
            ->addIndexColumn()
            ->rawColumns(['datetime', 'name', 'email', 'phone', 'department', 'location', 'resume', 'message', 'action'])
            ->setRowId('id')
            ->make(true);
    }

    public function list()
    {
        $careers = CareerEnquiry::latest('created_at')->latest('id')->get();
        return response()->json([
            'status' => 'success',
            'list' => $careers
        ], 200);
    }

    public function show(CareerEnquiry $careerEnquiry)
    {
        return view('Admin.CareerEnquiries.show', compact('careerEnquiry'));
    }

    public function destroy(CareerEnquiry $careerEnquiry)
    {
        $careerEnquiry->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Application deleted successfully'
        ]);
    }
}