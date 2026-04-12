<?php include(APPPATH."views/web/header.php"); ?>



	
	
	<!-- <div class="tradermainwork" style="min-height:300px"> -->
	<div class="tradermainwork" style="min-height:300px;margin-top: 150px">
		<!-- <h2>Blog</h2> -->
		<!-- start -->
		<div class="container">

			<?php //dd(htmlentities($get_record[1]->description));
			foreach($get_record as $val) : ?>
				<div class="well">
				    <div class="media">
				      	<a class="pull-left" href="<?php echo base_url(); ?>view_blog/<?php echo $val->id; ?>">
				    		<img width="200" class="media-object" src="<?php echo base_url() ?>uploads/blogs/<?php echo $val->upload_file; ?>">
				  		</a>
				  		<div class="media-body">
				          <p class="text-right" style="font-weight:bold;font-size:16px;padding-top:5px;"><a href="<?php echo base_url() ?>view_blog/<?php echo $val->id; ?>"><?php echo $val->blog_name; ?></a></p>
				          <p style="text-decoration:justify;font-size:12px;margin-top:-20px">
					          <?php
						          $desc=strip_tags($val->description);
						          echo substr($desc, 0, 320);
						          ?>
					          .......................... (<a href="<?php echo base_url() ?>view_blog/<?php echo $val->id; ?>">Read More</a>)
				          </p>
				       </div>
				    </div>
				</div>
			<?php endforeach; ?>
		</div>
	
		<div style="margin-bottom:50px">&nbsp;</div>
	<!-- end -->
	</div>
	




<?php include(APPPATH."views/web/footer.php"); ?>