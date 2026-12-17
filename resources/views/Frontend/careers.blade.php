@extends('layouts.frontend')
@section('title') Careers | Join Our Team | Nextus Global Services @endsection
@section('meta')
    <meta name="description" content="Explore career opportunities at Nextus Global Services Pvt Ltd. Apply online for roles in BPO, customer support, operations, IT, HR, and digital marketing in Kalyan.">
    <meta name="keywords" content="Nextus Global Services careers, BPO jobs Kalyan, customer support jobs, hiring Nextus, apply online Nextus Global Services">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://nextusglobalservices.com/careers">
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Careers | Join Our Team | Nextus Global Services">
    <meta property="og:description" content="Explore career opportunities at Nextus Global Services Pvt Ltd. Apply online for roles in BPO, customer support, operations, IT, HR, and digital marketing in Kalyan.">
    <meta property="og:url" content="https://nextusglobalservices.com/careers">
    <meta property="og:site_name" content="Nextus Global Services">
    <meta property="og:locale" content="en_IN">
    <meta property="og:image" content="https://nextusglobalservices.com/frontend/images/my-img/business-service.jpg">
    <meta property="og:image:alt" content="Careers at Nextus Global Services">
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Careers | Join Our Team | Nextus Global Services">
    <meta name="twitter:description" content="Explore career opportunities at Nextus Global Services Pvt Ltd. Apply online for roles in BPO, customer support, operations, IT, HR, and digital marketing in Kalyan.">
    <meta name="twitter:image" content="https://nextusglobalservices.com/frontend/images/my-img/business-service.jpg">
