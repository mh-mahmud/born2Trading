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
		<h2 class="page-header">Manage Broker Account</h2>
</div>
<!-- /.row -->
<div class="row">


<!-- <h4>Page Advertisement Pricing</h4> -->
<table id="example" class="table table-bordered" cellspacing="0" width="100%">
	<tbody>
		<form method="post" action="" enctype="multipart/form-data">

			<?php if(isset($get_record) && count($get_record)) : ?>
				<tr>
					<td>User Name</td>
					<td>
						<select name="user_id" class="form-control" required>
							<option value="">-- Select One --</option>
							<?php foreach($users as $user) : ?>
								<option <?php echo ($get_record->user_id==$user->id) ? "selected" : ""; ?> value="<?php echo $user->id; ?>"><?php echo $user->username; ?></option>
							<?php endforeach; ?>
						</select>
					</td>
				</tr>

				<tr>
					<td>Account Name</td>
					<td>
						<input required type="text" class="form-control" name="account_name" value="<?php echo $get_record->account_name; ?>">
					</td>
				</tr>

				<tr>
					<td>Password</td>
					<td>
						<input required type="text" class="form-control" name="password" value="<?php echo $get_record->password; ?>">
					</td>
				</tr>
			<?php else: ?>
				<tr>
					<td>User Name</td>
					<td>
						<select name="user_id" class="form-control" required>
							<option value="">-- Select One --</option>
							<?php foreach($users as $user) : ?>
								<option value="<?php echo $user->id; ?>"><?php echo $user->username; ?></option>
							<?php endforeach; ?>
						</select>
					</td>
				</tr>

				<tr>
					<td>Account Name</td>
					<td>
						<input required type="text" class="form-control" name="account_name" value="">
					</td>
				</tr>

				<tr>
					<td>Password</td>
					<td>
						<input required type="text" class="form-control" name="password" value="">
					</td>
				</tr>
			<?php endif; ?>

			<tr>
				<td></td>
				<td><input type="submit" class="btn btn-danger" name="submit" value="&nbsp;&nbsp;submit&nbsp;&nbsp;"></td>
			</tr>
		</form>
	</tbody>
</table>
<hr />

</div>

<div class="row">
	<table id="example" class="table table-bordered" cellspacing="0" width="100%">
		<thead>
			<tr>
				<th>Sl</th>
				<th>Username</th>
				<th>Account Name</th>
				<th>Password</th>
				<th>Action</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach($get_data as $key=>$val){ ?>
			<tr>
				<td><?php echo $key+1; ?></td>
				<td><?php echo $val->username; ?></td>
				<td><?php echo $val->account_name; ?></td>
				<td><?php echo $val->password; ?></td>
				<td>
					<a class="edit-val" href="<?php echo base_url('manage_broker_accounts/' . $val->id); ?>">
						<button class="btn btn-sm btn-primary">Edit</button>
					</a>
					<a href="<?php echo base_url('admin/manage_broker_accounts/' . $val->id); ?>">
						<button class="btn btn-sm btn-warning">Delete</button>
					</a>

				</td>
			</tr>
			<?php } ?>
		</tbody>
	</table>
</div>
