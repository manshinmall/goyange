<?php include_once "header.php"; ?>

<script>
  function kim() {
	if (online_form.name.value == ""){ 
	  alert ("고객명을 입력하세요.") ;
	  online_form.name.focus () ;
	  return false;
  }
	if (online_form.hp.value == ""){ 
	  alert ("핸드폰번호를 입력하세요.") ;
	  online_form.hp.focus () ;
	  return false;
  }
	if (online_form.email.value == ""){ 
	  alert ("이메일을 입력하세요.") ;
	  online_form.email.focus () ;
	  return false;
  }
	if (online_form.memo.value == ""){ 
	  alert ("문의내용을 입력하세요.") ;
	  online_form.memo.focus () ;
	  return false;
  }
 }  
</script>

<?php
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



  <table border=0 bordercolor=red width="660" align="center" bgcolor=#f9f9f9 cellspacing=0 cellpadding=0> 
    <tr>
       <td align=center><img src="img/mmb-homepy-banner.gif"></td>
    </tr>
    <tr><td height=10></td></tr>
    <tr><td align=right><img src="img/contents_img01.gif" align=absmiddle> <a href="main.htm">HOME</a> > 홈페이지제작&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>
    <tr><td height=10></td></tr>
  </table>

              <table border=0 valign=top cellpadding=0 cellspacing=0 width=632>
                 <tr>
                     <td background="img/sms_b_box01.gif" width=632 height=11 valign=top align=center>
                 </tr>
                 <tr>
                     <TD background="img/sms_b_box02.gif" width=632 valign=top align=center>

<br>



<form name=online_form action='homepage_post.php' method=post enctype='multipart/form-data' onsubmit="return kim();">
<table width="632" height="100%" border="0" cellpadding="0" cellspacing="0">
  <tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<img src="img/mmb-homepy-title.gif">
  <tr><td height=10></td></tr>
  <tr>
    <td align="center">

       <table width="568" border="0" cellpadding="0" cellspacing="0">
                                      <tr> 
                                        <td width="94" height="30" align="center"><img src="img/sl02_04_tab_1.gif" width="79" height="19"></td>
                                        <td width="191"><input name="company" type="text" class="input_login" size="22" maxlength=50></td>
                                        <td width="94" align="center"><img src="img/sl02_04_tab_2.gif" width="79" height="19"></td>
                                        <td width="199" ><input name="name" type="text" class="input_login" size="14" maxlength=25></td>
                                      </tr>
                                      <tr> 
                                        <td height="1" colspan="4" bgcolor="#D9D9D9"></td>
                                      </tr>
                                      <tr> 
                                        <td width="94" height="30" align="center"><img src="img/sl02_04_tab_3.gif" width="79" height="19"></td>
                                        <td width="191"><input name="tel" type="text" class="input_login" size="22" maxlength=20></td>
                                        <td width="94" align="center"><img src="img/sl02_04_tab_4.gif" width="79" height="19"></td>
                                        <td width="199"><input name="hp" type="text" class="input_login" size="14" maxlength=25></td>
                                      </tr>
                                      <tr> 
                                        <td height="1" colspan="4" bgcolor="#D9D9D9"></td>
                                      </tr>
                                      <tr> 
                                        <td width="94" height="30" align="center"><img src="img/sl02_04_tab_5.gif" width="79" height="19"></td>
                                        <td colspan=3><input name="email" type="text" class="input_login" size="35" maxlength=50></td>
                                      </tr>
                                      <tr> 
                                        <td height="1" colspan="4" bgcolor="#D9D9D9"></td>
                                      </tr>
                                      <tr> 
                                        <td width="94" height="30" align="center"><img src="img/sl02_04_tab_6.gif" width="79" height="19"></td>
                                        <td colspan=3><input name="homepy" type="text" class="input_login" size="35" maxlength=50></td>
                                      </tr>
                                      <tr> 
                                        <td height="1" colspan="4" bgcolor="#D9D9D9"></td>
                                      </tr>
                                      <tr> 
                                        <td width="94" height="30" align="center"><img src="img/sl02_04_tab_7.gif" width="79" height="19"></td>
                                        <td colspan=3><input name="homepyref1" type="text" class="input_login" size="32" maxlength=50>&nbsp;
                                                      <input name="homepyref2" type="text" class="input_login" size="32" maxlength=50> 
                                        </td>
                                      </tr>
                                      <tr> 
                                        <td height="91" colspan="4"><textarea name="memo" style="width:100%; height:150" class="input_login"> ※ 생각하시는 예상금액도 적어주시면 최대한 참고하겠습니다.</textarea></td>
                                      </tr>
                                      <tr> 
                                        <td width="94" height="30" align="center"><img src="img/sl02_04_tab_8.gif" width="79" height="19"></td>
                                        <td colspan=3><input name="upfile" type="file" class="input_login" size="40"></td>
                                      </tr>
                                    </table>
       </td>
     </tr>
     <tr> 
       <td height="55" align="center" valign="bottom">
          <input type="image" src="img/sl02_04_5.gif" width="108" height="25" style='cursor:hand' border=0>
       </td>
     </tr>
   </table>
</form>







<br>
                     </TD>
                 </tr>
                 <tr>
                     <td background="img/sms_b_box03.gif" width=632 height=12 valign=top align=center>
                 </tr>
              </table>


<!---// 내용시작끝 ------->

           </Td>
         </tr>
       </table>    
    </TD>

<?php
    mysql_close($connect);
    include_once "footer.php";
?> 