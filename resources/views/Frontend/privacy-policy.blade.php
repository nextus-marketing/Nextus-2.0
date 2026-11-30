@extends('layouts.frontend')
@section('title') Privacy Policy | Nextus Global Services @endsection
@section('meta')
    <meta name="description" content="Read the Privacy Policy of Nextus Global Services Pvt Ltd to understand how we collect, use, protect, and manage your personal data and information.">
    <meta name="keywords" content="Nextus Global Services privacy policy, data protection, GDPR compliance, personal information policy">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://nextusglobalservices.com/privacy-policy">
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Privacy Policy | Nextus Global Services">
    <meta property="og:description" content="Read the Privacy Policy of Nextus Global Services Pvt Ltd to understand how we collect, use, protect, and manage your personal data and information.">
    <meta property="og:url" content="https://nextusglobalservices.com/privacy-policy">
    <meta property="og:site_name" content="Nextus Global Services">
    <meta property="og:locale" content="en_IN">
    <meta property="og:image" content="https://nextusglobalservices.com/frontend/images/my-img/business-service.jpg">
    <meta property="og:image:alt" content="Privacy Policy - Nextus Global Services">
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Privacy Policy | Nextus Global Services">
    <meta name="twitter:description" content="Read the Privacy Policy of Nextus Global Services Pvt Ltd to understand how we collect, use, protect, and manage your personal data and information.">
    <meta name="twitter:image" content="https://nextusglobalservices.com/frontend/images/my-img/business-service.jpg">
@endsection
@section('content')

<!-- Page Header Section Start -->
<div class="page-header bg-section parallaxie">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-header-box">
                    <h1 class="text-anime-style-3" data-cursor="-opaque">Privacy Policy</h1>
                    <nav class="wow fadeInUp">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/">home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Privacy Policy</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page Header Section End -->

<style>
    /* ---------- Privacy Policy v3: editorial, numbered (scoped .pp-) ---------- */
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
        .pp-side { position: sticky; top: 96px; align-self: start; padding-top: 34px; }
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

