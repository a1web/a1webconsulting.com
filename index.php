<?php 
 	set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
	include "global.php";
	
	$page_title = $site_name." - True Internet Consultants";
	$page_description = "Web consulting for two decades. Our team is 105 years of combined experience in media, marketing, SEO, web design, and e-commerce. A1 Web Consulting can solve your Internet ideas. BBB-accredited. Staff have many accolades and certifications.";
	$page_keywords = "web consulting,internet consultants";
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
            	<?php include "banner.php" ?>
                <div class="col588 colmarg">
                <h1>Welcome to A1 Web Consulting</h1>
                <h2>Experienced Enterprise-level Professionals</h2>
                <p>True Internet Consultants, masters in architecting highly-trafficked websites.</p>
                                    
                <h2>Trust Our Consultants with Your Internet Ideas and Challenges</h2>
                <div>
                    <ul>
                        <li>Position your website to be top-ranking</li>
                        <li>Refine your website design to be engaging</li>
                        <li>Increase profitability click-through rates from PPC campaigns</li>
                        <li>Develop strong conversion rates</li>
                        <li>Expert web statistics analysis</li>
                    </ul>
                </div>
                <p> </p>
                <h2>Ready?</h2>
               	<p>Schedule an appointment with a web consultant today at <b>(877) GO A1 WEB</b>.</p>
                <p>If hiring a web consultant is out of your budget, consider using our <a href="http://www.goa1web.com/" title="Internet Marketing Service by Go A1 Web">internet marketing service</a> at <a href="http://www.goa1web.com/" title="Go A1 Web">goa1web.com</a>.</p>
                </div>
				<?php include "right-nav.php"; ?>
                <br class="clear" />
            </div>
        </div>            
		<div id="footer_container">
			<?php include "footer.php" ?>
		</div>
    </div>
</div>
<?php include "google-analytics.php" ?>
 

