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



<div class="row">

		<h2 class="page-header">User Profile</h2>

</div>

<!-- /.row -->

<div class="row">





<!-- <h4>Page Advertisement Pricing</h4> -->

<table id="example" class="table table-bordered" cellspacing="0" width="100%">

	<tbody>

		<form method="post" action="" enctype="multipart/form-data">



				<tr>
					<td>Email</td>
					<td>
						<input type="text" class="form-control" name="email" value="<?php echo $user_data->email; ?>" disabled>
					</td>
				</tr>


				<tr>
					<td>Phone</td>
					<td>
						<input type="text" class="form-control" name="phone" value="<?php echo $user_data->phone; ?>">
					</td>
				</tr>



				<!-- tr>

					<td>User Name</td>

					<td>

						<input type="text" class="form-control" name="username" disabled value="<?php //echo $user_data->username; ?>">

					</td>

				</tr> -->



				<tr>

					<td>Package Name</td>

					<?php

						$plan_data = "";
						if($payment_status==1) {
							$plan_name = $this->db->query("SELECT plan_name FROM subscription_plan WHERE id='{$user_data->plan_id}'")->row();

							if(count($plan_name)) {

								$plan_data = $plan_name->plan_name;

							}
						}

					?>

					<td>

						<input type="text" class="form-control" name="plan_id" value="<?php echo $plan_data; ?>" disabled>

					</td>

				</tr>



				<tr>

					<td>Package Amount</td>

					<td>

						<input type="text" class="form-control" name="plan_amount" value="<?php echo ($payment_status==1) ? $user_data->plan_amount : ""; ?>" disabled>

					</td>

				</tr>



				<tr>

					<td>IP Address</td>

					<td>

						<input type="text" class="form-control" name="ip_address" value="<?php echo $user_data->ip_address; ?>" disabled>

					</td>

				</tr>



				<tr>

					<td>Address</td>

					<td>

						<textarea rows="10" class="form-control" name="location"><?php echo $user_data->location; ?></textarea>

					</td>

				</tr>

				<tr>

					<td>Upload Profile Picture</td>

					<td>

						<input type="file" name="upload_file" class="form-control">

						<?php if($user_data->upload_file) : ?>

							<p>

								<img width="100" src="<?php echo base_url(); ?>uploads/user_profile/<?php echo $user_data->upload_file; ?>">

							</p>

						<?php endif; ?>

					</td>

				</tr>

				<tr>

					<td></td>

					<td><input type="submit" class="btn btn-danger" name="submit" value="&nbsp;&nbsp;submit&nbsp;&nbsp;"></td>

				</tr>

		</form>

	</tbody>

</table>

<hr />



</div>

