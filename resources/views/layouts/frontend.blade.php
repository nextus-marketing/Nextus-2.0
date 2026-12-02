<!DOCTYPE html>
<html lang="en">
<head>
	<!-- Meta -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<!-- Page Title -->
    <title>@yield('title')</title>
	<meta name="author" content="Nextus Global Services Pvt Ltd">
	<meta name="theme-color" content="#42bdd7">
	@yield('meta')
	<!-- Favicon Icon -->
	<link rel="shortcut icon" type="image/x-icon" href="/frontend/images/my-img/logo/favicon.svg">
    <!-- Google Fonts Css-->
	<link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mona+Sans:ital,wght@0,200..900;1,200..900&amp;family=Public+Sans:ital,wght@0,100..900;1,100..900&amp;display=swap" rel="stylesheet">
	<!-- Bootstrap Css -->
	<link href="/frontend/css/bootstrap.min.css" rel="stylesheet" media="screen">
	<!-- SlickNav Css -->
	<link href="/frontend/css/slicknav.min.css" rel="stylesheet">
	<!-- Swiper Css -->
	<link rel="stylesheet" href="/frontend/css/swiper-bundle.min.css">
	<!-- Font Awesome Icon Css (CDN) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
	<!-- Animated Css -->
	<link href="/frontend/css/animate.css" rel="stylesheet">
    <!-- Magnific Popup Core Css File -->
	<link rel="stylesheet" href="/frontend/css/magnific-popup.css">
     <!-- Magnific Popup Core Css File -->
	<link rel="stylesheet" href="/frontend/css/my.css">
	<!-- Mouse Cursor Css File -->
	<link rel="stylesheet" href="/frontend/css/mousecursor.css">
	<!-- Main Custom Css -->
	<link href="/frontend/css/custom.css" rel="stylesheet" media="screen">

    <!-- Careers highlight: mobile header button + footer blinking link.
         Kept after custom.css on purpose so these rules win. -->
    <style>
    /* ---------- Sticky Header (Desktop & Mobile — never disappears on scroll) ---------- */
    html, body {
        overflow-x: clip;
        max-width: 100%;
    }

    header.main-header {
        position: fixed !important;
        top: 20px;
        left: 0;
        right: 0;
        width: 100%;
        z-index: 1050 !important;
        transition: top 0.28s ease;
    }

    header.main-header.is-scrolled {
        top: 0;
    }

    header.main-header .header-sticky {
        position: relative !important;
        transform: none !important;
        background: rgba(10, 17, 25, 0.85) !important;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        transition: max-width 0.28s ease, width 0.28s ease, border-radius 0.28s ease, background 0.28s ease;
    }

    header.main-header.is-scrolled .header-sticky {
        max-width: 100% !important;
        width: 100% !important;
        border-radius: 0 !important;
        background: rgba(10, 17, 25, 0.94) !important;
        box-shadow: 0 6px 24px rgba(0, 0, 0, 0.22);
    }

    header.main-header.is-scrolled .navbar {
        padding-top: 14px;
        padding-bottom: 14px;
    }

    /* ---------- Header: Careers button next to the logo (mobile/tablet only) ---------- */
    .nx-logo { width: 190px; height: 90px; object-fit: contain; }   /* desktop size (was inline) */
    .nx-mobile-career { display: none; }

    @media (max-width: 991.98px) {
        header.main-header {
            top: 0 !important;
        }

        header.main-header .header-sticky {
            width: 100% !important;
            max-width: 100% !important;
            border-radius: 0 !important;
        }

        header.main-header .navbar {
            padding: 12px 0 !important;
        }

        header.main-header .navbar > .container {
            display: flex !important;
            flex-wrap: nowrap !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 8px;
            width: 100% !important;
            max-width: 100% !important;
            padding-left: 14px !important;
            padding-right: 14px !important;
        }

        .navbar-brand {
            margin-right: 0 !important;
            flex: 0 1 auto;
            min-width: 0;
        }

        /* Logo scales cleanly with the screen (SVG is ~1.19:1, so height controls readability) */
        .nx-logo {
            display: block;
            width: auto;
            height: clamp(82px, 18vw, 96px);
            max-height: none;
            object-fit: contain;
        }

        .nx-mobile-career {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-left: auto;
            margin-right: 0;
            flex: 0 0 auto;
            padding: 7px 14px 7px 8px;
            font-family: var(--accent-font);
            font-size: 14px;
            font-weight: 700;
            line-height: 1;
            color: var(--primary-color);
            background: linear-gradient(180deg, #ffffff, #e9f7f7);
            border: 1.5px solid var(--accent-color);
            border-radius: 100px;
            box-shadow: 0 4px 12px rgba(82,192,195,.22);
            text-decoration: none;
            white-space: nowrap;
            transition: background .25s ease, border-color .25s ease, transform .2s ease;
        }
        .nx-mobile-career:hover,
        .nx-mobile-career:focus {
            color: var(--primary-color);
            background: var(--accent-color);
            box-shadow: 0 6px 16px rgba(82,192,195,.35);
        }
        .nx-mobile-career:active { transform: scale(.97); }

        /* briefcase icon in a soft teal square */
        .nx-mobile-career .nx-mc-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: var(--accent-color);
            color: var(--white-color);
            flex: 0 0 auto;
        }
        .nx-mobile-career .nx-mc-icon svg { width: 15px; height: 15px; }

        /* live "hiring" dot in the corner */
        .nx-mobile-career .nx-mc-dot {
            position: absolute;
            top: -4px;
            right: -4px;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--accent-color);
            border: 2px solid var(--white-color);
            animation: nx-mc-pulse 1.6s ease-out infinite;
        }

        .navbar-toggle {
            flex: 0 0 auto;
            margin-left: 0;
        }
    }

    @keyframes nx-mc-pulse {
        0%   { box-shadow: 0 0 0 0 rgba(82,192,195,.8); }
        70%  { box-shadow: 0 0 0 8px rgba(82,192,195,0); }
        100% { box-shadow: 0 0 0 0 rgba(82,192,195,0); }
    }

    /* Small phones (iPhone SE, etc.) */
    @media (max-width: 400px) {
        header.main-header .navbar > .container {
            padding-left: 12px !important;
            padding-right: 12px !important;
            gap: 6px;
        }
        .nx-mobile-career { padding: 6px 11px 6px 6px; font-size: 13px; gap: 6px; }
        .nx-mobile-career .nx-mc-icon { width: 20px; height: 20px; }
        .nx-mobile-career .nx-mc-icon svg { width: 13px; height: 13px; }
    }

    /* Extra-narrow & curved mobile screens (< 360px, including 318px - 320px) */
    @media (max-width: 359.98px) {
        header.main-header .navbar {
            padding: 10px 0 !important;
        }
        header.main-header .navbar > .container {
            padding-left: 10px !important;
            padding-right: 10px !important;
            gap: 6px;
        }
        .nx-logo {
            width: auto;
            height: 82px;
            max-height: none;
        }
        .nx-mobile-career {
            padding: 6px 10px;
            font-size: 12px;
            gap: 0;
        }
        .nx-mobile-career .nx-mc-icon {
            display: none;
        }
        .nx-mobile-career .nx-mc-dot {
            width: 8px;
            height: 8px;
            top: -3px;
            right: -3px;
        }
        .slicknav_btn {
            width: 34px !important;
            height: 34px !important;
        }
        .slicknav_icon .slicknav_icon-bar {
            width: 18px !important;
            height: 2.5px !important;
            margin: 3.5px auto !important;
        }
    }

    /* ---------- Footer: highlighted, blinking Careers link ---------- */
    .footer-links-royal a.nx-footer-career,
    .nx-footer-career {
        display: inline-flex !important;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        font-weight: 700 !important;
        color: var(--accent-color) !important;
        animation: nx-text-blink 1.4s ease-in-out infinite;
    }
    .nx-hire-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        font-family: var(--accent-font);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
        line-height: 1;
        color: var(--primary-color);
        background: var(--accent-color);
        border-radius: 100px;
        animation: nx-ring 1.4s ease-out infinite;
    }
    .nx-hire-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--primary-color);
        animation: nx-dot-blink 1s ease-in-out infinite;
    }

    @keyframes nx-text-blink {
        0%, 100% { color: var(--accent-color); }
        50%      { color: var(--white-color); }
    }
    @keyframes nx-dot-blink {
        0%, 100% { opacity: 1; }
        50%      { opacity: .15; }
    }
    @keyframes nx-ring {
        0%   { box-shadow: 0 0 0 0 rgba(82,192,195,.75); }
        70%  { box-shadow: 0 0 0 10px rgba(82,192,195,0); }
        100% { box-shadow: 0 0 0 0 rgba(82,192,195,0); }
    }

    @media (prefers-reduced-motion: reduce) {
        .nx-footer-career, .nx-hire-badge, .nx-hire-dot, .nx-mc-dot { animation: none !important; }
    }

    /* ========================================================
       RIGHT-SIDE MOBILE RESPONSIVE DRAWER & OVERLAY
       ======================================================== */
    /* Hide the default slicknav top-dropdown menu completely */
    .responsive-menu,
    .slicknav_menu {
        display: none !important;
    }

    @media (max-width: 991.98px) {
        .navbar-toggle {
            display: block !important;
            position: relative;
            z-index: 100;
            cursor: pointer;
        }
    }

    /* Backdrop Overlay */
    .nx-drawer-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        height: 100dvh;
        background: rgba(10, 17, 25, 0.45);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        z-index: 99998;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.32s ease, visibility 0.32s ease;
        pointer-events: none;
    }
    .nx-drawer-overlay.is-active {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    /* Right-side Off-Canvas Drawer (Light Theme) */
    .nx-mobile-drawer {
        position: fixed;
        top: 0;
        right: 0;
        width: 320px;
        max-width: 86vw;
        height: 100vh;
        height: 100dvh;
        background: #ffffff;
        border-left: 1px solid rgba(82, 192, 195, 0.35);
        box-shadow: -10px 0 35px rgba(10, 17, 25, 0.15);
        z-index: 99999;
        transform: translateX(100%);
        transition: transform 0.36s cubic-bezier(0.16, 1, 0.3, 1);
        display: flex;
        flex-direction: column;
        visibility: hidden;
        will-change: transform;
    }
    .nx-mobile-drawer.is-active {
        transform: translateX(0);
        visibility: visible;
    }

    @media (min-width: 992px) {
        .nx-drawer-overlay,
        .nx-mobile-drawer {
            display: none !important;
        }
    }

    body.nx-drawer-open {
        overflow: hidden !important;
        touch-action: none;
    }

    .nx-drawer-inner {
        display: flex;
        flex-direction: column;
        height: 100%;
        width: 100%;
        overflow: hidden;
        background: #ffffff;
    }

    /* Drawer Header */
    .nx-drawer-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        border-bottom: 1px solid #edf2f7;
        background: #000000;
    }
    .nx-drawer-brand {
        display: inline-flex;
        align-items: center;
    }
    .nx-drawer-brand img {
        height: 40px;
        width: auto;
        object-fit: contain;
        display: block;
    }
    .nx-drawer-close {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        color: #475569;
        font-size: 18px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.25s ease;
    }
    .nx-drawer-close:hover,
    .nx-drawer-close:focus {
        background: var(--accent-color);
        border-color: var(--accent-color);
        color: #ffffff;
        transform: rotate(90deg);
    }

    /* Drawer Body */
    .nx-drawer-body {
        flex: 1 1 auto;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
        padding: 20px 20px 28px;
        display: flex;
        flex-direction: column;
        gap: 20px;
        background: #ffffff;
    }
    .nx-drawer-body::-webkit-scrollbar {
        width: 4px;
    }
    .nx-drawer-body::-webkit-scrollbar-thumb {
        background: rgba(82, 192, 195, 0.4);
        border-radius: 4px;
    }

    /* Nav links */
    .nx-drawer-nav {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .nx-drawer-nav li a {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 13px 16px;
        font-family: var(--accent-font);
        font-size: 16px;
        font-weight: 600;
        color: #1e293b;
        background: #f8fafc;
        border: 1px solid #edf2f7;
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.22s ease;
    }
    .nx-drawer-nav li a i {
        font-size: 13px;
        color: #94a3b8;
        transition: transform 0.22s ease, color 0.22s ease;
    }
    .nx-drawer-nav li a:hover {
        color: #0a1119;
        background: #eaf7f8;
        border-color: rgba(82, 192, 195, 0.45);
        padding-left: 20px;
    }
    .nx-drawer-nav li a:hover i {
        color: var(--accent-color);
        transform: translateX(3px);
    }
    .nx-drawer-nav li.active a {
        color: #0a1119;
        background: linear-gradient(90deg, #e6f6f7 0%, #f4fbfb 100%);
        border-color: var(--accent-color);
        border-left: 4px solid var(--accent-color);
        font-weight: 700;
    }
    .nx-drawer-nav li.active a i {
        color: var(--accent-color);
    }
    .nx-drawer-badge {
        background: var(--accent-color);
        color: #ffffff;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 3px 8px;
        border-radius: 100px;
        line-height: 1.2;
    }

    /* CTA in Drawer */
    .nx-drawer-cta {
        margin-top: 2px;
    }
    .nx-drawer-btn {
        display: block !important;
        text-align: center;
        width: 100%;
        padding: 13px 20px !important;
        font-size: 14px !important;
        font-weight: 700 !important;
        border-radius: 8px !important;
        box-shadow: 0 4px 14px rgba(82, 192, 195, 0.35);
    }

    /* Contact Details in Drawer */
    .nx-drawer-contact {
        margin-top: auto;
        padding-top: 16px;
        border-top: 1px solid #edf2f7;
    }
    .nx-drawer-contact h4 {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #0891b2;
        margin-bottom: 12px;
    }
    .nx-drawer-contact-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 9px;
        font-size: 13px;
        color: #475569;
        line-height: 1.4;
    }
    .nx-drawer-contact-item i {
        color: var(--accent-color);
        font-size: 13px;
        margin-top: 3px;
        flex: 0 0 16px;
    }
    .nx-drawer-contact-item a {
        color: #1e293b;
        text-decoration: none;
        transition: color 0.2s ease;
        word-break: break-all;
    }
    .nx-drawer-contact-item a:hover {
        color: var(--accent-color);
    }

    /* Social Links in Drawer */
    .nx-drawer-socials {
        display: flex;
        gap: 10px;
        padding-top: 12px;
        border-top: 1px solid #f1f5f9;
    }
    .nx-drawer-socials a {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        color: #475569;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .nx-drawer-socials a:hover {
        background: var(--accent-color);
        border-color: var(--accent-color);
        color: #ffffff;
        transform: translateY(-2px);
    }

    /* Footer Copyright (copyright text only) */
    .footer-copyright-royal {
        border-top: 1px solid var(--dark-divider-color);
        padding: 30px 0;
        margin-top: 50px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px 24px;
    }

    .footer-copyright-text p {
        color: var(--white-color);
        margin-bottom: 0;
        font-size: 15px;
        opacity: 0.85;
    }

    @media (max-width: 767.98px) {
        .footer-copyright-royal {
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 20px 0 25px;
            margin-top: 30px;
            gap: 12px;
        }

        .footer-copyright-text p {
            font-size: 13.5px;
            line-height: 1.5;
        }
    }
    </style>
</head>
<body>

    <!-- Header Start -->
	<header class="main-header">
		<div class="header-sticky">
			<nav class="navbar navbar-expand-lg">
				<div class="container">
					<!-- Logo Start -->
					<a class="navbar-brand" href="/">
                        <img class="nx-logo" src="/frontend/images/my-img/logo/nextus-logo.svg" alt="Nextus Global Services Logo">
                    </a>
					<!-- Logo End -->

                    <!-- Mobile Careers Button (shows beside the logo on small screens) -->
                    <a href="/careers" class="nx-mobile-career" aria-label="Careers - we're hiring">
                        <span class="nx-mc-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5.5A1.5 1.5 0 0110.5 4h3A1.5 1.5 0 0115 5.5V7M3 13h18"/></svg>
                        </span>
                        Careers
                        <span class="nx-mc-dot" aria-hidden="true"></span>
                    </a>

                    <!-- Main Menu Start -->
                    <div class="collapse navbar-collapse main-menu">
                        <div class="nav-menu-wrapper">
                            <ul class="navbar-nav mr-auto" id="menu">
                                <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                                <li class="nav-item"><a class="nav-link" href="/about">About Us</a></li>
                                <li class="nav-item"><a class="nav-link" href="/services">Services</a></li>
                                <li class="nav-item"><a class="nav-link" href="/contact">Contact Us</a></li>
                            </ul>
                        </div>

                        <!-- Header Btn Start -->
                        <div class="header-btn">
                            <a href="/careers" class="btn-default">Careers</a>
                        </div>
                        <!-- Header Btn End -->
                    </div>
					<!-- Main Menu End -->
					<div class="navbar-toggle"></div>
				</div>
			</nav>
			<div class="responsive-menu"></div>
		</div>
	</header>
	<!-- Header End -->

    <!-- Mobile Drawer Backdrop Overlay -->
    <div class="nx-drawer-overlay" id="nxDrawerOverlay" aria-hidden="true"></div>

    <!-- Mobile Right-Side Off-Canvas Drawer -->
    <aside class="nx-mobile-drawer" id="nxMobileDrawer" aria-label="Mobile Navigation" aria-hidden="true">
        <div class="nx-drawer-inner">
            <!-- Drawer Header -->
            <div class="nx-drawer-header">
                <a href="/" class="nx-drawer-brand">
                    <img src="/frontend/images/my-img/logo/nextus-logo.svg" alt="Nextus Global Services Logo">
                </a>
                <button type="button" class="nx-drawer-close" id="nxDrawerClose" aria-label="Close Navigation Menu">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Drawer Body -->
            <div class="nx-drawer-body">
                <!-- Navigation Links -->
                <ul class="nx-drawer-nav">
                    <li class="{{ request()->is('/') ? 'active' : '' }}">
                        <a href="/">
                            <span>Home</span>
                            <i class="fa-solid fa-chevron-right"></i>
                        </a>
                    </li>
                    <li class="{{ request()->is('about*') ? 'active' : '' }}">
                        <a href="/about">
                            <span>About Us</span>
                            <i class="fa-solid fa-chevron-right"></i>
                        </a>
                    </li>
                    <li class="{{ request()->is('services*') ? 'active' : '' }}">
                        <a href="/services">
                            <span>Services</span>
                            <i class="fa-solid fa-chevron-right"></i>
                        </a>
                    </li>
                    <li class="{{ request()->is('careers*') ? 'active' : '' }}">
                        <a href="/careers">
                            <span>Careers</span>
                            <span class="nx-drawer-badge">We're Hiring</span>
                        </a>
                    </li>
                    <li class="{{ request()->is('contact*') ? 'active' : '' }}">
                        <a href="/contact">
                            <span>Contact Us</span>
                            <i class="fa-solid fa-chevron-right"></i>
                        </a>
                    </li>
                </ul>

                <!-- Drawer CTA Button -->
                <div class="nx-drawer-cta">
                    <a href="/contact" class="btn-default nx-drawer-btn">Get Expert Consultation</a>
                </div>

                <!-- Drawer Contact Info -->
                <div class="nx-drawer-contact">
                    <h4>Contact Us</h4>
                    <div class="nx-drawer-contact-item">
                        <i class="fa-solid fa-envelope"></i>
                        <a href="mailto:hr@nextusglobalservices.com">hr@nextusglobalservices.com</a>
                    </div>
                    <div class="nx-drawer-contact-item">
                        <i class="fa-solid fa-phone"></i>
                        <a href="tel:+918956666659">+91 895 666 6659</a>
                    </div>
                    <div class="nx-drawer-contact-item">
                        <i class="fa-solid fa-location-dot"></i>
                        <span>Kalyan (W), Maharashtra 421301</span>
                    </div>
                </div>

                <!-- Drawer Social Icons -->
                <div class="nx-drawer-socials">
                    <a href="https://www.instagram.com/nextus.in/" target="_blank" rel="noopener" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://www.facebook.com/nextus.global.services" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="https://www.linkedin.com/company/nextus-global-services-pvt-ltd/" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
    </aside>

   @yield('content')

    <!-- Main Footer Start -->
    <footer class="main-footer-royal dark-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Footer Header Start -->
                    <div class="footer-header-royal">
                        <!-- Section-Title Start -->
                        <div class="section-title">
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Empowering Businesses. Enabling Global Growth.</h2>
                        </div>
                        <!-- Section-Title End -->

                        <!-- Get In Touch Circle Start -->
                        <div class="get-in-touch-circle-royal">
                            <a href="/contact"><img src="/frontend/images/get-in-touch-circle-white.svg" alt=""></a>
                        </div>
                        <!-- Get In Touch Circle End -->
                    </div>
                    <!-- Footer Header End -->
                </div>

                <div class="col-xl-5">
                    <!-- About Footer Start -->
                    <div class="about-footer-royal">
                        <!-- Footer Logo Start -->
                            <!-- <div class="footer-logo-royal">
                                <img src="/frontend/images/my-img/logo/favicon.svg" alt="">
                            </div> -->
                        <!-- Footer Logo End -->

                        <!-- About Footer Content Start -->
                        <div class="about-footer-content-royal">
                            <p>Nextus Global Services strives to grow your business to the optimal level with our expert services. We are an India-based company working around the world. We curate customized strategies that are profitable for your business.</p>
                        </div>
                        <!-- About Footer Content End -->

                        <!-- Footer Social Links Start -->
                        <div class="footer-social-links-royal">
                            <h3>Follow Us On Socials:</h3>
                            <ul>
                                <li><a href="https://www.instagram.com/nextus.in/"><i class="fa-brands fa-instagram"></i></a></li>
                                <li><a href="https://www.facebook.com/nextus.global.services"><i class="fa-brands fa-facebook-f"></i></a></li>
                                <li><a href="https://www.linkedin.com/company/nextus-global-services-pvt-ltd/"><i class="fa-brands fa-linkedin-in"></i></a></li>
                            </ul>
                        </div>
                        <!-- Footer Social Links End -->
                    </div>
                    <!-- About Footer Box End -->
                </div>

                <div class="col-xl-7">
                    <!-- Footer Links Box Start -->
                    <div class="footer-links-box-royal">
                        <!-- Quick Links Start -->
                        <div class="footer-links-royal">
                            <h3>Quick Links</h3>
                            <ul>
                                <li><a href="/">Home</a></li>
                                <li><a href="/about">About Us</a></li>
                                <li><a href="/services">Services</a></li>
                                <li>
                                    <a href="/careers" class="nx-footer-career">
                                        Careers
                                        <span class="nx-hire-badge"><span class="nx-hire-dot"></span>We're Hiring</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <!-- Quick Links End -->

                        <!-- Support & Legal Start -->
                        <div class="footer-links-royal">
                            <h3>Support &amp; Legal</h3>
                            <ul>
                                <li><a href="/contact">Contact Us</a></li>
                                <li><a href="/privacy-policy">Privacy Policy</a></li>
                                <li><a href="/terms-and-condition">Terms &amp; Conditions</a></li>
                                <li><a href="/disclaimer">Disclaimer</a></li>
                            </ul>
                        </div>
                        <!-- Support & Legal End -->

                        <!-- Contact Start -->
                        <div class="footer-links-royal footer-contact-list-royal">
                            <h3>Contact Information</h3>
                            <ul>
                                <li><img src="/frontend/images/icon-mail-white.svg" alt=""><a href="mailto:hr@nextusglobalservices.com" style="text-transform: lowercase;">hr@nextusglobalservices.com</a></li>
                                <li><img src="/frontend/images/icon-phone-white.svg" alt=""><a href="tel:+918956666659">+91 895 666 6659</a></li>
                                <li><img src="/frontend/images/icon-location-white.svg" alt="">203, 2nd Floor, Spring Avenue, Barave Rd, opp. Medicare Hospital, near Sai Chowk, Khadakpada, Kalyan, Maharashtra 421301</li>
                            </ul>
                        </div>
                        <!-- Contact End -->
                    </div>
                    <!-- Footer Links Box End -->
                </div>

                <div class="col-lg-12">
                    <!-- Footer Copyright Start -->
                    <div class="footer-copyright-royal">
                        <div class="footer-copyright-text">
                            <p>Copyright © 2026 Nextus Global Services. All rights reserved.</p>
                        </div>
                    </div>
                    <!-- Footer Copyright End -->
                </div>
            </div>
        </div>
    </footer>
    <!-- Main Footer End -->

    <!-- Floating WhatsApp Button -->
<a href="https://wa.me/918956666659?text=Hi"
   class="whatsapp-float"
   target="_blank"
   rel="noopener noreferrer"
   aria-label="Chat with us on WhatsApp">
    <i class="fa-brands fa-whatsapp"></i>
</a>

<style>
    /* Floating WhatsApp Button */
.whatsapp-float {
    position: fixed;
    width: 60px;
    height: 60px;
    bottom: 25px;
    right: 25px;
    background-color: #25D366;
    color: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 35px;
    text-decoration: none;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
    z-index: 9999;
    transition: all 0.3s ease;
}

.whatsapp-float:hover {
    background-color: #128C7E;
    color: #fff;
    transform: scale(1.1);
}

/* Mobile Responsive */
@media (max-width: 576px) {
    .whatsapp-float {
        width: 52px;
        height: 52px;
        font-size: 30px;
        bottom: 20px;
        right: 15px;
    }
}
</style>

    <!-- Jquery Library File -->
    <script src="/frontend/js/jquery.min.js"></script>
    <!-- Circle Progress Js File -->
    <script src="/frontend/js/circle-progress.min.js"></script>
    <!-- Bootstrap js file -->
    <script src="/frontend/js/bootstrap.min.js"></script>
    <!-- Validator js file -->
    <script src="/frontend/js/validator.min.js"></script>
    <!-- SlickNav js file -->
    <script src="/frontend/js/jquery.slicknav.js"></script>
    <!-- Swiper js file -->
    <script src="/frontend/js/swiper-bundle.min.js"></script>
    <!-- Counter js file -->
    <script src="/frontend/js/jquery.waypoints.min.js"></script>
    <script src="/frontend/js/counter.min.js"></script>
    <!-- Magnific js file -->
    <script src="/frontend/js/jquery.magnific-popup.min.js"></script>
    <!-- SmoothScroll -->
    <script src="/frontend/js/lenis.min.js"></script>
    <!-- Parallax js -->
    <script src="/frontend/js/parallaxie.js"></script>
    <!-- MagicCursor js file -->
    <script src="/frontend/js/gsap.min.js"></script>
    <script src="/frontend/js/magiccursor.js"></script>
    <!-- Text Effect js file -->
    <script src="/frontend/js/SplitText.min.js"></script>
    <script src="/frontend/js/ScrollTrigger.min.js"></script>
    <!-- YTPlayer js File -->
    <script src="/frontend/js/jquery.mb.YTPlayer.min.js"></script>
    <!-- Wow js file -->
    <script src="/frontend/js/wow.min.js"></script>
    <!-- Main Custom js file -->
    <script src="/frontend/js/function.js"></script>
    <!-- Theme Panel js file -->
    <script src="/frontend/demo.awaikenthemes.com/assets/js/theme-panel-dynamic.js"></script>

    <!-- Right-Side Mobile Drawer Navigation Script -->
    <script>
    (function () {
        function initMobileDrawer() {
            var drawer = document.getElementById('nxMobileDrawer');
            var overlay = document.getElementById('nxDrawerOverlay');

            if (!drawer || !overlay) return;

            function openDrawer() {
                drawer.classList.add('is-active');
                overlay.classList.add('is-active');
                drawer.setAttribute('aria-hidden', 'false');
                overlay.setAttribute('aria-hidden', 'false');
                document.body.classList.add('nx-drawer-open');

                // Animate hamburger toggle button to 'X' state
                var slickBtns = document.querySelectorAll('.slicknav_btn');
                slickBtns.forEach(function (btn) {
                    btn.classList.remove('slicknav_collapsed');
                    btn.classList.add('slicknav_open');
                });
            }

            function closeDrawer() {
                drawer.classList.remove('is-active');
                overlay.classList.remove('is-active');
                drawer.setAttribute('aria-hidden', 'true');
                overlay.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('nx-drawer-open');

                // Reset hamburger toggle button back to 3 bars
                var slickBtns = document.querySelectorAll('.slicknav_btn');
                slickBtns.forEach(function (btn) {
                    btn.classList.remove('slicknav_open');
                    btn.classList.add('slicknav_collapsed');
                });
            }

            function toggleDrawer() {
                if (drawer.classList.contains('is-active')) {
                    closeDrawer();
                } else {
                    openDrawer();
                }
            }

            // Click handling with event delegation (capture mode to intercept before slicknav)
            document.addEventListener('click', function (e) {
                var toggleBtn = e.target.closest('.navbar-toggle, .slicknav_btn');
                if (toggleBtn) {
                    e.preventDefault();
                    e.stopPropagation();
                    toggleDrawer();
                    return;
                }

                if (e.target.closest('#nxDrawerClose') || e.target === overlay) {
                    e.preventDefault();
                    closeDrawer();
                    return;
                }

                if (e.target.closest('.nx-drawer-nav a, .nx-drawer-cta a')) {
                    closeDrawer();
                }
            }, true);

            // Close on Escape key
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && drawer.classList.contains('is-active')) {
                    closeDrawer();
                }
            });

            // Auto-close on resize to desktop view
            window.addEventListener('resize', function () {
                if (window.innerWidth > 991 && drawer.classList.contains('is-active')) {
                    closeDrawer();
                }
            });
        }

        // Keep header docked cleanly at top when scrolled (desktop & mobile)
        function updateStickyHeader() {
            var header = document.querySelector('header.main-header');
            if (!header) return;
            if (window.scrollY > 20) {
                header.classList.add('is-scrolled');
            } else {
                header.classList.remove('is-scrolled');
            }
        }
        window.addEventListener('scroll', updateStickyHeader, { passive: true });
        updateStickyHeader();

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initMobileDrawer);
        } else {
            initMobileDrawer();
        }
    })();
    </script>
</body>
</html>