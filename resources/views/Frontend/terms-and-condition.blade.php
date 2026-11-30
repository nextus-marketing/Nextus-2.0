@extends('layouts.frontend')
@section('title') Terms & Conditions | Nextus Global Services @endsection
@section('meta')
    <meta name="description" content="Review the Terms and Conditions governing the use of the Nextus Global Services Pvt Ltd website and our business process outsourcing services.">
    <meta name="keywords" content="Nextus Global Services terms and conditions, website terms of use, service agreement">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://nextusglobalservices.com/terms-and-condition">
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Terms & Conditions | Nextus Global Services">
    <meta property="og:description" content="Review the Terms and Conditions governing the use of the Nextus Global Services Pvt Ltd website and our business process outsourcing services.">
    <meta property="og:url" content="https://nextusglobalservices.com/terms-and-condition">
    <meta property="og:site_name" content="Nextus Global Services">
    <meta property="og:locale" content="en_IN">
    <meta property="og:image" content="https://nextusglobalservices.com/frontend/images/my-img/business-service.jpg">
    <meta property="og:image:alt" content="Terms & Conditions - Nextus Global Services">
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Terms & Conditions | Nextus Global Services">
    <meta name="twitter:description" content="Review the Terms and Conditions governing the use of the Nextus Global Services Pvt Ltd website and our business process outsourcing services.">
    <meta name="twitter:image" content="https://nextusglobalservices.com/frontend/images/my-img/business-service.jpg">
@endsection
@section('content')

<!-- Page Header Section Start -->
<div class="page-header bg-section parallaxie">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-header-box">
                    <h1 class="text-anime-style-3" data-cursor="-opaque">Terms &amp; Conditions</h1>
                    <nav class="wow fadeInUp">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/">home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Terms &amp; Conditions</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page Header Section End -->

