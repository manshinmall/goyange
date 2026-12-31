<?php include_once "header.php"; ?>


           <Td align=center valign=top>
      <!----- 중간내용  ------>       

<?php if(!$_SESSION['member_id']) {  ?>
  <script>
   alert (" 로그인 후 이용하시기 바랍니다.")
   location.href="javascript:history.back()"
  </script>

<?php } else { ?>


<?php
  $cata = "Go_point";

  if(!$start) $start = 1; 

  // 전체 페이지 구하기 
  $query = "select count(*) from $cata where member_id='$member_id' ";
  if($Search_Text){
     		$query .= " and memo like '%$Search_Text%' or regdate like '%$Search_Text%' "; 

  }
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);
  $total = $data[0];

  $query = "select * from $cata " ; 
  $r = mysql_query($query, $connect); 
  $d = mysql_fetch_array($r);


   // 한화면에 표시될 페이지수 
  $pagenum = 20; 

  // 총페이지수 
  $pages = ceil($total / $pagenum);

  // 시작변수 
  $s = $pagenum * ($start-1); 

?>

<!----- 중간 상단 배너 
        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="650" border="0">
          <tr><td height=2></td></tr>
          <tr>
            <td background='img/sub_tit_bg.gif' width=650 height=35>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>포인트내역</b></td>
          </tr>
          <tr><td height=15></td></tr>
          <tr><td align=right><img src="img/contents_img01.gif" align=absmiddle> <a href="main.htm">HOME</a> > 포인트적립내역</td></tr>
        </TABLE>
// 중간 상단 배너 ---->


  <table border=0 bordercolor=red width="660" align="center" bgcolor=#f9f9f9 cellspacing=0 cellpadding=0> 
    <tr>
       <td align=center><img src="img/mmb-point.gif"></td>
    </tr>
    <tr><td height=10></td></tr>
    <tr><td align=right><img src="img/contents_img01.gif" align=absmiddle> <a href="main.htm">HOME</a> > 포인트적립내역&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>
    <tr><td height=10></td></tr>
  </table>


              <table border=0 valign=top cellpadding=0 cellspacing=0 width=632>
                 <tr>
                     <td background="img/sms_b_box01.gif" width=632 height=11 valign=top align=center>
                 </tr>
                 <tr>
                     <TD background="img/sms_b_box02.gif" width=632 valign=top align=center>

<br>


<TABLE border=0 bordercolor=blue align="center" width="600" bgcolor="" cellpadding=0 cellspacing=0>
    <tr><td height=10></td></tr>
		<tr> 
				<td width="600" colspan=11 height="6" background="img/pattern_green.gif"><img src="img/space.gif" width="1" height="6"></td> 
		</tr> 
    <tr align="center" height="30" bgcolor="white">
	      <td width="12%" class="boardtop_green"><b>아이디</b>
				<td width="5" class="boardtop_green"><img src="img/bar_line_green.gif" width="5" height="30"></td> 
        <td width="43%" class="boardtop_green"><b>적립내역</b>
				<td width="5" class="boardtop_green"><img src="img/bar_line_green.gif" width="5" height="30"></td> 
	      <td width="10%" class="boardtop_green"><b>적립전</b>
				<td width="5" class="boardtop_green"><img src="img/bar_line_green.gif" width="5" height="30"></td> 
	      <td width="12%" class="boardtop_green"><b>적립포인트</b>
				<td width="5" class="boardtop_green"><img src="img/bar_line_green.gif" width="5" height="30"></td> 
	      <td width="10%" class="boardtop_green"><b>적립후</b>
				<td width="5" class="boardtop_green"><img src="img/bar_line_green.gif" width="5" height="30"></td> 
	      <td width="12%" class="boardtop_green"><b>변동일</b>
    </tr>
    <tr>
        <td colspan=11 height=1 bgcolor=lightgrey></td>
    </tr>
  </TABLE>


<?php
  $query = "select * from $cata where member_id='$member_id' " ; 
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);
?>

<?php if($data[0]) { ?>

<?php
  $query = "select * from $cata where member_id='$member_id' " ; 
	if($Search_Text){ 
     		$query .= " and memo like '%$Search_Text%' or regdate like '%$Search_Text%'"; 
     		$href = "&Search_Text=$Search_Text"; 
  } 
  $query .= " order by no desc";  // 여기에 넣는게 맞음
  $query .= " limit $s, $pagenum"; 
//  echo $query; 
  $result = mysql_query($query, $connect); 
  while($data = mysql_fetch_array($result)){
?> 

<div align="center">

  <table border=0 bordercolor=red width="600" align="center"> 
    <tr height=25>
	      <td width="12%" align=center><?= $data['member_id']?>
        <td width="5">
        <td width="43%" align=left>&nbsp;&nbsp;&nbsp;&nbsp;<?= $data['memo']?>	 
        <td width="5">
	      <td width="10%" align=center><?=number_format((float)$data['point_bf'])?>
        <td width="5">
	      <td width="12%" align=center><?=number_format((float)$data['point_add'])?>
        <td width="5">
	      <td width="10%" align=center><?=number_format((float)$data['point_af'])?>
        <td width="5">
	      <td width="12%" align=center><?=substr($data['regdate'],0,10)?>
   </tr>

   <tr height="1">
     <td colspan="11" height="1" background="img/dotline.gif"></td>
   </tr>
   </table>

<?php  } ?>
<?php  } else { ?>
  <table border=0 bordercolor=red width="600" align="center"> 
    <tr height=25>
      <td align=center valign=bottom><font color=gray>※ 적립내역이 없습니다.</font></td>
    </tr>
   </table>
<?php } ?>

   <table>
     <tr align="center">
          <td width=650 height=1 bgcolor="lightgrey"></td>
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

<!------- 삭제
<form action=<?=$PHP_SELF?> > 
  <input type="text" name="Search_Text"> 
  <input type="submit" value=' 검색 ' > 
</form> 
//----------->

</div>




<br><br><br>
                     </TD>
                 </tr>
                 <tr>
                     <td background="img/sms_b_box03.gif" width=632 height=12 valign=top align=center>
                 </tr>
              </table>


<!---// 중간내용끝 ------->

           </Td>
         </tr>
       </table>    
    </TD>

<?php } include_once "footer.php";?>
