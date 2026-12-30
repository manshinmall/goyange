<?php if($cata == "diary"){
echo"<script>
window.location.href='diary_write.php?cata=diary';
</script>";  
}?>

<?php include_once "header.php"; ?>

           <Td align=center valign=top>

<!--- 내용시작 ------->

<!----- 중간 상단 배너 ------->        
        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="650" border="0">
          <tr><td height=2></td></tr>
          <tr>
            <td background='img/sub_tit_bg.gif' width=650 height=35>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>판촉물입력</b></td>
          </tr>
        </TABLE>
<!-----// 중간 상단 배너 ---->

<FORM name=zipgi action='gift_write_post.php' method="post" enctype="multipart/form-data">

<TABLE border=0 bordercolor=GRAY align="center" width="95%" bgcolor="#f9f9f9">
<TR height=35>
  <TD WIDTH=100 bgcolor=#f2f2f2><li>제품명</TD>
  <TD><INPUT TYPE=TEXT NAME=pum SIZE=25></TD>
</TR>
<TR height=35>
  <TD WIDTH=100 bgcolor=#f2f2f2><li>분류</TD>
  <TD>
     <select name=cata>
       <option value='invitation'>청첩장</option>
       <option value='tissue_gak'>각티슈</option>
       <option value='diary'>다이어리</option>
       <option value='tissue'>물티슈</option>
       <option value='ja'>홍보용자/줄자</option>
       <option value='postit'>포스트잇</option>
       <option value='calendar'>달력</option>
       <option value='buchae'>부채</option>
       <option value='lighter'>라이타</option>
       <option value='ballpen'>볼펜</option>
       <option value='opener'>자석오프너</option>
       <option value='banner'>배너</option>
     </select>
  </TD>
</TR>
<TR height=35>
  <TD WIDTH=100 bgcolor=#f2f2f2><li>사이즈</TD>
  <TD><INPUT TYPE=TEXT NAME=size SIZE=25></TD>
</TR>
<TR height=35>
  <TD WIDTH=100 bgcolor=#f2f2f2><li>단가</TD>
  <TD><INPUT TYPE=TEXT NAME=danjia SIZE=15></TD>
</TR>
<TR height=35>
  <TD WIDTH=100 bgcolor=#f2f2f2><li>제조사</TD>
  <TD><INPUT TYPE=TEXT NAME=make SIZE=50></TD>
</TR>
<TR height=35>
  <TD WIDTH=100 bgcolor=#f2f2f2><li>상품설명</TD>
  <TD><textarea name=memo rows=10 cols=70></textarea></TD>
</TR>
<TR height=35>
  <TD WIDTH=100 bgcolor=#f2f2f2><li>메모2 (postit)</TD>
  <TD><textarea name=memo2 rows=5 cols=70></textarea></TD>
</TR>
<TR height=35>
  <TD WIDTH=100 bgcolor=#f2f2f2><li>메모3 (postit)</TD>
  <TD><textarea name=memo3 rows=5 cols=70></textarea></TD>
</TR>
<TR height=35>
  <td width=100 bgcolor=#f2f2f2><li>첨부파일</td>
  <td colspan=''>
      <input type="file" name="upfile" size="25"></td>
</TR>
<TR height=35>
  <td width=100 bgcolor=#f2f2f2><li>그림링크</td>
  <td colspan=''>
      <input type="text" name="link" size="50"></td>
</TR>
<tr height=35>
  <td colspan=4 align=center><br><input type=submit value='등록하기'>
  </td>
</tr>
</TABLE>
</FORM>

<!---// 내용시작끝 ------->

           </Td>
         </tr>
       </table>    
    </TD>
<?php
    mysql_close($connect);  
    include_once "footer.php";
?> 