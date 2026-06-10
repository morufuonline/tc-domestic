<?php require_once("includes/header.php"); ?>

<style>
<!--
.home-body *:not(.body-header){
text-align:left;
}
.home-body .align-center{
text-align:center;
}
.home-body ul{
list-style:disc;
margin-left:20px;
}
.home-body ol{
margin-left:20px;
}
.shadow{
margin-bottom:5px;
}
.shadow .help-question{
padding:10px;
background:#ddd;
color:#000;
font-size:18px;
font-weight:900;
cursor:pointer;
}
.shadow .help-question *{
color:#000;
}
.shadow .current, .shadow .current *{
background:#333;
color:#fff;
}
.shadow .help-answer{
padding:10px;
display:none;
}
.shadow .help-answer span{
color:#963;
font-weight:900;
}
.shadow .help-answer a{
color:#f11;
}
.shadow .help-answer a:hover{
text-decoration:underline;
}
-->
</style>

<div class="home-body-wrapper"> 
<div class="container">

<h1 class="body-header"><div>Our Services</div></h1>

<div class="general-help-group">

<div class="col-md-12">
<div class="shadow">
<div class="help-question" id="qs3"><i class="fa fa-plus"></i> Domestic/House Cleaning</div>
<div class="help-answer login-form" id="qs3-div">  
<table class="table table-striped table-hover">
<tbody>
<tr><th>One off</th><td>From <span>&#163;16</span> (per hour)</td></tr>
<tr><th>Ongoing</th><td>From <span>&#163;15</span> (per hour)</td></tr>
</tbody>
</table>
<p><b>Please note:</b> Cleaning Equipment (Hoover, Mop and Bucket) would be provided by you.</p>
<form action="contact/" method="post" runat="server" class="align-center" autocomplete="off" enctype="multipart/form-data"><input type="hidden" name="subject" value="Domestic/House Cleaning"><button type="submit" class="btn gen-btn"><i class="fa fa-send"></i> Book now</button></form>
</div>
</div>
</div>

<div class="col-md-12">
<div class="shadow">
<div class="help-question" id="qs2"><i class="fa fa-plus"></i> Office Cleaning</div>
<div class="help-answer login-form" id="qs2-div">  
<table class="table table-striped table-hover">
<tbody>
<tr><th>Office Cleaning</th><td>From <span>&#163;15</span> (per hour)</td></tr>
</tbody>
</table>
<form action="contact/" method="post" runat="server" class="align-center" autocomplete="off" enctype="multipart/form-data"><input type="hidden" name="subject" value="Office Cleaning"><button type="submit" class="btn gen-btn"><i class="fa fa-send"></i> Book now</button></form>
</div>
</div>
</div>

<div class="col-md-12">
<div class="shadow">
<div class="help-question current" id="qs1"><i class="fa fa-plus"></i> End Of Tenancy</div>
<div class="help-answer login-form" id="qs1-div" style="display:block;">  
<table class="table table-striped table-hover">
<tbody>
<tr><th>Studio Flat</th><td>From <span>&#163;79</span></td></tr>
<tr><th>One Bedroom Property</th><td>From <span>&#163;99</span></td></tr>
<tr><th>Two Bedroom Property</th><td>From <span>&#163;124</span></td></tr>
<tr><th>Three Bedroom Property</th><td>From <span>&#163;174</span></td></tr>
<tr><th>Four Bedroom Property</th><td>From <span>&#163;199</span></td></tr>
</tbody>
</table>
<form action="contact/" method="post" runat="server" class="align-center" autocomplete="off" enctype="multipart/form-data"><input type="hidden" name="subject" value="End Of Tenancy"><button type="submit" class="btn gen-btn"><i class="fa fa-send"></i> Book now</button></form>
</div>
</div>
</div>

<div class="col-md-12">
<div class="shadow">
<div class="help-question" id="qs4"><i class="fa fa-plus"></i> After Party Cleaning</div>
<div class="help-answer login-form" id="qs4-div">  
<table class="table table-striped table-hover">
<tbody>
<tr><th>After Party Cleaning</th><td><span>&#163;16</span> (per hour)</td></tr>
</tbody>
</table>
<p><b>Please note:</b> We would be the one to provide Cleaning Equipment (Hoover, Mop and Bucket)</p>
<form action="contact/" method="post" runat="server" class="align-center" autocomplete="off" enctype="multipart/form-data"><input type="hidden" name="subject" value="After Party Cleaning"><button type="submit" class="btn gen-btn"><i class="fa fa-send"></i> Book now</button></form>
</div>
</div>
</div>

</div>

<br><br>
<p>For further questions, feel free to contact us <a href="contact/" style="color:#f11;">HERE</a> or send a mail at <a href="mailto:<?php echo $gen_email; ?>" style="color:#f11;"><?php echo $gen_email; ?></a>, we will reply you within 24 hours.</p>
<br><br>

</div>
</div>

<script>
<!--
$(document).ready(function(){
////////////////////////////////////////////////////
$(".general-help-group .help-question").click(function(){
var this_id = $(this).attr("id");
var sub_id = this_id + "-div";

$(".general-help-group .help-question:not(#" + this_id + ")").removeClass("current");
$(this).addClass("current");
$(".general-help-group .help-answer:not(#" + sub_id + ")").hide("slow");
$("#" + sub_id).show("slow");

});
//////////////////////////////////////////
});
//-->
</script>

<?php require_once("includes/footer.php"); ?>