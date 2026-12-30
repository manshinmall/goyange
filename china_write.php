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
            <td background='img/sub_tit_bg.gif' width=600 height=35>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>중국어자료</b></td>
          </tr>
          <tr><td height=10></td></tr>
        </TABLE>
<!-----// 중간 상단 배너 ---->

<?php
  $query = "select * from Go_china where no = '$no' " ; 
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);
?>

<form name=china action='http://www.proa.kr/gochina/china_write_post.php'>
  <input type=hidden name='top' value='<?=$top?>'>
  <input type=hidden name='level' value='<?=$level?>'>

<TABLE border=0 bordercolor=black cellspacing="5" cellpadding="0" width="650" border="0">
  <tr>
    <td width=50>&nbsp;</td>
    <td><li>글쓴이</td>
    <td><input type=text name=name size=15></td>
  </tr>
  <tr>
    <td width=50>&nbsp;</td>
    <td><li>제 목</td>
    <td><input type=text name=subject size=35></td>
  </tr>
  <tr>
    <td width=50>&nbsp;</td>
    <td><li>분 류</td>
    <td><input type=text name=cata size=15></td>
  </tr>
  <tr>
    <td width=50>&nbsp;</td>
    <td><li>내 용</td>
    <td><textarea name=memo cols=65 rows=12></textarea></td>
  </tr>
  <tr>
    <td colspan=3 align=center><input type=submit value='저장하기'></td>
  </tr>
</TABLE>
</form>


<!---// 내용시작끝 ------->

           </Td>
         </tr>
       </table>    
    </TD>

<?php  include_once "footer.php";  ?>