<?php
if (is_dir('/home/bimchi/www/tmp') && is_writable('/home/bimchi/www/tmp')) @session_save_path('/home/bimchi/www/tmp');
session_cache_limiter('nocache, must_revalidate');
session_cache_expire('180');

   session_start();
   include "lib/func.php";
   $connect = dbconn();
?>

 <link rel='stylesheet' type='text/css' href='css.css'>

<body bgcolor="ffffff">

<?php if(!$_SESSION['member_id']) {  ?>
  <script>
//     location.href="join.php";
   alert (" 로그인 후 이용하시기 바랍니다.")
   window.close();
  </script>

<?php } else { ?>

<?php
  $width = 620;
  $cata = "Go_order_list";
  
  include "admin/chuli.php";

  if(!$start) $start = 1; 

  // 전체 페이지 구하기 
  $query = "select count(*) from $cata where member_id='$id' ";
  if($Search_Text){
     		$query .= " and kind_code like '%$Search_Text%' "; 

  }
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);
  $total = $data[0];

  $query = "select * from $cata " ; 
  $r = mysql_query($query, $connect); 
  $d = mysql_fetch_array($r);


  $q9 = "select * from Go_member where member_id = '$id' " ; 
  $r9 = mysql_query($q9, $connect); 
  $d9 = mysql_fetch_array($r9);

   // 한화면에 표시될 페이지수 
  $pagenum = 15; 

  // 총페이지수 
  $pages = ceil($total / $pagenum);

  // 시작변수 
  $s = $pagenum * ($start-1); 

?>

<!----- 중간 상단 배너 ------->        
        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="650" border="0">
          <tr><td height=3></td></tr>
          <tr>
            <td background='img/sub_tit_bg.gif' width=600 height=35>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>추천릴레이 - 주문상세내역</b></td>
          </tr>
          <tr><td height=10></td></tr>
        </TABLE>
<!-----// 중간 상단 배너 ---->


<TABLE border=0 bordercolor=blue align="center" width="<?=$width?>" bgcolor="#ffffff" cellpadding=0 cellspacing=0>
     <tr><td height=5></td></tr>
     <tr><td align=center colspan=20>※ <?=$d9['name']?> (ID : <?=$id?>) 님 주문내역</td></tr>
     <tr><td height=5></td></tr>
     <tr align="center">
          <td colspan="20" bgcolor="lightgrey"></td>
     </tr>
		<tr> 
				<td width="620" colspan=20 height="6" background="img/pattern_green.gif"><img src="img/space.gif" width="1" height="6"></td> 
		</tr> 
   <tr align="center" height="30" bgcolor="#ffffff" class="boardtop_green">
	      <td width="8%" class="boardtop_green"><b>No.</b>
				<td width="5" class="boardtop_green"><img src="img/bar_line_green.gif" width="5" height="30"></td> 
        <td width="" class="boardtop_green"><b>제품명</b>
				<td width="5" class="boardtop_green"><img src="img/bar_line_green.gif" width="5" height="30"></td> 
	      <td width="15%" class="boardtop_green"><b>재질</b>
				<td width="5" class="boardtop_green"><img src="img/bar_line_green.gif" width="5" height="30"></td> 
	      <td width="10%" class="boardtop_green"><b>단/양면</b>
				<td width="5" class="boardtop_green"><img src="img/bar_line_green.gif" width="5" height="30"></td> 
	      <td width="15%" class="boardtop_green"><b>수량(건수)</b>
				<td width="5" class="boardtop_green"><img src="img/bar_line_green.gif" width="5" height="30"></td> 
	      <td width="8%" class="boardtop_green"><b>가격</b>
				<td width="5" class="boardtop_green"><img src="img/bar_line_green.gif" width="5" height="30"></td> 
	      <td width="12%" class="boardtop_green"><b>주문일</b>
				<td width="5" class="boardtop_green"><img src="img/bar_line_green.gif" width="5" height="30"></td> 
	      <td width="11%" class="boardtop_green"><b>처리</b>
   </tr>
   <tr>
     <td colspan=20 height=1 bgcolor=lightgrey></td>
   </tr>
  </TABLE>

 <?php if($total == 0) { ?>
  <table border=0 bordercolor=red width="<?=$width?>" align="center"> 
     <tr><td height=5></td></tr>
     <tr>
       <td colspan=20 align=center><font color=gray>::: 주문내역이 없습니다. :::</font></td>
     </tr>
     <tr><td height=5></td></tr>
   </table>
 <?php } else { ?>

<?php
  $query = "select * from $cata where member_id='$id' " ; 
	if($Search_Text){ 
     		$query .= " and kind_code like '%$Search_Text%' "; 
     		$href = "&Search_Text=$Search_Text"; 
  } 
  $query .= " order by no desc";  // 여기에 넣는게 맞음
  $query .= " limit $s, $pagenum"; 
//  echo $query; 
  $result = mysql_query($query, $connect); 
  $cnt = 0;
  while($data = mysql_fetch_array($result)){
?> 

<div align="center">
  <table border=0 bordercolor=red width="<?=$width?>" align="center"> 
    <tr><td height=5></td></tr>
    <tr>
	      <td width="8%" align=center><?=$total - $cnt - (($start-1)*$pagenum) ?>	
        <td width="" align=center><?= $data['kind_code']?>	 
	      <td width="15%" align=center><?= $data['paper_code']?>
	      <td width="10%" align=center><?= $data['color_code']?>
	      <td width="15%" align=center><?=number_format((float)$data['qty_code'])?>매 (<?= $data['product_num']?>명분)
	      <td width="8%" align=center><?=number_format((float)$data['price'])?>
	      <td width="12%" align=center><?=substr($data['regdate'],0,10)?>
 <?php if($data['chuli'] == "1") { ?>
	      <td width="11%" align=center><b><?=$l[$data['chuli']]?></b>
 <?php } else if($data['chuli'] == "2") { ?>
	      <td width="11%" align=center><font color='red'><b><span title="입금확인 후 작업진행됩니다."><?=$l[$data['chuli']]?></span></b></font>
 <?php } else { ?>
	      <td width="11%" align=center><?=$l[$data['chuli']]?>
 <?php } ?>
   </tr>



   <tr height="1">
     <td colspan="20" height="1" background="http://www.proa.kr/Gmember/home/img/dotline.gif"></td>
   </tr>
   </table>

<?php
  $cnt++ ;
  } }
?>

   <table align=center>
		<tr> 
				<td width="620" colspan=20 height="6" background="img/pattern_green.gif"><img src="img/space.gif" width="1" height="6"></td> 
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

<a href=<?=$PHP_SELF?>?start=<?=$prev?><?=$href?>&cata=<?=$cata?>>[이전]</a> 

<?php 
   for($i=$a; $i<=$b; $i++){ 

     if($start==$i) {?> 
        <b><?=$i?></b> 
     <?php } else {  ?> 
       <a href=<?=$PHP_SELF?>?start=<?=$i?><?=$href?>&cata=<?=$cata?>>[<?=$i?>]</a> 
   <?php } ?> 

<?php } ?> 

<?php if($next!=$pages){ ?> 
<a href=<?=$PHP_SELF?>?start=<?=$next?><?=$href?>>[다음]</a> 
<?php } ?> 

<a href=<?=$PHP_SELF?>?start=<?=$pages?><?=$href?>>마지막</a> 
<br><br>
</div>

<div align=center>
   <input type="button" value='창닫기' onclick="window.close();">
</div>

  </TD>
   </TR>
</TABLE>

<?php } ?>
</body>