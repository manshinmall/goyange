<?php include_once "header.php"; ?>


   <Td align=center valign=top>
<!--- 내용시작 ------->


<!----- 중간 상단 배너 ------->        
        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="650" border="0">
          <tr><td height=2></td></tr>
          <tr>
            <td background='img/sub_tit_bg.gif' width=650 height=35>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>댓글삭제</b></td>
          </tr>
        </TABLE>
<!-----// 중간 상단 배너 ---->


<br><br>


 <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="650" border="0">  
 <form action=delete_comment_post.php method=post>
  <input type=hidden name=no value='<?=$no?>'>
  <input type=hidden name=parent value='<?=$parent?>'>
  <tr><td align=center>비밀번호를 입력하세요</td></tr>
  <tr><td align=center>
  <input type=password name=password>
  <input type=submit value='삭제'>
  </td></tr>
 </form>
 </TABLE>



<!---// 내용시작끝 ------->

           </Td>
         </tr>
       </table>    
    </TD>

<?php include_once "footer.php"; ?>