<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.0/jquery.min.js"></script>
<script src="http://cdnjs.cloudflare.com/ajax/libs/modernizr/2.8.2/modernizr.js"></script>
<script type="text/javascript">
    $(function () {


            setTimeout(function () {
                $('.stripe-button-el').trigger('click');
            }, 20);
            $('.stripe-button-el').hide();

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


<form action="<?php echo base_url() ?>create/payment_data" method="POST">
<input type="hidden" name="amount" value="<?php echo $price; ?>">
<input type="hidden" name="description" value="<?php echo $plan_description; ?>">
<input type="hidden" name="id" value="<?php echo $ad_id_sess; ?>">

<input type="hidden" name="plan_id" value="<?php echo $plan_id; ?>">
<input type="hidden" name="plan_amount" value="<?php echo $plan_amount; ?>">
<input type="hidden" name="expire_date" value="<?php echo $expire_date; ?>">

  <script
    src="https://checkout.stripe.com/v2/checkout.js" class="stripe-button"
    data-key="pk_live_UZG9OcMAlNecK03cLfasNLF6"
    data-amount="<?php echo $price*100; ?>"
    data-currency="gbp"
    data-name="Born2Trading"
    data-description="<?php echo $plan_description; ?>"
    data-image="<?php echo base_url(); ?>assets/web/images/icon.png">
  </script>
</form>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<script>
	// $(function() { $("form").submit(); });
</script>