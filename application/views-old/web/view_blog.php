<?php include(APPPATH."views/web/header.php"); ?>



	
	
	<!-- <div class="tradermainwork" style="min-height:300px"> -->
	<div class="tradermainwork" style="min-height:300px;margin-top: 150px">
		<!-- <h2>Single Blog Page</h2> -->
		<!-- start -->

			<div class="blog-single">
				<div class="container">
					<div class="row">
						<div class="col-md-8">
							<div class="single-post">
								<div class="feature-image">
									<img src="<?php echo base_url(); ?>uploads/blogs/<?php echo $get_record->upload_file; ?>" alt="blog">
								</div><!-- /.feature-image -->

								<h3 class="post-title"><?php echo $get_record->blog_name; ?></h3>

								<ul class="post-meta">
									<li><i class="fa fa-user-o"></i><a href="#">Admin</a></li>
									<li><i class="fa fa fa-clock-o"></i><a href="#"><?php echo date('l m Y', strtotime($get_record->created_at)); ?></a></li>
									<li><i class="fa fa-folder-o"></i><a href="#"><?php echo $category_name; ?></a></li>
									<!-- <li><i class="fa fa-pencil-square-o"></i><a href="#">Edit</a></li> -->
								</ul>

								<div class="post-content">
									<p><?php echo $get_record->description; ?></p>

									<?php if($get_record->blockquote) : ?>
										<blockquote>
											<?php echo $get_record->blockquote; ?>
										</blockquote>
									<?php endif; ?>

									<p>
										<?php echo $get_record->description_2; ?>
									</p>
								</div><!-- /.post-content -->
							</div>
						</div><!-- /.col-md-8 -->

						<div class="col-md-4">
							<aside class="sidbar">
								<div class="widget widget-resent-post">
									<h3 class="widget-title">Recent Post</h3>

									<ul class="widget-post">
										<?php foreach($get_data as $data) : ?>
											<li>
												<div class="post">
													<a href="<?php echo base_url() ?>view_blog/<?php echo $data->id; ?>">
														<img src="<?php echo base_url(); ?>uploads/blogs/<?php echo $data->upload_file; ?>" alt="" class="feature-image">
													</a>

													<div class="content">
														<h4 class="post-title">
															<a href="<?php echo base_url() ?>view_blog/<?php echo $data->id; ?>"><?php echo $data->blog_name; ?></a>
														</h4>	

														<span class="post-date"><?php echo date('d, M Y', strtotime($get_record->created_at)); ?></span>
													</div>
												</div>
											</li>
										<?php endforeach; ?>
									</ul>
								</div>
							</aside>
						</div><!-- /.col-md-4 -->
					</div><!-- /.row -->
				</div><!-- /.container -->
			</div><!-- /.blog-single -->
	
		<div style="margin-bottom:50px">&nbsp;</div>
	<!-- end -->
	</div>
	




<?php include(APPPATH."views/web/footer.php"); ?>