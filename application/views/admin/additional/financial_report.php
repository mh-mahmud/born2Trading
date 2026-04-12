<div class="row">
		<h3 class="page-header">Financial Report</h2>

		<form method="POST" action="">

		    <div class="form-group col-md-4">
		      <label for="from_date">From Date</label>
		      <input type="text" autocomplete="off" class="form-control datepicker" name="from_date" required />
		    </div>
		    <div class="form-group col-md-3">
		      <label for="to_date">To Date</label>
		      <input type="text" autocomplete="off" class="form-control datepicker" name="to_date" required />
		    </div>
		    <div class="form-group col-md-2">
		      <label for="word_name">&nbsp;</label>
		      <input type="submit" name="submit" value="Submit" class="form-control btn btn-primary">
		    </div>

		</form>

</div>
<!-- /.row -->
<div class="row">
<table id="example" class="table table-bordered" cellspacing="0" width="100%">
	<thead>
		<tr>
			<!-- <td>ID</td> -->
			<th>Sl</th>
			<th>User Name</th>
			<th>Email</th>
			<th>Plan Name</th>
			<th>Amount</th>
			<th>Expired On</th>
			<th>Created at</th>
		</tr>
		<?php
			$i=1;
			$tot_amount = array();
			$email = "";
			foreach($get_record as $val) :
				$papu = $this->db->query("SELECT username, email, expire_date FROM users WHERE id='$val->user_id'")->row();
				if(count($papu)) {
					$username = $papu->username;
					$expire_date = $papu->expire_date;
					$email = $papu->email;
				}
				else {
					$username = "";
					$expire_date = "";
				}
				$plan_name = "";
				$plan_name = $this->db->query("SELECT plan_name FROM subscription_plan WHERE id='$val->plan_id'")->row();
				if(count($plan_name)) {
					$plan_name = $plan_name->plan_name;
				}
				$tot_amount[] = $val->amount;
		?>

			<tr>
				<!-- <td><?php //echo $val->id; ?></td> -->
				<td><?php echo $i; ?></td>
				<td><?php echo $username; ?></td>
				<td><?php echo $email; ?></td>
				<td><?php echo $plan_name; ?></td>
				<td><?php echo $val->amount; ?></td>
				<td><?php echo $expire_date; ?></td>
				<td><?php echo $val->created_at; ?></td>
			</tr>

			<?php $i++; endforeach; ?>

			<tr>
				<td></td>
				<td></td>
				<td></td>
				<td><b>Total Amount</b></td>
				<td><b><?php echo array_sum($tot_amount); ?></b></td>
				<td></td>
				<td></td>
			</tr>



	</thead>
	<tbody>

	</tbody>
</table>
</div>
