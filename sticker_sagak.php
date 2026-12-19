<? include_once "header.php"; ?>
<div class="m-shop-head"><div><h1>사각형스티커</h1><p>사각 모양 · 칼선 맞춤 제작</p></div><div class="m-crumb"><a href="main.htm?chu1000=<?=$chu1000?>">HOME</a> &gt; 사각형스티커</div></div>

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
	if (product_form.kind_code.value == "null"){ 
	  alert ("재질을 선택하세요.") ;
	  product_form.kind_code.focus () ;
	  return false;
	}
	else if (product_form.size_code.value == "null"){
	  alert ("사이즈를 선택하세요.") ;
	  product_form.size_code.focus () ;
	  return false;
	}
	else if (product_form.color_code.value == "0"){
	  alert ("단면/양면을 선택하세요.") ;
	  product_form.color_code.focus () ;
	  return false;
	}
	else if (product_form.qty_code.value == "0")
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
          <img src="img/sticker_sagak.gif" name="img">
       <TR><TD background="img/down.gif" width=655 height=14>
       </TD></TR>
     </table>

<FORM id="product_form" name="product_form" method="post" enctype="multipart/form-data" style='margin:0px'>
            <input type=hidden name=paper_code value='90아트'>
            <input type=hidden name=product_num value='1'>
            <input type=hidden name=chu1000 value='<?=$chu1000?>'>

  <TAble border=0 width=620 bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr><td align=right colspan=4 height=30><a href="main.htm">메인화면</a> >> <a href="sticker.php?cata=sticker&chu1000=<?=$chu1000?>">스티커</a> >> 사각스티커</b></td></tr>
    <TR>
      <TD width=<?=$leftwidth?>></TD>
      <TD valign=top>  
  <table border=0 width=<?=$tablewidth?> bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr>
       <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>제품분류  
       <td bgcolor="ffffff" style="padding-left:5px">
							<select name="kind_code" onChange="javascript:size_change();yangdan_change();qty_change();CostChange();chImg();cm();">
          		  <option value="null" selected>:::::선택하세요:::::</option>
          			<option value="일반사각Sticker">일반사각스티커</option>
          			<option value="도무송스티커">도무송사각스티커</option>
<script>
 function chImg(){
  if(document.product_form.kind_code.value == "일반사각Sticker") {document.images.img.src = "img/sticker_ilbansagak.gif" ; }
  else if(document.product_form.kind_code.value == "도무송스티커") {document.images.img.src = "img/sticker_domusongsagak.gif" ; }
  else if(document.product_form.kind_code.value == "null") {document.images.img.src = "img/sticker_sagak.gif" ; }
  }
