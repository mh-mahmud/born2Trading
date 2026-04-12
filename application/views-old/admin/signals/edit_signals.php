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

<?php //dd($get_data->entry_price); ?>

<div class="row">

		<h2 class="page-header">Edit Signals</h2>

</div>

<!-- /.row -->

<div class="row">





<!-- <h4>Page Advertisement Pricing</h4> -->

<table id="example" class="table table-bordered" cellspacing="0" width="100%">

	<tbody>

		<form method="post" action="" enctype="multipart/form-data">

					<td>Currency Name</td>

					<td>

						<select name="currency_name" class="form-control">

							<?php foreach($get_record as $val) : ?>

								<option <?php echo ($get_data->currency_name == $val->currency_name) ? "selected" : ""; ?> value="<?php echo $val->currency_name; ?>"><?php echo $val->currency_name; ?></option>

							<?php endforeach; ?>



						</select>



					</td>

				</tr>



				<tr style="display:none;">

					<td>Description</td>

					<td>

						<textarea class="form-control" name="description"><?php echo $get_data->description; ?></textarea>

					</td>

				</tr>



				<tr>

					<!-- <td>Signal Value</td> -->
					<td>Comments</td>

					<td>

						<input type="text" class="form-control" name="signal_value" value="<?php echo $get_data->signal_value; ?>">

					</td>

				</tr>

				<tr>
					<td>Entry Price</td>
					<td>
						<input type="text" class="form-control" name="entry_price" value="<?php echo $get_data->entry_price; ?>">
					</td>
				</tr>


				<tr>
					<td>Stop Loss</td>
					<td>
						<input type="text" class="form-control" name="stop_loss" value="<?php echo $get_data->stop_loss; ?>">
					</td>
				</tr>


				<tr>
					<td>Take Profit</td>
					<td>
						<input type="text" class="form-control" name="take_profit" value="<?php echo $get_data->take_profit; ?>">
					</td>
				</tr>



				<tr>

					<td>Signal Direction</td>

					<td>

						<select name="signal_color" class="form-control">

							<option <?php echo ($get_data->signal_color == "BUY") ? "selected" : ""; ?> value="BUY">Buy</option>

							<option <?php echo ($get_data->signal_color == "SELL") ? "selected" : ""; ?> value="SELL">Sell</option>

						</select>

					</td>

				</tr>



				<tr>

					<td>Upload File</td>

					<td>

						<input type="file" name="upload_file" class="form-control">

						<p>

							<img width="100" src="<?php echo base_url(); ?>uploads/signals/<?php echo $get_data->upload_file; ?>">

						</p>

					</td>

				</tr>

				<tr>
					<td>Status</td>
					<td>
						<select id="signals-status" name="status" class="form-control">
							<option value="">-- Select One --</option>
							<option <?php echo ($get_data->status=='Active') ? "selected" : ""; ?> value="Active">Active</option>
							<option <?php echo ($get_data->status=='Cancel') ? "selected" : ""; ?> value="Cancel">Cancel</option>
							<option <?php echo ($get_data->status=='Get Ready') ? "selected" : ""; ?> value="Get Ready">Get Ready</option>
							<option <?php echo ($get_data->status=='Closed Manually') ? "selected" : ""; ?> value="Closed Manually">Closed Manually</option>
							
							<option <?php echo ($get_data->status=='Take Profit') ? "selected" : ""; ?> value="Take Profit">Take Profit</option>
							<option <?php echo ($get_data->status=='Stop Loss') ? "selected" : ""; ?> value="Stop Loss">Stop Loss</option>
						</select>
					</td>
				</tr>

				<tr id="closed-td" style="display:none;">
					<td>Closed at</td>
					<td>
						<input type="text" name="closed_at" class="form-control datepicker" value="<?php echo $get_data->closed_at; ?>">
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

