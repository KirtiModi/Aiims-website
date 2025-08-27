<?php $this->load->view('backend/layout/header', $menu_name); ?>

<div class="page-content">
    <!-- INNER PAGE BANNER -->
    <div class="sx-bnr-inr overlay-wraper bg-parallax bg-top-center" data-stellar-background-ratio="0.5" style="background-image:url(<?php echo base_url("assets/"); ?>images/gallery/research.png);">
        <div class="overlay-main bg-black opacity-03"></div>
        <div class="container">
            <div class="sx-bnr-inr-entry">
                <div class="banner-title-outer">
                    <div class="banner-title-name">
                        <h2 class="m-tb0">Change Password</h2>
                    </div>
                </div>
                <div>
                    <ul class="sx-breadcrumb breadcrumb-style-2">
                        <li><a href="<?php echo base_url('dashboard'); ?>">Home</a></li>
                        <li>Profile</li>
                        <li>Change Password</li>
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
                <!-- SIDE BAR START -->
                <div class="col-lg-3 col-md-12 col-sm-12 sticky_column">
                    <?php $this->load->view('backend/profile_sidebar', $menu_name); ?>
                </div>
                <!-- SIDE BAR END -->

                <!-- MAIN CONTENT START -->
                <div class="col-lg-9 col-md-12 col-sm-12">
                    <div class="abt-section-r-clmn">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="section-title text-start">
                                    <span class="sub-title">Profile</span>
                                    <h3 class="title-heading">Change Password</h3>
                                </div>
                                <div class="card-panel">
                                    <form class="page-form" method="post" action="<?php echo base_url('update_password'); ?>">
                                        <div class="form-group">
                                            <label for="current_password">Current Password</label>
                                            <input type="password" id="current_password" name="current_password" required />
                                        </div>
                                        <div class="form-group">
                                            <label for="new_password">New Password</label>
                                            <input type="password" id="new_password" name="new_password" required />
                                        </div>
                                        <div class="form-group">
                                            <label for="confirm_password">Confirm New Password</label>
                                            <input type="password" id="confirm_password" name="confirm_password" required />
                                        </div>
                                        <div class="buttons">
                                            <button type="submit" class="btn-save">Change Password</button>
                                            <!-- <a href="<?php echo base_url('myprofile'); ?>" class="btn-cancel" id="cancelBtn">Cancel</a> -->
                                        </div>
                                    </form>
                                </div>
                                <!-- Optionally show flash messages here -->
                                <?php if($this->session->flashdata('error')): ?>
                                    <div class="alert alert-danger mt-3"><?php echo $this->session->flashdata('error'); ?></div>
                                <?php endif; ?>
                                <?php if($this->session->flashdata('success')): ?>
                                    <div class="alert alert-success mt-3"><?php echo $this->session->flashdata('success'); ?></div>
                                <?php endif; ?>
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

<style>
.card-panel {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgb(0 0 0 / 0.08);
    padding: 2rem 2.5rem 1.5rem 2.5rem;
    margin-bottom: 2rem;
}
.section-title .title-heading {
    color: #b23434;
    margin-bottom: 1.5rem;
}
.section-box {
    border: 1px solid #e5e5e5;
    border-radius: 6px;
    padding: 1.5rem 1.5rem 1rem 1.5rem;
    margin-bottom: 1.5rem;
    background: #fafbfc;
}
.section-box legend {
    font-size: 1.1rem;
    color: #b23434;
    font-weight: 600;
    padding: 0 8px;
}
.form-group {
    margin-bottom: 1.2rem;
}
label {
    display: block;
    margin-bottom: 0.4rem;
    font-weight: 500;
    color: #333;
}
input[type="password"] {
    width: 100%;
    padding: 8px 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    background: #f7f8fa;
    font-size: 1rem;
}
.buttons {
    display: flex;
    gap: 1rem;
}
.btn-save, .btn-cancel {
    padding: 10px 24px;
    border: none;
    border-radius: 4px;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: background 0.2s;
    text-decoration: none;
    display: inline-block;
    text-align: center;
}
.btn-save {
    background: #b23434;
    color: #fff;
}
.btn-save:hover {
    background: #8e2323;
}
.btn-cancel {
    background: #e0e0e0;
    color: #333;
}
.btn-cancel:hover {
    background: #bdbdbd;
}
.alert {
    padding: 10px 18px;
    border-radius: 4px;
    margin-top: 1rem;
    font-size: 1rem;
}
.alert-danger {
    background: #f8d7da;
    color: #721c24;
}
.alert-success {
    background: #d4edda;
    color: #155724;
}
</style>

<?php $this->load->view('backend/layout/footer', $menu_name); ?>
