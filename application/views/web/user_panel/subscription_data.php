            <div class="row">

                <div class="col-lg-12">

                    <!-- <h1 class="page-header">Subscription Details</h1> -->

                    <h1 class="page-header">&nbsp;</h1>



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



                </div>

                <!-- /.col-lg-12 -->

            </div>





            <!-- /.row -->

            <div class="row">



                <div class="col-md-10">

                    <div class="panel panel-default">

                        <div class="panel-heading"><h2>Subscription Details</h2></div>

                        <div class="panel-body">&nbsp;</div>



                        <!-- subscription details -->

                        <?php if($plan_id!=0 && $payment_status==1) : ?>

                            <div class="panel panel-default" style="margin-left:20px;margin-right:20px">

                                <div class="panel-heading"><b>Subcription Name: </b><?php echo $get_data->plan_name; ?></div>

                            </div>



                            <div class="panel panel-default" style="margin-left:20px;margin-right:20px">
                                <div class="panel-heading"><b>Subcription Date: </b><?php echo $subscription_date; ?></div>
                            </div>



                            <div class="panel panel-default" style="margin-left:20px;margin-right:20px">

                                <div class="panel-heading"><b>Package &amp; billing details: </b><?php echo $get_data->plan_description; ?></div>

                            </div>



                            <div class="panel panel-default" style="margin-left:20px;margin-right:20px">

                                <div class="panel-heading"><b>Total Subscription Days: </b><?php echo $get_data->expire_days; ?> days</div>

                            </div>



                            <div class="panel panel-default" style="margin-left:20px;margin-right:20px">

                                <div class="panel-heading"><b>Subscription Left Days: </b><?php echo ($invert == 1) ? $left_days : 0; ?> days</div>

                            </div>



                            <div class="panel panel-default" style="margin-left:20px;margin-right:20px">

                                <div class="panel-heading" style="overflow:hidden;"><b>To cancel the pack, press the cancel button: </b> <a onclick="return confirm('Are you sure to unsubscribe this package ?');" class="btn btn-danger pull-right" href="<?php echo base_url(); ?>unsubscribe_package">&nbsp;&nbsp;&nbsp;Cancel&nbsp;&nbsp;&nbsp;</a></div>

                            </div>

                            <?php else: ?>

                                <div class="panel panel-default" style="margin-left:20px;margin-right:20px">

                                    <div class="panel-heading"><b>You are not subscribed to any package yet.</b></div>

                                </div>

                            <?php endif; ?>



                            <!-- package data -->

                            <div class="row align-center" style="margin-left:10px;margin-right:10px;display: flex;justify-content: center;flex-wrap: wrap;">



                                <?php foreach($get_record as $val) : ?>

                                    <div class="col-md-4">

                                        <div class="pricing-plan feared">
                                            <div class="price-head">
                                                <h4 class="package-name"><b><?php echo $val->plan_name; ?></b></h4>
                                            </div>

                                            <h4 class="price"> 
                                                <?php echo ($val->plan_value=='Free') ? "" : "<i class='fa fa-gbp'></i>"; ?><?php echo $val->plan_value; ?>
                                                <!-- <span>/monthly</span> -->
                                            </h4>

                                            <ul class="price-feature">
                                                <li>Validity: <?php echo $val->expire_days; ?> days</li>
                                                <li><?php echo $val->plan_description; ?></li>
                                            </ul>

                                            <a href="<?php echo base_url(); ?>buy_subscription/<?php echo $val->id; ?>" class="buy-btn">Buy Now</a>
                                        </div>

                                    </div>

                                <?php endforeach; ?>

                            </div>
                        </div>
                    </div>

                </div>
            <!-- /.row -->