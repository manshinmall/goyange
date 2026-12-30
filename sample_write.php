<?php include_once "header.php"; ?>

           <Td align=center valign=top>

<!--- 내용시작 ------->

<!----- 중간 상단 배너 ------->        
        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="650" border="0">
          <tr><td height=2></td></tr>
          <tr>
            <td background='img/sub_tit_bg.gif' width=650 height=35>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>샘플입력</b></td>
          </tr>
        </TABLE>
<!-----// 중간 상단 배너 ---->

<FORM name=zipgi action='sample_write_post.php' method="post" enctype="multipart/form-data">

<TABLE border=0 bordercolor=GRAY align="center" width="95%" bgcolor="#f9f9f9">
<TR height=35>
  <TD WIDTH=100 bgcolor=#f2f2f2><li>제품명</TD>
  <TD><INPUT TYPE=TEXT NAME=pum SIZE=15></TD>
</TR>
<TR height=35>
  <TD WIDTH=100 bgcolor=#f2f2f2><li>분류</TD>
  <TD>
     <select name=cata>
       <option value='magnet'>자석스티커</option>
       <option value='note'>노트</option>
       <option value='jundan'>전단지</option>
       <option value='namecard'>명함</option>
       <option value='sticker'>스티커</option>
       <option value='hyunsoo'>현수막</option>
       <option value='namecard_chinese'>중국어명함</option>
       <option value='ncr' <?php if($cata == "ncr"){?> selected <?php }?>>영수증/NCR</option>
     </select>
  </TD>
</TR>

<TR height=35>
  <TD WIDTH=100 bgcolor=#f2f2f2><li>현수막크기</TD>
  <TD><INPUT TYPE=TEXT NAME=size1 SIZE=6> x <INPUT TYPE=TEXT NAME=size2 SIZE=6></TD>
</TR>
<TR height=35>
  <TD WIDTH=100 bgcolor=#f2f2f2><li>제목</TD>
  <TD><INPUT TYPE=TEXT NAME=subject SIZE=15></TD>
</TR>
<TR height=35>
  <TD WIDTH=100 bgcolor=#f2f2f2><li>상품설명</TD>
  <TD><textarea name=memo rows=7 cols=62></textarea></TD>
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