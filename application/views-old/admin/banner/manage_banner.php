<div class="row">

		<h2 class="page-header">Manage Banner</h2>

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

	<!-- <a class="btn btn-success" href="<?php //echo base_url('admin/create_banner') ?>">Create Banner</a> -->

</p>



<div class="row">

<table id="example" class="table table-bordered" cellspacing="0" width="100%">

	<thead>

		<tr>

			<th>Sl</th>

			<th>Banner Title</th>

			<th>Upload File</th>

			<th>Created</th>

			<th>Action</th>

		</tr>

	</thead>

	<tbody>

		<?php foreach($get_data as $key=>$val){ ?>

		<tr>

			<td><?php echo $key+1; ?></td>

			<td><?php echo $val->title; ?></td>

			<td>

				<img width="100" src="<?php echo base_url(); ?>uploads/banner/<?php echo $val->upload_file; ?>">

			</td>

			<td><?php echo date('d M, Y', strtotime($val->created_at)); ?></td>

			<td>

				<a class="edit-val" href="<?php echo base_url('admin/edit_banner/' . $val->id); ?>">

					<button class="btn btn-sm btn-primary">Edit</button>

				</a>

				<a href="<?php echo base_url('admin/delete_banner/' . $val->id); ?>">

					<button class="btn btn-sm btn-warning">Delete</button>

				</a>

			</td>

		</tr>

		<?php } ?>

	</tbody>

</table>

</div>