</script>
              </select>
      <tr>
         <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>사이즈</td>
         <td bgcolor="ffffff" style="padding-left:5px">
							<select name="size_code" onChange="javascript:yangdan_change();qty_change();CostChange();cm();">
							    <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function size_change(){													  
														   if(document.product_form.kind_code.value == "일반사각Sticker")
														   {
															    document.product_form.size_code.options[0].value = "50x40";		document.product_form.size_code.options[0].text  = "50x40mm";
															    document.product_form.size_code.options[1].value = "90x55";		document.product_form.size_code.options[1].text  = "90x55mm";
															    document.product_form.size_code.options[2].value = "90x60";		document.product_form.size_code.options[2].text  = "90x60mm";
															    document.product_form.size_code.options[3].value = "90x70";		document.product_form.size_code.options[3].text  = "90x70mm";
															    document.product_form.size_code.options[4].value = "90x80";		document.product_form.size_code.options[4].text  = "90x80mm";
															    document.product_form.size_code.options[5].value = "90x90";		document.product_form.size_code.options[5].text  = "90x90mm";
															    document.product_form.size_code.options[6].value = "90x100";	document.product_form.size_code.options[6].text  = "90x100mm";
															    document.product_form.size_code.options[7].value = "90x110";	document.product_form.size_code.options[7].text  = "90x110mm";
															    document.product_form.size_code.options[8].value = "90x120";	document.product_form.size_code.options[8].text  = "90x120mm";
															    document.product_form.size_code.options[9].value = "90x130";	document.product_form.size_code.options[9].text  = "90x130mm";
															    document.product_form.size_code.options[10].value = "90x140";	document.product_form.size_code.options[10].text  = "90x140mm";
															    document.product_form.size_code.options[11].value = "90x150";	document.product_form.size_code.options[11].text  = "90x150mm";
															    document.product_form.size_code.options[12].value = "null";	document.product_form.size_code.options[12].text  = "-------------";
															    document.product_form.size_code.options[13].value = "null";	document.product_form.size_code.options[13].text  = "-------------";
															    document.product_form.size_code.options[14].value = "null";	document.product_form.size_code.options[14].text  = "-------------";
															    document.product_form.size_code.options[15].value = "null";	document.product_form.size_code.options[15].text  = "-------------";
															    document.product_form.size_code.options[16].value = "null";	document.product_form.size_code.options[16].text  = "-------------";
															    document.product_form.size_code.options[17].value = "null";	document.product_form.size_code.options[17].text  = "-------------";
															    document.product_form.size_code.options[18].value = "null";	document.product_form.size_code.options[18].text  = "-------------";
															    document.product_form.size_code.options[19].value = "null";	document.product_form.size_code.options[19].text  = "-------------";
															    document.product_form.size_code.options[20].value = "null";	document.product_form.size_code.options[20].text  = "-------------";
															    document.product_form.size_code.options[21].value = "null";	document.product_form.size_code.options[21].text  = "-------------";
															    document.product_form.size_code.options[22].value = "null";	document.product_form.size_code.options[22].text  = "-------------";
															    document.product_form.size_code.options[23].value = "null";	document.product_form.size_code.options[23].text  = "-------------";
															    document.product_form.size_code.options[24].value = "null";	document.product_form.size_code.options[24].text  = "-------------";
															    document.product_form.size_code.options[25].value = "null";	document.product_form.size_code.options[25].text  = "-------------";
															    document.product_form.size_code.options[26].value = "null";	document.product_form.size_code.options[26].text  = "-------------";
															    document.product_form.size_code.options[27].value = "null";	document.product_form.size_code.options[27].text  = "-------------";
															    document.product_form.size_code.options[28].value = "null";	document.product_form.size_code.options[28].text  = "-------------";
															    document.product_form.size_code.options[29].value = "null";	document.product_form.size_code.options[29].text  = "-------------";
															    document.product_form.size_code.options[30].value = "null";	document.product_form.size_code.options[30].text  = "-------------";
															    document.product_form.size_code.options[31].value = "null";	document.product_form.size_code.options[31].text  = "-------------";
															    document.product_form.size_code.options[32].value = "null";	document.product_form.size_code.options[32].text  = "-------------";
															    document.product_form.size_code.options[33].value = "null";	document.product_form.size_code.options[33].text  = "-------------";
															    document.product_form.size_code.options[34].value = "null";	document.product_form.size_code.options[34].text  = "-------------";
															    document.product_form.size_code.options[35].value = "null";	document.product_form.size_code.options[35].text  = "-------------";
															    document.product_form.size_code.options[36].value = "null";	document.product_form.size_code.options[36].text  = "-------------";
															    document.product_form.size_code.options[37].value = "null";	document.product_form.size_code.options[37].text  = "-------------";
															    document.product_form.size_code.options[38].value = "null";	document.product_form.size_code.options[38].text  = "-------------";
															    document.product_form.size_code.options[39].value = "null";	document.product_form.size_code.options[39].text  = "-------------";
															    document.product_form.size_code.options[40].value = "null";	document.product_form.size_code.options[40].text  = "-------------";
															    document.product_form.size_code.options[41].value = "null";	document.product_form.size_code.options[41].text  = "-------------";
															    document.product_form.size_code.options[42].value = "null";	document.product_form.size_code.options[42].text  = "-------------";
															    document.product_form.size_code.options[43].value = "null";	document.product_form.size_code.options[43].text  = "-------------";
															    document.product_form.size_code.options[44].value = "null";	document.product_form.size_code.options[44].text  = "-------------";
															    document.product_form.size_code.options[45].value = "null";	document.product_form.size_code.options[45].text  = "-------------";
															    document.product_form.size_code.options[46].value = "null";	document.product_form.size_code.options[46].text  = "-------------";
															    document.product_form.size_code.options[47].value = "null";	document.product_form.size_code.options[47].text  = "-------------";
															    document.product_form.size_code.options[48].value = "null";	document.product_form.size_code.options[48].text  = "-------------";
															    document.product_form.size_code.options[49].value = "null";	document.product_form.size_code.options[49].text  = "-------------";
															    document.product_form.size_code.options[50].value = "null";	document.product_form.size_code.options[50].text  = "-------------";
															    document.product_form.size_code.options[51].value = "null";	document.product_form.size_code.options[51].text  = "-------------";
															    document.product_form.size_code.options[52].value = "null";	document.product_form.size_code.options[52].text  = "-------------";
															    document.product_form.size_code.options[53].value = "null";	document.product_form.size_code.options[53].text  = "-------------";
															    document.product_form.size_code.options[54].value = "null";	document.product_form.size_code.options[54].text  = "-------------";
															    document.product_form.size_code.options[55].value = "null";	document.product_form.size_code.options[55].text  = "-------------";
															    document.product_form.size_code.options[56].value = "null";	document.product_form.size_code.options[56].text  = "-------------";
															    document.product_form.size_code.options[57].value = "null";	document.product_form.size_code.options[57].text  = "-------------";
															    document.product_form.size_code.options[58].value = "null";	document.product_form.size_code.options[58].text  = "-------------";
															    document.product_form.size_code.options[59].value = "null";	document.product_form.size_code.options[59].text  = "-------------";
															    document.product_form.size_code.options[60].value = "null";	document.product_form.size_code.options[60].text  = "-------------";
															    document.product_form.size_code.options[61].value = "null";	document.product_form.size_code.options[61].text  = "-------------";
															    document.product_form.size_code.options[62].value = "null";	document.product_form.size_code.options[62].text  = "-------------";
															    document.product_form.size_code.options[63].value = "null";	document.product_form.size_code.options[63].text  = "-------------";
															    document.product_form.size_code.options[64].value = "null";	document.product_form.size_code.options[64].text  = "-------------";
															    document.product_form.size_code.options[65].value = "null";	document.product_form.size_code.options[65].text  = "-------------";
															    document.product_form.size_code.options[66].value = "null";	document.product_form.size_code.options[66].text  = "-------------";
															    document.product_form.size_code.options[67].value = "null";	document.product_form.size_code.options[67].text  = "-------------";
															    document.product_form.size_code.options[68].value = "null";	document.product_form.size_code.options[68].text  = "-------------";
															    document.product_form.size_code.options[69].value = "null";	document.product_form.size_code.options[69].text  = "-------------";
															    document.product_form.size_code.options[70].value = "null";	document.product_form.size_code.options[70].text  = "-------------";
															    document.product_form.size_code.options[71].value = "null";	document.product_form.size_code.options[71].text  = "-------------";
															    document.product_form.size_code.options[72].value = "null";	document.product_form.size_code.options[72].text  = "-------------";
															    document.product_form.size_code.options[73].value = "null";	document.product_form.size_code.options[73].text  = "-------------";
															    document.product_form.size_code.options[74].value = "null";	document.product_form.size_code.options[74].text  = "-------------";
															    document.product_form.size_code.options[75].value = "null";	document.product_form.size_code.options[75].text  = "-------------";
															    document.product_form.size_code.options[76].value = "null";	document.product_form.size_code.options[76].text  = "-------------";
															    document.product_form.size_code.options[77].value = "null";	document.product_form.size_code.options[77].text  = "-------------";
															    document.product_form.size_code.options[78].value = "null";	document.product_form.size_code.options[78].text  = "-------------";
															    document.product_form.size_code.options[79].value = "null";	document.product_form.size_code.options[79].text  = "-------------";
															    document.product_form.size_code.options[80].value = "null";	document.product_form.size_code.options[80].text  = "-------------";
															    document.product_form.size_code.options[81].value = "null";	document.product_form.size_code.options[81].text  = "-------------";
															    document.product_form.size_code.options[82].value = "null";	document.product_form.size_code.options[82].text  = "-------------";
															    document.product_form.size_code.options[83].value = "null";	document.product_form.size_code.options[83].text  = "-------------";
															    document.product_form.size_code.options[84].value = "null";	document.product_form.size_code.options[84].text  = "-------------";
															    document.product_form.size_code.options[85].value = "null";	document.product_form.size_code.options[85].text  = "-------------";
															    document.product_form.size_code.value = "50x40"
														   }
														   else if(document.product_form.kind_code.value == "도무송스티커")
	  													  {
															    document.product_form.size_code.options[0].value = "50x20";		document.product_form.size_code.options[0].text  = "50x20mm";
															    document.product_form.size_code.options[1].value = "50x25";		document.product_form.size_code.options[1].text  = "50x25mm";
															    document.product_form.size_code.options[2].value = "50x30";		document.product_form.size_code.options[2].text  = "50x30mm";
															    document.product_form.size_code.options[3].value = "50x35";		document.product_form.size_code.options[3].text  = "50x35mm";
															    document.product_form.size_code.options[4].value = "55x25";		document.product_form.size_code.options[4].text  = "55x25mm";
															    document.product_form.size_code.options[5].value = "55x30";		document.product_form.size_code.options[5].text  = "55x30mm";
															    document.product_form.size_code.options[6].value = "55x35";	  document.product_form.size_code.options[6].text  = "55x35mm";
															    document.product_form.size_code.options[7].value = "55x40";	  document.product_form.size_code.options[7].text  = "55x40mm";
															    document.product_form.size_code.options[8].value = "60x30";	  document.product_form.size_code.options[8].text  = "60x30mm";
															    document.product_form.size_code.options[9].value = "60x35";	  document.product_form.size_code.options[9].text  = "60x35mm";
															    document.product_form.size_code.options[10].value = "60x40";	document.product_form.size_code.options[10].text  = "60x40mm";
															    document.product_form.size_code.options[11].value = "60x45";	document.product_form.size_code.options[11].text  = "60x45mm";
															    document.product_form.size_code.options[12].value = "65x30";	document.product_form.size_code.options[12].text  = "65x30mm";
															    document.product_form.size_code.options[13].value = "65x35";	document.product_form.size_code.options[13].text  = "65x35mm";
															    document.product_form.size_code.options[14].value = "65x40";	document.product_form.size_code.options[14].text  = "65x40mm";
															    document.product_form.size_code.options[15].value = "65x45";	document.product_form.size_code.options[15].text  = "65x45mm";
															    document.product_form.size_code.options[16].value = "70x35";	document.product_form.size_code.options[16].text  = "70x35mm";
															    document.product_form.size_code.options[17].value = "70x40";	document.product_form.size_code.options[17].text  = "70x40mm";
															    document.product_form.size_code.options[18].value = "70x45";	document.product_form.size_code.options[18].text  = "70x45mm";
															    document.product_form.size_code.options[19].value = "70x50";	document.product_form.size_code.options[19].text  = "70x50mm";
															    document.product_form.size_code.options[20].value = "75x35";	document.product_form.size_code.options[20].text  = "75x35mm";
															    document.product_form.size_code.options[21].value = "75x40";	document.product_form.size_code.options[21].text  = "75x40mm";
															    document.product_form.size_code.options[22].value = "75x45";	document.product_form.size_code.options[22].text  = "75x45mm";
															    document.product_form.size_code.options[23].value = "80x40";	document.product_form.size_code.options[23].text  = "80x40mm";
															    document.product_form.size_code.options[24].value = "80x45";	document.product_form.size_code.options[24].text  = "80x45mm";
															    document.product_form.size_code.options[25].value = "80x50";	document.product_form.size_code.options[25].text  = "80x50mm";
															    document.product_form.size_code.options[26].value = "80x55";	document.product_form.size_code.options[26].text  = "80x55mm";
															    document.product_form.size_code.options[27].value = "80x60";	document.product_form.size_code.options[27].text  = "80x60mm";
															    document.product_form.size_code.options[28].value = "84x114";	document.product_form.size_code.options[28].text  = "84x114mm";
															    document.product_form.size_code.options[29].value = "85x40";	document.product_form.size_code.options[29].text  = "85x40mm";
															    document.product_form.size_code.options[30].value = "85x45";	document.product_form.size_code.options[30].text  = "85x45mm";
															    document.product_form.size_code.options[31].value = "85x50";	document.product_form.size_code.options[31].text  = "85x50mm";
															    document.product_form.size_code.options[32].value = "85x55";	document.product_form.size_code.options[32].text  = "85x55mm";
															    document.product_form.size_code.options[33].value = "85x60";	document.product_form.size_code.options[33].text  = "85x60mm";
															    document.product_form.size_code.options[34].value = "85x65";	document.product_form.size_code.options[34].text  = "85x65mm";
															    document.product_form.size_code.options[35].value = "90x45";	document.product_form.size_code.options[35].text  = "90x45mm";
															    document.product_form.size_code.options[36].value = "90x50";	document.product_form.size_code.options[36].text  = "90x50mm";
															    document.product_form.size_code.options[37].value = "90x55";	document.product_form.size_code.options[37].text  = "90x55mm";
															    document.product_form.size_code.options[38].value = "90x60";	document.product_form.size_code.options[38].text  = "90x60mm";
															    document.product_form.size_code.options[39].value = "90x65";	document.product_form.size_code.options[39].text  = "90x65mm";
															    document.product_form.size_code.options[40].value = "90x70";	document.product_form.size_code.options[40].text  = "90x70mm";
															    document.product_form.size_code.options[41].value = "90x75";	document.product_form.size_code.options[41].text  = "90x75mm";
															    document.product_form.size_code.options[42].value = "95x45";	document.product_form.size_code.options[42].text  = "95x45mm";
															    document.product_form.size_code.options[43].value = "95x50";	document.product_form.size_code.options[43].text  = "95x50mm";
															    document.product_form.size_code.options[44].value = "95x55";	document.product_form.size_code.options[44].text  = "95x55mm";
															    document.product_form.size_code.options[45].value = "95x60";	document.product_form.size_code.options[45].text  = "95x60mm";
															    document.product_form.size_code.options[46].value = "95x65";	document.product_form.size_code.options[46].text  = "95x65mm";
															    document.product_form.size_code.options[47].value = "95x70";	document.product_form.size_code.options[47].text  = "95x70mm";
															    document.product_form.size_code.options[48].value = "95x75";	document.product_form.size_code.options[48].text  = "95x75mm";
															    document.product_form.size_code.options[49].value = "95x80";	document.product_form.size_code.options[49].text  = "95x80mm";
															    document.product_form.size_code.options[50].value = "100x50";	document.product_form.size_code.options[50].text  = "100x50mm";
															    document.product_form.size_code.options[51].value = "100x55";	document.product_form.size_code.options[51].text  = "100x55mm";
															    document.product_form.size_code.options[52].value = "100x60";	document.product_form.size_code.options[52].text  = "100x60mm";
															    document.product_form.size_code.options[53].value = "100x65";	document.product_form.size_code.options[53].text  = "100x65mm";
															    document.product_form.size_code.options[54].value = "100x70";	document.product_form.size_code.options[54].text  = "100x70mm";
															    document.product_form.size_code.options[55].value = "100x75";	document.product_form.size_code.options[55].text  = "100x75mm";
															    document.product_form.size_code.options[56].value = "100x80";	document.product_form.size_code.options[56].text  = "100x80mm";
															    document.product_form.size_code.options[57].value = "104x35";	document.product_form.size_code.options[57].text  = "104x35mm";
															    document.product_form.size_code.options[58].value = "20x20";	document.product_form.size_code.options[58].text  = "20x20mm";
															    document.product_form.size_code.options[59].value = "21x21";	document.product_form.size_code.options[59].text  = "21x21mm";
															    document.product_form.size_code.options[60].value = "22x22";	document.product_form.size_code.options[60].text  = "22x22mm";
															    document.product_form.size_code.options[61].value = "23x23";	document.product_form.size_code.options[61].text  = "23x23mm";
															    document.product_form.size_code.options[62].value = "24x24";	document.product_form.size_code.options[62].text  = "24x24mm";
															    document.product_form.size_code.options[63].value = "25x25";	document.product_form.size_code.options[63].text  = "25x25mm";
															    document.product_form.size_code.options[64].value = "26x26";	document.product_form.size_code.options[64].text  = "26x26mm";
															    document.product_form.size_code.options[65].value = "27x27";	document.product_form.size_code.options[65].text  = "27x27mm";
															    document.product_form.size_code.options[66].value = "28x28";	document.product_form.size_code.options[66].text  = "28x28mm";
															    document.product_form.size_code.options[67].value = "29x29";	document.product_form.size_code.options[67].text  = "29x29mm";
															    document.product_form.size_code.options[68].value = "30x30";	document.product_form.size_code.options[68].text  = "30x30mm";
															    document.product_form.size_code.options[69].value = "31x31";	document.product_form.size_code.options[69].text  = "31x31mm";
															    document.product_form.size_code.options[70].value = "32x32";	document.product_form.size_code.options[70].text  = "32x32mm";
															    document.product_form.size_code.options[71].value = "33x33";	document.product_form.size_code.options[71].text  = "33x33mm";
															    document.product_form.size_code.options[72].value = "34x34";	document.product_form.size_code.options[72].text  = "34x34mm";
															    document.product_form.size_code.options[73].value = "35x35";	document.product_form.size_code.options[73].text  = "35x35mm";
															    document.product_form.size_code.options[74].value = "36x36";	document.product_form.size_code.options[74].text  = "36x36mm";
															    document.product_form.size_code.options[75].value = "37x37";	document.product_form.size_code.options[75].text  = "37x37mm";
															    document.product_form.size_code.options[76].value = "38x38";	document.product_form.size_code.options[76].text  = "38x38mm";
															    document.product_form.size_code.options[77].value = "39x39";	document.product_form.size_code.options[77].text  = "39x39mm";
															    document.product_form.size_code.options[78].value = "40x40";	document.product_form.size_code.options[78].text  = "40x40mm";
															    document.product_form.size_code.options[79].value = "41x41";	document.product_form.size_code.options[79].text  = "41x41mm";
															    document.product_form.size_code.options[80].value = "42x42";	document.product_form.size_code.options[80].text  = "42x42mm";
															    document.product_form.size_code.options[81].value = "43x43";	document.product_form.size_code.options[81].text  = "43x43mm";
															    document.product_form.size_code.options[82].value = "44x44";	document.product_form.size_code.options[82].text  = "44x44mm";
															    document.product_form.size_code.options[83].value = "45x45";	document.product_form.size_code.options[83].text  = "45x45mm";
															    document.product_form.size_code.options[84].value = "46x46";	document.product_form.size_code.options[84].text  = "46x46mm";
															    document.product_form.size_code.options[85].value = "75x50";	document.product_form.size_code.options[85].text  = "75x50mm";
															    document.product_form.size_code.value = "50x20"
														   }
													   }
													  //-->
													  </SCRIPT>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  </select>

        <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>코팅유무</td>
           <td bgcolor="ffffff" style="padding-left:5px">
							<select name="color_code" onChange="javascript:qty_change();CostChange();cm();">
							    <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function yangdan_change(){													  
														   if(document.product_form.kind_code.value == "일반사각Sticker" || document.product_form.kind_code.value == "도무송스티커")
														   {
															  document.product_form.color_code.options[0].value = "코팅";		  document.product_form.color_code.options[0].text  = "코팅";
															  document.product_form.color_code.options[1].value = "비코팅";		document.product_form.color_code.options[1].text  = "비코팅";
															  document.product_form.color_code.value = "코팅"
														   }
													   }
													  //-->
													  </SCRIPT>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>
													  </select>

         <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>제작수량 </td>
           <td bgcolor="ffffff" style="padding-left:5px">
							 <select name="qty_code" onChange="javascript:CostChange();cm();">
													  <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function qty_change()
													  {
												   if(document.product_form.kind_code.value == "일반사각Sticker")
														 {
															  document.product_form.qty_code.options[0].value	= "1000";			  document.product_form.qty_code.options[0].text	= "1000";
															  document.product_form.qty_code.options[1].value	= "2000";			  document.product_form.qty_code.options[1].text	= "2000";
															  document.product_form.qty_code.options[2].value	= "3000";			  document.product_form.qty_code.options[2].text	= "3000";
															  document.product_form.qty_code.value = "1000"
 													    }
												   else if(document.product_form.kind_code.value == "도무송스티커")
														 {
															  document.product_form.qty_code.options[0].value	= "1000";			  document.product_form.qty_code.options[0].text	= "1000";
															  document.product_form.qty_code.options[1].value	= "2000";			  document.product_form.qty_code.options[1].text	= "2000";
															  document.product_form.qty_code.value = "1000"
 													    }
													   } //
													  //-->
													  </SCRIPT>
														<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>				<option value="0">----</option>
													</select> 매

                       <tr> 
                           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>디자인비</td>
                           <td bgcolor="ffffff" style="padding-left:5px"> <input type=hidden name=design value='무료'><b>무료</b>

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

