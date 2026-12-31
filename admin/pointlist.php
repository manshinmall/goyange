<?php
  session_start();   // 제일 먼저 들어와야 함
   
  include "lib.php"; 
  $connect = dbconn(); 
?>

<html>
<head>
<title>:::::: 관리자화면 - 주문리스트 ::::::</title>
<meta http-equiv="Content-Type" content="text/html; charset=euc-kr">
<link rel='stylesheet' href='../../css/css.css' type='text/css'>
</head>

<?php
 if(!$start) $start = 1; 

  // 전체 페이지 구하기 
  $query = "select count(*) from Go_point where 1 ";
  if($Search_Text){
     $query .= " and name like '%$Search_Text%' or member_id like '%$Search_Text%' ";

  }
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);
  $total = $data[0];

  echo "<li> 총 게시물수 : $total 개"; 

   // 한화면에 표시될 페이지수 
  $pagenum = 20; 

  // 총페이지수 
  $pages = ceil($total / $pagenum); 

  // 시작변수 
  $s = $pagenum * ($start-1); 

?>

<html>
<head>
<title>:::::: 관리자화면 - 포인트리스트 ::::::</title>
<meta http-equiv="Content-Type" content="text/html; charset=euc-kr">
<link rel='stylesheet' href='../css.css' type='text/css'>
</head>

<body>

<TABLE align="center" cellSpacing=0 cellPadding=5 width="98%" bgcolor="wheat" border="1" bordercolor="white">
     <tr align="center" height=30><center>
	     <td width="5%"><b><a href=member_list.php?sort=no>no</a></b>
	     <td width="8%"><b>아이디</b>
	     <td width="10%"><b>하부회원</b>
       <td width="8%"><b>적립전</b>
	     <td width="10%"><b>적립포인트</b>
	     <td width="8%"><b>적립후</b>
	     <td width=""><b>메모</b>
	     <td width="20%"><b>적립일</b>
     </tr>
  </TABLE>

<?php
  $query = "select * from Go_point where 1 " ; 
	if($Search_Text){ 
     		$query .= " and name like '%$Search_Text%' or member_id like '%$Search_Text%' "; 
     		$href = "&Search_Text=$Search_Text"; 
  } 
  $query .= " order by no desc";  // 여기에 넣는게 맞음
  $query .= " limit $s, $pagenum"; 
//  echo $query; 
  $result = mysql_query($query, $connect); 
  while($data = mysql_fetch_array($result)){
?>

   <TABLE align="center" cellSpacing=0 cellPadding=5 width="98%" bgcolor="" border="0" bordercolor="#eee">
     <tr height=20>
        <center>
	      <td width="5%" align=center><?= $data['no']?></td>
	      <td width="8%" align=center><?= $data['member_id']?></td>
	      <td width="10%" align=center><?= $data['name']?></td>
	      <td width="8%" align=center><?=number_format((float)$data['point_bf'])?></td>
	      <td width="10%" align=center><?=number_format((float)$data['point_add'])?></td>
        <td width="8%" align=center><?=number_format((float)$data['point_af'])?></td>
        <td width=""><?= $data['memo']?></td>
	      <td width="20%" align=center><a href="del_pointlist.php?no=<?= $data['no']?>&member=<?= $data['member_id']?>&point_add=<?= $data['point_add']?>" onclick="return confirm('정말 삭제할까요?');"><?= $data['regdate']?></a></td>
        </center>
     </tr>
   </table>

<?php   }   ?>

<hr width=98%>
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
  아이디/이름 <input type="text" name="Search_Text"> 
  <input type="submit" value=' 검색 ' > 
</form> 

</body>
</html>

<?php
    mysql_close($connect);  
?>
</html>