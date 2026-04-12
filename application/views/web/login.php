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

	<link href="<?php echo base_url(); ?>assets/web/css/bootstrap.min.css" rel="stylesheet">

	<!-- IE10 viewport hack for Surface/desktop Windows 8 bug -->

	<link href="<?php echo base_url(); ?>assets/web/css/ie10-viewport-bug-workaround.css" rel="stylesheet">

	<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->

    <!--[if lt IE 9]>

      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>

      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>

  <![endif]-->

  <!-- Custom styles for this template -->



  <link href="<?php echo base_url(); ?>assets/web/css/style.css" rel="stylesheet">

  <link href="<?php echo base_url(); ?>assets/web/css/bootstrap-dropdownhover.min.css" rel="stylesheet">

  <!-- Custom fancybox for this template -->	

  <link href="<?php echo base_url(); ?>assets/web/css/fonts/fonts.css" rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

</head>



<body>

	<div class="fullWidthmainbg">

		<div class="container">

			<div class="row">

				<div class="flash_message">

					<?php if($this->session->flashdata('msg')){ ?>

						<div class="col-md-12 alert-success" style="padding: 15px;">

							<?php echo $this->session->flashdata('msg'); ?>

						</div>

					<?php } ?>



					<?php if($this->session->flashdata('error')){ ?>

						<div class="col-md-12 alert-warning" style="padding: 15px;">

							<?php echo $this->session->flashdata('error'); ?>

						</div>

					<?php } ?>

				</div>

				<div class="col-sm-12">	

					<div class="signMainarea">

						<div class="signUparea">

							<div class="tradermainsignup">
								<a href="<?php echo base_url(); ?>" class="login-logo">
									<img src="<?php echo base_url(); ?>assets/web/images/logo.png" alt="">
								</a>
								<h2>Welcome back.</h2>

								<p> You can login securely below. </p>



								<div class="login-inner">
									<div class="log-wraper-left">
										<h3>New User?</h3>
										<p>Create a Born2Trading account</p>

										<a href="<?php echo base_url(); ?>signup">Create account</a>
									</div><!-- /.log-wraper-left -->

									<div class="log-wrapper-right">

										<form class="login-form" action="<?php echo base_url('user/authenticate'); ?>" method="post">
											<div class="avatar-inner">
												<div class="avatar">
													<img src="http://technovicinity.com/development/tusher/born2trading/assets/web/images/fetch.jpg" alt="">
												</div>
												<h4>Login</h4>
											</div>
											<div class="form-grup">
												<span>Email Address</span>
												<input class="form-control " placeholder="example@domain.com" name="email" type="text" required>
											</div>

											<div class="form-grup">
												<span>Password</span>
												<input class="form-control " placeholder="Password" name="password" type="password" required>
												<?php
													$password_policy = "Password must be include: 8-20 Characters, At least one capital letter, At least one number, At least one special Character
													";
												?>
												<i class="fa fa-question tt-icon" data-toggle="tooltip" title="<?php echo ($password_policy); ?>"></i>
											</div>
											


											<!-- <div class="f2"> <input type="checkbox" name="vehicle" value="vehicle"> Stay logged in?</div> -->



											<div class="keep-login">
												<label>
													<input type="checkbox">
													Keep me logged in
												</label>
												<a href="<?php echo base_url(); ?>forgot_password"><i class="fa fa-angle-right"></i>Forgot your password?</a>
												<!-- 	<span>Don't have an account? <a href="<?php echo base_url() ?>signup" title="">Sign Up!</a></span> -->
											</div>
											<button type="submit" class="submitbtnOne">Login</button>	
										</form>

									</div><!-- /.log-wrapper-right -->
								</div><!-- /.login-inner -->



							</div>






						</div>

					</div>

				</div>

			</div>

		</div>
		





		<div class="container">

			<div class="row">

				<div class="col-sm-12">	

					<div class="signupFooter">

						<!-- <h3>Need assistance? Call us at 1 (888) 407-1611</h3> -->

					<p>
						Trading spot foreign currencies (“forex”), indices, commodities or futures contract is not appropriate for all investors, 
						and the risks of trading can be substantial. You should carefully consider whether trading is right for you in light of your
						particular circumstances and financial resources. By acknowledging this statement and contracting for the services provided
						by Born2Trading.com (“B2T”), you acknowledge that you have not sought advice from B2T regarding the appropriateness of trading
						for you, and B2T has not provided any such advice to you.
					</p>

					<p>
						You agree and acknowledge further that the trading signals provided to you by B2T (trading signals) are not, and are not 
						intended to be, an offer or solicitation to enter into any trading transaction, or any type of trading or investment advice,
						recommendation or strategy. You acknowledge that it is solely your decision to determine which, if any, B2T trading signals 
						to use for trading (whether actual or simulated) at a Retail Foreign Exchange Dealer, Futures Commission Merchant or other 
						financial institution (collectively referred to as “Financial Institution”), and whether to send all, some, or none of the B2T
						trading signals to such Financial Institution for execution.
					</p>

					<p>
						You understand that past performance associated with any trading signals offered by B2T, whether actual, hypothetical or 
						historically “back-tested” is neither necessarily indicative of nor a guarantee of future performance or success.
					</p>

					<p>
						Trading B2T signals may result in the total loss of the funds that you deposit at a Financial Institution, and you may incur
						losses in excess of your deposits. Leverage can work against you as well as for you, and can lead to large losses as well as 
						gains. Moreover, funds held at such Financial Institution are typically not guaranteed or insured against misappropriation or
						the bankruptcy of the Financial Institution. You should only trade with funds that you can afford to lose.
					</p>

					<p>
						Based on the foregoing, you agree that you shall not seek to hold B2T responsible for any losses associated with any trading
						signals provided to you by B2T. In the event that any claims, suits, actions, damages, liabilities, obligations, losses, or
						expenses (including reasonable attorneys’ fees) arise out of or relate to the relationship between B2T and you, and/or any 
						trading signals provided by B2T to you, you agree to indemnify and hold B2T harmless therefrom.
					</p>

					<p class="text-center footer-text-st">
						THIS BRIEF STATEMENT CANNOT DISCLOSE ALL THE RISKS AND OTHER ASPECTS OF THE MARKETS. YOU SHOULD CONSULT WITH YOUR FINANCIAL
						 ADVISOR PRIOR TO TRADING OF ANY MARKETS.
					</p>







					</div>		

				</div>

			</div>

		</div>





	</div>





	







	

	<!-- Bootstrap core JavaScript -->

	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script> 	

	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

	<script src="<?php echo base_url(); ?>assets/web/js/ie10-viewport-bug-workaround.js"></script>

	<script src="<?php echo base_url(); ?>assets/web/js/retina-1.1.0.min.js"></script>

	<!-- Bootstrap Dropdown Hover JS -->

	<script src="<?php echo base_url(); ?>assets/web/js/bootstrap-dropdownhover.js"></script>

	

	<script type="text/javascript">
		$(document).ready(function(){
			$('[data-toggle="tooltip"]').tooltip();   
		});
	</script>

	





</body>



</html>

