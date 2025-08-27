<!DOCTYPE html>
<html lang="en">

<head>
    <!-- META -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="keywords" content="" />
    <meta name="author" content="" />
    <meta name="robots" content="" />    
    <meta name="description" content="" />
    
    <!-- FAVICONS ICON -->
    <link rel="icon" href="<?php echo base_url('assets/'); ?>data/logo/favicon.jpg" type="image/x-icon" />
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo base_url('assets/'); ?>data/logo/favicon.jpg" />
    
    <!-- PAGE TITLE HERE -->
    <title><?php echo $menu_name['title']; ?></title>
    
    <!-- MOBILE SPECIFIC -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- BOOTSTRAP STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/'); ?>css/bootstrap.min.css"> 
    <!-- BOOTSTRAP SLECT BOX STYLE SHEET  -->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/'); ?>css/bootstrap-select.min.css">        
    <!-- FONTAWESOME STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/'); ?>css/fontawesome/css/font-awesome.min.css" />
    <!-- OWL CAROUSEL STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/'); ?>css/owl.carousel.min.css">
    <!-- MAGNIFIC POPUP STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/'); ?>css/magnific-popup.min.css">   
    <!-- LOADER STYLE SHEET -->
    <!-- <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/'); ?>css/loader.min.css"> -->
    <!-- FLATICON STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/'); ?>css/flaticon.min.css">    
    <!-- MAIN STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/'); ?>css/style.css">
    <!-- Price Range Slider -->
    <link rel="stylesheet" href="<?php echo base_url('assets/'); ?>css/bootstrap-slider.min.css" />    
    <!-- Color Theme Change Css -->
    <link rel="stylesheet" class="skin" type="text/css" href="<?php echo base_url('assets/'); ?>css/skin/skin-1.css">  
    <!-- Side Switcher Css-->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/'); ?>css/switcher.css">  

    <!-- REVOLUTION SLIDER CSS -->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/'); ?>plugins/revolution/revolution/css/settings.css">   
    <!-- REVOLUTION NAVIGATION STYLE -->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/'); ?>plugins/revolution/revolution/css/navigation.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i&amp;display=swap" rel="stylesheet"> 

    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'en', // The default page language
                includedLanguages: 'hi,en', // Add any other languages you want
                layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
                autoDisplay: false
            }, 'google_translate_element');
        }
    </script>
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>


</head>

