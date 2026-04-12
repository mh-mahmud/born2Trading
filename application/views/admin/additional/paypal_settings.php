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
		<h2 class="page-header">Paypal Settings</h2>
</div>
<!-- /.row -->
<div class="row">


<!-- <h4>Page Advertisement Pricing</h4> -->
<table id="example" class="table table-bordered" cellspacing="0" width="100%">
	<tbody>
		<form method="post" action="" enctype="multipart/form-data">

				<tr>
					<td>Paypal URL</td>
					<td>
						<input type="text" required name="paypal_url" class="form-control" value="<?php echo $get_record->paypal_url; ?>">
					</td>
				</tr>
				<tr>
					<td>Business Email</td>
					<td>
						<input type="text" required name="business_email" class="form-control" value="<?php echo $get_record->business_email; ?>">
					</td>
				</tr>
				<tr>
					<td>Currency</td>
					<td>
						<input type="text" required name="currency" class="form-control" value="<?php echo $get_record->currency; ?>">
					</td>
				</tr>
				<tr>
					<td>Return URL</td>
					<td>
						<input type="text" required name="return_url" class="form-control" value="<?php echo $get_record->return_url; ?>">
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
