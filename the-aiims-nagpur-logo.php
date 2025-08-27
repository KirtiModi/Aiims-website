<?php $this->load->view('front/layout/header'); ?>

    <!-- CONTENT START -->
    <div class="page-content ">
        <!-- INNER PAGE BANNER -->
        <div class="sx-bnr-inr overlay-wraper bg-parallax bg-top-center" data-stellar-background-ratio="0.5" style="background-image:url(<?php echo base_url("assets/"); ?>data/about-us/the-aiims-logo.jpg);">
            <div class="overlay-main bg-black opacity-03"></div>
            <div class="container">
                <div class="sx-bnr-inr-entry">
                    <div class="banner-title-outer">
                        <div class="banner-title-name">
                            <h2 class="m-tb0">The AIIMS Nagpur Logo</h2>
                        </div>
                    </div>
                    <!-- BREADCRUMB ROW -->

                    <div>
                        <ul class="sx-breadcrumb breadcrumb-style-2">
                            <li><a href="javascript:void(0);">Home</a></li>
                            <li>The AIIMS Nagpur Logo</li>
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
                    <div class="col-lg-9 col-md-12 col-sm-12">
                        <div class="abt-section-r-clmn">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="section-title text-start">
                                        <span class="sub-title">Logo</span>
                                        <h2 class="title-heading">The AIIMS Nagpur Logo</h2>
                                    </div>
                                    <div>
                                        <img src="<?php echo base_url("assets/"); ?>data/about-us/aiims-logo.jpg">
                                    </div>
                                </div>
                                <div class="col-lg-12 mt-4">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <h4>The Institutional logo designed by:</h4>
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12">
                                            <div class="aiims-logo-content-box">
                                              <div class="aiims-logo-content-icon-circle"></div>
                                              <div class="aiims-logo-content-icon">
                                                <i class="fa fa-check-circle-o" aria-hidden="true"></i>
                                              </div>
                                              <h5>Dr. Mrunal Phatak</h5>
                                              <p class="m-0">Offg. Dean (Academics)<br> Professor &amp; Head<br>Dept. of Physiology<br>AIIMS Nagpur</p>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12">
                                            <div class="aiims-logo-content-box">
                                              <div class="aiims-logo-content-icon-circle"></div>
                                              <div class="aiims-logo-content-icon">
                                                <i class="fa fa-check-circle-o" aria-hidden="true"></i>
                                              </div>
                                              <h5>Dr. Arvind Singh Kushwaha</h5>
                                              <p class="m-0">Additional Professor<br>Dept. of Community Medicine <br>AIIMS Nagpur</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- SECTION CONTENT END -->
    </div>
    <!-- CONTENT END -->

    <!-- About us page start -->



    <!-- <about us page end-->
    <?php $this->load->view('front/layout/footer'); ?>