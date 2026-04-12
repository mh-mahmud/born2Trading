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
		<h2 class="page-header">Billing Address</h2>
</div>
<!-- /.row -->
<div class="row">


<!-- <h4>Page Advertisement Pricing</h4> -->
<table id="example" class="table table-bordered" cellspacing="0" width="100%">
	<tbody>
		<form method="post" action="" enctype="multipart/form-data">

				<tr>
					<td>Address One</td>
					<td>
						<input type="text" class="form-control" name="address_1" value="<?php echo isset($user_data->address_1) ? $user_data->address_1 : "";; ?>">
					</td>
				</tr>

				<tr>
					<td>Address Two</td>
					<td>
						<input type="text" class="form-control" name="address_2" value="<?php echo isset($user_data->address_2) ? $user_data->address_2 : ""; ?>">
					</td>
				</tr>

				<tr>
					<td>City</td>
					<td>
						<input type="text" class="form-control" name="city" value="<?php echo isset($user_data->city) ? $user_data->city : ""; ?>">
					</td>
				</tr>

				<tr>
					<td>State</td>
					<td>
						<input type="text" class="form-control" name="state" value="<?php echo isset($user_data->state) ? $user_data->state : ""; ?>">
					</td>
				</tr>

				<tr>
					<td>Zip Code</td>
					<td>
						<input type="text" class="form-control" name="zip_code" value="<?php echo isset($user_data->zip_code) ? $user_data->zip_code : ""; ?>">
					</td>
				</tr>

				<tr>
					<td>Country</td>
					<td>
						<input type="text" class="form-control" name="country" value="<?php echo isset($user_data->country) ? $user_data->country : ""; ?>">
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
