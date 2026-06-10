<?php
// Date in the past
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
header("Cache-Control: no-cache");
header("Pragma: no-cache");
//header("HTTP/1.0 204 No Content"); 

ini_set("session.cookie_lifetime", 604800);
ini_set("session.gc_maxlifetime", 604800);
session_start();

error_reporting(E_ALL); ini_set('display_errors', 1);

require_once("includes/functions.php");

require_once("includes/mobile-detect.php");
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

$det_cat_slug = "";
?>

<!DOCTYPE html>
<html lang="en-US" dir="ltr">
<head>
<?php include_once("includes/analyticstracking.php"); ?>

<base href="<?php directory(); ?>" target="_top">
<meta charset="UTF-8" />
<meta name="description" content="<?php echo "{$full_gen_name} {$domain}"; ?>"/>
<meta name="robots" content="noodp"/>
<meta name="keywords" content="<?php echo $domain; ?>, <?php echo $full_gen_name; ?>"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
<meta name="apple-mobile-web-app-capable" content="yes">
<title><?php echo $full_gen_name; ?></title>

<meta property="og:site_name" content="<?php echo $full_gen_name; ?>"/>
<meta property="og:locale" content="en_US"/>
<meta property="og:url" content="<?php directory(); ?>" /> 
<meta property="og:type" content="website" />
<meta property="og:title" content="<?php echo $full_gen_name; ?>" /> 
<meta property="og:description" content="<?php echo "{$full_gen_name} {$domain}"; ?>" /> 
<meta property="og:image" content="<?php directory(); echo new_version("{$images}logos/tc-domestic-general-logo.png"); ?>" />
<meta property="og:image:type" content="image/jpg" />
<meta property="og:image:width" content="210" />
<meta property="og:image:height" content="210" />

<link rel="shortcut icon" href="<?php echo $images; ?>favicon.png"/>
<link type="text/css" rel="stylesheet" href="css/bootstrap.css" />
<link type="text/css" rel="stylesheet" href="css/font-awesome.css" />
<link type="text/css" rel="stylesheet" href="<?php echo new_version("css/style.css"); ?>" />
<link type="text/css" rel="stylesheet" href="css/owl.carousel.css" />
<script src="js/jquery.js" type="text/javascript"></script>
<script src="js/bootstrap.min.js" type="text/javascript"></script>
<script src="js/owl.carousel.js"></script>
<script src="sliderengine/amazingslider.js"></script>
<link rel="stylesheet" type="text/css" href="sliderengine/amazingslider.css">
<script src="sliderengine/initslider.js"></script>

<style>
<!--
.shadow{
background:#fff;
text-align:center;
}

#owl-content .item{
  margin: 15px;
  border:1px solid #eee;
}
#owl-content .item img{
  display: block;
  width: 100%;
  height: auto;
}
#owl-content .item div:not(.cat-div){
padding:10px;
background:#fbfbfb;
}
#owl-content .item div span{
padding:10px;
padding-left:0px;
padding-right:0px;
font-size:18px;
font-weight:bold;
float:left;
}
#owl-content .item div a.btn{
float:right;
font-size:16px;
}
@media(max-width:600px){
#owl-content .item{
  margin: 5px;
}
}

.transition {
    -webkit-transform: scale(1.3); 
    -moz-transform: scale(1.3);
    -o-transform: scale(1.3);
    transform: scale(1.3);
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

<div class="header-wrapper header-wrapper2" id="bodyDiv">
<div class="header header2">

<a href="<?php directory(); ?>" class="logo-link float-left"><img src="<?php echo new_version("{$images}logos/tc-domestic-logo.png"); ?>"></a>

<button class="collapse"><span></span><span></span><span></span></button>
<ul class="main-list">
<li><a href="about/">About Us</a></li>
<li><a href="services/">Our Services</a></li>
<li><a href="contact/">Contact</a></li>
</ul>
</div>
</div>

<div class="home-body-wrapper"> 
<div class="container">

<script src="sliderengine/amazingslider.js"></script>
<link rel="stylesheet" type="text/css" href="sliderengine/amazingslider-1.css">
<script src="sliderengine/initslider-2.js"></script>

<div id="amazingslider-wrapper-1" style="display:block;position:relative;max-width:1400px;margin:0px auto 10px; max-height:550px;">
<div id="amazingslider-1" style="display:block;position:relative;margin:0 auto;">
<ul class="amazingslider-slides" style="list-style:none;"> 
<li><img src="<?php echo new_version("{$images}slides/slide-3.jpg"); ?>" alt="After Party Cleaning"></li>
<li><img src="<?php echo new_version("{$images}slides/slide-1.jpg"); ?>" alt="Domestic Cleaning"></li>
<li><img src="<?php echo new_version("{$images}slides/slide-2.jpg"); ?>" alt="Office Cleaning"></li>
</ul>
</div>
</div>

<h1 class="align-center general-header">TC Domestic Cleaning and <span>Commercial Services</span></h1>

<p><b><?php echo $full_gen_name; ?></b> was registered in Glasgow, United Kingdom, as a sole proprietorship to provide quality cleaning services in 2023. It commenced operation in August, 2023 and has grown to become one of the best cleaning service providers in Glasgow.</p>

<p>Its scope of operation is not limited but expanded to outside Glasgow. Services rendered outside of Glasgow come with additional charge in mileages.</p>

<div>
<a href="about/" class="float-right read-content">Read more ...</a>
</div>

</div>
</div>
<div class="home-body-wrapper" style="background:#f5f5f5; padding-top:30px; padding-bottom:20px;"> 
<div class="container">

<h1 class="align-center general-header">Our <span>Core Value</span></h1>

<div id="owl-content" class="owl-carousel"> 
<div class="item shadow <?php echo det_browser("fly"); ?>">
<div class="cat-div"><a href="about/"><img src="<?php echo new_version("{$images}grids/about.jpg"); ?>" alt=""></a></div>
<div><a href="about/" class="btn gen-btn"><i class="fa fa-users" aria-hidden="true"></i> About Us</a></div>
</div>
<div class="item shadow <?php echo det_browser("fly"); ?>">
<div class="cat-div"><a href="services/"><img src="<?php echo new_version("{$images}grids/service.jpg"); ?>" alt=""></a></div>
<div><a href="services/" class="btn gen-btn"><i class="fa fa-cogs" aria-hidden="true"></i> Our Services</a></div>
</div>
<div class="item shadow <?php echo det_browser("fly"); ?>">
<div class="cat-div"><a href="contact/"><img src="<?php echo new_version("{$images}grids/contact.jpg"); ?>" alt=""></a></div>
<div><a href="contact/" class="btn gen-btn"><i class="fa fa-envelope" aria-hidden="true"></i> Contact Us</a></div>
</div>
</div>

</div>
</div>

<script>
<!--
$(document).ready(function () {

$("#owl-content").owlCarousel({
autoPlay: 3000,
items : 3,
itemsDesktop : [1199,3],
itemsDesktopSmall : [979,2],
itemsTablet : [540,1]
});

//Zoom effect
$(".item img").hover(function() {
	$(this).addClass("transition");
}, function() {
	$(this).removeClass("transition");
});

//////////////////////////////////////////

});

//-->
</script>

<?php require_once("includes/footer.php"); ?>