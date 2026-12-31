<?php include_once "header.php"; ?>

<?php if(!$member_id) { $member_id = test ; } ?>


<!---------- 아코디언 ------------>
<script type="text/javascript" src="lib/jquery-1.2.2.pack.js"></script>
<script type="text/javascript" src="lib/ddaccordion.js"></script>

<style type="text/css">
.mypets{ /*header of 1st demo*/
cursor: hand;
cursor: pointer;
padding: 2px 5px;
border: 0px solid gray;
background: #E1E1E1;
}

.openpet{ /*class added to contents of 1st demo when they are open*/
background: yellow;
}

.technology{ /*header of 2nd demo*/
cursor: hand;
cursor: pointer;
font: 13px gulim;
margin: 10px 0;
}


.openlanguage{ /*class added to contents of 2nd demo when they are open*/
color: green;
}

.closedlanguage{ /*class added to contents of 2nd demo when they are closed*/
color: red;
}

</style>

<script type="text/javascript">

//Initialize first demo:
ddaccordion.init({
	headerclass: "mypets", //Shared CSS class name of headers group
	contentclass: "thepet", //Shared CSS class name of contents group
	collapseprev: true, //Collapse previous content (so only one open at any time)? true/false 
	defaultexpanded: [0], //index of content(s) open by default [index1, index2, etc]. [] denotes no content.
	animatedefault: false, //Should contents open by default be animated into view?
	persiststate: true, //persist state of opened contents within browser session?
	toggleclass: ["", "openpet"], //Two CSS classes to be applied to the header when it's collapsed and expanded, respectively ["class1", "class2"]
	togglehtml: ["none", "", ""], //Additional HTML added to the header when it's collapsed and expanded, respectively  ["position", "html1", "html2"] (see docs)
	animatespeed: "fast", //speed of animation: "fast", "normal", or "slow"
	oninit:function(expandedindices){ //custom code to run when headers have initalized
		//do nothing
	},
	onopenclose:function(header, index, state, isclicked){ //custom code to run whenever a header is opened or closed
		//do nothing
	}
})

//Initialize 2nd demo:
ddaccordion.init({
	headerclass: "technology", //Shared CSS class name of headers group
	contentclass: "thelanguage", //Shared CSS class name of contents group
	collapseprev: false, //Collapse previous content (so only one open at any time)? true/false 
	defaultexpanded: [], //index of content(s) open by default [index1, index2, etc]. [] denotes no content.
	animatedefault: false, //Should contents open by default be animated into view?
	persiststate: false, //persist state of opened contents within browser session?
	toggleclass: ["closedlanguage", "openlanguage"], //Two CSS classes to be applied to the header when it's collapsed and expanded, respectively ["class1", "class2"]
	togglehtml: ["prefix", "<img src='http://i13.tinypic.com/80mxwlz.gif' /> ", "<img src='http://i18.tinypic.com/6tpc4td.gif' /> "], //Additional HTML added to the header when it's collapsed and expanded, respectively  ["position", "html1", "html2"] (see docs)
	animatespeed: "fast", //speed of animation: "fast", "normal", or "slow"
	oninit:function(expandedindices){ //custom code to run when headers have initalized
		//do nothing
	},
	onopenclose:function(header, index, state, isclicked){ //custom code to run whenever a header is opened or closed
		//do nothing
	}
})
</script>

<!----------// 아코디언 ------------>


<?php 
  $kan = 3 ;
  $width = 600 ;
?>


 <link rel='stylesheet' type='text/css' href='css.css'>

           <Td align=center valign=top>

<!--- 내용시작 ------->
<!----------- 삭제
<TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="650" border="0" style="margin:0px;">
  <tr>
    <td background="img/relay87.gif" width=650 height=250>
  </tr>
</TABLE>
//-------------------->
<!----- 중간 상단 배너      
        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="650" border="0">
          <tr><td height=3></td></tr>
          <tr>
            <td background='img/sub_tit_bg.gif' width=600 height=35>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>추천릴레이</b></td>
          </tr>
        </TABLE>
// 중간 상단 배너 ---->


  <table border=0 bordercolor=red width="660" align="center" bgcolor=#f9f9f9 cellspacing=0 cellpadding=0> 
    <tr>
       <td align=center><img src="img/mmb-relay.gif"></td>
    </tr>
    <tr><td height=10></td></tr>
    <tr><td align=right><img src="img/contents_img01.gif" align=absmiddle> <a href="main.htm">HOME</a> > 추천릴레이&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>
    <tr><td height=10></td></tr>
  </table>


              <table border=0 valign=top cellpadding=0 cellspacing=0 width=632>
                 <tr>
                     <td background="img/sms_b_box01.gif" width=632 height=11 valign=top align=center>
                 </tr>
                 <tr>
                     <TD background="img/sms_b_box02.gif" width=632 valign=top align=center>

<br>

<a href='admin/tree_write.php'><font color=white>write</font></a>
<?php
   $q11 = "select * from Go_member where member_id = '$member_id' "; 
   $r11 = mysql_query($q11, $connect); 
   $d11 = mysql_fetch_array($r11);

   $query = "select * from Go_member where chu1000 = '$member_id' "; 
   $result = mysql_query($query, $connect); 
   $data = mysql_fetch_array($result);

   $q1 = "select count(*) from Go_member where chu1000 = '$member_id' "; 
   $r1 = mysql_query($q1, $connect); 
   $d1 = mysql_fetch_array($r1);
