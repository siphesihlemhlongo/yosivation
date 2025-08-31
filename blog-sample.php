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

<cms:editable 
	name='author' 
	label='Author' 
	type='relation' 
	masterpage='profile.php'
	has='one' 
	order='4'/>

</cms:template>

<!DOCTYPE html>
<html>

<head>
    <cms:embed "website/head.html" />
</head>

<body>

    <cms:embed "website/header.html" />


    <!-- Page Header Start -->
	<div class="page-header bg-section parallaxie">
        <!-- Page Header Box Start -->
        <div class="page-header-box">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <!-- Page Header Content Start -->
                        <div class="page-header-content">
                            <h1 class="wow fadeInUp">
                                <cms:if k_is_home >
                                    Latest in our <br><span>Newsroom</span>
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
                            <nav class="wow fadeInUp" data-wow-delay="0.25s">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="<cms:link masterpage='index.php'/>">home</a></li>
                                    <li class="breadcrumb-item <cms:if k_is_home >active</cms:if>" aria-current="page"><a href="<cms:link masterpage='blog.php'/>">newsroom</a></li>
                                    <cms:if k_is_page>
                                        <li class="breadcrumb-item active" aria-current="page"><cms:show k_page_title /></li>
                                    </cms:if>
                                    <cms:if k_is_folder >
                                        <li class="breadcrumb-item active" aria-current="page"><cms:show k_folder_title /></li>
                                    </cms:if>
                                </ol>
                            </nav>
                        </div>
                        <!-- Page Header Content End -->
                    </div>
                </div>
            </div>
        </div>	
        <!-- Page Header Box End -->	
	</div>
	<!-- Page Header End -->

    <cms:if k_is_home >
        <cms:embed "website/blog/articles-list.html" />
    <cms:else/>
    <cms:if k_is_page >
        <cms:embed "website/blog/article.html" />
    <cms:else/>
    <cms:if k_is_archive >
        <cms:embed "website/blog/archive.html" />
    <cms:else/>
    <cms:if k_is_folder > 
        <cms:embed "website/blog/articles-list.html" />
    <cms:else/>
    </cms:if>
    </cms:if>
    </cms:if>
    </cms:if>

    <!-- Footer Start -->
    <cms:embed 'website/footer.html' />
    <!-- Footer End -->

</body>
</html>
<?php COUCH::invoke(); ?>
