@extends('layouts.frontend')
@section('title') Our Services | Nextus Global Services @endsection
@section('content')

<!-- Page Header Section Start -->
<div class="page-header bg-section parallaxie">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-header-box">
                    <h1 class="text-anime-style-3" data-cursor="-opaque">Our Services</h1>
                    <nav class="wow fadeInUp">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/">home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Our Services</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page Header Section End -->

<style>
    /* ---------- Services v4: clean, one consistent layout (scoped .sv-) ---------- */
    .sv { font-family: var(--default-font); background: var(--white-color); color: var(--text-color); padding: 24px 0 40px; }
    .sv-wrap { max-width: 1140px; margin: 0 auto; padding: 0 20px; }

    /* Every service uses the same structure: title on the left, content on the right */
    .sv-item {
        display: grid; grid-template-columns: 1fr; gap: 20px;
        padding: 48px 0; border-bottom: 1px solid var(--divider-color);
        scroll-margin-top: 80px;
    }
    .sv-item:last-child { border-bottom: 0; }

    .sv-title h2 {
        font-family: var(--accent-font); color: var(--primary-color);
        font-size: clamp(26px, 3vw, 34px); line-height: 1.2; font-weight: 700;
        letter-spacing: -0.01em; margin: 0;
    }
    .sv-title h2::after {
        content: ""; display: block; width: 48px; height: 4px; margin-top: 16px;
        border-radius: 4px; background: var(--accent-color);
    }

    .sv-content img {
        display: block; width: 100%; height: clamp(190px, 34vw, 320px); object-fit: cover;
        border-radius: 16px; background: var(--bg-color); margin-bottom: 28px;
    }
    .sv-content p { font-size: 16px; line-height: 1.8; margin: 0 0 16px; max-width: 70ch; }
    .sv-content p strong { color: var(--primary-color); font-weight: 600; }

    .sv-lead { margin-top: 28px !important; font-weight: 600; color: var(--primary-color); }
    .sv-tags { display: flex; flex-wrap: wrap; gap: 12px; margin: 0; padding: 0; list-style: none; }
    .sv-tag {
        display: inline-flex; align-items: center; gap: 10px;
        padding: 7px 18px 7px 8px; background: var(--bg-color);
        border: 1px solid var(--divider-color); border-radius: 100px;
        font-size: 15px; font-weight: 600; line-height: 1.3; color: var(--primary-color);
    }
    .sv-ic {
        flex: none; display: inline-flex; align-items: center; justify-content: center;
        width: 34px; height: 34px; border-radius: 50%; background: var(--accent-color); color: var(--primary-color);
    }
    .sv-ic svg { width: 18px; height: 18px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    a.sv-tag { text-decoration: none; transition: border-color .2s, background .2s; }
    a.sv-tag:hover { border-color: var(--accent-color); background: var(--white-color); color: var(--primary-color); }
    a.sv-tag:focus-visible { outline: 3px solid var(--accent-color); outline-offset: 3px; }
    @media (max-width: 479px) { .sv-tag { font-size: 14px; padding-right: 14px; } }

    @media (min-width: 992px) {
        .sv { padding: 48px 0 72px; }
        .sv-item { grid-template-columns: 300px 1fr; gap: 72px; padding: 72px 0; }
        .sv-title { position: sticky; top: 96px; align-self: start; }
    }
</style>

<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
    <symbol id="ic-chat" viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></symbol>
    <symbol id="ic-voice" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></symbol>
    <symbol id="ic-email" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></symbol>
    <symbol id="ic-text" viewBox="0 0 24 24"><rect x="5" y="2" width="14" height="20" rx="2"/><path d="M12 18h.01"/></symbol>
    <symbol id="ic-video" viewBox="0 0 24 24"><path d="m16 13 5.22 3.48a.5.5 0 0 0 .78-.42V7.94a.5.5 0 0 0-.78-.42L16 11"/><rect x="2" y="6" width="14" height="12" rx="2"/></symbol>
    <symbol id="ic-bot" viewBox="0 0 24 24"><path d="M12 8V4H8"/><rect x="4" y="8" width="16" height="12" rx="2"/><path d="M2 14h2M20 14h2M15 13v2M9 13v2"/></symbol>
    <symbol id="ic-transform" viewBox="0 0 24 24"><path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M8 16H3v5"/></symbol>
    <symbol id="ic-briefcase" viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></symbol>
    <symbol id="ic-bank" viewBox="0 0 24 24"><path d="M3 22h18M6 18v-7M10 18v-7M14 18v-7M18 18v-7M12 2 3 7v2h18V7z"/></symbol>
    <symbol id="ic-recruit" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></symbol>
    <symbol id="ic-headset" viewBox="0 0 24 24"><path d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7a9 9 0 0 1 18 0v7a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3"/></symbol>
    <symbol id="ic-layers" viewBox="0 0 24 24"><path d="m12 2 10 5-10 5L2 7z"/><path d="m2 17 10 5 10-5"/><path d="m2 12 10 5 10-5"/></symbol>
    <symbol id="ic-inout" viewBox="0 0 24 24"><path d="M8 3 4 7l4 4M4 7h16M16 21l4-4-4-4M20 17H4"/></symbol>
    <symbol id="ic-code" viewBox="0 0 24 24"><path d="m16 18 6-6-6-6M8 6l-6 6 6 6"/></symbol>
    <symbol id="ic-megaphone" viewBox="0 0 24 24"><path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/></symbol>
</svg>

<section class="sv" aria-label="Our services">
    <div class="sv-wrap">

        <!-- Customer Support -->
        <article class="sv-item" id="customer-support">
            <header class="sv-title"><h2>Customer Support Services</h2></header>
            <div class="sv-content">
                <img src="{{ asset('/frontend/images/my-img/cust-support.jpg') }}" alt="Customer support agents on a call" loading="lazy">
                <p>As the world becomes more digital, there is a greater need than ever for businesses to establish genuine human connections with their customers. At <strong>Nexus Global Services</strong>, we believe every customer interaction is an opportunity to build your brand. Our support networks are integrated with aspects of data and experience to provide the customer with an intelligent, effective, and low-effort solution.</p>
                <p class="sv-lead">Support options include:</p>
                <ul class="sv-tags">
                    <li class="sv-tag"><span class="sv-ic"><svg aria-hidden="true"><use href="#ic-chat"/></svg></span>Chat</li>
                    <li class="sv-tag"><span class="sv-ic"><svg aria-hidden="true"><use href="#ic-voice"/></svg></span>Voice</li>
                    <li class="sv-tag"><span class="sv-ic"><svg aria-hidden="true"><use href="#ic-email"/></svg></span>Email</li>
                    <li class="sv-tag"><span class="sv-ic"><svg aria-hidden="true"><use href="#ic-text"/></svg></span>Text</li>
                    <li class="sv-tag"><span class="sv-ic"><svg aria-hidden="true"><use href="#ic-video"/></svg></span>Video</li>
                    <li class="sv-tag"><span class="sv-ic"><svg aria-hidden="true"><use href="#ic-bot"/></svg></span>Web, self-service, and bots</li>
                </ul>
            </div>
        </article>

        <!-- BPO -->
        <article class="sv-item" id="bpo">
            <header class="sv-title"><h2>BPO Services</h2></header>
            <div class="sv-content">
                <img src="{{ asset('/frontend/images/my-img/bpo.jpg') }}" alt="BPO team working at their desks" loading="lazy">
                <p><strong>Nexus Global Services</strong> recruit, develop, and retain the most exemplary individuals in business process outsourcing to serve your customers as if they were our own. We equip every agent with robust technologies and training programs to provide world-class customer experiences. Technology is essential to our data-driven, CX-first approach to delivering exceptional customer experiences that propel your brand forward.</p>
                <p class="sv-lead">We deliver exceptional customer experiences in the realm of:</p>
                <ul class="sv-tags">
                    <li class="sv-tag"><span class="sv-ic"><svg aria-hidden="true"><use href="#ic-transform"/></svg></span>Business Transformation</li>
                    <li class="sv-tag"><span class="sv-ic"><svg aria-hidden="true"><use href="#ic-briefcase"/></svg></span>Back Office</li>
                    <li class="sv-tag"><span class="sv-ic"><svg aria-hidden="true"><use href="#ic-bank"/></svg></span>Banking Operations</li>
                    <li class="sv-tag"><span class="sv-ic"><svg aria-hidden="true"><use href="#ic-recruit"/></svg></span>Recruitment Process</li>
                </ul>
            </div>
        </article>

        <!-- Back-Office -->
        <article class="sv-item" id="back-office">
            <header class="sv-title"><h2>Back-Office Support</h2></header>
            <div class="sv-content">
                <img src="{{ asset('/frontend/images/my-img/back-office.jpg') }}" alt="Back-office professionals in a meeting" loading="lazy">
                <p>Back Office Support services are available to assist you in expanding your strategic planning operations support or simply meeting your payroll or other monthly obligations.</p>
                <p><strong>Nexus Global Services</strong> is ready to assist you in achieving your goals and objectives.</p>
                <p>Our human resources support staff is highly qualified and keeps up to date with continuous certifications &amp; seminars to make sure we are up to date on the latest information, techniques, and regulations in our field and across various industries.</p>
                <p>We assist you in achieving your business goals and objectives. Our team will be there for you every step, offering guidance and expertise as your strategic partner to help you grow your business.</p>
            </div>
        </article>

        <!-- Inbound & Outbound -->
        <article class="sv-item" id="inbound-outbound">
            <header class="sv-title"><h2>Inbound &amp; Outbound</h2></header>
            <div class="sv-content">
                <img src="{{ asset('/frontend/images/my-img/in-out.jpg') }}" alt="Call center agents wearing headsets" loading="lazy">
                <p><strong>Nexus Global Services</strong> is a cloud-based call center solution that uses Voice over Internet Protocol (VoIP). It offers a straightforward method for starting a call center from scratch. You do not need to invest in costly hardware or prolonged agent training.</p>
                <p>Our platform is designed to scale with your business, providing flexible features that enhance customer interactions and improve agent productivity. With seamless integration and real-time analytics, you can manage your call center efficiently from anywhere.</p>
                <p class="sv-lead">Our VoIP call center solution supports outbound and inbound communication. It includes many useful features, such as:</p>
                <ul class="sv-tags">
                    <li><a class="sv-tag" href="#customer-support"><span class="sv-ic"><svg aria-hidden="true"><use href="#ic-headset"/></svg></span>Customer Services</a></li>
                    <li><a class="sv-tag" href="#bpo"><span class="sv-ic"><svg aria-hidden="true"><use href="#ic-layers"/></svg></span>BPO Services</a></li>
                    <li><a class="sv-tag" href="#back-office"><span class="sv-ic"><svg aria-hidden="true"><use href="#ic-briefcase"/></svg></span>Back-Office Support</a></li>
                    <li><a class="sv-tag" href="#inbound-outbound"><span class="sv-ic"><svg aria-hidden="true"><use href="#ic-inout"/></svg></span>Inbound &amp; Outbound</a></li>
                    <li><a class="sv-tag" href="#web-development"><span class="sv-ic"><svg aria-hidden="true"><use href="#ic-code"/></svg></span>Web Design &amp; Development</a></li>
                    <li><a class="sv-tag" href="#digital-marketing"><span class="sv-ic"><svg aria-hidden="true"><use href="#ic-megaphone"/></svg></span>Digital Marketing Services</a></li>
                </ul>
            </div>
        </article>

        <!-- Web Design & Development -->
        <article class="sv-item" id="web-development">
            <header class="sv-title"><h2>Web Design &amp; Development</h2></header>
            <div class="sv-content">
                <img src="{{ asset('/frontend/images/my-img/web.avif') }}" alt="Developer working on code" loading="lazy">
                <p>We are committed to providing innovative solutions that meet your requirements. Our expert PHP developers work on back-end or front-end development for web &amp; mobile apps, as well as code customization and legacy code migration.</p>
                <p>We are ready to begin your next project.</p>
                <p><strong>Nexus Global Services</strong> can work on every aspect of the project (from front-end design to back-end integration) or specific parts based on your needs, whether you are starting a new project from scratch or need development on an existing product.</p>
            </div>
        </article>

        <!-- Digital Marketing -->
        <article class="sv-item" id="digital-marketing">
            <header class="sv-title"><h2>Digital Marketing Services</h2></header>
            <div class="sv-content">
                <img src="{{ asset('/frontend/images/my-img/digital-market.avif') }}" alt="Marketing team reviewing analytics" loading="lazy">
                <p>We get your business in front of people who need your services using our search engine optimization and digital marketing services. Get your fully customizable and all-inclusive online marketing strategies.</p>
                <p><strong>Nexus Global Services</strong> displays the exact work that is being paid for, and our programs are designed to accomplish a specific number of tasks.</p>
                <p>The team is dedicated to forming long-term relationships with each client. We collaborate with you to develop a unique strategy for your company. Our tried-and-true strategies and methodologies produce results while maximizing your return on investment.</p>
            </div>
        </article>

    </div>
</section>
@endsection