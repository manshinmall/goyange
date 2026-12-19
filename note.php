<? include_once "header_note.php"; ?>
<?
  $leftwidth=150; // 좌측여백
  $tablewidth=420; // 테이블 전체넓이
  $width=150; // 테이블 좌측 넓이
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

<!----------- Samplefive 효과주기 -------->
<script language="JavaScript1.2">

//Highlight image script- By Dynamic Drive
//For full source code and more DHTML scripts, visit http://www.dynamicdrive.com
//This credit MUST stay intact for use

function makevisible(cur,which){
strength=(which==0)? 1 : 0.6

if (cur.style.MozOpacity)
cur.style.MozOpacity=strength
else if (cur.filters)
cur.filters.alpha.opacity=strength*100
}

</script>
<!---------// Samplefive 효과주기 -------->

<!---- 탑바 ----->
<style type="text/css">

#topbar{
position:absolute;
border: 3px solid lightgrey;
padding: 2px;
background-color: white;
width: 135px;
visibility: hidden;
z-index: 100;
}

</style>

<script type="text/javascript">
var persistclose=0 //set to 0 or 1. 1 means once the bar is manually closed, it will remain closed for browser session
var startX = 965 //set x offset of bar in pixels
var startY = 180 //set y offset of bar in pixels
var verticalpos="fromtop" //enter "fromtop" or "frombottom"

function iecompattest(){
return (document.compatMode && document.compatMode!="BackCompat")? document.documentElement : document.body
}

function get_cookie(Name) {
var search = Name + "="
var returnvalue = "";
if (document.cookie.length > 0) {
offset = document.cookie.indexOf(search)
if (offset != -1) {
offset += search.length
end = document.cookie.indexOf(";", offset);
if (end == -1) end = document.cookie.length;
returnvalue=unescape(document.cookie.substring(offset, end))
}
}
return returnvalue;
}

function closebar(){
if (persistclose)
document.cookie="remainclosed=1"
document.getElementById("topbar").style.visibility="hidden"
}

function staticbar(){
	barheight=document.getElementById("topbar").offsetHeight
	var ns = (navigator.appName.indexOf("Netscape") != -1) || window.opera;
	var d = document;
	function ml(id){
		var el=d.getElementById(id);
		if (!persistclose || persistclose && get_cookie("remainclosed")=="")
		el.style.visibility="visible"
		if(d.layers)el.style=el;
		el.sP=function(x,y){this.style.left=x+"px";this.style.top=y+"px";};
		el.x = startX;
		if (verticalpos=="fromtop")
		el.y = startY;
		else{
		el.y = ns ? pageYOffset + innerHeight : iecompattest().scrollTop + iecompattest().clientHeight;
		el.y -= startY;
		}
		return el;
	}
	window.stayTopLeft=function(){
		if (verticalpos=="fromtop"){
		var pY = ns ? pageYOffset : iecompattest().scrollTop;
		ftlObj.y += (pY + startY - ftlObj.y)/8;
		}
		else{
		var pY = ns ? pageYOffset + innerHeight - barheight: iecompattest().scrollTop + iecompattest().clientHeight - barheight;
		ftlObj.y += (pY - startY - ftlObj.y)/8;
		}
		ftlObj.sP(ftlObj.x, ftlObj.y);
		setTimeout("stayTopLeft()", 10);
	}
	ftlObj = ml("topbar");
	stayTopLeft();
}

if (window.addEventListener)
window.addEventListener("load", staticbar, false)
else if (window.attachEvent)
window.attachEvent("onload", staticbar)
else if (document.getElementById)
window.onload=staticbar
</script>

<div id="topbar">
<table cellpadding='5'>
<tr><td><a href="#noteprice">노트 가격표 보기</a></td></tr>
<tr><td><a href="#notesample">노트표지 샘플보기</a></td></tr>
<tr><td><a href="#move">노트속지 샘플보기</a></td></tr>
<tr><td><a href="#movetop">맨위로 이동</a></td></tr>
<!--<tr><td><a href="" onClick="closebar(); return false"><img src="myimg/close.gif" border="0" /></a></td></tr>-->
</table>
</div>

