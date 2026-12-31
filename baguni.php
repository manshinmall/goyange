<?php include "header.php"; ?>
<?php
  $leftwidth=50; // 좌측여백
  $tablewidth=300; // 테이블 전체넓이
  $width=100; // 테이블 좌측 넓이
?>


<script type="text/javascript">
  function kim() {
	if (document.memberForm.name.value == ""){ 
	  alert ("주문자 성함 또는 상호명을 입력하세요.") ;
	  document.memberForm.name.focus () ;
	  return false;
  }
	else if (document.memberForm.hp.value == ""){ 
	  alert ("핸드폰번호를 입력하세요.") ;
	  document.memberForm.hp.focus () ;
	  return false;
  }
	else if (document.memberForm.email.value == ""){ 
	  alert ("시안받을 이메일을 입력하세요.") ;
	  document.memberForm.email.focus () ;
	  return false;
  }
  else if (document.memberForm.email.value.length <= 6 || document.memberForm.email.value.indexOf ('@',0) == -1 || document.memberForm.email.value.indexOf ('.',0) == -1) {
  alert ("이메일형식이 올바르지 않습니다.");
  document.memberForm.email.focus();
  return false;
  }
  }
</script>

<?php
  $query = "select * from Go_order_temp where session_id='$session_id' " ; 
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);
  if($data[0] == 0) { $blank = true; }
?>



           <Td align=center valign=top>

<!----- 중간 상단 배너 ------->        
        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="650" border="0">
          <tr>
            <td><img src="img/mmb-baguni.gif"></td>
          </tr>
          <tr><td height=15></td></tr>
          <tr><td align=right><img src="img/contents_img01.gif" align=absmiddle> <a href="main.htm">HOME</a> > 장바구니보기&nbsp;&nbsp;&nbsp;</td></tr>
        </TABLE>
<!-----// 중간 상단 배너 ---->

<!--- 내용시작 ------->

<br>

              <table border=0 valign=top cellpadding=0 cellspacing=0 width=632>
                 <tr>
                     <td background="img/sms_b_box01.gif" width=632 height=11 valign=top align=center>
                 </tr>
                 <tr>
                     <TD background="img/sms_b_box02.gif" width=632 valign=top align=center>

<br>


