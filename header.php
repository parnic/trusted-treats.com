<?
function endsWith($haystack, $needle) {
    // search forward starting from end minus needle length characters
    return $needle === "" || (($temp = strlen($haystack) - strlen($needle)) >= 0 && strpos($haystack, $needle, $temp) !== false);
}
?>
<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js"> <!--<![endif]-->
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
        <title>Trusted Treats</title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0, user-scalable=0">
		<meta name="apple-mobile-web-app-capable" content="yes">
		<meta name="apple-mobile-web-app-status-bar-style" content="black">

		<meta name="format-detection" content="telephone=no">

        <link rel="stylesheet" href="styles.css">

        <script src="js/modernizr-2.6.2.min.js"></script>
    </head>
    <body<?if ($showBanner) echo " class=\"home\"";?>>
    	<div id="wrapper_content">
	        <!--[if lt IE 7]>
	            <p class="chromeframe">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> or <a href="http://www.google.com/chromeframe/?redirect=true">activate Google Chrome Frame</a> to improve your experience.</p>
	        <![endif]-->
<?
if ($showBanner)
{
?>
		<div id="home_header">
			<div class="slider-banner">
				<ul class="slides">
					<li class="slide" style="background-image:url(images/pic_home_tt_01.jpg);">
						<div class="info">
							<img src="images/logo-tt-boldwhite-RGB-350.png"/>
						</div>
					</li>
				</ul>
			</div>
<?
}
?>
			<div class="wrapper">
			        <header>
			        	<a id="logo" class="ir">Website</a>
			        	<ul class="socials">
			        		<li><a target="_blank" href="https://twitter.com/trustedtreats" class="ir twitter">twitter</a></li>
			        		<li><a target="_blank" href="https://www.facebook.com/trustedtreat" class="ir facebook">facebook</a></li>
			        		<li><a target="_blank" href="https://www.instagram.com/trustedtreats" class="ir instagram">instagram</a></li>
			        	</ul>
			        </header>
		        </div><!-- /wrapper -->
			<div id="menu">
				<div class="wrapper">
					<div id="menu_trigger" class="mobile">menu</div>
						<nav>
				        		<ul>
				        			<li><a href="index.php">Home</a></li>
								<li<? if(endsWith($_SERVER["PHP_SELF"],"/cakes.php")) echo " class='active'"?>><a href="cakes.php">Cakes</a></li>
<!--								<li><a href="pricing.html">Pricing</a></li>
-->
								<li<? if(endsWith($_SERVER["PHP_SELF"],"/about.php")) echo " class='active'"?>><a href="about.php">About Us</a></li>
								<li<? if(endsWith($_SERVER["PHP_SELF"],"/contact.php")) echo " class='active'"?>><a href="contact.php">Contact Us</a></li>
								<li<? if(endsWith($_SERVER["PHP_SELF"],"/disclaimer.php")) echo " class='active'"?>><a href="disclaimer.php">Allergy Disclaimer</a></li>
<!--
								<li>
									<a href="shortcodes-with-sidebar.html">Other Pages <span class="drops"></span></a>
									<div class="drop">
										<div class="top"></div>
										<ul>
											<li><a href="process.html">Our Process</a></li>
											<li>
												<a href="shortcodes-full-width.html">Full Width & Shortcodes <span class="drops"></span></a>
												<div class="drop">
													<ul>
														<li><a href="shortcodes-full-width.html">Buttons</a></li>
														<li><a href="shortcodes-full-width.html">Tabs & Toggles</a></li>
														<li><a href="shortcodes-full-width.html">Alerts</a></li>
														<li class="last"><a href="shortcodes-full-width.html">Columns</a></li>
													</ul>
												</div>
											</li>
											<li class="last"><a href="404.html">404 Page</a></li>
										</ul>
									</div>
								</li>
								<li><a href="contact.html">Contact Us</a></li>
-->
				        		</ul>
				        	</nav>
<!--			        	<div class="search">
			        		<form method="post" action="#" id="search_form">
			        			<fieldset>
		        				<input type="text" id="search_text" placeholder="Search">
		        				<input type="submit" value="GO" id="search_submit">
		        				<p class="btn_search">search</p>
			        			</fieldset>
			        		</form>
			        	</div>
-->
				        	<div class="clearfix"></div>
					</div><!-- /wrapper -->
				</div><!-- /menu -->
<?
if ($showBanner)
{
?>
	        </div><!-- /home_header -->
<?
}
?>
