<?php include_once "header.php"; ?>

<?php
  $leftwidth=150; // 좌측여백
  $tablewidth=270; // 테이블 전체넓이
  $width=80; // 테이블 좌측 넓이
?>

   <Td align=center valign=top>

<!--- 내용시작 ------->


<!----- 중간 상단 배너 ------->        
        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="650" border="0">
          <tr><td height=3></td></tr>
          <tr>
            <td background='img/sub_tit_bg.gif' width=600 height=35>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>공지사항</b></td>
          </tr>
          <tr><td height=10></td></tr>
        </TABLE>
<!-----// 중간 상단 배너 ---->


<form name=gongji action=gongji_post.php method=post>
<TABLE border=0 bordercolor=black cellspacing="5" cellpadding="0" width="650" border="0">
  <tr>
    <td width=20>&nbsp;</td>
    <td><li>분 류</td>
    <td>
       <input type=radio name=cata value='gongji' checked>공지사항
       <input type=radio name=cata value='relay'>추천릴레이
       <input type=radio name=cata value='lotto'>로또쿠폰
    </td>
  </tr>
  <tr>
    <td width=20>&nbsp;</td>
    <td><li>제 목</td>
    <td><input type=text name=subject size=35></td>
  </tr>
  <tr>
    <td width=20>&nbsp;</td>
    <td><li>내 용</td>
    <td><textarea name=memo style="height: 250px; width: 500px;"></textarea></td>
  </tr>
  <tr>
    <td colspan=3 align=center><input type=submit value='저장하기'></td>
  </tr>
</table>
</form>


<!---// 내용시작끝 ------->

           </Td>
         </tr>
       </table>    
    </TD>

<?php  include_once "footer.php";  ?>