<?php $this->load->view('front/layout/header'); ?>

<!-- CONTENT START -->
<div class="page-content ">
    <!-- INNER PAGE BANNER -->
    <div class="sx-bnr-inr overlay-wraper bg-parallax bg-top-center" data-stellar-background-ratio="0.5" style="background-image:url(<?php echo base_url("assets/"); ?>images/gallery/research.png);">
        <div class="overlay-main bg-black opacity-03"></div>
        <div class="container">
            <div class="sx-bnr-inr-entry">
                <div class="banner-title-outer">
                    <div class="banner-title-name">
                        <h2 class="m-tb0">Research Publication 2022</h2>
                    </div>
                </div>
                <!-- BREADCRUMB ROW -->

                <div>
                    <ul class="sx-breadcrumb breadcrumb-style-2">
                        <li><a href="javascript:void(0);">Home</a></li>
                        <li>Research Publication 2022</li>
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
                    <?php //$this->load->view('front/layout/about-us-layout'); ?>
                    <div  class="side-bar p-a30 bg-gray">
<!-- Categories  -->                                   
<div class="widget widget_services ">
    <h4 class="widget-title">Quick Links</h4>
    <ul class="p-a10 bg-white">
       
        
        <li><a href="<?php echo base_url('research2018'); ?>" style="color: <?php if($menu['name'] == 'research2018'){echo "#ff9636;";} ?>">Research Publication 2018</a></li>
        
        <li><a  href="<?php echo base_url('research2019'); ?>" style="color: <?php if($menu['name'] == 'research2019'){echo "#ff9636;";} ?>">Research Publication 2019</a></li>
        
        <li><a href="<?php echo base_url('research2020'); ?>" style="color: <?php if($menu['name'] == 'research2020'){echo "#ff9636;";} ?>">Research Publication 2020</a></li>
        
        <li><a href="<?php echo base_url('research2021'); ?>" style="color: <?php if($menu['name'] == 'research2021'){echo "#ff9636;";} ?>">Research Publication 2021</a></li>
         
        <li><a href="<?php echo base_url('research2022'); ?>" style="color: <?php if($menu['name'] == 'research2022'){echo "#ff9636;";} ?>">Research Publication 2022</a></li>

        <li><a href="<?php echo base_url('research2023'); ?>" style="color: <?php if($menu['name'] == 'research2023'){echo "#ff9636;";} ?>">Research Publication 2023</a></li>
    </ul>
</div>
</div> 

























                </div>
                <!-- SIDE BAR END -->

                <!-- MAIN CONTENT START -->
                <div class="col-lg-9 col-md-12 col-sm-12">
                    <div class="abt-section-r-clmn">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="section-title text-start">
                                    <span class="sub-title">Research Publication 2022
                                    </span>
                                    <h2 class="title-heading">Research Publication 2022
                                    </h2>
                                </div>
                                <div>
                                    <div class="w-100">
                                        <div class="table-responsive">
                                            <table class="table table-bordered w-100">
                                              <tbody>
                                                


                                              </tbody>
                                            </table>
                                        </div>
                                    </div>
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