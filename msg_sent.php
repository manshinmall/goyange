<?php include_once "header.php"; ?>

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
  $query = "select count(*) from Go_msg where from_id = '{$_SESSION['member_id']}' ";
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
            <td background='img/sub_tit_bg.gif' width=650 height=35>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>보낸쪽지보관함</b></td>
          </tr>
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

<TABLE border=0 bordercolor=blue align="center" width="550" background="img/title_bg1.gif">
     <tr>
        <td align=right colspan=4 height=25>
           <a href="msg_write.php">쪽지보내기</a>&nbsp;|&nbsp;<a href="msg_sent.php"><b>보낸쪽지보관함</b></a>
           &nbsp;|&nbsp;<a href="msg_list.php">받은쪽지보관함</a>
        </td>
     </tr>
     <tr align="center">
          <td colspan="4" bgcolor="lightgrey"></td>
     </tr>
   <tr align="center" height="30">
	      <td width="10%"><b>받는이</b>	
        <td width="%"><b>쪽 지 제 목</b>	 
	      <td width="15%"><b>보낸날짜</b>
	      <td width="10%"><b>삭제</b>
   </tr>
   <tr>
     <td colspan=4 height=1 bgcolor=lightgrey></td>
   </tr>
  </TABLE>

<?php
  $query = "select * from Go_msg where from_id = '{$_SESSION['member_id']}' " ; 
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

<div align="center">
  <table border=0 bordercolor=red width="550" align="center"> 
   <tr>
	      <td width="15%"><?= $data['to_id']?></td>
  <?php if($data['count'] == "0") { ?>
        <td width="%"><a href="msg_sent_view.php?no=<?= $data['no']?>">&nbsp;&nbsp;&nbsp;<b><?= $data['subject']?></b></a> <img src="img/new.gif"></td>
  <?php } else { ?>
        <td width="%"><a href="msg_sent_view.php?no=<?= $data['no']?>">&nbsp;&nbsp;&nbsp;<?= $data['subject']?></a></td>
  <?php } ?>
	      <td width="15%" align=center><?=substr($data['regdate'],0,10)?></td>
        <td width='10%' align='center'><a href='delete_msg_list.php?no=<?= $data['no']?>&del=sbox' onclick="return confirm('정말 삭제할까요?');">삭제</td>
   </tr>

   <tr height="1">
     <td colspan="4" height="1" background="img/dotline.gif"></td>
   </tr>

   </table>

<?php   }   ?>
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
  <input type="text" name="Search_Text"> 
  <input type="submit" value=' 검색 ' > 
</form> 
</div>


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
    include_once "footer.php"; 
?> 