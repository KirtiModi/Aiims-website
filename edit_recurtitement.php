<?php $this->load->view('backend/layout/header', $menu_name); ?>

<!-- CONTENT START -->
<div class="page-content ">
    <!-- INNER PAGE BANNER -->
    <div class="sx-bnr-inr overlay-wraper bg-parallax bg-top-center" data-stellar-background-ratio="0.5" style="background-image:url(<?php echo base_url("assets/"); ?>data/departmentcenters/hr-management-recruitment-employment-and-headhunting-concept-photo.jpg);">
        <div class="overlay-main bg-black opacity-03"></div>
        <div class="container">
            <div class="sx-bnr-inr-entry">
                <div class="banner-title-outer">
                    <div class="banner-title-name">
                        <h2 class="m-tb0">Recruitment</h2>
                    </div>
                </div>
                <div>
                    <ul class="sx-breadcrumb breadcrumb-style-2">
                        <li><a href="javascript:void(0);">Home</a></li>
                        <li>Recruitment</li>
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
                                    <h3 class="title-heading">Edit Recruitment</h3><br>
                                    <form class="page-form" aria-label="Page details and status form" novalidate method="post" action="<?php echo base_url('recurtitement_update'); ?>" enctype="multipart/form-data">
                                        <input type="hidden" name="id" value="<?php echo $recruitment['id']; ?>">
                                        <div class="two-columns">
                                            <!-- Left Column -->
                                            <fieldset class="section-box">
                                                <legend>Page Details</legend>

                                                <label for="txtTitle">Title (Eng)</label>
                                                <input type="text" id="txtTitle" name="title_eng" placeholder="Title" autocomplete="off" value="<?php echo htmlspecialchars($recruitment['title_eng']); ?>" />

                                                <label for="txtPageContentBrg">Page Content (Eng)*</label>
                                                <div class="popup-control">
                                                    <textarea id="txtPageContentBrg" name="content_eng" aria-describedby="popupBrgInfo" spellcheck="false"><?php echo htmlspecialchars($recruitment['content_eng']); ?></textarea>
                                                </div>

                                                <label for="txtTitle2">Title (Hindi)</label>
                                                <input type="text" id="txtTitle2" name="title_hindi" placeholder="Title" autocomplete="off" value="<?php echo htmlspecialchars($recruitment['title_hindi']); ?>" />

                                                <label for="txtPageContentSmall">Page Content (Hindi)*</label>
                                                <div class="popup-control">
                                                    <textarea id="txtPageContentSmall" name="content_hindi" aria-describedby="popupSmallInfo" spellcheck="false"><?php echo htmlspecialchars($recruitment['content_hindi']); ?></textarea>
                                                </div>
                                            </fieldset>

                                            <!-- Right Column -->
                                            <fieldset class="section-box status-panel" aria-label="Page status panel">
                                                <h3>Page Status</h3>
                                                <label class="status-label" for="dtActiveDate">Publish Date *</label>
                                                <input type="date" id="dtActiveDate" name="publish_date" value="<?php echo htmlspecialchars($recruitment['publish_date']); ?>" />

                                                <label class="status-label" for="selPublishStatus">Status</label>
                                                <select id="selPublishStatus" name="status" aria-describedby="publishHelp">
                                                    <option value="Published" <?php if($recruitment['status']=='Published') echo 'selected'; ?>>Published</option>
                                                    <option value="Draft" <?php if($recruitment['status']=='Draft') echo 'selected'; ?>>Draft</option>
                                                    <option value="Pending" <?php if($recruitment['status']=='Pending') echo 'selected'; ?>>Pending</option>
                                                    <option value="Archived" <?php if($recruitment['status']=='Archived') echo 'selected'; ?>>Archived</option>
                                                </select>

                                                <label class="status-label" for="txtApprovedBy">Received From</label>
                                                <input type="text" id="txtApprovedBy" name="approved_by" autocomplete="off" value="<?php echo htmlspecialchars($recruitment['approved_by']); ?>" />

                                                <label class="status-label" for="txtResolved">Send To</label>
                                                <input type="text" id="txtResolved" name="resolved" autocomplete="off" value="<?php echo htmlspecialchars($recruitment['resolved']); ?>" />

                                                <label class="status-label" for="txtCommentHistory">Comment History</label>
                                                <textarea id="txtCommentHistory" name="commentHistory" class="readonly" readonly><?php
