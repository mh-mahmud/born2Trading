<!DOCTYPE html>
<html class="no-js">
    <?php
    header('Content-Type: text/html; charset=utf-8');
    header("Cache-Control: no cache");
    session_cache_limiter("private_no_expire");

    if (!$this->session->userdata('ad_id_sess')) {
        redirect('home');
    }
    ?>
    <head>
        <meta charset='UTF-8'>

        <title>BORN2TRADING</title>
        <link rel="icon" href="<?php echo base_url(); ?>resources/images/ico/favicon.png">

        <style>
            .no-js #loader { display: none;  }
            .js #loader { display: block; position: absolute; left: 100px; top: 0; }
            .se-pre-con {
                position: fixed;
                left: 0px;
                top: 0px;
                width: 100%;
                height: 100%;
                z-index: 9999;
                background: url(<?php echo base_url() ?>resources/loader/loader-128x/Preloader_2.gif) center no-repeat #fff;
            }
        </style>

        <!--Reference URL
        http://smallenvelop.com/display-loading-icon-page-loads-completely/        
        -->

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.0/jquery.min.js"></script>
        <script src="http://cdnjs.cloudflare.com/ajax/libs/modernizr/2.8.2/modernizr.js"></script>

        <script type="text/javascript">
            $(function () {

<?php
if ($this->session->userdata('ad_id_sess')) {
    ?>
                    setTimeout(function () {
                        $('#paypal-submit').trigger('click');
                    }, 20);
<?php } else { ?>
                    window.location = '<?php echo base_url(); ?>advertisement';
<?php } ?>
            });

        </script>

        <script>
            //paste this code under head tag or in a seperate js file.
            // Wait for window load
            $(window).load(function () {
                // Animate loader off screen
                $(".se-pre-con").fadeOut(8000);
            });
        </script>
    </head>

    <body>

        <div class="se-pre-con">
            <div style="display:none">

                <?php
                if ($this->session->userdata('ad_id_sess')) {
                    $this->session->unset_userdata('ad_id_sess');
                    ?>
                    <!-- <form name="frm" action="https://www.sandbox.paypal.com/cgi-bin/webscr" method="post"> -->
                    <form name="frm" action="https://www.paypal.com/cgi-bin/webscr" method="post">
                        <div style="">
                            <input type="hidden" name="cmd" value="_xclick-subscriptions" />
                            <input type="hidden" name="business" value="tomekbeny@yahoo.co.uk" />
                            <input type="hidden" name="amount" value="<?php echo $price; ?>" />
                            <input type="hidden" name="no_shipping" value="1" />
                            <input type="hidden" name="currency_code" value="GBP" />
                            <input type="hidden" name="lc" value="GBP" />
                            <input type="hidden" name="item_name" value="Ad payment" />
                            <input type="hidden" name="bn" value="PP-BuyNowBF" />                       
                            <input type="hidden" name="return" value="https://born2trading.com/welcome/subscription_payment_notification/<?php echo $ad_id_sess; ?>/<?php echo $plan_id; ?>/<?php echo $plan_amount; ?>/<?php echo $expire_date; ?>" />
                            <input type="hidden" name="rm" value="2" />

                            <input type="hidden" name="a3" value="<?php echo $price; ?>">
                            <!-- <input type="hidden" name="t3" value="Y"> -->
                            <?php if($expire_days==7) : ?>
                                <input type="hidden" name="p3" value="1"> 
                                <input type="hidden" name="t3" value="W">
                            <?php elseif($expire_days==30) : ?>
                                <input type="hidden" name="p3" value="1"> 
                                <input type="hidden" name="t3" value="M">
                            <?php elseif($expire_days==90) : ?>
                                <input type="hidden" name="p3" value="3">
                                <input type="hidden" name="t3" value="M">
                            <?php elseif($expire_days==180) : ?>
                                <input type="hidden" name="p3" value="6"> 
                                <input type="hidden" name="t3" value="M">
                            <?php elseif($expire_days==365) : ?>
                                <input type="hidden" name="p3" value="12"> 
                                <input type="hidden" name="t3" value="M">
                            <?php endif; ?>

                            <input type="hidden" name="src" value="1">
                            <input type="hidden" name="sra" value="1">

                            <input type="submit"  border="0" name="submit" value="Paypal Payment" alt="Make payments with PayPal - it's fast, free and secure!" class="additional_height button" title="Make payments with PayPal - it's fast, free and secure!" />
                            <input id="paypal-submit"  class="" type="image" name="submit"
                                   src="https://www.paypalobjects.com/en_US/i/btn/btn_buynow_LG.gif"
                                   alt="PayPal - The safer, easier way to pay online">         

                        </div>
                    </form>
                <?php
                } else {
                    redirect('subscription_data');
                    ?>
<?php } ?>
            </div>
        </div>  

    </body>
</html>