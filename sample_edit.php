<?php include_once "header.php"; ?>


    <Td align=center valign=top>
      <!----- 중간내용  ------>

<?php
  $query = "select * from Go_sample where no=$no " ; 
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);
?>

        <TABLE border=0 bordercolor="black" cellspacing="0" cellpadding="0" width="100%" border="0">
          <TR><TD> 
<!----            <img src="image/banner_sample.gif"></td>  <==== 상단이미지 부분 --->
          </TR>
        </TABLE>
<BR>
<FORM name=sample action='sample_edit_post.php' method="post" enctype="multipart/form-data">
&nbsp;&nbsp;&nbsp;&nbsp;※ 샘플수정
<TABLE border=0 bordercolor=GRAY align="center" width="95%" bgcolor="#f9f9f9">
<TR height=35>
  <TD WIDTH=100 bgcolor=#f2f2f2><li>제품명</TD>
  <TD><INPUT TYPE=TEXT NAME=pum SIZE=15 value='<?=$data['pum']?>'></TD>
</TR>
<TR height=35>
  <TD WIDTH=100 bgcolor=#f2f2f2><li>분류</TD>
  <TD><INPUT TYPE=TEXT NAME=cata SIZE=15 value='<?=$data['cata']?>'></TD>
</TR>
<TR height=35>
  <TD WIDTH=100 bgcolor=#f2f2f2><li>현수막사이즈</TD>
  <TD><INPUT TYPE=TEXT NAME=size1 SIZE=6 value='<?=$data['size1']?>'> x <INPUT TYPE=TEXT NAME=size2 SIZE=6 value='<?=$data['size2']?>'></TD>
</TR>
<TR height=35>
  <TD WIDTH=100 bgcolor=#f2f2f2><li>제목</TD>
  <TD><INPUT TYPE=TEXT NAME=subject SIZE=15 value='<?=$data['subject']?>'></TD>
</TR>
<TR height=35>
  <TD WIDTH=100 bgcolor=#f2f2f2><li>상품설명</TD>
  <TD><textarea name=memo rows=13 cols=62><?=$data['memo']?></textarea></TD>
</TR>
<TR height=35>
  <td width=100 bgcolor=#f2f2f2><li>첨부파일</td>
  <td colspan=''>
      <input type="file" name="upfile" size="25" value='<?= $data['upfile']?>'><br>
      bimchi.woweb.net/goprint/upfile/<?=$data['upfile']?>
  </td>
</TR>
<TR height=35>
  <td width=100 bgcolor=#f2f2f2><li>그림링크</td>
  <td colspan=''>
      <input type="text" name="link" size="50" value='<?= $data['link']?>'></td>
</TR>
<tr height=35>
  <td colspan=4 align=center><br><input type=submit value='수정하기'>
  </td>
</tr>
<tr>
 <td><input type=hidden name=no value='<?=$data['no']?>'></td>
</tr>
</TABLE>
</FORM>

      <!-----// 중간내용  ------>
           </Td>
         </tr>
       </table>    
    </TD>

</td>

<?php
    mysql_close($connect);  
    include_once "footer.php";
?> 