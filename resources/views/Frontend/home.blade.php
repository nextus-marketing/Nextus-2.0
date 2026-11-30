@extends('layouts.frontend')
@section('title') Nextus Global Services | Empowering Business Growth @endsection
@section('meta')
    <meta name="description" content="Nextus Global Services Pvt Ltd delivers scalable BPO, customer support, inbound & outbound calling, back-office operations, CRM management, and digital marketing solutions.">
    <meta name="keywords" content="Nextus Global Services, BPO services India, customer support outsourcing, inbound outbound call center, back office operations, digital marketing, CRM solutions, Kalyan">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://nextusglobalservices.com/">
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Nextus Global Services | Empowering Business Growth">
    <meta property="og:description" content="Nextus Global Services Pvt Ltd delivers scalable BPO, customer support, inbound & outbound calling, back-office operations, CRM management, and digital marketing solutions.">
    <meta property="og:url" content="https://nextusglobalservices.com/">
    <meta property="og:site_name" content="Nextus Global Services">
    <meta property="og:locale" content="en_IN">
    <meta property="og:image" content="https://nextusglobalservices.com/frontend/images/my-img/business-service.jpg">
    <meta property="og:image:alt" content="Nextus Global Services - Empowering Business Growth">
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Nextus Global Services | Empowering Business Growth">
    <meta name="twitter:description" content="Nextus Global Services Pvt Ltd delivers scalable BPO, customer support, inbound & outbound calling, back-office operations, CRM management, and digital marketing solutions.">
    <meta name="twitter:image" content="https://nextusglobalservices.com/frontend/images/my-img/business-service.jpg">