<body>
<!-- HEADER START -->
<header class="site-header nav-wide nav-transparent mobile-sider-drawer-menu">
    <section class="top-section-header py-2" id="top-section-header">
        <div class="top-section-header-inner-main">
            <div class="logo-aiims-top-header text-center">
                <a href="<?php echo base_url(); ?>">
                    <img src="<?php echo base_url('assets/'); ?>data/logo/logo-aiims-top-header.png">
                </a>
            </div>
        </div>
    </section>            
    <div class="sticky-header main-bar-wraper navbar-expand-lg">
        <div class="main-bar">

            <div class="container clearfix">
                <!-- NAV Toggle Button -->
                <button id="mobile-side-drawer" data-target=".header-nav" data-toggle="collapse" type="button" class="navbar-toggler collapsed">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar icon-bar-first"></span>
                    <span class="icon-bar icon-bar-two"></span>
                    <span class="icon-bar icon-bar-three"></span>
                </button>

                <!-- EXTRA NAV -->
                <div class="extra-nav">
                    <div class="extra-cell">                                            
                        <a href="#search">
                            <i class="fa fa-search"></i>
                        </a>
                    </div>

                    <div class="extra-cell q-links-fixed">
                        <div class="contact-slide-show"><a href="javascript:;" class="get-in-touch-btn from-top">Quick Links</a></div>
                    </div> 
                </div>
                <!-- EXTRA Nav -->

                <!-- MAIN NAVIGATION -->
                <div class="header-nav nav-dark navbar-collapse collapse justify-content-center collapse">
                    <ul class=" nav navbar-nav">
                        <li><a href="<?php echo base_url(); ?>admin-dashboard" style="color: <?php if($menu_name['name'] == 'dashboard'){echo "#ff9636;";} ?>"><i class="fa fa-home menu-icons"></i></a></li> 
                       	<!-- <li><a href="javascript:void(0);">Department</a></li> -->
                        <li><a href="javascript:void(0);">Academics</a></li>
                        <li><a href="<?php echo base_url(); ?>recurtitement1">Recruitment</a></li>
                        <li><a href="javascript:void(0);">Tender</a></li>
                        <li><a href="javascript:void(0);">Faculty</a></li>
                        <li><a href="javascript:void(0);">Non-Faculty</a></li>
                        <li><a href="javascript:void(0);">Student</a></li>
						<li>
							<a href="<?php echo base_url(); ?>" style="color: <?php if($menu_name['name'] == 'invertory'){echo "#ff9636;";} ?>">Inventory</a> 
							<ul class="sub-menu">
								<li><a href="<?php echo base_url('department'); ?>" style="color: <?php if($menu_name['name'] == 'department_list'){echo "#ff9636;";} ?>">Department</a></li>
								<li><a href="<?php echo base_url('designation'); ?>" style="color: <?php if($menu_name['name'] == 'designation_list'){echo "#ff9636;";} ?>">Designation</a></li>
								<li><a href="<?php echo base_url('news_and_updates'); ?>" style="color: <?php if($menu_name['name'] == 'news_and_updates'){echo "#ff9636;";} ?>">News & Updates</a></li>
							</ul>
						</li>
						<li><a href="<?php echo base_url(); ?>myprofile">My Profile</a></li>
						<li><a href="<?php echo base_url(); ?>logout">Logout</a></li>
                    </ul>
                </div>
                 

                <div class="contact-slide-hide" style="background-image:url(images/background/bg-map.png)">
                    <div class="contact-nav">
                       <a href="javascript:void(0)" class="contact_close">&times;</a>
                       <div class="contact-nav-form">
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12">

                                <div class=" contact-nav-info">

                                    <div class="sx-icon-box-wraper left p-b30">
                                        <div class="icon-xs inline-icon m-b20 scale-in-center"><i class="fa fa-phone"></i></div>
                                        <div class="icon-content">
                                            <h6 class="m-t0">Emergency Communication Contact Numbers</h6>
                                            <p>(075) 123-7654</p>
                                        </div>
                                    </div>

                                    <div class="sx-icon-box-wraper left p-b30">
                                        <div class="icon-xs inline-icon m-b20 scale-in-center"><i class="fa fa-download"></i></div>
                                        <div class="icon-content">
                                            <h6 class="m-t0">Downloadable Forms</h6>
                                            <p><a href="javascript:void(0);">click here</a></p>
                                        </div>
                                    </div>

                                    <div class="sx-icon-box-wraper left p-b30">
                                        <div class="icon-xs inline-icon m-b20 scale-in-center"><i class="fa fa-check"></i></div>
                                        <div class="icon-content">
                                            <h6 class="m-t0">AIIMS Nagpur Holidays</h6>
                                            <p><a href="javascript:void(0);">visit</a></p>
                                        </div>
                                    </div>

                                    <div class="sx-icon-box-wraper left p-b30">
                                        <div class="icon-xs inline-icon m-b20 scale-in-center"><i class="fa fa-check"></i></div>
                                        <div class="icon-content">
                                            <h6 class="m-t0">Postmortem Reports</h6>
                                            <p><a href="javascript:void(0);">visit</a></p>
                                        </div>
                                    </div>

                                    <div class="sx-icon-box-wraper left p-b30">
                                        <div class="icon-xs inline-icon m-b20 scale-in-center"><i class="fa fa-check"></i></div>
                                        <div class="icon-content">
                                            <h6 class="m-t0">ORBO Donor Pledge Form</h6>
                                            <p><a href="javascript:void(0);">visit</a></p>
                                        </div>
                                    </div>

                                </div>     

                            </div>
                        </div>                                                                                                                     
                    </div>


                </div> 
            </div> 

            <!-- SITE SEARCH -->
            <div id="search"> 
                <span class="close"></span>
                <form role="search" id="searchform" action="https://theme7x.com/search" method="get" class="radius-xl">
                    <div class="input-group">
                        <input value="" name="q" type="search" placeholder="Type to search"/>
                        <span class="input-group-btn"><button type="button" class="search-btn"><i class="fa fa-search arrow-animation"></i></button></span>
                    </div>   
                </form>
            </div>                                     
        </div>
    </div>
</div>
</header>
<!-- HEADER END -->


<!-- Preloader -->
    <!-- <div id="preloader">
        <img src="<?php echo base_url('assets/'); ?>data/logo/favicon.jpg" id="preloader-logo" alt="Loading...">
    </div> -->


