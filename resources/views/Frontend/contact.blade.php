@extends('layouts.frontend')
@section('title') Contact Us | Nextus Global Services @endsection
@section('meta')
    <meta name="description" content="Get in touch with Nextus Global Services Pvt Ltd in Kalyan (W). Contact our team at hr@nextusglobalservices.com or +91 895 666 6659 for outsourcing and business enquiries.">
    <meta name="keywords" content="Contact Nextus Global Services, Nextus Kalyan office, business enquiry, BPO outsourcing enquiry, hr@nextusglobalservices.com">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://nextusglobalservices.com/contact">
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Contact Us | Nextus Global Services">
    <meta property="og:description" content="Get in touch with Nextus Global Services Pvt Ltd in Kalyan (W). Contact our team at hr@nextusglobalservices.com or +91 895 666 6659 for outsourcing and business enquiries.">
    <meta property="og:url" content="https://nextusglobalservices.com/contact">
    <meta property="og:site_name" content="Nextus Global Services">
    <meta property="og:locale" content="en_IN">
    <meta property="og:image" content="https://nextusglobalservices.com/frontend/images/my-img/cust-support.jpg">
    <meta property="og:image:alt" content="Contact Nextus Global Services">
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Contact Us | Nextus Global Services">
    <meta name="twitter:description" content="Get in touch with Nextus Global Services Pvt Ltd in Kalyan (W). Contact our team at hr@nextusglobalservices.com or +91 895 666 6659 for outsourcing and business enquiries.">
    <meta name="twitter:image" content="https://nextusglobalservices.com/frontend/images/my-img/cust-support.jpg">
