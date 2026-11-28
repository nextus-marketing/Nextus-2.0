@extends('layouts.frontend')
@section('title') Careers | Join Our Team | Nextus Global Services @endsection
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

                            <form id="careerForm" action="{{ route('careers.submit') }}" method="POST" enctype="multipart/form-data" class="contact-form wow fadeInUp" data-wow-delay="0.2s">
                                @csrf
                                <div class="row">
                                    <div class="form-group col-md-6 mb-4">
                                        <label for="name">Full Name:</label>
                                        <input type="text" name="name" class="form-control" id="name" placeholder="Enter Your Name *" required value="{{ old('name') }}">
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-6 mb-4">
                                        <label for="phone">Phone Number:</label>
                                        <input type="tel" name="phone" class="form-control" id="phone" placeholder="Enter Phone Number *" required value="{{ old('phone') }}">
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-6 mb-4">
                                        <label for="email">Email Address:</label>
                                        <input type="email" name="email" class="form-control" id="email" placeholder="Enter Email Address *" required value="{{ old('email') }}">
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-6 mb-4">
                                        <label for="department">Department:</label>
                                        <select name="department" class="form-control form-select" id="department" required>
                                            <option value="" selected disabled>Select Department *</option>
                                            <option value="Customer Support/Service" {{ old('department') == 'Customer Support/Service' ? 'selected' : '' }}>Customer Support/Service</option>
                                            <option value="Operations" {{ old('department') == 'Operations' ? 'selected' : '' }}>Operations</option>
                                            <option value="Human Resources (HR)" {{ old('department') == 'Human Resources (HR)' ? 'selected' : '' }}>Human Resources (HR)</option>
                                            <option value="Digital Marketing" {{ old('department') == 'Digital Marketing' ? 'selected' : '' }}>Digital Marketing</option>
                                            <option value="IT/Technology" {{ old('department') == 'IT/Technology' ? 'selected' : '' }}>IT/Technology</option>
                                            <option value="Finance & Accounting" {{ old('department') == 'Finance & Accounting' ? 'selected' : '' }}>Finance &amp; Accounting</option>
                                            <option value="Legal & Compliance" {{ old('department') == 'Legal & Compliance' ? 'selected' : '' }}>Legal &amp; Compliance</option>
                                            <option value="Admin & Support" {{ old('department') == 'Admin & Support' ? 'selected' : '' }}>Admin &amp; Support</option>
                                            <option value="Business Strategy & Development" {{ old('department') == 'Business Strategy & Development' ? 'selected' : '' }}>Business Strategy &amp; Development</option>
                                        </select>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-12 mb-4">
                                        <label for="location">Location:</label>
                                        <input type="text" name="location" class="form-control" id="location" placeholder="Your Current / Preferred Location *" required value="{{ old('location') }}">
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-12 mb-4">
                                        <label for="resume">Upload Resume / CV (PDF, DOC, DOCX - Max 10MB) *:</label>
                                        <input type="file" name="resume" class="form-control" id="resume" accept=".pdf,.doc,.docx" required>
                                        <small class="text-muted">Accepted formats: .pdf, .doc, .docx (Max file size: 10MB)</small>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-12 mb-5">
                                        <label for="message">Message:</label>
                                        <textarea name="message" class="form-control" id="message" rows="5" placeholder="Tell us a little about yourself and your experience...">{{ old('message') }}</textarea>
                                        <div class="help-block with-errors"></div>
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
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3766.7723893605034!2d73.14298889999999!3d19.248749!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be797af0d62892b%3A0x39baafde300fec67!2sNextus%20Global%20Services%20Pvt%20Ltd!5e0!3m2!1sen!2sin!4v1795715018728!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                    </div>
                    <!-- Google Map IFrame End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Google Map End -->

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var form = document.getElementById('careerForm');
        var btn = document.getElementById('careerSubmitBtn');
        var alertBox = document.getElementById('careerFormAlert');
        var msgSubmit = document.getElementById('msgSubmit');

        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                btn.disabled = true;
                var originalBtnText = btn.innerHTML;
                btn.innerHTML = 'Submitting Application... <i class="fa fa-spinner fa-spin"></i>';
                if (alertBox) {
                    alertBox.className = 'd-none';
                    alertBox.innerHTML = '';
                }

                var formData = new FormData(form);

                fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(function(res) {
                    return res.json().then(function(data) {
                        return { ok: res.ok, status: res.status, data: data };
                    });
                })
                .then(function(result) {
                    btn.disabled = false;
                    btn.innerHTML = originalBtnText;

                    if (result.ok && result.data.status === 'success') {
                        if (result.data.redirect_url) {
                            window.location.href = result.data.redirect_url;
                            return;
                        }
                        form.reset();
                        if (alertBox) {
                            alertBox.className = 'alert alert-success alert-dismissible fade show mb-4';
                            alertBox.innerHTML = '<strong>Success!</strong> ' + result.data.message + '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                            alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                        if (msgSubmit) {
                            msgSubmit.className = 'h4 text-success mt-3';
                            msgSubmit.innerText = result.data.message;
                        }
                    } else {
                        var errMsg = (result.data && result.data.message) ? result.data.message : 'Something went wrong. Please try again.';
                        if (alertBox) {
                            alertBox.className = 'alert alert-danger alert-dismissible fade show mb-4';
                            alertBox.innerHTML = '<strong>Error!</strong> ' + errMsg + '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                            alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                        if (msgSubmit) {
                            msgSubmit.className = 'h4 text-danger mt-3';
                            msgSubmit.innerText = errMsg;
                        }
                    }
                })
                .catch(function(err) {
                    btn.disabled = false;
                    btn.innerHTML = originalBtnText;
                    if (alertBox) {
                        alertBox.className = 'alert alert-danger alert-dismissible fade show mb-4';
                        alertBox.innerHTML = '<strong>Error!</strong> Submission failed. Please try again.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                    }
                });
            });
        }
    });
    </script>
@endsection