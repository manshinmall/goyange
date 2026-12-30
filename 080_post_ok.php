<?php include "header_point.php"; ?>

<script language="javascript">
<!--
function member_chk(){
	var f=document.memberIns;

	if(f.name.value==""){
		alert('이름을 입력하세요');
		f.name.focus();
		return false;
	}

	if(f.jumin1.value==""){
		alert('주민번호를 입력하세요');
		f.jumin1.focus();
		return false;
	}
	
	if(f.jumin2.value==""){
		alert('주민번호를 입력하세요');
		f.jumin2.focus();
		return false;
	}

	if(f.hp1.value==""){
		alert('핸드폰번호를 입력하세요');
		f.hp1.focus();
		return false;
	}

	if(f.hp2.value==""){
		alert('핸드폰번호를 입력하세요');
		f.hp2.focus();
		return false;
	}

	if(f.hp3.value==""){
		alert('핸드폰번호를 입력하세요');
		f.hp3.focus();
		return false;
	}

	if(f.email.value==""){
		alert('이메일을 입력하세요');
		f.email.focus();
		return false;
	}

	if(f.telecom.value==""){
		alert('통신사를 선택하세요');
		f.telecom.focus();
		return false;
	}

	if(f.maker.value==""){
		alert('제조사를 선택하세요');
		f.maker.focus();
		return false;
	}

	f.submit();
}

-->
</script>

<?php
  $leftwidth=150; // 좌측여백
  $tablewidth=270; // 테이블 전체넓이
  $width=80; // 테이블 좌측 넓이
?>


   <Td align=center valign=top>

<!--- 내용시작 ------->


              <table border=0 valign=top cellpadding=0 cellspacing=0 width=632>
                 <tr>
                     <td background="img/sms_b_box01.gif" width=632 height=11 valign=top align=center>
                 </tr>
                 <tr>
                     <TD background="img/sms_b_box02.gif" width=632 valign=top align=center>

  <table border=0 bordercolor=red width="600" align="center" cellspacing=0 cellpadding=0> 
    <tr><td height=10></td></tr>
    <tr><td align=right><img src="img/contents_img01.gif" align=absmiddle> <a href="main.htm">HOME</a> > <a href="point_ad.php">포인트무료충전</a> > 핸드폰요금절감&nbsp;&nbsp;</td></tr>
    <tr><td height=10></td></tr>
  </table>

  <table border=0 bordercolor=red width="590" align="center" cellspacing=0 cellpadding=0 height="627" background="img/proa_080_batang.gif"> 
    <tr><td height=10></td></tr>
  </table>




<div id="Layer" style="position:absolute;top:550px;left:460px;width:400px;height:300px;z-index:1;overflow:auto;">
<p align=center><b> ※ 신청접수가 완료되었습니다.<br><br>개통처리 후 안내전화드리도록 하겠습니다.<br><br>감사합니다.</b></p>
</div>


                     </TD>
                 </tr>
                 <tr>
                     <td background="img/sms_b_box03.gif" width=632 height=12 valign=top align=center>
                 </tr>
              </table>

<br>



<!---// 내용시작끝 ------->

           </Td>
         </tr>
       </table>    
    </TD>

<?php
    include_once "footer.php"; 
?> 