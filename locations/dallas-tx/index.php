<?php 
	set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
	include "global.php";
	
	$page_title = "Dallas Web Consulting | Dallas Internet Marketing | Dallas Web Design - ".$site_name;
	$page_description = "";
	$page_keywords = "dallas web consulting,dallas internet marketing,dallas web design";
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title><?php echo $page_title; ?></title>
	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<meta name="keywords" content="<?php echo $page_keywords; ?>" />
	<meta name="description" content="<?php echo $page_description; ?>" />
	<meta name="author" content="<?php echo $site_author; ?>" />
	<link rel="shortcut icon" href="<?php echo $site_favicon; ?>" type="image/x-icon" />
	<link type="text/css" rel="Stylesheet" href="/assets/styles/<?php echo $site_key; ?>.css" />
</head>
<body>
<div id="wrapper_container">
	<div id="wrapper">
		<div id="header_container">
        	<?php include "header.php" ?>
		</div>
        <div id="content_container">
          	<div id="content">
            	<div id="breadcrumb">
            		<ul>
                    	<li class="alpha"><a href="/" title="<?php echo $site_name; ?>"><?php echo $site_name; ?></a></li>
                        <li class="beta"><a href="/locations/" title="Locations of <?php echo $site_name; ?>">Locations</a></li>
                        <li class="omega"><a href="/locations/dallas-tx/" title="<?php echo $site_name; ?> Dallas Texas">Dallas</a></li>
                    </ul>
                </div>

<img src="/assets/images/banner/dallas-web-consulting.jpg" alt="Dallas Skyscraper Under Construction" />

<h1>A1 Web Consulting - Dallas Office</h1>

<h2>Dallas Web Consulting</h2>
<p></p>

<h2>Dallas Internet Marketing</h2>
<p></p>

<h2>Dallas E-Commerce Consulting </h2>
<p></p>

<h2>Dallas Web Design</h2>
<p></p>

<h2>Dallas Web Hosting</h2>
<p>Disaster Plans for severe weather conditions causing power outages and Internet service disruptions.</p>

<h2>Dallas Professional Photography</h2>
<p>Our staff photographer is <a href="http://www.photographerindallas.com/" title="Dallas Photographer">Katie Jane</a> whose craft has carried her from coast-to-coast.</p>

<h2>On a tight budget?</h2>
<p>This is a web consultancy. If you are working on a budget, we encourage you to take advantage of our affordable <a href="http://www.goa1web.com/">internet marketing service</a> at <a href="http://www.goa1web.com/">goa1web.com</a> where you can get a great <a href="http://www.goa1web.com/">website design in Dallas</a> that draws in local web traffic.</p>

                <br class="clear" />
            </div>
        </div>            
		<div id="footer_container">
			<?php include "footer.php" ?>
		</div>
    </div>
</div>
<?php include "google-analytics.php" ?>
</body></html>