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



<body class="header-bg">

  	<div class="main-header ">



		<div class="container fullWidthTopbar aboutPage">			

			<nav class="navbar navbar-inverse navbar-static-top main_menu">

				<div class="navbar-header">

					<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">

					<span class="sr-only">Toggle navigation</span>

					<span class="icon-bar"></span>

					<span class="icon-bar"></span>

					<span class="icon-bar"></span>

					</button>

					<div class="logo"><a  href="<?php echo base_url() ?>"><img src="<?php echo base_url() ?>assets/web/images/logo.png" alt=""></a></div>

				</div>

				 

				 <div id="navbar" class="navbar-collapse collapse" data-hover="dropdown">                                                      

					                           

					<ul class="nav navbar-nav navbar-right"> 

						<li><a href="<?php echo base_url() ?>">HOME </a></li>

						<li><a href="<?php echo base_url() ?>trading-alerts">Trading Alerts</a></li>

						<li><a href="<?php echo base_url() ?>about">ABOUT US </a></li>

						<li><a href="<?php echo base_url() ?>education">EDUCATION </a></li>

						<li><a href="<?php echo base_url() ?>funded_trader">FUNDED TRADER </a></li>

						<li><a href="<?php echo base_url() ?>user_faq">FAQ </a></li>

						<li><a href="<?php echo base_url() ?>contact">CONTACT</a></li>

						<li><a href="<?php echo base_url(); ?>blog">BLOG</a></li>

						<li class="social">
							<ul class="social-icon">
								<li><a  href="https://www.facebook.com/born2trading/" target="_blank"><i class="fa fa-facebook"></i></a></li>
									<li><a href="https://twitter.com/born2trading" target="_blank"><i class="fa fa-twitter"></i></a></li>
									<li><a href="https://www.instagram.com/born2trading/" target="_blank"><i class="fa fa-instagram"></i></a></li>
									<li><a href="https://www.youtube.com/channel/UCSS69slnCJiLklf9r6MTJVg" target="_blank"><i class="fa fa-youtube"></i></a></li>
							</ul> 
						</li>

						<?php if($this->session->userdata('user_data')) : ?>

                            <li class="user-btn"><a class="nav-link" href="<?php echo base_url('user_panel'); ?>">My Profile</a></li>

                        <?php endif; ?>

                        <?php if($this->session->userdata('user_data')){ ?>

                            <li class="user-btn"><a class="signup" class="nav-link" href="<?php echo base_url('login/logout'); ?>">Logout</a></li>

                        <?php }else{ ?>

							<li class="user-btn"><a href="<?php echo base_url() ?>login">LOG IN</a></li>

							<!-- <li><a href="<?php //echo base_url() ?>signup" title="" class="signup">signup</a></li> -->

                        <?php } ?>

					</ul>	

											

				</div>

			</nav>

		</div>

	</div>

    <!-- end header -->	 

	

	

	<div class="tradermainAbout">
		<h2>Our success depends on your success</h2>
		<a href="<?php echo base_url() ?>login" title="">Get Started for Free</a>
	</div>


	<div class="fullWidthBanner after-width">

		<div class="container">

			<div class="row">

				<div class="col-sm-4">

					<div class="textsamebox">

						<a href="" title="">Mission</a>

						<p>
							We believe that everyone is “born2trading”and we want to change existing trader’s world by develop
							self-sufficient and consistent traders in the most efficient and quickest way as possible.  We want
							you to help to reach your trading goals, understanding markets and development trading strategies
							that cater individual, unique personality and temperament 
						</p>					

					</div>

				</div>				

				<div class="col-sm-4">

					<div class="textsamebox">

						<a href="" title="">VISION</a>

						<p>
							Create a biggest global community of consistently profitable traders determined in making the most money in the markets.
						</p>					

					</div>

				</div>

				<div class="col-sm-4">

					<div class="textsamebox">

						<a href="" title="">VALUES</a>

						<p><span>We believe..</span></p>	

						<ul>

							<li>Helping Others</li>
							<li>Consistency</li>
							<li>Excellence</li>
							<li>Leadership</li> 
							<li>Efficiency</li> 

						</ul>				

					</div>

				</div>

			</div>

		</div>	

	</div><!--fullWidthBanner-->

	<div class="fullWidthBannerAbout">

		<div class="container">

			<div class="row">

				<div class="col-sm-12">

					<div class="sameboxAbout clearfix">

						<div class="textLeft">

							<!--<h3>Lorem Ipsum Dolor</h3>-->

							<p style="margin-top:25px;">
								Born2trading began with two friends who had one thing in common - passion in trading. We appreciate honesty 
								and independent thinking. We are traders with exceptional experience of institutional, prop and retail trading. 
								We have been working amongst: Standard Chartered Bank, HSBC, KCG Europe. Our goal is to create one place where you
								will able to find all the information and tools needed when it comes to trading.
							</p>

						</div>

						<div class="textRight">

							<img src="<?php echo base_url() ?>assets/web/images/About-us-photo.jpg" alt="">

						</div>


					</div>	

				</div>

			</div>

		</div>	

	</div><!--fullWidthBanner-->


	

	<!--End signUparea-->	

	<div class="footerArea footerbg-none">

		<div class="container">

			<div class="row">				

				<div class="col-sm-12">
					<div class="tradermain">
						<!--<h2>Become a funded trader.</h2>-->
						<a href="<?php echo base_url() ?>login">Get Started for Free</a>
					</div>
					

					<div class="footerToparea">

						<ul>    

							<li><a href="<?php echo base_url() ?>login">Log In</a></li>

							<li><a href="<?php echo base_url() ?>signup">Sign Up</a></li>

							<li><a href="<?php echo base_url() ?>trading-alerts">Trading alerts</a></li>
							
							<li><a href="<?php echo base_url() ?>contact">Contact</a> </li>

						</ul>	

						<ul>    

							<li><a href="<?php echo base_url() ?>about">About</a> </li>
							
							<li><a href="<?php echo base_url(); ?>blog">BLOG</a></li>
							
							<li><a href="<?php echo base_url(); ?>funded-trader">Funded Trader</a> </li>
							
							<li><a href="<?php echo base_url(); ?>education">Education</a></li>							

						</ul>	
						
						<ul>    

							<li><a href="https://www.facebook.com/born2trading/" target="_blank">Facebook</a> </li>

							<li><a href="https://twitter.com/born2trading" target="_blank">Twitter</a> </li>

							<li><a href="https://www.instagram.com/born2trading/" target="_blank">LinkedIn</a> </li>

							<li><a href="https://www.youtube.com/channel/UCSS69slnCJiLklf9r6MTJVg" target="_blank">YouTube</a> </li>

						</ul>	

						<div class="ftrLogo"><img width="250" src="<?php echo base_url() ?>assets/web/images/logo.png" alt=""></div>

					

					</div>			

									

				</div>		

			</div>

		</div>

	

	</div>

	<!-- <div class="footerbottom2"><p>© 2018 – TopstepTrader, LLC All rights reserved.</p></div> -->

	<div class="footerText">

		<div class="container">

			<div class="row">				

				<div class="col-sm-12">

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







	

	<!-- Bootstrap core JavaScript -->

	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script> 	

	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

	<script src="<?php echo base_url() ?>assets/web/js/ie10-viewport-bug-workaround.js"></script>

	<script src="<?php echo base_url() ?>assets/web/js/retina-1.1.0.min.js"></script>

	 <!-- Bootstrap Dropdown Hover JS -->

    <script src="<?php echo base_url() ?>assets/web/js/bootstrap-dropdownhover.js"></script>

	<script src="<?php echo base_url(); ?>assets/web/js/main.js"></script>

	

	





</body>

  

</html>

