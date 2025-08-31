<?php require_once( 'couch/cms.php' ); ?>
<cms:template title='Yosivation' order='1' parent='_website_' >    
</cms:template>
<!DOCTYPE html>

<html lang="zxx">
<cms:embed 'head.html' />

<body>
    <!-- Preloader Start -->
    <div class="preloader">
        <div class="loading-container">
            <div class="loading"></div>
            <div id="loading-icon"><img alt="" src="images/loader-3f049cbe.svg" /></div>
        </div>
    </div>
    <!-- Preloader End -->
    <!-- Header Start -->
    <cms:embed 'header.html' />
    <!-- Header End -->
    <!-- Page Header Start -->
    <div class="page-header parallaxie">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="wow fadeInUp" data-cursor="-opaque">Contact us</h1>
                        <nav class="wow fadeInUp" data-wow-delay="0.2s">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index-1.html">home</a></li>
                                <li aria-current="page" class="breadcrumb-item active">contact us</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->
    <!-- Page Contact Us Start -->
    <div class="page-contact-us">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h3 class="wow fadeInUp">contact us</h3>
                        <h2 class="wow fadeInUp" data-cursor="-opaque" data-wow-delay="0.2s">Do you have questions?
                            <span>ask us anytime</span></h2>
                    </div>
                    <!-- Section Title End -->
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <!-- Page Contact Box Start -->
                    <div class="page-contact-box parallaxie">
                        <!-- Contact Info List Start -->
                        <div class="contact-info-list">
                            <!-- Contact Info Item Start -->
                            <div class="contact-info-item wow fadeInUp">
                                <div class="icon-box">
                                    <img alt="" src="images/icon-phone-accent-a9900c0f.svg" />
                                </div>
                                <div class="contact-info-content">
                                    <h3>contact us</h3>
                                    <p><a href="tel:+27108808254">+27 10 880 8254</a></p>
                                </div>
                            </div>
                            <!-- Contact Info Item End -->
                            <!-- Contact Info Item Start -->
                            <div class="contact-info-item wow fadeInUp" data-wow-delay="0.2s">
                                <div class="icon-box">
                                    <img alt="" src="images/icon-mail-accent-f879cc27.svg" />
                                </div>
                                <div class="contact-info-content">
                                    <h3>e-mail us</h3>
                                    <p><a href="admin@yosivation.co.za">admin@yosivation.co.za</a></p>
                                </div>
                            </div>
                            <!-- Contact Info Item End -->
                            <!-- Contact Info Item Start -->
                            <div class="contact-info-item wow fadeInUp" data-wow-delay="0.4s">
                                <div class="icon-box">
                                    <img alt="" src="images/icon-location-9fb8b163.svg" />
                                </div>
                                <div class="contact-info-content">
                                    <h3>our location</h3>
                                    <p>44 Harrow Rd,Sandhurst Sandton 2196</p>
                                </div>
                            </div>
                            <!-- Contact Info Item End -->
                        </div>
                        <!-- Contact Info List End -->
                        <div class="contact-us-form">
                            <!-- Section Title Start -->
                            <div class="section-title dark-section wow fadeInUp">
                                <h2 class="wow fadeInUp" data-cursor="-opaque">Get in touch with us</h2>
                            </div>
                            <!-- Section Title End -->
                            <div class="member-contact-form contact-form">
                                <form action="#" class="wow fadeInUp" data-toggle="validator" data-wow-delay="0.2s"
                                    id="contactForm" method="POST">
                                    <div class="row">
                                        <div class="form-group col-md-6 mb-4">
                                            <input class="form-control" id="fname" name="fname" placeholder="First name"
                                                required="" type="text" />
                                            <div class="help-block with-errors"></div>
                                        </div>
                                        <div class="form-group col-md-6 mb-4">
                                            <input class="form-control" id="lname" name="lname" placeholder="Last name"
                                                required="" type="text" />
                                            <div class="help-block with-errors"></div>
                                        </div>
                                        <div class="form-group col-md-6 mb-4">
                                            <input class="form-control" id="phone" name="phone"
                                                placeholder="Enter Your Phone No." required="" type="text" />
                                            <div class="help-block with-errors"></div>
                                        </div>
                                        <div class="form-group col-md-6 mb-4">
                                            <input class="form-control" id="email" name="email"
                                                placeholder="Enter Your E-mail" required="" type="email" />
                                            <div class="help-block with-errors"></div>
                                        </div>
                                        <div class="form-group col-md-12 mb-5">
                                            <textarea class="form-control" id="message" name="message"
                                                placeholder="Write Message" rows="4"></textarea>
                                            <div class="help-block with-errors"></div>
                                        </div>
                                        <div class="col-md-12">
                                            <button class="btn-default btn-highlighted" type="submit"><span>submit
                                                    message</span></button>
                                            <div class="h3 hidden" id="msgSubmit"></div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- Page Contact Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Contact Us End -->

    <!-- Main Footer Section Start -->
    <cms:embed 'footer.html' />
    <!-- Main Footer Section End -->
    <!-- Jquery Library File -->
    <script src="js/jquery-3.7.1.min-f2962a29.js"></script>
    <!-- Bootstrap js file -->
    <script src="js/bootstrap.min-8152d1d9.js"></script>
    <!-- Validator js file -->
    <script src="js/validator.min-908b1c72.js"></script>
    <!-- SlickNav js file -->
    <script src="js/jquery.slicknav-c2c1d2bc.js"></script>
    <!-- Swiper js file -->
    <script src="js/swiper-bundle.min-9b22d004.js"></script>
    <!-- Counter js file -->
    <script src="js/jquery.waypoints.min-d1c9e90a.js"></script>
    <script src="js/jquery.counterup.min-f9d099c8.js"></script>
    <!-- Magnific js file -->
    <script src="js/jquery.magnific-popup.min-2bb52f69.js"></script>
    <!-- SmoothScroll -->
    <script src="js/SmoothScroll-eba89bd2.js"></script>
    <!-- Parallax js -->
    <script src="js/parallaxie-52d65c40.js"></script>
    <!-- MagicCursor js file -->
    <script src="js/gsap.min-16288df4.js"></script>
    <script src="js/magiccursor-37d5c4fc.js"></script>
    <!-- Text Effect js file -->
    <script src="js/SplitText-0b449de0.js"></script>
    <script src="js/ScrollTrigger.min-97bd32b4.js"></script>
    <!-- YTPlayer js File -->
    <script src="js/jquery.mb.YTPlayer.min-139d3d07.js"></script>
    <!-- Wow js file -->
    <script src="js/wow.min-a350683a.js"></script>
    <!-- Main Custom js file -->
    <script src="js/function-0e6be2ff.js"></script>
    <script src="js/theme-panel-a0a661ee.js"></script>
</body>

</html>
<?php COUCH::invoke(); ?>