@endsection
@section('content')

    <style>
    /* ===== HERO BANNER FIX ===== */
    .hero-royal {
        position: relative;
        display: flex !important;
        flex-direction: column !important;
        justify-content: center !important;
        min-height: 100vh !important;
        height: auto !important;
        /* top padding clears the fixed header (~180px) + breathing room */
        padding: 230px 0 0 !important;
        box-sizing: border-box !important;
    }

    /* Left-to-right dark overlay so text never fights with the faces */
    .hero-royal::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg,
            rgba(8, 14, 24, .78) 0%,
            rgba(8, 14, 24, .55) 40%,
            rgba(8, 14, 24, 0) 75%);
        pointer-events: none;
        z-index: 0;
    }

    /* Proper container: centered, with side spacing */
    .hero-royal .container {
        position: relative;
        z-index: 1;
        width: 100% !important;
        max-width: 1600px !important;
        margin: 0 auto !important;
        padding-left: 80px !important;
        padding-right: 80px !important;
    }

    .hero-royal .row {
        margin-left: 0 !important;
        margin-right: 0 !important;
        align-items: center !important;
    }

    .hero-royal .row > [class*="col-"] {
        padding-left: 0 !important;
        padding-right: 0 !important;
    }

    /* Text block */
    .hero-content-royal {
        margin: 0 0 70px !important;
        text-align: left;
    }

    .hero-content-royal .section-sub-title {
        display: inline-block;
        margin-bottom: 18px;
    }

    .hero-content-royal h1 {
        margin-bottom: 24px;
        font-size: clamp(40px, 5vw, 76px);
        line-height: 1.1;
    }

    .hero-content-royal p {
        max-width: 620px;
        margin-bottom: 0;
        line-height: 1.7;
    }

    /* Buttons */
    .hero-content-btn-royal {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 18px;
        margin-top: 36px;
    }

    .hero-content-btn-royal .btn-default {
        margin: 0 !important;
    }

    /* Bottom info list: evenly spaced, wraps cleanly */
    .hero-info-list-royal {
        margin: 0 !important;
        padding: 30px 0 40px !important;
        border-top: 1px solid rgba(255, 255, 255, .15);
    }

    .hero-info-list-royal ul {
        display: flex !important;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 18px 40px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .hero-info-list-royal ul li {
        margin: 0 !important;
        white-space: nowrap;
    }

    /* Tablet */
    @media (max-width: 1199.98px) {
        .hero-royal .container {
            padding-left: 50px !important;
            padding-right: 50px !important;
        }
    }

    @media (max-width: 991.98px) {
        .hero-royal {
            min-height: auto !important;
            padding-top: 150px !important;
        }
        .hero-royal::after {
            background: rgba(8, 14, 24, .65);
        }
        .hero-royal .container {
            padding-left: 30px !important;
            padding-right: 30px !important;
        }
        .hero-content-royal {
            margin-bottom: 45px !important;
        }
        .hero-info-list-royal ul {
            justify-content: flex-start;
        }
    }

    /* Mobile */
    @media (max-width: 575.98px) {
        .hero-royal {
            padding-top: 130px !important;
        }
        .hero-royal .container {
            padding-left: 20px !important;
            padding-right: 20px !important;
        }
        .hero-content-btn-royal {
            flex-direction: column;
            align-items: stretch;
        }
        .hero-content-btn-royal .btn-default {
            text-align: center;
        }
        .hero-info-list-royal ul {
            flex-direction: column;
            align-items: flex-start;
        }
        .hero-info-list-royal ul li {
            white-space: normal;
        }
    }
    </style>

    <!-- Hero Section Start -->
    <div class="hero-royal dark-section parallaxie">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-7">
                    <!-- Hero Content Start -->
                    <div class="hero-content-royal">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <span class="section-sub-title wow fadeInUp">Delivering Innovation, Driving Success</span>
                            <h1 class="text-anime-style-3" data-cursor="-opaque">Driven To Spark Globally</h1>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">Developing and Optimizing all customer experience aspects to the highest standards. We inspire creativity and insight into how work is performed and delivered to boost customer growth.</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- Hero Content Button Start -->
                        <div class="hero-content-btn-royal wow fadeInUp" data-wow-delay="0.4s">
                            <a href="/contact" class="btn-default">Get Expert Consultation</a>
                            <a href="/services" class="btn-default btn-transparent">Explore Our Services</a>
                        </div>
                        <!-- Hero Content Button End -->
                    </div>
                    <!-- Hero Content End -->
                </div>

                <div class="col-lg-12">
                    <!-- Hero Info List Start -->
                    <div class="hero-info-list-royal wow fadeInUp" data-wow-delay="0.2s">
                        <ul>
                            <li>Customer-Centric Solutions</li>
                            <li>Operational Excellence</li>
                            <li>Technology-Driven Services</li>
                            <li>Seamless Business Support</li>
                        </ul>
                    </div>
                    <!-- Hero Info List End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Hero Section End -->


<!-- What We Do Section Start -->
<div class="what-we-do-royal bg-section">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-xl-6">
                <!-- What We Image Box Start -->
                <div class="what-we-image-box-royal wow fadeInUp" data-wow-delay="0.2s">

                    <div class="what-we-image-royal box-1">
                        <figure class="image-anime">
                            <img src="/frontend/images/what-we-img-1-royal.jpg" alt="Nextus Global Services">
                        </figure>

                        <div class="get-in-touch-circle-royal">
                            <a href="/contact">
                                <img src="/frontend/images/get-in-touch-circle.svg" alt="">
                            </a>
                        </div>
                    </div>

                    <div class="what-we-image-royal box-2">
                        <figure class="image-anime">
                            <img src="/frontend/images/what-we-img-2-royal.jpg" alt="Business Solutions">
                        </figure>
                    </div>

                </div>
                <!-- What We Image Box End -->
            </div>

            <div class="col-xl-6">
                <!-- What We Do Content Start -->
                <div class="what-we-do-content-royal">

                    <!-- Section Title Start -->
                    <div class="section-title">
                        <span class="section-sub-title wow fadeInUp">Who We Are</span>

                        <h2 class="text-anime-style-3" data-cursor="-opaque">
                            Welcome to Nextus Global Services.
                        </h2>

                        <p class="wow fadeInUp" data-wow-delay="0.2s">
                            Nextus Global Services is a forward-looking professional
                            services and BPO firm based in Kalyan, Maharashtra,
                            dedicated to delivering transformative business results
                            for global clients through innovative solutions,
                            operational excellence, and customer-focused services.
                        </p>
                    </div>
                    <!-- Section Title End -->

                    <!-- What We List Start -->
                    <div class="what-we-list-royal wow fadeInUp" data-wow-delay="0.4s">
                        <ul>
                            <li>
                                <i class="fa-solid fa-headset"></i>
                                Customer & Contact Center Services
                            </li>
                            <li>
                                <i class="fa-solid fa-users"></i>
                                HR & Recruitment Process Outsourcing
                            </li>
                            <li>
                                <i class="fa-solid fa-pen-ruler"></i>
                                Digital Design & Marketing
                            </li>
                            <li>
                                <i class="fa-solid fa-truck-fast"></i>
                                Supply Chain & Logistics
                            </li>
                        </ul>
                    </div>
                    <!-- What We List End -->
                </div>
                <!-- What We Do Content End -->
            </div>

        </div>
    </div>
</div>
<!-- What We Do Section End -->


<!-- Our Services Section Start -->
<div class="our-services-royal">
    <div class="container">

        <div class="row section-row">
            <div class="col-lg-12">

                <!-- Section Title Start -->
                <div class="section-title section-title-center">
                    <span class="section-sub-title wow fadeInUp">Our Services</span>

                    <h2 class="text-anime-style-2" data-cursor="-opaque">
                        Creative Agile And Best-In-Class Service
                    </h2>

                    <p class="wow fadeInUp" data-wow-delay="0.2s">
                        IT Outsourcing from India is on the rise due to the high quality output
                        and cost advantage offered by companies like
                        <strong>Nextus Global Services</strong>.
                    </p>
                </div>
                <!-- Section Title End -->

            </div>
        </div>

        <div class="row service-item-list-royal">

            <!-- Service 1: BPO Services -->
            <div class="col-xl-4 col-md-6">
                <div class="service-item-royal wow fadeInUp">

                    <div class="icon-box">
                         <i class="fa-solid fa-user-tie"></i>
                    </div>

                    <div class="service-item-body-royal">
                        <div class="service-item-content-royal">
                            <h2><a href="#0">BPO Services</a></h2>

                            <p>
                                Watch your earnings increase with business process outsourcing
                                services from Nextus Global. Receive accuracy and speed at a
                                fraction of the cost by utilizing our expertise in cloud-based
                                technologies and skilled staff.
                            </p>
                        </div>

                        <div class="service-item-btn-royal">
                            <!-- <a href="#0" class="readmore-btn">Learn More</a> -->
                        </div>
                    </div>

                    <div class="service-item-bg-shape-royal">
                        <img src="/frontend/images/service-item-bg-shape-1-royal.svg" alt="">
                    </div>

                </div>
            </div>

            <!-- Service 2: Back-Office Support -->
            <div class="col-xl-4 col-md-6">
                <div class="service-item-royal active wow fadeInUp" data-wow-delay="0.2s">

                    <div class="icon-box">
                        <i class="fa-solid fa-building-user"></i>
                    </div>

                    <div class="service-item-body-royal">
                        <div class="service-item-content-royal">
                            <h2><a href="#0">Back-Office Support</a></h2>

                            <p>
                                Nextus Global Back Office Support offers a tailored strategy
                                for expanding corporations or small organizations and support
                                in hiring, training and finding the best staff for your business.
                            </p>
                        </div>

                        <div class="service-item-btn-royal">
                            <!-- <a href="#0" class="readmore-btn">Learn More</a> -->
                        </div>
                    </div>

                    <div class="service-item-bg-shape-royal">
                        <img src="/frontend/images/service-item-bg-shape-2-royal.svg" alt="">
                    </div>

                </div>
            </div>

            <!-- Service 3: Inbound & Outbound -->
            <div class="col-xl-4 col-md-6">
                <div class="service-item-royal wow fadeInUp" data-wow-delay="0.4s">

                    <div class="icon-box">
                        <i class="fa-solid fa-headset"></i>
                    </div>

                    <div class="service-item-body-royal">
                        <div class="service-item-content-royal">
                            <h2><a href="#0">Inbound & Outbound</a></h2>

                            <p>
                                Nextus Global is the partner you can trust for inbound and
                                outbound contact center services for satisfied customers
                                and better outcomes. Cultivate lasting relationships with
                                your clients with our flawless customer support.
                            </p>
                        </div>

                        <div class="service-item-btn-royal">
                            <!-- <a href="#0" class="readmore-btn">Learn More</a> -->
                        </div>
                    </div>

                    <div class="service-item-bg-shape-royal">
                        <img src="/frontend/images/service-item-bg-shape-3-royal.svg" alt="">
                    </div>

                </div>
            </div>

            <!-- Service 4: Customer Support Services -->
            <div class="col-xl-4 col-md-6">
                <div class="service-item-royal wow fadeInUp" data-wow-delay="0.2s">

                    <div class="icon-box">
                        <i class="fa-solid fa-users"></i>
                    </div>

                    <div class="service-item-body-royal">
                        <div class="service-item-content-royal">
                            <h2><a href="#0">Customer Support Services</a></h2>

                            <p>
                                We consistently deliver a scaled-up global customer support
                                service and provide innovative solutions to global enterprises
                                through our CRM, multimodal technologies, and expert professionals.
                            </p>
                        </div>

                        <div class="service-item-btn-royal">
                            <!-- <a href="#0" class="readmore-btn">Learn More</a> -->
                        </div>
                    </div>

                    <div class="service-item-bg-shape-royal">
                        <img src="/frontend/images/service-item-bg-shape-4-royal.svg" alt="">
                    </div>

                </div>
            </div>

            <!-- Service 5: Web Design & Development -->
            <div class="col-xl-4 col-md-6">
                <div class="service-item-royal wow fadeInUp" data-wow-delay="0.4s">

                    <div class="icon-box">
                        <i class="fa-solid fa-laptop-code"></i>
                    </div>

                    <div class="service-item-body-royal">
                        <div class="service-item-content-royal">
                            <h2><a href="#0">Web Design & Development</a></h2>

                            <p>
                                Nextus Global employs advanced front-end technologies to
                                compel consumers to act. Our developers consistently follow
                                best practices to guarantee compatibility, security, and
                                performance at all times.
                            </p>
                        </div>

                        <div class="service-item-btn-royal">
                            <!-- <a href="#0" class="readmore-btn">Learn More</a> -->
                        </div>
                    </div>

                    <div class="service-item-bg-shape-royal">
                        <img src="/frontend/images/service-item-bg-shape-1-royal.svg" alt="">
                    </div>

                </div>
            </div>

            <!-- Service 6: Digital Marketing Services -->
            <div class="col-xl-4 col-md-6">
                <div class="service-item-royal wow fadeInUp" data-wow-delay="0.6s">

                    <div class="icon-box">
                        <i class="fa-solid fa-bullhorn"></i>
                    </div>

                    <div class="service-item-body-royal">
                        <div class="service-item-content-royal">
                            <h2><a href="#0">Digital Marketing Services</a></h2>

                            <p>
                                Digital marketing service powered by Nextus Global supports
                                growth and increases online exposure. Certified Google experts
                                will assist you in PPC, SEO, and Keyword Analytics to craft
                                solutions for your business.
                            </p>
                        </div>

                        <div class="service-item-btn-royal">
                            <!-- <a href="#0" class="readmore-btn">Learn More</a> -->
                        </div>
                    </div>

                    <div class="service-item-bg-shape-royal">
                        <img src="/frontend/images/service-item-bg-shape-2-royal.svg" alt="">
                    </div>

                </div>
            </div>

            <!-- Section Footer Text Start -->
            <div class="col-lg-12">
                <div class="section-footer-text wow fadeInUp" data-wow-delay="0.2s">
                    <p>
                        <span>Let's Connect</span>
                        Let's make something great work together.
                        <a href="/contact">Get Free Quote</a>
                    </p>
                </div>
            </div>
            <!-- Section Footer Text End -->

        </div>
    </div>
</div>
<!-- Our Services Section End -->


<!-- Our Certifications Section Start -->
<section class="nx-certs" aria-labelledby="nx-certs-title">
    <div class="container">

        <div class="row section-row">
            <div class="col-lg-12">
                <div class="section-title section-title-center">
                    <span class="section-sub-title wow fadeInUp">Certified &amp; Compliant</span>

                    <h2 id="nx-certs-title" class="text-anime-style-2" data-cursor="-opaque">
                        Our Certifications
                    </h2>

                    <p class="wow fadeInUp" data-wow-delay="0.2s">
                        Independent standards for quality, information security and data
                        privacy keep your business and your customers' data protected.
                    </p>
                </div>
            </div>
        </div>

        <div class="row g-4 justify-content-center nx-certs-grid">

            <!-- ISO 9001 -->
            <div class="col-xl-4 col-md-6">
                <article class="nx-cert-card wow fadeInUp">
                    <div class="nx-cert-icon" aria-hidden="true">
                        <i class="fa-solid fa-award"></i>
                    </div>
                    <span class="nx-cert-tag">Quality</span>
                    <h3>ISO 9001:2015</h3>
                    <h4>Quality Management System (QMS)</h4>
                    <p>
                        ISO 9001 is the internationally recognized standard for
                        Quality Management Systems.
                    </p>
                </article>
            </div>

            <!-- ISO 27001 -->
            <div class="col-xl-4 col-md-6">
                <article class="nx-cert-card wow fadeInUp" data-wow-delay="0.15s">
                    <div class="nx-cert-icon" aria-hidden="true">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <span class="nx-cert-tag">Security</span>
                    <h3>ISO 27001:2022</h3>
                    <h4>Information Security Management System (ISMS)</h4>
                    <p>
                        This standard provides a structured approach to managing
                        sensitive information.
                    </p>
                </article>
            </div>

            <!-- GDPR -->
            <div class="col-xl-4 col-md-6">
                <article class="nx-cert-card wow fadeInUp" data-wow-delay="0.3s">
                    <div class="nx-cert-icon" aria-hidden="true">
                        <i class="fa-solid fa-user-lock"></i>
                    </div>
                    <span class="nx-cert-tag">Privacy</span>
                    <h3>GDPR</h3>
                    <h4>General Data Protection Regulation</h4>
                    <p>
                        We adhere to the principles of the GDPR to ensure the highest
                        level of data protection and privacy.
                    </p>
                </article>
            </div>

        </div>
    </div>
</section>
<!-- Our Certifications Section End -->


<!-- Careers CTA Section Start -->
<section class="nx-cta dark-section" aria-labelledby="nx-cta-title">
    <div class="container">
        <div class="nx-cta-box wow fadeInUp">

            <span class="nx-cta-glow" aria-hidden="true"></span>
            <span class="nx-cta-ring" aria-hidden="true"></span>

            <div class="nx-cta-content">
                <span class="nx-cta-badge">
                    <i class="fa-solid fa-people-group" aria-hidden="true"></i>
                    We're hiring
                </span>

                <h2 id="nx-cta-title">Team Works Makes the Dream Work!</h2>
                <p>Nothing is going to stop our business.</p>
            </div>

            <div class="nx-cta-action">
                <a href="/careers" class="btn-default">
                    Career Opportunities
                </a>
            </div>

        </div>
    </div>
</section>
<!-- Careers CTA Section End -->


<style>
/* ==========================================================
   Nextus – Certifications + Careers CTA
   (move to your main stylesheet if you prefer)
   ========================================================== */

/* ---------- Certifications ---------- */
.nx-certs {
    padding: 100px 0;
    background: var(--bg-color);
}

.nx-certs .section-row {
    margin-bottom: 50px;
}

.nx-cert-card {
    position: relative;
    height: 100%;
    padding: 36px 30px 32px;
    background: var(--white-color);
    border: 1px solid var(--divider-color);
    border-radius: 20px;
    overflow: hidden;
    transition: transform .35s ease, box-shadow .35s ease, border-color .35s ease;
}

/* accent bar that grows on hover */
.nx-cert-card::before {
    content: "";
    position: absolute;
    left: 0; top: 0;
    width: 100%; height: 4px;
    background: linear-gradient(90deg, var(--accent-color), var(--accent-secondary-color));
    transform: scaleX(.25);
    transform-origin: left;
    transition: transform .4s ease;
}

.nx-cert-card:hover,
.nx-cert-card:focus-within {
    transform: translateY(-6px);
    border-color: var(--accent-color);
    box-shadow: 0 22px 45px rgba(10, 17, 25, .10);
}

.nx-cert-card:hover::before,
.nx-cert-card:focus-within::before {
    transform: scaleX(1);
}

.nx-cert-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 64px; height: 64px;
    margin-bottom: 22px;
    border-radius: 18px;
    background: var(--primary-color);
    color: var(--accent-color);
    font-size: 26px;
    transition: background .35s ease, color .35s ease;
}