if (isset($comment_history) && is_array($comment_history)) {
    foreach ($comment_history as $comment) {
        echo date('d-m-Y H:i', strtotime($comment['date'])) . " - " . $comment['user'] . ": " . $comment['text'] . "\n";
    }
}
?></textarea>

                                                <label class="status-label" for="txtMyComment">My Comment</label>
                                                <textarea id="txtMyComment" name="my_comment" autocomplete="off"><?php echo htmlspecialchars($recruitment['my_comment']); ?></textarea>

                                                <label class="status-label" for="txtMetaKeywords">Meta Keywords *</label>
                                                <input type="text" id="txtMetaKeywords" name="meta_keywords" autocomplete="off" value="<?php echo htmlspecialchars($recruitment['meta_keywords']); ?>" />

                                                <label class="status-label" for="txtMetaDescription">Meta Description *</label>
                                                <textarea id="txtMetaDescription" name="meta_description" autocomplete="off"><?php echo htmlspecialchars($recruitment['meta_description']); ?></textarea>

                                                <div class="upload-group">
                                                    <input type="file" id="fileUpload" name="fileUpload" aria-label="Choose file to upload" />
													<input type="hidden" name="file_url" value="<?php echo isset($recruitment['file_url']) ? htmlspecialchars($recruitment['file_url']) : ''; ?>"/>
                                                    <button type="button" id="btnUpload">Upload File</button>
                                                </div>

                                                <label class="status-label" for="txtFileURL">Get Files URL</label>
                                                <div class="copy-url-group">
                                                    <input type="text" id="txtFileURL" name="fileURL" readonly aria-readonly="true" value="<?php echo base_url(); ?>upload/<?php echo isset($recruitment['file_url']) ? htmlspecialchars($recruitment['file_url']) : ''; ?>" />
                                                    <button type="button" id="btnCopyURL">Copy</button>
                                                    <button type="button" id="btnDeleteURL">Delete</button>
                                                </div>
                                                <button type="submit" class="btn-save" id="btnSave">Save</button>
                                            </fieldset>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Main Content End -->
            </div>
        </div>
    </div>
    <!-- SECTION CONTENT END -->
</div>
<!-- CONTENT END -->

