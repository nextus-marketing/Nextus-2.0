@extends('layouts.frontend')
@section('title') Thank You | Nextus Global Services @endsection
@section('content')

<!-- Page Header Section Start -->
<div class="page-header bg-section parallaxie">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-header-box">
                    <h1 class="text-anime-style-3" data-cursor="-opaque">Thank You</h1>
                    <nav class="wow fadeInUp">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/">home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Thank You</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page Header Section End -->

<!-- Thank You Page Content Start -->
<div class="error-page py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="error-page-image wow fadeInUp mb-4">
                    <img src="/frontend/images/my-img/email-thankyou.avif" alt="Thank You" class="img-fluid" style="max-height: 280px; object-fit: contain;">
                </div>
                <div class="error-page-content">
                    <div class="section-title mb-3">
                        <span class="section-sub-title wow fadeInUp">Inquiry Received</span>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Thank You for Reaching Out!</h2>
                    </div>
                    <div class="error-page-content-body">
                        <p class="wow fadeInUp fs-5 text-muted mb-4" data-wow-delay="0.2s">
                            Your message has been sent successfully to <strong>hr@nextusglobalservices.com</strong>. One of our business consultants will review your enquiry and get back to you shortly. A confirmation has also been sent to your email.
                        </p>
                        <div class="d-flex justify-content-center gap-3 flex-wrap">
                            <a class="btn-default wow fadeInUp" data-wow-delay="0.4s" href="/">Back to Homepage</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Thank You Page Content End -->

@endsection