.nx-cert-card:hover .nx-cert-icon {
    background: var(--accent-color);
    color: var(--primary-color);
}

.nx-cert-tag {
    display: inline-block;
    margin-bottom: 12px;
    padding: 4px 12px;
    border-radius: 100px;
    background: rgba(82, 192, 195, .15);
    color: var(--accent-secondary-color);
    font-family: var(--default-font);
    font-size: 13px;
    font-weight: 600;
}

.nx-cert-card h3 {
    margin: 0 0 6px;
    font-family: var(--accent-font);
    font-size: 28px;
    font-weight: 700;
    line-height: 1.15;
    color: var(--primary-color);
}

.nx-cert-card h4 {
    margin: 0 0 14px;
    padding-bottom: 14px;
    border-bottom: 1px solid var(--divider-color);
    font-family: var(--default-font);
    font-size: 15px;
    font-weight: 600;
    line-height: 1.45;
    color: var(--accent-secondary-color);
}

.nx-cert-card p {
    margin: 0;
    font-size: 15px;
    line-height: 1.7;
    color: var(--text-color);
}

/* ---------- Careers CTA ---------- */
.nx-cta {
    padding: 0 0 100px;
    background: var(--bg-color);
}

.nx-cta-box {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 40px;
    padding: 70px 60px;
    border-radius: 28px;
    background: var(--primary-color);
    overflow: hidden;
    isolation: isolate;
}

