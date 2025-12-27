<?php 
	set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
	include "global.php";
	
	$page_title = "Pensacola Web Consulting | Pensacola Internet Marketing | Pensacola Web Design - ".$site_name;
	$page_description = "";
	$page_keywords = "pensacola web consulting,pensacola internet marketing,pensacola web design";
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
                        <li class="omega"><a href="/locations/pensacola-fl/" title="<?php echo $site_name; ?> Pensacola Florida">Pensacola</a></li>
                    </ul>
                </div>

<img src="/assets/images/banner/pensacola-web-consulting.jpg" alt="Pensacola Beach Ball" />

<h1>A1 Web Consulting - Pensacola Office</h1>

<h2>Pensacola Web Consulting</h2>
<p></p>

<h2>Pensacola Internet Marketing</h2>
<p></p>

<h2>Pensacola E-Commerce Consulting </h2>
<p></p>

<h2>Pensacola Web Design</h2>
<p></p>

<h2>Pensacola Web Hosting</h2>
<p>Disaster Plans, Category 4 and Category 5 hurricanes pounding our Gulf Coast causing power outages and Internet service disruptions.</p>

<h2>Pensacola Professional Photography</h2>
<p>Our staff photographer is <a href="http://www.bethanylaurenphotography.com/" title="Professional Photographer in Pensacola">Bethany Lauren</a> who we have worked with for years.</p>

<h2>On a tight budget?</h2>
<p>This is a web consultancy. If you are working on a budget, we encourage you to take advantage of our affordable <a href="http://www.goa1web.com/">internet marketing service</a> at <a href="http://www.goa1web.com/">goa1web.com</a> where you can get a great <a href="http://www.goa1web.com/">website design in Pensacola</a> that draws in local web traffic.</p>

<h2>Location</h2>
<p><address>25 E. Wright Street, Pensacola, FL 32501</address>
(850) 417-7035<br />
By appointment only.</p>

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