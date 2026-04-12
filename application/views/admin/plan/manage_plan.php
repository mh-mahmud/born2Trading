<div class="row">

		<h2 class="page-header">Manage Plan</h2>

</div>

			<?php if($this->session->flashdata('msg')){ ?>

		                <div class="col-md-12 alert-success" style="padding: 15px;">

					<?php echo $this->session->flashdata('msg'); ?>

				</div>

			  <?php } ?>

			

			  <?php if($this->session->flashdata('error')){ ?>

		                <div class="col-md-12 alert-warning" style="padding: 15px;">

					<?php echo $this->session->flashdata('error'); ?>

				</div>

			  <?php } ?><br /><br />

<!-- /.row -->

<!-- Trigger the modal with a button -->

<p style="margin-bottom: 10px">

	<!-- <a class="btn btn-success" href="<?php //echo base_url('admin/create_plan') ?>">Create Plan</a> -->

</p>



<div class="row">

<a class="btn-success btn" href="<?php echo base_url(); ?>create_plan">Create Plan</a><br><br>

<table id="example" class="table table-bordered" cellspacing="0" width="100%">

	<thead>

		<tr>

			<th>Sl</th>

			<th>Plan Name</th>

			<th>Plan Value</th>

			<th>Plan Description</th>

			<th>Plan duration</th>

			<th>Created</th>

			<th>Action</th>

		</tr>

	</thead>

	<tbody>

		<?php foreach($get_data as $key=>$val){ ?>

		<tr>

			<td><?php echo $key+1; ?></td>

			<td><?php echo $val->plan_name; ?></td>

			<td><?php echo $val->plan_value; ?></td>

			<td><?php echo $val->plan_description; ?></td>

			<td><?php echo $val->expire_days; ?> days</td>

			<td><?php echo date('d M, Y', strtotime($val->created_at)); ?></td>

			<td>

				<a class="edit-val" href="<?php echo base_url('edit_plan/' . $val->id); ?>">

					<button class="btn btn-sm btn-primary">Edit</button>

				</a>

				<a href="<?php echo base_url('delete_plan/' . $val->id); ?>">

					<button class="btn btn-sm btn-warning">Delete</button>

				</a>

			</td>

		</tr>

		<?php } ?>

	</tbody>

</table>

</div>