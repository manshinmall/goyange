<? include_once "header.php"; ?>
<?
  $leftwidth=150; // 좌측여백
  $tablewidth=270; // 테이블 전체넓이
  $width=80; // 테이블 좌측 넓이
?>


<!--------- 간편문의 스크립트 ---------->
<script>
  function kim() {
	if (frm.hp.value == ""){ 
	  alert ("핸드폰번호를 입력하세요.") ;
	  frm.hp.focus () ;
	  return false;
  }
	if (frm.email.value == ""){ 
	  alert ("이메일을 입력하세요.") ;
	  frm.email.focus () ;
	  return false;
  }
	if (frm.memo.value == ""){ 
	  alert ("문의내용을 입력하세요.") ;
	  frm.memo.focus () ;
	  return false;
  }
 }  
</script>

<!------ 수첩샘플 갤러리 script 시작 ------>
<script type="text/javascript" src="lightbox/js/prototype.js"></script>
<script type="text/javascript" src="lightbox/js/scriptaculous.js?load=effects"></script>
<script type="text/javascript" src="lightbox/js/lightbox.js"></script>
<link rel="stylesheet" href="lightbox/css/lightbox.css" type="text/css" media="screen" />
<!------ 수첩샘플 갤러리 script 끝 //------>

<script>
// 광고문구 지우기
 var DeleteFlag = true //true를 줘서 textarea박스안 클릭시 빈값으로 만들어주고 다시  DeleteFlag를 false로 설정
 function textDelete() {
  var str=frm.memo
  if(DeleteFlag) {
   str.value = ""; DeleteFlag = false;
  }
 }
</script>



<script language="JavaScript1.2">
//Highlight form element- ⓒ Dynamic Drive (www.dynamicdrive.com)
//For full source code, 100's more DHTML scripts, and TOS,
//visit http://www.dynamicdrive.com

var highlightcolor="white"

var ns6=document.getElementById&&!document.all
var previous=''
var eventobj

//Regular expression to highlight only form elements
var intended=/INPUT|TEXTAREA|SELECT|OPTION/

//Function to check whether element clicked is form element
function checkel(which){
if (which.style&&intended.test(which.tagName)){
if (ns6&&eventobj.nodeType==3)
eventobj=eventobj.parentNode.parentNode
return true
}
else
return false
}

//Function to highlight form element
function highlight(e){
eventobj=ns6? e.target : event.srcElement
if (previous!=''){
if (checkel(previous))
previous.style.backgroundColor=''
previous=eventobj
if (checkel(eventobj))
eventobj.style.backgroundColor=highlightcolor
}
else{
if (checkel(eventobj))
eventobj.style.backgroundColor=highlightcolor
previous=eventobj
}
}
</script>
<!--------- 간편문의 스크립트 ---------->




<SCRIPT language="javascript">
<!--
function ShowProgress()
{

// 가격콤마삭제
  var nocomma = document.product_form.price.value.replace(/,/gi,''); // 불러온 값중에서 컴마를 제거 
  var price = nocomma;
  document.product_form.price.value=price;

// 입력폼 체크 시작
	if (product_form.size_code.value == "null"){ 
	  alert ("사이즈를 선택하세요.") ;
	  product_form.size_code.focus () ;
	  return false;
	}
	else if (product_form.qty_code.value == "0")
	{
	  alert ("수량을 선택하세요.") ;
	  product_form.qty_code.focus () ;
	  return false;
	}
	else if (product_form.price.value == 0)
	{
	  alert ("금액를 입력하세요.") ;
	  product_form.price.focus () ;
	  return false;
	}
	
	/*else if (product_form.upfile.value == "")
	{
	  alert ("파일을 선택하세요.") ;
	  product_form.upfile.focus () ;
	  return false;
	}*/

	/*else if (product_form.upfile.value.length<5 || product_form.upfile.value.indexOf(".")<0)  // 첨부파일이름이 없으면....
	{
		alert("파일을 선택하세요.");
		return false;
	}*/

	else { 


// 주문폼 action처리 
		var f = document.product_form;
   		      f.action = "namecard_post.php";
        		f.method = "POST";
			return true;
	}
}

//-->


