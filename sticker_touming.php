<? include_once "header.php"; ?>
<?
  $leftwidth=150; // 좌측여백
  $tablewidth=270; // 테이블 전체넓이
  $width=80; // 테이블 좌측 넓이
?>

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
	  alert ("수량을 선택하세요.") ;
	  product_form.qty_code.focus () ;
	  return false;
	}
	else if (product_form.design.value == "00")
	{
	   alert ("디자인여부를 선택해주세요.") ;
	   product_form.design.focus () ;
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

<? include "sticker_cata.php"; ?>


     <table border=0 width=655 valign=top cellpadding=0 cellspacing=0>
       <TR><TD background="img/up.gif" width=655 height=36></TR>
       <TR><TD background="img/mu_middle.gif" align=center>
          <img src="img/sticker_touming.gif" name="img">
       <TR><TD background="img/down.gif" width=655 height=14>
       </TD></TR>
     </table>

<FORM id="product_form" name="product_form" method="post" enctype="multipart/form-data" style='margin:0px'>
            <input type=hidden name=paper_code value='투명데드롱'>
            <input type=hidden name=product_num value='1'>
            <input type=hidden name=color_code value='단면'>
            <input type=hidden name=chu1000 value='<?=$chu1000?>'>

  <TAble border=0 width=620 bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr><td align=right colspan=4 height=30><a href="main.htm">메인화면</a> >> <a href="sticker.php?cata=sticker&chu1000=<?=$chu1000?>">스티커</a> >> 투명스티커</b></td></tr>
    <TR>
      <TD width=<?=$leftwidth?>></TD>
      <TD valign=top>  
  <table border=0 width=<?=$tablewidth?> bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr>
       <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>제품분류
       <td bgcolor="ffffff" style="padding-left:5px"><b>투명스티커 (데드롱)</b>
           <input type=hidden name=kind_code value='투명스티커'>

      <tr>
         <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>사이즈</td>
         <td bgcolor="ffffff" style="padding-left:5px">
             <select name="size_code" onChange="javascript:qty_change();">
						   <option value="50x50">50x50mm</option> 	  <option value="80x50">80x50mm</option>      <option value="90x55">90x55mm</option>
							 <option value="90x60">90x60mm</option> 	  <option value="90x70">90x70mm</option>      <option value="90x70">90x70mm</option>
							 <option value="90x80">90x80mm</option> 	  <option value="90x90">90x90mm</option>      <option value="90x100">90x100mm</option>
							 <option value="90x110">90x110mm</option> 	<option value="90x120">90x120mm</option>    <option value="90x130">90x130mm</option>
							 <option value="90x140">90x140mm</option> 	<option value="90x150">90x150mm</option>
						</select>

         <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>제작수량 </td>
           <td bgcolor="ffffff" style="padding-left:5px">
             <select name="qty_code" onChange="javascript:CostChange();cm();">
               <option value="00">:::::선택:::::</option>
						   <option value="1000">1000</option>
						   <option value="2000">2000</option>
						   <option value="3000">3000</option>
						</select> 매

                       <tr> 
                           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>기타</td>
                           <td bgcolor="ffffff" style="padding-left:5px"> <input type=hidden name=design value='무료'><b>디자인비무료 + 택배비착불</b>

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
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>가격
           <td bgcolor="ffffff" style="padding-left:5px"> 
               <input type="text" name="price" value="0" size='7' readonly class='box1' style="border:0; font-weight:bold; color:green; cursor:pointer;">원
  </table>

      </TD>
      <TD width=50>&nbsp;&nbsp;</TD>
      <TD valign=top>

<!--------------------------------- 첨부 메모 테이블 시작 ------------------------------------>
  <TABLE width="370" border="0" cellspacing="1" cellpadding="0" bgcolor="D3D3D3"> <!--- t06 --->
     <tr> 
        <td width=<?=$width?> height="70" bgcolor="FAFAFA" style="padding-left:10px"><li>파일첨부</td>
        <td bgcolor="ffffff">&nbsp;
	          <input type="file" name="upfile" size="25" maxlength='60' style="BORDER-BOTTOM: 1px solid; BORDER-LEFT: 1px solid; BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid;" ><br><br>
		        &nbsp;<b><font color="#CC6600">용량이 큰 파일</font></b>인 경우는
		                                       <br>&nbsp;<? include "email_attach.php";?>으로  보내주세요.
		    </td>
     </tr>
<!--------------------------------- 메모시작 ------------------------------------>
     <tr> 
        <td width=<?=$width?> height=139 bgcolor="FAFAFA" style="padding-left:10px"><li>메모</td>
        <td bgcolor="ffffff">&nbsp; 글자 제한은 100자입니다. ^^<BR>&nbsp;
            <textarea name="memo" rows="5" cols="38"  onChange="CheckStrLen('100',this);" onKeyUp="CheckStrLen('100',this);"></textarea>
        </td>
  </TABLE> <!--- t06 --->
<!--------------------------------- 첨부 메모 테이블끝 ------------------------------------>
     
      </TD>
     </TR>
   </TAble>
<p align=center><input type="submit" value="주문하기" onClick="return ShowProgress();" style="width:120px;height:30px;"></p>

</FORM>


<!---// 내용시작끝 ------->

           </Td>
         </tr>
       </table>    
    </TD>


<!--------------------------------- 가격계산 ------------------------------------>

<SCRIPT LANGUAGE="JavaScript">
<!--
function qty_change()
{
  document.product_form.qty_code.value = "00";
}

function CostChange()  // ★★★★ 가격계산 ★★★★
{
//  subtitle	= document.product_form.product_num.value;   // 건수
  size_code	= document.product_form.size_code.value;
  qty_code	= document.product_form.qty_code.value;

  <?if($_SESSION['chu1000'] == "printmong" || $_SESSION['chu1000'] == "hunminprint"){?>
     $add = 7000;
  <?}else{?>
     $add = 0;
  <?}?>

     if(size_code == "50x50") {
		   if(qty_code == 1000){document.product_form.price.value = 21600+20000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 36000+35000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 54000+50000 + $add}
      }
     else if(size_code == "80x50") {
		   if(qty_code == 1000){document.product_form.price.value = 21000+20000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 43000+35000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 64000+50000 + $add}
      } 
     else if(size_code == "90x55") {
		   if(qty_code == 1000){document.product_form.price.value = 26000+20000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 52000+35000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 78000+50000 + $add}
      } 
     else if(size_code == "90x60") {
		   if(qty_code == 1000){document.product_form.price.value = 28000+20000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 56000+35000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 84000+50000 + $add}
      } 
     else if(size_code == "90x70") {
		   if(qty_code == 1000){document.product_form.price.value = 32000+20000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 64000+35000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 96000+50000 + $add}
      } 
     else if(size_code == "90x80") {
		   if(qty_code == 1000){document.product_form.price.value = 36000+20000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 72000+35000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 108000+50000 + $add}
      }
     else if(size_code == "90x90") {
		   if(qty_code == 1000){document.product_form.price.value = 40000+20000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 72000+35000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 108000+50000 + $add}
      }
     else if(size_code == "90x100") {
		   if(qty_code == 1000){document.product_form.price.value = 44000+20000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 77000+35000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 115000+50000 + $add}
      }
     else if(size_code == "90x110") {
		   if(qty_code == 1000){document.product_form.price.value = 48000+20000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 84000+35000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 126000+50000 + $add}
      }
     else if(size_code == "90x120") {
		   if(qty_code == 1000){document.product_form.price.value = 52000+20000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 91000+35000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 136000+50000 + $add}
      }
     else if(size_code == "90x130") {
		   if(qty_code == 1000){document.product_form.price.value = 56000+20000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 98000+35000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 147000+50000 + $add}
      }
     else if(size_code == "90x140") {
		   if(qty_code == 1000){document.product_form.price.value = 60000+20000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 105000+35000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 157000+50000 + $add}
      }
     else if(size_code == "90x150") {
		   if(qty_code == 1000){document.product_form.price.value = 64000+20000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 122000+35000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 168000+50000 + $add}
      }
   } // function

//-->
</SCRIPT>

<? include_once "footer.php";?>
