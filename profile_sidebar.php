<div class="side-bar p-a30 bg-gray">
    <div class="widget widget_services ">
        <h4 class="widget-title">Profile Links</h4>
        <ul class="p-a10 bg-white">
            <li><a href="<?php echo base_url('myprofile'); ?>" style="color: <?php if($menu_name['name'] == 'basic_details'){echo "#ff9636;";} ?>">Basic Details</a></li>
            <!-- <li><a href="<?php echo base_url('edit_profile'); ?>" style="color: <?php if($menu_name['name'] == 'edit_profile'){echo "#ff9636;";} ?>">Edit Profile</a></li> -->
            <li><a href="<?php echo base_url('change_password'); ?>" style="color: <?php if($menu_name['name'] == 'change_password'){echo "#ff9636;";} ?>">Change Password</a></li>
            <li><a href="<?php echo base_url('education'); ?>" style="color: <?php if($menu_name['name'] == 'education'){echo "#ff9636;";} ?>">Educational Details</a></li>
        </ul>
    </div>
</div>