<!-----// 탑바 ------->

<div id="Layer199" style="position:absolute;top:580px;left:717px;width:330px;height:300px;z-index:1;">
<!--<img src="img/proa_note_namecardfree.gif" border="0">-->
</div>


<!--- 내용시작 ------->
<!--테이블시작-->
  <TAble border=0 width=1024 bordercolor=#fgfgfg cellspacing='0' cellpadding='0' align=left>
    <TR>
      <TD width=60></TD>
      <TD valign=top>
<!--테이블1-->
<table><tr><td><img src="img/proa_note2_01.gif" name="movetop"></table>

<table>
  <tr><td>&nbsp;&nbsp;
    <a class="samplefive"><img src="myimg/proa_note_samplebanner_01.jpg" border="0" style="filter:alpha(opacity=50);-moz-opacity:0.6" onMouseover="makevisible(this,0)" onMouseout="makevisible(this,1)"></a>
    <a class="samplefive"><img src="myimg/proa_note_samplebanner_02.jpg" border="0" style="filter:alpha(opacity=50);-moz-opacity:0.6" onMouseover="makevisible(this,0)" onMouseout="makevisible(this,1)"></a>
    <a class="samplefive"><img src="myimg/proa_note_samplebanner_03.jpg" border="0" style="filter:alpha(opacity=50);-moz-opacity:0.6" onMouseover="makevisible(this,0)" onMouseout="makevisible(this,1)"></a>
    <a class="samplefive"><img src="myimg/proa_note_samplebanner_04.jpg" border="0" style="filter:alpha(opacity=50);-moz-opacity:0.6" onMouseover="makevisible(this,0)" onMouseout="makevisible(this,1)"></a>
    <a class="samplefive"><img src="myimg/proa_note_samplebanner_05.jpg" border="0" style="filter:alpha(opacity=50);-moz-opacity:0.6" onMouseover="makevisible(this,0)" onMouseout="makevisible(this,1)"></a>
</table>
<!--//테이블1-->

    <TR>
      <TD width=60></TD>
      <TD valign=top>








    <TR>
      <TD width=60></TD>
      <TD valign=top>

<!--테이블3-->
<table><tr><td>
<!--가격표--->
<a name='noteprice'></a>
     <TAble border=0 width=850 valign=top cellpadding=0 cellspacing=0 align=left>
      <TR><TD>

<? if($_SESSION['chu1000'] == "printmong"){
      $ttel = "010-4147-5796";
      $eemail = "printmong@hanmail.net";
   } else if($_SESSION['chu1000'] == "hunminprint"){
      $ttel = "010-9782-2378";
      $eemail = "ahn4462@naver.com";
   }else{
      $ttel = "070-8729-4482 / 010-7588-1808";
      $eemail = "01075881808@hanmail.net";     
   }
?>

<table width='100%' cellpadding="0" cellspacing="0" align=left>
                      <tr>
                        <td height=20><b>[16절노트]</b></td>
                      </tr>
                      <tr>
                        <td height=20>- 표지 - <b>200g아트지<b> / 속지 - 80g모조지 / 제본 - 최고급무선제본</td>
                      </tr>
                      <tr>
                        <td height=20>- 표지는 기본으로 바깥면 1/4면만 칼라인쇄됩니다. (표지안쪽면 3,4면 인쇄 시 추가비용 발생합니다.)</td>
                      </tr>
                      <tr>
                        <td height=20>- 저렴한 가격 / 최고의 품질 <strong>디자인비 무료!</strong></td>
                      </tr>
                      <tr>
                        <td height=20><strong>- 속지는 원하는 내용대로 무료로 디자인해드립니다.</strong></td>
                      </tr>
                      <tr>
                        <td height=20><strong>- 주문접수이메일 : <?=$eemail?></strong> (이메일로 보내주시면 더욱 접수가 빠릅니다.)</td>
                      </tr>
                      <tr>
                        <td height=20><font color=red>- 기타 재질 및 사양은 문의주시면 바로 견적내어 드립니다. (<b>Tel. <?=$ttel?> | <?=$eemail?></b>)</font></td>
                      </tr>
                      <tr>
                        <td height=20>- 디자인편집은 계약금 30,000원 입금확인 후 진행되며, 시안 확정 후 잔금 완납 후 인쇄작업진행됩니다.
