<? include_once "header.php"; ?>

<script>
  function kim() {
	if (frm.name.value == ""){ 
	  alert ("이름을 입력하세요.") ;
	  frm.name.focus () ;
	  return false;
  }
	if (frm.hp.value == ""){ 
	  alert ("핸드폰번호를 입력하세요.") ;
	  frm.hp.focus () ;
	  return false;
  }
	if (frm.email.value == ""){ 
	  alert ("이메일을 입력하세요.") ;
	  frm.email.focus () ;
	  return false;
  }
	if (frm.memo.value == ""){ 
	  alert ("문의내용을 입력하세요.") ;
	  frm.memo.focus () ;
	  return false;
  }
 }  
</script>

<?
  $leftwidth=150; // 좌측여백
  $tablewidth=270; // 테이블 전체넓이
  $width=80; // 테이블 좌측 넓이
?>


   <Td align=center valign=top>

<!--- 내용시작 ------->


<!----- 중간 상단 배너     
        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="650" border="0">
          <tr><td height=2></td></tr>
          <tr>
            <td background='img/sub_tit_bg.gif' width=650 height=35>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>견적문의</b></td>
          </tr>
          <tr><td height=15></td></tr>
          <tr><td align=right><img src="img/contents_img01.gif" align=absmiddle> <a href="main.htm">HOME</a> > 견적문의</td></tr>
        </TABLE>
// 중간 상단 배너 ---->

  <table border=0 bordercolor=red width="660" align="center" cellspacing=0 cellpadding=0> 
    <tr>
       <td align=center><img src="img/mmb-estimate.gif"></td>
    </tr>
    <tr><td height=10></td></tr>
    <tr><td align=right><img src="img/contents_img01.gif" align=absmiddle> <a href="main.htm">HOME</a> > 견적문의&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>
    <tr><td height=10></td></tr>
  </table>

              <table border=0 valign=top cellpadding=0 cellspacing=0 width=632>
                 <tr>
                     <td background="img/sms_b_box01.gif" width=632 height=11 valign=top align=center>
                 </tr>
                 <tr>
                     <TD background="img/sms_b_box02.gif" width=632 valign=top align=center>

<br>

<TABLE border=0 cellpadding=0 cellspacing=0 align="center" width="500" style="margin:0 0 0 0" >
   	  <td width="620" colspan=8 height="6"><font color="#666666">
<? if($_SESSION['chu1000'] == "printmong"){ ?>
   	     <b>※ 견적문의 주시면 실시간으로 답변드리겠습니다.</b><br><br><br>
   	     <b>- 핸드폰문자 견적문의 : 010-4147-5796</b><br><br>
   	     <b>- 이메일 견적문의 : printmong@daum.net</b><br><br>
<?} else if($_SESSION['chu1000'] == "hunminprint"){ ?>
   	     <b>※ 견적문의 주시면 실시간으로 답변드리겠습니다.</b><br><br><br>
   	     <b>- 핸드폰문자 견적문의 : 010-9782-2378(안경미) / 010-9979-6624(표용주)</b><br><br>
   	     <b>- 이메일 견적문의 : ahn4462@naver.com</b><br><br>
<?}else{?>
   	     <b>※ 견적문의 주시면 실시간으로 답변드리겠습니다.</b><br><br><br>
   	     <b>- 핸드폰문자 견적문의 : 010-7588-1808</b><br><br>
   	     <b>- 이메일 견적문의 : 01075881808@daum.net</b><br><br>
   	     <b>- 카카오톡 견적문의 : 010-7588-1808 또는 아이디 bimchi로 친구추가</b><br>
<?}?>
   	     </font>
   	  </td> 
</TABLE>


<!-----
<div class="m-panel-box"><h3>간편 견적 문의</h3><FORM class="m-est" name=frm action='estimate_post.php?cata=kim' method='post' onsubmit="return kim();">

<p style="margin-left:40px;" align=left><img src="img/estimate-text.gif"></p>
<TABLE border=0 cellpadding=0 cellspacing=0 align="center" width="500" style="margin:0 0 0 0" >
   	  <td width="620" colspan=8 height="6" background="img/pattern_blue.gif"><img src="img/space.gif" width="1" height="6"></td> 
	 </tr> 
 	 <tr class="boardtop_blue"> 
		  <td colspan=2 class="boardtop_blue">※ 견적문의하시면 입력하신 이메일이나 핸드폰문자로 견적을 보내드립니다.</td> 
	 </tr> 
   <tr><td height=5></td></tr>
   <tr height=35>
      <td width=130 class='bluebold'><li>성함 (또는 업체명)
      <td><input class="input_login" type=text name=name size=30 style="height:25px; border:1px solid #c8c8c8;">
   <tr height=35>
      <td width=130 class='bluebold'><li>핸드폰
      <td><input class="input_login" type=text name=hp size=30 style="height:25px; border:1px solid #c8c8c8;">
   <tr height=35>
      <td width=130 class='bluebold'><li>이메일
      <td><input class="input_login" type=text name=email size=30 style="height:25px; border:1px solid #c8c8c8;">
   <tr height=35>
      <td width=130 class='bluebold'><li>문의내용
      <td><textarea class="input_login" name=memo cols=53 rows=8 style="border:1px solid #c8c8c8;"></textarea>
  </TABLE>
<br><center><input type="submit" value='견적문의하기' onclick="return validate();" style="width:110px;height:30px;border:2px solid powderblue;background-color:#ffffff;"></center>
<p align=center><img src="img/estimate23-4.gif"></p>
</FORM></div>
---->
<br>
                     </TD>
                 </tr>
                 <tr>
                     <td background="img/sms_b_box03.gif" width=632 height=12 valign=top align=center>
                 </tr>
              </table>

<br>
<? include "ad_banner.php";?>

<!---// 내용시작끝 ------->

           </Td>
         </tr>
       </table>    
    </TD>


<?
   $connect = dbconn();

  if($_SESSION['member_id']) {
   $qq = "select * from Go_member where member_id = '{$_SESSION['member_id']}' "; 
   $rr = mysql_query($qq, $connect);
   $dd = mysql_fetch_array($rr);
    $User = $dd['name'] ;
   } else {
    $User = 비회원 ;
   }
?>
<!---
<script type="text/javascript">
tocplusTop=95;
tocplusLeft=725;
tocplusMinimizedImage='http://tocplus007.com/img/minimized_ko.gif';
tocplusWidth=160;
tocplusHeight=160;
tocplusUserName='<?=$User?>';
tocplusFrameColor='green';
tocplusFloatingWindow=true;
</script>
<script type="text/javascript" src="http://tocplus007.com/chatLoader.do?userId=bimchi"></script>
--->

<?
    mysql_close($connect);
    include_once "footer.php";
?> 