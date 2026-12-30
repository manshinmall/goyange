<?php 
   header("Content-Type: text/html; charset=utf-8"); 
   include "lib/func.php";
   $connect = dbconn();
?>

<html>
<head>
 <link rel='stylesheet' type='text/css' href='css.css'>
</head>
<body>
<form name=email action="email_post.php" method="post">
 <table border=0 width=500>
    <tr><td>cata
        <td><input type=text name=cata STYLE="ime-mode:active" value='고양이'>
    <tr><td>email
        <td><input name="email1" type=text size=15 STYLE="ime-mode:inactive">@<input name=email2 type=text size=30 STYLE="ime-mode:inactive">
            <input type=submit value=' save '>
    <tr><td>email
        <td><input name="email" type=text size=50 STYLE="ime-mode:inactive">
    <tr><td>HP
        <td><input name="hp" type=text size=30 STYLE="ime-mode:inactive">
 </table>
</form>





<?php
  $where = "where 1";

  if(!$start) $start = 1; 

  // 전체 페이지 구하기 
  $query = "select count(*) from Go_email $where ";
  if($Search_Text){
     		$query .= " and (email1 like '%$Search_Text%' or email2 like '%$Search_Text%' or hp like '%$Search_Text%' or cata like '%$Search_Text%')"; 

  }
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);
  $total = $data[0];

  $query = "select * from Go_email " ; 
  $r = mysql_query($query, $connect); 
  $d = mysql_fetch_array($r);



   // 한화면에 표시될 페이지수 
  $pagenum = 15; 

  // 총페이지수 
  $pages = ceil($total / $pagenum);

  // 시작변수 
  $s = $pagenum * ($start-1); 

?>


<!----- 중간 상단 배너 ------->        
        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="650" border="0">
          <tr><td height=2></td></tr>
          <tr>
            <td background='img/sub_tit_bg.gif' width=650 height=35>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>홍보용이메일정보</b></td>
          </tr>
        </TABLE>
<!-----// 중간 상단 배너 ---->

<table id="ta2" width="630" border="0" radius="3" rborder="powderblue" rbgcolor="#ffffff">
 <tr>
  <Td valign="top">


<TABLE border=0 bordercolor=blue align="center" width="650" background="img/title_bg1.gif">
     <tr align="center">
          <td colspan="10" bgcolor="lightgrey"></td>
     </tr>
   <tr align="center" height="30">
	      <td width="8%"><b>No.</b>	
	      <td width="15%"><b>분류</b>
	      <td width=""><b>이메일</b>
        <td width="15%" align=center><b>핸드폰</b>	 
	      <td width="12%" align=center><b>이메일발송</b>
	      <td width="12%" align=center><b>핸드폰발송</b>
	      <td width="10%" align=center><b>날짜</b>
	      <td width="5%" align=center><b>삭제</b>
   </tr>
   <tr>
     <td colspan=10 height=1 bgcolor=lightgrey></td>
   </tr>
  </TABLE>

<?php
  $query = "select * from Go_email $where ";
	if($Search_Text){ 
     		$query .= " and (email1 like '%$Search_Text%' or email2 like '%$Search_Text%' or hp like '%$Search_Text%' or cata like '%$Search_Text%')"; 
     		$href = "&Search_Text=$Search_Text"; 
  } 
  $query .= " order by no desc ";  // 여기에 넣는게 맞음
  $query .= " limit $s, $pagenum"; 
//  echo $query; 
  $result = mysql_query($query, $connect); 
  $cnt = 0;
  while($data = mysql_fetch_array($result)){
?> 

  <?php
    if($cnt%2==0) { 
      $kk = "#ffffff" ; 
      } else { 
      $kk = "#f5f5f5" ;
      }
  ?>

<div align="center">
  <table border=0 cellpadding=0 cellspacing=0 bordercolor=red width="650"> 
    <tr height=30 bgcolor=<?=$kk?>>
	      <td width="8%" align=center><?=$total - $cnt - (($start-1)*$pagenum) ?>	</td>
	      <td width="15%" align=center><?= $data['cata']?></td>
	      <td width="" align=center><?= $data['email1']?>@<?= $data['email2']?>,</td>
	      <td width="15%" align=center><?php if($data['hp']) { echo $data['hp'];} else { echo "&nbsp;";} ?></td>
	      <td width="12%" align=center>
            <a href=step_count.php?step=-1&id=email&no=<?=$data['no']?>&start=<?=$start?>&Search_Text=<?=$Search_Text?><?=$href?>> ◀</a>&nbsp;<?=$data['count_email']?>&nbsp;
      		  <a href=step_count.php?step=1&id=email&no=<?=$data['no']?>&start=<?=$start?>&Search_Text=<?=$Search_Text?><?=$href?>> ▶</a>
	      </td>
	      <td width="12%" align=center>
            <a href=step_count.php?step=-1&id=hp&no=<?=$data['no']?>&start=<?=$start?>&Search_Text=<?=$Search_Text?><?=$href?>> ◀</a>&nbsp;<?=$data['count_hp']?>&nbsp;
      		  <a href=step_count.php?step=1&id=hp&no=<?=$data['no']?>&start=<?=$start?>&Search_Text=<?=$Search_Text?><?=$href?>> ▶</a>
	      </td>
	      <td width="10%" align=center><?=substr($data['regdate'],2,9)?></td>
	      <td width="5%" align=center><a href="email_delete.php?no=<?= $data['no']?>&start=<?=$start?>&Search_Text=<?=$Search_Text?><?=$href?>" onclick="return confirm('정말 삭제할까요?');">삭제</a></td>
   </tr>
   </table>

<?php $cnt++ ;  }   ?>
   <table>
     <tr align="center">
          <td width=650 height=5 bgcolor="#ffffff"></td>
     </tr>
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


   </Td>
 </TR>
</table>
<script>roundTable("ta2");</script>


<br><br><br><br>

  <table border=1 cellpadding=0 cellspacing=0 bordercolor=red width="420">
    <tr height=30>
      <td>
<?php
  $query = "select * from Go_email where 1 " ; 
	if($Search_Text){ 
     		$query .= " and email1 like '%$Search_Text%' or email2 like '%$Search_Text%' or hp like '%$Search_Text%' or cata like '%$Search_Text%'"; 
     		$href = "&Search_Text=$Search_Text"; 
  } 
  $query .= " order by no desc ";  // 여기에 넣는게 맞음
  $query .= " limit $s, $pagenum"; 
  $result = mysql_query($query, $connect); 
  while($data = mysql_fetch_array($result)){

  if($data['email1'] && $data['count_email'] != "-1") {

   echo $data['email1'];
   echo "@";
   echo $data['email2'];
   echo ",";
  } else {
   echo "<font color='red'>";
   echo $data['email1'];
   echo "@";
   echo $data['email2'];
   echo ",";
   echo "</font>";
  }}
?>
  </td></tr>
 </table>
 
</body>
</html>