<? if($_SESSION['chu1000'] == "printmong"){ ?>
<b>( 농협 173364-52-057627 김태호 )</b>
<?} else if($_SESSION['chu1000'] == "hunminprint"){ ?>
<b>( 국민은행 052302-04-098730 안경미 )</b>
<?}else{?>
<b>( 국민은행 625-21-0410-098 김정호 )</b>
<?}?>
                        </td>
                      </tr>
                      <tr>
                        <td height=20>- 1천부까지는 표지양면 무광코팅 무료로 해드립니다. (단, 코팅과정에서 몇 십 부 정도 Loss가 발생할 수 있습니다.)</td>
                      </tr>
<tr><td height=5></td></tr>
                      <tr>
                        <td height=20><img src="img/shinyongcard.jpg"></td>
                      </tr>  
<tr><td height=5></td></tr>
<tr><td>
<? if($_SESSION['chu1000'] == "printmong"){ ?>
  <table><tr><td><img src="myimg/proa_note_emailbanker_printmong.gif"></table>
<?} else if($_SESSION['chu1000'] == "hunminprint"){ ?>
  <table><tr><td><img src="myimg/proa_note_emailbanker_hunminprint.gif"></table>
<?}else{?>
  <table><tr><td><img src="myimg/proa_note_emailbanker.gif"></table>
<?}?>  
</td></tr>
</table><br></td></tr>
                  <tr>
                    <td align="center">

<table width="100%"  height="200" cellpadding="0" cellspacing="1">
                      <tr>
                        <td width="104" align="center" bgcolor="#D2D2D2"></td>
                        <td colspan="2" align="center" bgcolor="#D2D2D2"><strong>속지 32페이지 </strong></td>
                        <td colspan="2" align="center" bgcolor="#D2D2D2"><strong>속지 40페이지 </strong></td>
                        <td colspan="2" align="center" bgcolor="#D2D2D2"><strong>속지 48페이지 </strong></td>
                      </tr>
                      <tr>
                        <td align="center" bgcolor="#E6E6E6"></td>
                        <td align="center" bgcolor="#E6E6E6"><strong>무지노트 </strong></td>
                        <td align="center" bgcolor="#E6E6E6"><strong>속지흑백인쇄 </strong></td>
                        <td align="center" bgcolor="#E6E6E6"><strong>무지노트 </strong></td>
                        <td align="center" bgcolor="#E6E6E6"><strong>속지흑백인쇄 </strong></td>
                        <td align="center" bgcolor="#E6E6E6"><strong>무지노트 </strong></td>
                        <td align="center" bgcolor="#E6E6E6"><strong>속지흑백인쇄 </strong></td>
                      </tr>
