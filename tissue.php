<?php include_once "header.php"; ?>




   <Td align=center valign=top>
      <!----- 중간내용  ------>

<?php
	$query = "select * from Go_member ";
	$result = mysql_query($query, $connect);
	$data = mysql_fetch_array($result);

?>

<!----- 중간 상단 배너
        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="100%" border="0">
          <TR>
           <TD> 
            <img src="img/cscenter_banner.gif"></td> <==== 상단이미지 부분 
          </TR>
          <TR><TD height=10></TD></TR>
        </TABLE>
// 중간 상단 배너 -------->





<!---------  이미지크기만큼 새창열기 자스 --------->
<script language="javascript">
<!--
function view(what) { 
var imgwin = window.open("",'WIN','scrollbars=no,status=no,toolbar=no,resizable=yes,location=no,menu=no,width=10,height=10'); 
imgwin.focus(); 
imgwin.document.open(); 

imgwin.document.write("<html>\n"); 
imgwin.document.write("<head>\n"); 
imgwin.document.write("<title>이미지확대보기</title>\n"); //오픈창 타이틀 이름 지정하는 부분
imgwin.document.write("<sc"+"ript>\n"); 
imgwin.document.write("function resize() {\n"); 
imgwin.document.write("pic = document.il;\n"); 
//imgwin.document.write("alert(eval(pic).height);\n"); 
imgwin.document.write("if (eval(pic).height) { var name = navigator.appName\n"); 
imgwin.document.write(" if (name == 'Microsoft Internet Explorer') { myHeight = eval(pic).height + 36; myWidth = eval(pic).width + 10;\n"); 
imgwin.document.write(" } else { myHeight = eval(pic).height + 36; myWidth = eval(pic).width + 10; }\n"); 
imgwin.document.write(" clearTimeout();\n"); 
imgwin.document.write(" var height = screen.height;\n"); 
imgwin.document.write(" var width = screen.width;\n"); 
imgwin.document.write(" var leftpos = width / 2 - myWidth / 2;\n"); 
imgwin.document.write(" var toppos = height / 2 - myHeight / 2; \n"); 
imgwin.document.write(" self.moveTo(leftpos, toppos);\n"); 
imgwin.document.write(" self.resizeTo(myWidth, myHeight+60);\n"); 
imgwin.document.write("}else setTimeOut(resize(), 100);}\n"); 
imgwin.document.write("</sc"+"ript>\n");
imgwin.document.write("</head>\n"); 

imgwin.document.write('<body topmargin="0" leftmargin="0" marginheight="0" marginwidth="0" bgcolor="#FFFFFF">\n');
imgwin.document.write("<img border=0 align=center src="+what+" xwidth=100 xheight=9 name=il onload='resize();'>\n"); 
imgwin.document.write("</body>\n");

imgwin.document.write("</html>\n"); 
imgwin.document.close(); 
}
//-->
</script>
<!---------//  이미지크기만큼 새창열기 자스 --------->

<?php
  $query = "select * from Go_gift where no=$no " ; 
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);
?>


        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="610" border="0">
          <TR><TD height=0></TD></TR>
<?php 
  if ($_SESSION['member_id'] == "bimchi") {
  echo("        <TR> ");
  echo("            <TD> <p align=center><a href='gift_write.php'>제품입력</a> | <a href='gift_edit.php?no=$no'>수정하기</a> | &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <a href='gift_delete.php?no=$no&member_id=$member_id&upfile={$data['upfile']}'><font color=red>삭제하기</font></a></p> </TD> ");
  echo("          </TR> ");
  }
?>
        </TABLE>


<!----- 중간 상단 배너 ------->        

        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="650" border="0">
          <tr><td height=2></td></tr>
          <tr>
            <td background='img/sub_tit_bg.gif' width=650 height=35>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>물티슈 주문하기</b></td>
          </tr>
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
<?php
  if($data['cata'] == "postit"){ 
     $enlargeimgsize = "230";
  } else {
     $enlargeimgsize = "150";  
  }
?>
<?php include __DIR__ . "/kakao_notice.php"; ?>

<form name='product_form' action="./tissue_post.php" method="post">
   <input type='hidden' name='cata' value='tissue'>

