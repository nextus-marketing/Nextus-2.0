@extends('layouts.frontend')
@section('title') Application Received | Nextus Global Services @endsection
@section('content')

<!-- Page Header Section Start -->
<div class="page-header bg-section parallaxie">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-header-box">
                    <h1 class="text-anime-style-3" data-cursor="-opaque">Application Received</h1>
                    <nav class="wow fadeInUp">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/">home</a></li>
                            <li class="breadcrumb-item"><a href="/careers">careers</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Application Received</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page Header Section End -->

<!-- Career Received Page Content Start -->
<div class="error-page py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="error-page-image wow fadeInUp mb-4">
                    <img src="/frontend/images/my-img/career-thankyou.avif" alt="Application Received" class="img-fluid" style="max-height: 280px; object-fit: contain;">
                </div>
                <div class="error-page-content">
                    <div class="section-title mb-3">
                        <span class="section-sub-title wow fadeInUp">Careers Portal</span>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Thank You for Your Application!</h2>
                    </div>
                    <div class="error-page-content-body">
                        <p class="wow fadeInUp fs-5 text-muted mb-4" data-wow-delay="0.2s">
                            We have successfully received your career application and uploaded resume at <strong>hr@nextusglobalservices.com</strong>. Our HR recruitment team is currently reviewing submissions. If your profile matches our requirements, we will reach out to you directly for the next interview rounds.
                        </p>
                        <div class="d-flex justify-content-center gap-3 flex-wrap">
                           
                            <a class="btn-default wow fadeInUp" data-wow-delay="0.5s" href="/">Back to Homepage</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Career Received Page Content End -->

@endsection
