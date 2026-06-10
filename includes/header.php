<?php
// Date in the past
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
header("Cache-Control: no-cache");
header("Pragma: no-cache");

ini_set("session.cookie_lifetime", 604800);
ini_set("session.gc_maxlifetime", 604800);
session_start();

require_once("includes/functions.php");

require_once("mobile-detect.php");
$detect = new Mobile_Detect;

function detectCurrUserBrowser($a,$b,$c){
$msie = stripos($_SERVER["HTTP_USER_AGENT"], "msie") ? true : false;
if($msie){
$msiePosition = stripos($_SERVER["HTTP_USER_AGENT"], "msie");
$msiePositionNew = $msiePosition+5;
$versionNumber = substr($_SERVER["HTTP_USER_AGENT"],$msiePositionNew,1);
if($versionNumber <= $c){
echo $a;
}
else{
echo $b;
}
}
else{
echo $b;
}
}

$captured_title = basename($_SERVER["PHP_SELF"],".php");
$page_title = title_link($captured_title);
?>

<!DOCTYPE html>
<html lang="en-US" dir="ltr">
<head>
<?php include_once("analyticstracking.php"); ?>
<base href="<?php directory(); ?>" target="_top">
<meta charset="UTF-8" />
<meta name="description" content="<?php echo $page_title . " | " . $full_gen_name; ?>, <?php echo $domain; ?>"/>
<meta name="robots" content="noodp"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
<meta name="apple-mobile-web-app-capable" content="yes">
<title><?php echo $page_title . " | " . $full_gen_name; ?></title>

<meta name="keywords" content="<?php echo $domain; ?>, <?php echo $full_gen_name; ?>, <?php echo $page_title; ?>"/>
<meta property="og:url" content="<?php echo $actual_link; ?>" /> 
<meta property="og:type" content="website" />
<meta property="og:title" content="<?php echo $page_title . " | " . $full_gen_name; ?>" /> 
<meta property="og:description" content="<?php echo $page_title . " | " . $full_gen_name; ?>, <?php echo $domain; ?>" /> 
<meta property="og:image" content="<?php directory(); echo new_version("{$images}logos/tc-domestic-general-logo.png"); ?>" />
<meta property="og:image:type" content="image/jpg" />
<meta property="og:image:width" content="170" />
<meta property="og:image:height" content="141" />

<link rel="shortcut icon" href="<?php echo $images; ?>favicon.png"/>
<link type="text/css" rel="stylesheet" href="css/bootstrap.css" />
<link type="text/css" rel="stylesheet" href="css/font-awesome.css" />
<link type="text/css" rel="stylesheet" href="<?php echo new_version("css/style.css"); ?>" />
<link type="text/css" rel="stylesheet" href="css/owl.carousel.css" />
<link rel="stylesheet" href="css/jquery-ui.css">
<link rel="stylesheet" href="css/select2.min.css">
<script src="js/jquery.js" type="text/javascript"></script>
<script src="js/bootstrap.min.js" type="text/javascript"></script>
<script src="js/owl.carousel.js"></script>
<script src="js/jquery-ui.js"></script>
<script src="js/select2.min.js"></script>
<style>
<!--
.shadow{
background:#fff;
text-align:center;
padding:5px;
}
.home-body-wrapper .container{
min-height:465px;
}
-->
</style>

</head>
<?php detectCurrUserBrowser('<table width="100%"><tr><td>','',7); ?>
<body>

<div class="header-wrapper header-wrapper1" id="bodyDiv">
<div class="header header1">
<ul class="top-ul" style="float:left;">
<li><a><i class="fa fa-map-marker" aria-hidden="true"></i> 246 TORMUSK Road, Glasgow G45 ODJ, UK</a></li>
</ul>
<ul class="top-ul">
<li><a href="mailto:<?php echo $gen_email; ?>"><i class="fa fa-envelope" aria-hidden="true"></i> <?php echo $gen_email; ?></a></li>
<li style="padding:5px;">|</li>
<li><a href="tel:<?php echo $gen_phone; ?>"><i class="fa fa-phone" aria-hidden="true"></i> <?php echo $gen_phone; ?></a></li>
</ul>
</div>
</div>

<div class="header-wrapper header-wrapper2"  id="bodyDiv">
<div class="header header2">

<a href="<?php directory(); ?>" class="logo-link float-left"><img src="<?php echo new_version("{$images}logos/tc-domestic-logo.png"); ?>"></a>

<button class="collapse"><span></span><span></span><span></span></button>
<ul class="main-list">
<li><a href="about/" class="<?php echo current_page("about"); ?>">About Us</a></li>
<li><a href="services/" class="<?php echo current_page("services"); ?>">Our Services</a></li>
<li><a href="contact/" class="<?php echo current_page("contact"); ?>">Contact</a></li>
</ul>
</div>
</div>