<? if($_SESSION['chu1000'] == "printmong" || $_SESSION['chu1000'] == "hunminprint"){?>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">200권 </span></td>
                        <td align="right" class="tdbr2">205,000 </td> <!--- 3만원 DC--->
                        <td align="right" class="tdbr2">230,000 </td>
                        <td align="right" class="tdbr2">220,000 </td>
                        <td align="right" class="tdbr2">240,000 </td>
                        <td align="right" class="tdbr2">230,000 </td>
                        <td align="right" class="tdbr2">250,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">300권 </span></td>
                        <td align="right" class="tdbr2">270,000 </td> <!--- 3만원 DC--->
                        <td align="right" class="tdbr2">300,000 </td>
                        <td align="right" class="tdbr2">285,000 </td>
                        <td align="right" class="tdbr2">330,000 </td>
                        <td align="right" class="tdbr2">300,000 </td>
                        <td align="right" class="tdbr2">340,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">500권 </span></td>
                        <td align="right" class="tdbr2">340,000 </td> <!--- 3만원 DC--->
                        <td align="right" class="tdbr2">390,000 </td>
                        <td align="right" class="tdbr2">350,000 </td>
                        <td align="right" class="tdbr2">420,000 </td>
                        <td align="right" class="tdbr2">370,000 </td>
                        <td align="right" class="tdbr2">440,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">1000권</span> </td>
                        <td align="right" class="tdbr2">410,000</td>
                        <td align="right" class="tdbr2">470,000</td>
                        <td align="right" class="tdbr2">430,000</td>
                        <td align="right" class="tdbr2">520,000</td>
                        <td align="right" class="tdbr2">460,000</td>
                        <td align="right" class="tdbr2">550,000</td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">2000권</span> </td>
                        <td align="right" class="tdbr2">590,000</td>
                        <td align="right" class="tdbr2">700,000</td>
                        <td align="right" class="tdbr2">650,000</td>
                        <td align="right" class="tdbr2">770,000</td>
                        <td align="right" class="tdbr2">700,000</td>
                        <td align="right" class="tdbr2">850,000</td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">3000권 </span></td>
                        <td align="right" class="tdbr2">780,000</td>
                        <td align="right" class="tdbr2">960,000</td>
                        <td align="right" class="tdbr2">860,000</td>
                        <td align="right" class="tdbr2">1,060,000</td>
                        <td align="right" class="tdbr2">940,000</td>
                        <td align="right" class="tdbr2">1,150,000</td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">4000권</span> </td>
                        <td align="right" class="tdbr2">960,000</td>
                        <td align="right" class="tdbr2">1,160,000</td>
                        <td align="right" class="tdbr2">1,070,000</td>
                        <td align="right" class="tdbr2">1,300,000</td>
                        <td align="right" class="tdbr2">1,170,000</td>
                        <td align="right" class="tdbr2">1,450,000</td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">5000권 </span></td>
                        <td align="right" class="tdbr2">1,147,000</td>
                        <td align="right" class="tdbr2">1,430,000</td>
                        <td align="right" class="tdbr2">1,330,000</td>
                        <td align="right" class="tdbr2">1,620,000</td>
                        <td align="right" class="tdbr2">1,460,000</td>
                        <td align="right" class="tdbr2">1,800,000</td>
                      </tr>
<?}else{?>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">200권 </span></td>
                        <td align="right" class="tdbr2">175,000 </td> <!--- 3만원 DC--->
                        <td align="right" class="tdbr2">200,000 </td>
                        <td align="right" class="tdbr2">190,000 </td>
                        <td align="right" class="tdbr2">210,000 </td>
                        <td align="right" class="tdbr2">200,000 </td>
                        <td align="right" class="tdbr2">220,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">300권 </span></td>
                        <td align="right" class="tdbr2">230,000 </td> <!--- 3만원 DC--->
                        <td align="right" class="tdbr2">260,000 </td>
                        <td align="right" class="tdbr2">250,000 </td>
                        <td align="right" class="tdbr2">280,000 </td>
                        <td align="right" class="tdbr2">260,000 </td>
                        <td align="right" class="tdbr2">290,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">500권 </span></td>
                        <td align="right" class="tdbr2">300,000 </td> <!--- 3만원 DC--->
                        <td align="right" class="tdbr2">330,000 </td>
                        <td align="right" class="tdbr2">310,000 </td>
                        <td align="right" class="tdbr2">350,000 </td>
                        <td align="right" class="tdbr2">320,000 </td>
                        <td align="right" class="tdbr2">370,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">1000권</span> </td>
                        <td align="right" class="tdbr2">370,000</td>
                        <td align="right" class="tdbr2">420,000</td>
                        <td align="right" class="tdbr2">390,000</td>
                        <td align="right" class="tdbr2">450,000</td>
                        <td align="right" class="tdbr2">410,000</td>
                        <td align="right" class="tdbr2">480,000</td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">2000권</span> </td>
                        <td align="right" class="tdbr2">540,000</td>
                        <td align="right" class="tdbr2">630,000</td>
                        <td align="right" class="tdbr2">590,000</td>
                        <td align="right" class="tdbr2">710,000</td>
                        <td align="right" class="tdbr2">630,000</td>
                        <td align="right" class="tdbr2">760,000</td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">3000권 </span></td>
                        <td align="right" class="tdbr2">740,000</td>
                        <td align="right" class="tdbr2">870,000</td>
                        <td align="right" class="tdbr2">810,000</td>
                        <td align="right" class="tdbr2">960,000</td>
                        <td align="right" class="tdbr2">870,000</td>
                        <td align="right" class="tdbr2">1,060,000</td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">4000권</span> </td>
                        <td align="right" class="tdbr2">950,000</td>
                        <td align="right" class="tdbr2">1,120,000</td>
                        <td align="right" class="tdbr2">1,040,000</td>
                        <td align="right" class="tdbr2">1,270,000</td>
                        <td align="right" class="tdbr2">1,130,000</td>
                        <td align="right" class="tdbr2">1,370,000</td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">5000권 </span></td>
                        <td align="right" class="tdbr2">1,117,000</td>
                        <td align="right" class="tdbr2">1,400,000</td>
                        <td align="right" class="tdbr2">1,300,000</td>
                        <td align="right" class="tdbr2">1,590,000</td>
                        <td align="right" class="tdbr2">1,430,000</td>
                        <td align="right" class="tdbr2">1,770,000</td>
                      </tr>
<?}?>
</table></td>
                  </tr>
                  <tr>
                    <td align="center">&nbsp;</td>
                  </tr>
                  <tr>
                    <td align="center">

