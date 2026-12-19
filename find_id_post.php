<? include_once "header.php"; ?>


     <Td align=center valign=top>

<!--- 내용시작 ------->


<!----- 중간 상단 배너 ------->        
        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="650" border="0">
          <tr><td height=2></td></tr>
          <tr>
            <td background='img/sub_tit_bg.gif' width=650 height=35>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>개인정보조회 - 아이디찾기</b></td>
          </tr>
          <tr><td height=10></td></tr>
        </TABLE>
<!-----// 중간 상단 배너 ---->


<br>

              <table border=0 valign=top cellpadding=0 cellspacing=0 width=632>
                 <tr>
                     <td background="img/sms_b_box01.gif" width=632 height=11 valign=top align=center>
                 </tr>
                 <tr>
                     <TD background="img/sms_b_box02.gif" width=632 valign=top align=center>

<br>


<?
 	$query = "select * from Go_member where email='$email' and pw1='$pw1' and quiz='$quiz' limit 1";
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);

	if(!$data[0]) {
?>
 <br><br><center><font size='2'>입력하신 정보에 해당하는 회원이 없거나, 입력이 옳바르지 않습니다.
 <br><br>다시 한번 확인하여 주시기 바랍니다.</font>
 <br><br><form><INPUT TYPE="button" VALUE="뒤로가기" style="width:110px;height:30px;border:2px solid powderblue;background-color:#ffffff;" onClick="window.location='javascript:history.go(-1)'"></form>
 <br>

<? 	} else {  ?>
     <center>
     <br>
     <table width='250' height='35' bgcolor='#ffffff'>
       <tr>
         <td align='center'><font size='2'><b><?=$data['name']?></b> 님께서 문의하신 아이디입니다.</font></td>
       </tr>
     </table>
     
     <br>
     
     <table>
       <tr>
         <td><font size='2'><li> 아 이 디 : 
         <td> <font color='#666'><b><?=$data['member_id']?></b></font>
       <tr>
         <td><li> 비밀번호 : 
         <td><font color='#666'><?=$data['pw1']?></font></font>
     </table>
     <br><br>
<p><form><INPUT TYPE="button" VALUE="메인으로" style="width:110px;height:30px;border:2px solid powderblue;background-color:#ffffff;" onClick="window.location.replace('main.htm')"></form></p>
<?  }  ?>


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

<?
    mysql_close($connect);  
    include_once "footer.php";
?> 