@endsection
@section('content')
<!-- Page Header Section Start -->
    <div class="page-header bg-section parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Careers</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/">home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Careers</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header Section End -->

    <!-- Page Career Start -->
    <div class="page-contact-us">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <!-- Career Content Form Box Start -->
                    <div class="contact-content-form-box">
                        <div class="contact-us-content-box">
                            <div class="contact-us-content-header">
                                <div class="contact-us-content">
                                    <h2 class="text-anime-style-3" data-cursor="-opaque">Build Your Career With Us</h2>
                                    <p class="wow fadeInUp">Join a growing team that values innovation, collaboration and excellence. Tell us about yourself and the area you'd like to work in, and our HR team will get in touch.</p>
                                </div>

                                <!-- Contact Info List Start -->
                                <div class="contact-info-list">
                                    <!-- Contact Info Item Start -->
                                    <div class="contact-info-item wow fadeInUp" data-wow-delay="0.2s">
                                        <div class="icon-box">
                                            <img src="/frontend/images/icon-phone-primary.svg" alt="">
                                        </div>
                                        <div class="contact-info-item-content">
                                            <h3>Call Now!</h3>
                                            <p><a href="tel:+918956666659">+91 895 666 6659</a></p>
                                        </div>
                                    </div>
                                    <!-- Contact Info Item End -->

                                    <!-- Contact Info Item Start -->
                                    <div class="contact-info-item wow fadeInUp" data-wow-delay="0.4s">
                                        <div class="icon-box">
                                            <img src="/frontend/images/icon-mail-primary.svg" alt="">
                                        </div>
                                        <div class="contact-info-item-content">
                                            <h3>E-mail Us!</h3>
                                            <p><a href="mailto:hr@nextusglobalservices.com">hr@nextusglobalservices.com</a></p>
                                        </div>
                                    </div>
                                    <!-- Contact Info Item End -->

                                    <!-- Contact Info Item Start -->
                                    <div class="contact-info-item wow fadeInUp" data-wow-delay="0.6s">
                                        <div class="icon-box">
                                            <img src="/frontend/images/icon-location-primary.svg" alt="">
                                        </div>
                                        <div class="contact-info-item-content">
                                            <h3>Our Location!</h3>
                                            <p>4th Floor, Gate no 2, Soman Sun City, Bhoirwadi, opp Skydeck Hotel, Kalyan (W) 421301.</p>
                                        </div>
                                    </div>
                                    <!-- Contact Info Item End -->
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
                            <!-- Contact Social List End -->
                        </div>

                        <!-- Career Form Start -->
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

                            <div id="careerFormAlert" class="d-none"></div>

                            <!-- Validation Styles -->
                            <style>
                                .form-control.is-invalid,
                                .form-select.is-invalid { border-color: #dc3545 !important; background-image: none; }
                                .form-control.is-valid,
                                .form-select.is-valid   { border-color: #198754 !important; background-image: none; }
                                .field-error { color: #dc3545; font-size: 12px; margin-top: 4px; display: flex; align-items: center; gap: 4px; }
                                .field-error::before { content: "⚠"; font-size: 12px; }
                                .field-success { color: #198754; font-size: 12px; margin-top: 4px; display: flex; align-items: center; gap: 4px; }
                                .field-success::before { content: "✓"; font-weight: bold; }
                                .form-group label .required-star { color: #dc3545; margin-left: 2px; }
                                .file-preview { margin-top: 8px; padding: 8px 12px; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 6px; font-size: 13px; color: #166534; display: none; align-items: center; gap: 8px; }
                                .file-preview.show { display: flex; }
                                .char-count { font-size: 11px; color: #888; float: right; margin-top: 3px; }
                            </style>

                            <form id="careerForm" action="{{ route('careers.submit') }}" method="POST" enctype="multipart/form-data" class="contact-form wow fadeInUp" data-wow-delay="0.2s" novalidate>
                                @csrf
                                <div class="row">
                                    <div class="form-group col-md-6 mb-4">
                                        <label for="name">Full Name: <span class="required-star">*</span></label>
                                        <input type="text" name="name" class="form-control" id="name" placeholder="Enter Your Full Name" value="{{ old('name') }}" maxlength="191" autocomplete="name">
                                        <div class="field-feedback" id="name-feedback"></div>
                                    </div>

                                    <div class="form-group col-md-6 mb-4">
                                        <label for="phone">Phone Number: <span class="required-star">*</span></label>
                                        <input type="tel" name="phone" class="form-control" id="phone" placeholder="e.g. +91 9876543210" value="{{ old('phone') }}" maxlength="20" autocomplete="tel">
                                        <div class="field-feedback" id="phone-feedback"></div>
                                    </div>

                                    <div class="form-group col-md-6 mb-4">
                                        <label for="email">Email Address: <span class="required-star">*</span></label>
                                        <input type="email" name="email" class="form-control" id="email" placeholder="e.g. john@example.com" value="{{ old('email') }}" maxlength="191" autocomplete="email">
                                        <div class="field-feedback" id="email-feedback"></div>
                                    </div>

                                    <div class="form-group col-md-6 mb-4">
                                        <label for="department">Department: <span class="required-star">*</span></label>
                                        <select name="department" class="form-control form-select" id="department">
                                            <option value="" selected disabled>Select Department</option>
                                            <option value="Customer Support/Service" {{ old('department') == 'Customer Support/Service' ? 'selected' : '' }}>Customer Support/Service</option>
                                            <option value="Sales" {{ old('department') == 'Sales' ? 'selected' : '' }}>Sales</option>
                                            <option value="Operations" {{ old('department') == 'Operations' ? 'selected' : '' }}>Operations</option>
                                            <option value="Human Resources (HR)" {{ old('department') == 'Human Resources (HR)' ? 'selected' : '' }}>Human Resources (HR)</option>
                                            <option value="Digital Marketing" {{ old('department') == 'Digital Marketing' ? 'selected' : '' }}>Digital Marketing</option>
                                            <option value="IT/Technology" {{ old('department') == 'IT/Technology' ? 'selected' : '' }}>IT/Technology</option>
                                            <option value="Finance & Accounting" {{ old('department') == 'Finance & Accounting' ? 'selected' : '' }}>Finance &amp; Accounting</option>
                                            <option value="Legal & Compliance" {{ old('department') == 'Legal & Compliance' ? 'selected' : '' }}>Legal &amp; Compliance</option>
                                            <option value="Admin & Support" {{ old('department') == 'Admin & Support' ? 'selected' : '' }}>Admin &amp; Support</option>
                                            <option value="Business Strategy & Development" {{ old('department') == 'Business Strategy & Development' ? 'selected' : '' }}>Business Strategy &amp; Development</option>
                                        </select>
                                        <div class="field-feedback" id="department-feedback"></div>
                                    </div>

                                    <div class="form-group col-md-12 mb-4">
                                        <label for="location">Location: <span class="required-star">*</span></label>
                                        <input type="text" name="location" class="form-control" id="location" placeholder="Your Current / Preferred Location" value="{{ old('location') }}" maxlength="191">
                                        <div class="field-feedback" id="location-feedback"></div>
                                    </div>

                                    <div class="form-group col-md-12 mb-4">
                                        <label for="resume">Upload Resume / CV: <span class="required-star">*</span></label>
                                        <input type="file" name="resume" class="form-control" id="resume" accept=".pdf,.doc,.docx">
                                        <small class="text-muted">Accepted: PDF, DOC, DOCX &nbsp;|&nbsp; Max size: 10 MB</small>
                                        <div class="field-feedback" id="resume-feedback"></div>
                                        <div class="file-preview" id="resumePreview">
                                            <span>📄</span>
                                            <span id="resumeFileName"></span>
                                            <span id="resumeFileSize" style="color:#888;"></span>
                                        </div>
                                    </div>

                                    <div class="form-group col-md-12 mb-5">
                                        <label for="message">Message / Cover Note: <small class="text-muted">(optional)</small></label>
                                        <textarea name="message" class="form-control" id="message" rows="5" placeholder="Tell us a little about yourself and your experience..." maxlength="2000">{{ old('message') }}</textarea>
                                        <div class="d-flex justify-content-between align-items-start mt-1">
                                            <div class="field-feedback" id="message-feedback"></div>
                                            <span class="char-count" id="message-count">0 / 2000</span>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <button type="submit" id="careerSubmitBtn" class="btn-default">Submit Application</button>
                                        <div id="msgSubmit" class="h4 mt-3 d-none"></div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <!-- Career Form End -->
                    </div>
                    <!-- Career Content Form Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Career End -->

    <!-- Google Map Start -->
    <div class="google-map">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <!-- Section Title Start -->
                    <div class="section-title section-title-center">
                        <span class="section-sub-title wow fadeInUp">Our Office</span>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Visit Us Where Your Career Begins</h2>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">Our office is easy to reach and designed to be a welcoming space for collaboration, learning and growth. Drop by and meet the team.</p>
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
        function showSuccess(fieldId, msg) {
            var el = document.getElementById(fieldId);
            var fb = document.getElementById(fieldId + '-feedback');
            if (el) { el.classList.remove('is-invalid'); el.classList.add('is-valid'); }
            if (fb) { fb.className = 'field-success'; fb.textContent = msg || 'Looks good!'; }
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
            var digits = phone.replace(/\D/g, '');
            return digits.length >= 7 && digits.length <= 15 && /^[\d\s\+\-\(\)]+$/.test(phone.trim());
        }

        /* ─── Field validators ────────────────────────────────────── */
        function validateName() {
            var v = (document.getElementById('name').value || '').trim();
            if (!v)           { showError('name', 'Full name is required.'); return false; }
            if (v.length < 2) { showError('name', 'Must be at least 2 characters.'); return false; }
            if (v.length > 191) { showError('name', 'Name is too long.'); return false; }
            showSuccess('name'); return true;
        }
        function validatePhone() {
            var v = (document.getElementById('phone').value || '').trim();
            if (!v)               { showError('phone', 'Phone number is required.'); return false; }
            if (!isValidPhone(v)) { showError('phone', 'Enter a valid phone number (7–15 digits).'); return false; }
            showSuccess('phone'); return true;
        }
        function validateEmail() {
            var v = (document.getElementById('email').value || '').trim();
            if (!v)               { showError('email', 'Email address is required.'); return false; }
            if (!isValidEmail(v)) { showError('email', 'Please enter a valid email address.'); return false; }
            showSuccess('email'); return true;
        }
        function validateDepartment() {
            var el = document.getElementById('department');
            var v  = el ? el.value : '';
            if (!v) { showError('department', 'Please select a department.'); return false; }
            showSuccess('department'); return true;
        }
        function validateLocation() {
            var v = (document.getElementById('location').value || '').trim();
            if (!v)           { showError('location', 'Location is required.'); return false; }
            if (v.length < 2) { showError('location', 'Please enter a valid location.'); return false; }
            showSuccess('location'); return true;
        }
        function validateResume() {
            var input   = document.getElementById('resume');
            var preview = document.getElementById('resumePreview');
            var nameEl  = document.getElementById('resumeFileName');
            var sizeEl  = document.getElementById('resumeFileSize');

            if (!input || !input.files || !input.files.length) {
                showError('resume', 'Please upload your resume/CV.');
                if (preview) preview.classList.remove('show');
                return false;
            }
            var file     = input.files[0];
            var allowed  = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
            var ext      = file.name.split('.').pop().toLowerCase();
            var validExt = ['pdf', 'doc', 'docx'].indexOf(ext) !== -1;
            var validMime = allowed.indexOf(file.type) !== -1 || file.type === '' ; /* some browsers don't set MIME for .doc */

            if (!validExt) {
                showError('resume', 'Only PDF, DOC, DOCX files are accepted.');
                if (preview) preview.classList.remove('show');
                return false;
            }
            var maxBytes = 10 * 1024 * 1024; /* 10 MB */
            if (file.size > maxBytes) {
                showError('resume', 'File size exceeds 10 MB limit. Please upload a smaller file.');
                if (preview) preview.classList.remove('show');
                return false;
            }

            /* Show file preview */
            if (nameEl) nameEl.textContent = file.name;
            if (sizeEl) sizeEl.textContent = '(' + (file.size / 1024).toFixed(1) + ' KB)';
            if (preview) preview.classList.add('show');
            showSuccess('resume', 'Resume selected: ' + file.name);
            return true;
        }
        function validateMessage() {
            var v = (document.getElementById('message').value || '').trim();
            if (v.length > 2000) { showError('message', 'Message cannot exceed 2000 characters.'); return false; }
            if (v.length > 0) showSuccess('message'); else clearState('message');
            return true;
        }

        /* ─── Live / blur listeners ───────────────────────────────── */
        var fieldMap = {
            name: validateName, phone: validatePhone, email: validateEmail,
            department: validateDepartment, location: validateLocation,
            resume: validateResume, message: validateMessage
        };

        ['name','phone','email','location'].forEach(function(id) {
            var el = document.getElementById(id);
            if (!el) return;
            el.addEventListener('blur',  function() { fieldMap[id](); });
            el.addEventListener('input', function() {
                if (el.classList.contains('is-invalid') || el.classList.contains('is-valid')) fieldMap[id]();
            });
        });

        var dept = document.getElementById('department');
        if (dept) dept.addEventListener('change', validateDepartment);

        var resumeInput = document.getElementById('resume');
        if (resumeInput) resumeInput.addEventListener('change', validateResume);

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
        var form      = document.getElementById('careerForm');
        var btn       = document.getElementById('careerSubmitBtn');
        var alertBox  = document.getElementById('careerFormAlert');
        var msgSubmit = document.getElementById('msgSubmit');

        if (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                /* Run all validators */
                var valid = validateName() & validatePhone() & validateEmail() &
                            validateDepartment() & validateLocation() &
                            validateResume() & validateMessage();

                if (!valid) {
                    var firstErr = form.querySelector('.is-invalid');
                    if (firstErr) firstErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return;
                }

                btn.disabled = true;
                var originalBtnText = btn.innerHTML;
                btn.innerHTML = 'Submitting Application... <i class="fa fa-spinner fa-spin"></i>';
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
                        Object.keys(fieldMap).forEach(clearState);
                        var preview = document.getElementById('resumePreview');
                        if (preview) preview.classList.remove('show');
                        if (msgCount) msgCount.textContent = '0 / 2000';
                        if (alertBox) {
                            alertBox.className = 'alert alert-success alert-dismissible fade show mb-4';
                            alertBox.innerHTML = '<strong>Success!</strong> ' + result.data.message + '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                            alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                    } else {
                        /* Map server errors back to fields */
                        if (result.data && result.data.errors) {
                            Object.keys(result.data.errors).forEach(function (key) {
                                if (fieldMap[key]) showError(key, result.data.errors[key][0] || result.data.errors[key]);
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