<script src="js/sweetalert.min.js"></script>
<link rel="stylesheet" type="text/css" href="css/sweetalert.css">

<div class="general-fade"></div>

<div class="general-result"></div>

<div class="footer-container">
<div class="footer-wrapper">
<div class="footer container">

<div class="col-sm-4 nav-link share">
<div class="title btn">CONTACT US</div>
<p><a href="mailto:<?php echo $gen_email; ?>"><b>Email:</b> <?php echo $gen_email; ?></a></p>
<p><a href="tel:<?php echo $gen_phone; ?>"><b>Phone:</b> <?php echo $gen_phone; ?></a></p>
<p><b>Contact Office:</b> 246 TORMUSK Road, Glasgow G45 ODJ, UK</p>
</div>

<div class="col-sm-4 nav-link">
<div class="title btn">QUICK LINKS</div>
<a href="<?php directory(); ?>" class="<?php echo current_page("index"); ?>"><i class="fa fa-home" aria-hidden="true"></i> Home</a>
<a href="about/" class="<?php echo current_page("about"); ?>"><i class="fa fa-university" aria-hidden="true"></i> About Us</a>
<a href="services/" class="<?php echo current_page("services"); ?>"><i class="fa fa-cogs" aria-hidden="true"></i> Our Services</a>
<a href="contact/" class="<?php echo current_page("contact"); ?>"><i class="fa fa-phone" aria-hidden="true"></i> Contact Us</a>
</div>

<div class="col-sm-4 subscribe">
<div class="title btn">ABOUT US</div>
<p><b><?php echo $full_gen_name; ?></b> was registered in Glasgow, United Kingdom, as a sole proprietorship to provide quality cleaning services in 2023. <a class="read-more" href="about/">Read more...</a></p>
<div class="footer-social">
<a href="javascript:void(0);" title="Facebook" class="fa fa-facebook btn" target="_blank"></a>
<a href="javascript:void(0);" title="Twitter" class="fa fa-twitter btn"></a>
<a href="javascript:void(0);" title="Google +" class="fa fa-google-plus btn"></a>
<a href="javascript:void(0);" title="Pinterest" class="fa fa-pinterest-p btn"></a>
<a href="javascript:void(0);" title="Instagram" class="fa fa-instagram btn"></a>
</div>
</div>

</div>
</div>
</div>

<div class="copyright">Copyright &copy; <?php echo date("Y") . " " . $full_gen_name; ?>. All Rights Reserved.<br />Developed by: <a href="http://reliancewisdom.com" target="_blank">Reliance Wisdom Digital.</a></div>

<script type="text/javascript" src="js/general.js"></script>
<script src="js/general-form.js"></script>
</body>
<?php
detectCurrUserBrowser('</td></tr></table>','',7); ?>
</html>