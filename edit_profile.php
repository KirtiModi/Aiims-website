<?php $this->load->view('backend/layout/header', $menu_name); ?>
<div class="page-content ">
    <!-- Banner and Breadcrumb -->
    <!-- ...same as above... -->
    <div class="ptb-60">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-12 col-sm-12 sticky_column">
                    <?php $this->load->view('backend/profile_sidebar', $menu_name); ?>
                </div>
                <div class="col-lg-9 col-md-12 col-sm-12">
                    <div class="abt-section-r-clmn">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="section-title text-start">
                                    <h3 class="title-heading">Edit Profile</h3><br>
                                    <form class="page-form" method="post" action="<?php echo base_url('update_profile'); ?>">
                                        <div class="two-columns">
                                            <fieldset class="section-box">
                                                <legend>Personal Information</legend>
                                                <label>Full Name</label>
                                                <input type="text" name="fullName" value="<?php echo isset($profile['fullName']) ? htmlspecialchars($profile['fullName']) : ''; ?>" />
                                                <label>Email</label>
                                                <input type="email" name="email" value="<?php echo isset($profile['email']) ? htmlspecialchars($profile['email']) : ''; ?>" />
                                                <label>Mobile</label>
                                                <input type="text" name="mobile" value="<?php echo isset($profile['mobile']) ? htmlspecialchars($profile['mobile']) : ''; ?>" />
                                                <label>Date of Birth</label>
                                                <input type="date" name="dob" value="<?php echo isset($profile['dob']) ? htmlspecialchars($profile['dob']) : ''; ?>" />
                                                <label>Gender</label>
                                                <select name="gender">
                                                    <option value="">Select</option>
                                                    <option value="Male" <?php if(isset($profile['gender']) && $profile['gender']=='Male') echo 'selected'; ?>>Male</option>
                                                    <option value="Female" <?php if(isset($profile['gender']) && $profile['gender']=='Female') echo 'selected'; ?>>Female</option>
                                                    <option value="Other" <?php if(isset($profile['gender']) && $profile['gender']=='Other') echo 'selected'; ?>>Other</option>
                                                </select>
                                            </fieldset>
                                            <fieldset class="section-box">
                                                <legend>Contact Information</legend>
                                                <label>Address</label>
                                                <textarea name="address"><?php echo isset($profile['address']) ? htmlspecialchars($profile['address']) : ''; ?></textarea>
                                                <label>City</label>
                                                <input type="text" name="city" value="<?php echo isset($profile['city']) ? htmlspecialchars($profile['city']) : ''; ?>" />
                                                <label>State</label>
                                                <input type="text" name="state" value="<?php echo isset($profile['state']) ? htmlspecialchars($profile['state']) : ''; ?>" />
                                                <label>Pincode</label>
                                                <input type="text" name="pincode" value="<?php echo isset($profile['pincode']) ? htmlspecialchars($profile['pincode']) : ''; ?>" />
                                            </fieldset>
                                        </div>
                                        <button type="submit" class="btn-save">Save Changes</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('backend/layout/footer', $menu_name); ?>