?>

   <?php if($d1[0]==0) { ?>
<table border=0 width=<?=$width?> align=center>
  <tr>
     <td colspan='<?=$d1[0]?>'>※ 내 아이디 : <b><?=$member_id?></b> <font size='2pt'>[추천인 : <?=$d1[0]?>명] <img src="img/pointt3.gif" align=absmiddle> : <?=number_format((float)$d11['point'])?></font>
</table>

 <table border=0 width=<?=$width?> align=center>
   <tr><td background="img/dot.gif" width=<?=$width?>></td></tr>
   <tr>
    <td colspan='<?=$d1[0]?>' bgcolor=eeeeee height=30>※ <b>1단계</b>
   <tr><td background="img/dot.gif" width=<?=$width?>></td></tr>
 </table>

<table border=0 width=<?=$width?> align=center>
  <tr><td height=5></td></tr>
  <tr>
     <td colspan='<?=$d1[0]?>' align=center><font color=gray>※ 추천하신 하부회원이 없습니다.</font>
</table>

   <?php } else { ?>

<table border=0 width=<?=$width?> align=center>
 <tr>
   <td colspan='<?=$d1[0]?>'>※ 아이디 : <b><?=$member_id?></b> <font size='2pt'>[하부회원수 : <?=$d1[0]?>명] <img src="img/pointt3.gif" align=absmiddle> : <?=number_format((float)$d11['point'])?></font>
</table>


 <table border=0 width=<?=$width?> align=center>
   <tr><td background="img/dot.gif" width=<?=$width?>></td></tr>
   <tr>
    <td colspan='<?=$d1[0]?>' bgcolor=eeeeee height=30>※ <b>1단계</b>
   <tr><td background="img/dot.gif" width=<?=$width?>></td></tr>
 </table>

<table border=0 width=<?=$width?> align=center>
 <tr>

<?php
   $num_per_line = $kan ;
   $i=1; 

   $q2 = "select * from Go_member where chu1000 = '$member_id' "; 
   $r2 = mysql_query($q2, $connect); 
   while($d2 = mysql_fetch_array($r2)) {

   $q3 = "select count(*) from Go_member where chu1000 = '{$d2['member_id']}' "; 
   $r3 = mysql_query($q3, $connect); 
   $d3 = mysql_fetch_array($r3);
?>

<?php
  $mod=($i%$num_per_line); 
  if ($mod==0){
?>

   <tr>
 <?php if($d3[0] == "0") { ?>
   <td>① <?= $d2['name']?> &nbsp;<a href="#" onclick="window.open('tree_orderlist.php?id=<?= $d2['member_id']?>','주문상세내역','width=690,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?php if($d2['point'] != "500") { ?><img src="img/orlist94-1.gif" border=0 align=absmiddle><?php } else { ?><img src="img/orlist94.gif" border=0 align=absmiddle></a><?php } ?>
 <?php } else { ?>
   <td>① <a href="<?=$PHP_SELF?>?k1=<?= $d2['member_id']?>"><b><font color=darkcyan><?= $d2['name']?></font></b></a> (<?=$d3[0]?>명) &nbsp;<a href="#" onclick="window.open('tree_orderlist.php?id=<?= $d2['member_id']?>','주문상세내역','width=690,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?php if($d2['point'] != "500") { ?><img src="img/orlist94-1.gif" border=0 align=absmiddle><?php } else { ?><img src="img/orlist94.gif" border=0 align=absmiddle></a><?php } ?>
 <?php } ?>

<?php } else { ?>

 <?php if($d3[0] == "0") { ?>
   <td>① <?= $d2['name']?> &nbsp;<a href="#" onclick="window.open('tree_orderlist.php?id=<?= $d2['member_id']?>','주문상세내역','width=690,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?php if($d2['point'] != "500") { ?><img src="img/orlist94-1.gif" border=0 align=absmiddle><?php } else { ?><img src="img/orlist94.gif" border=0 align=absmiddle></a><?php } ?>
 <?php } else { ?>
   <td>① <a href="<?=$PHP_SELF?>?k1=<?= $d2['member_id']?>"><b><font color=darkcyan><?= $d2['name']?></font></b></a> (<?=$d3[0]?>명) &nbsp;<a href="#" onclick="window.open('tree_orderlist.php?id=<?= $d2['member_id']?>','주문상세내역','width=690,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?php if($d2['point'] != "500") { ?><img src="img/orlist94-1.gif" border=0 align=absmiddle><?php } else { ?><img src="img/orlist94.gif" border=0 align=absmiddle></a><?php } ?>
 <?php } ?>

<?php }  $i++; }  ?>

</table>

<?php } ?>




<!--------------------  2단 시작 ---------------------------->

