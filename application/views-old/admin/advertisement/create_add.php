<link href="<?php echo base_url('assets/admin/blog-post.css'); ?>" rel="stylesheet">
<div class="row">

                <?php if($this->session->flashdata('msg')){ ?>
                            <div class="col-md-12 alert-success" style="padding: 15px;">
                        <?php echo $this->session->flashdata('msg'); ?>
                    </div><br />
                <?php } ?>

                <?php if($this->session->flashdata('error')){ ?>
                            <div class="col-md-12 alert-warning" style="padding: 15px;">
                        <?php echo $this->session->flashdata('error'); ?>
                    </div><br />
                <?php } ?>

                <!-- Post Content -->
                <div class="advert-p">
                    <h5 class="mt-head">ADVERTIZEMENT</h5>
        			
                    <!-- <h5 class="mt-ha">HOW WE ADVERTIZE</h5> -->
                </div>

                <form id="contact-form" action="" method="POST" role="form" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-12">

                            <div class="row">
                                <div class="col-sm-12 sect-label">
                                    <p>Select Ad type (text / banner ad)</p>
                                </div>
                            </div> 

                            <div class="form-group row">
                                <div class="col-sm-6">
                                    Banner Ad &nbsp;&nbsp;&nbsp;<input type="radio" name="add_type" id="bannerad" value="bannerad"> 
                                </div>
                                <div class="col-sm-6">
                                    Text Only Ad &nbsp;&nbsp;&nbsp;<input type="radio" name="add_type" id="textonly" value="textonly">
                                </div>
                            </div>

                            <div class="form-group row adtypechoicet">
                                <div class="col-sm-4">
                                    <label class="lbfloat">Description (Ad Statement):</label>
                                </div>
                                <div class="col-sm-8">
                                    <div class="field-group">
                                        <input placeholder="Name of Advertiser" name="name_of_advertiser" class="form-control" type="text">
                                        <input placeholder="Project or Company Name" name="advertiser_company" class="form-control" type="text">
                                        <input placeholder="Ads Description" name="add_description" class="form-control" type="text">
                                        <input placeholder="URL (Website)" name="add_website" class="form-control" type="text">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row adtypechoicei">
                                <div class="col-sm-4">
                                    <label class="lbfloat">Upload Ad Image (728 x 90 )</label>
                                </div>
                                <div class="col-sm-8">
                                    <input type="file" name="upload_file" id="adimage" tabindex="2" class="form-control" placeholder="Upload Ad Image">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-12 sect-label">
                                    <p>Select Ad Space</p>
                                </div>
                            </div> 

                            <div class="form-group row">
                                <div class="col-sm-12">
                                    <input type="checkbox" class="add_space" name="add_space[]" value="home_page"> Home Page<br>
                                    <input type="checkbox" class="add_space" name="add_space[]" value="most_active_questions"> Most Active Questions Page<br>
                                    <input type="checkbox" class="add_space" name="add_space[]" value="unanswered_questions"> Unanswered Questions Page
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-12 sect-label">
                                    <p>Select Category(ies)</p>
                                </div>
                            </div> 

                            <div class="form-group row">

                                <div class="col-sm-12">
                                    <div class="row">
                                    <?php foreach($category as $cat) : ?>
                                        <div class="col-sm-3"><input type="checkbox" class="cats" name="selectcat[]" value="<?php echo $cat->id; ?>"> <?php echo $cat->category_name; ?></div>
                                    <?php endforeach; ?>
                                    </div>

                                </div>
                            </div>


                            <div class="row">
                                <div class="col-sm-12 sect-label">
                                    <p>Select Ads Duration</p>
                                </div>
                            </div> 

                            <div class="form-group row">

                                <div class="col-sm-12">
                                    <div class="row">

                                        <div class="col-sm-3"><input type="radio" class="select_duration" name="addurarion" value="15 days"> 15 days</div>

                                        <div class="col-sm-3"><input type="radio" class="select_duration" name="addurarion" value="30 days"> 30 days</div>

                                        <div class="col-sm-3"><input type="radio" class="select_duration" name="addurarion" value="60 days"> 60 days</div>

                                        <div class="col-sm-3"><input type="radio" class="select_duration" name="addurarion" value="90 days"> 90 days</div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="row">
                                    <div class="col-sm-4">
                                        <input type="submit" name="submit" id="advert-submit" tabindex="4" class="form-control btn btn-register btn-s" value="SEND">
                                    </div>
                                    <!-- <div class="col-sm-4" style="border:1px solid #ddd;vertical-align:middle">
                                        <div id="total_price" style="/*border:1px solid red;*/text-align:center;margin:10px 0">
                                            $0
                                        </div>
                                    </div> -->
                                    <!-- <div class="col-sm-4">
                                        <input type="reset" name="advert-reset" id="advert-reset" tabindex="4" class="form-control btn btn-register btn-r mar-lst-t" value="RESET">
                                    </div> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

</div>