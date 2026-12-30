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

	if(f.memo.value==""){
		alert('메모글을 입력해주세요.');
		f.memo.focus();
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
    <tr><td align=right><img src="img/contents_img01.gif" align=absmiddle> <a href="main.htm">HOME</a> > <a href="point_ad.php">포인트무료충전</a> > 1636 말로거는 전화&nbsp;&nbsp;</td></tr>
    <tr><td height=10></td></tr>
  </table>

  <table border=0 bordercolor=red width="590" align="center" cellspacing=0 cellpadding=0 height="627" background="img/proa_1636_batang.gif"> 
    <tr><td height=10></td></tr>
  </table>




<div id="Layer" style="position:absolute;top:590px;left:350px;width:450px;height:300px;z-index:1;overflow:auto;">
						<table align="center" border="0" cellpadding="0" cellspacing="0" bordercolor="white" bordercolordark="white" bordercolorlight="white" width="450">
						<form name="memberIns" method="post" action="1636_post.php" enctype="multipart/form-data" onsubmit="return member_chk()">
                 <input type=hidden name=cata value='1636'>
              <tr><td height=10></td></tr>
              <tr>
                <td height=10 bgcolor="#f0febb">&nbsp;◎ 성함(업체명)</td>
                <td height=10>&nbsp;<input type=text name=name size=20></td>
              </tr>
              <tr><td height=5></td></tr>
              <tr>
                <td height=10 bgcolor="#f0febb" width=120>&nbsp;◎ 핸드폰(연락처)</td>
                <td height=10>&nbsp;<input type=text name=hp1 size=4 maxlength=3> - <input type=text name=hp2 size=4 maxlength=4> - <input type=text name=hp3 size=4 maxlength=4></td>
              </tr>
              <tr><td height=5></td></tr>
              <tr>
                <td height=10 bgcolor="#f0febb">&nbsp;◎ 메모</td>
                <td height=10>&nbsp;<textarea name=memo rows="4" cols="45"></textarea></td>
              </tr>

              <tr><td height=10></td></tr>
              <tr>
                 <td align=center colspan=2><input type=submit value="신청문의하기"></td>
              </tr>
             </form>
           </table>
</div>



<br><br>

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