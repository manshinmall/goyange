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
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<link rel='stylesheet' href='../../css/css.css' type='text/css'>
</head>

<?php
 if(!$start) $start = 1; 

  // 전체 페이지 구하기 
  $query = "select count(*) from Go_lotto where 1 ";
  if($Search_Text){
     $query .= " and gongsi like '%$Search_Text%' or guke like '%$Search_Text%' or hp3 like '%$Search_Text%' or code like '%$Search_Text%' ";

  }
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);
  $total = $data[0];

  echo "<li> 총 등록수 : $total 명 "; 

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
	     <td width="3%"><b><a href=member_list.php?sort=no>no</a></b>
	     <td width="3%" align="center"><b>분류</b>
	     <td width="7%"><b>광고주</b>
	     <td width="7%" align="center"><b>고객</b>
       <td width="8%" align="center"><b>코드</b>
	     <td width="8%"><b>Hp</b>
	     <td width="15%"><b>이메일</b>
	     <td width="20%"><b>메모</b>
	     <td width="8%"><b>등록일</b>
     </tr>
  </TABLE>

<?php
  $query = "select * from Go_lotto where 1 " ; 
	if($Search_Text){ 
     $query .= " and gongsi like '%$Search_Text%' or guke like '%$Search_Text%' or hp3 like '%$Search_Text%' or code like '%$Search_Text%' ";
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
	      <td width="3%" align=center><?= $data['no']?></td>
  	    <td width="3%" align="center"><?= $data['cata']?></td>
	      <td width="7%" align="center"><?= $data['gongsi']?></td>
	      <td width="7%" align="center"><b><?= $data['guke']?></b></a></td>
	      <td width="8%" align="center"><?= $data['code']?></a></td>
	      <td width="8%" align="center"><?= $data['hp1']?>-<?= $data['hp2']?>-<?= $data['hp3']?></td>
        <td width="15%" align="center"><?= $data['email']?></td>
	     <td width="20%" align="center"><?= $data['memo']?></td>
	      <td width="8%" align="center"><a href=del_lotto.php?no=<?= $data['no']?> onclick="return confirm('정말 삭제할까요?');"><?=substr($data['regdate'],5,11)?></a></td>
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