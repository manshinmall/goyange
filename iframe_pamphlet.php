<?php
   include "lib/func.php";
   $connect = dbconn();

  header("Content-Type: text/html; charset=utf-8");
?>


<script>
<?php
   $query = "select distinct(page) from Go_price where bunru = '카다록' and size = '$tmp' and size != ''"; 
   $result = mysql_query($query, $connect); 
   $total = mysql_affected_rows();
?>
   parent.product_form.page.length = <?=$total?> + 1 ;
   parent.product_form.page.options[0].text = '선택';   
   parent.product_form.page.options[0].value = '00';
<?php
   $i = 1;
   while($data = mysql_fetch_array($result)){
?>
   parent.product_form.page.options[<?=$i?>].text = '<?=$data['page']?>';   
   parent.product_form.page.options[<?=$i?>].value = '<?=$data['page']?>';
<?php 
  $i++;
  }
?>
</script>



<script>
<?php
   $query = "select distinct(paper) from Go_price where bunru = '카다록' and size = '$tmp' and size != '' and page = '$tmp2' order by paper asc"; 
   $result = mysql_query($query, $connect); 
   $total = mysql_affected_rows();
?>
   parent.product_form.paper.length = <?=$total?> + 1 ;
   parent.product_form.paper.options[0].text = '선택';   
   parent.product_form.paper.options[0].value = '00';
<?php
   $i = 1;
   while($data = mysql_fetch_array($result)){
?>
   parent.product_form.paper.options[<?=$i?>].text = '<?=$data['paper']?>';   
   parent.product_form.paper.options[<?=$i?>].value = '<?=$data['paper']?>';
<?php 
  $i++;
  }
?>
</script>



<script>
<?php
   $query = "select distinct(paper2) from Go_price where bunru = '카다록' and size = '$tmp' and size != '' and page = '$tmp2' and paper = '$tmp3' order by paper2 asc"; 
   $result = mysql_query($query, $connect); 
   $total = mysql_affected_rows();
?>
   parent.product_form.paper2.length = <?=$total?> + 1 ;
   parent.product_form.paper2.options[0].text = '선택';   
   parent.product_form.paper2.options[0].value = '00';
<?php
   $i = 1;
   while($data = mysql_fetch_array($result)){
?>
   parent.product_form.paper2.options[<?=$i?>].text = '<?=$data['paper2']?>';   
   parent.product_form.paper2.options[<?=$i?>].value = '<?=$data['paper2']?>';
<?php 
  $i++;
  }
?>
</script>




<script>
<?php
   $query = "select distinct(shuliang) from Go_price where bunru = '카다록' and size = '$tmp' and size != '' and page = '$tmp2' and paper = '$tmp3' and paper2 = '$tmp4' order by shuliang asc"; 
   $result = mysql_query($query, $connect); 
   $total = mysql_affected_rows();
?>
   parent.product_form.shuliang.length = <?=$total?> + 1 ;
   parent.product_form.shuliang.options[0].text = '선택';   
   parent.product_form.shuliang.options[0].value = '00';
<?php
   $i = 1;
   while($data = mysql_fetch_array($result)){
?>
   parent.product_form.shuliang.options[<?=$i?>].text = '<?=$data['shuliang']?>';   
   parent.product_form.shuliang.options[<?=$i?>].value = '<?=$data['shuliang']?>';
<?php 
  $i++;
  }
?>
</script>



<script>
<?php
   $query = "select * from Go_price where bunru = '카다록' and size = '$tmp' and size != '' and page = '$tmp2' and paper = '$tmp3' and paper2 = '$tmp4' and shuliang = '$tmp5'"; 
   $result = mysql_query($query, $connect); 
   $data = mysql_fetch_array($result);
?>

 <?php if($tmp6 == "원본접수" && $tmp7 == "코팅") { 
    $pp = $data['yuanjia'] + $data['margin'] + $data['coting'];
 ?>
   parent.product_form.price.value = "<?=number_format((float)$pp)?>";
 <?php } ?>

 <?php if($tmp6 == "원본접수" && $tmp7 == "비코팅") { 
    $pp = $data['yuanjia'] + $data['margin'];
 ?>
   parent.product_form.price.value = "<?=number_format((float)$pp)?>";
 <?php } ?>

 <?php if($tmp6 == "디자인의뢰" && $tmp7 == "코팅") {
    $pp = $data['yuanjia'] + $data['margin'] + $data['designprice'] + $data['coting'];
 ?>
   parent.product_form.price.value = "<?=number_format((float)$pp)?>";
 <?php } ?>

 <?php if($tmp6 == "디자인의뢰" && $tmp7 == "비코팅") {
    $pp = $data['yuanjia'] + $data['margin'] + $data['designprice'];
 ?>
   parent.product_form.price.value = "<?=number_format((float)$pp)?>";
 <?php } ?>

 <?php if($tmp6 == "00" || $tmp6 == "" || $tmp7 == "00" || $tmp7 == "") { ?>
   parent.product_form.price.value = 0;
 <?php } ?>
</script>


<li><?=$tmp?><br>
<li><?=$tmp2?><br>
<li><?=$tmp3?><br>
<li><?=$tmp4?><br>
<li><?=$tmp5?><br>
<li><?=$tmp6?><br>
<li><?=$tmp7?>