@endsection
@section('content')
<!-- Page Header Section Start -->
    <div class="page-header bg-section parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Contact Us</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/">home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header Section End -->

    <!-- Page Contact Us Start -->
    <div class="page-contact-us">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <!-- Contact Image Form Box Start -->
                    <div class="contact-content-form-box">                        
                        <div class="contact-us-content-box">
                            <div class="contact-us-content-header">
                                <div class="contact-us-content">
                                    <h2 class="text-anime-style-3" data-cursor="-opaque">Contact Us Today</h2>
                                    <p class="wow fadeInUp">Whether you have questions, require expert guidance, or are ready to start a project, we're here to provide support.</p>
                                </div>                            
    
                                <!-- Contact Info List Start -->
                                <div class="contact-info-list">
                                    <!-- Conatct Info Item Start -->
                                    <div class="contact-info-item wow fadeInUp" data-wow-delay="0.2s">
                                        <div class="icon-box">
                                            <img src="/frontend/images/icon-phone-primary.svg" alt="">
                                        </div>
                                        <div class="contact-info-item-content">
                                            <h3>Call Now!</h3>
                                            <p><a href="tel:+918956666659">+91 895 666 6659</a></p>
                                        </div>
                                    </div>
                                    <!-- Conatct Info Item End -->
    
                                    <!-- Conatct Info Item Start -->
                                    <div class="contact-info-item wow fadeInUp" data-wow-delay="0.4s">
                                        <div class="icon-box">
                                            <img src="/frontend/images/icon-mail-primary.svg" alt="">
                                        </div>
                                        <div class="contact-info-item-content">
                                            <h3>E-mail Us!</h3>
                                            <p><a href="mailto:hr@nextusglobalservices.com">hr@nextusglobalservices.com</a></p>
                                        </div>
                                    </div>
                                    <!-- Conatct Info Item End -->
    
                                    <!-- Conatct Info Item Start -->
                                    <div class="contact-info-item wow fadeInUp" data-wow-delay="0.6s">
                                        <div class="icon-box">
                                            <img src="/frontend/images/icon-location-primary.svg" alt="">
                                        </div>
                                        <div class="contact-info-item-content">
                                            <h3>Our Location!</h3>
                                            <p>203, 2nd Floor, Spring Avenue, Barave Rd, opp. Medicare Hospital, near Sai Chowk, Khadakpada, Kalyan, Maharashtra 421301</p>
                                        </div>
                                    </div>
                                    <!-- Conatct Info Item End -->
                                </div>
                                <!-- Contact Info List End -->
                            </div>

                            <!-- Contact Social List Start -->
                            <div class="contact-social-list wow fadeInUp" data-wow-delay="0.8s">
                                <h3>Follow Us On Socials:</h3>
                                <ul>
                                    <li><a href="https://www.facebook.com/nextus.global.services"><i class="fa-brands fa-facebook-f"></i></a></li>
                                    <li><a href="https://www.instagram.com/nextus.in/"><i class="fa-brands fa-instagram"></i></a></li>
                                    <li><a href="https://www.linkedin.com/company/nextus-global-services-pvt-ltd/"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                </ul>
                            </div>
                            <!-- Contact Social List Start -->
                        </div>

                        <!-- Contact Form Start -->
                        <div class="contact-us-form">
                            @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                                <strong>Success!</strong> {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            @endif

                            @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            @endif

                            <div id="contactFormAlert" class="d-none"></div>

                            <!-- Validation Styles -->
                            <style>
                                .form-control.is-invalid { border-color: #dc3545 !important; background-image: none; }
                                .form-control.is-valid   { border-color: #198754 !important; background-image: none; }
                                .field-error { color: #dc3545; font-size: 12px; margin-top: 4px; display: flex; align-items: center; gap: 4px; }
                                .field-error::before { content: "⚠"; font-size: 12px; }
                                .field-success { color: #198754; font-size: 12px; margin-top: 4px; display: flex; align-items: center; gap: 4px; }
                                .field-success::before { content: "✓"; font-weight: bold; }
                                .form-group label .required-star { color: #dc3545; margin-left: 2px; }
                                .char-count { font-size: 11px; color: #888; float: right; margin-top: 3px; }
                            </style>

                            <!-- Contact Form Start -->
                            <form id="contactForm" action="{{ route('contact.submit') }}" method="POST" class="contact-form wow fadeInUp" data-wow-delay="0.2s" novalidate>
                                @csrf
                                <div class="row">
                                    <div class="form-group col-md-6 mb-4">
                                        <label for="fname">First Name: <span class="required-star">*</span></label>
                                        <input type="text" name="fname" class="form-control" id="fname" placeholder="Enter First Name" value="{{ old('fname') }}" maxlength="100" autocomplete="given-name">
                                        <div class="field-feedback" id="fname-feedback"></div>
                                    </div>

                                    <div class="form-group col-md-6 mb-4">
                                        <label for="lname">Last Name: <span class="required-star">*</span></label>
                                        <input type="text" name="lname" class="form-control" id="lname" placeholder="Enter Last Name" value="{{ old('lname') }}" maxlength="100" autocomplete="family-name">
                                        <div class="field-feedback" id="lname-feedback"></div>
                                    </div>

                                    <div class="form-group col-md-6 mb-4">
                                        <label for="email">Email Address: <span class="required-star">*</span></label>
                                        <input type="email" name="email" class="form-control" id="email" placeholder="e.g. john@example.com" value="{{ old('email') }}" maxlength="191" autocomplete="email">
                                        <div class="field-feedback" id="email-feedback"></div>
                                    </div>

                                    <div class="form-group col-md-6 mb-4">
                                        <label for="phone">Phone Number: <span class="required-star">*</span></label>
                                        <input type="tel" name="phone" class="form-control" id="phone" placeholder="e.g. +91 9876543210" value="{{ old('phone') }}" maxlength="20" autocomplete="tel">
                                        <div class="field-feedback" id="phone-feedback"></div>
                                    </div>

                                    <div class="form-group col-md-12 mb-5">
                                        <label for="message">Message: <small class="text-muted">(optional)</small></label>
                                        <textarea name="message" class="form-control" id="message" rows="5" placeholder="Tell us how we can help you..." maxlength="2000">{{ old('message') }}</textarea>
                                        <div class="d-flex justify-content-between align-items-start mt-1">
                                            <div class="field-feedback" id="message-feedback"></div>
                                            <span class="char-count" id="message-count">0 / 2000</span>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <button type="submit" id="contactSubmitBtn" class="btn-default">Submit Message</button>
                                        <div id="msgSubmit" class="h4 mt-3 d-none"></div>
                                    </div>
                                </div>
                            </form>
                            <!-- Contact Form End -->
                        </div>
                        <!-- Contact Form End -->
                    </div>
                    <!-- Contact Image Form Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Contact Us End -->

    <!-- Google Map Start -->
    <div class="google-map">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <!-- Section Title Start -->
                    <div class="section-title section-title-center">
                        <span class="section-sub-title wow fadeInUp">Our Location</span>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Find Us where Expertise Meets</h2>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">Our location is designed to make connecting with us easy and convenient. Situated in a strategic area, we provide a welcoming space where expertise, collaboration.</p>
                    </div>
                    <!-- Section Title End -->
                </div>
            </div>
        </div>

        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Google Map IFrame Start -->
                    <div class="google-map-iframe">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3766.642679733917!2d73.13995577498252!3d19.254398381986867!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be796847312cd93%3A0x83867968c5332285!2sSpring%20Ave%2C%20Bhoirwadi%2C%20Kalyan%2C%20Maharashtra%20421301!5e0!3m2!1sen!2sin!4v1796229069236!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                    </div>
                    <!-- Google Map IFrame End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Google Map End -->

    <script>
    document.addEventListener('DOMContentLoaded', function () {

        /* ─── Helpers ─────────────────────────────────────────────── */
        function showError(fieldId, message) {
            var el = document.getElementById(fieldId);
            var fb = document.getElementById(fieldId + '-feedback');
            if (el) { el.classList.remove('is-valid'); el.classList.add('is-invalid'); }
            if (fb) { fb.className = 'field-error'; fb.textContent = message; }
        }
        function showSuccess(fieldId) {
            var el = document.getElementById(fieldId);
            var fb = document.getElementById(fieldId + '-feedback');
            if (el) { el.classList.remove('is-invalid'); el.classList.add('is-valid'); }
            if (fb) { fb.className = 'field-success'; fb.textContent = 'Looks good!'; }
        }
        function clearState(fieldId) {
            var el = document.getElementById(fieldId);
            var fb = document.getElementById(fieldId + '-feedback');
            if (el) { el.classList.remove('is-invalid', 'is-valid'); }
            if (fb) { fb.className = 'field-feedback'; fb.textContent = ''; }
        }
        function isValidEmail(email) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email.trim());
        }
        function isValidPhone(phone) {
            /* Allow +, spaces, digits, hyphens, parentheses — 7 to 15 digits minimum */
            var digits = phone.replace(/\D/g, '');
            return digits.length >= 7 && digits.length <= 15 && /^[\d\s\+\-\(\)]+$/.test(phone.trim());
        }

        /* ─── Field validators ────────────────────────────────────── */
        function validateFname() {
            var v = (document.getElementById('fname').value || '').trim();
            if (!v)                    { showError('fname', 'First name is required.'); return false; }
            if (v.length < 2)          { showError('fname', 'Must be at least 2 characters.'); return false; }
            if (!/^[a-zA-Z\s\-']+$/.test(v)) { showError('fname', 'Only letters, spaces, hyphens allowed.'); return false; }
            showSuccess('fname'); return true;
        }
        function validateLname() {
            var v = (document.getElementById('lname').value || '').trim();
            if (!v)                    { showError('lname', 'Last name is required.'); return false; }
            if (v.length < 2)          { showError('lname', 'Must be at least 2 characters.'); return false; }
            if (!/^[a-zA-Z\s\-']+$/.test(v)) { showError('lname', 'Only letters, spaces, hyphens allowed.'); return false; }
            showSuccess('lname'); return true;
        }
        function validateEmail() {
            var v = (document.getElementById('email').value || '').trim();
            if (!v)                  { showError('email', 'Email address is required.'); return false; }
            if (!isValidEmail(v))    { showError('email', 'Please enter a valid email address.'); return false; }
            showSuccess('email'); return true;
        }
        function validatePhone() {
            var v = (document.getElementById('phone').value || '').trim();
            if (!v)               { showError('phone', 'Phone number is required.'); return false; }
            if (!isValidPhone(v)) { showError('phone', 'Enter a valid phone number (7–15 digits).'); return false; }
            showSuccess('phone'); return true;
        }
        function validateMessage() {
            var v = (document.getElementById('message').value || '').trim();
            if (v.length > 2000) { showError('message', 'Message cannot exceed 2000 characters.'); return false; }
            if (v.length > 0) showSuccess('message'); else clearState('message');
            return true;
        }

        /* ─── Live / blur listeners ───────────────────────────────── */
        var fields = ['fname', 'lname', 'email', 'phone'];
        var validators = { fname: validateFname, lname: validateLname, email: validateEmail, phone: validatePhone, message: validateMessage };

        fields.forEach(function(id) {
            var el = document.getElementById(id);
            if (!el) return;
            el.addEventListener('blur',  function() { validators[id](); });
            el.addEventListener('input', function() {
                if (el.classList.contains('is-invalid')) validators[id]();
                else if (el.classList.contains('is-valid'))  validators[id]();
            });
        });

        /* Message character counter */
        var msgArea  = document.getElementById('message');
        var msgCount = document.getElementById('message-count');
        if (msgArea && msgCount) {
            msgArea.addEventListener('input', function () {
                var len = msgArea.value.length;
                msgCount.textContent = len + ' / 2000';
                msgCount.style.color = len > 1800 ? '#dc3545' : '#888';
                validateMessage();
            });
        }

        /* ─── Form submit ─────────────────────────────────────────── */
        var form     = document.getElementById('contactForm');
        var btn      = document.getElementById('contactSubmitBtn');
        var alertBox = document.getElementById('contactFormAlert');
        var msgSubmit = document.getElementById('msgSubmit');

        if (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                /* Run all validations first */
                var valid = validateFname() & validateLname() & validateEmail() & validatePhone() & validateMessage();
                if (!valid) {
                    /* Scroll to first error */
                    var firstErr = form.querySelector('.is-invalid');
                    if (firstErr) firstErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return;
                }

                btn.disabled = true;
                var originalBtnText = btn.innerHTML;
                btn.innerHTML = 'Sending... <i class="fa fa-spinner fa-spin"></i>';
                if (alertBox) { alertBox.className = 'd-none'; alertBox.innerHTML = ''; }

                fetch(form.action, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                    body: new FormData(form)
                })
                .then(function (res) {
                    return res.json().then(function (data) { return { ok: res.ok, data: data }; });
                })
                .then(function (result) {
                    btn.disabled = false;
                    btn.innerHTML = originalBtnText;

                    if (result.ok && result.data.status === 'success') {
                        if (result.data.redirect_url) { window.location.href = result.data.redirect_url; return; }
                        form.reset();
                        fields.forEach(function(id){ clearState(id); });
                        clearState('message');
                        if (msgCount) msgCount.textContent = '0 / 2000';
                        if (alertBox) {
                            alertBox.className = 'alert alert-success alert-dismissible fade show mb-4';
                            alertBox.innerHTML = '<strong>Success!</strong> ' + result.data.message + '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                            alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                    } else {
                        /* Show server validation errors inline if available */
                        if (result.data && result.data.errors) {
                            var map = { fname: 'fname', lname: 'lname', email: 'email', phone: 'phone', message: 'message' };
                            Object.keys(result.data.errors).forEach(function(key) {
                                if (map[key]) showError(map[key], result.data.errors[key][0] || result.data.errors[key]);
                            });
                            var firstErr = form.querySelector('.is-invalid');
                            if (firstErr) firstErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                        var errMsg = (result.data && result.data.message) ? result.data.message : 'Something went wrong. Please try again.';
                        if (alertBox) {
                            alertBox.className = 'alert alert-danger alert-dismissible fade show mb-4';
                            alertBox.innerHTML = '<strong>Error!</strong> ' + errMsg + '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                            alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                    }
                })
                .catch(function () {
                    btn.disabled = false;
                    btn.innerHTML = originalBtnText;
                    if (alertBox) {
                        alertBox.className = 'alert alert-danger alert-dismissible fade show mb-4';
                        alertBox.innerHTML = '<strong>Error!</strong> Network error. Please check your connection and try again.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                    }
                });
            });
        }
    });
    </script>
@endsection