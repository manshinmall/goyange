<? 
   include "lib/func.php";
   $connect = dbconn();
?>
<style>
  input,li,td {font-size:10pt;font-family:돋움};
  a:link {color="darkblue"; text-decoration:none;} 
</style>
 
<form action=<?=$PHP_SELF?> style="margin:0px;"> 

			<TABle width="100%" border=0 cellpadding="0" cellspacing="0">
				<Tr><Td height=475 valign=top>

<TABLE border="0" width="415" align="center" cellpading="0" cellspacing="0">
  <TR><td><img src="img/postsearch.gif"></td></tr>
  <tr><td height=10></td></tr>
  <tr>
     <td align=center>- <b>찾으시는 주소의 동(읍/면/리)을 입력하세요!</b><br>
                         예) 대치동, 예산읍, 신북면  
     </td>
   </tr>
  <TR>
    <TD background="img/findpost.gif" height="80" align=center>
						<table width="335" cellpadding="0" cellspacing="0" style="border:1px solid #ebebeb; background-color:#f6f6f6;" align="center">
							<tr><td colspan="5" height="17"></td></tr>
							<tr>
								<td width="40"></td>
								<td width="50"><img src="./img/findzip_local.gif" alt="지역명" hspace="8" /></td>
								<td width="155"><input type="text" name="s" style="width:150px;" class="input_style"></td>
								<td width="50"><input type="image" src="./img/button_search_03.gif" alt="검색" style="border:0px;margin-left:5px;"></td>
								<td width="40"></td>
							</tr>
							<tr><td colspan="5" height="17"></td></tr>
						</table>
    </TD>
  </TR>
</TABLE>
</form> 

<? 
    if($s){ 

    $query = "select * from zipcode where (gugun like '%$s%') or (dong like '%$s%')  "; 
    $result = mysql_query($query, $connect); 
    while($data = mysql_fetch_array($result)){ 
       $tmp = explode("-",$data['zipcode']); 
       $a = $tmp[0]; 
       $b = $tmp[1]; 
?> 
 <table>
   <tr><td width="40">&nbsp;</td>
       <td>
      <li> <a href="#" onclick="copy('<?=$a?>','<?=$b?>','<?= $data['sido']?> <?= $data['gugun']?> <?= $data['dong']?>');"> 
         <?=$data['sido']?> <?=$data['gugun']?> <?=$data['dong']?> <?=$data['bunji']?></a> 
   </td></tr>
  </table>
<? 
    } 
?> 


<? } ?> 


				<Tr><Td>
			<table width="100%" cellpadding="0" cellspacing="0" align="center">
				<tr>
					<td height="1" bgcolor="c7c7c7"></td>
				</tr>
				<tr>
					<td width="100%" height="24" bgcolor="f6f6f6" style="padding-right:5" align="right"><a href="javascript:self.close();"><img src="./img/button_close_02.gif" border=0></a></td>
				</tr>
			</table>

</TABle>


<script> 
   function copy(a, b, c){ 
      opener.memberForm.addr.value = c; 
      opener.memberForm.addr2.focus(); 
      window.close(); 
   }
</script> 