<?php if($k1) { 

   $q11 = "select * from Go_member where member_id = '$k1' "; 
   $r11 = mysql_query($q11, $connect); 
   $d11 = mysql_fetch_array($r11);

   $query = "select * from Go_member where chu1000 = '$k1' "; 
   $result = mysql_query($query, $connect); 
   $data = mysql_fetch_array($result);

   $q1 = "select count(*) from Go_member where chu1000 = '$k1' "; 
   $r1 = mysql_query($q1, $connect); 
   $d1 = mysql_fetch_array($r1);
?>

<table border=0 width=<?=$width?> align=center>
 <tr>
   <td>

 <table border=0 width=<?=$width?> align=center>
   <tr><td background="img/dot.gif" width=<?=$width?>></td></tr>
   <tr>
    <td colspan='<?=$d1[0]?>' bgcolor=eeeeee height=30>※ <b>2단계</b> : ① <b><a href="javascript:history.go(-1);"><?= $data['chu1000']?></a></b> <font size='2pt'>[하부회원수 : <?=$d1[0]?>명] [Point : <?=number_format((float)$d11['point'])?>]</font>
   <tr><td background="img/dot.gif" width=<?=$width?>></td></tr>
 </table>


 <table border=0 width=<?=$width?> align=center>
 <tr>
<?php
   $num_per_line = $kan ;
   $j=1; 

   $q2 = "select * from Go_member where chu1000 = '$k1' "; 
   $r2 = mysql_query($q2, $connect); 
   while($d2 = mysql_fetch_array($r2)) {

   $q3 = "select count(*) from Go_member where chu1000 = '{$d2['member_id']}' "; 
   $r3 = mysql_query($q3, $connect); 
   $d3 = mysql_fetch_array($r3);
?>
<?php
  $mod=($j%$num_per_line); 
  if ($mod==0){
?>

   <tr>
 <?php if($d3[0] == "0") { ?>
   <td>② <?= $d2['name']?> &nbsp;<a href="#" onclick="window.open('tree_orderlist.php?id=<?= $d2['member_id']?>','주문상세내역','width=690,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?php if($d2['point'] != "500") { ?><img src="img/orlist94-1.gif" border=0 align=absmiddle><?php } else { ?><img src="img/orlist94.gif" border=0 align=absmiddle></a><?php } ?>
 <?php } else { ?>
   <td>② <a href="<?=$PHP_SELF?>?k2=<?= $d2['member_id']?>&k11=<?=$k1?>"><b><font color=darkcyan><?= $d2['name']?></font></b></a> (<?=$d3[0]?>명) &nbsp;<a href="#" onclick="window.open('tree_orderlist.php?id=<?= $d2['member_id']?>','주문상세내역','width=690,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?php if($d2['point'] != "500") { ?><img src="img/orlist94-1.gif" border=0 align=absmiddle><?php } else { ?><img src="img/orlist94.gif" border=0 align=absmiddle></a><?php } ?>
 <?php } ?>

<?php } else { ?>

 <?php if($d3[0] == "0") { ?>
   <td>② <?= $d2['name']?> &nbsp;<a href="#" onclick="window.open('tree_orderlist.php?id=<?= $d2['member_id']?>','주문상세내역','width=690,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?php if($d2['point'] != "500") { ?><img src="img/orlist94-1.gif" border=0 align=absmiddle><?php } else { ?><img src="img/orlist94.gif" border=0 align=absmiddle></a><?php } ?>
 <?php } else { ?>
   <td>② <a href="<?=$PHP_SELF?>?k2=<?= $d2['member_id']?>&k11=<?=$k1?>"><b><font color=darkcyan><?= $d2['name']?></font></b></a> (<?=$d3[0]?>명) &nbsp;<a href="#" onclick="window.open('tree_orderlist.php?id=<?= $d2['member_id']?>','주문상세내역','width=690,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?php if($d2['point'] != "500") { ?><img src="img/orlist94-1.gif" border=0 align=absmiddle><?php } else { ?><img src="img/orlist94.gif" border=0 align=absmiddle></a><?php } ?>
 <?php } ?>

<?php }  $j++; }  ?>
</table>

<?php } else if($k11) { ?>

<!---------- 3단이상일때 2단내용 표시 ------------->
<?php
   $q11 = "select * from Go_member where member_id = '$k11' "; 
   $r11 = mysql_query($q11, $connect); 
   $d11 = mysql_fetch_array($r11);

   $query = "select * from Go_member where chu1000 = '$k11' "; 
   $result = mysql_query($query, $connect); 
   $data = mysql_fetch_array($result);

   $q1 = "select count(*) from Go_member where chu1000 = '$k11' "; 
   $r1 = mysql_query($q1, $connect); 
   $d1 = mysql_fetch_array($r1);
?>


 <table border=0 width=<?=$width?> align=center>
   <tr><td background="img/dot.gif" width=<?=$width?>></td></tr>
   <tr>
     <td colspan='<?=$d1[0]?>' bgcolor=eeeeee height=30>※ <b>2단계</b> : ① <b><a href="javascript:history.go(-1);"><?= $data['chu1000']?></a></b> <font size='2pt'>[하부회원수 : <?=$d1[0]?>명] [Point : <?=number_format((float)$d11['point'])?>]</font>
   <tr><td background="img/dot.gif" width=<?=$width?>></td></tr>
 </table>

<table border=0 width=<?=$width?> align=center>
 <tr>

<?php
   $num_per_line = $kan ;
   $j=1; 

   $q2 = "select * from Go_member where chu1000 = '$k11' "; 
   $r2 = mysql_query($q2, $connect); 
   while($d2 = mysql_fetch_array($r2)) {

   $q3 = "select count(*) from Go_member where chu1000 = '{$d2['member_id']}' "; 
   $r3 = mysql_query($q3, $connect); 
   $d3 = mysql_fetch_array($r3);
?>
<?php
  $mod=($j%$num_per_line); 
  if ($mod==0){
?>

   <tr>
 <?php if($d3[0] == "0") { ?>
   <td>② <?= $d2['name']?> &nbsp;<a href="#" onclick="window.open('tree_orderlist.php?id=<?= $d2['member_id']?>','주문상세내역','width=690,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?php if($d2['point'] != "500") { ?><img src="img/orlist94-1.gif" border=0 align=absmiddle><?php } else { ?><img src="img/orlist94.gif" border=0 align=absmiddle></a><?php } ?>
 <?php } else { ?>
   <td>② <?= $d2['name']?> (<?=$d3[0]?>명) &nbsp;<a href="#" onclick="window.open('tree_orderlist.php?id=<?= $d2['member_id']?>','주문상세내역','width=690,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?php if($d2['point'] != "500") { ?><img src="img/orlist94-1.gif" border=0 align=absmiddle><?php } else { ?><img src="img/orlist94.gif" border=0 align=absmiddle></a><?php } ?>
 <?php } ?>

<?php } else { ?>

 <?php if($d3[0] == "0") { ?>
   <td>② <?= $d2['name']?> &nbsp;<a href="#" onclick="window.open('tree_orderlist.php?id=<?= $d2['member_id']?>','주문상세내역','width=690,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?php if($d2['point'] != "500") { ?><img src="img/orlist94-1.gif" border=0 align=absmiddle><?php } else { ?><img src="img/orlist94.gif" border=0 align=absmiddle></a><?php } ?>
 <?php } else { ?>
   <td>② <?= $d2['name']?> (<?=$d3[0]?>명) &nbsp;<a href="#" onclick="window.open('tree_orderlist.php?id=<?= $d2['member_id']?>','주문상세내역','width=690,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?php if($d2['point'] != "500") { ?><img src="img/orlist94-1.gif" border=0 align=absmiddle><?php } else { ?><img src="img/orlist94.gif" border=0 align=absmiddle></a><?php } ?>
 <?php } ?>

<?php }  $j++; }  ?>
</table>
<!----------// 3단이상일때 2단내용 표시 ------------->

<?php } else {  } ?>






