<!DOCTYPE html>

<html lang="en">

<head>

  <title>Quiz Admin Login</title>

  <meta charset="utf-8">

  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

</head>

<body style="background: #B7CFDB">



<div class="container">

	<div class="row">

		<div class="col-md-4 col-md-offset-4" style="border: solid 5px #565866; padding: 10px; margin-top: 150px; border-radius: 10px; background: #FFF">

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

			  <img src="<?php echo base_url('assets/admin/img/admin_login.gif'); ?>" style="width: 100%" />

			  <form method="post" action="<?php echo base_url('login/authenticate_otp'); ?>">

			  		<input type="hidden" class="form-control" name="email" value="<?php echo $email; ?>">

				    <!-- <div class="form-group">

				      <label for="email">Email:</label>

				      <input type="email" class="form-control" id="email" placeholder="Enter email" name="email">

				    </div> -->

				    <div class="form-group">

				      <label for="pwd">OTP:</label>

				      <input type="password" class="form-control" id="pwd" placeholder="Enter OTP" name="password">

				    </div>

				    <button type="submit" class="btn btn-success pull-right">Login</button>

			  </form>

		</div>

	</div>

</div>

</body>

</html>

