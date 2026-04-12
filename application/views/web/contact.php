<?php include(APPPATH."views/web/header.php"); ?>



<script src='https://www.google.com/recaptcha/api.js'></script>



<div class="fullWidthBannerAbout">

	<div class="container">

		<div class="contact-form-inner">


			<?php if($this->session->flashdata('msg')){ ?>

				<p style="color:#fff;background-color:green;padding:8px;text-align:center;"><?php echo $this->session->flashdata('msg'); ?></p>

			<?php }else if($this->session->flashdata('error')) { ?>
				<p style="color:#fff;background-color:red;padding:8px;text-align:center;"><?php echo $this->session->flashdata('error'); ?></p>
			<?php } ?>



			<div class="contactForm">

				<h3 class="contact-title">CONTACT US</h3>

				<ul class="socialsBtn">
					<li><a href="https://www.facebook.com/born2trading/" target="_blank"><i class="fa fa-facebook"></i></a></li>
					<li><a href="https://twitter.com/born2trading" target="_blank"><i class="fa fa-twitter"></i></a></li>
					<li><a href="https://www.instagram.com/born2trading/" target="_blank"><i class="fa fa-instagram"></i></a></li>
					<li><a href="https://www.youtube.com/channel/UCSS69slnCJiLklf9r6MTJVg" target="_blank"><i class="fa fa-youtube"></i></a></li>

				</ul>

				<form method="POST" action="<?php echo base_url() ?>contact_submission">

					<div class="f1">

						<div class="f-one"><input class="form-control" autocomplete="off" required name="name" placeholder="Name" type="text"></div>

						<div class="f-two"><input class="form-control" autocomplete="off" required name="email" placeholder="Email" type="email"></div>

					</div>

					<div class="f1"><textarea rows="4" cols="50" name="message" required placeholder="Message..."  class="form-control messagebox"></textarea></div>

					<div class="f1">
						<div class="g-recaptcha" data-sitekey="6LcupXIUAAAAAL2jH9UdqxK4a7x6M9kUztCc-RJP"></div>
					</div>

					<div class="f1">

						<button type="submit" class="submitbtnOne">Submit</button>

					</div>


				</form>



			</div>
		</div><!-- /.contact-form-inner -->



	</div>	

</div><!--fullWidthBanner-->





<?php include(APPPATH."views/web/footer.php"); ?>