<!-- Styles and Scripts -->
<style>
  /* Reset and base */
  *, *::before, *::after {
    box-sizing: border-box;
  }
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    background: #f7f8fa;
    color: #333;
  }
  /* Form panel */
  form.page-form {
    flex: 1;
    background:white;
    border-radius: 6px;
    padding: 1rem 2rem;
    box-shadow: 0 4px 12px rgb(0 0 0 / 0.08);
  }
  form.page-form h3 {
    border-bottom: 2px solid #9f1a1a;
    padding-bottom: 0.3rem;
    margin-top: 0;
    margin-bottom: 1rem;
    color: #b23434;
  }

  /* Two column grid inside form */
  .two-columns {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem 2rem;
  }

  /* Sections with border and spacing */
  .section-box {
    border: 1px solid #9e1717;
    border-radius: 5px;
    padding: 0.75rem 1rem;
    background: #fdf5f5;
  }
  .section-box legend {
    padding: 0 0.5rem;
    font-weight: 700;
    color: #7a1111;
  }

  /* Form controls: labels and inputs */
  label {
    display: block;
    font-weight: 600;
    margin-bottom: 0.25rem;
    font-size: 0.95rem;
  }
  input[type="text"],
  input[type="date"],
  textarea,
  select {
    width: 100%;
    padding: 0.35rem 0.5rem;
    font-size: 0.9rem;
    border: 1.5px solid #ba8a8a;
    border-radius: 4px;
    transition: border-color 0.3s ease;
  }
  input[type="text"]:focus,
  input[type="date"]:focus,
  textarea:focus,
  select:focus {
    border-color: #d55353;
    outline: none;
    background: #fff7f7;
  }
  textarea {
    resize: vertical;
    min-height: 5rem;
  }

  /* Textarea with styled popup instructions */
  .popup-control {
    margin-bottom: 1rem;
    position: relative;
  }
  .popup-control textarea {
    font-family: monospace;
    white-space: pre-wrap;
    min-height: 5.5rem;
  }
  
  /* Section titles inside form */
  .fieldset-group legend {
    font-weight: 700;
    font-size: 1rem;
    color: #9d2727;
    margin-bottom: 0.5rem;
  }

  /* Inline multi buttons group */
  .btn-group {
    display: flex;
    flex-wrap: wrap;
    gap: 0.4rem;
    margin-top: 0.5rem;
  }
  .btn-group button {
    flex-grow: 1;
    padding: 0.4rem 0.5rem;
    border-radius: 5px;
    border: 1.5px solid #af3f3f;
    background: #f9dede;
    font-weight: 700;
    color: #7a1010;
    cursor: pointer;
    transition: all 0.3s ease;
  }
  .btn-group button:hover {
    background: #d65151;
    color: #fff;
    border-color: #a43333;
  }
  .btn-group button:active {
    background: #a33535;
      color: #8a2222;
    font-weight: 700;
    border-bottom: 2px solid #ab3535;
    padding-bottom: 0.25rem;
  }
  .status-label {
    font-weight: 00;
    font-size: 0.9rem;
    margin-top: 0.6rem;
    margin-bottom: 0.2rem;
  }
  .status-panel select,
  .status-panel input[type="date"],
  .status-panel textarea {
    width: 100%;
    font-size: 0.9rem;
    padding: 0.35rem 0.6rem;
    border-radius: 4px;
    border: 1.5px solid #bf8888;
    background: #fef7f7;
    resize: vertical;
  }
  .status-panel textarea {
    min-height: 3.5rem;
    margin-bottom: 0.8rem;
  }
  .status-panel .readonly {
    background-color: #f5dede;
    color: #5c1f1f;
    cursor: not-allowed;
  }
  /* Status side panel (right) */
  .status-panel {
    flex: 0 0 270px;
    border: 1.8px solid #a74c4c;
    border-radius: 6px;
    background: #fff1f1;
    padding: 1rem 1rem 0.6rem;
    height: fit-content;
    display: flex;
    flex-direction: column;
  }
  .status-panel h3 {
    margin-top: 0;
    color: #8a2222;
    font-weight: 700;
    border-bottom: 2px solid #ab3535;
    padding-bottom: 0.25rem;
  }
  .status-label {
    font-weight: 600;
    font-size: 0.9rem;
    margin-top: 0.6rem;
    margin-bottom: 0.2rem;
  }
  .status-panel select,
  .status-panel input[type="date"],
  .status-panel textarea {
    width: 100%;
    font-size: 0.9rem;
    padding: 0.35rem 0.6rem;
    border-radius: 4px;
    border: 1.5px solid #bf8888;
    background: #fef7f7;
    resize: vertical;
  }
  .status-panel textarea {
    min-height: 3.5rem;
    margin-bottom: 0.8rem;
  }
  .status-panel .readonly {
    background-color: #f5dede;
    color: #5c1f1f;
    cursor: not-allowed;
  }

  /* Upload section inside status panel */
  .upload-group {
    margin-top: auto;
    display: flex;
    gap: 0.5rem;
    align-items: center;
  }
  .upload-group input[type="file"] {
    flex: 1;
    font-size: 0.85rem;
  }
  .upload-group button {
    background-color: #a82525;
    border: none;
    color: white;
    padding: 0.4rem 1rem;
    border-radius: 5px;
    font-weight: 700;
    cursor: pointer;
    transition: background-color 0.25s ease;
  }
  .upload-group button:hover {
    background-color: #c13434;
  }

  /* Copy button */
  .copy-url-group {
    display: flex;
    margin-top: 0.8rem;
    gap: 0.5rem;
  }
  .copy-url-group input[type="text"] {
    flex: 1;
    padding: 0.4rem 0.6rem;
    font-size: 0.9rem;
    border-radius: 5px;
    border: 1.5px solid #ba7b7b;
    background: #fff7f7;
    user-select: all;
  }
  .copy-url-group button {
    padding: 0.4rem 0.8rem;
    background-color: #852323;
    border: none;
    color: white;
    font-weight: 700;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }
  .copy-url-group button:hover {
    background-color: #b83636;
  }

  /* Save button */
  .btn-save {
    margin-top: 1.2rem;
    background-color: #8a1b1b;
    border: none;
    color: white;
    font-weight: 700;
    width: 100%;
    padding: 0.65rem 0;
    border-radius: 6px;
    font-size: 1rem;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }
  .btn-save:hover {
    background-color: #aa3434;
  }

  /* Icon buttons in textarea controls line */
  .inline-controls {
    margin-top: 0.3rem;
    background: #ffffffdd;
    border-radius: 3px;
    padding: 0.15rem 0.3rem;
    display: flex;
    gap: 0.25rem;
  }
  .inline-controls button {
    background: transparent;
    border: none;
    cursor: pointer;
    padding: 0.3rem 0.5rem;
    color: #772020;
    font-size: 1rem;
    font-weight: 700;
    border-radius: 4px;
    transition: background-color 0.15s ease;
    user-select: none;
  }
  .inline-controls button:hover {
    background-color: #b74242dd;
    color: white;
  }
  .inline-controls button[title]:hover::after {
    content: attr(title);
    position: absolute;
    background: #752525cc;
    color: #fff;
    padding: 0.1rem 0.3rem;
    font-size: 0.75rem;
    border-radius: 3px;
    white-space: nowrap;
    margin-top: 1.7rem;
    margin-left: -0.6rem;
    pointer-events: none;
  }
  #hello{
    width:100%;
    height: 100px;
  }