<?php if($kind_code == '팜플렛') { ?>

<FORM name=memberForm action='baguni_post.php' method='post' onsubmit="return kim();">
<input type=hidden name=chu1000 value="<?= $_SESSION['chu1000']?>">
<p align=center><img src="img/proa_order_plsconfirm.gif"></p>
        <TABLE width="605" border="0" align=center cellpadding=0 cellspacing=0>
		<tr> 
				<td width="605" colspan=8 height="6" background="img/pattern_green.gif"><img src="img/space.gif" width="1" height="6"></td> 
		</tr> 
          <TR height=20 class="boardtop_green">
            <TD width="" align=center class="boardtop_green"><b>제품명</b></TD>
            <TD width="30%" align=center class="boardtop_green"><b>재질</b></TD>
            <TD width="10%" align=center class="boardtop_green"><b>수량</b></TD>
            <TD width="8%" align=center class="boardtop_green"><b>코팅</b></TD>
            <TD width="13%" align=center class="boardtop_green"><b>디자인</b></TD>
            <TD width="10%" align=center class="boardtop_green"><b>합계금액</b></TD>
            <TD width="13%" align=center class="boardtop_green">&nbsp;</TD>
          </TR>
        </TABLE><script>roundTable("ta1");</script>

<?php
  if($blank == "ok") {
     echo "<br><font color=gray>장바구니가 비어있습니다.</font><br><br>" ;
   } else {

  $query = "select * from Go_order_temp where session_id='$session_id' " ; 
  $result = mysql_query($query, $connect); 
  while($data = mysql_fetch_array($result)){

  $rate = $data['pointrate'] / 100 ;
  $point = $data['total'] * $rate ;
?>
        <TABLE border=0 bordercolor=lightgrey cellspacing="0" cellpadding="0" width="605" align=center>
           <tr><td height=5></td></tr>
           <TR height=30>
            <TD width="" align=center><?= $data['kind_code']?> <?= $data['size_code']?></TD>
            <TD width="30%" align=center><?= $data['paper_code']?></TD>
            <TD width="10%" align=center><?=number_format((float)$data['qty_code'])?> 권</TD>
            <TD width="8%" align=center><?= $data['color_code']?></TD>
            <TD width="13%" align=center><?= $data['design']?></TD>
            <TD width="10%" align=center><?=number_format((float)$data['price'])?> 원</TD>
            <TD width="13%" align=center valign=middle><a href="baguni_delete.php?no=<?= $data['no']?>&session_id=<?=$session_id?>"><img src="img/delete1.gif" border=0></a></TD>
          </TR>
        </TABLE>
<input type=hidden name=option1 value='<?=$data['option1']?>'>
<input type=hidden name=suboption value='<?=$data['suboption']?>'>
<?php } // while ?>
<?php } ?>





<?php } else if($kind_code == 'ballpen' || $kind_code == 'opener' || $kind_code == 'lighter' || $kind_code == 'banner') { ?>

<FORM name=memberForm action='baguni_post.php' method='post' onsubmit="return kim();">
<input type=hidden name=chu1000 value="<?= $_SESSION['chu1000']?>">
<p align=center><img src="img/proa_order_plsconfirm.gif"></p>
        <TABLE width="605" border="0" align=center cellpadding=0 cellspacing=0>
		<tr> 
				<td width="605" colspan=8 height="6" background="img/pattern_green.gif"><img src="img/space.gif" width="1" height="6"></td> 
		</tr> 
          <TR height=20>
            <TD width="" align=center class="boardtop_green"><b>제품명</b></TD>
            <TD width="25%" align=center class="boardtop_green"><b>상품명</b></TD>
            <TD width="20%" align=center class="boardtop_green"><b>수량</b></TD>
            <TD width="20%" align=center class="boardtop_green"><b>합계금액</b></TD>
            <TD width="13%" align=center class="boardtop_green">&nbsp;</TD>
          </TR>
        </TABLE><script>roundTable("ta1");</script>

<?php
  if($blank == "ok") {
     echo "<br><font color=gray>장바구니가 비어있습니다.</font><br><br>" ;
   } else {

  $query = "select * from Go_order_temp where session_id='$session_id' " ; 
  $result = mysql_query($query, $connect); 
  while($data = mysql_fetch_array($result)){

  $rate = $data['pointrate'] / 100 ;
  $point = $data['total'] * $rate ;
?>
        <TABLE border=0 bordercolor=lightgrey cellspacing="0" cellpadding="0" width="605" align=center>
           <tr><td height=5></td></tr>
           <TR height=30>
            <TD width="" align=center>
   <?php
     if($data['kind_code'] == "lighter") {echo "라이타";}
     if($data['kind_code'] == "ballpen") {echo "볼펜";}
     if($data['kind_code'] == "opener") {echo "오프너";}
     if($data['kind_code'] == "banner") {echo "배너";}
   ?>
            </TD>
            <TD width="25%" align=center><?= $data['paper_code']?></TD>
            <TD width="20%" align=center><?=number_format((float)$data['qty_code'])?> 개</TD>
            <TD width="20%" align=center><?=number_format((float)$data['price'])?> 원</TD>
            <TD width="13%" align=center valign=middle><a href="baguni_delete.php?no=<?= $data['no']?>&session_id=<?=$session_id?>"><img src="img/delete1.gif" border=0></a></TD>
          </TR>
        </TABLE>
<input type=hidden name=option1 value='<?=$data['option1']?>'>
<input type=hidden name=suboption value='<?=$data['suboption']?>'>
<?php } // while ?>
<?php } // 주문이 있을 경우?>


<?php } else { // 팜플렛,판촉물이 아닐때 ?>

<FORM name=memberForm action='baguni_post.php' method='post' onsubmit="return kim();">
<input type=hidden name=chu1000 value="<?= $_SESSION['chu1000']?>">
<p align=center><img src="img/proa_order_plsconfirm.gif"></p>
        <TABLE width="605" border="0" align=center cellpadding=0 cellspacing=0>
		<tr> 
				<td width="605" colspan=8 height="6" background="img/pattern_green.gif"><img src="img/space.gif" width="1" height="6"></td> 
		</tr> 
          <TR height=20>
            <TD width="" align=center class="boardtop_green"><b>제품명</b></TD>
            <TD width="10%" align=center class="boardtop_green"><b>재질</b></TD>
 <?php if ($kind_code == "현수막") {?>
            <TD width="10%" align=center class="boardtop_green"><b>마감처리</b></TD>
<?php } else { ?>
            <TD width="10%" align=center class="boardtop_green"><b>인쇄면</b></TD>
<?php } ?>
            <TD width="10%" align=center class="boardtop_green"><b>수량</b></TD>
            <TD width="10%" align=center class="boardtop_green"><b>건수</b></TD>
            <TD width="12%" align=center class="boardtop_green"><b>디자인</b></TD>
            <TD width="10%" align=center class="boardtop_green"><b>합계금액</b></TD>
            <TD width="13%" align=center class="boardtop_green">&nbsp;</TD>
          </TR>
        </TABLE><script>roundTable("ta1");</script>

<?php
  if($blank == "ok") {
     echo "<br><font color=gray>장바구니가 비어있습니다.</font><br><br>" ;
   } else {

  $query = "select * from Go_order_temp where session_id='$session_id' " ; 
  $result = mysql_query($query, $connect); 
  while($data = mysql_fetch_array($result)){

  $rate = $data['pointrate'] / 100 ;
  $point = $data['total'] * $rate ;
?>
        <TABLE border=0 bordercolor=lightgrey cellspacing="0" cellpadding="0" width="605" align=center>
           <tr><td height=5></td></tr>
           <TR height=30>
            <TD width="" align=center><?= $data['kind_code']?> <?= $data['size_code']?></TD>
            <TD width="10%" align=center><?= $data['paper_code']?></TD>
            <TD width="10%" align=center><?= $data['color_code']?></TD>
            <TD width="10%" align=center><?=number_format((float)$data['qty_code'])?>ea</TD>
            <TD width="10%" align=center><?= $data['product_num']?></TD>
            <TD width="12%" align=center><?= $data['design']?></TD>
            <TD width="10%" align=center><?=number_format((float)$data['price'])?> 원</TD>
            <TD width="13%" align=center valign=middle><a href="baguni_delete.php?no=<?= $data['no']?>&session_id=<?=$session_id?>"><img src="img/delete1.gif" border=0></a></TD>
          </TR>
        </TABLE>
<input type=hidden name=option1 value='<?=$data['option1']?>'>
<input type=hidden name=suboption value='<?=$data['suboption']?>'>
<?php } // while ?>

<?php } // 주문이 있을 경우?>
<?php } ?>









