<div class="row align-items-center">
    <div class="col-lg-12">
        <ul class="list-unstyled mb-4">
            <li class="d-flex align-items-center gap-3 mb-3">
                <i class="ti ti-user text-dark fs-6"></i>
                <h6 class="fs-4 fw-semibold mb-0">{{ $careerEnquiry->name }}</h6>
            </li>
            <li class="d-flex align-items-center gap-3 mb-3">
                <i class="ti ti-briefcase text-dark fs-6"></i>
                <span class="badge bg-primary fs-3">{{ $careerEnquiry->department }}</span>
            </li>
            <li class="d-flex align-items-center gap-3 mb-3">
                <i class="ti ti-mail text-dark fs-6"></i>
                <h6 class="fs-4 fw-semibold mb-0">
                    <a href="mailto:{{ $careerEnquiry->email }}">{{ $careerEnquiry->email }}</a>
                </h6>
            </li>
            <li class="d-flex align-items-center gap-3 mb-3">
                <i class="ti ti-phone text-dark fs-6"></i>
                <h6 class="fs-4 fw-semibold mb-0">
                    <a href="tel:{{ $careerEnquiry->phone }}">{{ $careerEnquiry->phone }}</a>
                </h6>
            </li>
            <li class="d-flex align-items-center gap-3 mb-3">
                <i class="ti ti-map-pin text-dark fs-6"></i>
                <h6 class="fs-4 fw-semibold mb-0">{{ $careerEnquiry->location }}</h6>
            </li>
            <li class="d-flex align-items-center gap-3 mb-3">
                <i class="ti ti-clock text-dark fs-6"></i>
                <h6 class="fs-4 fw-semibold mb-0">{{ toIndianDateTime($careerEnquiry->created_at) }}</h6>
            </li>
            @if($careerEnquiry->resume)
            <li class="d-flex align-items-center gap-3 mb-3">
                <i class="ti ti-file-text text-primary fs-6"></i>
                <div class="d-flex align-items-center gap-2">
                    <span class="fw-semibold">Resume:</span>
                    <a href="{{ asset('uploads/resumes/' . $careerEnquiry->resume) }}" target="_blank" class="btn btn-sm btn-primary">
                        <i class="ti ti-download me-1"></i> View / Download Resume ({{ $careerEnquiry->resume }})
                    </a>
                </div>
            </li>
            @else
            <li class="d-flex align-items-center gap-3 mb-3">
                <i class="ti ti-file-text text-muted fs-6"></i>
                <span class="text-muted">No resume uploaded.</span>
            </li>
            @endif
        </ul>
    </div>
</div>
<div class="row align-items-center">
    <div class="col-12">
        <h5 class="fw-semibold">Candidate Message / Experience:</h5>
        <div class="p-3 bg-light rounded mt-2 border">
            <p class="mb-0 text-dark">{{ $careerEnquiry->message ?: 'No additional message provided.' }}</p>
        </div>
    </div>
</div>