.nx-cta-glow {
    position: absolute;
    right: -120px; top: -140px;
    width: 460px; height: 460px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(82, 192, 195, .38) 0%, rgba(82, 192, 195, 0) 70%);
    z-index: -1;
}

.nx-cta-ring {
    position: absolute;
    left: -90px; bottom: -130px;
    width: 340px; height: 340px;
    border-radius: 50%;
    border: 1px solid var(--dark-divider-color);
    box-shadow: 0 0 0 40px rgba(255, 255, 255, .02),
                0 0 0 80px rgba(255, 255, 255, .015);
    z-index: -1;
}

.nx-cta-content {
    max-width: 720px;
}

.nx-cta-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 20px;
    padding: 8px 16px;
    border: 1px solid var(--dark-divider-color);
    border-radius: 100px;
    background: rgba(255, 255, 255, .05);
    color: var(--accent-color);
    font-family: var(--default-font);
    font-size: 14px;
    font-weight: 600;
}

.nx-cta h2 {
    margin: 0 0 14px;
    font-family: var(--accent-font);
    font-size: 46px;
    font-weight: 700;
    line-height: 1.12;
    color: var(--white-color);
}

.nx-cta p {
    margin: 0;
    font-size: 18px;
    line-height: 1.6;
    color: rgba(255, 255, 255, .75);
}

