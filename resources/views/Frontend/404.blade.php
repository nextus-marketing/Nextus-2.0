@extends('layouts.frontend')
@section('title') 404 Page Not Found | Nextus Global Services @endsection
@section('content')

<!-- Page Header Section Start -->
<div class="page-header bg-section parallaxie">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-header-box">
                    <h1 class="text-anime-style-3" data-cursor="-opaque">404 Error</h1>
                    <nav class="wow fadeInUp">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/">home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">404 Error</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page Header Section End -->

<!-- 404 Page Content Start -->
<div class="error-page py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="error-page-image wow fadeInUp mb-4">
                    <img src="/frontend/images/404-error-img.png" alt="404 Page Not Found" class="img-fluid" style="max-height: 320px; object-fit: contain;">
                </div>
                <div class="error-page-content">
                    <div class="section-title mb-3">
                        <span class="section-sub-title wow fadeInUp">Error 404</span>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Oops! Page Not Found</h2>
                    </div>
                    <div class="error-page-content-body">
                        <p class="wow fadeInUp fs-5 text-muted mb-4" data-wow-delay="0.2s">
                            The page you are looking for might have been removed, had its name changed, or is temporarily unavailable. Please check the URL or use the buttons below to navigate back.
                        </p>
                        <div class="d-flex justify-content-center gap-3 flex-wrap">
                            <a class="btn-default wow fadeInUp" data-wow-delay="0.4s" href="/">Back to Homepage</a>
                            <a class="btn-default wow fadeInUp" data-wow-delay="0.5s" href="/contact">Contact Support</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- 404 Page Content End -->

@endsection
