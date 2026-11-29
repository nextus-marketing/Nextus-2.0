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
<section class="thankyou-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-10">

                <div class="thankyou-card wow fadeInUp">

                    <!-- Success Icon -->
                    <div class="thankyou-icon" aria-hidden="true">
                        <svg viewBox="0 0 52 52" xmlns="http://www.w3.org/2000/svg">
                            <circle class="ty-circle" cx="26" cy="26" r="24" fill="none" />
                            <path class="ty-check" fill="none" d="M14 27l8 8 16-17" />
                        </svg>
                    </div>

                    <!-- Heading -->
                    <div class="section-title mb-3">
                        <span class="section-sub-title">Inquiry Received</span>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Thank You for Reaching Out!</h2>
                    </div>

                    <p class="thankyou-text">
                        Your message has been sent successfully to
                        <strong>hr@nextusglobalservices.com</strong>.
                        A confirmation has also been sent to your email address.
                    </p>

                    <!-- Actions -->
                    <div class="thankyou-actions">
                        <a class="btn-default" href="/">Back to Homepage</a>
                        <a class="thankyou-link" href="mailto:hr@nextusglobalservices.com">
                            Email us directly
                        </a>
                    </div>

                </div>

            </div>
        </div>
    </div>
</section>

<style>
    .thankyou-section {
        padding: 100px 0;
    }

    .thankyou-card {
        background: #fff;
        border: 1px solid var(--divider-color, #e8e8e8);
        border-radius: 20px;
        padding: 55px 50px;
        text-align: center;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.06);
    }

    /* Animated success icon */
    .thankyou-icon {
        width: 90px;
        height: 90px;
        margin: 0 auto 25px;
        padding: 14px;
        border-radius: 50%;
        background: rgba(40, 167, 69, 0.1);
    }

    .thankyou-icon svg {
        width: 100%;
        height: 100%;
    }

    .ty-circle {
        stroke: #28a745;
        stroke-width: 3;
        stroke-dasharray: 151;
        stroke-dashoffset: 151;
        animation: tyStroke 0.7s ease forwards;
    }

    .ty-check {
        stroke: #28a745;
        stroke-width: 4;
        stroke-linecap: round;
        stroke-linejoin: round;
        stroke-dasharray: 40;
        stroke-dashoffset: 40;
        animation: tyStroke 0.4s ease 0.6s forwards;
    }

    @keyframes tyStroke {
        to { stroke-dashoffset: 0; }
    }

    .thankyou-text {
        max-width: 600px;
        margin: 0 auto 35px;
        font-size: 17px;
        line-height: 1.7;
        color: var(--text-color, #6c757d);
        word-break: break-word;
    }

    /* Steps */
    .thankyou-steps {
        border-top: 1px solid var(--divider-color, #e8e8e8);
        padding-top: 35px;
        margin-bottom: 35px;
    }

    .thankyou-steps-title {
        font-size: 20px;
        margin-bottom: 25px;
    }

    .thankyou-step {
        height: 100%;
        padding: 25px 20px;
        border-radius: 14px;
        background: var(--secondary-color, #f7f8fa);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .thankyou-step:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
    }

    .step-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        margin-bottom: 14px;
        border-radius: 50%;
        background: var(--accent-color, #0d6efd);
        color: #fff;
        font-weight: 600;
    }

    .thankyou-step h4 {
        font-size: 18px;
        margin-bottom: 8px;
    }

    .thankyou-step p {
        margin: 0;
        font-size: 14.5px;
        line-height: 1.6;
        color: var(--text-color, #6c757d);
    }

    /* Actions */
    .thankyou-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 25px;
        flex-wrap: wrap;
    }

    .thankyou-link {
        font-weight: 500;
        text-decoration: underline;
        text-underline-offset: 4px;
        color: var(--primary-color, inherit);
    }

    .thankyou-link:hover {
        color: var(--accent-color, #0d6efd);
    }

    /* Responsive */
    @media (max-width: 991px) {
        .thankyou-section { padding: 70px 0; }
        .thankyou-card { padding: 45px 30px; }
    }

    @media (max-width: 575px) {
        .thankyou-section { padding: 50px 0; }
        .thankyou-card { padding: 35px 20px; border-radius: 16px; }
        .thankyou-icon { width: 75px; height: 75px; }
        .thankyou-text { font-size: 15.5px; margin-bottom: 28px; }
        .thankyou-actions { flex-direction: column; gap: 18px; }
        .thankyou-actions .btn-default { width: 100%; text-align: center; }
    }
</style>
<!-- Thank You Page Content End -->

@endsection