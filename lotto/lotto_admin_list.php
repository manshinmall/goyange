<?php
   include "lotto_header1.php";
   include "lib/func.php";
   $connect = dbconn();
?>

<!--------------------- Facebox 열기 ----------------->
<script src="facebox/jquery-1.2.2.pack.js" type="text/javascript"></script>
<link href="facebox/facebox.css" media="screen" rel="stylesheet" type="text/css" />
<script src="facebox/facebox.js" type="text/javascript"></script>
<META http-equiv=Content-Type content="text/html; charset=euc-kr">
<script type="text/javascript">
    jQuery(document).ready(function($) {
      $('a[rel*=facebox]').facebox() 
    })
</script>
<!---------------------// Facebox 열기 ----------------->


<table border=0 bordercolor=lightgrey cellpadding=0 cellspacing=0 align=center>
  <tr><td><img src="img/lotto_007.png"></td></tr>
</table>

<table border=0 width=550 bordercolor=lightgrey cellpadding=0 cellspacing=0 align=center>
  <tr height=30>
    <td align=center>
<?php
   $q1 = "select distinct(code) from Go_lotto_num where email = '$email' "; 
   $r1 = mysql_query($q1, $connect); 
   while($d1 = mysql_fetch_array($r1)){
?>
      ▶ <a href="lotto_admin_list.php?code=<?= $d1['code']?>&email=<?=$email?>"><b><?= $d1['code']?></b></a> &nbsp;&nbsp;
<?php
   }
?>
    </td>
  </tr>
</table>

<br>

<table border=0 width=550 bordercolor=lightgrey cellpadding=0 cellspacing=0 align=center background="img/lotto_008.png" width="550" height="43">
  <tr><td align=center height=35><b>[ 코드별(<?=$code?>) 로또번호보기 ]</b></td></tr>
</table>
<br>
<table border=0 width=550 bordercolor=lightgrey cellpadding=0 cellspacing=0 align=center>
  <tr height=30>
    <TD align=center>


 <table border=0 width=500 align=center>
  <tr>

<?php
   $num_per_line = 2 ;
   $i=1; 

   $q2 = "select * from Go_lotto_num where code = '$code' order by cishu desc "; 
   $r2 = mysql_query($q2, $connect); 
   while($d2 = mysql_fetch_array($r2)){

   $mod=($i%$num_per_line); 
   if ($mod==0){
?>
     <td>
       ▶ <?php if($d2['dangchum'] == "1") { ?>
          <a href='#' title='당첨되어 재등록된 것입니다.'>[<?=$d2['cishu']?>회] <?=$d2['lotto_num']?></a>
          <?php } else { ?>
          [<?=$d2['cishu']?>회] <?=$d2['lotto_num']?>
          <?php } ?>
          ( <?php if($d2['result'] =="-1") { echo "꽝"; }
               else if($d2['result'] =="0") { echo "추첨전"; }
               else { echo "<b>{$d2['result']}등당첨</b>"; }
            ?>
          )&nbsp;&nbsp;

<?php } else { ?>
   <tr>
     <td>
       ▶ <?php if($d2['dangchum'] == "1") { ?>
          <a href='#' title='당첨되어 재등록된 것입니다.'>[<?=$d2['cishu']?>회] <?=$d2['lotto_num']?></a>
          <?php } else { ?>
          [<?=$d2['cishu']?>회] <?=$d2['lotto_num']?>
          <?php } ?>
          ( <?php if($d2['result'] =="-1") { echo "꽝"; }
               else if($d2['result'] =="0") { echo "추첨전"; }
               else { echo "<b>{$d2['result']}등당첨</b>"; }
            ?>
          )&nbsp;&nbsp;

<?php
  } $i++ ; }
?>



    </TD>
  </tr>
</table>


<?php
 if(!$start) $start = 1; 

  // 전체 페이지 구하기 
  $query = "select count(*) from Go_lotto where code = '$code' and cata = '0' and dangchum = '0' ";
  if($Search_Text){
     $query .= " and code like '%$Search_Text%' or guke like '%$Search_Text%' or hp3 like '%$Search_Text%' or email like '%$Search_Text%' ";

  }
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);
  $total = $data[0];

//  echo "<li> 총 회원수 : $total 명 "; 

   // 한화면에 표시될 페이지수 
  $pagenum = 5; 

  // 총페이지수 
  $pages = ceil($total / $pagenum); 

  // 시작변수 
  $s = $pagenum * ($start-1); 