<!--------------------  3단 시작 ---------------------------->

<?php if($k2) { 

   $q11 = "select * from Go_member where member_id = '$k2' "; 
   $r11 = mysql_query($q11, $connect); 
   $d11 = mysql_fetch_array($r11);

   $query = "select * from Go_member where chu1000 = '$k2' "; 
   $result = mysql_query($query, $connect); 
   $data = mysql_fetch_array($result);

   $q1 = "select count(*) from Go_member where chu1000 = '$k2' "; 
   $r1 = mysql_query($q1, $connect); 
   $d1 = mysql_fetch_array($r1);
?>

<table border=0 width=<?=$width?> align=center>
 <tr>
   <td>

 <table border=0 width=<?=$width?> align=center>
   <tr><td background="img/dot.gif" width=<?=$width?>></td></tr>
   <tr>
    <td colspan='<?=$d1[0]?>' bgcolor=eeeeee height=30>※ <b>3단계</b> : ② <b><a href="javascript:history.go(-1);"><?= $data['chu1000']?></a></b> <font size='2pt'>[하부회원수 : <?=$d1[0]?>명] [Point : <?=number_format((float)$d11['point'])?>]</font>
   <tr><td background="img/dot.gif" width=<?=$width?>></td></tr>
 </table>

 <table border=0 width=<?=$width?> align=center>


<table border=0 width=<?=$width?> align=center>
 <tr>
<?php
   $num_per_line = $kan ;
   $j=1; 

   $q2 = "select * from Go_member where chu1000 = '$k2' "; 
   $r2 = mysql_query($q2, $connect); 
   while($d2 = mysql_fetch_array($r2)) {

   $q3 = "select count(*) from Go_member where chu1000 = '{$d2['member_id']}' "; 
   $r3 = mysql_query($q3, $connect); 
   $d3 = mysql_fetch_array($r3);
?>
<?php
  $mod=($j%$num_per_line); 
  if ($mod==0){
?>

   <tr>
 <?php if($d3[0] == "0") { ?>
   <td>③ <?= $d2['name']?> &nbsp;<a href="#" onclick="window.open('tree_orderlist.php?id=<?= $d2['member_id']?>','주문상세내역','width=690,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?php if($d2['point'] != "500") { ?><img src="img/orlist94-1.gif" border=0 align=absmiddle><?php } else { ?><img src="img/orlist94.gif" border=0 align=absmiddle></a><?php } ?>
 <?php } else { ?>
   <td>③ <a href="<?=$PHP_SELF?>?k3=<?= $d2['member_id']?>&k22=<?=$k2?>&k11=<?=$k11?>"><b><font color=darkcyan><?= $d2['name']?></font></b></a> (<?=$d3[0]?>명) &nbsp;<a href="#" onclick="window.open('tree_orderlist.php?id=<?= $d2['member_id']?>','주문상세내역','width=690,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?php if($d2['point'] != "500") { ?><img src="img/orlist94-1.gif" border=0 align=absmiddle><?php } else { ?><img src="img/orlist94.gif" border=0 align=absmiddle></a><?php } ?>
 <?php } ?>

<?php } else { ?>

 <?php if($d3[0] == "0") { ?>
   <td>③ <?= $d2['name']?> &nbsp;<a href="#" onclick="window.open('tree_orderlist.php?id=<?= $d2['member_id']?>','주문상세내역','width=690,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?php if($d2['point'] != "500") { ?><img src="img/orlist94-1.gif" border=0 align=absmiddle><?php } else { ?><img src="img/orlist94.gif" border=0 align=absmiddle></a><?php } ?>
 <?php } else { ?>
   <td>③ <a href="<?=$PHP_SELF?>?k3=<?= $d2['member_id']?>&k22=<?=$k2?>&k11=<?=$k11?>"><b><font color=darkcyan><?= $d2['name']?></font></b></a> (<?=$d3[0]?>명) &nbsp;<a href="#" onclick="window.open('tree_orderlist.php?id=<?= $d2['member_id']?>','주문상세내역','width=690,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?php if($d2['point'] != "500") { ?><img src="img/orlist94-1.gif" border=0 align=absmiddle><?php } else { ?><img src="img/orlist94.gif" border=0 align=absmiddle></a><?php } ?>
 <?php } ?>

<?php }  $j++; }  ?>
</table>

<?php } else if($k22) { ?>

<!---------- 4단이상일때 3단내용 표시 ------------->
<?php
   $q11 = "select * from Go_member where member_id = '$k22' "; 
   $r11 = mysql_query($q11, $connect); 
   $d11 = mysql_fetch_array($r11);

   $query = "select * from Go_member where chu1000 = '$k22' "; 
   $result = mysql_query($query, $connect); 
   $data = mysql_fetch_array($result);

   $q1 = "select count(*) from Go_member where chu1000 = '$k22' "; 
   $r1 = mysql_query($q1, $connect); 
   $d1 = mysql_fetch_array($r1);
?>

 <table border=0 width=<?=$width?> align=center>
   <tr><td background="img/dot.gif" width=<?=$width?>></td></tr>
   <tr>
    <td colspan='<?=$d1[0]?>' bgcolor=eeeeee height=30>※ <b>3단계</b> : ② <b><a href="javascript:history.go(-1);"><?= $data['chu1000']?></a></b> <font size='2pt'>[하부회원수 : <?=$d1[0]?>명] [Point : <?=number_format((float)$d11['point'])?>]</font>
   <tr><td background="img/dot.gif" width=<?=$width?>></td></tr>
 </table>

<table border=0 width=<?=$width?> align=center>
 <tr>
<?php
   $num_per_line = $kan ;
   $j=1; 

   $q2 = "select * from Go_member where chu1000 = '$k22' "; 
   $r2 = mysql_query($q2, $connect); 
   while($d2 = mysql_fetch_array($r2)) {

   $q3 = "select count(*) from Go_member where chu1000 = '{$d2['member_id']}' "; 
   $r3 = mysql_query($q3, $connect); 
   $d3 = mysql_fetch_array($r3);
?>
<?php
  $mod=($j%$num_per_line); 
  if ($mod==0){
?>

   <tr>
 <?php if($d3[0] == "0") { ?>
   <td>③ <?= $d2['name']?> &nbsp;<a href="#" onclick="window.open('tree_orderlist.php?id=<?= $d2['member_id']?>','주문상세내역','width=690,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?php if($d2['point'] != "500") { ?><img src="img/orlist94-1.gif" border=0 align=absmiddle><?php } else { ?><img src="img/orlist94.gif" border=0 align=absmiddle></a><?php } ?>
 <?php } else { ?>
   <td>③ <?= $d2['name']?> (<?=$d3[0]?>명) &nbsp;<a href="#" onclick="window.open('tree_orderlist.php?id=<?= $d2['member_id']?>','주문상세내역','width=690,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?php if($d2['point'] != "500") { ?><img src="img/orlist94-1.gif" border=0 align=absmiddle><?php } else { ?><img src="img/orlist94.gif" border=0 align=absmiddle></a><?php } ?>
 <?php } ?>

<?php } else { ?>

 <?php if($d3[0] == "0") { ?>
   <td>③ <?= $d2['name']?> &nbsp;<a href="#" onclick="window.open('tree_orderlist.php?id=<?= $d2['member_id']?>','주문상세내역','width=690,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?php if($d2['point'] != "500") { ?><img src="img/orlist94-1.gif" border=0 align=absmiddle><?php } else { ?><img src="img/orlist94.gif" border=0 align=absmiddle></a><?php } ?>
 <?php } else { ?>
   <td>③ <?= $d2['name']?> (<?=$d3[0]?>명) &nbsp;<a href="#" onclick="window.open('tree_orderlist.php?id=<?= $d2['member_id']?>','주문상세내역','width=690,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?php if($d2['point'] != "500") { ?><img src="img/orlist94-1.gif" border=0 align=absmiddle><?php } else { ?><img src="img/orlist94.gif" border=0 align=absmiddle></a><?php } ?>
 <?php } ?>

<?php }  $j++; }  ?>
</table>
<!----------// 4단이상일때 3단내용 표시 ------------->

<?php } else {  } ?>




