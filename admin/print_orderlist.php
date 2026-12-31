<?php
  session_start();   // 제일 먼저 들어와야 함
   
  include "lib.php"; 
  $connect = dbconn(); 
?>


<head>
<title>:::::: 관리자화면 - 주문리스트 ::::::</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<link rel='stylesheet' href='../css.css' type='text/css'>
</head>

<?php

 include "chuli.php";

  if(!$start) $start = 1; 

  // 전체 페이지 구하기 
  $query = "select count(*) from Go_order_list where 1 ";
  if($Search_Text){
     		$query .= " and kind_code like '%$Search_Text%' or name like '%$Search_Text%' or member_id like '%$Search_Text%' "; 

  }
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);
  $total = $data[0];

  $query = "select * from Go_order_list " ; 
  $r = mysql_query($query, $connect); 
  $d = mysql_fetch_array($r);



   // 한화면에 표시될 페이지수 
  $pagenum = 15; 

  // 총페이지수 
  $pages = ceil($total / $pagenum);

  // 시작변수 
  $s = $pagenum * ($start-1); 

?>


<?php
  // 총판매액 보기
//  $query = "select SUM(price) from Go_order_list where 1 ";
//  $result = mysql_query($query, $connect); 
//  $data = mysql_fetch_array($result);
//  $elma = $data[0];
//  echo number_format((float)$elma);
?>



<TABLE border=0 bordercolor=blue align="center" width="98%" bgcolor="">
   <tr align="center" height="30" bgcolor="mistyrose">
	      <td width="4%"><b>No.</b>
        <td width="13%"><b>주문자</b>
        <td width=""><b>제품명</b>
	      <td width="13%"><b>재질</b>
	      <td width="10%"><b>단/양면</b>
	      <td width="8%"><b>수량(건수)</b>
	      <td width="6%"><b>가격</b>
	      <td width="6%"><b>첨부</b>
	      <td width="8%"><b>주문일</b>
	      <td width="11%"><b>처리</b>
	      <td width="7%">&nbsp;</td>
   </tr>
  </TABLE>

<?php
  $query = "select * from Go_order_list where 1 " ; 
	if($Search_Text){ 
     		$query .= " and kind_code like '%$Search_Text%' or name like '%$Search_Text%' or member_id like '%$Search_Text%' "; 
     		$href = "&Search_Text=$Search_Text"; 
  } 
  $query .= " order by no desc";  // 여기에 넣는게 맞음
  $query .= " limit $s, $pagenum"; 
//  echo $query; 
  $result = mysql_query($query, $connect); 
  while($data = mysql_fetch_array($result)){
?> 


<div align="center">

  <table border=0 bordercolor=red width="98%" align="center" cellpadding=0 cellspacing=0>
    <tr height=30 onMouseOver=this.style.backgroundColor='#dcebff' onMouseOut=this.style.backgroundColor='#ffffff'>
	      <td width="4%" align=center><a href='copy_printlist.php?no=<?= $data['no']?>&name=<?= $data['name']?>&start=<?=$start?>&Search_Text=<?=$Search_Text?>'><?= $data['no']?></a></td>
	      <td width="13%"><a href="memberlist.php?Search_Text=<?= $data['member_id']?>">
<?php if($data['chu1000'] == "printmong"){?>
	         <b><font color="darkblue"><?= $data['name']?></font></b>
<?php }else{?>
	         <?=$data['name']?>
<?php }?>
	      </a></td>
        <td width=""><b><a href="#" onclick="window.open('print_orderview.php?no=<?= $data['no']?>','인쇄물주문내역','width=600,height=530,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?= $data['kind_code']?> <?php if($data['size_code']) { ?> (<?= $data['size_code']?>) <?php } ?></a></td>
	      <td width="13%"><?= $data['paper_code']?>
	      <td width="10%"><?= $data['color_code']?><?php if($data['design']) { ?> (<?= $data['design']?>) <?php } ?>
	      <td width="8%"><?=number_format((float)$data['qty_code'])?><?php if($data['kind_code'] == "팜플렛") {?>권<?php } else { ?>매<?php } ?>(<?= $data['product_num']?>명분)
	      <td width="6%" align=center><?=number_format((float)$data['price'])?>
	      <td width="6%" align=center>
	                <?php if($data['upfile']) { ?>  
	                      <a href='download.php?filename=<?=$data['upfile2']?>'>다운</a>
	                <?php   }  ?>
	      <td width="8%" align=center><a href=del_print_orderlist.php?no=<?= $data['no']?> onclick="return confirm('정말 삭제할까요?');">
<?php if($data['addr'] == "11"){ // 가짜주문일 때?>
	        <b><?=substr($data['regdate'],5,16)?></a></b>
<?php }else{?>
	        <?=substr($data['regdate'],5,16)?></a>
<?php }?>
	      </td>

<?php if ($data['chuli'] == 1) { ?>
	      <td width="11%" align=center>&nbsp;<b><font color=red><?=$l[$data['chuli']]?></font></b></td>
<?php } else { ?>
	      <td width="11%" align=center>&nbsp;<?=$l[$data['chuli']]?></td>
<?php } ?>
        <td width="7%" align=center><a href=step_print.php?step=-1&no=<?= $data['no']?><?=$href?>> ◀</a>&nbsp;
      		    		                  <a href=step_print.php?step=1&no=<?=$data['no']?><?=$href?>> ▶</a></td>
   </tr>

   <tr height="1">
     <td colspan="8" height="1" background="img/dotline.gif"></td>
   </tr>
   </table>

<?php   }   ?>
   <table width=98%>
     <tr align="center">
          <td height=5 bgcolor="#ffffff"></td>
     </tr>
     <tr align="center">
          <td height=1 bgcolor="#888888"></td>
     </tr>
   </table>

<br>

<div align="center">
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
<a href=<?=$PHP_SELF?>?start=1<?=$href?>>맨처음</a> 
<?php } ?> 

<a href=<?=$PHP_SELF?>?start=<?=$prev?><?=$href?>&cata=<?=Go_print?>>[이전]</a> 

<?php 
   for($i=$a; $i<=$b; $i++){ 

     if($start==$i) {?> 
        <b><?=$i?></b> 
     <?php } else {  ?> 
       <a href=<?=$PHP_SELF?>?start=<?=$i?><?=$href?>&cata=<?=Go_print?>>[<?=$i?>]</a> 
   <?php } ?> 

<?php } ?> 

<?php if($next!=$pages){ ?> 
<a href=<?=$PHP_SELF?>?start=<?=$next?><?=$href?>>[다음]</a> 
<?php } ?> 

<a href=<?=$PHP_SELF?>?start=<?=$pages?><?=$href?>>마지막</a> 

<form action=<?=$PHP_SELF?> > 
  <input type="text" name="Search_Text"> 
  <input type="submit" value=' 검색 ' > 
</form> 
</div>

  </TD>
   </TR>
</TABLE>

<?php
    mysql_close($connect);  
?> 