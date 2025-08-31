<?php require_once( 'couch/cms.php' ); ?>
<cms:template title='Blog' clonable='1' commentable='1' dynamic_folders='1' order='6' parent='_website_' >

<cms:globals>
<cms:editable name='blog_cover_image' type='image' label='Blog Image' width="1920" height="598" crop="1" order='1'/>
</cms:globals>

<cms:editable 
	name='article_image' 
	label='Article Image' 
	type='image' 
	allowed_ext='png | jpg | jpeg'
	max_size="2048"
	height='686' 
	width='1200' 
	crop='1' 
	order='1'/>

<cms:editable 
	name='intro' 
	label='Intro' 
	type='text' 
	order='2'/>

<cms:editable 
	name='content' 
	label='Content' 
	type='richtext' 
	order='3'/>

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
                        <h1 class="wow fadeInUp" data-cursor="-opaque">
                            <cms:if k_is_home >
                                    Latest Blog
                                <cms:else />
                                <cms:if k_is_page >
                                    <cms:show k_page_title />
                                <cms:else />
                                <cms:if k_is_folder >
                                    <cms:show k_folder_title />
                                </cms:if>
                                </cms:if>
                                </cms:if>
                        </h1>
                        <nav class="wow fadeInUp" data-wow-delay="0.2s">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index-1.html">home</a></li>
                                <li aria-current="page" class="breadcrumb-item active">blog</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->
    
    <cms:if k_is_home >
    <cms:embed "blog/articles-list.html" />
    <cms:else/>
    <cms:if k_is_page >
    <cms:embed "blog/article.html" />
    <cms:else/>
    <cms:if k_is_archive >
    <cms:embed "blog/archive.html" />
    <cms:else/>
    <cms:if k_is_folder > 
    <cms:embed "blog/articles-list.html" />
    <cms:else/>
    </cms:if>
    </cms:if>
    </cms:if>
    </cms:if>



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