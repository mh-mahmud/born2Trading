            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Dashboard</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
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

            </div>
            <!-- /.row -->
            <div class="row">

                <?php
                $i=1;
                foreach($signal_data as $gv) :
                    $user_link = base_url() . 'subscription_data';
                ?>

                    <div class="col-lg-10">

                        <div class="signal">
                            <?php if($gv->signal_color=='BUY') : ?>
                                <h5 class="pull-left">Buy</h5>
                            <?php elseif($gv->signal_color=='SELL'): ?>
                                <h5 class="pull-left" style="background-color:red;">Sell</h5>
                            <?php endif; ?>

                            <h3 class="pull-left currency"><?php echo $gv->currency_name ?></h3>

                             <h3 class="text-center signal-value"><span><?php echo ($is_subscribed==true) ? "Entry: ".$gv->entry_price . " TP: " . $gv->take_profit . " SL: " . $gv->stop_loss : '<a href="'.$user_link.'">Premium User</a>' ?></span></h3>

                            <h3 class="pull-right signals-pop">

                                <a href="<?php if($is_subscribed==true) : ?> <?php echo base_url() ?>uploads/signals/<?php echo $gv->upload_file; endif; ?>" <?php if($is_subscribed==true) : ?> data-lightbox="image-<?php echo $i; endif; ?>" style="color:inherit;" class="example-image-link"><i class="fa fa-line-chart"></i></a>
                                <?php echo $gv->status; ?>
                            </h3>                                              

                        </div>


                    </div>

                <?php $i++; endforeach; ?>

            </div>
            <!-- /.row -->