?>

<html>
<head>
 <title>고양이로또쿠폰</title>
 <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
 <link rel='stylesheet' type='text/css' href='css.css'>
</head>

<body topmargin='0' leftmargin='0' bgcolor="#ffffff">
<br><br><br>


<p align=center><b>※ 응모고객수 : <?=$total?>명</b></p>
<table border=1 width=550 bordercolor=lightgrey cellpadding=0 cellspacing=0 align=center bgcolor=#f9f9f9>
  <tr height=30>
     <td align=center width=60>쿠폰코드</td>
     <td width=70 align=center>고객명</td>
     <td align=center width=100>핸드폰</td>
     <td align=center width='%'>이메일</td>
     <td width=60 align=center>메모글</td>
     <td width=80 align=center>응모일</td>
  </tr>
</table>

<?php
  $q3 = "select * from Go_lotto where code = '$code' and cata = '0' and dangchum = '0' ";
	if($Search_Text){ 
     $q3 .= " and code like '%$Search_Text%' or guke like '%$Search_Text%' or hp3 like '%$Search_Text%' or email like '%$Search_Text%' ";
     $href = "&Search_Text=$Search_Text"; 
  } 
  $q3 .= " order by no desc";  // 여기에 넣는게 맞음
  $q3 .= " limit $s, $pagenum"; 
//  echo $query; 
  $r3 = mysql_query($q3, $connect); 
  while($d3 = mysql_fetch_array($r3)){
?>

<table border=0 width=550 bordercolor=lightgrey cellpadding=0 cellspacing=0 align=center>
  <tr height=30>
     <td align=center width=60><?=$d3['code']?></td>
     <td width=70 align=center><?=$d3['guke']?></td>
     <td align=center width=100><?=$d3['hp1']?>-<?=$d3['hp2']?>-<?=$d3['hp3']?></td>
     <td align=center width='%'><?=$d3['email']?></td>
     <td width=60 align=center>
  <?php if($d3['memo']) { ?>
        <a href="lotto_admin_list_memo.php?no=<?= $d3['no']?>" title="메모글보기" rel="facebox">글보기</a>
  <?php } ?>
     </td>
     <td width=80 align=center><?=substr($d3['regdate'],0,10)?></td>
  </tr>
</table>
<?php  }  ?>

<br>
<table border=0 width=550 cellpadding=0 cellspacing=0 align=center>
  <tr>
     <td align=center>

<?php 
    $a = $start - 5; 
    $b = $start + 5; 

    if($a<1) $a = 1; 
    if($b>$pages) $b = $pages; 

    $prev = $start - 10; 
    $next = $start + 10; 

    if($prev<=1) $prev = 1; 
    if($next>=$pages) $next = $pages; 
?> 

<?php if($prev!=1){ ?> 
<a href=<?=$PHP_SELF?>?start=1<?=$href?>&code=<?=$code?>&email=<?=$email?>>맨처음</a> 
<?php } ?> 

<a href=<?=$PHP_SELF?>?start=<?=$prev?><?=$href?>&code=<?=$code?>&email=<?=$email?>>[이전]</a> 

<?php 
   for($i=$a; $i<=$b; $i++){ 

     if($start==$i) {?> 
        <b><?=$i?></b> 
     <?php } else {  ?> 
       <a href=<?=$PHP_SELF?>?start=<?=$i?><?=$href?>&code=<?=$code?>&email=<?=$email?>>[<?=$i?>]</a> 
   <?php } ?> 

<?php } ?> 

<?php if($next!=$pages){ ?> 
<a href=<?=$PHP_SELF?>?start=<?=$next?><?=$href?>&code=<?=$code?>&email=<?=$email?>>[다음]</a> 
<?php } ?> 

<a href=<?=$PHP_SELF?>?start=<?=$pages?><?=$href?>&code=<?=$code?>&email=<?=$email?>>마지막</a> 

<form action=<?=$PHP_SELF?> > 
  <input type=hidden name=code value='<?=$code?>'>
  <input type=hidden name=email value='<?=$email?>'>
  검색 <input type="text" name="Search_Text" class="input_login">
  <input type="submit" value=' 검색 ' > 
</form> 

   </td>
  </tr>
</table>


<?php
   mysql_close($connect);  
   include "lotto_footer.php";
?>