<!-- Textarea 입력제한
function CheckStrLen(maxlen,field)
 {
   var temp; //들어오는 문자값...
   var msglen;
   msglen = maxlen*2;
   var value= field.value;
   
   l =  field.value.length; 
   tmpstr = "" ;

   if (l == 0)
   {
    value = maxlen*2;
   }
   else 
   {
    for(k=0;k<l;k++)
    {
     temp =value.charAt(k);

     if (escape(temp).length > 4)
   msglen -= 2;
     else
   msglen--;
    
     if(msglen < 0) 
     {
   alert("총 영문 "+(maxlen*2)+"자 한글 " + maxlen + "자 까지 보내실수 있습니다.");
    field.value= tmpstr;
   break;
     }
     else 
     {
   tmpstr += temp;
     }
    }
   }
 }
//-->
</SCRIPT>

           <Td align=center valign=top>

<!--- 내용시작 ------->

     <table border=0 width=655 valign=top cellpadding=0 cellspacing=0>
       <TR><TD background="img/up.gif" width=655 height=36></TR>
       <TR><TD background="img/mu_middle.gif" align=center>
          <img src="img/shouce.gif" name="img">
       <TR><TD background="img/down.gif" width=655 height=14>
       </TD></TR>
     </table>
     
  <TAble border=0 width=600 bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr><td align=right colspan=4 height=30><a href="main.htm">메인화면</a> >> <b>주문제작형 홍보용수첩</b></b></td></tr>
  </TAble>







<!--가격표--->


     <TAble border=0 width=655 valign=top cellpadding=0 cellspacing=0>
      <TR><TD>
      
<table cellspacing="1" cellpadding="0" width="95%">
                      <tr>
                        <td height=20><b>※ 주문제작형 홍보용 수첩(48절)</b></td>
                      </tr>
                      <tr>
                        <td height=20>- 표지 - 300g아트지(단면코팅포함) / 속지 - 80g모조지 / 제본 - 트윈와이어링제본</td>
                      </tr>
                      <tr>
                        <td height=20>- 표지 합지(두꺼운 표지)의 경우 별도 문의 요망!!</td>
                      </tr>
                      <tr>
                        <td height=20>- 두꺼운 표지를 원하시면 실비로 제작해드립니다.</td>
                      </tr>
                      <tr>
                        <td height=20>- 저렴한 가격 / 최고의 품질</td>
                      </tr>
                      <tr>
                        <td height=20>- <strong>표지 디자인비 / 배송비 무료!</strong></td>
                      </tr>
                      <tr>
                        <td height=20><strong>- 속지는 원하는 내용대로 무료로 디자인해드립니다.</strong></td>
                      </tr>
                      <tr>
                        <td height=20>- 비닐포장(OPP폴리백) 원하시면 무료로 포장해드립니다. <font color=red>(단, 폴리백포장을 원하실 경우 택배비는 착불!!)</font></td>
                      </tr>
                      <tr>
<? if($_SESSION['chu1000'] == "printmong"){ ?>
                        <td height=20><font color=red>- 기타 재질 및 사양은 문의주시면 바로 견적내어 드립니다. (<b>Tel. 010-4147-5796 | printmong@daum.net</b>)</font></td>
<?}else{?>
                        <td height=20><font color=red>- 기타 재질 및 사양은 문의주시면 바로 견적내어 드립니다. <br>&nbsp;&nbsp;(<b>Tel. 070-8729-4482 / 010-7588-1808 / 01075881808@daum.net</b>)</font></td>
<?}?>
                      </tr>  
<tr><td height=5></td></tr>
                      <tr>
                        <td height=20><img src="img/shinyongcard.jpg"></td>
                      </tr>  
<tr><td height=5></td></tr>
<tr><td align=center>&nbsp;&nbsp;&nbsp;&nbsp;
<object classid="clsid:d27cdb6e-ae6d-11cf-96b8-444553540000" codebase="http://fpdownload.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=8,0,0,0" width=620 height=50 id="main" align="middle">
  <param name="allowScriptAccess" value="sameDomain">
  <param name="movie" value="img/proa_shouce_textflash.swf">
  <param name="quality" value="high">
  <embed src="img/proa_shouce_textflash.swf" quality="high" width=620 height=50 name="main" align="middle" allowScriptAccess="sameDomain" type="application/x-shockwave-flash" pluginspage="http://www.macromedia.com/go/getflashplayer">
