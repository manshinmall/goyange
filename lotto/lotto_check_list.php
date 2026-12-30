<?php
   include "lotto_header.php";
   include "lib/func.php";
   $connect = dbconn();
?>

 <title>고양이로또쿠폰</title>
 <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
 <link rel='stylesheet' type='text/css' href='css.css'>

<table border=0 bordercolor=lightgrey cellpadding=0 cellspacing=0 align=center background="img/lotto_011.png" width="550" height="43">
  <tr><td align=center height=35></td></tr>
</table>

<table border=0 width=500 bordercolor=lightgrey cellpadding=0 cellspacing=0 align=center>
  <tr height=30>
    <td align=center>
<?php
   $q6 = "select distinct(code) from Go_lotto where email = '$email' and cata = '0' "; 
   $r6 = mysql_query($q6, $connect); 
   while($d6 = mysql_fetch_array($r6)){
?>
      ▶ <a href="<?=$PHP_SELF?>?code=<?= $d6['code']?>&email=<?=$email?>"><b><?= $d6['code']?></b></a> &nbsp;&nbsp;
<?php
   }
?>
    </td>
  </tr>
</table>

<br><br>


<table border=1 width=500 bordercolor=lightgrey cellpadding=0 cellspacing=0 align=center bgcolor=#f9f9f9>
  <tr height=30>
     <td width=100 align=center>광고주</td>
     <td align=center width=60>쿠폰코드</td>
     <td align=center width=40>회차</td>
     <td align=center>로또번호</td>
     <td width=60 align=center>추첨결과</td>
     <td width=80 align=center>응모일</td>
  </tr>
</table>

<?php
  $q3 = "select * from Go_lotto where code = '$code' and email = '$email' and cata = '0' order by no desc ";
  $r3 = mysql_query($q3, $connect); 
  while($d3 = mysql_fetch_array($r3)){

  $num = explode("/", $d3['lottoed']);
  $cnt1 = substr_count($d3['lottoed'],"/");
  $cnt = $cnt1 + 1;
  for($i=0; $i<$cnt; $i++) {

   $q1 = "select * from Go_lotto_num where no = '$num[$i]' order by no desc "; 
   $r1 = mysql_query($q1, $connect); 
   $d1 = mysql_fetch_array($r1);
?>

<table border=0 width=500 bordercolor=lightgrey cellpadding=0 cellspacing=0 align=center>
  <tr height=30>
     <td width=100 align=center><?=$d1['gongsi']?></td>
     <td align=center width=60><?=$d1['code']?></td>
     <td align=center width=40><?=$d1['cishu']?></td>
     <td align=center>
       <?php if($d1['dangchum'] == "1") { ?>
           <a href='#' title='당첨되어 재등록된 것입니다.'><b><?=$d1['lotto_num']?></b></a>
       <?php } else { ?>
           <?=$d1['lotto_num']?>
       <?php } ?>
     </td>
     <td width=60 align=center>
        <?php if($d1['result'] =="0"){ echo "추첨전";}
           else if($d1['result'] =="-1"){ echo "꽝";}
           else { echo "{$d1['result']}등" ;}
        ?>
     </td>
     <td width=80 align=center><?=substr($d1['regdate'],0,10)?></td>
  </tr>
</table>

<?php } } ?>

<?php
   mysql_close($connect);  
   include "lotto_footer1.php";
?>