<section class="pp" aria-label="Privacy Policy">
    <div class="pp-wrap">
        <div class="pp-layout">

            <aside class="pp-side">
                <p class="pp-label">On this page</p>
                <ul class="pp-nav">
                    <li><a href="#introduction">Introduction</a></li>
                    <li><a href="#interpretation-definitions">Definitions</a></li>
                    <li><a href="#collecting-data">What We Collect</a></li>
                    <li><a href="#use-of-data">How We Use It</a></li>
                    <li><a href="#retention">Retention</a></li>
                    <li><a href="#transfer">Transfer</a></li>
                    <li><a href="#disclosure">Disclosure</a></li>
                    <li><a href="#security">Security</a></li>
                    <li><a href="#children">Children’s Privacy</a></li>
                    <li><a href="#links">Other Websites</a></li>
                    <li><a href="#changes">Changes</a></li>
                    <li><a href="#contact">Contact Us</a></li>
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
                    <p>This Privacy Policy describes our policies and procedures on the collection, use, and disclosure of your information when you use the Service and tells you about your privacy rights and how the law protects you.</p>
                    <div class="pp-callout">
                        <p>We use your personal data to provide and improve the Service. By using the Service, you agree to the collection and use of information in accordance with this Privacy Policy.</p>
                    </div>
                </div>
            </section>
            <section class="pp-section" id="interpretation-definitions">
                <div class="pp-body">
                <h2>Interpretation and Definitions</h2>
                <h3>Interpretation</h3>
                <p>Words with capitalized initials have meanings defined under the following conditions. These definitions shall apply whether in singular or plural.</p>

                <h3>Definitions</h3>
                <dl class="pp-defs">
                    <div><dt>Account</dt><dd>means a unique account created for You to access our Service or parts of our Service.</dd></div>
                    <div><dt>Company</dt><dd>(referred to as either “the Company”, “We”, “Us” or “Our” in this Agreement) refers to Nextus Global Services, #.</dd></div>
                    <div><dt>Cookies</dt><dd>are small files that are placed on Your computer, mobile device or any other device by a website, containing the details of Your browsing history on that website among its many uses.</dd></div>
                    <div><dt>Country</dt><dd>refers to Delhi, India</dd></div>
                    <div><dt>Device</dt><dd>means any device that can access the Service such as a computer, a cellphone or a digital tablet.</dd></div>
                    <div><dt>Personal Data</dt><dd>is any information that relates to an identified or identifiable individual.</dd></div>
                    <div><dt>Service</dt><dd>Refers to the Website.</dd></div>
                    <div><dt>Service Provider</dt><dd>means any natural or legal person who processes the data on behalf of the Company. It refers to third-party companies or individuals employed by the Company to facilitate the Service, to provide the Service on behalf of the Company, to perform services related to the Service or to assist the Company in analyzing how the Service is used.</dd></div>
                    <div><dt>Usage Data</dt><dd>refers to data collected automatically, either generated by the use of the Service or from the Service infrastructure itself (for example, the duration of a page visit).</dd></div>
                    <div><dt>Website</dt><dd>refers to Nextus Global Services, accessible from <a href="http://nextusglobalservices.com/">http://nextusglobalservices.com/</a></dd></div>
                    <div><dt>You</dt><dd>means the individual accessing or using the Service, or the company, or other legal entity on behalf of which such individual is accessing or using the Service, as applicable.</dd></div>
                </dl>
            </div>
            </section>
            <section class="pp-section" id="collecting-data">
                <div class="pp-body">
                <h2>Collecting and Using Your Personal Data</h2>
                <h3>Types of Data Collected</h3>

                <p><strong>Personal Data</strong></p>
                <p>While using Our Service, We may ask You to provide Us with certain personally identifiable information that can be used to contact or identify You. Personally identifiable information may include, but is not limited to:</p>
                <div class="pp-cards">
                    <div class="pp-card"><span class="pp-ic"><svg aria-hidden="true" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg></span>Email address</div>
                    <div class="pp-card"><span class="pp-ic"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>First and last name</div>
                    <div class="pp-card"><span class="pp-ic"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg></span>Phone number</div>
                    <div class="pp-card"><span class="pp-ic"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg></span>Usage Data</div>
                </div>

                <p><strong>Usage Data</strong></p>
                <p>Usage Data is collected automatically when using the Service.</p>
                <p>Usage Data may include information such as Your Device’s Internet Protocol address (e.g. IP address), browser type, browser version, the pages of our Service that You visit, the time and date of Your visit, the time spent on those pages, unique device identifiers and other diagnostic data.</p>
                <p>When You access the Service by or through a mobile device, We may collect certain information automatically, including, but not limited to, the type of mobile device You use, Your mobile device unique ID, the IP address of Your mobile device, Your mobile operating system, the type of mobile Internet browser You use, unique device identifiers and other diagnostic data.</p>
                <p>We may also collect information that Your browser sends whenever You visit our Service or when You access the Service by or through a mobile device.</p>

                <h3>Tracking Technologies and Cookies</h3>
                <p>We use Cookies and similar tracking technologies to track the activity on Our Service and store certain information. Tracking technologies used are beacons, tags, and scripts to collect and track information and to improve and analyze Our Service. The technologies We use may include:</p>
                <ul class="pp-list">
                    <li><strong>Cookies or Browser Cookies:</strong> A cookie is a small file placed on Your Device. You can instruct Your browser to refuse all Cookies or to indicate when a Cookie is being sent. However, if You do not accept Cookies, You may not be able to use some parts of our Service. Unless you have adjusted Your browser setting so that it will refuse Cookies, our Service may use Cookies.</li>
                    <li><strong>Web Beacons:</strong> Certain sections of our Service and our emails may contain small electronic files known as web beacons (also referred to as clear gifs, pixel tags, and single-pixel gifs) that permit the Company, for example, to count users who have visited those pages or opened an email and for other related website statistics (for example, recording the popularity of a certain section and verifying system and server integrity).</li>
                </ul>
                <p>Cookies can be “Persistent” or “Session” Cookies. Persistent Cookies remain on Your personal computer or mobile device when You go offline, while Session Cookies are deleted as soon as You close Your web browser.</p>
            </div>
            </section>
            <section class="pp-section" id="use-of-data">
                <div class="pp-body">
                <h2>Use of Your Personal Data</h2>
                <p>The Company may use Personal Data for the following purposes:</p>
                <ul class="pp-list">
                    <li><strong>To provide and maintain the Service:</strong> including to monitor the usage of our Service.</li>
                    <li><strong>To manage your Account:</strong> to manage Your registration as a user of the Service. The Personal Data You provide can give You access to different functionalities of the Service that are available to You as a registered user.</li>
                    <li><strong>To perform contractual obligations:</strong> the development, compliance and undertaking of the purchase contract for the products, items or services You have purchased or of any other contract with Us through the Service.</li>
                    <li><strong>To contact you:</strong> To contact You by email, telephone calls, SMS, or other equivalent forms of electronic communication, such as a mobile application’s push notifications regarding updates or informative communications related to the functionalities, products or contracted services, including the security updates, when necessary or reasonable for their implementation.</li>
                    <li><strong>To provide You</strong> with news, special offers and general information about other goods, services and events which we offer that are similar to those that you have already purchased or enquired about unless You have opted not to receive such information.</li>
                    <li><strong>To manage user requests:</strong> To attend and manage Your requests to Us.</li>
                    <li><strong>For business transfers:</strong> We may use Your information to evaluate or conduct a merger, divestiture, restructuring, reorganization, dissolution, or other sale or transfer of some or all of Our assets, whether as a going concern or as part of bankruptcy, liquidation, or similar proceeding, in which Personal Data held by Us about our Service users is among the assets transferred.</li>
                    <li><strong>For other purposes:</strong> We may use Your information for other purposes, such as data analysis, identifying usage trends, determining the effectiveness of our promotional campaigns and to evaluate and improve our Service, products, services, marketing and your experience.</li>
                </ul>

                <h3>We may share Your personal information in the following situations:</h3>
                <ul class="pp-list">
                    <li><strong>With Service Providers:</strong> We may share Your personal information with Service Providers to monitor and analyze the use of our Service, to contact You.</li>
                    <li><strong>For business transfers:</strong> We may share or transfer Your personal information in connection with, or during negotiations of, any merger, sale of Company assets, financing, or acquisition of all or a portion of Our business to another company.</li>
                    <li><strong>With Affiliates:</strong> We may share Your information with Our affiliates, in which case we will require those affiliates to honor this Privacy Policy. Affiliates include Our parent company and any other subsidiaries, joint venture partners or other companies that We control or that are under common control with Us.</li>
                    <li><strong>With Business Partners:</strong> We may share Your information with Our business partners to offer You certain products, services or promotions.</li>
                    <li><strong>With other users:</strong> when You share personal information or otherwise interact in the public areas with other users, such information may be viewed by all users and may be publicly distributed outside.</li>
                    <li><strong>With Your consent:</strong> We may disclose Your personal information for any other purpose with Your consent.</li>
                </ul>
            </div>
            </section>
            <section class="pp-section" id="retention">
                <div class="pp-body">
                <h2>Retention of Your Personal Data</h2>
                <p>The Company will retain Your Personal Data only for as long as is necessary for the purposes set out in this Privacy Policy. We will retain and use Your Personal Data to the extent necessary to comply with our legal obligations (for example, if we are required to retain your data to comply with applicable laws), resolve disputes, and enforce our legal agreements and policies.</p>
                <p>The Company will also retain Usage Data for internal analysis purposes. Usage Data is generally retained for a shorter period of time, except when this data is used to strengthen the security or to improve the functionality of Our Service, or We are legally obligated to retain this data for longer time periods.</p>
            </div>
            </section>
            <section class="pp-section" id="transfer">
                <div class="pp-body">
                <h2>Transfer of Your Personal Data</h2>
                <p>Your information, including Personal Data, is processed at the Company’s operating offices and in any other places where the parties involved in the processing are located. It means that this information may be transferred to — and maintained on — computers located outside of Your state, province, country or other governmental jurisdiction where the data protection laws may differ than those from Your jurisdiction.</p>
                <p>Your consent to this Privacy Policy followed by Your submission of such information represents Your agreement to that transfer.</p>
                <p>The Company will take all steps reasonably necessary to ensure that Your data is treated securely and in accordance with this Privacy Policy and no transfer of Your Personal Data will take place to an organization or a country unless there are adequate controls in place including the security of Your data and other personal information.</p>
            </div>
            </section>
            <section class="pp-section" id="disclosure">
                <div class="pp-body">
                <h2>Disclosure of Your Personal Data</h2>
                <ul class="pp-list">
                    <li><strong>Business Transactions:</strong> If the Company is involved in a merger, acquisition or asset sale, Your Personal Data may be transferred. We will provide notice before Your Personal Data is transferred and becomes subject to a different Privacy Policy.</li>
                    <li><strong>Law Enforcement:</strong> Under certain circumstances, the Company may be required to disclose Your Personal Data if required to do so by law or in response to valid requests by public authorities (e.g. a court or a government agency).</li>
                    <li><strong>Other Legal Needs:</strong> The Company may disclose Your Personal Data in the good faith belief that such action is necessary to:
                        <ul class="pp-list">
                        <li>Comply with a legal obligation</li>
                        <li>Protect and defend the rights or property of the Company</li>
                        <li>Prevent or investigate possible wrongdoing in connection with the Service</li>
                        <li>Protect against legal liability</li>
                        </ul>
                    </li>
                </ul>
            </div>
            </section>
            <section class="pp-section" id="security">
                <div class="pp-body">
                <h2>Security of Your Personal Data</h2>
                <p>Our Service does not address anyone under the age of 13. We do not knowingly collect personally identifiable information from anyone under the age of 13. If You are a parent or guardian and You are aware that Your child has provided Us with Personal Data, please contact Us. If We become aware that We have collected Personal Data from anyone under the age of 13 without verification of parental consent, We take steps to remove that information from Our servers.</p>
            </div>
            </section>
            <section class="pp-section" id="children">
                <div class="pp-body">
                <h2>Children’s Privacy</h2>
                <p>We do not knowingly collect data from users under 13. Parents can contact us for data removal.</p>
            </div>
            </section>
            <section class="pp-section" id="links">
                <div class="pp-body">
                <h2>Links to Other Websites</h2>
                <p>Our Service may contain links to other websites that are not operated by Us. If You click on a third party link, You will be directed to that third party’s site. We strongly advise You to review the Privacy Policy of every site You visit.</p>
                <p>We have no control over and assume no responsibility for the content, privacy policies or practices of any third party sites or services.</p>
            </div>
            </section>
            <section class="pp-section" id="changes">
                <div class="pp-body">
                <h2>Changes to this Privacy Policy</h2>
                <p>We may update Our Privacy Policy from time to time. We will notify You of any changes by posting the new Privacy Policy on this page.</p>
                <p>We will let You know via email and/or a prominent notice on Our Service, prior to the change becoming effective and update the “Last updated” date at the top of this Privacy Policy.</p>
                <p>You are advised to review this Privacy Policy periodically for any changes. Changes to this Privacy Policy are effective when they are posted on this page.</p>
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