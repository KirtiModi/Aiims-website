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
                        <h2 class="m-tb0">Recruitment List</h2>
                    </div>
                </div>
                <div>
                    <ul class="sx-breadcrumb breadcrumb-style-2">
                        <li><a href="javascript:void(0);">Home</a></li>
                        <li>Recruitment List</li>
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
                                <li><a href="<?php echo base_url('recurtitement1'); ?>" style="color: <?php if($menu_name['name'] == 'recurtitement1'){echo "#ff9636;";} ?>">Recruitment</a></li>
                                <li><a href="<?php echo base_url('recruitment_list'); ?>" style="color: <?php if($menu_name['name'] == 'recruitment_list'){echo "#ff9636;";} ?>">Recruitment Lists</a></li>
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
                                    <h3 class="title-heading">Recruitment List</h3><br>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped" style="background:#fff;">
                                            <thead style="background:#fdf5f5;">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Title (Eng)</th>
                                                    <th>Title (Hindi)</th>
                                                    <th>Publish Date</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if(!empty($recruitments)): $i=1; foreach($recruitments as $rec): ?>
                                                <tr>
                                                    <td><?php echo $i++; ?></td>
                                                    <td><?php echo htmlspecialchars($rec['title_eng']); ?></td>
                                                    <td><?php echo htmlspecialchars($rec['title_hindi']); ?></td>
                                                    <td><?php echo htmlspecialchars($rec['publish_date']); ?></td>
                                                    <td><?php echo htmlspecialchars($rec['status']); ?></td>
                                                    <td>
                                                        <a href="<?php echo base_url('recurtitement_edit/'.$rec['id']); ?>" class="btn btn-sm btn-warning">View/Edit</a>
                                                        <a href="<?php echo base_url('recurtitement_delete/'.$rec['id']); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this entry?');">Delete</a>
                                                    </td>
                                                </tr>
                                                <?php endforeach; else: ?>
                                                <tr>
                                                    <td colspan="6" class="text-center">No recruitment entries found.</td>
                                                </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <a href="<?php echo base_url('recurtitement1'); ?>" class="btn btn-success">Add New Recruitment</a>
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
