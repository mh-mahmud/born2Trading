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

		<h2 class="page-header">Edit Testimonial</h2>

</div>

<!-- /.row -->

<div class="row">





<!-- <h4>Page Advertisement Pricing</h4> -->

<table id="example" class="table table-bordered" cellspacing="0" width="100%">

	<tbody>

		<form method="post" action="" enctype="multipart/form-data">

				<tr>

					<td>Page Name</td>

					<td>
						<select name="page_name" class="form-control" required>
							<option <?php echo $get_data->page_name=='home' ? "selected" : ""; ?> value="home">Home</option>
							<option <?php echo $get_data->page_name=='about' ? "selected" : ""; ?> value="about">About</option>
							<option <?php echo $get_data->page_name=='how it works' ? "selected" : ""; ?> value="how it works">How it Works</option
						</select>

					</td>

				</tr>

				<tr>

					<td>Authro Name</td>

					<td>

						<input type="text" name="author" class="form-control" value="<?php echo $get_data->author; ?>" required>

					</td>

				</tr>



				<tr>

					<td>Description</td>

					<td>

						<textarea rows="10" cols="50" class="form-control" name="description" required><?php echo $get_data->description; ?></textarea>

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