<table width="100%" height="200" cellpadding="0" cellspacing="1">
                      <tr>
                        <td width="104" align="center" bgcolor="#D2D2D2"></td>
                        <td colspan="2" align="center" bgcolor="#D2D2D2"><strong>속지 64페이지 </strong></td>
                        <td colspan="2" align="center" bgcolor="#D2D2D2"><strong>속지 80페이지 </strong></td>
                        <td colspan="2" align="center" bgcolor="#D2D2D2"><strong>속지 100페이지 </strong></td>
                      </tr>
                      <tr>
                        <td align="center" bgcolor="#E6E6E6"></td>
                        <td align="center" bgcolor="#E6E6E6"><strong>무지노트 </strong></td>
                        <td align="center" bgcolor="#E6E6E6"><strong>속지흑백인쇄 </strong></td>
                        <td align="center" bgcolor="#E6E6E6"><strong>무지노트 </strong></td>
                        <td align="center" bgcolor="#E6E6E6"><strong>속지흑백인쇄 </strong></td>
                        <td align="center" bgcolor="#E6E6E6"><strong>무지노트 </strong></td>
                        <td align="center" bgcolor="#E6E6E6"><strong>속지흑백인쇄 </strong></td>
                      </tr>
<? if($_SESSION['chu1000'] == "printmong" || $_SESSION['chu1000'] == "hunminprint"){?>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">200권 </span></td>
                        <td align="right" class="tdbr2">240,000 </td>
                        <td align="right" class="tdbr2">275,000 </td>
                        <td align="right" class="tdbr2">255,000 </td>
                        <td align="right" class="tdbr2">285,000 </td>
                        <td align="right" class="tdbr2">256,000 </td>
                        <td align="right" class="tdbr2">300,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">300권 </span></td>
                        <td align="right" class="tdbr2">330,000 </td>
                        <td align="right" class="tdbr2">380,000 </td>
                        <td align="right" class="tdbr2">350,000 </td>
                        <td align="right" class="tdbr2">410,000 </td>
                        <td align="right" class="tdbr2">375,000 </td>
                        <td align="right" class="tdbr2">450,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">500권 </span></td>
                        <td align="right" class="tdbr2">420,000 </td>
                        <td align="right" class="tdbr2">490,000 </td>
                        <td align="right" class="tdbr2">450,000 </td>
                        <td align="right" class="tdbr2">540,000 </td>
                        <td align="right" class="tdbr2">500,000 </td>
                        <td align="right" class="tdbr2">610,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">1000권</span> </td>
                        <td align="right" class="tdbr2">540,000</td>
                        <td align="right" class="tdbr2">650,000</td>
                        <td align="right" class="tdbr2">600,000</td>
                        <td align="right" class="tdbr2">750,000</td>
                        <td align="right" class="tdbr2">680,000</td>
                        <td align="right" class="tdbr2">850,000</td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">2000권</span> </td>
                        <td align="right" class="tdbr2">860,000</td>
                        <td align="right" class="tdbr2">1,050,000</td>
                        <td align="right" class="tdbr2">960,000</td>
                        <td align="right" class="tdbr2">1,220,000</td>
                        <td align="right" class="tdbr2">1,120,000</td>
                        <td align="right" class="tdbr2">1,420,000</td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">3000권</span> </td>
                        <td align="right" class="tdbr2">1,170,000</td>
                        <td align="right" class="tdbr2">1,450,000</td>
                        <td align="right" class="tdbr2">1,330,000</td>
                        <td align="right" class="tdbr2">1,690,000</td>
                        <td align="right" class="tdbr2">1,570,000</td>
                        <td align="right" class="tdbr2">1,990,000</td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">4000권 </span></td>
                        <td align="right" class="tdbr2">1,490,000</td>
                        <td align="right" class="tdbr2">1,850,000</td>
                        <td align="right" class="tdbr2">1,600,000</td>
                        <td align="right" class="tdbr2">2,170,000</td>
                        <td align="right" class="tdbr2">2,010,000</td>
                        <td align="right" class="tdbr2">2,580,000</td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">5000권</span> </td>
                        <td align="right" class="tdbr2">1,850,000</td>
                        <td align="right" class="tdbr2">2,290,000</td>
                        <td align="right" class="tdbr2">2,110,000</td>
                        <td align="right" class="tdbr2">2,680,000</td>
                        <td align="right" class="tdbr2">2,510,000</td>
                        <td align="right" class="tdbr2">3,200,000</td>
                      </tr>
<?}else{?>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">200권 </span></td>
                        <td align="right" class="tdbr2">210,000 </td>
                        <td align="right" class="tdbr2">235,000 </td>
                        <td align="right" class="tdbr2">225,000 </td>
                        <td align="right" class="tdbr2">255,000 </td>
                        <td align="right" class="tdbr2">236,000 </td>
                        <td align="right" class="tdbr2">270,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">300권 </span></td>
                        <td align="right" class="tdbr2">280,000 </td>
                        <td align="right" class="tdbr2">310,000 </td>
                        <td align="right" class="tdbr2">300,000 </td>
                        <td align="right" class="tdbr2">340,000 </td>
                        <td align="right" class="tdbr2">330,000 </td>
                        <td align="right" class="tdbr2">400,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">500권 </span></td>
                        <td align="right" class="tdbr2">350,000 </td>
                        <td align="right" class="tdbr2">400,000 </td>
                        <td align="right" class="tdbr2">370,000 </td>
                        <td align="right" class="tdbr2">440,000 </td>
                        <td align="right" class="tdbr2">440,000 </td>
                        <td align="right" class="tdbr2">540,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">1000권</span> </td>
                        <td align="right" class="tdbr2">480,000</td>
                        <td align="right" class="tdbr2">570,000</td>
                        <td align="right" class="tdbr2">530,000</td>
                        <td align="right" class="tdbr2">640,000</td>
                        <td align="right" class="tdbr2">600,000</td>
                        <td align="right" class="tdbr2">740,000</td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">2000권</span> </td>
                        <td align="right" class="tdbr2">770,000</td>
                        <td align="right" class="tdbr2">940,000</td>
                        <td align="right" class="tdbr2">860,000</td>
                        <td align="right" class="tdbr2">1,070,000</td>
                        <td align="right" class="tdbr2">1,090,000</td>
                        <td align="right" class="tdbr2">1,390,000</td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">3000권</span> </td>
                        <td align="right" class="tdbr2">1,080,000</td>
                        <td align="right" class="tdbr2">1.320.000</td>
                        <td align="right" class="tdbr2">1,210,000</td>
                        <td align="right" class="tdbr2">1,520,000</td>
                        <td align="right" class="tdbr2">1,540,000</td>
                        <td align="right" class="tdbr2">1,960,000</td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">4000권 </span></td>
                        <td align="right" class="tdbr2">1,400,000</td>
                        <td align="right" class="tdbr2">1,730,000</td>
                        <td align="right" class="tdbr2">1,580,000</td>
                        <td align="right" class="tdbr2">1,940,000</td>
                        <td align="right" class="tdbr2">1,980,000</td>
                        <td align="right" class="tdbr2">2,550,000</td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">5000권</span> </td>
                        <td align="right" class="tdbr2">1,820,000</td>
                        <td align="right" class="tdbr2">2,260,000</td>
                        <td align="right" class="tdbr2">2,080,000</td>
                        <td align="right" class="tdbr2">2,650,000</td>
                        <td align="right" class="tdbr2">2,480,000</td>
                        <td align="right" class="tdbr2">3,170,000</td>
                      </tr>
<?}?>
</table></td>
                  </tr>
                  <tr>
                    <td height=5></td>
                  </tr>
                  <tr>
                    <td align="center">
