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

<!------ 수첩샘플 갤러리 script 시작 ------>
<script type="text/javascript" src="lightbox/js/prototype.js"></script>
<script type="text/javascript" src="lightbox/js/scriptaculous.js?load=effects"></script>
<script type="text/javascript" src="lightbox/js/lightbox.js"></script>
<link rel="stylesheet" href="lightbox/css/lightbox.css" type="text/css" media="screen" />
<!------ 수첩샘플 갤러리 script 끝 //------>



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
          <img src="img/shouce_member.gif" name="img">
       <TR><TD background="img/down.gif" width=655 height=14>
       </TD></TR>
     </table>

  <TAble border=0 width=600 bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr><td align=right colspan=4 height=30><a href="main.htm">메인화면</a> >> <b>주문제작형 수첩(회원수첩/기타수첩)</b></b></td></tr>
    <TR>
      <TD width=<?=$leftwidth?>></TD>
      <TD valign=top>

     
      </TD>
     </TR>
   </TAble>




<!--가격표--->


     <TAble border=0 width=655 valign=top cellpadding=0 cellspacing=0>
      <TR><TD>
      
<table cellspacing="1" cellpadding="0" width="95%">
                      <tr>
                        <td height=20><b>※ 주문제작형 무선수첩(회원수첩/교회수첩/동문수첩/비상수첩 등)</b></td>
                      </tr>
                      <tr>
                        <td height=20>- 수첩커버 - DS커버(PVC커버) 또는 인조가죽커버(표지앞면 금박/은박/불박인쇄/공박)</td>
                      </tr>
                      <tr>
                        <td height=20>- 속지재질 - 70~80g모조지 / 100g 스노우지/아트지 등</td>
                      </tr>
                      <tr>
                        <td height=20>- 속지인쇄 - 칼라인쇄 또는 흑백인쇄 중 선택</td>
                      </tr>
                      <tr>
                        <td height=20>- 제작크기 - 규격(88x150mm) or 원하는 크기로 제작가능</td>
                      </tr>
                      <tr>
                        <td height=20>- 제본 - 실제본</td>
                      </tr>
                      <tr>
                        <td height=20>- <strong>속지는 1페이지부터 원하는 내용으로 편집/인쇄됩니다.(전체 페이지 독판인쇄)<strong></td>
                      </tr>
                      <tr>
                        <td height=20><strong>- 속지내용은 자료보내주시면 편집해드립니다. (난이도에 따라 무료 or 실비청구)</strong></td>
                      </tr>
                      <tr>
                        <td height=20>- <strong>배송비 무료! (* 모든 견적금액은 부가세별도금액입니다.)</strong></td>
                      </tr>
                      <tr>