</object>
</td></tr>
                    </table><br></td>
                  </tr>
                  <tr>
                    <td align="center"><table width="95%"  height="400" cellpadding="0" cellspacing="1">
                      <tr height=40>
                        <td width="85" align="center" bgcolor="#D2D2D2"></td>
                        <td colspan="2" align="center" bgcolor="#D2D2D2"><strong>표지 - 300g 아트지(코팅포함)<br>(속지50매)</strong></td>
                        <td colspan="2" align="center" bgcolor="#D2D2D2"><strong>속지10매추가 시</strong></td>
                      </tr>
                      <tr height=30>
                        <td align="center" bgcolor="#E6E6E6"></td>
                        <td align="center" bgcolor="#E6E6E6"><strong>속지인쇄없음 </strong></td>
                        <td align="center" bgcolor="#E6E6E6"><strong>속지흑백인쇄 </strong></td>
                        <td align="center" bgcolor="#E6E6E6"><strong>속지인쇄없음 </strong></td>
                        <td align="center" bgcolor="#E6E6E6"><strong>속지흑백인쇄 </strong></td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">100권 </span></td>
                        <td align="center" class="tdbr2">150,000<br><font color="blue">(권당 1,500원)</font></td>
                        <td align="center" class="tdbr2">180,000<br><font color="blue">(권당 1,800원)</font> </td>
                        <td align="center" class="tdbr2">10,000 </td>
                        <td align="center" class="tdbr2">20,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">200권</span> </td>
                        <td align="center" class="tdbr2">220,000<br><font color="blue">(권당 1,100원)</font></td>
                        <td align="center" class="tdbr2">260,000<br><font color="blue">(권당 1,300원)</font></td>
                        <td align="center" class="tdbr2">15,000 </td>
                        <td align="center" class="tdbr2">25,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">300권</span> </td>
                        <td align="center" class="tdbr2">315,000<br><font color="blue">(권당 1,050원)</font></td>
                        <td align="center" class="tdbr2">360,000<br><font color="blue">(권당 1,200원)</font></td>
                        <td align="center" class="tdbr2">20,000 </td>
                        <td align="center" class="tdbr2">30,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">400권 </span></td>
                        <td align="center" class="tdbr2">400,000<br><font color="blue">(권당 1,000원)</font></td>
                        <td align="center" class="tdbr2">460,000<br><font color="blue">(권당 1,150원)</font></td>
                        <td align="center" class="tdbr2">25,000 </td>
                        <td align="center" class="tdbr2">35,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">500권</span> </td>
                        <td align="center" class="tdbr2">460,000<br><font color="blue">(권당 920원)</font></td>
                        <td align="center" class="tdbr2">525,000<br><font color="blue">(권당 1,050원)</font></td>
                        <td align="center" class="tdbr2">30,000 </td>
                        <td align="center" class="tdbr2">40,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">600권 </span></td>
                        <td align="center" class="tdbr2">510,000<br><font color="blue">(권당 850원)</font></td>
                        <td align="center" class="tdbr2">570,000<br><font color="blue">(권당 950원)</font></td>
                        <td align="center" class="tdbr2">35,000 </td>
                        <td align="center" class="tdbr2">45,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">700권 </span></td>
                        <td align="center" class="tdbr2">574,000<br><font color="blue">(권당 820원)</font></td>
                        <td align="center" class="tdbr2">644,000<br><font color="blue">(권당 920원)</font></td>
                        <td align="center" class="tdbr2">40,000 </td>
                        <td align="center" class="tdbr2">50,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">800권 </span></td>
                        <td align="center" class="tdbr2">624,000<br><font color="blue">(권당 780원)</font></td>
                        <td align="center" class="tdbr2">704,000<br><font color="blue">(권당 880원)</font></td>
                        <td align="center" class="tdbr2">45,000 </td>
                        <td align="center" class="tdbr2">55,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">900권 </span></td>
                        <td align="center" class="tdbr2">657,000<br><font color="blue">(권당 730원)</font></td>
                        <td align="center" class="tdbr2">747,000<br><font color="blue">(권당 830원)</font></td>
                        <td align="center" class="tdbr2">50,000 </td>
                        <td align="center" class="tdbr2">60,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">1000권 </span></td>
                        <td align="center" class="tdbr2">690,000<br><font color="blue">(권당 690원)</font></td>
                        <td align="center" class="tdbr2">800,000<br><font color="blue">(권당 800원)</font></td>
                        <td align="center" class="tdbr2">55,000 </td>
                        <td align="center" class="tdbr2">65,000 </td>
                      </tr>
                    </table></td>
                  </tr>

                  <tr>
                    <td align="center"><table cellspacing="1" cellpadding="0" width="95%">
                      <tr>
                        <td align="right" ><font color=red>※ 세금계산서발행시 부가세별도 / 배송비지원</font></td>
                      </tr>
                    </table></td>
                  </tr>
                </TAble>