<TABLE border=0 bordercolor=lightgrey align="center" width="610" bgcolor="" cellpadding=0 cellspacing=0>
     <tr>
        <td colspan=2 bgcolor="#ffffff">
           <TABLE border=0 bordercolor=lightgrey cellpadding=0 cellspacing=0 align="center" width="550">
              <tr height=35><TD width=200 valign=top>
           <table border=0 bordercolor='#f1f1f1' cellpadding=0 cellspacing=0 align="center" width="200">
              <tr>
  <?php if(!$data['upfile']) { ?>  <td align=center width=200><img src="http://<?= $data['link']?>" width=<?=$enlargeimgsize?>></td>  
  <?php } else { ?>              <td align=center width=200><img src="upfile_gift/<?= $data['upfile']?>" width=<?=$enlargeimgsize?>></td>  <?php } ?>
              </tr>
           </table>
           <table border=0 bordercolor='#f1f1f1' cellpadding=0 cellspacing=0 align="center" width="200" height=30>
              <tr><td align=center><a href="#" onclick="window.open('gift_popup.php?no=<?= $data['no']?>','제품보기','width=650,height=550,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><img src='myimg/enlarge.png' border=0></a></td></tr>
           </table>
                 </TD>
                 <TD width=30>&nbsp;</TD>
                 <TD valign=top>

           <table border=0 bordercolor=lightgrey cellpadding=5 cellspacing=3 align="center" width="350">
              <tr>
                 <td width=100 align=center bgcolor='#f1f1f1'>제품명</td>
                 <td><b><input type=hidden name=kind_code value='<?=$data['pum']?>'><?=$data['pum']?></b></td>
              </tr>
              <tr>
                 <td width=100 align=center bgcolor='#f1f1f1'>사이즈</td>
                 <td><b><input type=hidden name=size_code value='<?=$data['size']?>'><?=$data['size']?></b></td>
              </tr>
              <tr>
                 <td width=100 align=center bgcolor='#f1f1f1'>속지매수</td>
                 <td>
<?php if($data['pum'] == "홍보용 물티슈 (별)" || $data['pum'] == "꽃무늬 향균 물티슈 그린" || $data['pum'] == "꽃무늬 향균 물티슈 파랑" 
                   || $data['pum'] == "꽃무늬 향균 물티슈 노랑" || $data['pum'] == "꽃무늬 향균 물티슈 분홍"){?>
                    <select name='sokjishu' onChange="javascript:ActionChange(this.value)">
                       <option value='5'>5매</option>
                       <option value='10'>10매</option>
                    </select>
<?php }else if($data['pum'] == "전도용 물티슈+향티슈 A" || $data['pum'] == "전도용 물티슈+향티슈 B"){?>
                    물티슈5매 + 고급향수건티슈5매(삽지형식) 
<?php }else{?>
                    <select name='sokjishu' onChange="javascript:ActionChange(this.value)">
                       <option value='5'>5매</option>
                       <option value='10'>10매</option>
                       <option value='20'>20매</option>
                    </select>
<?php }?>
                 </td>
              </tr>
              <tr>
                 <td width=100 align=center bgcolor='#f1f1f1'>택배비</td>
                 <td>무료</td>
              </tr>
              <tr>
                 <td align=center colspan=2>
<div id="memo" style="display:block;">
  <?=$data['memo']?>
</div> 
<div id="memo2" style="display:none;">
  <?=$data['memo2']?>
</div> 
<div id="memo3" style="display:none;">
  <?=$data['memo3']?>
</div> 

<script type="text/javascript"> 
 function ActionChange(sokji){ 
  if(sokji == "5"){ 
        document.getElementById("memo").style.display="block"; 
        document.getElementById("memo2").style.display="none"; 
        document.getElementById("memo3").style.display="none"; 
  } else if(sokji == "10"){ 
        document.getElementById("memo").style.display="none"; 
        document.getElementById("memo2").style.display="block"; 
        document.getElementById("memo3").style.display="none"; 
  } else if(sokji == "20"){ 
        document.getElementById("memo").style.display="none"; 
        document.getElementById("memo2").style.display="none"; 
        document.getElementById("memo3").style.display="block"; 
  } 
}
</script> 

                 </td>
              </tr>
              <tr>
                 <td align=center colspan=2>
   주문수량 : 
   <select name='qty_code'>
      <option value='0'>:::선택하세요:::</option>
      <option value='1000'>1,000개</option>
      <option value='2000'>2,000개</option>
      <option value='3000'>3,000개</option>
      <option value='4000'>4,000개</option>
      <option value='5000'>5,000개</option>
      <option value='6000'>6,000개</option>
      <option value='7000'>7,000개</option>
      <option value='8000'>8,000개</option>
      <option value='9000'>9,000개</option>
      <option value='10000'>10,000개</option>
      <option value='20000'>20,000개</option>
   </select>

   <input type='submit' value='주문하기'>
