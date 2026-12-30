<?php include_once "header.php"; ?>


    <Td align=center valign=top>
      <!----- 중간내용  ------>

<?php
  $query = "select * from Go_gift where no=$no " ; 
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);
?>

        <TABLE border=0 bordercolor="black" cellspacing="0" cellpadding="0" width="100%" border="0">
          <TR><TD> 
<!----            <img src="image/banner_sample.gif"></td>  <==== 상단이미지 부분 --->
          </TR>
        </TABLE>
<BR>

<!----- 중간 상단 배너 ------->        
        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="650" border="0">
          <tr><td height=2></td></tr>
          <tr>
            <td background='img/sub_tit_bg.gif' width=650 height=35>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>수정하기</b></td>
          </tr>
        </TABLE>
<!-----// 중간 상단 배너 ---->

<FORM name=gift action='gift_edit_post.php' method="post" enctype="multipart/form-data">
 <input type=hidden name='bf_upfile' value='<?=$data['upfile']?>'>
 <input type=hidden name='cata' value='<?=$cata?>'>
<TABLE border=0 bordercolor=GRAY align="center" width="95%" bgcolor="#f9f9f9">
<TR height=35>
  <TD WIDTH=100 bgcolor=#f2f2f2><li>제품명</TD>
  <TD><INPUT TYPE=TEXT NAME=pum SIZE=25 value='<?=$data['pum']?>'></TD>
</TR>
<TR height=35>
  <TD WIDTH=100 bgcolor=#f2f2f2><li>분류</TD>
  <TD>
     <select name=cata>
       <option value='tissue_gak' <?php if($data['cata'] =="tissue_gak") echo "selected"?>>각티슈</option>
       <option value='diary' <?php if($data['cata'] =="diary") echo "selected"?>>다이어리</option>
       <option value='tissue' <?php if($data['cata'] =="tissue") echo "selected"?>>물티슈</option>
       <option value='lighter' <?php if($data['cata'] =="lighter") echo "selected"?>>라이타</option>
       <option value='ballpen' <?php if($data['cata'] =="ballpen") echo "selected"?>>볼펜</option>
       <option value='opener' <?php if($data['cata'] =="opener") echo "selected"?>>자석오프너</option>
       <option value='banner' <?php if($data['cata'] =="banner") echo "selected"?>>배너</option>
       <option value='buchae' <?php if($data['cata'] =="buchae") echo "selected"?>>부채</option>
       <option value='calendar' <?php if($data['cata'] =="calendar") echo "selected"?>>달력</option>
       <option value='postit' <?php if($data['cata'] =="postit") echo "selected"?>>포스트잇</option>
       <option value='ja' <?php if($data['cata'] =="ja") echo "selected"?>>홍보용자/줄자</option>
     </select>  
  <?=$data['cata']?></TD>
</TR>
<TR height=35>
  <TD WIDTH=100 bgcolor=#f2f2f2><li>사이즈</TD>
  <TD><INPUT TYPE=TEXT NAME=size SIZE=25 value='<?=$data['size']?>'></TD>
</TR>
<TR height=35>
  <TD WIDTH=100 bgcolor=#f2f2f2><li>단가</TD>
  <TD><INPUT TYPE=TEXT NAME=danjia SIZE=15 value='<?=$data['danjia']?>'></TD>
</TR>
<TR height=35>
  <TD WIDTH=100 bgcolor=#f2f2f2><li>제조사</TD>
  <TD><INPUT TYPE=TEXT NAME=make SIZE=55 value='<?=$data['make']?>'></TD>
</TR>
<TR height=35>
  <TD WIDTH=100 bgcolor=#f2f2f2><li>상품설명</TD>
  <TD>
    <textarea name=memo rows=13 cols=62><?=$data['memo']?></textarea>
    <textarea name=memo2 rows=13 cols=62><?=$data['memo2']?></textarea>
    <textarea name=memo3 rows=13 cols=62><?=$data['memo3']?></textarea>
  </TD>
</TR>
<TR height=35>
  <td width=100 bgcolor=#f2f2f2><li>첨부파일</td>
  <td colspan=''>
      <input type="file" name="upfile" size="25" value='<?= $data['upfile']?>'><br>
      삭제<input type='checkbox' name=delok value='ok'> bimchi.woweb.net/goprint/upfile_gift/<?=$data['upfile']?>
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