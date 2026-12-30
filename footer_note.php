<script language="JavaScript1.2"> 
var favoriteurl="http://www.goyang-e.com" 
var favoritetitle="고양이인쇄소" 
function addfavorites(){ 
if (document.all) 
window.external.AddFavorite(favoriteurl,favoritetitle)} 
</script> 




<!-- 하단 -->
<table width="940" align="left" cellpadding=0 cellspacing=0 border=0 bgcolor=#ffffff>
  <tr> 
    <td colspan=2>&nbsp; </td>
  </tr>
  <tr> 
    <td colspan=2> 
      <hr size=0 color=#DDDDDD>
    </td>
  </tr>
  <tr> 

 <?php
    if($chu1000 == 'pk6061') {
      $logo = "logo2_pk6061" ;
    } else if($_SESSION['chu1000'] == "printmong"){
      $logo = "logo2_printmong" ;
    } else if($_SESSION['chu1000'] == "hunminprint"){
      $logo = "logo2_hunminprint" ;
    } else {
      $logo = "logo2" ;
    }
 ?>

<?php if($_SESSION['chu1000'] == "printmong"){ 
      $sangho = '프린트몽';
   } else if($_SESSION['chu1000'] == "hunminprint"){
      $sangho = '훈민인쇄';
   }else{
      $sangho = '고양이인쇄';
   }
?>

    <td colspan=2> 
      <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr> 
          <td valign="top" align="center"><img src="img/<?=$logo?>.gif"></td>
          <td width="533"><font color="#666666">본 홈페이지</font><font color="#666666">에 
            게재된 모든 사진및 이미지 저작권은 &quot;<?=$sangho?>&quot;에 있으며 어떠한 경우에도<br>무단도용을 금지합니다. 
            위반 적발시 저작권법 제98조에 의해 민,형사상 책임을 지게됩니다.
            </font></td>
          <td width="92" valign="top">

<?php if($_SESSION['chu1000'] == "printmong"){ ?>
<!--농협 에스크로 이체 인증마크 적용 시작-->
<script>
function onPopCertMar(key){
   window.open('','CERTMARK_POPUP','height=700, width=650, status=yes, toolbar=no, menubar=no, location=no');
   document.CERTMARK_FORM.certMarkURLKey.value = key;
   document.CERTMARK_FORM.action='http://escrow.nonghyup.com/escrow/ebap5414.jsp';
   document.CERTMARK_FORM.target='CERTMARK_POPUP';
   document.CERTMARK_FORM.submit();
}
</script>
<FORM name='CERTMARK_FORM' METHOD='POST'>
    <input type="hidden" name="certMarkURLKey">
</FORM>
<a href="javascript:onPopCertMar('48001cd640f7df5d9e263380ae178802')"><img src='http://escrow.nonghyup.com/imgs/escrow/sub/escrow_mark.gif' width='170' alt='에스크로이체로 결제하기' border='0'/></a>
<!--농협 에스크로 이체 인증마크 적용 종료-->

<?php } else if($_SESSION['chu1000'] == "hunminprint"){ ?>
<img src="http://img1.kbstar.com/img/escrow/escrowcmark.gif" border="0"/> 
<?php }else{?>

<!-- KB에스크로이체 인증마크 적용 시작 --> 
<script> 
function onPopKBAuthMark() 
{ 
window.open('','KB_AUTHMARK','height=604, width=648, status=yes, toolbar=no, menubar=no, location=no'); 
document.KB_AUTHMARK_FORM.action='http://escrow1.kbstar.com/quics'; 
document.KB_AUTHMARK_FORM.target='KB_AUTHMARK'; 
document.KB_AUTHMARK_FORM.submit(); 
} 
</script> 
<FORM name="KB_AUTHMARK_FORM" METHOD="GET"> 
<INPUT TYPE="HIDDEN" NAME="page" VALUE="B009111"/> 
<INPUT TYPE="HIDDEN" NAME="cc" VALUE="b010807:b008491"/> 
<INPUT TYPE="HIDDEN" NAME="mHValue" VALUE="bd5db679f2e49b98c0132e5b3b85c08b201007281226227"/> 
</FORM> 
<a href="javascript:onPopKBAuthMark()"> 
<img src="http://img1.kbstar.com/img/escrow/escrowcmark.gif" border="0"/> 
</a> 
<!-- KB에스크로이체 인증마크 적용 종료 -->
<?php }?>
          
          </td>
        </tr>
      </table>
    </td>
  </tr>
  <tr> 
    <td colspan=2>&nbsp;</td>
  </tr>
  <tr> 
    <td colspan=2> 

