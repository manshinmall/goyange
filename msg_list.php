<?php include "header.php"; ?>

<?php
  $leftwidth=150; // 좌측여백
  $tablewidth=270; // 테이블 전체넓이
  $width=80; // 테이블 좌측 넓이
?>


   <Td align=center valign=top>

<!--- 내용시작 ------->

<?php
  if(!$start) $start = 1; 

  // 전체 페이지 구하기 
  $query = "select count(*) from Go_msg where to_id = '{$_SESSION['member_id']}' ";
  if($Search_Text){
     $query .= " and subject like '%$Search_Text%' "; 

  }
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);
  $total = $data[0];

  $query = "select * from Go_msg " ; 
  $r = mysql_query($query, $connect); 
  $d = mysql_fetch_array($r);



   // 한화면에 표시될 페이지수 
  $pagenum = 10; 

  // 총페이지수 
  $pages = ceil($total / $pagenum);

  // 시작변수 
  $s = $pagenum * ($start-1); 

?>


<!----- 중간 상단 배너 
        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="650" border="0">
          <tr><td height=2></td></tr>
          <tr>
            <td background='img/sub_tit_bg.gif' width=650 height=35>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>받은 쪽지보기</b></td>
          </tr>
          <tr><td height=10></td></tr>
          <tr><td align=right><img src="img/contents_img01.gif" align=absmiddle> <a href="main.htm">HOME</a> > 쪽지보관함</td></tr>
        </TABLE>
// 중간 상단 배너 ---->


  <table border=0 bordercolor=red width="660" align="center" bgcolor=#f9f9f9 cellspacing=0 cellpadding=0> 
    <tr>
       <td align=center><img src="img/mmb-msg.gif"></td>
    </tr>
    <tr><td height=10></td></tr>
    <tr><td align=right><img src="img/contents_img01.gif" align=absmiddle> <a href="main.htm">HOME</a> > 쪽지보관함&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>
    <tr><td height=10></td></tr>
  </table>
  

              <table border=0 valign=top cellpadding=0 cellspacing=0 width=632>
                 <tr>
                     <td background="img/sms_b_box01.gif" width=632 height=11 valign=top align=center>
                 </tr>
                 <tr>
                     <TD background="img/sms_b_box02.gif" width=632 valign=top align=center>

<br>

<TABLE border=0 bordercolor=blue align="center" width="550" background="img/title_bg1.gif" cellpadding=0 cellspacing=0>
     <tr>
        <td><img src="img/zzokji81.gif"></td>
        <td align=right colspan=20 height=25><font color="#99cc00"><b>개인정보보호법에 의거 쪽지보내기기능은 제한합니다.</b></font></td>
<!---
        <td align=right colspan=20 height=25>
           <a href="msg_write.php">쪽지보내기</a>&nbsp;|&nbsp; 
    <?php if($_SESSION['member_id'] == "bimchi") { ?>  <a href="msg_sent.php">보낸쪽지보관함</a>&nbsp;|&nbsp; <?php } ?>
           <a href="msg_list.php"><b>받은쪽지보관함</b></a>
        </td>
--->
    </tr>
		<tr> 
				<td width="620" colspan=8 height="6" background="img/pattern_green.gif"><img src="img/space.gif" width="1" height="6"></td> 
		</tr> 
    <tr align="center" height="30" class="boardtop_green">
	      <td width="10%" class="boardtop_green"><b>보낸이</b>	
				<td width="5" class="boardtop_green"><img src="img/bar_line_green.gif" width="5" height="30"></td> 
        <td width="%" class="boardtop_green"><b>쪽 지 제 목</b>	 
				<td width="5" class="boardtop_green"><img src="img/bar_line_green.gif" width="5" height="30"></td> 
	      <td width="15%" class="boardtop_green"><b>받은날짜</b>
				<td width="5" class="boardtop_green"><img src="img/bar_line_green.gif" width="5" height="30"></td> 
	      <td width="10%" class="boardtop_green"><b>삭제</b>
   </tr>
  </TABLE>