<p align="center">※ 기타 사이즈는 문의주시면 바로 견적드립니다.</p>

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
function CostChange()  // ★★★★ 가격계산 ★★★★
{
//  subtitle	= document.product_form.product_num.value;   // 건수
  kind_code	= document.product_form.kind_code.value;
  size_code	= document.product_form.size_code.value;
  qty_code	= document.product_form.qty_code.value;

  <?if($_SESSION['chu1000'] == "printmong" || $_SESSION['chu1000'] == "hunminprint"){?>
     $add = 7000;
  <?}else{?>
     $add = 0;
  <?}?>

  if(kind_code == "일반사각Sticker"){ 
     if(size_code == "50x40") {
		   if(qty_code == 1000){document.product_form.price.value = 15000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 29000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 42000 + $add}
      }
     else if(size_code == "90x55") {
		   if(qty_code == 1000){document.product_form.price.value = 16000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 31000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 45000 + $add}
      } 
     else if(size_code == "90x60") {
		   if(qty_code == 1000){document.product_form.price.value = 17000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 31000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 44000 + $add}
      } 
     else if(size_code == "90x70") {
		   if(qty_code == 1000){document.product_form.price.value = 18000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 33000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 49000 + $add}
      } 
     else if(size_code == "90x80") {
		   if(qty_code == 1000){document.product_form.price.value = 20000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 39000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 57000 + $add}
      } 
     else if(size_code == "90x90") {
		   if(qty_code == 1000){document.product_form.price.value = 22000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 43000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 63000 + $add}
      }
     else if(size_code == "90x100") {
		   if(qty_code == 1000){document.product_form.price.value = 25000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 49000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 72000 + $add}
      }
     else if(size_code == "90x110") {
		   if(qty_code == 1000){document.product_form.price.value = 27000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 53000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 78000 + $add}
      }
     else if(size_code == "90x120") {
		   if(qty_code == 1000){document.product_form.price.value = 29000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 57000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 84000 + $add}
      }
     else if(size_code == "90x130") {
		   if(qty_code == 1000){document.product_form.price.value = 30000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 59000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 87000 + $add}
      }
     else if(size_code == "90x140") {
		   if(qty_code == 1000){document.product_form.price.value = 33000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 65000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 96000 + $add}
      }
     else if(size_code == "90x150") {
		   if(qty_code == 1000){document.product_form.price.value = 35000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 69000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 102000 + $add}
      }
		} // kind_code

		if(kind_code == "도무송스티커"){
     if(size_code == "50x20" || size_code == "50x25" || size_code == "50x30" || size_code == "50x35" || size_code == "55x25"
     || size_code == "55x30" || size_code == "55x35" || size_code == "55x40" || size_code == "60x30" || size_code == "60x35"
     || size_code == "60x40" || size_code == "60x45" || size_code == "65x30" || size_code == "50x30" || size_code == "65x35"
     || size_code == "65x40" || size_code == "65x45" || size_code == "70x35" || size_code == "70x40")
      {
		   if(qty_code == 500){document.product_form.price.value = 18000 + $add}
		   if(qty_code == 1000){document.product_form.price.value = 22000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 40000 + $add}
      }
     else if(size_code == "70x45" || size_code == "75x35" || size_code == "75x40" || size_code == "75x45" || size_code == "20x20"
     || size_code == "21x21")
      {
		   if(qty_code == 500){document.product_form.price.value = 19500 + $add}
		   if(qty_code == 1000){document.product_form.price.value = 23500 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 43000 + $add}
      } 
     else if(size_code == "70x50" || size_code == "22x22" || size_code == "23x23" || size_code == "24x24" || size_code == "25x25"
      || size_code == "26x26" || size_code == "27x27" || size_code == "28x28" || size_code == "29x29" || size_code == "30x30"
      || size_code == "31x31" || size_code == "32x32" || size_code == "33x33" || size_code == "34x34" || size_code == "35x35")
      {
		   if(qty_code == 500){document.product_form.price.value = 20500 + $add}
		   if(qty_code == 1000){document.product_form.price.value = 24500 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 44500 + $add}
      } 
     else if(size_code == "36x36" || size_code == "37x37" || size_code == "38x38" || size_code == "39x39" || size_code == "40x40"
      || size_code == "41x41" || size_code == "42x42" || size_code == "43x43" || size_code == "44x44" || size_code == "45x45" || size_code == "46x46")
      {
		   if(qty_code == 500){document.product_form.price.value = 22000 + $add}
		   if(qty_code == 1000){document.product_form.price.value = 26000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 48000 + $add}
      } 
     else if(size_code == "75x50") {
		   if(qty_code == 500){document.product_form.price.value = 24500 + $add}
		   if(qty_code == 1000){document.product_form.price.value = 28500 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 53000 + $add}
      } 
     else if(size_code == "80x40") {
		   if(qty_code == 500){document.product_form.price.value = 22000 + $add}
		   if(qty_code == 1000){document.product_form.price.value = 26000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 48000 + $add}
      } 
     else if(size_code == "80x45" || size_code == "80x50" || size_code == "80x55" || size_code == "80x60" || size_code == "95x45"
     || size_code == "95x50")
      {
		   if(qty_code == 500){document.product_form.price.value = 23000 + $add}
		   if(qty_code == 1000){document.product_form.price.value = 27000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 50000 + $add}
      } 
     else if(size_code == "84x114") {
		   if(qty_code == 500){document.product_form.price.value = 39000 + $add}
		   if(qty_code == 1000){document.product_form.price.value = 45000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 84000 + $add}
      } 
     else if(size_code == "85x40" || size_code == "90x45") {
		   if(qty_code == 500){document.product_form.price.value = 24000 + $add}
		   if(qty_code == 1000){document.product_form.price.value = 28000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 52000 + $add}
      }
     else if(size_code == "85x45" || size_code == "85x50" || size_code == "85x55" || size_code == "90x50" || size_code == "90x55"
     || size_code == "90x60" || size_code == "95x65" || size_code == "100x50")
      {
		   if(qty_code == 500){document.product_form.price.value = 26000 + $add}
		   if(qty_code == 1000){document.product_form.price.value = 30000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 56000 + $add}
      }
     else if(size_code == "85x60" || size_code == "95x75" || size_code == "100x60" || size_code == "100x70") {
		   if(qty_code == 500){document.product_form.price.value = 28000 + $add}
		   if(qty_code == 1000){document.product_form.price.value = 32000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 60000 + $add}
      } 
     else if(size_code == "85x65" || size_code == "90x65" || size_code == "90x70" || size_code == "95x55") {
		   if(qty_code == 500){document.product_form.price.value = 29500 + $add}
		   if(qty_code == 1000){document.product_form.price.value = 33500 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 63000 + $add}
      } 
     else if(size_code == "90x75" || size_code == "95x70" || size_code == "95x80" || size_code == "100x55" || size_code == "100x65")
      {
		   if(qty_code == 500){document.product_form.price.value = 32000 + $add}
		   if(qty_code == 1000){document.product_form.price.value = 37000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 69000 + $add}
      } 
     else if(size_code == "95x60" || size_code == "104x35") {
		   if(qty_code == 500){document.product_form.price.value = 30500 + $add}
		   if(qty_code == 1000){document.product_form.price.value = 35000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 65000 + $add}
      } 
     else if(size_code == "100x75" || size_code == "100x80")
      {
		   if(qty_code == 500){document.product_form.price.value = 33000 + $add}
		   if(qty_code == 1000){document.product_form.price.value = 38000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 71000 + $add}
      } 
   } // kind_code
  } // function

//-->
</SCRIPT>

<? include_once "footer.php";?>
