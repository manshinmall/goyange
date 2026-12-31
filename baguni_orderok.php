<?php include "header.php"; ?>

           <Td align=center valign=top>
      <!----- 중간내용  ------>       

<p align=center><a href="http://www.dallant.co.cc" target="_blank" onfocus='this.blur()'><img src="img/ad_dallantmall.gif" border=0></a></p>

<!----- 중간 상단 배너 ------->        
        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="650" border="0">
          <tr><td height=2></td></tr>
          <tr>
            <td background='img/sub_tit_bg.gif' width=650 height=35>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>주문완료 - 주문내역보기</b></td>
          </tr>
          <tr><td height=15></td></tr>
          <tr><td align=right><img src="img/contents_img01.gif" align=absmiddle> <a href="main.htm">HOME</a> > 주문내역보기</td></tr>
        </TABLE>
<!-----// 중간 상단 배너 ---->

<br>


              <table border=0 valign=top cellpadding=0 cellspacing=0 width=632>
                 <tr>
                     <td background="img/sms_b_box01.gif" width=632 height=11 valign=top align=center>
                 </tr>
                 <tr>
                     <TD background="img/sms_b_box02.gif" width=632 valign=top align=center>

<br><br>


              <table border=0 valign=top cellpadding=0 cellspacing=0 width=550 align=center>
                 <tr>
<?php if($_SESSION['chu1000'] == "printmong"){ ?>
                     <td align=center><img src="img/mmbgn-ok_printmong.gif"></td>
<?php } else if($_SESSION['chu1000'] == "hunminprint"){ ?>
                     <td align=center><img src="img/mmbgn-ok_hunminprint.gif"></td>
<?php }else{?>
                     <td align=center><img src="img/mmbgn-ok.gif"></td>
<?php }?>
                 </tr>
              </table>

<br><br><br>

<?php
	$query = "select * from Go_order_list where order_id='$order_id'";
	$result = mysql_query($query, $connect);
	while($data = mysql_fetch_array($result)) {
?>

        <TABLE width="530" border="0" align=center radius="3" rborder="lightgrey" rbgcolor="white">
          <TR><TD height=10></TD></TR>
          <TR><TD align=center><img src="img/mmbt-jmssnr.gif"></TD></TR>
          <TR><TD height=20></TD></TR>
          <TR><Td align=center>
        </TABLE>
<TABLE border=0 bordercolor=lightgrey align="center" width="90%" bgcolor="">
     <tr>
        <td width=100><li>품명</td>
        <td><?=$data['kind_code']?> / <?=$data['paper_code']?> / <?=$data['color_code']?> </td>
     </tr>
   <tr>  <td colspan=9 height=1 bgcolor=lightgrey></td>   </tr>
     <tr>
        <td width=100><li>수량</td>
        <td><?=number_format((float)$data['qty_code'])?>매 / <?=$data['product_num']?>명분</td>
     </tr>
   <tr>  <td colspan=9 height=1 bgcolor=lightgrey></td>   </tr>
     <tr>
        <td width=100><li>가격</td>
        <td><font color=steelblue><b><?=number_format((float)$data['price'])?> 원</b></font></td>
     </tr>
   <tr>  <td colspan=9 height=1 bgcolor=lightgrey></td>   </tr>
     <tr>
        <td width=100><li>첨부파일</td>
        <td><?php if($data['upfile'] == null) { ?>
                없음
            <?php } else { ?> 
              <?=$data['upfile']?>
            <?php } ?>
        </td>
     </tr>
</TABLE>
<hr width="90%">
<?php } ?>

<br>

<?php
	$query = "select * from Go_order_list where order_id='$order_id'";
	$result = mysql_query($query, $connect);
	$data = mysql_fetch_array($result);
?>


<TABLE border=0 bordercolor=blue align="center" width="90%" background="img/title_bg1.gif">
          <TR><TD align=center><img src="img/mmbt-bsjb.gif"></TD></TR>
          <TR><TD height=20></TD></TR>