<?php
      $q = "select SUM(price) as hap from Go_order_temp where session_id='$session_id' ";
      $r = mysql_query($q, $connect); 
      $hap = mysql_fetch_array($r) ;
?>
        <TABLE border=0 bordercolor=white cellspacing="2" cellpadding="2" width="605" align=center bgcolor=fgfgfg>
           <TR height=25>
            <TD width="80%" align=right><b>총합계금액 : <input type=hidden name=hap value='<?=$hap[0]?>'><b><?=number_format($hap[0])?> 원</b></TD>
          </TR>
           <TR height=5>
            <TD width="80%" align=right><font color="gray">※ 부가세별도금액임 (세금계산서 및 현금영수증 발행 시 부가세(10%) 입금바랍니다.)</font></TD>
          </TR>
        </TABLE>
        <TABLE border=0 bordercolor=white cellspacing="2" cellpadding="2" width="605" align=center bgcolor="lightgrey">
           <TR height=25>
             <td align="center">
               <b>주문자 성함(또는 상호명):</b> &nbsp;<input class="input_login" type=text name=name size='20' value='<?= $data['name']?>' style="height:25px;">&nbsp;&nbsp;&nbsp;
               <b>연락처:</b> &nbsp;<input class="input_login" type=text name='memo2' size='20' style="height:25px;">
             </td>
          </TR>
          <TR height=25>
             <td align="center">
              <table bgcolor="white"><tr><td align="center">
               <b>※ 최종주문하기 클릭하신 후 반드시 <font color="red">이메일로 연락처, 배송주소 및 자료를 보내주시거나<br>핸드폰문자 남겨주세요.</font>
               </td></tr>
              </table>
               </b>
             </td>
          </TR>
          <TR height=25>
             <td align="center">
              <table bgcolor="white"><tr><td>
                              <b><font color="darkblue">
