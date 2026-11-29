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
<section class="career-ty-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-10">

                <div class="career-ty-card wow fadeInUp">

                    <!-- Success Icon -->
                    <div class="career-ty-icon" aria-hidden="true">
                        <svg viewBox="0 0 52 52" xmlns="http://www.w3.org/2000/svg">
                            <circle class="cty-circle" cx="26" cy="26" r="24" fill="none" />
                            <path class="cty-check" fill="none" d="M14 27l8 8 16-17" />
                        </svg>
                    </div>

                    <!-- Heading -->
                    <div class="section-title mb-3">
                        <span class="section-sub-title">Careers Portal</span>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Thank You for Your Application!</h2>
                    </div>

                    <p class="career-ty-text">
                        We have successfully received your application and resume.
                        Our HR recruitment team is currently reviewing submissions, and if your
                        profile matches our requirements, we will reach out to you directly
                        regarding the next steps.
                    </p>

                    <!-- Recruitment process -->
                    <div class="career-ty-steps">
                        <h3 class="career-ty-steps-title">Our hiring process</h3>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="career-ty-step">
                                    <span class="cty-step-number">1</span>
                                    <h4>Profile Screening</h4>
                                    <p>Our HR team reviews your resume and application details.</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="career-ty-step">
                                    <span class="cty-step-number">2</span>
                                    <h4>Interview Rounds</h4>
                                    <p>Shortlisted candidates are contacted to schedule interviews.</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="career-ty-step">
                                    <span class="cty-step-number">3</span>
                                    <h4>Final Decision</h4>
                                    <p>Selected candidates receive an offer and onboarding details.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Note -->
                    <div class="career-ty-note">
                        <strong>Please note:</strong> Only shortlisted candidates will be contacted.
                        Kindly keep an eye on your email and phone for updates.
                    </div>

                    <!-- Actions -->
                    <div class="career-ty-actions">
                        <a class="btn-default" href="/">Back to Homepage</a>
                        
                    </div>

                </div>

            </div>
        </div>
    </div>
</section>

<style>
    .career-ty-section {
        padding: 100px 0;
    }

    .career-ty-card {
        background: #fff;
        border: 1px solid var(--divider-color, #e8e8e8);
        border-radius: 20px;
        padding: 55px 50px;
        text-align: center;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.06);
    }

    /* Animated success icon */
    .career-ty-icon {
        width: 90px;
        height: 90px;
        margin: 0 auto 25px;
        padding: 14px;
        border-radius: 50%;
        background: rgba(40, 167, 69, 0.1);
    }

    .career-ty-icon svg {
        width: 100%;
        height: 100%;
    }

    .cty-circle {
        stroke: #28a745;
        stroke-width: 3;
        stroke-dasharray: 151;
        stroke-dashoffset: 151;
        animation: ctyStroke 0.7s ease forwards;
    }

    .cty-check {
        stroke: #28a745;
        stroke-width: 4;
        stroke-linecap: round;
        stroke-linejoin: round;
        stroke-dasharray: 40;
        stroke-dashoffset: 40;
        animation: ctyStroke 0.4s ease 0.6s forwards;
    }

    @keyframes ctyStroke {
        to { stroke-dashoffset: 0; }
    }

    .career-ty-text {
        max-width: 620px;
        margin: 0 auto 35px;
        font-size: 17px;
        line-height: 1.7;
        color: var(--text-color, #6c757d);
    }

    /* Steps */
    .career-ty-steps {
        border-top: 1px solid var(--divider-color, #e8e8e8);
        padding-top: 35px;
        margin-bottom: 30px;
    }

    .career-ty-steps-title {
        font-size: 20px;
        margin-bottom: 25px;
    }

    .career-ty-step {
        height: 100%;
        padding: 25px 20px;
        border-radius: 14px;
        background: var(--secondary-color, #f7f8fa);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .career-ty-step:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
    }

    .cty-step-number {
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

    .career-ty-step h4 {
        font-size: 18px;
        margin-bottom: 8px;
    }

    .career-ty-step p {
        margin: 0;
        font-size: 14.5px;
        line-height: 1.6;
        color: var(--text-color, #6c757d);
    }

    /* Note */
    .career-ty-note {
        margin-bottom: 35px;
        padding: 16px 22px;
        border-left: 4px solid var(--accent-color, #0d6efd);
        border-radius: 8px;
        background: rgba(13, 110, 253, 0.06);
        font-size: 15px;
        line-height: 1.6;
        text-align: left;
        color: var(--text-color, #6c757d);
    }

    /* Actions */
    .career-ty-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 25px;
        flex-wrap: wrap;
    }

    .career-ty-link {
        font-weight: 500;
        text-decoration: underline;
        text-underline-offset: 4px;
        color: var(--primary-color, inherit);
    }

    .career-ty-link:hover {
        color: var(--accent-color, #0d6efd);
    }

    /* Responsive */
    @media (max-width: 991px) {
        .career-ty-section { padding: 70px 0; }
        .career-ty-card { padding: 45px 30px; }
    }

    @media (max-width: 575px) {
        .career-ty-section { padding: 50px 0; }
        .career-ty-card { padding: 35px 20px; border-radius: 16px; }
        .career-ty-icon { width: 75px; height: 75px; }
        .career-ty-text { font-size: 15.5px; margin-bottom: 28px; }
        .career-ty-note { font-size: 14px; padding: 14px 16px; }
        .career-ty-actions { flex-direction: column; gap: 18px; }
        .career-ty-actions .btn-default { width: 100%; text-align: center; }
    }
</style>
<!-- Career Received Page Content End -->

@endsection