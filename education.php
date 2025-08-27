<?php $this->load->view('backend/layout/header', $menu_name); ?>
<div class="page-content ">
    <!-- INNER PAGE BANNER -->
    <div class="sx-bnr-inr overlay-wraper bg-parallax bg-top-center" data-stellar-background-ratio="0.5" style="background-image:url(<?php echo base_url("assets/"); ?>images/gallery/research.png);">


    <div class="overlay-main bg-black opacity-03"></div>
        <div class="container">
            <div class="sx-bnr-inr-entry">
                <div class="banner-title-outer">
                    <div class="banner-title-name">
                        <h2 class="m-tb0">Education Detail</h2>
                    </div>
                </div>
                <!-- BREADCRUMB ROW -->

                <div>
                    <ul class="sx-breadcrumb breadcrumb-style-2">
                        <li><a href="javascript:void(0);">Home</a></li>
                        <li>Department</li>
                        <li>Education Detail</li>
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
                        	<div class="section-title text-start"><span class="sub-title">Education Detail</span>
                            <h3 class="title-heading">Education Detail</h3><br>
								<div class="container">
									<form id="educationForm" method="post" action="<?php echo base_url('update_education'); ?>">
										<div class="form-group">
											<label for="gender">1. Department *</label>
											<select id="department" name="department" required>
											<?php foreach($departments as $departmentval) { ?>
												<option value="<?php echo $departmentval['id']; ?>" <?php if($education['department_id'] == $departmentval['id']) { echo 'selected'; } ?>>
												<?php echo htmlspecialchars($departmentval['dept_name']); ?>
												</option>
											<?php
											}?>
											</select>
										</div>
										<div class="form-group">
											<label for="designation">2. Designation *</label>
											<select id="designation" name="designation" required>
											<?php foreach($designation as $desig) { ?>
												<option value="<?php echo $desig['id']; ?>" <?php if($education['designation_id'] == $desig['id']) { echo 'selected'; } ?>>
												<?php echo htmlspecialchars($desig['designation_name']); ?>
												</option>
											<?php } ?>
											</select>
										</div>
										<div class="form-group">
										<label for="qualification">3. Qualification:</label>
										<input type="text" id="qualification" name="qualification" value="<?php echo $education['qualification'] ?>" required>
										</div>
										<div class="form-group">
										<label for="university">4. University:</label>
										<input type="text" id="university" name="university" value="<?php echo $education['university'] ?>" required>
										</div>
										<div class="form-group">
										<label for="passing_year">5. Passing Year:</label>
										<input type="text" id="passing_year" name="passing_year" value="<?php echo $education['passing_year'] ?>" required>
										</div>
										<div class="form-group">
										<label for="marks">6. Marks:</label>
										<input type="text" id="marks" name="marks" value="<?php echo $education['marks'] ?>" required>
										</div>
										<div class="form-group">
										<label for="expertise">7. Areas of Expertise:</label>
										<input type="text" id="expertise" name="expertise" value="<?php echo $education['area_of_expertise'] ?>" required>
										</div>
										<div class="form-group">
										<label for="membership">8. Membership and Training:</label>
										<input type="text" id="membership" name="membership" value="<?php echo $education['membership_training'] ?>" required>
										</div>
										<div class="form-group">
										<label for="publications">9. Publications:</label>
										<input type="text" id="publications" name="publication" value="<?php echo $education['publications'] ?>" required>
										</div>
										<div class="form-group">
										<label for="books">10. Books / Chapters Published:</label>
										<input type="text" id="books" name="books" value="<?php echo $education['books_chapters_published'] ?>" required>
										</div>
										<div class="form-group">
										<label for="miscellaneous">11. Miscellaneous:</label>
										<input type="text" id="miscellaneous" name="miscellaneous" value="<?php echo $education['Miscellaneous'] ?>" required>
										</div>
										<button type="submit">Submit</button>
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

form {
    display: flex;
    flex-direction: column;
}

label {
    margin: 10px 0 5px;
}

input {
    padding: 10px;
    margin-bottom: 20px;
    border-radius: 5px;
    border: 1px solid #ccc;
}

button {
    padding: 10px;
    background-color: #5cb85c;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

button:hover {
    background-color: #4cae4c;
}

    </style>
<?php $this->load->view('backend/layout/footer', $menu_name); ?>