<style>
    /* ---------- Terms &amp; Conditions: editorial, numbered (scoped .pp-) ---------- */
    .pp { font-family: var(--default-font); background: #FAFAFA; color: var(--text-color); padding: 32px 0 64px; }
    .pp-wrap { max-width: 1240px; margin: 0 auto; padding: 0 20px; }
    .pp-layout { display: grid; grid-template-columns: 1fr; gap: 8px; }

    /* Sidebar */
    .pp-side { min-width: 0; }
    .pp-label { margin: 0 0 14px; font-size: 12px; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; color: var(--primary-color); }
    .pp-nav { display: flex; gap: 8px; margin: 0; padding: 0 0 8px; list-style: none; overflow-x: auto; scrollbar-width: none; }
    .pp-nav::-webkit-scrollbar { display: none; }
    .pp-nav a {
        display: block; white-space: nowrap; padding: 8px 16px; border-radius: 100px;
        border: 1px solid var(--divider-color); background: var(--white-color);
        font-size: 14px; font-weight: 500; color: var(--text-color); text-decoration: none;
    }
    .pp-nav a.is-active { background: var(--primary-color); border-color: var(--primary-color); color: var(--white-color); }
    .pp-ask { display: none; }
    .pp a:focus-visible { outline: 3px solid var(--accent-color); outline-offset: 3px; border-radius: 4px; }

    /* Sections */
    .pp-sections { counter-reset: sec; }
    .pp-section {
        counter-increment: sec; padding: 32px 0; border-bottom: 1px solid var(--divider-color);
        scroll-margin-top: 90px; display: grid; grid-template-columns: 1fr; gap: 6px;
    }
    .pp-section:last-child { border-bottom: 0; }
    .pp-section::before {
        content: counter(sec, decimal-leading-zero); font-size: 14px; font-weight: 600; color: var(--accent-secondary-color);
    }
    .pp-body { min-width: 0; }
    .pp-section h2 {
        font-family: var(--accent-font); font-weight: 500; color: var(--primary-color);
        font-size: clamp(22px, 2.4vw, 29px); line-height: 1.25; letter-spacing: -0.01em; margin: 0 0 16px;
    }
    .pp-section h3 { font-family: var(--accent-font); font-weight: 600; font-size: 17px; line-height: 1.35; color: var(--primary-color); margin: 26px 0 10px; }
    .pp-section p { font-size: 16px; line-height: 1.8; margin: 0 0 14px; max-width: 78ch; }
    .pp-section strong { color: var(--primary-color); font-weight: 600; }
    .pp-section p a, .pp-defs a { color: var(--accent-secondary-color); text-decoration: underline; text-underline-offset: 3px; text-decoration-color: #52c0c380; }
    .pp-date { font-size: 14px !important; font-weight: 600; color: var(--accent-secondary-color) !important; margin-bottom: 18px !important; }

    /* Callout */
    .pp-callout {
        margin: 24px 0 0; padding: 22px 26px; border-radius: 6px 16px 16px 6px; max-width: 78ch;
        background: linear-gradient(90deg, #52c0c31F, #52c0c30A);
        border: 1px solid #52c0c340; border-left: 4px solid var(--accent-secondary-color);
    }
    .pp-callout p { margin: 0; color: var(--primary-color); }

    /* Icon cards */
    .pp-cards { display: grid; grid-template-columns: 1fr; gap: 12px; margin: 4px 0 18px; max-width: 78ch; }
    .pp-card {
        display: flex; align-items: center; gap: 16px; padding: 14px 18px; background: var(--white-color);
        border: 1px solid var(--divider-color); border-radius: 16px; font-size: 16px; color: var(--primary-color);
    }
    .pp-ic {
        flex: none; width: 42px; height: 42px; border-radius: 12px; background: #52c0c326; color: var(--accent-secondary-color);
        display: inline-flex; align-items: center; justify-content: center;
    }
    .pp-ic svg { width: 20px; height: 20px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

    /* Lists */
    .pp-list { margin: 0 0 16px; padding: 0; list-style: none; max-width: 78ch; }
    .pp-list > li { position: relative; padding-left: 26px; margin-bottom: 14px; font-size: 16px; line-height: 1.75; }
    .pp-list > li::before { content: ""; position: absolute; left: 4px; top: 12px; width: 8px; height: 8px; border-radius: 50%; background: var(--accent-color); }
    .pp-list .pp-list { margin: 10px 0 0; }

    /* Definitions: compact rows (term | meaning), no boxes */
    .pp-defs { margin: 0; display: block; border-top: 1px solid var(--divider-color); }
    .pp-defs > div {
        display: grid; grid-template-columns: 1fr; gap: 2px; padding: 14px 0;
        border-bottom: 1px solid var(--divider-color);
    }
    .pp-defs dt { font-weight: 600; font-size: 15.5px; color: var(--primary-color); }
    .pp-defs dd { margin: 0; font-size: 15.5px; line-height: 1.7; }
    @media (min-width: 768px) { .pp-defs > div { grid-template-columns: 170px 1fr; gap: 28px; } }

    /* Contact */
    .pp-contact { display: grid; grid-template-columns: 1fr; gap: 12px; max-width: 78ch; }
    .pp-contact a {
        display: flex; align-items: center; gap: 16px; padding: 14px 18px; background: var(--white-color);
        border: 1px solid var(--divider-color); border-radius: 16px; color: var(--primary-color);
        text-decoration: none; font-weight: 500; word-break: break-word;
    }
    .pp-contact a:hover { border-color: var(--accent-color); }
    .pp-contact small { display: block; font-size: 13px; color: var(--text-color); }

    @media (min-width: 640px) { .pp-cards, .pp-contact { grid-template-columns: 1fr 1fr; } }
    @media (min-width: 992px) {
        .pp { padding: 56px 0 88px; }
        .pp-layout { grid-template-columns: 270px 1fr; gap: 48px; }
        .pp-side { position: sticky; top: 96px; align-self: start; padding-top: 34px; max-height: calc(100vh - 110px); overflow-y: auto; scrollbar-width: thin; }
        .pp-nav { flex-direction: column; gap: 0; overflow: visible; padding: 0; }
        .pp-nav a {
            position: relative; padding: 9px 0 9px 22px; border: 0; border-radius: 0; background: none;
            font-size: 15px; white-space: normal;
        }
        .pp-nav a::before {
            content: ""; position: absolute; left: 0; top: 50%; width: 6px; height: 6px; margin-top: -3px;
            border-radius: 50%; background: #0A111933; transition: background .2s;
        }
        .pp-nav a:hover { color: var(--primary-color); }
        .pp-nav a.is-active { background: none; color: var(--accent-secondary-color); font-weight: 600; }
        .pp-nav a.is-active::before { background: var(--accent-secondary-color); }
        .pp-ask { display: block; margin-top: 24px; padding-top: 24px; border-top: 1px solid var(--divider-color); font-size: 14.5px; }
        .pp-ask strong { display: block; color: var(--primary-color); margin-bottom: 4px; }
        .pp-ask a { color: var(--accent-secondary-color); text-decoration: none; word-break: break-word; }
        .pp-section { grid-template-columns: 64px 1fr; gap: 0; padding: 44px 0; }
        .pp-section::before { padding-top: 6px; }
    }
</style>

<section class="pp" aria-label="Terms and Conditions">
    <div class="pp-wrap">
        <div class="pp-layout">

            <aside class="pp-side">
                <p class="pp-label">On this page</p>
                <ul class="pp-nav">
                    <li><a href="#introduction">Introduction</a></li>
                    <li><a href="#interpretation-definitions">Definitions</a></li>
                    <li><a href="#acknowledgment">Acknowledgment</a></li>
                    <li><a href="#links">Other Websites</a></li>
                    <li><a href="#termination">Termination</a></li>
                    <li><a href="#liability">Limitation of Liability</a></li>
                    <li><a href="#as-is">“AS IS” Disclaimer</a></li>
                    <li><a href="#governing-law">Governing Law</a></li>
                    <li><a href="#disputes">Disputes Resolution</a></li>
                    <li><a href="#eu-users">EU Users</a></li>
                    <li><a href="#us-compliance">US Legal Compliance</a></li>
                    <li><a href="#severability">Severability &amp; Waiver</a></li>
                    <li><a href="#translation">Translation</a></li>
                    <li><a href="#changes">Changes</a></li>
                    <li><a href="#contact">Contact Us</a></li>
                    <li><a href="#disclaimer">Disclaimer</a></li>
                </ul>
                <div class="pp-ask">
                    <strong>Questions?</strong>
                    Write to us at<br>
                    <a href="mailto:hr@nextusglobalservices.com">hr@nextusglobalservices.com</a>
                </div>
            </aside>

            <div class="pp-sections">
            <section class="pp-section" id="introduction">
                <div class="pp-body">
                    <h2>Introduction</h2>
                    <p class="pp-date">Last updated: September 02, 2022</p>
                    <div class="pp-callout">
                        <p>Please read these terms and conditions carefully before using Our Service.</p>
                    </div>
                </div>
            </section>
            <section class="pp-section" id="interpretation-definitions">
                <div class="pp-body">
                    <h2>Interpretation and Definitions</h2>
                    <h3>Interpretation</h3>
                    <p>The words of which the initial letter is capitalized have meanings defined under the following conditions. The following definitions shall have the same meaning regardless of whether they appear in singular or in plural.</p>
                    <h3>Definitions</h3>
                    <p>For the purposes of these Terms and Conditions:</p>
                    <dl class="pp-defs">
                        <div><dt>Affiliate</dt><dd>means an entity that controls, is controlled by or is under common control with a party, where “control” means ownership of 50% or more of the shares, equity interest or other securities entitled to vote for election of directors or other managing authority.</dd></div>
                        <div><dt>Country</dt><dd>refers to: Delhi, India</dd></div>
                        <div><dt>Company</dt><dd>(referred to as either “the Company”, “We”, “Us” or “Our” in this Agreement) refers to Nextus Global Services, #.</dd></div>
                        <div><dt>Device</dt><dd>means any device that can access the Service such as a computer, a cellphone or a digital tablet.</dd></div>
                        <div><dt>Personal Data</dt><dd>is any information that relates to an identified or identifiable individual.</dd></div>
                        <div><dt>Service</dt><dd>Refers to the Website.</dd></div>
                        <div><dt>Terms and Conditions</dt><dd>(also referred as “Terms”) mean these Terms and Conditions that form the entire agreement between You and the Company regarding the use of the Service.</dd></div>
                        <div><dt>Third-party Social Media Service</dt><dd>means any services or content (including data, information, products or services) provided by a third-party that may be displayed, included or made available by the Service.</dd></div>
                        <div><dt>Website</dt><dd>refers to Nextus Global Services, accessible from <a href="http://nextusglobalservices.com/">http://nextusglobalservices.com/</a></dd></div>
                        <div><dt>You</dt><dd>means the individual accessing or using the Service, or the company, or other legal entity on behalf of which such individual is accessing or using the Service, as applicable.</dd></div>
                    </dl>
                </div>
            </section>
            <section class="pp-section" id="acknowledgment">
                <div class="pp-body">
                    <h2>Acknowledgment</h2>
                    <p>These are the Terms and Conditions governing the use of this Service and the agreement that operates between You and the Company. These Terms and Conditions set out the rights and obligations of all users regarding the use of the Service.</p>
                    <p>Your access to and use of the Service is conditioned on Your acceptance of and compliance with these Terms and Conditions. These Terms and Conditions apply to all visitors, users and others who access or use the Service.</p>
                    <p>By accessing or using the Service You agree to be bound by these Terms and Conditions. If You disagree with any part of these Terms and Conditions then You may not access the Service.</p>
                    <p>You represent that you are over the age of 18. The Company does not permit those under 18 to use the Service.</p>
                    <p>Your access to and use of the Service is also conditioned on Your acceptance of and compliance with the Privacy Policy of the Company. Our Privacy Policy describes Our policies and procedures on the collection, use and disclosure of Your personal information when You use the Application or the Website and tells You about Your privacy rights and how the law protects You. Please read Our Privacy Policy carefully before using Our Service.</p>
                </div>
            </section>
            <section class="pp-section" id="links">
                <div class="pp-body">
                    <h2>Links to Other Websites</h2>
                    <p>Our Service may contain links to third-party web sites or services that are not owned or controlled by the Company.</p>
                    <p>The Company has no control over, and assumes no responsibility for, the content, privacy policies, or practices of any third party web sites or services. You further acknowledge and agree that the Company shall not be responsible or liable, directly or indirectly, for any damage or loss caused or alleged to be caused by or in connection with the use of or reliance on any such content, goods or services available on or through any such web sites or services.</p>
                    <p>We strongly advise You to read the terms and conditions and privacy policies of any third-party web sites or services that You visit.</p>
                </div>
            </section>
            <section class="pp-section" id="termination">
                <div class="pp-body">
                    <h2>Termination</h2>
                    <p>We may terminate or suspend Your access immediately, without prior notice or liability, for any reason whatsoever, including without limitation if You breach these Terms and Conditions.</p>
                    <p>Upon termination, Your right to use the Service will cease immediately.</p>
                </div>
            </section>
            <section class="pp-section" id="liability">
                <div class="pp-body">
                    <h2>Limitation of Liability</h2>
                    <p>Notwithstanding any damages that You might incur, the entire liability of the Company and any of its suppliers under any provision of this Terms and Your exclusive remedy for all of the foregoing shall be limited to the amount actually paid by You through the Service or 100 USD if You haven’t purchased anything through the Service.</p>
                    <p>To the maximum extent permitted by applicable law, in no event shall the Company or its suppliers be liable for any special, incidental, indirect, or consequential damages whatsoever (including, but not limited to, damages for loss of profits, loss of data or other information, for business interruption, for personal injury, loss of privacy arising out of or in any way related to the use of or inability to use the Service, third-party software and/or third-party hardware used with the Service, or otherwise in connection with any provision of this Terms), even if the Company or any supplier has been advised of the possibility of such damages and even if the remedy fails of its essential purpose.</p>
                    <p>Some states do not allow the exclusion of implied warranties or limitation of liability for incidental or consequential damages, which means that some of the above limitations may not apply. In these states, each party’s liability will be limited to the greatest extent permitted by law.</p>
                </div>
            </section>
            <section class="pp-section" id="as-is">
                <div class="pp-body">
                    <h2>“AS IS” and “AS AVAILABLE” Disclaimer</h2>
                    <p>The Service is provided to You “AS IS” and “AS AVAILABLE” and with all faults and defects without warranty of any kind. To the maximum extent permitted under applicable law, the Company, on its own behalf and on behalf of its Affiliates and its and their respective licensors and service providers, expressly disclaims all warranties, whether express, implied, statutory or otherwise, with respect to the Service, including all implied warranties of merchantability, fitness for a particular purpose, title and non-infringement, and warranties that may arise out of course of dealing, course of performance, usage or trade practice. Without limitation to the foregoing, the Company provides no warranty or undertaking, and makes no representation of any kind that the Service will meet Your requirements, achieve any intended results, be compatible or work with any other software, applications, systems or services, operate without interruption, meet any performance or reliability standards or be error free or that any errors or defects can or will be corrected.</p>
                    <p>Without limiting the foregoing, neither the Company nor any of the company’s provider makes any representation or warranty of any kind, express or implied: (i) as to the operation or availability of the Service, or the information, content, and materials or products included thereon; (ii) that the Service will be uninterrupted or error-free; (iii) as to the accuracy, reliability, or currency of any information or content provided through the Service; or (iv) that the Service, its servers, the content, or e-mails sent from or on behalf of the Company are free of viruses, scripts, trojan horses, worms, malware, timebombs or other harmful components.</p>
                    <p>Some jurisdictions do not allow the exclusion of certain types of warranties or limitations on applicable statutory rights of a consumer, so some or all of the above exclusions and limitations may not apply to You. But in such a case the exclusions and limitations set forth in this section shall be applied to the greatest extent enforceable under applicable law.</p>
                </div>
            </section>
            <section class="pp-section" id="governing-law">
                <div class="pp-body">
                    <h2>Governing Law</h2>
                    <p>The laws of the Country, excluding its conflicts of law rules, shall govern this Terms and Your use of the Service. Your use of the Application may also be subject to other local, state, national, or international laws.</p>
                </div>
            </section>
            <section class="pp-section" id="disputes">
                <div class="pp-body">
                    <h2>Disputes Resolution</h2>
                    <p>If You have any concern or dispute about the Service, You agree to first try to resolve the dispute informally by contacting the Company.</p>
                </div>
            </section>
            <section class="pp-section" id="eu-users">
                <div class="pp-body">
                    <h2>For European Union (EU) Users</h2>
                    <p>If You are a European Union consumer, you will benefit from any mandatory provisions of the law of the country in which you are resident in.</p>
                </div>
            </section>
            <section class="pp-section" id="us-compliance">
                <div class="pp-body">
                    <h2>United States Legal Compliance</h2>
                    <p>You represent and warrant that (i) You are not located in a country that is subject to the United States government embargo, or that has been designated by the United States government as a “terrorist supporting” country, and (ii) You are not listed on any United States government list of prohibited or restricted parties.</p>
                </div>
            </section>
            <section class="pp-section" id="severability">
                <div class="pp-body">
                    <h2>Severability and Waiver</h2>
                    <h3>Severability</h3>
                    <p>If any provision of these Terms is held to be unenforceable or invalid, such provision will be changed and interpreted to accomplish the objectives of such provision to the greatest extent possible under applicable law and the remaining provisions will continue in full force and effect.</p>
                    <h3>Links to Other Websites</h3>
                    <p>Our Service may contain links to other websites that are not operated by Us. If You click on a third party link, You will be directed to that third party’s site. We strongly advise You to review the Privacy Policy of every site You visit.</p>
                    <p>We have no control over and assume no responsibility for the content, privacy policies or practices of any third party sites or services.</p>
                    <h3>Waiver</h3>
                    <p>Except as provided herein, the failure to exercise a right or to require performance of an obligation under these Terms shall not effect a party’s ability to exercise such right or require such performance at any time thereafter nor shall the waiver of a breach constitute a waiver of any subsequent breach.</p>
                </div>
            </section>
            <section class="pp-section" id="translation">
                <div class="pp-body">
                    <h2>Translation Interpretation</h2>
                    <p>These Terms and Conditions may have been translated if We have made them available to You on our Service. You agree that the original English text shall prevail in the case of a dispute.</p>
                </div>
            </section>
            <section class="pp-section" id="changes">
                <div class="pp-body">
                    <h2>Changes to These Terms and Conditions</h2>
                    <p>We reserve the right, at Our sole discretion, to modify or replace these Terms at any time. If a revision is material We will make reasonable efforts to provide at least 30 days’ notice prior to any new terms taking effect. What constitutes a material change will be determined at Our sole discretion.</p>
                    <p>By continuing to access or use Our Service after those revisions become effective, You agree to be bound by the revised terms. If You do not agree to the new terms, in whole or in part, please stop using the website and the Service.</p>
                </div>
            </section>
            <section class="pp-section" id="contact">
                <div class="pp-body">
                    <h2>Contact Us</h2>
                    <p>If you have any questions about this Privacy Policy, You can contact us:</p>
                    <div class="pp-contact">
                    <a href="mailto:hr@nextusglobalservices.com">
                        <span class="pp-ic"><svg aria-hidden="true" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg></span>
                        <span><small>Email</small>hr@nextusglobalservices.com</span>
                    </a>
                    <a href="tel:+918956666659">
                        <span class="pp-ic"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg></span>
                        <span><small>Phone</small>+91 895 666 6659</span>
                    </a>
                </div>
            
                </div>
            </section>
            <section class="pp-section" id="disclaimer">
                <div class="pp-body">
                    <h2>Disclaimer</h2>
                    <p>The information contained in Nextus global services Pvt Ltd website is for general information purposes only. The information is provided by Nextus and while we aim to keep the information up-to-date and correct, we make no representations or warranties of any kind, express or implied, about the completeness, accuracy, reliability, suitability or availability with respect to the website or the information, products, or services contained on the website for any purpose. Any dependency you place on such information is therefore strictly at your own risk.</p>
                    <p>In no event will we be liable for any loss or damage including without limitation, indirect or consequential loss or damage, or any loss or damage whatsoever arising from loss of data or in connection with the use of this website.</p>
                    <p>We make every effort to keep the website up and running smoothly. However, Nextus takes no responsibility for and will not be liable for the website being temporarily unavailable due to technical issues beyond our control.</p>
                </div>
            </section>
            </div>
        </div>
    </div>
</section>

<script>
    // Highlight the sidebar entry for the section being read
    (function () {
        if (!('IntersectionObserver' in window)) return;
        var links = document.querySelectorAll('.pp-nav a'), map = {};
        links.forEach(function (a) { map[a.getAttribute('href').slice(1)] = a; });
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (!e.isIntersecting) return;
                links.forEach(function (a) { a.classList.remove('is-active'); });
                var a = map[e.target.id];
                if (a) { a.classList.add('is-active'); a.scrollIntoView({ block: 'nearest', inline: 'center' }); }
            });
        }, { rootMargin: '-20% 0px -70% 0px' });
        document.querySelectorAll('.pp-section').forEach(function (s) { io.observe(s); });
    })();
</script>
@endsection