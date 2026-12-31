<?php require_once __DIR__ . '/sample_img.php'; ?>
<?php include_once "header.php"; ?>

<?php if($cata != 'calendar'){?>
<SCRIPT language="javascript">
<!--
function ShowProgress()
{

// 가격콤마삭제
  var nocomma = document.product_form.price.value.replace(/,/gi,''); // 불러온 값중에서 컴마를 제거 
  var price = nocomma;
  document.product_form.price.value=price;

// 입력폼 체크 시작
 if (product_form.qty_code.value == "00")
	{
	  alert ("주문수량을 선택하세요.") ;
	  product_form.qty_code.focus () ;
	  return false;
	}
	else {


// 주문폼 action처리 
		var f = document.product_form;
   		      f.action = "namecard_post.php?cata=<?=$cata?>";
        		f.method = "POST";
			return true;
	}
}

//-->
</SCRIPT>
<?php }?>

<?php if($cata == 'calendar'){?>
<SCRIPT language="javascript">
<!--
function ShowProgress_calendar()
{

// 입력폼 체크 시작
 if (product_form.qty_code.value == "00")
	{
	  alert ("주문수량을 선택하세요.") ;
	  product_form.qty_code.focus () ;
	  return false;
	}
	else {


// 주문폼 action처리 
		var f = document.product_form;
   		      f.action = "namecard_post.php?cata=<?=$cata?>";
        		f.method = "POST";
			return true;
	}
}

//-->
</SCRIPT>
<?php }?>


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
  echo("            <TD> <p align=center><a href='gift_write.php'>제품입력</a> | <a href='gift_edit.php?no=$no&cata=$cata'>수정하기</a> | &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <a href='gift_delete.php?no=$no&member_id=$member_id&upfile={$data['upfile']}'><font color=red>삭제하기</font></a></p> </TD> ");
  echo("          </TR> ");
  }
?>
        </TABLE>


<!----- 중간 상단 배너 ------->        
<?php
  if($data['cata'] == "lighter") { $name = '라이타';}
  if($data['cata'] == "ballpen") { $name = '볼펜';}
  if($data['cata'] == "opener") { $name = '오프너';}
  if($data['cata'] == "buchae") { $name = '부채';}
  if($data['cata'] == "calendar") { $name = '달력';}
  if($data['cata'] == "postit") { $name = '포스트잇';}
  if($data['cata'] == "ja") { $name = '홍보용자/줄자';}
?>
        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="650" border="0">
          <tr><td height=2></td></tr>
          <tr>
            <td background='img/sub_tit_bg.gif' width=650 height=35>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b><?=$name?> 주문하기</b></td>
          </tr>
        </TABLE>
<!-----// 중간 상단 배너 ---->

<br>

<?php include __DIR__ . "/kakao_notice.php"; ?>

<FORM id="product_form" name="product_form" method="post" enctype="multipart/form-data" style='margin:0px'>
<?php if($cata == 'calendar'){?>
  <input type=hidden name=kind_code value='<?=$data['pum']?>'>
<?php } else {?>
  <input type=hidden name=kind_code value='<?=$data['cata']?>'>
<?php }?>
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
<TABLE border=0 bordercolor=lightgrey align="center" width="610" bgcolor="" cellpadding=0 cellspacing=0>
     <tr>
        <td colspan=2 bgcolor="#ffffff">
           <TABLE border=0 bordercolor=lightgrey cellpadding=0 cellspacing=0 align="center" width="550">
              <tr height=35><TD width=200 valign=top>
           <table border=0 bordercolor='#f1f1f1' cellpadding=0 cellspacing=0 align="center" width="200">
              <tr>
  <?php $__local = sample_local_src($data, 'upfile_gift'); ?>
  <?php if($__local !== '') { ?>  <td align=center width=200><img src="<?= $__local ?>" width=<?=$enlargeimgsize?>></td>
  <?php } else { ?>              <td align=center width=200><div style="width:200px;height:150px;line-height:150px;background:#f2f2f2;color:#888;font-size:12px;border:1px solid #ddd;">샘플 이미지 준비중</div></td>  <?php } ?>
              </tr>
           </table>
           <table border=0 bordercolor='#f1f1f1' cellpadding=0 cellspacing=0 align="center" width="200" height=30>
              <tr><td align=center><a href="#" onclick="window.open('gift_popup.php?no=<?= $data['no']?>','제품보기','width=550,height=550,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')"><img src='myimg/enlarge.png' border=0></a></td></tr>
           </table>
                 </TD>
                 <TD width=30>&nbsp;</TD>
                 <TD valign=top>
