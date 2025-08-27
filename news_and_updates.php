<?php $this->load->view('backend/layout/header',$menu_name); ?>

<!-- CONTENT START -->
<div class="page-content ">
    <!-- INNER PAGE BANNER -->
    <div class="sx-bnr-inr overlay-wraper bg-parallax bg-top-center" data-stellar-background-ratio="0.5" style="background-image:url(<?php echo base_url("assets/"); ?>data/departmentcenters/hr-management-recruitment-employment-and-headhunting-concept-photo.jpg);">
        <div class="overlay-main bg-black opacity-03"></div>
        <div class="container">
            <div class="sx-bnr-inr-entry">
                <div class="banner-title-outer">
                    <div class="banner-title-name">
                        <h2 class="m-tb0">News & Update List</h2>
                    </div>
                </div>
                <div>
                    <ul class="sx-breadcrumb breadcrumb-style-2">
                        <li><a href="<?php echo base_url(); ?>admin-dashboard">Home</a></li>
                        <li>News & Update List</li>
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
                    <?php $this->load->view('backend/inventory_sidebar', $menu_name); ?>
                </div>
                <!-- Sidebar End -->

                <!-- Main Content -->
                <div class="col-lg-9 col-md-12 col-sm-12">
                    <div class="abt-section-r-clmn">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="section-title text-start">
                                    <span class="sub-title"></span>
                                    <h3 class="title-heading">News & Update List</h3><br>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped" style="background:#fff;">
                                            <thead style="background:#fdf5f5;">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Title</th>
													<th>Description</th>
													<th>Image</th>
													<th>Created Date</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
												<?php
												function get_words_range($text, $start = 30, $length = 20) {
													$words = explode(' ', strip_tags($text)); // remove HTML tags and split words
													$slice = array_slice($words, $start, $length); // get words 31 to 50
													return implode(' ', $slice);
												}
												?>

                                                <?php if(!empty($news_and_updates)): $i=1; foreach($news_and_updates as $newsupdate): ?>
                                                <tr>
                                                    <td><?php echo $i++; ?></td>
                                                    <td><?php echo htmlspecialchars($newsupdate['title']); ?></td>
													<td><?php echo get_words_range($newsupdate['description'], 30, 20); ?></td>
													<td><img src="<?php echo base_url().'upload/'.$newsupdate['news_image']; ?>" /></td>
													<td><?php echo htmlspecialchars($newsupdate['start_date']).'  '.htmlspecialchars($newsupdate['end_date']); ?></td>
                                                    <td><?php if($newsupdate['news_status']=="0"){ echo "<span style='color: green'>Active</span>"; }else{ echo "<span style='color: red;'>Inactive</span>"; } ?></td>
                                                    <td>
                                                        <a href="<?php echo base_url('edit_news_and_updates/'.$newsupdate['id']); ?>" class="btn btn-sm btn-warning">View/Edit</a>
                                                        <a href="<?php echo base_url('delete_news_and_updates/'.$newsupdate['id']); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this entry?');">Delete</a>
                                                    </td>
                                                </tr>
                                                <?php endforeach; else: ?>
                                                <tr>
                                                    <td colspan="7" class="text-center">No News Update entries found.</td>
                                                </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <a href="<?php echo base_url('add_news_and_updates'); ?>" class="btn btn-success">Add New News Update</a>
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
/* Use the same style as your form page for consistency */
.table th, .table td {
    vertical-align: middle !important;
}
.btn {
    padding: 0.3rem 0.8rem;
    border-radius: 4px;
    font-size: 0.95rem;
    margin-right: 0.2rem;
}
.btn-info { background: #1976d2; color: #fff; border: none; }
.btn-warning { background: #ff9800; color: #fff; border: none; }
.btn-danger { background: #d32f2f; color: #fff; border: none; }
.btn-success { background: #388e3c; color: #fff; border: none; margin-top: 1rem; }
.btn:hover { opacity: 0.85; }
</style>

<?php $this->load->view('backend/layout/footer',$menu_name); ?>
