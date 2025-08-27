<?php $this->load->view('backend/layout/header', $menu_name); ?>
<!-- CONTENT START -->
<div class="page-content ">
    <!-- INNER PAGE BANNER -->
    <div class="sx-bnr-inr overlay-wraper bg-parallax bg-top-center" data-stellar-background-ratio="0.5" style="background-image:url(<?php echo base_url("assets/"); ?>images/gallery/research.png);">


    <div class="overlay-main bg-black opacity-03"></div>
        <div class="container">
            <div class="sx-bnr-inr-entry">
                <div class="banner-title-outer">
                    <div class="banner-title-name">
                        <h2 class="m-tb0">Basic Details</h2>
                    </div>
                </div>
                <!-- BREADCRUMB ROW -->

                <div>
                    <ul class="sx-breadcrumb breadcrumb-style-2">
                        <li><a href="<?php echo base_url('dashboard'); ?>">Home</a></li>
                        <li>Department</li>
                        <li>Basic Details</li>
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
                    <?php $this->load->view('backend/profile_sidebar', $menu_name); ?>
                </div>
                <!-- SIDE BAR END -->

                <!-- MAIN CONTENT START -->
                <div class="col-lg-9 col-md-12 col-sm-12">
                    <div class="abt-section-r-clmn">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="section-title text-start">
                                    <span class="sub-title">Basic Details</span>
                                    <h3 class="title-heading">Basic Details</h3><br>
									<div class="container">
										<!--<h1>Edit Basic Details</h1>-->
										<form id="detailsForm" method="post" action="<?php echo base_url('update_profile'); ?>">
											<div class="form-group">
												<label for="username">First Name *</label>
												<input type="text" id="username" name="username" value="<?php echo isset($profile['username']) ? htmlspecialchars($profile['username']) : ''; ?>" required>
											</div>
											<div class="form-group">
												<label for="username">Email Id *</label>
												<input type="text" id="email_id" name="email_id" value="<?php echo isset($profile['email_id']) ? htmlspecialchars($profile['email_id']) : ''; ?>" required>
											</div>
											<div class="form-group">
												<label for="usernumber">Mobile Number*</label>
												<input type="text" id="usernumber" name="usernumber" value="<?php echo isset($profile['usernumber']) ? htmlspecialchars($profile['usernumber']) : ''; ?>" required>
											</div>
											<div class="form-group">
												<label for="dob">Date of Birth *</label>
												<input type="date" id="dob" name="dob" value="<?php echo isset($profile['dob']) ? htmlspecialchars($profile['dob']) : ''; ?>" required>
											</div>
											<div class="form-group">
												<label for="currentCity">Current City *</label>
												<input type="text" id="city" name="city" value="<?php echo isset($profile['city']) ? htmlspecialchars($profile['city']) : ''; ?>" required>
											</div>
											<div class="form-group">
												<label for="hometown">Hometown</label>
												<input type="text" id="address" name="address" value="<?php echo isset($profile['address']) ? htmlspecialchars($profile['address']) : ''; ?>" placeholder="Enter your hometown">
											</div>
											<div class="form-group">
												<label for="state">State *</label>
												<input type="text" id="state" name="state" value="<?php echo isset($profile['state']) ? htmlspecialchars($profile['state']) : ''; ?>" required>
											</div>
											<div class="form-group">
												<label for="pincode">Pincode *</label>
												<input type="text" id="pincode" name="pincode" value="<?php echo isset($profile['pincode']) ? htmlspecialchars($profile['pincode']) : ''; ?>" required>
											</div>
											<div class="form-group">
												<label for="gender">Gender *</label>
												<select id="gender" name="gender" required>
													
													<option value="male" <?php if($profile['gender']=="male"){ echo "selected"; }?>>Male</option>
													<option value="female" <?php if($profile['gender']=="female"){ echo "selected"; }?>>Female</option>
													<option value="other" <?php if($profile['gender']=="other"){ echo "selected"; }?>>Other</option>
												</select>
											</div>
											<div class="form-group">
												<label for="maritalStatus">Marital Status</label>
												<select id="maritalStatus" name="maritalStatus">
													<option value="single" <?php if($profile['maritalStatus']=="single"){ echo "selected"; }?>>Single</option>
													<option value="married" <?php if($profile['maritalStatus']=="married"){ echo "selected"; }?>>Married</option>
													<option value="divorced" <?php if($profile['maritalStatus']=="divorced"){ echo "selected"; }?>>Divorced</option>
												</select>
											</div>
											<div class="form-group">
												<label for="aboutYou">About you</label>
												<textarea id="aboutYou" name="aboutYou" placeholder="Tell your network about what you do"><?php echo $profile['aboutYou']; ?></textarea>
											</div>
											<div class="buttons">
												<!-- <button type="button" id="cancelBtn">Cancel</button> -->
												<button type="submit">Save changes</button>
											</div>
										</form>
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
<style>

h1 {
    text-align: center;
}

.form-group {
    margin-bottom: 15px;
}

label {
    display: block;
    margin-bottom: 5px;
}

input[type="text"],
input[type="date"],
select,
textarea {
    width: 100%;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

textarea {
    height: 100px;
}

.buttons {
    display: flex;
    justify-content: space-between;
}

button {
    padding: 10px 15px;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

button:hover {
    background-color: #0056b3;
}

#cancelBtn {
    background-color: #dc3545;
}

#cancelBtn:hover {
    background-color: #c82333;
}
 
    </style>

<?php $this->load->view('backend/layout/footer', $menu_name); ?>
