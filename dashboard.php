<?php  $this->load->view('backend/layout/header',$menu_name); ?>

<!-- CONTENT START -->
<div class="page-content ">
    <!-- INNER PAGE BANNER -->
    <div class="sx-bnr-inr overlay-wraper bg-parallax bg-top-center" data-stellar-background-ratio="0.5" style="background-image:url(<?php echo base_url("assets/"); ?>data/departmentcenters/hr-management-recruitment-employment-and-headhunting-concept-photo.jpg);">
        <div class="overlay-main bg-black opacity-03"></div>
        <div class="container">
            <div class="sx-bnr-inr-entry">
                <div class="banner-title-outer">
                    <div class="banner-title-name">
                        <h2 class="m-tb0">Dashboard<?php //echo $this->session->userdata('admin_username');?></h2>
                    </div>
                </div>
                <div>
                    <ul class="sx-breadcrumb breadcrumb-style-2">
                        <li><a href="javascript:void(0);">Home</a></li>
                        <li>Dashboard</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- INNER PAGE BANNER END -->

    <!-- SECTION CONTENT START -->
    <div class="ptb-60">
        <div class="container">
            <div class="row">
                <!-- Sidebar -->
                <div class="col-lg-3 col-md-12 col-sm-12 sticky_column">
                    <div class="side-bar p-a30 bg-gray">
                        <div class="widget widget_services ">
                            <h4 class="widget-title">Quick Links</h4>
                            <ul class="p-a10 bg-white">
                                <li><a href="<?php echo base_url('dashboard'); ?>" style="color: <?php if($menu_name['name'] == 'dashboard'){echo "#ff9636;";} ?>">Dashboard</a></li>
                                <li><a href="<?php echo base_url('recurtitement1'); ?>" style="color: <?php if($menu_name['name'] == 'recurtitement1'){echo "#ff9636;";} ?>">Recruitment</a></li>
                                <li><a href="<?php echo base_url('recruitment_list'); ?>" style="color: <?php if($menu_name['name'] == 'recruitment_list'){echo "#ff9636;";} ?>">Recruitment Lists</a></li>
                                <!-- Add more links as needed -->
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- Sidebar End -->

                <!-- Main Content -->
                <div class="col-lg-9 col-md-12 col-sm-12">
                    <div class="abt-section-r-clmn">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="section-title text-start">
                                    <span class="sub-title"></span>
                                    <h3 class="title-heading">Welcome to the Dashboard</h3><br>
                                    <!-- DASHBOARD CONTENT HERE -->
                                    <div class="dashboard-widgets">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="widget-box">
                                                    <h4>Total Recruitments</h4>
                                                    <p style="font-size:2rem;font-weight:bold;"><?php echo isset($recruitment_count) ? $recruitment_count : 0; ?></p>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="widget-box">
                                                    <h4>Active Users</h4>
                                                    <p style="font-size:2rem;font-weight:bold;"><?php echo isset($user_count) ? $user_count : 0; ?></p>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="widget-box">
                                                    <h4>Total Departments</h4>
                                                    <p style="font-size:2rem;font-weight:bold;"><?php echo isset($dept_count) ? $dept_count : 0; ?></p>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Add more widgets or charts as needed -->
                                    </div>
                                    <!-- END DASHBOARD CONTENT -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Main Content End -->
            </div>
        </div>
    </div>
</div>
<!-- CONTENT END -->

<style>
/* Use the same style as your recruitment page for consistency */
.widget-box {
    background: #fdf5f5;
    border: 1px solid #9e1717;
    border-radius: 6px;
    padding: 1.2rem 1rem;
    margin-bottom: 1.5rem;
    text-align: center;
    box-shadow: 0 2px 8px rgb(0 0 0 / 0.07);
}
.widget-box h4 {
    color: #b23434;
    margin-bottom: 0.5rem;
    font-weight: 700;
}
</style>

<?php $this->load->view('backend/layout/footer',$menu_name); ?>