</TABLE>
<TABLE border=0 bordercolor=lightgrey align="center" width="90%" bgcolor="">
<?php if($_SESSION['chu1000'] == "printmong"){ ?>
     <tr><td align="center"><b>개인정보보호법에 의거하여 번거로우더라도 개인정보에 속하는<br><br>배송주소, 시안받으실 이메일주소 등은<br><br>추후 저희 대표이메일(printmong@daum.net) 또는<br><br>핸드폰문자(010-4147-5796)로 보내주시면 감사하겠습니다.</b><br></td></tr>
<?php } else if($_SESSION['chu1000'] == "hunminprint"){ ?>
     <tr><td align="center"><b>개인정보보호법에 의거하여 번거로우더라도 개인정보에 속하는<br><br>배송주소, 시안받으실 이메일주소 등은<br><br>추후 저희 대표이메일(ahn4462@naver.com) 또는<br><br>핸드폰문자(010-9782-2378)로 보내주시면 감사하겠습니다.</b><br></td></tr>
<?php }else{?>
     <tr><td align="center"><b>개인정보보호법에 의거하여 번거로우더라도 개인정보에 속하는<br><br>배송주소, 시안받으실 이메일주소 등은<br><br>추후 저희 대표이메일(01075881808@daum.net) 또는<br><br>핸드폰문자(010-7588-1808)로 보내주시면 감사하겠습니다.</b><br></td></tr>
<?php }?>
<!----보안서버때문에 삭제
     <tr>
        <td width=100><li>회사명(성명)</td>
        <td><?=$data['name']?></td>
     </tr>
   <tr>  <td colspan=9 height=1 bgcolor=lightgrey></td>   </tr>
     <tr>
        <td width=100><li>전화번호</td>
        <td><?=$data['tel']?></td>
     </tr>
   <tr>  <td colspan=9 height=1 bgcolor=lightgrey></td>   </tr>
     <tr>
        <td width=100><li>핸드폰</td>
        <td><?=$data['hp']?></td>
     </tr>
   <tr>  <td colspan=9 height=1 bgcolor=lightgrey></td>   </tr>
     <tr>
        <td width=100><li>이메일</td>
        <td><?=$data['email']?> <font color=steelblue><b>(입력하신 이메일로 시안을 보내드립니다.)</b></font></td>
     </tr>
   <tr>  <td colspan=9 height=1 bgcolor=lightgrey></td>   </tr>
   
     <tr>
        <td width=100><li>배송주소</td>
        <td><?=$data['addr']?> <?=$data['addr2']?></td>
     </tr>
   <tr>  <td colspan=9 height=1 bgcolor=lightgrey></td>   </tr>
     <tr>
        <td width=100><li>메모</td>
        <td><?=$data['memo']?></td>
     </tr>
   <tr>  <td colspan=9 height=1 bgcolor=lightgrey></td></tr>
---->
</TABLE>

<TABLE border=0 bordercolor=lightgrey align="center" width="600" bgcolor="">
   <tr><td height=15></td></tr>
   <tr height=50>
     <td align=center><form><INPUT TYPE="button" VALUE="메인화면" style="width:110px;height:35px;" onClick="window.location='main.htm'"></form>
</TABLE>

<br>
<b>|결제방법|</b>&nbsp;&nbsp;&nbsp;
1) 계좌이체 : 국민은행 625-21-0410-098 예금주:김정호<br><br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
2) 카드결제 : www.inip2p.com 이메일카드결제시스템&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

<br><br>
                     </TD>
                 </tr>
                 <tr>
                     <td background="img/sms_b_box03.gif" width=632 height=12 valign=top align=center>
                 </tr>
              </table>


      <!-----// 중간내용  ------>
           </Td>
         </tr>
       </table>    
    </TD>

<?php include_once "footer.php";?>
