<?php $this->load->view('front/layout/header'); ?>

    <!-- CONTENT START -->
    <div class="page-content ">
        <!-- INNER PAGE BANNER -->
        <div class="sx-bnr-inr overlay-wraper bg-parallax bg-top-center" data-stellar-background-ratio="0.5" style="background-image:url(<?php echo base_url("assets/"); ?>data/about-us/mission-statement.jpg);">
            <div class="overlay-main bg-black opacity-03"></div>
            <div class="container">
                <div class="sx-bnr-inr-entry">
                    <div class="banner-title-outer">
                        <div class="banner-title-name">
                            <h2 class="m-tb0">Mission Statement</h2>
                        </div>
                    </div>
                    <!-- BREADCRUMB ROW -->

                    <div>
                        <ul class="sx-breadcrumb breadcrumb-style-2">
                            <li><a href="javascript:void(0);">Home</a></li>
                            <li>Mission Statement</li>
                        </ul>
                    </div>

                    <!-- BREADCRUMB ROW END -->
                </div>
            </div>
        </div>
        <!-- INNER PAGE BANNER END -->

        <!-- SECTION CONTENT START -->
        <div class="ptb-60">
            <div class="container">
                <div class="row">
                    <!-- SIDE BAR START -->
                    <div class="col-lg-3 col-md-12 col-sm-12 sticky_column">
                        <?php $this->load->view('front/layout/about-us-layout'); ?>
                    </div>
                    <!-- SIDE BAR END -->

                    <!-- MAIN CONTENT START -->
                    <div class="col-lg-9 col-md-12 col-sm-12">
                        <div class="abt-section-r-clmn">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="section-title text-start">
                                        <span class="sub-title">Mission</span>
                                        <h2 class="title-heading">Mission Statement</h2>
                                    </div>
                                    <div>
                                        <blockquote class="founder-para">
                                            <div class="founder-icon">
                                                <i class="fa fa-quote-left" aria-hidden="true" aria-label="Left Quote"></i>
                                                <p>Meet the visionary behind Vaasu Foods, <strong>Mrs. Vaishnavi Kalne</strong>, whose passion for authentic Indian cuisine and dedication to quality have shaped the brand into what it is today.</p>
                                                <p><strong>Mrs. Vaishnavi Kalne</strong>'s journey in the food industry began with a deep-seated appreciation for traditional flavors and a desire to share them with the world. Drawing inspiration from her
                                                    own family recipes and culinary heritage, she embarked on a mission to create a brand that honored the essence of Indian cooking while embracing modern convenience.</p>
                                                <div class="quote-right-sec">
                                                    <i class="fa fa-quote-right" aria-hidden="true" aria-label="Right Quote"></i>
                                                </div>
                                            </div>
                                        </blockquote>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- MAIN CONTENT END -->
                </div>
            </div>
        </div>
        <!-- SECTION CONTENT END -->

    </div>
    <!-- CONTENT END -->

    <!-- About us page start -->



    <!-- <about us page end-->
    <?php $this->load->view('front/layout/footer'); ?>