<? if($_SESSION['chu1000'] == "printmong"){ ?>
                        <td height=20><font color=red>- 기타 재질 및 사양은 문의주시면 바로 견적내어 드립니다. (<b>Tel. 010-4147-5796 | printmong@daum.net</b>)</font></td>
<?}else{?>
                        <td height=20><font color=red>- 기타 재질 및 사양은 문의주시면 바로 견적내어 드립니다. (<b>Tel. 070-8729-4482 / 010-7588-1808 | 01075881808@daum.net</b>)</font></td>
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
                    </table></td>
                  </tr>
                </TAble>
<!--//가격표--->


<? //include "sample.php"; ?>

<!--<p align=center><img src="myimg/note_price.gif"></p>-->


<!--<img src="img/shouce_110415.gif">-->
<br>
<img src="img/shouce_member_01.gif" width="650">
<br><br>

<!---- 수첩샘플갤러리 본문 시작 ----->
<style>
img {border:none}
</style>
<table cellspacing="1" cellpadding="0" width="95%">
<tr align="center">
  <td><a href="myimg/shouceimg/022.jpg" rel="lightbox[roadtrip]" title="DS청색펄"><img src="myimg/shouceimg/thumb/022.jpg"></a><br>DS청색펄1
  <td><a href="myimg/shouceimg/039.jpg" rel="lightbox[roadtrip]" title="DS청색펄"><img src="myimg/shouceimg/thumb/039.jpg"></a><br>DS청색펄2
  <td><a href="myimg/shouceimg/023.jpg" rel="lightbox[roadtrip]" title="인조가죽1"><img src="myimg/shouceimg/thumb/023.jpg"></a><br>인조가죽1
  <td><a href="myimg/shouceimg/024.jpg" rel="lightbox[roadtrip]" title="DS네이비2"><img src="myimg/shouceimg/thumb/024.jpg"></a><br>DS네이비2
  <td><a href="myimg/shouceimg/025.jpg" rel="lightbox[roadtrip]" title="DS네이비3"><img src="myimg/shouceimg/thumb/025.jpg"></a><br>DS네이비3
<tr align="center">
<tr align="center">
  <td><a href="myimg/shouceimg/026.jpg" rel="lightbox[roadtrip]" title="DS네이비4"><img src="myimg/shouceimg/thumb/026.jpg"></a><br>DS네이비4
  <td><a href="myimg/shouceimg/001.jpg" rel="lightbox[roadtrip]" title="DS검정(곰보1)"><img src="myimg/shouceimg/thumb/001.jpg"></a><br>DS검정(곰보1)
  <td><a href="myimg/shouceimg/002.jpg" rel="lightbox[roadtrip]" title="DS검정(곰보2)"><img src="myimg/shouceimg/thumb/002.jpg"></a><br>DS검정(곰보2)
  <td><a href="myimg/shouceimg/003.jpg" rel="lightbox[roadtrip]" title="DS검정(곰보3)"><img src="myimg/shouceimg/thumb/003.jpg"></a><br>DS검정(곰보3)
  <td><a href="myimg/shouceimg/004.jpg" rel="lightbox[roadtrip]" title="DS곤색1"><img src="myimg/shouceimg/thumb/004.jpg"></a><br>DS곤색1
<tr align="center">
  <td><a href="myimg/shouceimg/005.jpg" rel="lightbox[roadtrip]" title="DS곤색2"><img src="myimg/shouceimg/thumb/005.jpg"></a><br>DS곤색2
  <td><a href="myimg/shouceimg/006.jpg" rel="lightbox[roadtrip]" title="DS곤색3"><img src="myimg/shouceimg/thumb/006.jpg"></a><br>DS곤색3
  <td><a href="myimg/shouceimg/007.jpg" rel="lightbox[roadtrip]" title="DS밤색"><img src="myimg/shouceimg/thumb/007.jpg"></a><br>DS밤색
  <td><a href="myimg/shouceimg/008.jpg" rel="lightbox[roadtrip]" title="DS밤색프린팅1"><img src="myimg/shouceimg/thumb/008.jpg"></a><br>DS밤색프린팅1
  <td><a href="myimg/shouceimg/009.jpg" rel="lightbox[roadtrip]" title="DS분홍색"><img src="myimg/shouceimg/thumb/009.jpg"></a><br>DS분홍색
<tr align="center">
  <td><a href="myimg/shouceimg/010.jpg" rel="lightbox[roadtrip]" title="DS연녹색"><img src="myimg/shouceimg/thumb/010.jpg"></a><br>DS연녹색
  <td><a href="myimg/shouceimg/011.jpg" rel="lightbox[roadtrip]" title="DS검정"><img src="myimg/shouceimg/thumb/011.jpg"></a><br>DS검정
  <td><a href="myimg/shouceimg/012.jpg" rel="lightbox[roadtrip]" title="DS노랑"><img src="myimg/shouceimg/thumb/012.jpg"></a><br>DS노랑
  <td><a href="myimg/shouceimg/013.jpg" rel="lightbox[roadtrip]" title="DS미색"><img src="myimg/shouceimg/thumb/013.jpg"></a><br>DS미색
  <td><a href="myimg/shouceimg/014.jpg" rel="lightbox[roadtrip]" title="DS밤색프린팅2"><img src="myimg/shouceimg/thumb/014.jpg"></a><br>DS밤색프린팅2
<tr align="center">
  <td><a href="myimg/shouceimg/015.jpg" rel="lightbox[roadtrip]" title="DS빨강1"><img src="myimg/shouceimg/thumb/015.jpg"></a><br>DS빨강1
  <td><a href="myimg/shouceimg/019.jpg" rel="lightbox[roadtrip]" title="DS빨강2"><img src="myimg/shouceimg/thumb/019.jpg"></a><br>DS빨강2
  <td><a href="myimg/shouceimg/016.jpg" rel="lightbox[roadtrip]" title="DS연핑크색"><img src="myimg/shouceimg/thumb/016.jpg"></a><br>DS연핑크색
  <td><a href="myimg/shouceimg/017.jpg" rel="lightbox[roadtrip]" title="DS자주색1"><img src="myimg/shouceimg/thumb/017.jpg"></a><br>DS자주색1
  <td><a href="myimg/shouceimg/018.jpg" rel="lightbox[roadtrip]" title="DS자주색2"><img src="myimg/shouceimg/thumb/018.jpg"></a><br>DS자주색2
<tr align="center">
  <td><a href="myimg/shouceimg/020.jpg" rel="lightbox[roadtrip]" title="DS적색프린팅1"><img src="myimg/shouceimg/thumb/020.jpg"></a><br>DS적색프린팅1
  <td><a href="myimg/shouceimg/021.jpg" rel="lightbox[roadtrip]" title="DS적색프린팅2"><img src="myimg/shouceimg/thumb/021.jpg"></a><br>DS적색프린팅2
  <td><a href="myimg/shouceimg/027.jpg" rel="lightbox[roadtrip]" title="심플렉스종이커버1"><img src="myimg/shouceimg/thumb/027.jpg"></a><br>심플렉스종이커버1
  <td><a href="myimg/shouceimg/029.jpg" rel="lightbox[roadtrip]" title="심플렉스종이커버2"><img src="myimg/shouceimg/thumb/029.jpg"></a><br>심플렉스종이커버2
  <td><a href="myimg/shouceimg/034.jpg" rel="lightbox[roadtrip]" title="심플렉스종이커버(화이트)"><img src="myimg/shouceimg/thumb/034.jpg"></a><br>심플렉스종이커버(화이트)
<tr align="center">
  <td><a href="myimg/shouceimg/028.jpg" rel="lightbox[roadtrip]" title="인조가죽2"><img src="myimg/shouceimg/thumb/028.jpg"></a><br>인조가죽2
  <td><a href="myimg/shouceimg/031.jpg" rel="lightbox[roadtrip]" title="검정펄(손톱무늬)"><img src="myimg/shouceimg/thumb/031.jpg"></a><br>검정펄(손톱무늬)
  <td><a href="myimg/shouceimg/032.jpg" rel="lightbox[roadtrip]" title="DS적색프린팅3"><img src="myimg/shouceimg/thumb/032.jpg"></a><br>DS적색프린팅3
  <td><a href="myimg/shouceimg/030.jpg" rel="lightbox[roadtrip]" title="DS네이비5"><img src="myimg/shouceimg/thumb/030.jpg"></a><br>DS네이비5
  <td><a href="myimg/shouceimg/033.jpg" rel="lightbox[roadtrip]" title="DS네이비6"><img src="myimg/shouceimg/thumb/033.jpg"></a><br>DS네이비6
<tr align="center">
  <td><a href="myimg/shouceimg/035-1.jpg" rel="lightbox[roadtrip]" title="DS적색프린팅3(곰보)"><img src="myimg/shouceimg/thumb/035.jpg"></a><br>DS적색프린팅3(곰보)
  <td><a href="myimg/shouceimg/036-1.jpg" rel="lightbox[roadtrip]" title="은펄(손톱무늬)2"><img src="myimg/shouceimg/thumb/036.jpg"></a><br>은펄(손톱무늬)2
  <td><a href="myimg/shouceimg/037-1.jpg" rel="lightbox[roadtrip]" title="심플렉스종이커버(노랑)"><img src="myimg/shouceimg/thumb/037.jpg"></a><br>심플렉스종이커버(노랑)
  <td><a href="myimg/shouceimg/038.jpg" rel="lightbox[roadtrip]" title="종이커버(무광코팅)"><img src="myimg/shouceimg/thumb/038.jpg"></a><br>종이커버(무광코팅)
  <td>
</table>

<!---- 수첩샘플갤러리 본문 끝 // ----->

<br><br>
<img src="img/proa_shouce_member_color.jpg" width="650">
<!--
<img src="img/shouce_100.jpg" width="650">
<img src="img/shouce_101.jpg" width="650">
-->
<br><br><br>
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