<!--//가격표--->
<br>


<? //include "sample.php"; ?>

<!--<p align=center><img src="myimg/note_price.gif"></p>-->

<br><br>




<!--<img src="img/shouce_110415.gif">-->
<img src="img/shouce_naver_110425.gif">
<img src="img/shouce_ybc_110412.gif">
<img src="img/shouce_social_110416.gif">

<br><br>

<!---- 수첩샘플갤러리 본문 시작 ----->
<style>
img {border:none} 
</style>
<table cellspacing="1" cellpadding="0" width="95%">
<tr align="center">
  <td><a href="myimg/springshouce/spring_001.jpg" rel="lightbox[roadtrip]"><img src="myimg/springshouce/spring_001_s.jpg"></a><br>
  <td><a href="myimg/springshouce/spring_002.jpg" rel="lightbox[roadtrip]"><img src="myimg/springshouce/spring_002_s.jpg"></a><br>
  <td><a href="myimg/springshouce/spring_003.jpg" rel="lightbox[roadtrip]"><img src="myimg/springshouce/spring_003_s.jpg"></a><br>
  <td><a href="myimg/springshouce/spring_004.jpg" rel="lightbox[roadtrip]"><img src="myimg/springshouce/spring_004_s.jpg"></a><br>
  <td><a href="myimg/springshouce/spring_005.jpg" rel="lightbox[roadtrip]"><img src="myimg/springshouce/spring_005_s.jpg"></a><br>
<tr align="center">
  <td><a href="myimg/springshouce/spring_006.jpg" rel="lightbox[roadtrip]"><img src="myimg/springshouce/spring_006_s.jpg"></a><br>
  <td><a href="myimg/springshouce/spring_007.jpg" rel="lightbox[roadtrip]"><img src="myimg/springshouce/spring_007_s.jpg"></a><br>
  <td><a href="myimg/springshouce/spring_008.jpg" rel="lightbox[roadtrip]"><img src="myimg/springshouce/spring_008_s.jpg"></a><br>
  <td><a href="myimg/springshouce/spring_009.jpg" rel="lightbox[roadtrip]"><img src="myimg/springshouce/spring_009_s.jpg"></a><br>
  <td><a href="myimg/springshouce/spring_010.jpg" rel="lightbox[roadtrip]"><img src="myimg/springshouce/spring_010_s.jpg"></a><br>
<tr align="center">
  <td><a href="myimg/springshouce/spring_011.jpg" rel="lightbox[roadtrip]"><img src="myimg/springshouce/spring_011_s.jpg"></a><br>
  <td><a href="myimg/springshouce/spring_012.jpg" rel="lightbox[roadtrip]"><img src="myimg/springshouce/spring_012_s.jpg"></a><br>
  <td><a href="myimg/springshouce/spring_013.jpg" rel="lightbox[roadtrip]"><img src="myimg/springshouce/spring_013_s.jpg"></a><br>
  <td><a href="myimg/springshouce/spring_014.jpg" rel="lightbox[roadtrip]"><img src="myimg/springshouce/spring_014_s.jpg"></a><br>
  <td><a href="myimg/springshouce/spring_015.jpg" rel="lightbox[roadtrip]"><img src="myimg/springshouce/spring_015_s.jpg"></a><br>
