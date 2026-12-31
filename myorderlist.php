<?php include_once "header.php"; ?>


           <Td align=center valign=top>
      <!----- 중간내용  ------>       

<?php if(!$_SESSION['member_id']) {  ?>
  <script>
   alert (" 로그인 후 이용하시기 바랍니다.")
     location.replace("login.php");
//   location.href="javascript:history.back()"
  </script>

<?php } else { ?>

<?php
  $width = 600;
  $cata = "Go_order_list";
  
  include "admin/chuli.php";

  if(!$start) $start = 1; 

  // 전체 페이지 구하기 
  $query = "select count(*) from $cata where member_id='$member_id' ";
	if($Search_Text){ 
      if($Search_mode==1) {
     		$query .= " and kind_code like '%$Search_Text%' "; 
     		$href = "&Search_Text=$Search_Text"; 
      } else if($Search_mode==2){
     		$query .= " and paper_code like '%$Search_Text%' "; 
     		$href = "&Search_Text=$Search_Text"; 
      }
   } 
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);
  $total = $data[0];

  $query = "select * from $cata " ; 
  $r = mysql_query($query, $connect); 
  $d = mysql_fetch_array($r);

   // 한화면에 표시될 페이지수 
  $pagenum = 15; 

  // 총페이지수 
  $pages = ceil($total / $pagenum);

  // 시작변수 
  $s = $pagenum * ($start-1); 

?>

<!----- 중간 상단 배너
        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="650" border="0">
          <tr><td height=3></td></tr>
          <tr>
            <td background='img/sub_tit_bg.gif' width=600 height=35>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>주문내역리스트</b></td>
          </tr>
          <tr><td height=10></td></tr>
        </TABLE>
// 중간 상단 배너 ---->

  <table border=0 bordercolor=red width="660" align="center" bgcolor=#f9f9f9 cellspacing=0 cellpadding=0> 
    <tr>
       <td align=center><img src="img/mmb-jmny.gif"></td>
    </tr>
    <tr><td height=10></td></tr>
    <tr><td align=right><img src="img/contents_img01.gif" align=absmiddle> <a href="main.htm">HOME</a> > 내 주문내역&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>
    <tr><td height=10></td></tr>
  </table>

     <table border=0 width=655 valign=top cellpadding=0 cellspacing=0>
       <TR><TD background="img/up_myorderlist.gif" width=655 height=36></TR>
       <TR><TD background="img/mu_middle.gif" align=center>
            <br>
            <b><li>입금계좌 : 국민은행 625-21-0410-098 (예금주:김정호)</b>
            <br><br>
       <TR><TD background="img/mu_down.gif" width=655 height=14>
       </TD></TR>
     </table>

<br>



              <table border=0 valign=top cellpadding=0 cellspacing=0 width=632>
                 <tr>
                     <td background="img/sms_b_box01.gif" width=632 height=11 valign=top align=center>
                 </tr>
                 <tr>
                     <TD background="img/sms_b_box02.gif" width=632 valign=top align=center>

<br>

    <div align=right>
       <form action=<?=$PHP_SELF?> style="margin:0px;"> 
          <select name=Search_mode class="select">  
            <option value='1'> 제품명
            <option value='2'> 재질
          </select> 
           <input type="text" name="Search_Text" size=16 style="height:21px;"> <input type="submit" value=' 검색 '>&nbsp;&nbsp;&nbsp;&nbsp;
       </form>
    </div>

<TABLE border=0 align="center" width="<?=$width?>" bgcolor="#ffffff" cellpadding=0 cellspacing=0>
     <tr><td height=10></td></tr>
     <tr align="center">
          <td colspan="20" bgcolor="lightgrey"></td>
     </tr>

		<tr> 
				<td width="<?=$width?>" colspan=20 height="6" background="img/pattern_green.gif"><img src="img/space.gif" width="1" height="6"></td> 
		</tr> 
 		 <tr class="boardtop_green">
	      <td width="5%" class="boardtop_green" align=center>&nbsp;&nbsp;<b>No.</b>
				<td width="5" class="boardtop_green"><img src="img/bar_line_green.gif" width="5" height="30"></td> 
        <td width="" class="boardtop_green"><b>제품명</b>
				<td width="5" class="boardtop_green"><img src="img/bar_line_green.gif" width="5" height="30"></td> 
	      <td width="12%" class="boardtop_green"><b>재질</b>
				<td width="5" class="boardtop_green"><img src="img/bar_line_green.gif" width="5" height="30"></td> 
	      <td width="8%" class="boardtop_green"><b>단/양면</b>
				<td width="5" class="boardtop_green"><img src="img/bar_line_green.gif" width="5" height="30"></td> 
	      <td width="15%" class="boardtop_green"><b>수량(건수)</b>
				<td width="5" class="boardtop_green"><img src="img/bar_line_green.gif" width="5" height="30"></td> 
	      <td width="8%" class="boardtop_green"><b>가격</b>
				<td width="5" class="boardtop_green"><img src="img/bar_line_green.gif" width="5" height="30"></td> 
	      <td width="12%" class="boardtop_green"><b>주문일</b>
				<td width="5" class="boardtop_green"><img src="img/bar_line_green.gif" width="5" height="30"></td> 
	      <td width="11%" class="boardtop_green"><b>처리</b>
	 </tr> 
   <tr><td height=10></td></tr>
  </TABLE>

