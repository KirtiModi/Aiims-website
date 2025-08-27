<?php $this->load->view("front/layout/header"); ?>

    <style type="text/css">
        .owl-carousel .owl-item img {height: 205px; object-fit: cover; }
    </style>

    <!-- CONTENT START -->
    <div class="page-content">


        <!-- SLIDER START -->
        <div id="rev_slider_one_wrapper" class="rev_slider_wrapper fullscreen-container" data-alias="mask-showcase" data-source="gallery" style="background:#aaaaaa;padding:0px;">
            <!-- START REVOLUTION SLIDER 5.4.1 fullscreen mode -->
            <div id="rev_slider_one" class="rev_slider fullscreenbanner" data-version="5.4.1">
                <ul>
                    <!-- SLIDE 1 -->
                    <li data-index="rs-70">
                        <!-- MAIN IMAGE -->
                        <img src="<?php echo base_url("assets/"); ?>data/home/banner-01.jpg" data-bgcolor="#f8f8f8" alt="" data-bgposition="top center" data-bgfit="cover" data-bgrepeat="no-repeat" data-bgparallax="off" class="rev-slidebg" data-no-retina>
                    </li>

                    <!-- SLIDE 2 -->
                    <li data-index="rs-71">
                        <!-- MAIN IMAGE -->
                        <img src="<?php echo base_url("assets/"); ?>data/home/banner-02.jpg" data-bgcolor="#f8f8f8" alt="" data-bgposition="top center" data-bgfit="cover" data-bgrepeat="no-repeat" data-bgparallax="off" class="rev-slidebg" data-no-retina>
                    </li>

                    <!-- SLIDE 3 -->
                    <li data-index="rs-72">
                        <!-- MAIN IMAGE -->
                        <img src="<?php echo base_url("assets/"); ?>data/home/banner-03.jpg" data-bgcolor="#f8f8f8" alt="" data-bgposition="top center" data-bgfit="cover" data-bgrepeat="no-repeat" data-bgparallax="off" class="rev-slidebg" data-no-retina>
                    </li>

                    <!-- SLIDE 4 -->
                    <li data-index="rs-73">
                        <!-- MAIN IMAGE -->
                        <img src="<?php echo base_url("assets/"); ?>data/home/banner-04.jpg" data-bgcolor="#f8f8f8" alt="" data-bgposition="top center" data-bgfit="cover" data-bgrepeat="no-repeat" data-bgparallax="off" class="rev-slidebg" data-no-retina>
                    </li>
                </ul>

                <div class="tp-bannertimer" style="height: 10px; background: rgba(0, 0, 0, 0.15);"></div>

            </div>

            <section class="banner-fix-bar">
                <div class="container">
                    <div class="grid-container-fix">
                        <div>
                            <a href="<?php echo base_url('recruitment'); ?>" style="color: <?php if($menu['name'] == 'recruitment'){echo "#ff9636;";} ?>" class="fix-bar-head-bg">
                                <div class="grid-item-fix highlighted-fix">
                                    <div class="icon">
                                        <img src="<?php echo base_url("assets/"); ?>data/home/recruitment-white.png" width="35">
                                    </div>
                                    <h6>Recruitment</h6>
                                </div>
                            </a>
                        </div>
                        <div>
                            <a href="<?php echo base_url('CurrentTenders'); ?>" style="color: <?php if($menu['name'] == 'CurrentTenders'){echo "#ff9636;";} ?>"class="fix-bar-head-bg">
                                <div class="grid-item-fix">
                                    <div class="icon">
                                        <img src="<?php echo base_url("assets/"); ?>data/home/tender.png" width="35">
                                    </div>
                                    <h6>Tenders</h6>
                                </div>
                            </a>
                        </div>
                        <div>
                            <a href="<?php echo base_url('table1'); ?>" style="color: <?php if($menu['name'] == 'table1'){echo "#ff9636;";} ?>" class="fix-bar-head-bg">
                                <div class="grid-item-fix highlighted-fix">
                                    <div class="icon">
                                        <img src="<?php echo base_url("assets/"); ?>data/home/sickle-cell-anemia.png" width="35">
                                    </div>
                                    <h6>Sickle cell Anemia</h6>
                                </div>
                            </a>
                        </div>
                        <div>
                            <a href="<?php echo base_url('table1'); ?>" style="color: <?php if($menu['name'] == 'table1'){echo "#ff9636;";} ?>" class="fix-bar-head-bg">
                                <div class="grid-item-fix">
                                    <div class="icon">
                                        <img src="<?php echo base_url("assets/"); ?>data/home/anti-ragging-policy.png" width="35">
                                    </div>
                                    <h6>Anti Ragging Policy</h6>
                                </div>
                            </a>
                        </div>
                        <div>
                            <a href="<?php echo base_url('digital1'); ?>" style="color: <?php if($menu['name'] == 'digital1'){echo "#ff9636;";} ?>" class="fix-bar-head-bg">
                                <div class="grid-item-fix highlighted-fix">
                                    <div class="icon">
                                        <img src="<?php echo base_url("assets/"); ?>data/home/digital-AIIMS.png" width="35">
                                    </div>
                                    <h6>Digital AIIMS</h6>
                                </div>
                            </a>
                        </div>
                    </div>

                </div>
            </section>

        </div>
        <!-- SLIDER END -->

        <!-- ABOUT COMPANY START -->
        <div class="section-space about-us-bg-section ptb-60">
            <img src="<?php echo base_url("assets/"); ?>data/home/hospital-side-img.png" class="hospital-side-img">
            <div class="container h-100 mt-3">
                <div class="row">
                    <div class="col-lg-6 brand-history-bg2 h-100">
                       
                    </div>
                    <div class="col-lg-12 mb-lg-30 h-100 p-0">
                        <div class="main-section-jouney">
                            <div class="row Management-bg-trans justify-content-center">
                                <div class="col-lg-3 col-md-4 col-sm-4 col-xs-6">
                                    <figure>
                                        <div class="mb-2 text-center"><img src="<?php echo base_url("assets/"); ?>data/home/HFM_Nadda.png" class="founder-radius core-man"></div>
                                        <h6 class="text-center color-blue-text text-uppercase dr_names">Shri Jagat Prakash Nadda</h6>
                                        <p class="text-center subtitle dr_names_description">Hon'ble Cabinet Minister Ministry of Health & Family Welfare & Chemicals & Fertilizers GoI
                                        </p>
                                    </figure>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-4 col-xs-6">
                                    <figure>
                                        <div class="mb-2 text-center"><img src="<?php echo base_url("assets/"); ?>data/home/MoS_Jadhav_M.png" class="founder-radius core-man"></div>
                                        <h6 class="text-center color-blue-text text-uppercase dr_names">Shri Prataprao Ganapatrao Jadhav</h6>
                                        <p class="text-center subtitle dr_names_description">Hon'ble Minister of State Ministry of Health & Family Welfare GoI</p>
                                    </figure>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-4 col-xs-6">
                                    <figure>
                                        <div class="mb-2 text-center"><img src="<?php echo base_url("assets/"); ?>data/home/MOS_Anupriya_Patel_M.png" class="founder-radius core-man"></div>
                                        <h6 class="text-center color-blue-text text-uppercase dr_names">Smt Anupriya Patel</h6>
                                        <p class="text-center subtitle dr_names_description">Hon'ble Minister of State Ministry of Health & Family Welfare & Chemicals & Fertilizers GoI</p>
                                    </figure>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-4 col-xs-6">
                                    <figure>
                                        <div class="mb-2 text-center"><img src="<?php echo base_url("assets/"); ?>data/home/Dr_Vikas_Mahatme.png" class="founder-radius core-man"></div>
                                        <h6 class="text-center color-blue-text text-uppercase dr_names">Dr.Vikas Mahatme
                        </h6>
                                        <p class="text-center subtitle dr_names_description">President AIIMS Nagpur Padmashri Awarded Eye Surgeon Former Member of Parliament</p>
                                    </figure>
                                </div>


                            </div>
                    </div>
                    
                             <div class="row">
                            <div class="col-lg-3 col-md-6 col-sm-6">
                                <div class="history-img-sec mb-2">
                                    <figure>
                                        <div class="mb-2  text-center history-img-sec-div"><img src="<?php echo base_url("assets/"); ?>data/home/Executive Director.jpg" class="founder-radius"></div>
                                        <h6 class="mb-0 text-center text-uppercase">Dr.(Prof) Prashant P. Joshi</h6>
                                        <p class="text-center subtitle">Executive Director & CEO AIIMS Nagpur</p>
                                    </figure>
                                </div>

                                <div class="side-bar p-0 bg-gray">

                                    <!-- Categories  -->
                                    <div class="widget widget_services">
                                        <a href="/upload/our-school-and-college/"></a>
                                        
                                        <h5 class="widget-title m-0 p-1">
                                            <div class="text-center">
                                                <img src="<?php echo base_url("assets/"); ?>data/home/shared-vision.png">
                                            </div>
                                        Vision Document
                                        </h5>
                                        
                                    </div>

                                </div>
                            </div>
                            <div class="col-lg-8 col-md-6 col-sm-6 top-sec-mob">
                                <div>
                                    <h5 class="color-blue-text">Dr. (Prof) Prashant P. Joshi</h5>
                                    <p><strong>MD (Medicine), MSc (Clinical Epidemiology, UNC Australia)</strong></p>
                                    <p><strong>Executive Director & CEO, AIIMS Nagpur</strong></p>
                                    <p>
                                        Dr. (Prof) Prashant P. Joshi, MD (Medicine), MSc (Clinical Epidemiology, UNC Australia), is a medical teacher par excellence, outstanding researcher, astute physician, and an able administrator with 40 years of teaching experience. He was Professor and
                                        Head of the Department of General Medicine at AIIMS, Nagpur (2019-2023); Indira Gandhi Government Medical College, Nagpur (2008-2019), and Officer on Special Duty to Executive Director, AIIMS Nagpur (2023).
                                    </p>
                                    <p>
                                        With his strategic vision, a wealth of experience, and steadfast commitment to innovation, Dr. Prashant P. Joshi is poised to lead the institute towards excellence in clinical care, medical education, research, and administration — the foundational pillars
                                        of medical governance.
                                    </p>
                                    <p class="mb-0">
                                        Dr. Joshi's dream is to transform AIIMS Nagpur into a premier medical institution known for accessible and affordable tertiary-level patient care, pioneering research on regional and national health challenges, and delivering quality medical education
                                        that fosters future leaders in medicine.
                                    </p>
                                </div>

                            </div>
                            
                            
                            
                            
                            
                            
                            <!--<div class="row rounded">-->
                            <!--    <div class="col-lg-12">-->
                            <!--        <div class="row pb-3 px-2" style="background: aliceblue;">-->
                            <!--            <div class="col-lg-12">-->
                            <!--                <div class="section-title text-center mb-4 mt-4">-->
                            <!--                    <span class="sub-title sub-title-2">Follow us on</span>-->
                            <!--                </div>-->
                            <!--            </div>-->
                            <!--            <div class="col-lg-6 px-1">-->
                            <!--                <div id="fb-root"></div>-->
                            <!--                <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v21.0"></script>-->

                            <!--                <div class="fb-page" data-href="https://www.facebook.com/aiims.nagpur.50" data-tabs="timeline" data-width="350" data-height="400" frameborder="0" scrolling="yes" allowtransparency="true"></div>-->
                                            
                                            
                                            
                                            
                                            
                                            
                            <!--            </div>-->
                                        <!--<div class="col-lg-6 px-3">-->
                                        <!--     <a class="twitter-timeline"  href="https://twitter.com/AIIMSNagpur" data-width="295" data-height="400">Tweets by AIIMSNagpur </a>-->
                                        <!--     <script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>-->
                                        <!--     </div>-->
                                            
                                          <!--<div class="col-lg-6 px-3">-->
                                          <!--<div id="fb-root"></div>-->
                                          <!--  <script async defer crossorigin="anonymous" src="https://x.com/AIIMSNagpur?s=08"></script>-->

                                          <!--  <div class="fb-page" data-href="https://x.com/AIIMSNagpur?s=08" data-tabs="timeline" data-width="295" data-height="400" frameborder="0" scrolling="yes" allowtransparency="true"></div>-->
                                        <!--new-->
                            <!--             <div class="col-lg-6 px-1">-->
                            <!--                <div id="fb-root"></div>-->
                            <!--                <script async defer crossorigin="anonymous" src="https://x.com/AIIMSNagpur?s=08"></script>-->

                            <!--                <div class="fb-page" data-href="https://x.com/AIIMSNagpur?s=08" data-tabs="timeline" data-width="300" data-height="400" frameborder="0" scrolling="yes" allowtransparency="true"></div>-->
                            <!--            </div>-->
                                        
                                        
                                        
                                        
                                        
                                        
                                        <!--<div class="col-lg-6 px-1">-->
                                        <!--    <div align="center">-->
                                        <!--        <a class="twitter-timeline" data-width="350" data-height="400" frameborder="0" scrolling="yes" allowtransparency="true" href="https://twitter.com/AIIMSNagpur?ref_src=twsrc%5Etfw"></a>-->
                                        <!--        <script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>-->
                                        <!--    </div>-->
                                        <!--</div>-->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- ABOUT COMPANY END -->


        <section class="abt-section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6">
                        <div class="img-abt1">
                            <video class="video-media bg-black-dark" controls="" muted="" loop="" playsinline="" preload="metadata" style="width:100%">
                                <source src="<?php echo base_url("assets/"); ?>data/home/journey-of-aiims-nagpur.mp4" type="video/mp4" style="width:100%;">
                            </video>
                        </div>



                        <div class="row">
                            <div class="col-lg-12">
                                <a href="javascript:void(0);" class="tour-section-abt">
                                    <div>
                                        <h2>#1</h2>
                                        <h3>Campus Tour</h3>
                                        <img src="<?php echo base_url("assets/"); ?>data/home/next.png">
                                    </div>
                                    <!--<div>-->
                                        <!--<p>Lorem ipsum dolor sit amet pellentesque ridiculus a nullam aptent nascetur facilisi mollis pretium taciti iaculis.</p>-->
                                    <!--    <img src="<?php echo base_url("assets/"); ?>data/home/next.png">-->
                                    <!--</div>-->
                                </a>
                            </div>
                            <div class="col-lg-12">
                                <a href="javascript:void(0);" class="tour-section-abt">
                                    <div>
                                        <h2>#2</h2>
                                        <h3>Infrastructure</h3>
                                        <img src="<?php echo base_url("assets/"); ?>data/home/next.png">
                                    </div>
                                    <!--<div>-->
                                        <!--<p>Lorem ipsum dolor sit amet pellentesque ridiculus a nullam aptent nascetur facilisi mollis pretium taciti iaculis.</p>-->
                                    <!--    <img src="<?php echo base_url("assets/"); ?>data/home/next.png">-->
                                    <!--</div>-->
                                </a>
                            </div>

                        </div>

                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6">
                        <div class="abt-section-r-clmn">
                            <div class="section-title text-start">
                                <span class="sub-title ">About AIIMS, Nagpur</span>
                                <h2 class="title-heading ">All India Institute of Medical Sciences, Nagpur</h2>
                            </div>
                            <div class="para-abt">
                                <p class="">The <strong>All India Institute of Medical Sciences (AIIMS)</strong> was designed to serve as a nucleus for nurturing excellence in all aspects of health and wellness throughout India. AIIMS are a group of autonomous public
                                    medical institutes that have been declared by an Act of Parliament 1956 as an <em>“Institute of National Importance”</em>.</p>

                                <p>The <strong>All India Institute of Medical Sciences, Nagpur</strong> is one among the four AIIMS announced during the budget speech 2014-15 under the <strong>Pradhan Mantri Swasthya Suraksha Yojna (PMSSY)</strong>. The
                                    foundation stone for the institute was laid by Hon’ble Prime Minister of India, Shri <strong>Narendra Modi</strong>, and Hon’ble Chief Minister of Maharashtra, Shri <strong>Devendra Fadnavis</strong> at Sector 20, MIHAN
                                    on <strong>14th April 2017</strong>. Union Cabinet Minister for Road Transport and Highway and Shipping (GoI), Shri <strong>Nitin Gadkari</strong>, and several other dignitaries graced the occasion. The primary objective
                                    of AIIMS is <q>correcting regional imbalances in the availability of affordable/reliable tertiary healthcare services and also to augment facilities for quality medical education in the country</q>.</p>

                                <div class="text-left">
                                    <a href="javascript:void(0);" class="site-button-link">Know More About Us</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>


        <section class="ptb-60">
            <div class="container">

                <div class="row">
                    <div class="col-lg-4">
                        <div class="about-content important">
                            <span class="top-titlle impor">Imp Announcement<span>
                                    <a class="btn btn-announcement text-white btn-sm pull-right" href="javascript:void(0);">View All &gt;&gt; </a></span></span>
                            <marquee onmouseover="this.stop();" onmouseover="this.stop();" onmouseout="this.start();" direction="up" scrolldelay="150" height="280" loop="-1" class="bg-marquee-imp">

                                <a href="javascript:void(0);" class="announcement-flex-data"><img src="<?php echo base_url('assets/'); ?>data/home/animated.gif" alt="Icon" width="30"> <span>Web Challenge reg. Procurement of consumables for ABG machine "Radiometer ABL 800 Flex  model plus ABG Analyzer" for the Department of Neurosurgery, AIIMS Nagpur.</span></a>

                                <a href="javascript:void(0);" class="announcement-flex-data"><img src="<?php echo base_url('assets/'); ?>data/home/animated.gif" alt="Icon" width="30"> <span>Web Challenge reg. Procurement of consumables for ABG machine "Radiometer ABL 800 Flex  model plus ABG Analyzer" for the Department of Neurosurgery, AIIMS Nagpur.</span></a>

                                <a href="javascript:void(0);" class="announcement-flex-data"><img src="<?php echo base_url('assets/'); ?>data/home/animated.gif" alt="Icon" width="30"> <span>Web Challenge reg. Procurement of consumables for ABG machine "Radiometer ABL 800 Flex  model plus ABG Analyzer" for the Department of Neurosurgery, AIIMS Nagpur.</span></a>

                                <a href="javascript:void(0);" class="announcement-flex-data"><img src="<?php echo base_url('assets/'); ?>data/home/animated.gif" alt="Icon" width="30"> <span>Web Challenge reg. Procurement of consumables for ABG machine "Radiometer ABL 800 Flex  model plus ABG Analyzer" for the Department of Neurosurgery, AIIMS Nagpur.</span></a>

                            </marquee>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="about-content important">
                            <span class="top-titlle impor">Upcoming Event<span>
                                        <a class="btn btn-announcement text-white btn-sm pull-right" href="javascript:void(0);">View All &gt;&gt; </a></span></span>
                            <marquee onmouseover="this.stop();" onmouseover="this.stop();" onmouseout="this.start();" direction="up" scrolldelay="150" height="280" loop="-1" class="bg-marquee-imp">

                                <a href="javascript:void(0);" class="announcement-flex-data"><img src="<?php echo base_url('assets/'); ?>data/home/animated.gif" alt="Icon" width="30"> <span>Web Challenge reg. Procurement of consumables for ABG machine "Radiometer ABL 800 Flex  model plus ABG Analyzer" for the Department of Neurosurgery, AIIMS Nagpur.</span></a>

                                <a href="javascript:void(0);" class="announcement-flex-data"><img src="<?php echo base_url('assets/'); ?>data/home/animated.gif" alt="Icon" width="30"> <span>Web Challenge reg. Procurement of consumables for ABG machine "Radiometer ABL 800 Flex  model plus ABG Analyzer" for the Department of Neurosurgery, AIIMS Nagpur.</span></a>

                                <a href="javascript:void(0);" class="announcement-flex-data"><img src="<?php echo base_url('assets/'); ?>data/home/animated.gif" alt="Icon" width="30"> <span>Web Challenge reg. Procurement of consumables for ABG machine "Radiometer ABL 800 Flex  model plus ABG Analyzer" for the Department of Neurosurgery, AIIMS Nagpur.</span></a>

                                <a href="javascript:void(0);" class="announcement-flex-data"><img src="<?php echo base_url('assets/'); ?>data/home/animated.gif" alt="Icon" width="30"> <span>Web Challenge reg. Procurement of consumables for ABG machine "Radiometer ABL 800 Flex  model plus ABG Analyzer" for the Department of Neurosurgery, AIIMS Nagpur.</span></a>

                            </marquee>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="about-content important">
                            <span class="top-titlle impor">Recruitment<span>
                                            <a class="btn btn-announcement text-white btn-sm pull-right" href="javascript:void(0);">View All &gt;&gt; </a></span></span>
                            <marquee onmouseover="this.stop();" onmouseover="this.stop();" onmouseout="this.start();" direction="up" scrolldelay="150" height="280" loop="-1" class="bg-marquee-imp">

                                <a href="javascript:void(0);" class="announcement-flex-data"><img src="<?php echo base_url('assets/'); ?>data/home/animated.gif" alt="Icon" width="30"> <span>Web Challenge reg. Procurement of consumables for ABG machine "Radiometer ABL 800 Flex  model plus ABG Analyzer" for the Department of Neurosurgery, AIIMS Nagpur.</span></a>

                                <a href="javascript:void(0);" class="announcement-flex-data"><img src="<?php echo base_url('assets/'); ?>data/home/animated.gif" alt="Icon" width="30"> <span>Web Challenge reg. Procurement of consumables for ABG machine "Radiometer ABL 800 Flex  model plus ABG Analyzer" for the Department of Neurosurgery, AIIMS Nagpur.</span></a>

                                <a href="javascript:void(0);" class="announcement-flex-data"><img src="<?php echo base_url('assets/'); ?>data/home/animated.gif" alt="Icon" width="30"> <span>Web Challenge reg. Procurement of consumables for ABG machine "Radiometer ABL 800 Flex  model plus ABG Analyzer" for the Department of Neurosurgery, AIIMS Nagpur.</span></a>

                                <a href="javascript:void(0);" class="announcement-flex-data"><img src="<?php echo base_url('assets/'); ?>data/home/animated.gif" alt="Icon" width="30"> <span>Web Challenge reg. Procurement of consumables for ABG machine "Radiometer ABL 800 Flex  model plus ABG Analyzer" for the Department of Neurosurgery, AIIMS Nagpur.</span></a>

                            </marquee>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <section class="bg-gray-sec-fifty">
            <div class="section-full container">

                <div class="section-content">
                    <div class="row">

                        <div class="col-xl-12 col-lg-12 col-md-12 bg-cover bg-no-repeat">
                            <div class="sx-left-part mobile-page-padding">
                                <div class="counter-blocks">
                                    <div class="row">


                                        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 m-b30">
                                            <div class="sx-count bx-shadow-ex  text-black sx-icon-box-wraper p-a30">
                                                <div>
                                                    <img src="<?php echo base_url("assets/"); ?>data/home/health-insurance.png" alt="">
                                                </div>
                                                <h2 class="st-count-number sx-text-primary text-left"><span class="counter">20193</span><span>+</span></h2>
                                                <h6 class="m-tb0">Total IPD Admission</h6>
                                            </div>
                                        </div>

                                        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 m-b30">
                                            <div class="sx-count bx-shadow-ex  text-black sx-icon-box-wraper p-a30">
                                                <div>
                                                    <img src="<?php echo base_url("assets/"); ?>data/home/beaker-glass.png" alt="">
                                                </div>
                                                <h2 class="st-count-number sx-text-primary text-left"><span class="counter">809318</span><span>+</span></h2>
                                                <h6 class="m-tb0">Total Laboratory Test</h6>
                                            </div>
                                        </div>

                                        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 m-b30">
                                            <div class="sx-count bx-shadow-ex  text-black sx-icon-box-wraper p-a30">
                                                <div>
                                                    <img src="<?php echo base_url("assets/"); ?>data/home/letter-h.png" alt="">
                                                </div>
                                                <h2 class="st-count-number sx-text-primary text-left"><span class="counter">1018798</span><span>+</span></h2>
                                                <h6 class="m-tb0">Total OPD Footfall</h6>
                                            </div>
                                        </div>

                                        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 m-b30">
                                            <div class="sx-count bx-shadow-ex  text-black sx-icon-box-wraper p-a30">
                                                <div>
                                                    <img src="<?php echo base_url("assets/"); ?>data/home/ambulance.png" alt="">
                                                </div>
                                                <h2 class="st-count-number sx-text-primary text-left"><span class="counter">2557</span><span>+</span></h2>
                                                <h6 class="m-tb0">Total  Emergency</h6>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>

            </div>
        </section>






        <!-- OUR BLOG START -->
        <div class="section-full mobile-page-padding bg-white ptb-60 bg-news-and-update">
            <div class="container">
                <div class="section-title text-center">
                    <span class="sub-title sub-title-2">Latest News & Updates</span>
                    <h2 class="title-heading">News & Updates</h2>
                </div>

                <!-- IMAGE CAROUSEL START -->
                <div class="section-content">
                    <div class="section-content p-tb10 owl-btn-vertical-center">
                        <div class="owl-carousel home-client-carousel-2">
                            <?php foreach($news_and_updates as $newsandupdates){ ?>
                            <div class="item">
                                <div class="blog-post blog-grid date-style-2">
                                    <div class="sx-post-media sx-img-effect img-reflection bg-white">
                                        <a href="javascript:void(0);"><img src="<?php echo base_url("upload/"). $newsandupdates['news_image']; ?>" class="newsandupdae-img" alt=""></a>
                                    </div>
                                    <div class="sx-post-info p-t30">
                                        <div class="sx-post-meta ">
                                            <ul>
												<?php $formattedDate = date('d', strtotime($newsandupdates['start_date']));
												$formattedmonth = date('F', strtotime($newsandupdates['start_date']));
												 // Output: 15 July?>
                                                <li class="post-date"><strong><?php echo $formattedDate; ?></strong> <span><?php echo $formattedmonth; ?></span> </li>
                                                <li class="post-author"><a href="javascript:void(0);">By <span><?php echo ucfirst($newsandupdates['created_by']);?></span></a> </li>
                                                <li class="post-comment"> <a href="javascript:void(0);">Category</a> </li>
                                            </ul>
                                        </div>
                                        <div class="sx-post-title ">
                                            <h6 class="post-title ellipsis-after-two"><a href="javascript:void(0);"><?php echo $newsandupdates['title'] ?></a></h6>
                                        </div>
                                        <div class="sx-post-readmore">
                                            <a href="<?php echo base_url('pages1'); ?>" style="color: <?php if($menu['name'] == 'pages1'){ echo '#ff9636'; } ?>" title="READ MORE" rel="bookmark" class="site-button-link">View More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
							<?php } ?>
                            <!--<div class="item">-->
                            <!--    <div class="blog-post blog-grid date-style-2">-->

                            <!--        <div class="sx-post-media sx-img-effect img-reflection bg-white">-->
                            <!--            <a href="javascript:void(0);"><img src="<?php echo base_url("assets/"); ?>data/home/newsupdate1.jpg" class="newsandupdae-img" alt=""></a>-->
                            <!--        </div>-->

                            <!--        <div class="sx-post-info p-t30">-->
                            <!--            <div class="sx-post-meta ">-->
                            <!--                <ul>-->
                            <!--                    <li class="post-date"><strong>21</strong> <span>March</span> </li>-->
                            <!--                    <li class="post-author"><a href="javascript:void(0);">By <span>Admin</span></a> </li>-->
                            <!--                    <li class="post-comment"> <a href="javascript:void(0);">Category</a> </li>-->
                            <!--                </ul>-->
                            <!--            </div>-->
                            <!--            <div class="sx-post-title ">-->
                            <!--                <h6 class="post-title ellipsis-after-two"><a href="javascript:void(0);">CME on 21st March 2025 on Bone disorders in Kidney patients.</a></h6>-->
                            <!--            </div>-->

                            <!--            <div class="sx-post-readmore">-->
                            <!--                <a href="<?php echo base_url('pages1'); ?>" style="color: <?php if($menu['name'] == 'pages1'){echo "#ff9636;";}?>" title="READ MORE" rel="bookmark" class="site-button-link">View More</a>-->
                            <!--            </div>-->

                            <!--        </div>-->

                            <!--    </div>-->
                            <!--</div>-->
                            <!--<div class="item">-->
                            <!--    <div class="blog-post blog-grid date-style-2">-->

                            <!--        <div class="sx-post-media sx-img-effect img-reflection bg-white">-->
                            <!--            <a href="javascript:void(0);"><img src="<?php echo base_url("assets/"); ?>data/home/newsupdate2.jpg" class="newsandupdae-img" alt=""></a>-->
                            <!--        </div>-->

                            <!--        <div class="sx-post-info p-t30">-->
                            <!--            <div class="sx-post-meta ">-->
                            <!--                <ul>-->
                            <!--                    <li class="post-date"><strong>01</strong> <span>April</span> </li>-->
                            <!--                    <li class="post-author"><a href="javascript:void(0);">By <span>Admin</span></a> </li>-->
                            <!--                    <li class="post-comment"> <a href="javascript:void(0);">Category</a> </li>-->
                            <!--                </ul>-->
                            <!--            </div>-->
                            <!--            <div class="sx-post-title ">-->
                            <!--                <h6 class="post-title ellipsis-after-two"><a href="javascript:void(0);">Rare Surgery Successfully Performed at AIIMS Nagpur: A Milestone in Medical Excellence.</a></h6>-->
                            <!--            </div>-->

                            <!--            <div class="sx-post-readmore">-->
                            <!--                <a href="javascript:void(0);" title="READ MORE" rel="bookmark" class="site-button-link">View More</a>-->
                            <!--            </div>-->

                            <!--        </div>-->

                            <!--    </div>-->
                            <!--</div>-->

                            <!--<div class="item">-->
                            <!--    <div class="blog-post blog-grid date-style-2">-->

                            <!--        <div class="sx-post-media sx-img-effect img-reflection bg-white">-->
                            <!--            <a href="javascript:void(0);"><img src="<?php echo base_url("assets/"); ?>data/home/newsupdate3.jpg" class="newsandupdae-img" alt=""></a>-->
                            <!--        </div>-->

                            <!--        <div class="sx-post-info p-t30">-->
                            <!--            <div class="sx-post-meta ">-->
                            <!--                <ul>-->
                            <!--                    <li class="post-date"><strong>12</strong> <span>March</span> </li>-->
                            <!--                    <li class="post-author"><a href="javascript:void(0);">By <span>Admin</span></a> </li>-->
                            <!--                    <li class="post-comment"> <a href="javascript:void(0);">Category</a> </li>-->
                            <!--                </ul>-->
                            <!--            </div>-->
                            <!--            <div class="sx-post-title ">-->
                            <!--                <h6 class="post-title ellipsis-after-two"><a href="javascript:void(0);">Center of Excellence for Pediatric Non-communicable diseases established at AIIMS Nagpur.</a></h6>-->
                            <!--            </div>-->

                            <!--            <div class="sx-post-readmore">-->
                            <!--                <a href="javascript:void(0);" title="READ MORE" rel="bookmark" class="site-button-link">View More</a>-->
                            <!--            </div>-->

                            <!--        </div>-->

                            <!--    </div>-->
                            <!--</div>-->
                            <!--<div class="item">-->
                            <!--    <div class="blog-post blog-grid date-style-2">-->

                            <!--        <div class="sx-post-media sx-img-effect img-reflection bg-white">-->
                            <!--            <a href="javascript:void(0);"><img src="<?php echo base_url("assets/"); ?>data/home/newupdate4.jpg" class="newsandupdae-img" alt=""></a>-->
                            <!--        </div>-->

                            <!--        <div class="sx-post-info p-t30">-->
                            <!--            <div class="sx-post-meta ">-->
                            <!--                <ul>-->
                            <!--                    <li class="post-date"><strong>08-15</strong> <span>Feb</span> </li>-->
                            <!--                    <li class="post-author"><a href="javascript:void(0);">By <span>Admin</span></a> </li>-->
                            <!--                    <li class="post-comment"> <a href="javascript:void(0);">Category</a> </li>-->
                            <!--                </ul>-->
                            <!--            </div>-->
                            <!--            <div class="sx-post-title ">-->
                            <!--                <h6 class="post-title ellipsis-after-two"><a href="javascript:void(0);">National Certificate Course in Infection Prevention and Control at AIIMS Nagpur. </a></h6>-->
                            <!--            </div>-->

                            <!--            <div class="sx-post-readmore">-->
                            <!--                <a href="javascript:void(0);" title="READ MORE" rel="bookmark" class="site-button-link">View More</a>-->
                            <!--            </div>-->

                            <!--        </div>-->

                            <!--    </div>-->
                            <!--</div>-->
                            <!--<div class="item">-->
                            <!--    <div class="blog-post blog-grid date-style-2">-->

                            <!--        <div class="sx-post-media sx-img-effect img-reflection bg-white">-->
                            <!--            <a href="javascript:void(0);"><img src="<?php echo base_url("assets/"); ?>data/home/newupdate5.jpg" class="newsandupdae-img" alt=""></a>-->
                            <!--        </div>-->

                            <!--        <div class="sx-post-info p-t30">-->
                            <!--            <div class="sx-post-meta ">-->
                            <!--                <ul>-->
                            <!--                    <li class="post-date"><strong>06-08</strong> <span>Jan</span> </li>-->
                            <!--                    <li class="post-author"><a href="javascript:void(0);">By <span>Admin</span></a> </li>-->
                            <!--                    <li class="post-comment"> <a href="javascript:void(0);">Category</a> </li>-->
                            <!--                </ul>-->
                            <!--            </div>-->
                            <!--            <div class="sx-post-title ">-->
                            <!--                <h6 class="post-title ellipsis-after-two"><a href="javascript:void(0);">Medical Certification of Cause of Death (MCCD) Training of Trainers Workshop Report.</a></h6>-->
                            <!--            </div>-->

                            <!--            <div class="sx-post-readmore">-->
                            <!--                <a href="javascript:void(0);" title="READ MORE" rel="bookmark" class="site-button-link">View More</a>-->
                            <!--            </div>-->

                            <!--        </div>-->

                            <!--    </div>-->
                            <!--</div>-->
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
    <!-- OUR BLOG END -->

    <section class="logo-slider-logo-sec py-4">
        <div class="slider-logo">
            <div class="items">
                <!-- Original Items -->
                <a href="javascript:void(0);">
                <img alt="PMNRF Logo" src="<?php echo base_url('assets/'); ?>data/home/pmnrf.png">
            </a>
                <a href="javascript:void(0);">
                <img alt="GoI Directory Logo" src="<?php echo base_url('assets/'); ?>data/home/GoI-directory.png">
            </a>
                <a href="javascript:void(0);">
                <img alt="NIMHANS Recruitment Logo" src="<?php echo base_url('assets/'); ?>data/home/nimhans-recruitment.png">
            </a>
                <a href="javascript:void(0);">
                <img alt="DST Logo" src="<?php echo base_url('assets/'); ?>data/home/dstlogo.png">
            </a>
                <a href="javascript:void(0);">
                <img alt="ICMR Logo" src="<?php echo base_url('assets/'); ?>data/home/ICMR.png">
            </a>
                <a href="javascript:void(0);">
                <img alt="DBT Logo" src="<?php echo base_url('assets/'); ?>data/home/dbt-logo.png">
            </a>
                <a href="javascript:void(0);">
                <img alt="IHI Logo" src="<?php echo base_url('assets/'); ?>data/home/ihi-logo.png">
            </a>
                <a href="javascript:void(0);">
                <img alt="WHO Logo" src="<?php echo base_url('assets/'); ?>data/home/who.png">
            </a>
                <a href="javascript:void(0);">
                <img alt="AIIMS Logo" src="<?php echo base_url('assets/'); ?>data/home/aiims.png">
            </a>
                <a href="javascript:void(0);">
                <img alt="MyGov Logo" src="<?php echo base_url('assets/'); ?>data/home/mygov_0.png">
            </a>
                <!-- Duplicated Items -->
                <a href="javascript:void(0);">
                <img alt="PMNRF Logo" src="<?php echo base_url('assets/'); ?>data/home/pmnrf.png">
            </a>
                <a href="javascript:void(0);">
                <img alt="GoI Directory Logo" src="<?php echo base_url('assets/'); ?>data/home/GoI-directory.png">
            </a>
                <a href="javascript:void(0);">
                <img alt="NIMHANS Recruitment Logo" src="<?php echo base_url('assets/'); ?>data/home/nimhans-recruitment.png">
            </a>
                <a href="javascript:void(0);">
                <img alt="DST Logo" src="<?php echo base_url('assets/'); ?>data/home/dstlogo.png">
            </a>
                <a href="javascript:void(0);">
                <img alt="ICMR Logo" src="<?php echo base_url('assets/'); ?>data/home/ICMR.png">
            </a>
                <a href="javascript:void(0);">
                <img alt="DBT Logo" src="<?php echo base_url('assets/'); ?>data/home/dbt-logo.png">
            </a>
                <a href="javascript:void(0);">
                <img alt="IHI Logo" src="<?php echo base_url('assets/'); ?>data/home/ihi-logo.png">
            </a>
                <a href="javascript:void(0);">
                <img alt="WHO Logo" src="<?php echo base_url('assets/'); ?>data/home/who.png">
            </a>
                <a href="javascript:void(0);">
                <img alt="AIIMS Logo" src="<?php echo base_url('assets/'); ?>data/home/aiims.png">
            </a>
                <a href="javascript:void(0);">
                <img alt="MyGov Logo" src="<?php echo base_url('assets/'); ?>data/home/mygov_0.png">
            </a>
            </div>
        </div>

    </section>

    </div>
    <!-- CONTENT END -->

    <?php $this->load->view("front/layout/footer"); ?>