.nx-cta-action {
    flex-shrink: 0;
}

.nx-cta-action .btn-default:focus-visible,
.nx-cert-card a:focus-visible {
    outline: 2px solid var(--accent-color);
    outline-offset: 3px;
}

/* ---------- Responsive ---------- */
@media (max-width: 1199px) {
    .nx-cta h2 { font-size: 38px; }
    .nx-cta-box { padding: 56px 44px; }
}

@media (max-width: 991px) {
    .nx-certs { padding: 70px 0; }
    .nx-cta { padding-bottom: 70px; }

    .nx-cta-box {
        flex-direction: column;
        align-items: flex-start;
        gap: 30px;
    }
}

@media (max-width: 575px) {
    .nx-certs { padding: 50px 0; }
    .nx-certs .section-row { margin-bottom: 30px; }
    .nx-cert-card { padding: 28px 22px; }
    .nx-cert-card h3 { font-size: 24px; }

    .nx-cta { padding-bottom: 50px; }
    .nx-cta-box { padding: 40px 24px; border-radius: 20px; }
    .nx-cta h2 { font-size: 28px; }
    .nx-cta p { font-size: 16px; }
    .nx-cta-action, .nx-cta-action .btn-default { width: 100%; text-align: center; }
}

@media (prefers-reduced-motion: reduce) {
    .nx-cert-card,
    .nx-cert-card::before,
    .nx-cert-icon { transition: none; }
    .nx-cert-card:hover { transform: none; }
}
</style>

@endsection