</style>
</style>

<script>

    // File upload and copy/delete URL logic
	const form = document.querySelector('form.page-form');
    const uploadBtn = document.getElementById('btnUpload');
    const copyBtn = document.getElementById('btnCopyURL');
    const deleteBtn = document.getElementById('btnDeleteURL');
    const fileURLInput = document.getElementById('txtFileURL');
    const fileInput = document.getElementById('fileUpload');

    uploadBtn.addEventListener('click', (e) => {
        e.preventDefault();
        if (fileInput.files.length === 0) {
            alert('Please choose a file to upload.');
            fileInput.focus();
            return;
        }
        // Simulate upload - generate a dummy URL from the uploaded file name
        const dummyURL = '<?php echo base_url(); ?>' + 'upload/' + encodeURIComponent(fileInput.files[0].name);
        fileURLInput.value = dummyURL;
        alert('File uploaded: ' + dummyURL);
    });

    copyBtn.addEventListener('click', (e) => {
        e.preventDefault();
        if (!fileURLInput.value) {
            alert('No URL to copy.');
            return;
        }
        fileURLInput.select();
        fileURLInput.setSelectionRange(0, 99999);
        navigator.clipboard.writeText(fileURLInput.value).then(() => {
            alert('URL copied to clipboard.');
        }).catch(() => {
            alert('Failed to copy URL.');
        });
    });

    deleteBtn.addEventListener('click', (e) => {
        e.preventDefault();
        fileURLInput.value = '';
    });
</script>

<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    if (document.getElementById('txtPageContentBrg')) {
        CKEDITOR.replace('txtPageContentBrg');
    }
    if (document.getElementById('txtPageContentSmall')) {
        CKEDITOR.replace('txtPageContentSmall');
    }
});
</script>
<?php $this->load->view('backend/layout/footer', $menu_name); ?>
