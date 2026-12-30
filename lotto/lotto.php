<?php
   include "lotto_header.php";
   include "lib/func.php";
   $connect = dbconn();
?>

 <title>고양이로또쿠폰</title>
 <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
 <link rel='stylesheet' type='text/css' href='css.css'>

<script language="JavaScript1.2">
function kim(){
	if(document.lotto.code.value==""){
	  alert("쿠폰번호를 입력해주세요.");
	  document.lotto.code.focus();
    return false;
	}
  return;
}
</script>

<script language="JavaScript1.2">
function kim2(){
	if(document.lotto2.code.value==""){
	  alert("응모가능시간이 아닙니다.");
	  document.lotto2.code.focus();
    return false;
	}
  return;
}
</script>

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



<?php
// 특정시간에만 응모가능
$chk1=array("Sat");
$chk2=array("Sun");
$time = date("Hi");  //시간을 가져옴..
$day = date("D");    //요일을 가져옴

$rst = ($time >= '1900');
$rst1 = in_array($day, $chk1); // 토요일
$rst3 = in_array($day, $chk2); // 일요일

if(($rst && $rst1) || $rst3){
?>

<form name=lotto2 action="lotto_post.php" method=post onsubmit="return kim2();">
<table border=0 cellpadding=0 cellspacing=0 align=center background="img/lotto_001.png" width=400 height=130>
  <tr><td height=20></td></tr>
  <tr><td colspan=5 align=right><a href="memo_howuse.php" rel="facebox">[필독]이용약관안내</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>
  <tr>
     <td width=70></td>
     <td width=80>쿠폰코드입력</td>
     <td><input type=text name=code size=18 style="height:20px" class="input_white" readonly>
         <input type=submit value='확인'>
     </td>
  </tr>
  <tr><td align=center colspan=3><font color=red>※ 월요일~토요일 오후8시까지만 응모가능합니다.</font></td></tr>
  <tr><td height=10></td></tr>
</table>
</form>

<?php } else { ?>

<form name=lotto action="lotto_post.php" method=post onsubmit="return kim();">
<table border=0 cellpadding=0 cellspacing=0 align=center background="img/lotto_001.png" width=400 height=130>
  <tr><td height=10></td></tr>
  <tr><td colspan=5 align=right><a href="memo_howuse.php" rel="facebox">[필독]이용약관안내</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>
  <tr>
     <td width=70></td>
     <td width=80>쿠폰코드입력</td>
     <td><input type=text name=code size=18 style="height:20px" class="input_white">
         <input type=submit value='확인'>
     </td>
  </tr>
  <tr><td height=10></td></tr>
</table>
</form>

<?php } ?>






 <!------ 공지사항 ------------>
       <TABLe border=0 width=340 cellpadding=0 cellspacing=0 align=center>
         <tr>
            <td valign=top>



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

  $query = "select * from Go_gongji where cata = 'lotto'" ; 
  $r = mysql_query($query, $connect); 
  $d = mysql_fetch_array($r);

   // 한화면에 표시될 페이지수 
  $pagenum = 5; 

  // 총페이지수 
  $pages = ceil($total / $pagenum);

  // 시작변수 
  $s = $pagenum * ($start-1); 

?>

 <table border=0 width=340 cellpadding=0 cellspacing=0 align=center>
   <tr>
     <td><img src="img/lotto_012.gif"></td>
     <td align=right><a href="gongji_list.php"><img src="img/more.gif" border=0></a>&nbsp;&nbsp;&nbsp;&nbsp;</td>
   </tr>
   <tr><td height=10></td></tr>
 </table>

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
//  $cnt = 0;
  while($data = mysql_fetch_array($result)){
?> 

<div align="center">
  <table border=0 bordercolor=red width="300" cellspacing="0" cellpadding="0" align="center"> 
    <tr height=25 onMouseOver=this.style.backgroundColor='#FAFDFE' onMouseOut=this.style.backgroundColor=''>
	      <td width="5%" align=center><img src="img/bullet.gif"></td>
        <td width="%">&nbsp;&nbsp;&nbsp;<a href="gongji_view.php?no=<?= $data['no']?>" rel="facebox"><?= $data['subject']?></a>
           <?php if($data['comment']){ ?><font size=2>[<?=$data['comment']?>]</a><?php } ?>
        </td>
	      <td width="20%" align=center><?=substr($data['regdate'],2,8)?></td>
   </tr>
   <tr height="1">
     <td colspan="4" height="1" background="/img/dot.gif"></td>
   </tr>

   </table>

<?php $cnt++ ; }   ?>
   <table>
     <tr align="center">
          <td width=300 height=5 bgcolor=""></td>
     </tr>
   </table>

            </td>
         </tr>
       </TABLe>

<?php if ($_SESSION['member_id'] == "bimchi") { ?>
  <p align=center><a href="lotto_num_input.php">신규로또입력</a></p>
<?php } ?>

 <!------// 공지사항 ----------> 




<?php include "lotto_footer.php"; ?>
