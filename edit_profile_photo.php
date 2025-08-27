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
                        <h2 class="m-tb0">Department</h2>
                    </div>
                </div>
                <!-- BREADCRUMB ROW -->

                <div>
                    <ul class="sx-breadcrumb breadcrumb-style-2">
                        <li><a href="javascript:void(0);">Home</a></li>
                       
                        <li>Department</li>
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
       
        
        <li><a href="<?php echo base_url('Department1'); ?>" style="color: <?php if($menu['name'] == 'Department1'){echo "#ff9636;";} ?>">Profile Photo</a></li>
        <li><a href="<?php echo base_url('hello2'); ?>" style="color: <?php if($menu['name'] == 'hello2'){echo "#ff9636;";} ?>">Basic Details</a></li>
         <li><a href="<?php echo base_url('world3'); ?>" style="color: <?php if($menu['name'] == 'world3'){echo "#ff9636;";} ?>">Education Details</a></li>

        
        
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
                                    <span class="sub-title">Edit Profile Photo


                                    </span>
                                    <h3 class="title-heading">Department
                                    </h3><br>
                                    
                                    
                                    
                               <h2>Edit Profile Photo</h2>
        <div class="profile-photo">
            <img src="default-profile-pic.jpg" alt="Profile Photo" id="profileImage">
        </div>
        <button id="changePhotoButton">Change Photo</button>
    </div>
    <input type="file" id="fileInput" accept="image/*" style="display: none;">

<style>
/*    body {*/
/*    font-family: Arial, sans-serif;*/
/*    background-color: #f0f0f0;*/
/*    display: flex;*/
/*    justify-content: center;*/
/*    align-items: center;*/
/*    height: 100vh;*/
/*    margin: 0;*/
/*}*/

/*.container {*/
/*    background-color: white;*/
/*    padding: 20px;*/
/*    border-radius: 8px;*/
/*    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);*/
/*    text-align: center;*/
/*}*/

.profile-photo {
    margin: 20px 0;
}

.profile-photo img {
    border-radius: 50%;
    width: 100px;
    height: 100px;
}

button {
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    background-color: #007bff;
    color: white;
    cursor: pointer;
}

button:hover {
    background-color: #0056b3;
}

</style>
<script>
    document.getElementById('changePhotoButton').addEventListener('click', function() {
    document.getElementById('fileInput').click();
});

document.getElementById('fileInput').addEventListener('change', function(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('profileImage').src = e.target.result;
        }
        reader.readAsDataURL(file);
    }
});

</script>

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

<!-- <about us page end-->
    <?php $this->load->view('front/layout/footer'); ?>