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
  $query = "select count(*) from Go_price where bunru = '카다록' ";
  if($Search_Text){
     $query .= " and bunru like '%$Search_Text%' or paper like '%$Search_Text%'";

  }
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);
  $total = $data[0];

  echo "<li> 총 등록수 : $total 건 "; 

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


<FORM name="price_catalog" action="price_post.php" method="post">
 <TABLE align="center" cellSpacing=0 cellPadding=5 width="85%" bgcolor="khaki" border="1" bordercolor="white">
   <tr>
     <td>분류:<input type=text name=bunru size=10 value='카다록'>
     <td>사이즈:<input type=text name=size size=6>
     <td>페이지:<input type=text name=page size=5>
     <td>표지:<input type=text name=paper size=10>
     <td>속지:<input type=text name=paper2 size=10>
     <td>수량:<input type=text name=shuliang size=10>
     <td>원가:<input type=text name=yuanjia size=7>
     <td>마진가:<input type=text name=margin size=7>
     <td>디자인가:<input type=text name=designprice size=7>
     <td><input type=submit value='저장'>
   </tr>
 </TABLE>
</FORM>

<TABLE align="center" cellSpacing=0 cellPadding=5 width="98%" bgcolor="khaki" border="1" bordercolor="white">
     <tr align="center" height=30><center>
	     <td width="3%"><b><a href=price.php?sort=no>no</a></b>
	     <td width="8%" align="center"><b>분류</b>
	     <td width="6%"><b>사이즈</b>
	     <td width="6%"><b>페이지</b>
	     <td width="6%"><b>표지</b>
	     <td width="6%"><b>속지</b>
       <td width="6%" align="center"><b><a href="price.php?sort=shuliang&Search_Text=<?=$Search_Text?>">수량</a></b>
	     <td width="6%"><b>원가</b>
	     <td width="6%"><b>마진가</b>
	     <td width="6%"><b>디자인가</b>
	     <td width="6%"><b>코팅</b>
	     <td width="5%"><b>수정</b>
	     <td width=""><b>메모</b>
	     <td width="5%"><b>삭제</b>
     </tr>
  </TABLE>

<?php
  $query = "select * from Go_price where bunru = '카다록' " ; 
	if($Search_Text){ 
     $query .= " and bunru like '%$Search_Text%' or paper like '%$Search_Text%'";
     		$href = "&Search_Text=$Search_Text"; 
  } 
 if($sort) {
  $query .= " order by $sort desc";
 } else {
  $query .= " order by no desc";
 }
  $query .= " limit $s, $pagenum"; 
//  echo $query; 
  $result = mysql_query($query, $connect); 
  $cnt = 0;
  while($data = mysql_fetch_array($result)){
?>

   <TABLE align="center" width="98%" bgcolor="" border="0" bordercolor="#eee" cellpadding=0 cellspacing=0>
<FORM name="price_edit" action="price_edit_post.php?no=<?= $data['no']?>&Search_Text=<?=$Search_Text?>&start=<?=$start?>" method="post">
      <tr height=24 onMouseOver=this.style.backgroundColor='#dcebff' onMouseOut=this.style.backgroundColor='#ffffff'>
	     <td width="3%" align=center><a href="price_post.php?bunru=<?= $data['bunru']?>&size=<?= $data['size']?>&page=16&paper=<?= $data['paper']?>&paper2=<?= $data['paper2']?>&margin=<?= $data['margin']?>&designprice=240000&shuliang=<?= $data['shuliang']?>&coting=<?= $data['coting']?>&start=<?=$start?>"><?=$total - $cnt - (($start-1)*$pagenum)?></a></td>
  	   <td width="8%" align="center"><input type=text name=bunru size=8 value='<?= $data['bunru']?>' style="background-color:transparent;border-width:1px;"></td>
  	   <td width="6%" align="center"><input type=text name=size size=8 value='<?= $data['size']?>' style="background-color:transparent;border-width:1px;"></td>
  	   <td width="6%" align="center"><input type=text name=page size=8 value='<?= $data['page']?>' style="background-color:transparent;border-width:1px;"></td>
	     <td width="6%" align="center"><input type=text name=paper size=8 value='<?= $data['paper']?>' style="background-color:transparent;border-width:1px;"></td>
	     <td width="6%" align="center"><input type=text name=paper2 size=8 value='<?= $data['paper2']?>' style="background-color:transparent;border-width:1px;"></td>
       <td width="5%" align="center"><input type=text name=shuliang size=8 value='<?= $data['shuliang']?>' style="background-color:transparent;border-width:1px;"></td>
	     <td width="6%" align="center"><input type=text name=yuanjia size=8 value='<?= $data['yuanjia']?>' style="background-color:transparent;border-width:1px;"></td>
	     <td width="6%" align="center"><input type=text name=margin size=8 value='<?= $data['margin']?>' style="background-color:transparent;border-width:1px;"></td>
	     <td width="6%" align="center"><input type=text name=designprice size=8 value='<?= $data['designprice']?>' style="background-color:transparent;border-width:1px;"></td>
	     <td width="6%" align="center"><input type=text name=coting size=8 value='<?= $data['coting']?>' style="background-color:transparent;border-width:1px;"></td>
	      <td width="5%" align="center"><input type=submit value='수정'></td>
	     <td width="" align="center"><input type=text name=memo size=38 value="<?= $data['memo']?>"></td>
	      <td width="5%" align="center"><a href=del_price.php?no=<?= $data['no']?>&Search_Text=<?=$Search_Text?> onclick="return confirm('정말 삭제할까요?');">삭제</a></td>
     </tr>
</FORM>
   </table>

<?php  $cnt++ ; }   ?>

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
  검색 <input type="text" name="Search_Text"> 
  <input type="submit" value=' 검색 ' > 
</form> 


</body>
</html>

<?php
    mysql_close($connect);  
?>
</html>