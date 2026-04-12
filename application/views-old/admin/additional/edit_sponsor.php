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
		<h2 class="page-header">Create Sponsor</h2>
</div>
<!-- /.row -->
<div class="row">


<!-- <h4>Page Advertisement Pricing</h4> -->
<table id="example" class="table table-bordered" cellspacing="0" width="100%">
	<tbody>
		<form method="post" action="" enctype="multipart/form-data">

				<tr>
					<td>Survey Name</td>
					<td>
						<select name="survey_id" class="form-control">
							<?php foreach($all_survey as $sur) : ?>
								<option <?php echo ($sur->id == $get_data->survey_id) ? "selected" : ""; ?> value="<?php echo $sur->id; ?>"><?php echo $sur->survey_title; ?></option>
							<?php endforeach; ?>
						</select>
					</td>
				</tr>
				<tr>
					<td>Sponsor Title</td>
					<td>
						<input type="text" name="sponsor_title" class="form-control" value="<?php echo $get_data->sponsor_title ?>">
					</td>
				</tr>
				<tr>
					<td>Upload File</td>
					<td>
						<input type="file" name="upload_file" class="form-control">
						<p>
							<img width="100" src="<?php echo base_url(); ?>uploads/sponsor/<?php echo $get_data->upload_file; ?>">
						</p>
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
