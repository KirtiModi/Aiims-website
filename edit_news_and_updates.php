<?php $this->load->view('backend/layout/header', $menu_name); ?>

<div class="page-content">
	<!-- INNER PAGE BANNER -->
    <div class="sx-bnr-inr overlay-wraper bg-parallax bg-top-center" data-stellar-background-ratio="0.5" style="background-image:url(<?php echo base_url("assets/"); ?>images/gallery/research.png);">


    <div class="overlay-main bg-black opacity-03"></div>
        <div class="container">
            <div class="sx-bnr-inr-entry">
                <div class="banner-title-outer">
                    <div class="banner-title-name">
                        <h2 class="m-tb0">Edit News & Updates</h2>
                    </div>
                </div>
                <!-- BREADCRUMB ROW -->

                <div>
                    <ul class="sx-breadcrumb breadcrumb-style-2">
                        <li><a href="<?php echo base_url(); ?>admin-dashboard">Home</a></li>
                        <li>Edit News & Updates</li>
                    </ul>
                </div>
                
                <!-- BREADCRUMB ROW END -->
            </div>
        </div>
    </div>
    <!-- INNER PAGE BANNER END -->
    <div class="ptb-60">
        <div class="container">
            <div class="row">
                <!-- SIDE BAR START -->
                <div class="col-lg-3 col-md-12 col-sm-12 sticky_column">
                    <?php $this->load->view('backend/inventory_sidebar', $menu_name); ?>
                </div>
                <!-- SIDE BAR END -->

                <!-- MAIN CONTENT START -->
                <div class="col-lg-9 col-md-12 col-sm-12">
                    <div class="abt-section-r-clmn">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="section-title text-start">
                                    <span class="sub-title">Inventroy</span>
                                    <h3 class="title-heading">Edit News & Updates</h3>
                                </div>
                                <div class="card-panel">
                                    <form class="page-form" method="post" action="<?php echo base_url('update_news_and_updates'); ?>" enctype="multipart/form-data">
										
                                        <div class="form-group">
                                        	<label for="title">Title *</label>
											<input type="hidden" name="news_id" value="<?php echo $news['id']; ?>">
											<input type="text" id="title" name="title" value="<?php echo $news['title']; ?>" required>
                                        </div>
										<div class="form-group">
                                        	<label for="description">Description *</label>
											<textarea id="description" name="description" value="" required><?php echo $news['description']; ?></textarea>
                                        </div>
										<div class="form-group">
                                        	<label for="start_date">Start Date *</label>
											<input type="date" id="start_date" name="start_date" value="<?php echo $news['start_date']; ?>" >
                                        </div>
										<div class="form-group">
                                        	<label for="end_date">End Date *</label>
											<input type="date" id="end_date" name="end_date" value="<?php echo $news['end_date']; ?>" >
                                        </div>
										<div class="form-group">
											<label for="news_image">News Image *</label>
											<input type="file" id="news_image" name="news_image" accept="image/*" required>
											<?php if(!empty($news['news_image'])): ?>
												<img src="<?php echo base_url().'upload/'.$news['news_image']; ?>" alt="News Image" style="max-width: 200px; max-height: 200px; margin-top: 10px;">
											<?php endif; ?>
										</div>
                                        <div class="buttons">
                                            <button type="submit" class="btn-save">Edit</button>
                                            
                                        </div>
                                    </form>
                                </div>
                                <?php if($this->session->flashdata('success')): ?>
                                    <div class="alert alert-success mt-3"><?php echo $this->session->flashdata('success'); ?></div>
                                <?php endif; ?>
                                <?php if($this->session->flashdata('error')): ?>
                                    <div class="alert alert-danger mt-3"><?php echo $this->session->flashdata('error'); ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- MAIN CONTENT END -->
            </div>
        </div>
    </div>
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
    color: #333;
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
    color: #333;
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
select {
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
    background: #1976d2;
    color: #fff;
}
.btn-save:hover {
    background: #115293;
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
<!-- Add CKEditor CDN just before </body> or at the end of the file -->
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('description');
</script>
<?php $this->load->view('backend/layout/footer', $menu_name); ?>