<?php if($_SESSION['chu1000'] == "printmong"){ ?>
&nbsp;&nbsp;※ 이메일주소: printmong@hanmail.net&nbsp;&nbsp;&nbsp;핸드폰문자: 010-4147-5796
<?php } else if($_SESSION['chu1000'] == "hunminprint"){ ?>
&nbsp;&nbsp;※ 이메일주소: ahn4462@naver.com&nbsp;&nbsp;&nbsp;핸드폰문자: 010-9782-2378 / 010-9979-6624
<?php }else{?>
&nbsp;&nbsp;※ 이메일주소: 01075881808@hanmail.net&nbsp;&nbsp;&nbsp;핸드폰문자: 010-7588-1808&nbsp;&nbsp;
<?php }?>
               </font></b>
               </td></tr>
              </table>
               </b>
             </td>
          </TR>
        </TABLE>
<p align=center><INPUT TYPE="button" VALUE="제품추가주문하기" style="width:140px;height:40px;border:2px solid lightgrey;background-color:#ffffff;" onClick="window.location='main.htm'">
                &nbsp;&nbsp;&nbsp;&nbsp;<input type=submit value='최종주문하기' style="width:110px;height:40px;border:4px solid #7483F8;background-color:#ffffff;">
</p>

<br>

<?php
  $query = "select * from Go_member where member_id='$member_id' " ; 
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);
?>

<!---
        <TABLE width="605" border="0" align=center cellpadding=0 cellspacing=0>
		      <tr> 
				    <td width="605" colspan=8 height="6" background="img/pattern_green.gif"><img src="img/space.gif" width="1" height="6"></td> 
		      </tr> 
          <TR height=20 class="boardtop_green">
            <TD width="" align=center class="boardtop_green"><b>주문/배송정보</b></TD>
          </TR>
        </TABLE>

        <TABLE border=0 bordercolor=white bgcolor='#f7f7f7' align="center" width="580" cellpadding="3" cellspacing="1">
          <tr><td height=5></td></tr>
          <tr>
            <td width=120><li>주문자</td>       <td colspan=1><input class="input_login" type=text name=name size='20' value='<?= $data['name']?>'></td>
            <td width=120><li>전화번호</td>     <td><input class="input_login" type=text name=tel size='20' value='<?= $data['tel']?>' maxlength=13></td>
          </tr>
          <tr>
            <td width=120><li>주문자 핸드폰</td>     <td><input class="input_login" type=text name=hp size='20' value='<?= $data['hp']?>' maxlength=13></td>
            <td width=120><li>이메일</td>            <td><input class="input_login" type=text name=email size='25' value='<?= $data['email']?>'></td>
          </tr>
          <tr>
            <td width=120><li>배송주소</td>
            <td colspan=3 valign=top>
   <input class="input_login" type="text" name="addr" size="50" value='<?= $data['addr']?>'><a href='#' onclick="window.open('findzip.php','주소검색','width=500, height=500, scrollbars=yes')"><input type=button value='주소입력'></a>
   <input class="input_login" type="text" name="addr2" size="40" value='<?= $data['addr2']?>'><br> 
            </td>
          </tr>
          <TR>
             <TD><li>남기실 말씀</TD>
             <TD colspan=3><textarea class="input_login" name=memo2 rows=3 cols=65></textarea></TD>
          </TR>

<?php
  $qq = "select * from Go_order_temp where session_id='$session_id' " ; 
  $rr = mysql_query($qq, $connect); 
  $dd = mysql_fetch_array($rr);
?>
          <TR>
             <TD><li>추천인ID</TD>
             <TD colspan=3><input type=hidden name=chu1000 value="<?= $dd['chu1000']?>" readonly> <font color=gray><?= $dd['chu1000']?></font> </TD>
          </TR>

         <tr><td height=5></td></tr>
      </TABLE>
<input type=hidden name=member_id value=<?=$member_id?>>
<p align=center><input type=submit value='최종주문하기' style="width:110px;height:40px;border:4px solid #7483F8;background-color:#ffffff;"></p>
   </FORM>

---->

<br>
                     </TD>
                 </tr>
                 <tr>
                     <td background="img/sms_b_box03.gif" width=632 height=12 valign=top align=center>
                 </tr>
              </table>

<br>

<!---// 내용시작끝 ------->

           </Td>
         </tr>
       </table>    
    </TD>

<?php include "footer.php";?>
