<?php 
if (is_dir('/home/bimchi/www/tmp') && is_writable('/home/bimchi/www/tmp')) @session_save_path('/home/bimchi/www/tmp');
session_cache_limiter('nocache, must_revalidate');
session_cache_expire('180');

   session_start(); 
   include "lib/func.php";
   $connect = dbconn();


// 삭제하기
  $query = "delete from Go_order_temp where no='$no' "; 
  mysql_query($query, $connect); 

  mysql_close($connect);

?>

<script> 
  location.href='baguni.php?kind_code=<?=$kind_code?>&chu1000=<?=$chu1000?>&session_id=<?=$session_id?>'; 
//	location.href='javascript:history.go(-1)'; 
</script>