@extends('layouts.admin')
@section('title') Dashboard | Nextus Global Services @endsection

@section('content')
<div class="container-fluid">
    <!-- Top Welcome Banner -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card w-100 bg-light-primary border-0 shadow-sm overflow-hidden mb-0">
                <div class="card-body p-4 position-relative">
                    <div class="row align-items-center">
                        <div class="col-md-8 col-12">
                            <div class="d-flex align-items-center mb-3">
                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3 shadow-sm" style="width: 50px; height: 50px; font-size: 22px;">
                                    <i class="ti ti-chart-arrows"></i>
                                </div>
                                <div>
                                    <h4 class="fw-bold mb-0 text-dark">
                                        Welcome, {{ Auth::user()->first_name }} {{ Auth::user()->last_name ?? '' }}!
                                    </h4>
                                    <p class="text-muted mb-0 fs-3">
                                        Nextus Global Services &bull; Management Portal &amp; Lead Tracking
                                    </p>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap gap-2 mt-2">
                                <span class="badge bg-primary text-white px-3 py-2 fs-2 fw-semibold">
                                    <i class="ti ti-calendar me-1"></i> {{ date('l, d M Y') }}
                                </span>
                                <span class="badge bg-info text-white px-3 py-2 fs-2 fw-semibold">
                                    <i class="ti ti-activity me-1"></i> Total Leads: {{ $totalContactEnquiries + $totalCareerEnquiries }}
                                </span>
                                <span class="badge bg-success text-white px-3 py-2 fs-2 fw-semibold">
                                    <i class="ti ti-bolt me-1"></i> New Today: {{ $todayContactEnquiries + $todayCareerEnquiries }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4 d-none d-md-block text-end">
                            <img src="/backend/dist/images/backgrounds/welcome-bg.svg" alt="Welcome" class="img-fluid" style="max-height: 110px;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4 Key KPI Metrics Cards -->
    <div class="row g-3 mb-4">
        <!-- Contact Enquiries Card -->
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm border-start border-4 border-primary h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="fs-2 fw-bold text-uppercase text-muted">Contact Enquiries</span>
                        <div class="rounded-circle bg-light-primary text-primary d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                            <i class="ti ti-mail fs-6"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline justify-content-between">
                        <h2 class="fw-bold text-dark mb-0 fs-8">{{ $totalContactEnquiries }}</h2>
                        @if($todayContactEnquiries > 0)
                            <span class="badge bg-light-success text-success fs-2 fw-semibold">+{{ $todayContactEnquiries }} today</span>
                        @else
                            <span class="badge bg-light-secondary text-secondary fs-2">0 today</span>
                        @endif
                    </div>
                    <div class="border-top mt-3 pt-2">
                        <a href="{{ route('admin.enquiries.index') }}" class="text-primary fs-2 fw-semibold text-decoration-none d-inline-flex align-items-center">
                            View All Contact Leads <i class="ti ti-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Career Applications Card -->
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm border-start border-4 border-info h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="fs-2 fw-bold text-uppercase text-muted">Total Careers</span>
                        <div class="rounded-circle bg-light-info text-info d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                            <i class="ti ti-briefcase fs-6"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline justify-content-between">
                        <h2 class="fw-bold text-dark mb-0 fs-8">{{ $totalCareerEnquiries }}</h2>
                        @if($todayCareerEnquiries > 0)
                            <span class="badge bg-light-success text-success fs-2 fw-semibold">+{{ $todayCareerEnquiries }} today</span>
                        @else
                            <span class="badge bg-light-secondary text-secondary fs-2">0 today</span>
                        @endif
                    </div>
                    <div class="border-top mt-3 pt-2">
                        <a href="{{ route('admin.career-enquiries.index') }}" class="text-info fs-2 fw-semibold text-decoration-none d-inline-flex align-items-center">
                            Track Career Leads <i class="ti ti-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Employees Card -->
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm border-start border-4 border-success h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="fs-2 fw-bold text-uppercase text-muted">Total Employees</span>
                        <div class="rounded-circle bg-light-success text-success d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                            <i class="ti ti-user-circle fs-6"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline justify-content-between">
                        <h2 class="fw-bold text-dark mb-0 fs-8">{{ $employees }}</h2>
                        <span class="badge bg-light-success text-success fs-2 fw-semibold">Active Team</span>
                    </div>
                    <div class="border-top mt-3 pt-2">
                        <a href="{{ route('admin.employees.index') }}" class="text-success fs-2 fw-semibold text-decoration-none d-inline-flex align-items-center">
                            Manage Employees <i class="ti ti-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Roles & Access Card -->
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm border-start border-4 border-warning h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="fs-2 fw-bold text-uppercase text-muted">System Roles</span>
                        <div class="rounded-circle bg-light-warning text-warning d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                            <i class="ti ti-user-check fs-6"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline justify-content-between">
                        <h2 class="fw-bold text-dark mb-0 fs-8">{{ $rolesCount }}</h2>
                        <span class="badge bg-light-warning text-warning fs-2 fw-semibold">RBAC Roles</span>
                    </div>
                    <div class="border-top mt-3 pt-2">
                        <a href="{{ route('admin.roles.index') }}" class="text-warning fs-2 fw-semibold text-decoration-none d-inline-flex align-items-center">
                            Roles &amp; Permissions <i class="ti ti-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content: Latest Contact Enquiries & Latest Career Applications -->
    <div class="row g-4 mb-4">
        <!-- Latest Contact Enquiries -->
        <div class="col-xl-6 col-12">
            <div class="card border-0 shadow-sm h-100 mb-0">
                <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <span class="badge bg-primary text-white p-2 rounded-circle me-2">
                            <i class="ti ti-mail fs-4"></i>
                        </span>
                        <div>
                            <h5 class="card-title fw-bold mb-0 text-dark">Latest Contact Enquiries</h5>
                            <small class="text-muted">Direct client leads submitted via contact form</small>
                        </div>
                    </div>
                    <a href="{{ route('admin.enquiries.index') }}" class="btn btn-sm btn-outline-primary">
                        View All
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-muted fs-2 text-uppercase">
                                <tr>
                                    <th class="ps-4">Client / Name</th>
                                    <th>Phone</th>
                                    <th>Date</th>
                                    <th class="text-center pe-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($latestContactEnquiries as $enquiry)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <div class="rounded-circle bg-light-primary text-primary fw-bold d-flex align-items-center justify-content-center me-3" style="width: 36px; height: 36px;">
                                                    {{ strtoupper(substr($enquiry->first_name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <h6 class="fw-semibold text-dark mb-0 fs-3">{{ $enquiry->first_name }} {{ $enquiry->last_name }}</h6>
                                                    <small class="text-muted"><a href="mailto:{{ $enquiry->email }}" class="text-muted text-decoration-none">{{ $enquiry->email }}</a></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="tel:{{ $enquiry->mobile }}" class="text-dark fs-3 text-decoration-none">
                                                {{ $enquiry->mobile }}
                                            </a>
                                        </td>
                                        <td>
                                            <span class="text-muted fs-2">
                                                {{ toIndianDateTime($enquiry->created_at) }}
                                            </span>
                                        </td>
                                        <td class="text-center pe-4">
                                            <a href="{{ route('admin.enquiries.show', ['enquiry' => $enquiry->route_key]) }}" 
                                               class="btn btn-sm btn-light-info text-info modal-one-btn" 
                                               data-entity="enquiries" 
                                               data-title="Contact Enquiry Details" 
                                               data-route-key="{{ $enquiry->route_key }}"
                                               title="View Enquiry">
                                                <i class="ti ti-eye fs-4"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">
                                            <i class="ti ti-inbox fs-8 d-block mb-2 text-muted"></i>
                                            No contact enquiries received yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Latest Career Applications -->
        <div class="col-xl-6 col-12">
            <div class="card border-0 shadow-sm h-100 mb-0">
                <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <span class="badge bg-info text-white p-2 rounded-circle me-2">
                            <i class="ti ti-briefcase fs-4"></i>
                        </span>
                        <div>
                            <h5 class="card-title fw-bold mb-0 text-dark">Latest Career Applications</h5>
                            <small class="text-muted">Job candidate applications from careers page</small>
                        </div>
                    </div>
                    <a href="{{ route('admin.career-enquiries.index') }}" class="btn btn-sm btn-outline-info">
                        View All
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-muted fs-2 text-uppercase">
                                <tr>
                                    <th class="ps-4">Candidate</th>
                                    <th>Department</th>
                                    <th>Location</th>
                                    <th class="text-center pe-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($latestCareerEnquiries as $career)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <div class="rounded-circle bg-light-info text-info fw-bold d-flex align-items-center justify-content-center me-3" style="width: 36px; height: 36px;">
                                                    {{ strtoupper(substr($career->name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <h6 class="fw-semibold text-dark mb-0 fs-3">{{ $career->name }}</h6>
                                                    <small class="text-muted"><a href="mailto:{{ $career->email }}" class="text-muted text-decoration-none">{{ $career->email }}</a></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light-primary text-primary fs-2 fw-semibold px-2 py-1">
                                                {{ $career->department }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-dark fs-2">
                                                <i class="ti ti-map-pin text-muted"></i> {{ $career->location }}
                                            </span>
                                        </td>
                                        <td class="text-center pe-4">
                                            <a href="{{ route('admin.career-enquiries.show', ['career_enquiry' => $career->route_key]) }}" 
                                               class="btn btn-sm btn-light-info text-info modal-one-btn" 
                                               data-entity="career-enquiries" 
                                               data-title="Career Application Details" 
                                               data-route-key="{{ $career->route_key }}"
                                               title="View Candidate">
                                                <i class="ti ti-eye fs-4"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">
                                            <i class="ti ti-briefcase fs-8 d-block mb-2 text-muted"></i>
                                            No career applications received yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Breakdown & Quick Actions -->
    <div class="row g-4">
        <!-- Applications by Department -->
        <div class="col-lg-6 col-12">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3 px-4">
                    <h5 class="card-title fw-bold mb-0 text-dark">
                        <i class="ti ti-chart-pie me-2 text-primary"></i>Career Leads by Department
                    </h5>
                </div>
                <div class="card-body p-4">
                    @if(count($departmentStats) > 0)
                        @foreach($departmentStats as $stat)
                            @php
                                $percent = $totalCareerEnquiries > 0 ? round(($stat->count / $totalCareerEnquiries) * 100) : 0;
                            @endphp
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-semibold text-dark fs-3">{{ $stat->department }}</span>
                                    <span class="text-muted fs-2">{{ $stat->count }} applicants ({{ $percent }}%)</span>
                                </div>
                                <div class="progress" style="height: 7px;">
                                    <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $percent }}%;" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="ti ti-chart-bar fs-7 d-block mb-2"></i>
                            Department stats will populate as candidates submit applications.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Quick Access Shortcuts -->
        <div class="col-lg-6 col-12">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3 px-4">
                    <h5 class="card-title fw-bold mb-0 text-dark">
                        <i class="ti ti-apps me-2 text-info"></i>Quick Management Shortcuts
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <a href="{{ route('admin.enquiries.index') }}" class="p-3 border rounded d-flex align-items-center text-decoration-none text-dark hover-shadow bg-light">
                                <div class="bg-primary text-white p-2 rounded-circle me-3">
                                    <i class="ti ti-mail fs-5"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0 fs-3">Contact Enquiry</h6>
                                    <small class="text-muted">Review incoming leads</small>
                                </div>
                            </a>
                        </div>
                        <div class="col-sm-6">
                            <a href="{{ route('admin.career-enquiries.index') }}" class="p-3 border rounded d-flex align-items-center text-decoration-none text-dark hover-shadow bg-light">
                                <div class="bg-info text-white p-2 rounded-circle me-3">
                                    <i class="ti ti-briefcase fs-5"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0 fs-3">Careers Enquiry</h6>
                                    <small class="text-muted">Screen job applicants</small>
                                </div>
                            </a>
                        </div>
                        <div class="col-sm-6">
                            <a href="{{ route('admin.employees.index') }}" class="p-3 border rounded d-flex align-items-center text-decoration-none text-dark hover-shadow bg-light">
                                <div class="bg-success text-white p-2 rounded-circle me-3">
                                    <i class="ti ti-user-plus fs-5"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0 fs-3">Employees</h6>
                                    <small class="text-muted">Manage staff &amp; teams</small>
                                </div>
                            </a>
                        </div>
                        <div class="col-sm-6">
                            <a href="{{ route('admin.roles.index') }}" class="p-3 border rounded d-flex align-items-center text-decoration-none text-dark hover-shadow bg-light">
                                <div class="bg-warning text-white p-2 rounded-circle me-3">
                                    <i class="ti ti-shield-lock fs-5"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0 fs-3">Roles &amp; Access</h6>
                                    <small class="text-muted">Configure RBAC</small>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
