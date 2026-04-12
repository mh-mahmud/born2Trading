<?php include(APPPATH."views/web/header.php"); ?>
<style>
	<style>
	body {
		background: #fafafa;
	}

	.faq-page {
		padding: 100px 0;
	}

	.menu-title {
		font-size: 18px;
		font-weight: 600;
		color: #27323d;
		margin-top: 0;
	}

	.faq-menu {
		margin: 0;
		padding: 0;
		list-style: none;
	}

	.faq-menu a {
		padding: 12px 15px;
		border-radius: 5px;
		color: #27323d;
		display: block;
		font-size: 14px;
		line-height: 24px;
		text-decoration: none;
		transition: all 0.3s ease-in-out;

	}

	.faq-menu a:hover, .faq-menu a.active {
		background: #ff8623;
		color: #fff;
	}

	.article-page {
		marginp: 20px;
		padding: 0;
		list-style: none;
	}

	.article-page li a {
		display: inline-block;
		color: #ff8623;
		line-height: 40px;
	}

	.article-page li a:hover {
		text-decoration: underline;
	}

	.faq-content h2 {
		font-size: 30px;
		font-weight: 700;
		color: #000;
		margin: 0 0 50px;
	}

	.faq-content p {
		font-size: 16px;
		line-height: 24px;
		margin-bottom: 20px;
	}

	.faq-social-link {
		margin-bottom: 40px;
		padding: 0;
		list-style: none;
	}

	.faq-social-link li {
		display: inline-block;
	}

	.faq-social-link li a {
		display: inline-block;
		height: 35px;
		width: 35px;
		border-radius: 50%;
		border: 1px solid #ff8623;
		color: #ff8623;
		transition: all 0.3s ease-in-out;
		text-align: center;
		line-height: 35px;
	}

	.faq-social-link li a:hover {
		background: #ff8623;
		color: #fff;
		
	}

	.faq-footer {
		text-align: center;
	}

	.article-body .contents {
		margin-bottom: 20px;
	}

	.article-body .contents  h3 {
		font-size: 20px;
		font-weight: 600;
		padding:0 0 10px;
		margin:0px;
	}

	.article-body .contents img {
		width: 100%;
		margin-top:20px
	}
	
	.mainLeft {
    float: left;
    border: 1px solid #ccc;
	z-index:1111;
	position:relative;
	margin-bottom:20px;
}

/* Style the buttons inside the tab */
.mainLeft{	width:100%;}
.tab button {
    display: block;
    background-color: inherit;
    color: black;
    padding:12px 16px;
    width: 100%;
    border: none;
    outline: none;
    text-align: left;
    cursor: pointer;
    transition: 0.3s;
    font-size: 16px;
	border-bottom:1px solid #ddd;
}

/* Change background color of buttons on hover */
.tab button:hover {
    background-color: #ddd;
}

/* Create an active/current "tab button" class */
.tab button.active {
    background-color: #ff8623;
	color:#fff;
}

/* Style the tab content */
.tabcontent {
    float: left;
    width: 100%;
}

</style>


	<div class="faq-page">
		<div class="container">
			<div class="row">
				<div class="col-md-4">

					<!-- <h3 class="menu-title">Articles in this section</h3>
					
					<ul class="faq-menu">
						<li><a href="faq-one.html" class="active">Updated Platform Connection Instructions</a></li>
						<li><a href="faq-two.html">Why can't I log in?</a></li>
					</ul> -->
					
					
					<h3 class="menu-title">Articles in this section</h3>
					<div class="tab mainLeft">
						<!-- <button class="tablinks" onclick="openCity(event, 'London')" id="defaultOpen">Updated Platform Connection Instructions</button> -->
						<!-- <button class="tablinks" onclick="openCity(event, 'Paris')">Why can't I log in?</button> -->
						<!-- <button class="tablinks" onclick="openCity(event, 'Paris')">lorem ipsum</button> -->
						<?php $i=1; foreach($get_data as $val) : ?>
							<button class="tablinks" onclick="openCity(event, 'faq_<?php echo $val->id ?>')" id=<?php echo ($i==1) ? "defaultOpen" : ""; ?>><?php echo $val->question; ?></button>
						<?php $i++; endforeach; ?>
					</div>
				</div>

				<div class="col-md-8">
					<div class="faq-content">
						<h2>Frequently Ask Question</h2>

						

						<?php foreach($get_data as $val) : ?>
							<div id="faq_<?php echo $val->id ?>" class="tabcontent">
								<div class="contents">
									<?php echo $val->answer; ?>
								</div>
						
							</div>
						<?php endforeach; ?>
				

					</div><!-- /.faq-content -->
				</div><!-- /.col-md-9 -->
				
				
				
			</div><!-- /.row -->
		</div><!-- /.container -->
	</div><!-- /.faq-page -->
	
	
	
<script>
	function openCity(evt, cityName) {
		var i, tabcontent, tablinks;
		tabcontent = document.getElementsByClassName("tabcontent");
		for (i = 0; i < tabcontent.length; i++) {
			tabcontent[i].style.display = "none";
		}
		tablinks = document.getElementsByClassName("tablinks");
		for (i = 0; i < tablinks.length; i++) {
			tablinks[i].className = tablinks[i].className.replace(" active", "");
		}
		document.getElementById(cityName).style.display = "block";
		evt.currentTarget.className += " active";
	}
	
	// Get the element with id="defaultOpen" and click on it
	document.getElementById("defaultOpen").click();
</script>

<?php include(APPPATH."views/web/footer.php"); ?>