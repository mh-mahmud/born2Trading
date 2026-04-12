<div class="row">
		<h2 class="page-header">View Winners</h2>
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
<div class="row">
<?php //if($survey_data->status == 1) : ?>
	<p style="margin-bottom: 10px">
		<a class="btn btn-danger" href="<?php echo base_url() ?>admin/manage_survey">Back</a>
	</p>
<?php //endif; ?>

<p style="margin-bottom: 10px; font-weight: bold; font-size: 22px">

</p>
<table id="example" class="table table-bordered" cellspacing="0" width="100%">
	<thead>
		<tr>
			<th>Username</th>
			<th>Email</th>
			<th>Survey Title</th>
			<th>Position</th>
			<th>Mark Obtained</th>
			<th>Total Question</th>
			<th>Correct Answer</th>
			<th>Wrong Answer</th>
		</tr>
		<?php $i=1; foreach($get_record as $val) : ?>

			<tr>
				<td><?php echo $val->username ?></td>
				<td><?php echo $val->email ?></td>
				<td><?php echo $survey_data->survey_title; ?></td>
				<td><?php echo $i; ?></td>
				<td><?php echo $val->MARK_OBTAINED ?></td>
				<td><?php echo $val->TOTAL_QUESTION ?></td>
				<td><?php echo $val->CORRECT_ANSWER ?></td>
				<td><?php echo $val->WRONG_ANSWER ?></td>
			</tr>

		<?php $i++; endforeach; ?>
	</thead>
	<tbody>
		<tr>

		</tr>
	</tbody>
</table>
</div>