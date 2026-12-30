<?php
   include "lotto_header.php";
   include "lib/func.php";
   $connect = dbconn();
?>


 <title>고양이로또쿠폰</title>
 <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
 <link rel='stylesheet' type='text/css' href='css.css'>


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


<!--- 내용시작 ------->

<?php
  if(!$start) $start = 1; 

  // 전체 페이지 구하기 
  $query = "select count(*) from Go_gongji where cata = 'lotto' ";
  if($Search_Text){
     		$query .= " and subject like '%$Search_Text%' "; 

  }
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);
  $total = $data[0];

  $query = "select * from Go_gongji where cata = 'lotto' " ; 
  $r = mysql_query($query, $connect); 
  $d = mysql_fetch_array($r);



   // 한화면에 표시될 페이지수 
  $pagenum = 8; 

  // 총페이지수 
  $pages = ceil($total / $pagenum);

  // 시작변수 
  $s = $pagenum * ($start-1); 

?>




              <table border=0 valign=top cellpadding=0 cellspacing=0 width=632>
                 <tr>
                     <TD valign=top align=center>


<TABLE border=0 align="center" width="500" cellpadding=0 cellspacing=0>
<?php if ($_SESSION['member_id'] == "bimchi") { ?>
     <tr>
        <td align=right colspan=5 height=30><a href="../gongji_write.php">글쓰기</a></td>
     </tr>
<?php } else { echo "&nbsp;" ; } ?>

    <tr><td colspan=8><a href="gongji_list.php">전체보기</a></td></tr>
		<tr> 
				<td width="500" colspan=8 height="6" background="img/pattern_green.gif"><img src="img/space.gif" width="1" height="6"></td> 
		</tr> 
 		 <tr class="boardtop_green"> 
				<td width="8%" class="boardtop_green">No.</td> 
				<td width="5" class="boardtop_green"><img src="img/bar_line_green.gif" width="5" height="30"></td> 
				<td width="" class="boardtop_green">공 지 내 용</td> 
				<td width="5" class="boardtop_green"><img src="img/bar_line_green.gif" width="5" height="30"></td> 
				<td width="15%" class="boardtop_green">등록일</td> 
	 </tr> 
  </TABLE>

<?php
  $query = "select * from Go_gongji where cata = 'lotto' " ; 
	if($Search_Text){ 
     		$query .= " and subject like '%$Search_Text%' "; 
     		$href = "&Search_Text=$Search_Text"; 
  } 
  $query .= " order by no desc";  // 여기에 넣는게 맞음
  $query .= " limit $s, $pagenum"; 
//  echo $query; 
  $result = mysql_query($query, $connect); 
  $cnt = 0;
  while($data = mysql_fetch_array($result)){
?> 

<div>
  <table border=0 cellpadding=0 cellspacing=0 width="500" align="center"> 
    <tr height=30 onMouseOver=this.style.backgroundColor='' onMouseOut=this.style.backgroundColor=''>
	      <td width="8%" align=center><?=$total - $cnt - (($start-1)*$pagenum) ?>	</td>
        <td width="%"><div class="technology" style="margin:0px;">&nbsp;&nbsp;&nbsp;<a href="gongji_view.php?no=<?= $data['no']?>" rel='facebox' onfocus='this.blur()'><font color=gray><?= $data['subject']?></font></a></div></td>
<!--	      <td width="8%" align=center><?= $data['count']?></td>  -->
	      <td width="15%" align=center><?=substr($data['regdate'],0,10)?></td>
<?php
   if ($_SESSION['member_id'] == "bimchi" || $_SESSION['member_id'] == "chandjs") {
         echo " <td width='3%' align='center'><a href='../delete_gongji_list.php?no={$data['no']}&where=lotto'>D</a></td> ";
         echo " <td width='3%' align='center'><a href='../gongji_edit.php?no={$data['no']}'>E</a></td> ";
       }
?>
   </tr>
   <tr height="1">
     <td colspan="4" height="1" background="img/dot.gif" width=550></td>
   </tr>
 </table>

<?php $cnt++ ;  }   ?>
   <table>

     <tr align="center">
          <td width=500 height=1 bgcolor="lightgrey"></td>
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



<br><br>
                     </TD>
                 </tr>
              </table>

<!---// 내용시작끝 ------->


<?php
    mysql_close($connect);  
    include_once "lotto_footer.php"; 
?> 