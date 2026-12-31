<?php
if (is_dir('/home/bimchi/www/tmp') && is_writable('/home/bimchi/www/tmp')) @session_save_path('/home/bimchi/www/tmp');
session_cache_limiter('nocache, must_revalidate');
session_cache_expire('180');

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
  $query = "select count(*) from Go_member where 1 ";
  if($Search_Text){
     $query .= " and name like '%$Search_Text%' or member_id like '%$Search_Text%' or hp like '%$Search_Text%' or memo like '%$Search_Text%' or email like '%$Search_Text%' ";

  }
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);
  $total = $data[0];

  echo "<li> 총 회원수 : $total 명 "; 

   // 한화면에 표시될 페이지수 
  $pagenum = 20; 

  // 총페이지수 
  $pages = ceil($total / $pagenum); 

  // 시작변수 
  $s = $pagenum * ($start-1); 

?>

<html>
<head>
<title>:::::: 관리자화면 - 회원리스트 ::::::</title>
<meta http-equiv="Content-Type" content="text/html; charset=euc-kr">
<link rel='stylesheet' href='../css.css' type='text/css'>
</head>

<body>

<TABLE align="center" cellSpacing=0 cellPadding=5 width="98%" bgcolor="khaki" border="1" bordercolor="white">
     <tr align="center" height=30><center>
	     <td width="4%"><b><a href=member_list.php?sort=no>no</a></b>
	     <td width="7%"><b>아이디</b>
	     <td width="12%"><b>이름</b>
       <td width="8%"><b>추천인</b>
<!--	     <td width="10%"><b>Tel</b> -->
	     <td width="8%"><b>Hp</b>
	     <td width="15%"><b>이메일</b>
	     <td width="5%"><b>포인트</b>
	     <td width=""><b>주소</b>
	     <td width="8%"><b>최근</b>
	     <td width="8%"><b>가입일</b>
	     <td width="4%"><b>Open</b>
     </tr>
  </TABLE>

<?php
  $query = "select * from Go_member where 1 " ; 
	if($Search_Text){ 
     		$query .= " and name like '%$Search_Text%' or member_id like '%$Search_Text%' or hp like '%$Search_Text%' or memo like '%$Search_Text%' or email like '%$Search_Text%' ";
     		$href = "&Search_Text=$Search_Text"; 
  } 
  $query .= " order by no desc";  // 여기에 넣는게 맞음
  $query .= " limit $s, $pagenum"; 
//  echo $query; 
  $result = mysql_query($query, $connect); 
  while($data = mysql_fetch_array($result)){
?>

   <TABLE align="center" width="98%" bgcolor="" border="0" bordercolor="#eee" cellpadding=0 cellspacing=0>
      <tr height=24 onMouseOver=this.style.backgroundColor='#dcebff' onMouseOut=this.style.backgroundColor='#ffffff'>
	      <td width="4%" align=center><?= $data['no']?></td>
	      <td width="7%"><a href="print_orderlist.php?Search_Text=<?= $data['member_id']?>"><?= $data['member_id']?></a></td>
	      <td width="12%"><a href="#" onclick="window.open('memberview.php?no=<?= $data['no']?>','회원상세정보','width=600,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><b><?= $data['name']?></b></a></td>
	      <td width="8%"><a href="memberlist.php?Search_Text=<?= $data['chu1000']?>"><?= $data['chu1000']?></a></td>
<!--		      <td width="10%"><?= $data['tel']?></td> -->
	      <td width="8%"><?= $data['hp']?></td>
        <td width="15%"><?= $data['email']?></td>
        <td width="5%"><a href="#" onclick="window.open('pointview.php?no=<?= $data['no']?>','포인트보기','width=600,height=600,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?=number_format((float)$data['point'])?></a></td>
	      <td width="" align=left>&nbsp;<?= $data['addr']?></td>
<!--	      <td width="5%" align="center"><a href="#" onclick="window.open('pointview.php?no=<?= $data['no']?>','포인트내역','width=400,height=250,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><?=number_format((float)$data['point'])?></a> -->
	      <td width="8%" align="center"><?=substr($data['last_login'],5,11)?></td>
	      <td width="8%" align="center"><a href=del_member.php?no=<?= $data['no']?> onclick="return confirm('정말 삭제할까요?');"><?=substr($data['regdate'],5,11)?></a></td>
        <td width="4%" align=center><?= $data['open']?></td>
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