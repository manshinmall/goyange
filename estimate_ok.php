<?php include_once "header.php"; ?>

<?php
  $leftwidth=150; // 좌측여백
  $tablewidth=270; // 테이블 전체넓이
  $width=80; // 테이블 좌측 넓이
?>

   <Td align=center valign=top>

<!--- 내용시작 ------->


  <table border=0 bordercolor=red width="660" align="center" cellspacing=0 cellpadding=0> 
<!----
    <tr>
       <td align=center><img src="img/proa_join_up_banner.gif" width="654" height="220"></td>
    </tr>
    <tr><td height=10></td></tr>
//---->
    <tr><td align=right><img src="img/contents_img01.gif" align=absmiddle> <a href="main.htm">HOME</a> > 고객센터&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>
    <tr><td height=10></td></tr>
  </table>




<br>

			<table width="661" border="0" cellspacing="0" cellpadding="0">
        <tr>
          <td><table width="661" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td width="334">&nbsp;&nbsp;&nbsp;&nbsp;<img src="img/tt_top10_1.gif"></td>
              </tr>
              <tr><td align="center"><img src="img/sub_bar_line.gif"></td></tr>
            </table>
          </td>
        </tr>
        <tr>
          <td align="center"><img src="img/cscenter_banner.gif"></td>
        </tr>
      </table>


<br><br>

<TABLE border=1 bordercolor=lightgrey cellpadding=4 cellspacing=0 align="center" width="500" background="img/title_bg1.gif" bgcolor=white>
   <tr height=35>
      <td align=center bgcolor=steelblue><b><font color=white>※ 문의하시면 입력하신 이메일(또는 핸드폰문자)로 견적을 보내드립니다.</font></b>
   <tr height=35>
      <td align=center><br>견적문의가 성공적으로 전달되었습니다.<br><br>최대한 빠른 시간안에 답변드리겠습니다.<br><br>감사합니다.<br><br>
  </TABLE>
<TABLE border=0 bordercolor=lightgrey align="center" width="500" bgcolor="">
 <tr height=100>
<?php if($cata == 'kim') { ?>
     <td align=center colspan="2"><form><INPUT TYPE="button" VALUE="메인화면" style="width:110px;height:35px;" onClick="window.location='main.htm'"></form>
<?php } else { ?>
     <td align=right><form><INPUT TYPE="button" VALUE="메인화면" style="width:110px;height:35px;" onClick="window.location='main.htm'"></form>
     <td align=left><form><INPUT TYPE="button" VALUE="이전페이지" style="width:110px;height:35px;" onClick="window.location='<?=$cata?>.php?cata=<?=$cata?>'"></form>
<?php } ?>
</TABLE>


<br>



<!---// 내용시작끝 ------->

           </Td>
         </tr>
       </table>    
    </TD>

<?php
    mysql_close($connect);
    include_once "footer.php";
?> 