<!--------------------  4단 시작 ---------------------------->

<?php if($k3) { ?>

<?php
   $q11 = "select * from Go_member where member_id = '$k3' "; 
   $r11 = mysql_query($q11, $connect); 
   $d11 = mysql_fetch_array($r11);

   $query = "select * from Go_member where chu1000 = '$k3' "; 
   $result = mysql_query($query, $connect); 
   $data = mysql_fetch_array($result);

   $q1 = "select count(*) from Go_member where chu1000 = '$k3' "; 
   $r1 = mysql_query($q1, $connect); 
   $d1 = mysql_fetch_array($r1);
?>

<table border=0 width=<?=$width?> align=center>
 <tr>
   <td>

 <table border=0 width=<?=$width?> align=center>
   <tr><td background="img/dot.gif" width=<?=$width?>></td></tr>
   <tr>
    <td colspan='<?=$d1[0]?>' bgcolor=eeeeee height=30>※ <b>4단계</b> : ③ <b><a href="javascript:history.go(-1);"><?= $data['chu1000']?></a></b> <font size='2pt'>[하부회원수 : <?=$d1[0]?>명] [Point : <?=number_format((float)$d11['point'])?>]</font>
   <tr><td background="img/dot.gif" width=<?=$width?>></td></tr>
 </table>

<table border=0 width=<?=$width?> align=center>
 <tr>
<?php
   $num_per_line = $kan ;
   $j=1; 

   $q2 = "select * from Go_member where chu1000 = '$k3' "; 
   $r2 = mysql_query($q2, $connect); 
   while($d2 = mysql_fetch_array($r2)) {

   $q3 = "select count(*) from Go_member where chu1000 = '{$d2['member_id']}' "; 
   $r3 = mysql_query($q3, $connect); 
   $d3 = mysql_fetch_array($r3);
?>
<?php
  $mod=($j%$num_per_line); 
  if ($mod==0){
?>

   <tr>
 <?php if($d3[0] == "0") { ?>
   <td>④ <?= $d2['name']?> &nbsp;<a href="#" onclick="window.open('tree_orderlist.php?id=<?= $d2['member_id']?>','주문상세내역','width=690,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?php if($d2['point'] != "500") { ?><img src="img/orlist94-1.gif" border=0 align=absmiddle><?php } else { ?><img src="img/orlist94.gif" border=0 align=absmiddle></a><?php } ?>
 <?php } else { ?>
   <td>④ <a href="<?=$PHP_SELF?>?k4=<?= $d2['member_id']?>&k33=<?=$k3?>&k22=<?=$k22?>&k11=<?=$k11?>"><b><font color=darkcyan><?= $d2['name']?></font></b></a> (<?=$d3[0]?>명) &nbsp;<a href="#" onclick="window.open('tree_orderlist.php?id=<?= $d2['member_id']?>','주문상세내역','width=690,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?php if($d2['point'] != "500") { ?><img src="img/orlist94-1.gif" border=0 align=absmiddle><?php } else { ?><img src="img/orlist94.gif" border=0 align=absmiddle></a><?php } ?>
 <?php } ?>

<?php } else { ?>

 <?php if($d3[0] == "0") { ?>
   <td>④ <?= $d2['name']?> &nbsp;<a href="#" onclick="window.open('tree_orderlist.php?id=<?= $d2['member_id']?>','주문상세내역','width=690,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?php if($d2['point'] != "500") { ?><img src="img/orlist94-1.gif" border=0 align=absmiddle><?php } else { ?><img src="img/orlist94.gif" border=0 align=absmiddle></a><?php } ?>
 <?php } else { ?>
   <td>④ <a href="<?=$PHP_SELF?>?k4=<?= $d2['member_id']?>&k33=<?=$k3?>&k22=<?=$k22?>&k11=<?=$k11?>"><b><font color=darkcyan><?= $d2['name']?></font></b></a> (<?=$d3[0]?>명) &nbsp;<a href="#" onclick="window.open('tree_orderlist.php?id=<?= $d2['member_id']?>','주문상세내역','width=690,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?php if($d2['point'] != "500") { ?><img src="img/orlist94-1.gif" border=0 align=absmiddle><?php } else { ?><img src="img/orlist94.gif" border=0 align=absmiddle></a><?php } ?>
 <?php } ?>

<?php }  $j++; }  ?>
</table>

<?php } else if($k33) { ?>

<!---------- 5단이상일때 4단내용 표시 ------------->
<?php
   $q11 = "select * from Go_member where member_id = '$k33' "; 
   $r11 = mysql_query($q11, $connect); 
   $d11 = mysql_fetch_array($r11);

   $query = "select * from Go_member where chu1000 = '$k33' "; 
   $result = mysql_query($query, $connect); 
   $data = mysql_fetch_array($result);

   $q1 = "select count(*) from Go_member where chu1000 = '$k33' "; 
   $r1 = mysql_query($q1, $connect); 
   $d1 = mysql_fetch_array($r1);
?>


 <table border=0 width=<?=$width?> align=center>
   <tr><td background="img/dot.gif" width=<?=$width?>></td></tr>
   <tr>
    <td colspan='<?=$d1[0]?>' bgcolor=eeeeee height=30>※ <b>4단계</b> : ③ <b><a href="javascript:history.go(-1);"><?= $data['chu1000']?></a></b> <font size='2pt'>[하부회원수 : <?=$d1[0]?>명] [Point : <?=number_format((float)$d11['point'])?>]</font>
   <tr><td background="img/dot.gif" width=<?=$width?>></td></tr>
 </table>


<table border=0 width=<?=$width?> align=center>
 <tr>
<?php
   $num_per_line = $kan ;
   $j=1; 

   $q2 = "select * from Go_member where chu1000 = '$k33' "; 
   $r2 = mysql_query($q2, $connect); 
   while($d2 = mysql_fetch_array($r2)) {

   $q3 = "select count(*) from Go_member where chu1000 = '{$d2['member_id']}' "; 
   $r3 = mysql_query($q3, $connect); 
   $d3 = mysql_fetch_array($r3);
?>
<?php
  $mod=($j%$num_per_line); 
  if ($mod==0){
?>

   <tr>
 <?php if($d3[0] == "0") { ?>
   <td>④ <?= $d2['name']?> &nbsp;<a href="#" onclick="window.open('tree_orderlist.php?id=<?= $d2['member_id']?>','주문상세내역','width=690,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?php if($d2['point'] != "500") { ?><img src="img/orlist94-1.gif" border=0 align=absmiddle><?php } else { ?><img src="img/orlist94.gif" border=0 align=absmiddle></a><?php } ?>
 <?php } else { ?>
   <td>④ <?= $d2['name']?> (<?=$d3[0]?>명) &nbsp;<a href="#" onclick="window.open('tree_orderlist.php?id=<?= $d2['member_id']?>','주문상세내역','width=690,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?php if($d2['point'] != "500") { ?><img src="img/orlist94-1.gif" border=0 align=absmiddle><?php } else { ?><img src="img/orlist94.gif" border=0 align=absmiddle></a><?php } ?>
 <?php } ?>

<?php } else { ?>

 <?php if($d3[0] == "0") { ?> 
   <td>④ <?= $d2['name']?> &nbsp;<a href="#" onclick="window.open('tree_orderlist.php?id=<?= $d2['member_id']?>','주문상세내역','width=690,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?php if($d2['point'] != "500") { ?><img src="img/orlist94-1.gif" border=0 align=absmiddle><?php } else { ?><img src="img/orlist94.gif" border=0 align=absmiddle></a><?php } ?>
 <?php } else { ?>
   <td>④ <?= $d2['name']?> (<?=$d3[0]?>명) &nbsp;<a href="#" onclick="window.open('tree_orderlist.php?id=<?= $d2['member_id']?>','주문상세내역','width=690,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?php if($d2['point'] != "500") { ?><img src="img/orlist94-1.gif" border=0 align=absmiddle><?php } else { ?><img src="img/orlist94.gif" border=0 align=absmiddle></a><?php } ?>
 <?php } ?>

<?php }  $j++; }  ?>
</table>

<!----------// 5단이상일때 4단내용 표시 ------------->

<?php } else {  } ?>


