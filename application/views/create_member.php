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
		<h2 class="page-header">Create Member</h2>
</div>
<!-- /.row -->
<div class="row">


<!-- <h4>Page Advertisement Pricing</h4> -->
<table id="example" class="table table-bordered" cellspacing="0" width="100%">
	<tbody>
		<form method="post" action="" enctype="multipart/form-data">

				<tr>
					<td>Username</td>
					<td>
						<input type="text" name="username" class="form-control" required>
					</td>
				</tr>

				<tr>
					<td>Email</td>
					<td>
						<input type="text" name="email" class="form-control" required>
					</td>
				</tr>

				<tr>
					<td>Password</td>
					<td>
						<input type="password" name="password" class="form-control" required>
					</td>
				</tr>

				<tr>
					<td>Confirm Password</td>
					<td>
						<input type="password" name="confirm_password" class="form-control" required>
					</td>
				</tr>

				<tr>
					<td>Subscription Plan</td>
					<td>
						<select name="plan_id" class="form-control">
							<?php foreach($plans as $plan) : ?>
								<option value="<?php echo $plan->id; ?>"><?php echo $plan->plan_name; ?></option>
							<?php endforeach; ?>
						</select>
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
