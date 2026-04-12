<!DOCTYPE html>

<html lang="en">

  <head>

<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-N3GZNGL');</script>
<!-- End Google Tag Manager -->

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
		
		<link href="<?php echo base_url() ?>assets/web/css/owl.carousel.min.css" rel="stylesheet">

		<!-- Custom fancybox for this template -->	

		<link href="<?php echo base_url() ?>assets/web/css/fonts/fonts.css" rel="stylesheet">

		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
		
		<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-129276131-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-129276131-1');
</script>


  </head>



<body class="header-bg">

<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-N3GZNGL"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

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

						<li class="home"><a href="<?php echo base_url() ?>">HOME </a></li>

						<li><a href="<?php echo base_url() ?>trading-alerts">Trading Alerts</a></li>

						<li><a href="<?php echo base_url() ?>about">ABOUT US </a></li>

						<li><a href="<?php echo base_url() ?>education">EDUCATION </a></li>

						<li><a href="<?php echo base_url() ?>funded_trader">FUNDED TRADER</a></li>

						<li><a href="<?php echo base_url() ?>user_faq">FAQ </a></li>

						<li><a href="<?php echo base_url() ?>contact">CONTACT</a></li>

						<li><a href="<?php echo base_url(); ?>blog">BLOG</a></li>

						<li class="social">
							<ul class="social-icon">
								<li><a href="https://www.facebook.com/born2trading/"><i class="fa fa-facebook"></i></a></li>
								<li><a href="https://twitter.com/born2trading"><i class="fa fa-twitter"></i></a></li>
								<li><a href="https://www.instagram.com/born2trading/"><i class="fa fa-instagram"></i></a></li>
								<li><a href="https://www.youtube.com/channel/UCSS69slnCJiLklf9r6MTJVg"><i class="fa fa-youtube"></i></a></li>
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