<table cellspacing="1" cellpadding="0" width="95%">
                      <tr>
                        <td align="right" >※세금계산서발행시 부가세별도 / 배송비별도</td>
                      </tr>
</table></td>
                  </tr>
</TAble>


<!--//가격표--->
</table>
<!--//테이블3-->

    <TR>
      <TD width=60></TD>
      <TD valign=top>

<!--테이블4-->
<table><tr><td>
<img src="img/proa_note_banner_02.gif">
</table>
<!--//테이블4-->

    <TR>
      <TD width=60></TD>
      <TD valign=top>

<!--테이블5-->
<table><tr><td>
<? include "sample_note.php"; ?>
</table>
<!--//테이블5-->

<!--테이블6-->
<table><tr><td>
<? include "sample_note_sokji.php"; ?>
</table>
<!--//테이블6-->

    <TR>
      <TD width=60></TD>
      <TD valign=top>

<!--테이블6-->
<table><tr><td>
<!-------- 간편문의 내용
<br><br>
<table width="850" style="border:5px solid #009900" cellspacing="1" cellpadding="1" onMouseOver="this.style.backgroundColor=''" onMouseOut="this.style.backgroundColor='#EEF6DD'">
  <tr><td height="5"></td></tr>
  <tr><td align="center"><INPUT TYPE="button" VALUE="간편 견적 문의" style="font-weight:bold; color:white; font-size:14px; width:190px;height:35px;border:4px solid #66CC33;background-color:#336600;"></td></tr>
  <tr><td height="5"></td></tr>
  <tr><td>