<!--------------------  5단 시작 ---------------------------->

<?php if($k4) { ?>

<?php
   $q11 = "select * from Go_member where member_id = '$k4' "; 
   $r11 = mysql_query($q11, $connect); 
   $d11 = mysql_fetch_array($r11);

   $query = "select * from Go_member where chu1000 = '$k4' "; 
   $result = mysql_query($query, $connect); 
   $data = mysql_fetch_array($result);

   $q1 = "select count(*) from Go_member where chu1000 = '$k4' "; 
   $r1 = mysql_query($q1, $connect); 
   $d1 = mysql_fetch_array($r1);
?>

<table border=0 width=<?=$width?> align=center>
 <tr>
   <td>

 <table border=0 width=<?=$width?> align=center>
   <tr><td background="img/dot.gif" width=<?=$width?>></td></tr>
   <tr>
    <td colspan='<?=$d1[0]?>' bgcolor=eeeeee height=30>※ <b>5단계</b> : ④ <b><a href="javascript:history.go(-1);"><?= $data['chu1000']?></a></b> <font size='2pt'>[하부회원수 : <?=$d1[0]?>명] [Point : <?=number_format((float)$d11['point'])?>]</font>
   <tr><td background="img/dot.gif" width=<?=$width?>></td></tr>
 </table>


<table border=0 width=<?=$width?> align=center>
 <tr>
<?php
   $num_per_line = $kan ;
   $j=1; 

   $q2 = "select * from Go_member where chu1000 = '$k4' "; 
   $r2 = mysql_query($q2, $connect); 
   while($d2 = mysql_fetch_array($r2)) {

   $q3 = "select count(*) from Go_member where chu1000 = '{$d2['member_id']}' "; 
   $r3 = mysql_query($q3, $connect); 
   $d3 = mysql_fetch_array($r3);
?>
<?php
  $mod=($j%$num_per_line); 
  if ($mod==0){
?>

   <tr>
 <?php if($d3[0] == "0") { ?>
   <td>⑤ <?= $d2['name']?> &nbsp;<a href="#" onclick="window.open('tree_orderlist.php?id=<?= $d2['member_id']?>','주문상세내역','width=690,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?php if($d2['point'] != "500") { ?><img src="img/orlist94-1.gif" border=0 align=absmiddle><?php } else { ?><img src="img/orlist94.gif" border=0 align=absmiddle></a><?php } ?>
 <?php } else { ?>
   <td>⑤ <b><font color=darkcyan><?= $d2['name']?></font></b> &nbsp;<a href="#" onclick="window.open('tree_orderlist.php?id=<?= $d2['member_id']?>','주문상세내역','width=690,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?php if($d2['point'] != "500") { ?><img src="img/orlist94-1.gif" border=0 align=absmiddle><?php } else { ?><img src="img/orlist94.gif" border=0 align=absmiddle></a><?php } ?>
 <?php } ?>

<?php } else { ?>

 <?php if($d3[0] == "0") { ?>
   <td>⑤ <?= $d2['name']?> &nbsp;<a href="#" onclick="window.open('tree_orderlist.php?id=<?= $d2['member_id']?>','주문상세내역','width=690,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?php if($d2['point'] != "500") { ?><img src="img/orlist94-1.gif" border=0 align=absmiddle><?php } else { ?><img src="img/orlist94.gif" border=0 align=absmiddle></a><?php } ?>
 <?php } else { ?>
   <td>⑤ <b><font color=darkcyan><?= $d2['name']?></font></b> &nbsp;<a href="#" onclick="window.open('tree_orderlist.php?id=<?= $d2['member_id']?>','주문상세내역','width=690,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?php if($d2['point'] != "500") { ?><img src="img/orlist94-1.gif" border=0 align=absmiddle><?php } else { ?><img src="img/orlist94.gif" border=0 align=absmiddle></a><?php } ?>
 <?php } ?>

<?php }  $j++; }  ?>
</table>


<?php } else if($k33) { ?>

<!---------- 5단이상일때 4단내용 표시 ------------->
<?php
   $q11 = "select * from Go_member where member_id = '$k44' "; 
   $r11 = mysql_query($q11, $connect); 
   $d11 = mysql_fetch_array($r11);

   $query = "select * from Go_member where chu1000 = '$k44' "; 
   $result = mysql_query($query, $connect); 
   $data = mysql_fetch_array($result);

   $q1 = "select count(*) from Go_member where chu1000 = '$k44' "; 
   $r1 = mysql_query($q1, $connect); 
   $d1 = mysql_fetch_array($r1);
?>

<table border=0 width=<?=$width?> align=center>
 <tr>
   <td>

 <table border=0 width=<?=$width?> align=center>
   <tr><td background="img/dot.gif" width=<?=$width?>></td></tr>
   <tr>
    <td colspan='<?=$d1[0]?>' bgcolor=eeeeee height=30>※ <b>5단계</b> : ④ <b><a href="<?=$PHP_SELF?>?k3=<?= $d2['member_id']?>"><?= $data['chu1000']?></a></b> <font size='2pt'>[하부회원수 : <?=$d1[0]?>명] [Point : <?=number_format((float)$d11['point'])?>]</font>
   <tr><td background="img/dot.gif" width=<?=$width?>></td></tr>
 </table>

<!----------// 5단이상일때 4단내용 표시 ------------->

<?php } else {  } ?>




