@extends('layouts.frontend')
@section('title') Contact Us | Nextus Global Services @endsection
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
                                            <p>4th Floor, Gate no 2, Soman Sun City, Bhoirwadi, opp Skydeck Hotel, Kalyan (W) 421301.</p>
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
                            <!-- Contact Form Start -->
                            <form id="contactForm" action="#" method="POST" data-toggle="validator" class="contact-form wow fadeInUp" data-wow-delay="0.2s">
                                <div class="row">
                                    <div class="form-group col-md-6 mb-4">
                                        <label>First Name:</label>
                                        <input type="text" name="fname" class="form-control" id="fname" placeholder="First Name *" required>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-6 mb-4">
                                        <label>Last Name:</label>
                                        <input type="text" name="lname" class="form-control" id="lname" placeholder="Last Name *" required>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-6 mb-4">
                                        <label>Email Address:</label>
                                        <input type="email" name ="email" class="form-control" id="email" placeholder="Enter Email Address *" required>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-6 mb-4">
                                        <label>Phone Number:</label>
                                        <input type="text" name="phone" class="form-control" id="phone" placeholder="Enter Phone Number *" required>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-12 mb-5">
                                        <label>Message:</label>
                                        <textarea name="message" class="form-control" id="message" rows="5" placeholder="Any Additional Message..."></textarea>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="col-md-12">
                                        <button type="submit" class="btn-default">submit Message</button>
                                        <div id="msgSubmit" class="h3 d-none"></div>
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
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3766.7723893605034!2d73.14298889999999!3d19.248749!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be797af0d62892b%3A0x39baafde300fec67!2sNextus%20Global%20Services%20Pvt%20Ltd!5e0!3m2!1sen!2sin!4v1795715018728!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                    </div>
                    <!-- Google Map IFrame End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Google Map End -->
@endsection