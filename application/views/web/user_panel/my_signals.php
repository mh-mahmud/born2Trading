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
		<h2 class="page-header">My Signals Notifications</h2>
</div>
<!-- /.row -->
<div class="row">

<!-- <h4>Page Advertisement Pricing</h4> -->

<table id="example" class="table table-bordered" cellspacing="0" width="100%">
	<tbody>
		<form method="post" action="" enctype="multipart/form-data">

			<tr>
				<td><b>Signal Name</b></td>
				<td>
					<input type="checkbox" id="select_all"> Select All
				</td>
			</tr>

			<?php foreach($currency_data as $val) : ?>
				<tr>
					<td><?php echo $val->currency_name; ?></td>
					<td>
						<input type="checkbox" class="signals" name="signal_data[]" <?php echo (in_array($val->currency_name, $all_signals)) ? "checked" : "" ?> value="<?php echo $val->currency_name; ?>" <?php echo $has_signal=="No" ? "checked" : ""; ?>>
					</td>
				</tr>
			<?php endforeach; ?>

				<tr>
					<td></td>
					<td><input type="submit" class="btn btn-danger" name="submit" value="&nbsp;&nbsp;submit&nbsp;&nbsp;"></td>
				</tr>
		</form>
	</tbody>
</table>
<hr />

</div>