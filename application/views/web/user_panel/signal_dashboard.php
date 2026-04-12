            <div class="row">

                <div class="col-lg-12">

                    <h1 class="page-header">Signal Dashboard</h1>

                </div>

                <!-- /.col-lg-12 -->

            </div>

            <!-- /.row -->

            <div class="row">

                <?php $i=1; foreach($get_record as $gv) : ?>

                    <div class="col-lg-10">

                        <div class="signal">
                            <?php if($gv->signal_color=='BUY') : ?>
                                <h5 class="pull-left">Buy</h5>
                            <?php else: ?>
                                <h5 class="pull-left" style="background-color:red;">Sell</h5>
                            <?php endif; ?>

                            <h3 class="pull-left currency"><?php echo $gv->currency_name ?></h3>

                             <!-- <h3 class="text-center signal-value"><span><?php //echo ($is_subscribed==true) ? $gv->signal_value : ""; ?></span></h3> -->

                             <h3 class="text-center signal-value"><span><?php echo ($is_subscribed==true) ? "Entry: ".$gv->entry_price . " TP: " . $gv->take_profit . " SL: " . $gv->stop_loss : '<a href="'.$user_link.'">Premium User</a>' ?></span></h3>

                            <h3 class="pull-right signals-pop">

                                <a href="<?php echo base_url() ?>uploads/signals/<?php echo $gv->upload_file; ?>" data-lightbox="image-<?php echo $i; ?>" style="color:inherit;"><i class="fa fa-line-chart"></i></a>
                                <?php echo $gv->status; ?>
                            </h3>

                                            

                        </div>


                    </div>

                <?php $i++; endforeach; ?>
            </div>    <!-- /.row -->

            <div class="pagi">
               <?php echo $pager; ?> 
            </div>

            <!-- <ul class="signal-paginetion text-center">
                <li class="prev"><a href="#"><i class="fa fa-angle-left"></i></a></li>
                <li><a class="active" href="#">1</a></li>
                <li><a href="#">2</a></li>
                <li><a href="#">3</a></li>
                <li><a href="#">....</a></li>
                <li><a href="#">10</a></li>
                <li class="next"><a href="#"><i class="fa fa-angle-right"></i></a></li>
            </ul> -->

            <div style="margin-top:10px">&nbsp;</div>





            <!-- /.row -->