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

                        <div class="panel-heading"><h2>Package Details</h2></div>

                        <div class="panel-body">&nbsp;</div>



                            <!-- package data -->

                            <div class="row" style="margin-left:10px;margin-right:10px">



                                    <div class="col-md-3"></div>

                                    <div class="col-md-6">

                                        <form action="" method="POST">

                                            <input type="hidden" name="pack_id" value="<?php echo $pack_id; ?>">

                                            <!-- <div class="signal" style="border:1px solid #ddd;overflow:hidden;border-radius:5px;margin-bottom:20px;padding:10px"> -->

                                                <div class="pricing-plan feared">
                                                    <div class="price-head">
                                                        <h4 class="package-name"><?php echo $get_data->plan_name; ?></h4>
                                                    </div>

                                                    <h4 class="price"> 
                                                        <?php echo ($get_data->plan_value=='Free') ? "" : "$"; ?><?php echo $get_data->plan_value; ?>
                                                        <span>/monthly</span>
                                                    </h4>

                                                    <ul class="price-feature">
                                                        <li>Validity: <?php echo $get_data->expire_days; ?> days</li>
                                                        <li><?php echo $get_data->plan_description; ?></li>
                                                    </ul>

                                                    <?php if($pack_type != "Free") : ?>

                                                        <div class="pay-type">

                                                            <h4>Choose Your Payment Method</h4> 
                                                            <label>
                                                                <input type="radio" name="payment_type" value="paypal" required> 
                                                                Paypal
                                                            </label>
                                                            
                                                            <label>
                                                                <input type="radio" name="payment_type" value="stripe" required>
                                                                Stripe
                                                            </label>
                                                             
                                                        </div>

                                                    <?php endif; ?>

                                                    <input class="buy-btn" type="submit" name="submit" value="Submit">
                                                </div>


                                     

                                        </form>

                                    </div>

                                    <div class="col-md-3"></div>



                            </div>



                    </div>

                </div>



            </div>

            <!-- /.row -->