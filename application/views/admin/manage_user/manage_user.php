<div class="row">
		<h2 class="page-header">Manage Users</h2>
</div>
<!-- /.row -->
<div class="row">
<table id="example" class="table table-bordered" cellspacing="0" width="100%">
	<thead>
		<tr>
			<th>Sl</th>
			<th>User Name</th>
			<th>Email</th>
			<th>Phone</th>
			<th>Subscription Plan</th>
			<th>Amount</th>
			<th>Status</th>
			<th>IP</th>
			<th>Location</th>
			<th>Expired on</th>
			<th>Created</th>
			<th>Action</th>
		</tr>
	</thead>
	<tbody>
		<?php foreach($all_users as $key=>$user) {
			$plan_data = $this->db->query("SELECT * FROM subscription_plan WHERE id='{$user->plan_id}'")->row();
			// dd($plan_data, true);
		?>
		<tr>
			<td><?php echo $key+1; ?></td>
			<td><?php echo $user->username; ?></td>
			<td><?php echo $user->email; ?></td>
			<td><?php echo $user->phone; ?></td>
			<td>
				<?php
					if(count($plan_data)) {
						$plan_data->plan_name;
					}
				?>
			</td>
			<td>
				<?php
					if(count($plan_data) && $user->payment_status==1) {
						echo $plan_data->plan_value;
					}
				?>
			</td>
			<td style="font-weight: bold"><?php echo ($user->status==1)? '<span style="color: green">Active</span>':'<span style="color: red">Inactive</span>'; ?></td>
			<td><?php echo $user->ip_address; ?></td>
			<td><?php echo $user->location; ?></td>
			<td><?php echo $user->expire_date; ?></td>
			<td><?php echo date('d M, Y', strtotime($user->created_at)); ?></td>
			<td>
				<?php if($user->status==0){ ?>
					<a href="<?php echo base_url('update/update_user_status/1/' . $user->id); ?>">
						<button class="btn btn-sm btn-success btn-xs">Active</button>
					</a> 
				<?php }else{ ?>
					<a href="<?php echo base_url('update/update_user_status/0/' . $user->id); ?>">
						<button class="btn btn-sm btn-warning btn-xs">Deactive</button>
					</a>
				<?php } ?>
				<a onclick="return confirm('Are you sure to remove this user ?')" href="<?php echo base_url('admin/remove_user/' . $user->id); ?>">
					<button class="btn btn-sm btn-danger btn-xs">remove</button>
				</a>
			</td>
		</tr>
		<?php } ?>
	</tbody>
</table>
</div>