<div class="m-panel-box"><h3>간편 견적 문의</h3><FORM class="m-est" name=frm action='estimate_post.php?cata=note' method='post' onsubmit="return kim();" onKeyUp="highlight(event)" onClick="highlight(event)">
 <input type="hidden" name="name" value="노트">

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
</table>
<!--//테이블6-->

  </td></tr></TAble> <!--테이블시작-->







</TD> <!-- header_note에서--->

<!--------------------------------- 가격계산 ------------------------------------>

<SCRIPT LANGUAGE="JavaScript">
<!--
function CostChange()  // ★★★★ 가격계산 ★★★★
{
  size_code	= document.product_form.size_code.value;
  qty_code	= document.product_form.qty_code.value;

 if(size_code == "16절(32P)") {
  if(qty_code == "500"){document.product_form.price.value = 340000 }
  if(qty_code == "1000"){document.product_form.price.value = 410000 }
  if(qty_code == "2000"){document.product_form.price.value = 590000 }
  if(qty_code == "3000"){document.product_form.price.value = 780000 }
  if(qty_code == "4000"){document.product_form.price.value = 960000 }
  if(qty_code == "5000"){document.product_form.price.value = 1200000 }
 } else if(size_code == "16절(40P)") {
  if(qty_code == "500"){document.product_form.price.value = 350000 }
  if(qty_code == "1000"){document.product_form.price.value = 430000 }
  if(qty_code == "2000"){document.product_form.price.value = 650000 }
  if(qty_code == "3000"){document.product_form.price.value = 860000 }
  if(qty_code == "4000"){document.product_form.price.value = 1070000 }
  if(qty_code == "5000"){document.product_form.price.value = 1330000 }
 }
} // function

//-->
</SCRIPT>


<? include_once "footer.php";?>