<br>
                     </TD>
                 </tr>
                 <tr>
                     <td background="img/sms_b_box03.gif" width=632 height=12 valign=top align=center>
                 </tr>
              </table>


<br><br><br>

              <table border=0 valign=top cellpadding=0 cellspacing=0 width=632>
                 <tr>
                     <td background="img/sms_b_box01.gif" width=632 height=11 valign=top align=center>
                 </tr>
                 <tr>
                     <TD background="img/sms_b_box02.gif" width=632 valign=top align=center>

<br>

<p align=center><?php if ($_SESSION['member_id'] == "bimchi") { ?>
     <a href="gongji_write.php">글쓰기</a>
<?php } else { } ?></p>



<!---------------- 자주묻는질문 ------------------------->

<div align=left>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<img src="img/mmchu-09.gif"><br><br><br></div>

<?php
  $q99 = "select * from Go_gongji where cata='relay' " ; 
  $r99 = mysql_query($q99, $connect); 
  while($d99 = mysql_fetch_array($r99)){
?> 

<div>
  <table border=0 bordercolor=red width="600" align="center"> 
    <tr height=25 onMouseOver=this.style.backgroundColor='mintcream' onMouseOut=this.style.backgroundColor='#ffffff'>
        <td width="%"><div class="" style="margin:0px;">&nbsp;&nbsp;&nbsp;<font color=#7C9755><b><?= $d99['subject']?></b></font></div></td>
<?php
   if ($member_id == "bimchi") {
         echo " <td width='3%' align='center'><a href='delete_gongji_list.php?no={$d99['no']}'>D</td> ";
         echo " <td width='3%' align='center'><a href='gongji_edit.php?no={$d99['no']}'>E</td> ";
       }
?>
   </tr>
   <tr height="1">
     <td colspan="4" height="1" background="img/dot.gif" width=550></td>
   </tr>
 </table>


<div class="thelanguage">
  <table border=0 bordercolor=red width="500" align="center"> 
    <tr height=25>
          <?php $d99['memo'] = str_replace(" ", "&nbsp;", $d99['memo']); ?>
       <td><br><font color=gray><?=nl2br($d99['memo'])?></font><br><br></td>
    </tr>
   <tr height="1">
     <td colspan="4" height="1" background="img/dot.gif" width=550></td>
   </tr>
  </table>
</div>

<?php  }  ?>


<br>
                     </TD>
                 </tr>
                 <tr>
                     <td background="img/sms_b_box03.gif" width=632 height=12 valign=top align=center>
                 </tr>
              </table>


<!---// 내용시작끝 ------->

           </Td>
         </tr>
       </table>    
    </TD>

<?php
    mysql_close($connect); 	
?> 

<?php include_once "footer.php";?>