<tr align="center">
  <td><a href="myimg/springshouce/spring_016.jpg" rel="lightbox[roadtrip]"><img src="myimg/springshouce/spring_016_s.jpg"></a><br>
  <td><a href="myimg/springshouce/spring_017.jpg" rel="lightbox[roadtrip]"><img src="myimg/springshouce/spring_017_s.jpg"></a><br>
  <td><a href="myimg/springshouce/spring_018.jpg" rel="lightbox[roadtrip]"><img src="myimg/springshouce/spring_018_s.jpg"></a><br>
  <td><a href="myimg/springshouce/spring_019.jpg" rel="lightbox[roadtrip]"><img src="myimg/springshouce/spring_019_s.jpg"></a><br>
  <td><a href="myimg/springshouce/spring_020.jpg" rel="lightbox[roadtrip]"><img src="myimg/springshouce/spring_020_s.jpg"></a><br>
<tr align="center">
  <td><a href="myimg/springshouce/spring_021.jpg" rel="lightbox[roadtrip]"><img src="myimg/springshouce/spring_021_s.jpg"></a><br>
  <td>
  <td>
  <td>
  <td>
</table>
<!---- 수첩샘플갤러리 본문 끝 // ----->

<br><br>

<? include "select_estimate_ask_img.php";?>

<!-------- 간편문의 내용
<br><br>
<table width="650" style="border:5px solid #009900" cellspacing="1" cellpadding="1" onMouseOver="this.style.backgroundColor=''" onMouseOut="this.style.backgroundColor='#EEF6DD'">
  <tr><td height="5"></td></tr>
  <tr><td align="center"><INPUT TYPE="button" VALUE="간편 견적 문의" style="font-weight:bold; color:white; font-size:14px; width:190px;height:35px;border:4px solid #66CC33;background-color:#336600;"></td></tr>
  <tr><td height="5"></td></tr>
  <tr><td>

<div class="m-panel-box"><h3>간편 견적 문의</h3><FORM class="m-est" name=frm action='estimate_post.php?cata=note' method='post' onsubmit="return kim();" onKeyUp="highlight(event)" onClick="highlight(event)">
 <input type="hidden" name="name" value="수첩">

<TABLE border=0 cellpadding=0 cellspacing=0 align="center" width="500" style="margin:0 0 0 0" >
 <TR><TD>
  <table border=0 cellpadding=0 cellspacing=0 align="center" width="500" style="margin:0 0 0 0" >
   <tr height=28>
      <td width=80 class='bluebold'><li>핸드폰
      <td><input class="input_login" type=text name=hp size=15 style="height:20px; border:1px solid #c8c8c8;">
      <td width=80 class='bluebold'><li>이메일
      <td><input class="input_login" type=text name=email size=31 style="height:20px; border:1px solid #c8c8c8;">
   <tr height=28>
      <td width=80 class='bluebold'><li>문의내용
      <td colspan="3"><textarea class="input_login" name=memo cols=63 rows=5 style="border:1px solid #c8c8c8;" onfocus="textDelete();">문의내용을 적어주시면 이메일(또는 핸드폰문자)로 빠른 답변드리겠습니다.</textarea>
   </table>
 </TD>
 <TD>
  <center><input type="submit" value='견적문의하기' onclick="return validate();" style="width:110px;height:80px;border:4px solid #5AB227;background-color:#ffffff;"></center>
 </TD>
 </TR>
  </TABLE>
</FORM></div>

</td></tr>
</table>
// 간편문의 내용 ---------->




<!---// 내용시작끝 ------->

           </Td>
         </tr>
       </table>    
    </TD>


<!--------------------------------- 가격계산 ------------------------------------>

<SCRIPT LANGUAGE="JavaScript">
<!--
function CostChange()  // ★★★★ 가격계산 ★★★★
{
  size_code	= document.product_form.size_code.value;
  qty_code	= document.product_form.qty_code.value;

 if(size_code == "85x150") {
  if(qty_code == "100"){document.product_form.price.value = 180000 }
  if(qty_code == "200"){document.product_form.price.value = 260000 }
  if(qty_code == "300"){document.product_form.price.value = 360000 }
  if(qty_code == "400"){document.product_form.price.value = 460000 }
  if(qty_code == "500"){document.product_form.price.value = 525000 }
  if(qty_code == "600"){document.product_form.price.value = 570000 }
  if(qty_code == "700"){document.product_form.price.value = 644000 }
  if(qty_code == "800"){document.product_form.price.value = 704000 }
  if(qty_code == "900"){document.product_form.price.value = 747000 }
  if(qty_code == "1000"){document.product_form.price.value = 800000 }
 }
} // function

//-->
</SCRIPT>

<? include_once "footer.php";?>
