<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="<?php echo base_url(); ?>assets/web/images/favicon.png">

    <title>::B2T::</title>
    <!-- Bootstrap core CSS -->
    <link href="<?php echo base_url() ?>assets/web/css/bootstrap.min.css" rel="stylesheet">
    <!-- IE10 viewport hack for Surface/desktop Windows 8 bug -->
    <link href="<?php echo base_url() ?>assets/web/css/ie10-viewport-bug-workaround.css" rel="stylesheet">
    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <!-- Custom styles for this template -->
	
    <link href="<?php echo base_url() ?>assets/web/css/style.css" rel="stylesheet">
	<link href="<?php echo base_url() ?>assets/web/css/bootstrap-dropdownhover.min.css" rel="stylesheet">
	<!-- Custom fancybox for this template -->	
	<link href="<?php echo base_url() ?>assets/web/css/fonts/fonts.css" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  </head>

<body>
<div class="fullWidthmainbg">



		<section id="pricing">
			<div class="container">
				<h2 class="title text-center">Choose Your Account Size</h2>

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


				<!-- <div class="row"> -->
                <form action="" method="POST">
                <input type="hidden" id="plan_id" name="plan_id">
				<div>
				<div class="col-lg-2 col-md-3">&nbsp;</div>
					<?php foreach($plans as $plan) : ?>
					<div class="col-lg-4 col-md-6">
						<!-- <form action="" method="POST"> -->
							<!-- <input type="hidden" name="plan_id" value="<?php //echo $plan->id; ?>"> -->
							<div class="pricing-table">
								<div class="price-header">
									<h3 class="price-title"><?php echo $plan->plan_name; ?></h3>
									<span>Individual</span>								
								</div><!-- /.price-header -->

								<div class="price-period">
									<h2 class="price"><?php echo $plan->plan_value; ?></h2>
									<span class="period"><?php echo $plan->plan_description; ?></span>
								</div><!-- /.price-period -->



								<!-- <input class="buy-btn" type="submit" name="submit" value="Purchase"> -->
								<a href="#" data-id="<?php echo $plan->id; ?>" class="btn btn-success purchase-btn" style="padding-left:10px;padding-right:10px">Select</a>
							</div><!-- /.pricing-table -->



						<!-- </form> -->
					</div><!-- /.col-lg-4 col-md-6 -->


				<?php endforeach; ?>



				<div class="col-lg-2 col-md-3">&nbsp;</div>
				</div>



			</div><!-- /.container -->

			<div class="payment-option container">
				<div class="mainWidthform">
					<h3>Select payment option:</h3>
					<label class="sameRadio">Paypal <input required type="radio" name="payment_type" value="paypal"> <span class="checkmark"></span></label>
					<label class="sameRadio">Credit Card <input required type="radio" name="payment_type" value="stripe"> <span class="checkmark"></span></label>
					<!--<p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input required type="radio" name="payment_type" value="paypal"> Paypal &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input required type="radio" name="payment_type" value="stripe"> Credit Card</p><br>-->
					<p class="topPadding">
						<input class="buy-btn btn-success" type="submit" name="submit" value="Submit">
					</p>
				</div>
			</div>

			</form>
		</section><!-- /#pricing -->
	
	
	<div class="container">
		<div class="row">
			<div class="col-sm-12">	
				<div class="signupFooter">
					<h3>Need assistance? Call us at 1 (888) 407-1611</h3>
					<p>Futures and forex trading contains substantial risk and is not for every investor. An investor could potentially lose all or more than the 
					   initial investment. Risk capital is money that can be lost without jeopardizing ones’ financial security or lifestyle. Only risk capital should be 
					   used for trading and only those with sufficient risk capital should consider trading. This is neither a solicitation nor an offer to buy or sell 
					   futures, options or forex. No representation is being made that any account will or is likely to achieve profits or losses similar to those
						discussed here. Past performance is not necessarily indicative of future results.</p>
					<p>CFTC Rules 4.41 - Hypothetical or Simulated performance results have certain limitations. Unlike an actual performance record, simulated results 
					   do not represent actual trading. Also, because the trades have not actually been executed, the results may have under-or-over compensated for the 
					   impact, if any, of certain market factors, such as lack of liquidity. Simulated trading programs, in general, are also subject to the fact that 
					   they are designed with the benefit of hindsight. No representation is being made that any account will or is likely to achieve profit 
					   or losses similar to those shown.</p>
					<p>Testimonials appearing may not be representative of other clients or customers and is not a guarantee of future performance or success. </p>
				
				
				
				</div>		
			</div>
		</div>
	</div>
	
	
</div>


	



	
	<!-- Bootstrap core JavaScript -->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script> 	
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
	<script src="<?php echo base_url() ?>assets/web/js/ie10-viewport-bug-workaround.js"></script>
	<script src="<?php echo base_url() ?>assets/web/js/retina-1.1.0.min.js"></script>
	 <!-- Bootstrap Dropdown Hover JS -->
    <script src="<?php echo base_url() ?>assets/web/js/bootstrap-dropdownhover.js"></script>
	
	
	<script>
		$(".purchase-btn").on("click", function(e) {
			e.preventDefault();
			var plan_id = $(this).attr('data-id');
			$("#plan_id").val(plan_id);
			$(this).attr('disabled', true);

		});
	</script>


</body>
  
</html>
