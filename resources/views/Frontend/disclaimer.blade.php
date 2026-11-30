
@extends('layouts.frontend')

@section('title') Disclaimer | Nextus Global Services @endsection

@section('meta')
    <meta name="description" content="Read the official Disclaimer for Nextus Global Services Pvt Ltd regarding website content, accuracy of information, external links, and liability.">
    <meta name="keywords" content="Nextus Global Services disclaimer, legal disclaimer, website information disclaimer">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://nextusglobalservices.com/disclaimer">
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Disclaimer | Nextus Global Services">
    <meta property="og:description" content="Read the official Disclaimer for Nextus Global Services Pvt Ltd regarding website content, accuracy of information, external links, and liability.">
    <meta property="og:url" content="https://nextusglobalservices.com/disclaimer">
    <meta property="og:site_name" content="Nextus Global Services">
    <meta property="og:locale" content="en_IN">
    <meta property="og:image" content="https://nextusglobalservices.com/frontend/images/my-img/business-service.jpg">
    <meta property="og:image:alt" content="Disclaimer - Nextus Global Services">
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Disclaimer | Nextus Global Services">
    <meta name="twitter:description" content="Read the official Disclaimer for Nextus Global Services Pvt Ltd regarding website content, accuracy of information, external links, and liability.">
    <meta name="twitter:image" content="https://nextusglobalservices.com/frontend/images/my-img/business-service.jpg">
@endsection

@section('content')

<!-- Page Header Section Start -->
<div class="page-header bg-section parallaxie">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-header-box">
                    <h1 class="text-anime-style-3" data-cursor="-opaque">Disclaimer</h1>
                    <nav class="wow fadeInUp">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/">home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Disclaimer</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page Header Section End -->

<style>
    .disclaimer-section {
        font-family: var(--default-font);
        background: #FAFAFA;
        color: var(--text-color);
        padding: 55px 0 80px;
    }

    .disclaimer-container {
        max-width: 1140px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .disclaimer-content {
        background: var(--white-color);
        padding: 45px;
        border-radius: 12px;
        border: 1px solid var(--divider-color);
    }

    .disclaimer-content h2 {
        font-family: var(--accent-font);
        font-weight: 600;
        color: var(--primary-color);
        font-size: 28px;
        margin-bottom: 25px;
    }

    .disclaimer-content p {
        font-size: 16px;
        line-height: 1.9;
        margin-bottom: 22px;
        color: var(--text-color);
        text-align: justify;
    }

    .disclaimer-content p:last-child {
        margin-bottom: 0;
    }

    @media (max-width: 767px) {
        .disclaimer-section {
            padding: 35px 0 50px;
        }

        .disclaimer-content {
            padding: 25px 20px;
        }

        .disclaimer-content h2 {
            font-size: 24px;
        }

        .disclaimer-content p {
            font-size: 15px;
            line-height: 1.8;
            text-align: left;
        }
    }
</style>

<!-- Disclaimer Section Start -->
<section class="disclaimer-section">
    <div class="disclaimer-container">

        <div class="disclaimer-content wow fadeInUp">

            <h2>Disclaimer</h2>

            <p>
                The information contained in Nextus global services Pvt Ltd website is for general information purposes only. The information is provided by Nextus and while we aim to keep the information up-to-date and correct, we make no representations or warranties of any kind, express or implied, about the completeness, accuracy, reliability, suitability or availability with respect to the website or the information, products, or services contained on the website for any purpose. Any dependency you place on such information is therefore strictly at your own risk.
            </p>

            <p>
                In no event will we be liable for any loss or damage including without limitation, indirect or consequential loss or damage, or any loss or damage whatsoever arising from loss of data or in connection with the use of this website.
            </p>

            <p>
                We make every effort to keep the website up and running smoothly. However, Nextus takes no responsibility for and will not be liable for the website being temporarily unavailable due to technical issues beyond our control.
            </p>

        </div>

    </div>
</section>
<!-- Disclaimer Section End -->

@endsection