<?php if($data['cata'] == "buchae"){?>

           <table border=0 bordercolor=lightgrey cellpadding=5 cellspacing=5 align="center" width="350">
              <tr>
                 <td width=100 align=center bgcolor='#f1f1f1'>제품명</td>
                 <td><b><input type=hidden name=paper_code value='<?=$data['pum']?>'><?=$data['pum']?></b></td>
              </tr>
              <tr>
                 <td width=100 align=center bgcolor='#f1f1f1'>인쇄</td>
                 <td>칼라인쇄</td>
              </tr>
              <tr>
                 <td width=100 align=center bgcolor='#f1f1f1'>배송비</td>
                 <td>지원</td>
              </tr>
              <tr>
                 <td align=center colspan=2>
<?=$data['memo']?>
                 </td>
              </tr>
           </table>
<?php if($_SESSION['chu1000'] == "printmong"){ ?>
<p align=center><b><font color='$99ccoo'>주문상담: 010-4147-5796 / printmong@daum.net</font></b></p>
<?php }else{?>
<p align=center><b><font color='$99ccoo'>주문상담: 070-7676-4482 / 01075881808@daum.net</font></b></p>
<?php }?>

<?php } else if($data['cata'] == "calendar"){?>

           <table border=0 bordercolor=lightgrey cellpadding=5 cellspacing=5 align="center" width="350">
              <tr>
                 <td width=100 align=center bgcolor='#f1f1f1'>제품명</td>
<?php if($cata == 'calendar'){?>
                 <td><b><input type=hidden name=paper_code value='스노우지'><?=$data['pum']?></b></td>
<?php }else{?>
                 <td><b><input type=hidden name=paper_code value='<?=$data['pum']?>'><?=$data['pum']?></b></td>
<?php }?>
              </tr>
              <tr>
                 <td width=100 align=center bgcolor='#f1f1f1'>납기일</td>
                 <td>7~10일</td>
              </tr>
              <tr>
                 <td width=100 align=center bgcolor='#f1f1f1'>배송비</td>
                 <td>무료</td>
              </tr>
              <tr>
                 <td align=center colspan=2>
<?=$data['memo']?>
                 </td>
              </tr>
              <tr>
                 <td width=100 align=center bgcolor='#f1f1f1'>주문수량</td>
                 <td><input type=text name=qty_code size=5 value='100'> 개</td>
              </tr>
           </table>

<!---<p align=center><b><font color='$99ccoo'>주문상담: 070-7676-4482 / smoney@paran.com</font></b></p>-->
<p align=center><input type="image" src="img/jumun.gif" onClick="return ShowProgress_calendar();"></p>


<?php } else if($data['cata'] == "postit"){?>

           <table border=0 bordercolor=lightgrey cellpadding=5 cellspacing=3 align="center" width="350">
              <tr>
                 <td width=100 align=center bgcolor='#f1f1f1'>제품명</td>
                 <td><b><input type=hidden name=paper_code value='<?=$data['pum']?>'><?=$data['pum']?></b></td>
              </tr>
              <tr>
                 <td width=100 align=center bgcolor='#f1f1f1'>인쇄</td>
                 <td>표지 - 3면 칼라인쇄<br>내지 - 1도흑백인쇄</td>
              </tr>
              <tr>
                 <td width=100 align=center bgcolor='#f1f1f1'>택배비</td>
                 <td>무료 (단, 5만원 미만 시 배송료 착불)</td>
              </tr>
              <tr>
                 <td align=center colspan=2>
<?=$data['memo']?>
                 </td>
              </tr>
           </table>

<p align=center><b><font color='$99ccoo'>주문상담: 070-7676-4482 / smoney@paran.com</font></b></p>


<?php } else if($data['cata'] == "ja"){?>

           <table border=0 bordercolor=lightgrey cellpadding=5 cellspacing=3 align="center" width="350">
              <tr>
                 <td width=100 align=center bgcolor='#f1f1f1'>제품명</td>
                 <td><b><input type=hidden name=paper_code value='<?=$data['pum']?>'><?=$data['pum']?></b></td>
              </tr>
              <tr>
                 <td width=100 align=center bgcolor='#f1f1f1'>인쇄</td>
                 <td>표지 - 3면 칼라인쇄<br>내지 - 1도흑백인쇄</td>
              </tr>
              <tr>
                 <td width=100 align=center bgcolor='#f1f1f1'>택배비</td>
                 <td>무료 (단, 5만원 미만 시 배송료 착불)</td>
              </tr>
              <tr>
                 <td align=center colspan=2>
<?=$data['memo']?>
                 </td>
              </tr>
           </table>

<p align=center><b><font color='$99ccoo'>주문상담: 070-7676-4482 / smoney@paran.com</font></b></p>

<?php }else{?>
           <table border=0 bordercolor=lightgrey cellpadding=5 cellspacing=5 align="center" width="350">
              <tr>
                 <td width=100 align=center bgcolor='#f1f1f1'>제품명</td>
                 <td><b><input type=hidden name=paper_code value='<?=$data['pum']?>'><?=$data['pum']?></b></td>
              </tr>
              <tr>
                 <td width=100 align=center bgcolor='#f1f1f1'>단가</td>
                 <td><input type=hidden name=danjia value='<?=$data['danjia']?>'><?=number_format((float)$data['danjia'])?>원</td>
              </tr>
              <tr>
                 <td width=100 align=center bgcolor='#f1f1f1'>주문수량</td>
                 <td>
                    <select name=qty_code class="input_login" onChange="javascript:CostChange();cm();">
                       <option value='00'>::::선택하세요::::</option>
                       <option value='1000'>1,000</option>
                       <option value='2000'>2,000</option>
                       <option value='3000'>3,000</option>
                       <option value='4000'>4,000</option>
                       <option value='5000'>5,000</option>
                    </select>개
                 </td>
              </tr>

<!---- 가격에 콤마넣기 ------------------------->
<script>
 //문자를 받아서 3자리마다 콤마를 찍어 반환한다.
 String.prototype.comma=function(){
  var str=new Array();
  var v=this.replace(/,/gi,''); //콤마를 빈문자열로 대체
  for(var i=0;i<=v.length;i++){ //문자열만큼 루프를 돈다.
   str[str.length]=v.charAt(v.length-i); //스트링에 거꾸로 담음
   if(i%3==0&&i!=0&&i!=v.length){ //첫부분이나, 끝부분에는 콤마가 안들어감
    str[str.length]='.'; //세자리마다 점을 찍음 - 배열을 핸들링할때 쉼표가 들어가면 헛갈리므로
   }
  }
  str=str.reverse().join('').replace(/\./gi,','); //배열을 거꾸로된 스트링으로 바꾼후에, 점을 콤마로 치환
 return str;
 }

 function cm(){
  var price = document.product_form.price.value;
  var tmp=parseInt(price); //폼0과 폼1의값(콤마제거된)을 더한값을 폼2에 출력
  document.product_form.price.value=String(tmp).comma();
 }
</script>
<!----// 가격에 콤마넣기 ------------------------->
              <tr>
                 <td width=100 align=center bgcolor='#f1f1f1'>합계가격</td>
                 <td><input type="text" name="price" value="0" size='8' readonly class='box1' style="border:0; font-weight:bold; color:green; cursor:pointer;">원</td>
              </tr>
           </table>

<p align=center><input type="image" src="img/jumun.gif" onClick="return ShowProgress();"></p>

<?php }?>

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

           <TABLE border=0 bordercolor=lightgrey cellpadding=2 cellspacing=2 align="center" width="580" bgcolor="#ffffff">