<?php
   $connect = dbconn();
   $q1 = "select * from Go_member where member_id = '$chu1000' "; 
   $r1 = mysql_query($q1, $connect); 
   $d1 = mysql_fetch_array($r1);
?>

      <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr> 
          <td align="center" width=200><!---<img src="img/logo3.gif">---></td>
          <td width="625"> <span class=leading>
<?php if($_SESSION['chu1000'] == "printmong"){ ?>
            <b>[대표 전화]</b> 010-4147-5796 <b>[대표이메일]</b> printmong@hanmail.net<br>
            <b>[공장1]</b> 서울특별시 중구 인현동2가 풍전호텔 맞은편 <b>[공장2]</b> 대구광역시 동구 동촌로 175 1층<br>
            <b>[디자인실]</b> <?=$d1['addr']?> <?=$d1['addr2']?> <b>[담당자]</b> <?=$d1['name']?> (hp:<?=$d1['hp']?>)<br>
            <b>[상호]</b> 프린트몽 &nbsp;<b>[사업자 등록번호]</b> 502-28-79609 / 대표 : 김태호</a> &nbsp;<b>[사업장 주소]</b> 대구시 동구 동촌로 175 1층</a><br>
            <b>[통신판매업신고]</b>  제 2013-대구동구-0015호&nbsp;&nbsp;Copyright &copy; 2001~<?php echo date("Y"); ?> 프린트몽 All Rights Reserved.</span></a>
<?php } else if($_SESSION['chu1000'] == "hunminprint"){ ?>
            <b>[대표 전화]</b> 010-9782-2378 / 010-9979-6624 <b>[대표이메일]</b> ahn4462@naver.com<br>
            <b>[공장1]</b> 서울특별시 중구 인현동2가 풍전호텔 맞은편 <b>[공장2]</b> 대구광역시 달서구 송현동 131-7<br>
            <b>[디자인실]</b> <?=$d1['addr']?> <?=$d1['addr2']?> <b>[담당자]</b> <?=$d1['name']?> (hp:<?=$d1['hp']?>)<br>
            <b>[상호]</b> 훈민인쇄 &nbsp;<b>[대표]</b> : 안경미 / 표용주</a> &nbsp;
            Copyright &copy; 2001~<?php echo date("Y"); ?> 훈민인쇄 All Rights Reserved.</span></a>
<?php }else{?>
            <b>[대표 전화]</b> 010-7588-1808 <b>[대표이메일]</b> 01075881808@hanmail.net<br>
            <b>[공장1]</b> 서울특별시 중구 인현동2가 풍전호텔 맞은편 <b>[공장2]</b> 대구광역시 달서구 송현2동 131-7번지<br>
            <b>[디자인실]</b> <?=$d1['addr']?> <?=$d1['addr2']?> <b>[담당자]</b> <?=$d1['name']?> (hp:<?=$d1['hp']?>)<br>
            <b>[상호명]</b> 고양이기획 &nbsp;<b>[사업자 등록번호]</b> 514-22-12517 / 대표 : 김정호</a> &nbsp;<b>[사업장 주소]</b> 대구시 달서구 송현동 131-7</a><br>
            <b>[통신판매업신고]</b> 제2010-달서-0230호&nbsp;&nbsp;Copyright &copy; 2001~<?php echo date("Y"); ?> 고양이기획 All Rights Reserved.</span></a>
<?php }?>
          </td>
        </tr>
      </table>

    </td>
  </tr>
  <tr> 
    <td colspan=2>&nbsp;</td>
  </tr>
</table>


</body>
</html>