</form>
                 </td>
              </tr>
           </table>

<?php include "select_ask_num.php";?>

                 </TD>
              </TR>
           </TABLE>
        </td>
     </tr>
</TABLE>
</Form>

<br>

<p align="center"><!-- 타이틀바 -->
<table width="580" height="45" border="0" cellpadding="0" cellspacing="0">
  <tr> 
    <td width="10"><img src="img/tittle_bar01_left.gif" width="10" height="45"></td>
    <td background="img/tittle_bar_bg.gif">
      <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
          <td><img src="img/contens_t.gif" width="15" height="13" align="absmiddle"> 
            <strong><font color="0"> 제품/주문 안내</font></strong></td>
          <td align="right">
		  </td>
        </tr>
      </table></td>
    <td width="10"><img src="img/tittle_bar01_right.gif" width="10" height="45"></td>
  </tr>
</table>
</p>
<?php if($_SESSION['member_id'] == 'bimchi'){?> 제조사 : <a href="<?= $data['make']?>" target='_blank'><b><?= $data['make']?></b></a><?php }?>
           <TABLE border=0 bordercolor=lightgrey cellpadding=2 cellspacing=2 align="center" width="580" bgcolor="#ffffff">
              <TR>
                 <td valign=top>

<table bordercolor="#f2f2f2" cellpadding=2 cellspacing=2 align="center" width="550" bgcolor="#ffffff">
  <tr><td>
<?php if($data['pum'] == "홍보용 물티슈 (별)"){?>
  <tr><td>* 색 상 : 파랑, 분홍, 녹색 중 선택 가능
  <tr><td>* 최소주문수량 : 1,000개(1,000개 단위로 주문가능)
  <tr><td>* 크 기 : 150*85mm (5매,10매)
  <tr><td>* 재 질 : 비닐
  <tr><td>* 인 쇄 : 뚜껑부분 칼라라벨스티커 (5,000개이상 주문 시 적용)
  <tr><td>* 원산지 : 국산
  <tr><td>* 디자인 무료, 배송비 무료
<?php }else if($data['pum'] == "꽃무늬 향균 물티슈 그린" || $data['pum'] == "꽃무늬 향균 물티슈 파랑" || $data['pum'] == "꽃무늬 향균 물티슈 노랑"
           || $data['pum'] == "꽃무늬 향균 물티슈 분홍"){?>
  <tr><td>* 최소주문수량 : 1,000개(1,000개 단위로 주문가능)
  <tr><td>* 크 기 : 150*85mm (5매,10매)
  <tr><td>* 재 질 : 비닐
  <tr><td>* 인 쇄 : 뚜껑부분 칼라라벨스티커 (5,000개이상 주문 시 적용)
  <tr><td>* 원산지 : 국산
  <tr><td>* 디자인 무료, 배송비 무료
<?php }else if($data['pum'] == "전도용 물티슈+향티슈 A" || $data['pum'] == "전도용 물티슈+향티슈 B"){?>
  <tr><td>* 최소주문수량 : 1,000개(1,000개 단위로 주문가능)
  <tr><td>* 크 기 : 140x97mm (물티슈5매+고급향수 건티슈5매)
  <tr><td>* 재 질 : PP비닐
  <tr><td>* 인 쇄 : 삽지형식
  <tr><td>* 원산지 : 국산
  <tr><td>* 디자인 무료, 배송비 무료
<?php }else{?>
  <tr><td>* 최소주문수량 : 1,000개(1,000개 단위로 주문가능)
  <tr><td>* 크 기 : 150*85mm (5매,10매,20매)
  <tr><td>* 재 질 : 비닐
  <tr><td>* 인 쇄 : 뚜껑부분 칼라라벨스티커 (5,000개이상 주문 시 적용)
  <tr><td>* 원산지 : 국산
  <tr><td>* 디자인 무료, 배송비 무료
<?php }?>
  <tr><td align=center><img src="upfile_gift/<?= $data['upfile']?>">
  <?php if($data['link']){?>  <tr><td><img src="<?= $data['link']?>"><?php }?>
</table>

                 </td>
              </TR>

           </TABLE>

<br><br><br><br>

<p align=center><a href="gift.php?cata=<?= $data['cata']?>"><img src="img/list.gif" border=0></a></p>


<br>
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




<?php
   include_once "footer.php";
?> 