<?php if($data['cata'] != "buchae" && $data['cata'] != "calendar" && $data['cata'] != "postit"){?>
              <TR>
         <?php $data['memo'] = str_replace(" ", "&nbsp;", $data['memo']); ?>
                 <td valign=top><br><?=nl2br($data['memo'])?></td>
              </TR>
<?php }?>
              <TR>
                 <td valign=top>
<?php if($data['cata'] == "lighter") { ?>
<table bordercolor=lightgrey cellpadding=2 cellspacing=2 align="center" width="550" bgcolor="#ffffff">
  <tr><td>※ 기본수량 1,000개
  <tr><td>※ 기본수량 1,000개 미만 개당 10원 추가
  <tr><td>※ 기본수량 500개 미만 20원 추가
  <tr><td>※ 기본 1도 실크인쇄비 포함가격입니다.
  <tr><td>※ 2도인쇄부터 인쇄비 도당 5원 추가
  <tr><td>※ 납기일 2~3일
  <tr><td>※ 대량주문은 문의바랍니다.
  <tr><td>※ 사진으로 보시는것과 실제 색상이 다를 수 있습니다.
</table>
<?php } ?>
<?php if($data['cata'] == "ballpen") { ?>
<table bordercolor=lightgrey cellpadding=2 cellspacing=2 align="center" width="550" bgcolor="#ffffff">
  <tr><td>※ 기본수량 1,000개
  <tr><td>※ 기본수량 1,000개 미만 기본인쇄비 5,000원 추가
  <tr><td>※ 기본수량 500개 미만 기본인쇄비 7,000원 추가
  <tr><td>※ 기본 1도 실크인쇄비 포함가격
  <tr><td>※ 2도인쇄부터 인쇄비 도당 30원 추가
  <tr><td>※ 납기일 2~3일 (일부 후가공제품 제외)
</table>
<?php } ?>
<?php if($data['cata'] == "buchae") { ?>
<table bordercolor=lightgrey cellpadding=2 cellspacing=2 align="center" width="550" bgcolor="#ffffff">
  <tr><td>* 최소주문수량 : 1,000개(1,000개 단위로 주문가능)
  <tr><td>* 재 질 : P,P
  <tr><td>* 인 쇄 : 칼라인쇄
  <tr><td>* 원산지 : 국산
  <tr><td>* 디자인 무료, 배송비 무료
  <tr><td align=center><img src="upfile_gift/<?= $data['upfile']?>">
  <?php if($data['link']){?>  <tr><td><img src="<?= $data['link']?>"><?php }?>
</table>
<?php } ?>
<?php if($data['cata'] == "calendar") { ?>
<table bordercolor=lightgrey cellpadding=2 cellspacing=2 align="center" width="550" bgcolor="#ffffff">
  <tr><td>* 원산지 : 국산
  <tr><td>* 상호인쇄비 무료, 배송비 무료
    <?php if($data['memo2']){
         $data['memo2'] = str_replace(" ", "&nbsp;", $data['memo2']);
    ?>
  <tr><td><?=nl2br($data['memo2'])?>
    <?php }?>
  <tr><td align=center><img src="upfile_gift/<?= $data['upfile']?>">
  <?php if($data['link']){?>  <tr><td><img src="<?= $data['link']?>"><?php }?>
</table>
<?php } ?>
<?php if($data['cata'] == "postit") { ?>
<table bordercolor="#f2f2f2" cellpadding=2 cellspacing=2 align="center" width="550" bgcolor="#ffffff">
  <tr><td>
  <tr><td>* 최소주문수량 : 1,000개(1,000개 단위로 주문가능)
  <tr><td>* 재 질 : 표지 - 300g스노우지 / 내지 - 모조지
  <tr><td>* 인 쇄 : 표지 - 3면 칼라인쇄 / 내지 - 1도흑백인쇄
  <tr><td>* 원산지 : 국산
  <tr><td>* 디자인 무료, 배송비 무료
  <tr><td>* 출고기간 : 5~7일
  <tr><td align=center><img src="upfile_gift/<?= $data['upfile']?>">
  <?php if($data['link']){?>  <tr><td><img src="<?= $data['link']?>"><?php }?>
</table>
<?php } ?>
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



<!--------------------------------- 가격계산 ------------------------------------>

<SCRIPT LANGUAGE="JavaScript">
<!--
function CostChange()  // ★★★★ 가격계산 ★★★★
{
  danjia	= document.product_form.danjia.value;
  qty_code	= document.product_form.qty_code.value;

		   if(qty_code == 1000){document.product_form.price.value = 1000*danjia}
		   else if(qty_code == 2000){document.product_form.price.value = (2000*danjia)-5000}
		   else if(qty_code == 3000){document.product_form.price.value = (3000*danjia)-10000}
		   else if(qty_code == 4000){document.product_form.price.value = (4000*danjia)-15000}
		   else if(qty_code == 5000){document.product_form.price.value = (5000*danjia)-20000}
	} //
//-->
</SCRIPT>


<?php
   include_once "footer.php";
?> 