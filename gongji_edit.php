<?php include_once "header.php"; ?>

<?php
  $leftwidth=150; // 좌측여백
  $tablewidth=270; // 테이블 전체넓이
  $width=80; // 테이블 좌측 넓이
?>

   <Td align=center valign=top>

<!--- 내용시작 ------->



<!----- 중간 상단 배너 ------->        
        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="100%" border="0">
          <tr><td height=3></td></tr>
          <tr>
            <td background='img/sub_tit_bg.gif' width=600 height=35>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>공지사항 수정</b></td>
          </tr>
          <tr><td height=10></td></tr>
        </TABLE>
<!-----// 중간 상단 배너 ---->


<?php
  $query = "select * from Go_gongji where no = '$no' " ; 
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);
?> 


<form name='gongji' action='gongji_edit_post.php' method=post>
<TABLE border=0 bordercolor=black cellspacing="5" cellpadding="0" width="650" border="0">
  <tr>
    <td width=20>&nbsp;</td>
    <td><li>분 류</td>
    <td><b><?=$data['cata']?></b><input type=hidden name=cata value='<?=$data['cata']?>'>
       <input type=radio name=cata value='gongji'>공지사항
       <input type=radio name=cata value='relay'>추천릴레이
    </td>
  </tr>
  <tr>
    <td width=10>&nbsp;</td>
    <td><li>제 목</td>
    <td><input type=text name='subject' size=35 value='<?=$data['subject']?>'></td>
  </tr>
  <tr>
    <td width=10>&nbsp;</td>
    <td><li>내 용</td>
    <td><textarea name=memo style="height: 250px; width: 500px;"><?= $data['memo']?></textarea></td>
  </tr>
  <tr>
    <td colspan=3 align=center><input type=submit value='수정하기'></td>
  </tr>
  <tr>
    <td colspan=3><input type=hidden name='no' value='<?=$data['no']?>'></td>
  </tr>
</table>
</form>


<!---// 내용시작끝 ------->

           </Td>
         </tr>
       </table>    
    </TD>

<?php
    mysql_close($connect);
    include_once "footer.php"; 
?> 