<?php
  if($total != 0) { // 내용없음

  $query = "select * from $cata where member_id='$member_id' " ; 
	if($Search_Text){ 
      if($Search_mode==1) {
     		$query .= " and kind_code like '%$Search_Text%' "; 
     		$href = "&Search_Text=$Search_Text"; 
      } else if($Search_mode==2){
     		$query .= " and paper_code like '%$Search_Text%' "; 
     		$href = "&Search_Text=$Search_Text"; 
      }
   } 
  $query .= " order by no desc";  // 여기에 넣는게 맞음
  $query .= " limit $s, $pagenum"; 
//  echo $query; 
  $result = mysql_query($query, $connect); 
  $cnt = 0;
  while($data = mysql_fetch_array($result)){
?> 

<div align="center">
  <table border=0 bordercolor=red width="<?=$width?>" align="center" cellpadding=0 cellspacing=0> 
    <tr height=30 onMouseOver=this.style.backgroundColor='#dcebff' onMouseOut=this.style.backgroundColor='#ffffff'>
	      <td width="35" align=center><?=$total - $cnt - (($start-1)*$pagenum) ?>	
        <td width=5>&nbsp;</td>
        <td width=""><?= $data['kind_code']?>	 
        <td width=5>&nbsp;</td>
	      <td width="100"><?= $data['paper_code']?>
        <td width=5>&nbsp;</td>
	      <td width="50"><?= $data['color_code']?>
        <td width=5>&nbsp;</td>
	      <td width="100"><?=number_format((float)$data['qty_code'])?>매 (<?= $data['product_num']?>건)
        <td width=5>&nbsp;</td>
	      <td width="8%" align=center><?=number_format((float)$data['price'])?>
        <td width=5>&nbsp;</td>
 <?php if($data['chuli'] == "1") { ?>
	      <td width="12%" align=center><a href="delete_ownorder.php?no=<?= $data['no']?>&start=<?=$start?>" onclick="return confirm('정말 주문을 취소할까요?');"><font color=red><b>[주문취소]</b></font></a>
 <?php } else { ?>
	      <td width="12%" align=center><?=substr($data['regdate'],0,10)?>
 <?php } ?>
        <td width=5>&nbsp;</td>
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
  }   
?>

<?php } else { ?>
  <table border=0 bordercolor=red width="550" align="center"> 
    <tr><td height=5></td></tr>
    <tr><td align=center> <font color=gray>주문내역이 없습니다.</font></td></tr>
    <tr><td height=10></td></tr>
    <tr height="1">
       <td colspan="4" height=1 bgcolor="lightgrey"></td>
   </tr>
  </table>
<?php } ?>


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

<a href=<?=$PHP_SELF?>?start=<?=$prev?><?=$href?>&cata=<?=$cata?>&Search_mode=<?=$Search_mode?>><img src="img/bt_pre1.gif" border=0 align=absmiddle></a> &nbsp;

<?php 
   for($i=$a; $i<=$b; $i++){ 

     if($start==$i) {?> 
        <b><?=$i?></b> 
     <?php } else {  ?> 
       <a href=<?=$PHP_SELF?>?start=<?=$i?><?=$href?>&cata=<?=$cata?>&Search_mode=<?=$Search_mode?>>[<?=$i?>]</a> 
   <?php } ?> 

<?php } ?> 

<?php if($next!=$pages){ ?> 
<a href=<?=$PHP_SELF?>?start=<?=$next?><?=$href?>&Search_mode=<?=$Search_mode?>>[다음]</a> 
<?php } ?> 

&nbsp;&nbsp;<a href=<?=$PHP_SELF?>?start=<?=$pages?><?=$href?>&Search_mode=<?=$Search_mode?>><img src="img/bt_next1.gif" border=0 align=absmiddle></a> 

</div>

<br><br>
                     </TD>
                 </tr>
                 <tr>
                     <td background="img/sms_b_box03.gif" width=632 height=12 valign=top align=center></td>
                 </tr>
              </table>


      <!-----// 중간내용  ------>
           </Td>
         </tr>
       </table>    
    </TD>

<?php } include_once "footer.php";?>
