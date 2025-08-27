<?php $this->load->view('front/layout/header'); ?>

<!-- CONTENT START -->
<div class="page-content">
    <!-- INNER PAGE BANNER -->
    <div class="sx-bnr-inr overlay-wraper bg-parallax bg-top-center" data-stellar-background-ratio="0.5" style="background-image:url(<?php echo base_url("assets/"); ?>data/about-us/know-your-executive-director-banner.jpg);">
        <div class="overlay-main bg-black opacity-03"></div>
        <div class="container">
            <div class="sx-bnr-inr-entry">
                <div class="banner-title-outer">
                    <div class="banner-title-name">
                        <h2 class="m-tb0">Know your Executive Director</h2>
                    </div>
                </div>
                <!-- BREADCRUMB ROW -->
                <div>
                    <ul class="sx-breadcrumb breadcrumb-style-2">
                        <li><a href="javascript:void(0);">Home</a></li>
                        <li>Know your Executive Director</li>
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
                    <?php $this->load->view('front/layout/about-us-layout'); ?>
                </div>
                <!-- SIDE BAR END -->

                <div class="col-lg-9 col-md-12 col-sm-12">
                    <div class="row">
                        <div class="col-lg-5 col-md-6 col-sm-6">
                            <div class="img-abt1">
                                <img src="<?php echo base_url("assets/"); ?>data/home/main-img.jpg" class="468">
                                <div class="img-abt2">
                                    <img src="<?php echo base_url("assets/"); ?>data/home/Executive Director.jpg" class="">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-7 col-md-6 col-sm-6 top-sec-mob">
                            <div>
                                <div class="section-title text-start">
                                    <span class="sub-title">Our Executive Director</span>
                                    <h2 class="title-heading">Know your Executive Director</h2>
                                </div>
                                <p>
                                    <strong>Dr. (Prof.) Prashant P. Joshi</strong>, 
                                    <em>MD (Medicine), MSc (Clinical Epidemiology, UNC Australia)</em>, 
                                    is a medical teacher par excellence, outstanding researcher, astute physician, and an able administrator with 
                                    <strong>40 years of teaching experience</strong>. 
                                </p>
                                <p>
                                    He was <strong>Professor and Head of Department of General Medicine</strong> at 
                                    <em>AIIMS, Nagpur</em> (2019-2023), <em>Indira Gandhi Govt Medical College, Nagpur</em> (2008-2019), and 
                                    <em>Officer on Special Duty to Executive Director, AIIMS Nagpur</em> (2023). 
                                </p>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="para-abt para-abt-mt">
                                <!-- Content Section 1 -->
                                <div class="flex-container-abt">
                                    <img src="<?php echo base_url("assets/"); ?>data/about-us/next.png" alt="Next Icon" class="flex-image-abt">
                                    <div class="flex-content">
                                        <p>
                                            He has over <strong>200 research publications</strong> in prestigious, high-impact factor journals like 
                                            <em>JAMA, Lancet, NEJM, BMJ</em>, etc. He has been the 
                                            <strong>principal investigator/steering committee member/regional coordinator</strong> in numerous large, 
                                            multi-centre, WHO-ICMR, and CSIR-funded research projects and clinical trials. He is among the few researchers from the country to have featured in the 
                                            <strong>top 2% Most Influential Scientists</strong> in the 
                                            <em>2023 Stanford University List</em>.
                                        </p>
                                    </div>
                                </div>

                                <!-- Content Section 2 -->
                                <div class="flex-container-abt">
                                    <img src="<?php echo base_url("assets/"); ?>data/about-us/next.png" alt="Next Icon" class="flex-image-abt">
                                    <div class="flex-content">
                                        <p>
                                            <strong>Dr. Joshi</strong> is a recipient of the prestigious <strong>Rockefeller Foundation Fellowship</strong> for training at the <em>University of Newcastle, Australia</em> under the <strong>GOI-USAID program</strong>. He is the <strong>Past President</strong> of the <em>Academy of Medical Sciences, Nagpur</em> (2006-2007) and the <em>Diabetic Association of India, Nagpur</em> (2017-18). He is the <strong>founding member</strong> of the <em>Indian Clinical Epidemiology Network (IndiaCLEN)</em>; former <strong>Chairman Research Committee</strong> of IndiaCLEN and <strong>Director</strong> of the <em>Clinical Epidemiology Unit, Govt Medical College, Nagpur</em> (2001-2003). He was the temporary advisor to <strong>WHO</strong> on Trypanosomiasis and Non-Communicable Diseases and was a Consultant to the <strong>Govt. of India (GOI)</strong> on <em>Integrated Disease Surveillance Programme</em>. He has worked extensively during the <strong>COVID pandemic</strong> as a <strong>Task Force member</strong> and as a <strong>Nodal Clinical expert</strong>, and was awarded the <strong>COVID Warrior award</strong> at the hands of the <strong>Governor of Maharashtra, Hon. B S Koshyari</strong> in 2021 and by <strong>IMA</strong>. With his <strong>strategic vision</strong>, a wealth of experience, and steadfast commitment to <strong>innovation</strong>, Dr. Prashant P. Joshi is poised to lead the institute towards excellence in clinical care, medical education, research, and administration - the foundational pillars of medical governance.
                                        </p>
                                    </div>
                                </div>

                                <!-- Content Section 3 -->
                                <div class="flex-container-abt">
                                    <img src="<?php echo base_url("assets/"); ?>data/about-us/next.png" alt="Next Icon" class="flex-image-abt">
                                    <div class="flex-content">
                                        <p>
                                            <strong>Dr. Joshi's dream</strong> is to transform <strong>AIIMS Nagpur</strong> into a premier medical institution known for <strong>accessible and affordable tertiary-level patient care</strong>, pioneering research on <em>regional and national health challenges</em>, and delivering <strong>quality medical education</strong> that fosters future leaders in medicine.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION CONTENT END -->
</div>
<!-- CONTENT END -->

<?php $this->load->view('front/layout/footer'); ?>
