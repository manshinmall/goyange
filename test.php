<?php if ($is_category) { ?>
<tr>
    <td class=write_head>분 류</td>
    <td><select name=ca_name id=ca_name required itemname="분류" onChange="setCate(this.value);">
          <option value="">선택하세요<?=$category_option?>
        </select></td></tr>
<tr><td colspan=2 height=1 bgcolor=#e7e7e7></td></tr>
<?php } ?>

<tr>
    <td class=write_head>· 테스트</td>
    <td class=write_main>
		<div id="box21_1" style="display:block;">내용1</div> 
		<div id="box21_2" style="display:none;">내용2</div> 
    </td>
</tr>
<tr><td colspan=2 height=1 bgcolor=#e7e7e7></td></tr>

<script type="text/javascript"> 
 function setCate(cate){ 
  if(cate == "또샵"){ 
        document.getElementById("box21_1").style.display="none"; 
        document.getElementById("box21_2").style.display=""; 
  } else {
        document.getElementById("box21_1").style.display=""; 
        document.getElementById("box21_2").style.display="none"; 
	}
}
</script> 