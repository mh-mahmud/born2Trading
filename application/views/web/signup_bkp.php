<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="images/favicon.ico">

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
	<div class="container">
		<div class="row">
			<div class="col-sm-12">	
				<div class="signMainarea">
					<div class="signUparea">
						<div class="tradermainsignup">
							<img src="<?php echo base_url() ?>assets/web/images/logo.png" alt="">
							<h2>Sign up for free.</h2>
							<p>You’re one step closer to becoming a funded trader. Keep going. </p>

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
						<form class="signupForm" action="" method="POST">
							<div class="f1"><input class="form-control " name="first_name" placeholder="First Name" type="text" required></div>
							<div class="f1"><input class="form-control " name="last_name" placeholder="Last Name" type="text" required></div>
							
							<div class="f1"><input class="form-control " name="email" placeholder="Email Adrees" type="email" required></div>
							<!-- <div class="f1"><input class="form-control " name="" placeholder="Phone Number" type="text" required></div> -->
							<div class="f1"><input class="form-control " name="username" placeholder="Username" type="text" required></div>
							<div class="f1"><input class="form-control " name="password" placeholder="Password" type="password" required></div>
							<div class="f1"><input class="form-control " name="confirm_password" placeholder="Confirm Password" type="password" required></div>
							<div class="f1">
								<select class="form-control" name="plan_id" required>
									<option value="">-- Select Subscription Plan --</option>
									<?php foreach($plans as $plan) : ?>
										<option value="<?php echo $plan->id; ?>"><?php echo $plan->plan_name; ?></option>
									<?php endforeach; ?>
								</select>
							</div>

							

							
							<!-- <div class="f2"> <input type="checkbox" name="vehicle" value="vehicle"> I have read and agree to the <a href="">Terms of Use</a>
							    and <a href="">Privacy Policy</a></div> -->
							<div class="f1">
								<!-- <button type="submit" class="submitbtnOne"> Join Born2Trading</button> -->
								<input type="submit" name="submit" class="submitbtnOne" value="Join Born2Trading">
							</div>
							<div class="f3"><span>Already have an account? <a href="<?php echo base_url() ?>login" title="">Login!</a></span></div>
						
						
						</form>
								
					</div>
				</div>
			</div>
		</div>
	</div>
	
	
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
	
	
	


</body>
  
</html>