<?php

  if($total != 0) { // 내용없음

  $query = "select * from Go_msg where to_id = '{$_SESSION['member_id']}' " ; 
	if($Search_Text){ 
     		$query .= " and subject like '%$Search_Text%' "; 
     		$href = "&Search_Text=$Search_Text"; 
  } 
  $query .= " order by no desc";  // 여기에 넣는게 맞음
  $query .= " limit $s, $pagenum"; 
//  echo $query; 
  $result = mysql_query($query, $connect); 
  while($data = mysql_fetch_array($result)){
?> 

<div align="center" valign="middle">
  <table border=0 bordercolor=red width="550" align="center""> 
          <tr><td height=5></td></tr>
   <tr>
  <?php if($_SESSION['member_id'] == "bimchi") { ?>
	      <td width="15%" align=center><?= $data['from_id']?></td>
  <?php } else { ?>
	      <td width="15%" align=center>관리자</td>
  <?php } ?>
  <?php if($data['count'] == "0") { ?>
        <td width="%">&nbsp;&nbsp;&nbsp;<a href="msg_view.php?no=<?= $data['no']?>"><b><?= $data['subject']?></b></a> <img src="img/new.gif"></td>
  <?php } else { ?>
        <td width="%">&nbsp;&nbsp;&nbsp;<a href="msg_view.php?no=<?= $data['no']?>"><?= $data['subject']?></a></td>
  <?php } ?>
	      <td width="20%" align=center><?=substr($data['regdate'],0,10)?></td>
        <td width='10%' align='center'><a href='delete_msg_list.php?no=<?= $data['no']?>&del=rbox' onclick="return confirm('정말 삭제할까요?');"><img src="img/btn_delete.gif" border=0></td>
   </tr>

   <tr height="1">
     <td colspan="4" height="1" background="img/dotline.gif"></td>
   </tr>

   </table>

<?php   }   ?>
<?php } else { ?>
  <table border=0 bordercolor=red width="550" align="center"> 
    <tr><td height=5></td></tr>
    <tr><td align=center> <font color=gray>쪽지가 없습니다.</font></td></tr>
    <tr height="1">
       <td colspan="4" height="1" background="img/dotline.gif"></td>
   </tr>
  </table>
<?php } ?>
   <table>
     <tr align="center">
          <td width=550 height=5 bgcolor="#ffffff"></td>
     </tr>
     <tr align="center">
          <td width=550 height=1 bgcolor="lightgrey"></td>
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

<a href=<?=$PHP_SELF?>?start=<?=$prev?><?=$href?>>[이전]</a> 

<?php 
   for($i=$a; $i<=$b; $i++){ 

     if($start==$i) {?> 
        <b><?=$i?></b> 
     <?php } else {  ?> 
       <a href=<?=$PHP_SELF?>?start=<?=$i?><?=$href?>>[<?=$i?>]</a> 
   <?php } ?> 

<?php } ?> 

<?php if($next!=$pages){ ?> 
<a href=<?=$PHP_SELF?>?start=<?=$next?><?=$href?>>[다음]</a> 
<?php } ?> 

<a href=<?=$PHP_SELF?>?start=<?=$pages?><?=$href?>>마지막</a> 

<form action=<?=$PHP_SELF?> > 
  <input class="input_login" type="text" name="Search_Text"> 
  <input class="input_login" type="submit" value=' 검색 ' > 
</form> 
</div>


<br>
                     </TD>
                 </tr>
                 <tr>
                     <td background="img/sms_b_box03.gif" width=632 height=12 valign=top align=center>
                 </tr>
              </table>

<br>

<p align=center><a href="http://www.dallant.co.cc" target="_blank"><img src="img/ad_dallantmall.gif" border=0></a></p>

<!---// 내용시작끝 ------->

           </Td>
         </tr>
       </table>    
    </TD>

<?php
    mysql_close($connect);  
    include_once "footer.php"; 
?> 