<?php
   include "lotto_header.php";
   include "lib/func.php";
   $connect = dbconn();
?>

<?php if ($_SESSION['member_id'] == "bimchi") { ?>

<?php
 if(!$start) $start = 1; 

  // 전체 페이지 구하기 
  $query = "select count(*) from Go_lotto_num where 1 ";
  if($Search_Text){
     $query .= " and code like '%$Search_Text%' or cishu like '%$Search_Text%' or result like '%$Search_Text%' ";

  }
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);
  $total = $data[0];

//  echo "<li> 총 회원수 : $total 명 "; 

   // 한화면에 표시될 페이지수 
  $pagenum = 10; 

  // 총페이지수 
  $pages = ceil($total / $pagenum); 

  // 시작변수 
  $s = $pagenum * ($start-1); 

?>


 <title>고양이로또쿠폰</title>
 <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
 <link rel='stylesheet' type='text/css' href='css.css'>
</head>



<form name=lotto action="lotto_num_input_post.php" method=post>
<table border=0 width=500 cellpadding=0 cellspacing=0 align=center>
  <tr>
     <td>구분</td>
     <td>
        <input type=radio name=dangchum value="0" checked>신규
        <input type=radio name=dangchum value="1">당첨분
     </td>
  </tr>
  <tr>
     <td>차수</td>
     <td><input type=text name=cishu size=10 class="input_login"></td>
  </tr>
  <tr>
     <td>코드번호</td>
     <td><input type=text name=code size=20 class="input_login"></td>
  </tr>
  <tr>
     <td>로또번호</td>
     <td><input type=text name=lotto_num size=35 class="input_login"></td>
  </tr>
  <tr>
     <td>추첨일</td>
     <td><input type=text name=chuchumil size=35 class="input_login"></td>
  </tr>
  <tr>
     <td>광고주</td>
     <td><input type=text name=gongsi size=20 class="input_login"></td>
  </tr>
  <tr>
     <td>이메일</td>
     <td><input type=text name=email size=35 class="input_login"></td>
  </tr>
  <tr>
     <td>hp뒷4자리</td>
     <td><input type=text name=hp3 size=5 class="input_login" maxlength=4>&nbsp;&nbsp;<input type=submit value='확인'></td>
  </tr>

</table>
</form>


<br>
<p align=center><b>총 : <?=$total?>건</b></p>
<?php
  $q3 = "select * from Go_lotto_num where 1 " ; 
	if($Search_Text){ 
     $q3 .= " and code like '%$Search_Text%' or cishu like '%$Search_Text%' or result like '%$Search_Text%' ";
     $href = "&Search_Text=$Search_Text"; 
  } 
  $q3 .= " order by no desc";  // 여기에 넣는게 맞음
  $q3 .= " limit $s, $pagenum"; 
//  echo $query; 
  $r3 = mysql_query($q3, $connect); 
  while($d3 = mysql_fetch_array($r3)){
?>

<table border=1 width=500 cellpadding=0 cellspacing=0 align=center bgcolor=#f2f2f2 bordercolor=white>
  <tr>
     <td width=25 align=center><a href="lotto_jiesuan.php?no=<?= $d3['no']?>&cishu=<?= $d3['cishu']?>" onclick="return confirm('정산할까요?');"><?= $d3['no']?></a></td>
     <td align=center width=40><?=$d3['cishu']?></td>
     <td align=center>
       <?php if($d3['dangchum'] == "1") { ?>
          <font color=red><?=$d3['lotto_num']?></font>
       <?php } else { ?>
          <?=$d3['lotto_num']?>       
       <?php } ?>
     </td>
     <td width=75 align=center><?=$d3['gongsi']?></td>
     <td width=65 align=center><?=$d3['code']?></td>
     <td width=60 align=center>
        <a href=lotto_result_step.php?step=-1&no=<?=$d3['no']?><?=$href?>> ◀</a>
           &nbsp;<?=$d3['result']?>&nbsp;
      	<a href=lotto_result_step.php?step=1&no=<?=$d3['no']?><?=$href?>> ▶</a>
     </td>
     <td width=80 align=center><a href=lotto_num_delete.php?no=<?= $d3['no']?> onclick="return confirm('정말 삭제할까요?');"><?= $d3['regdate']?></a></td>
  </tr>
</table>
<?php } ?>

<br>
<table border=0 width=500 cellpadding=0 cellspacing=0 align=center>
  <tr>
     <td align=center>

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

   </td>
  </tr>
</table>

<form name=kim action="lotto_jiesuan2.php" method="post">
  <table border=0 width=500 cellpadding=0 cellspacing=0 align=center>
    <tr>
      <td align=center>lottoed가 none인 것들에 <input type=text name=kim>
                       <input type=submit value=' 입력하기 '> (주의:/로 구분)
  </table>
</form>

<!------------ 당첨번호 입력 --------------->
<form name=kim action="lotto_resultnum.php" method="post">
  <table border=0 width=500 cellpadding=0 cellspacing=0 align=center>
    <tr>
      <td align=center>추첨번호: <input type=text name=cishu size=5>회차 <input type=text name=num>
                       <input type=submit value=' 입력하기 ' onclick="return confirm('당첨번호가 정확한가요?');">
  </table>
</form>
<!------------// 당첨번호 입력 --------------->
※ 신규등록 : 1)<a href="lotto_input.php" target='_blank'>업체등록</a> 2)구매한 로또 신규로 등록<br>
※ 당첨된것 : 1)추첨번호입력 2)당첨분으로 바꾼 로또입력 3)none을 지우고 새로 입력한 로또 no 입력

<?php
   mysql_close($connect);
   include "lotto_footer1.php";
  }
?>