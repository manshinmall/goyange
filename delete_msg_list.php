<?php 
if (is_dir('/home/bimchi/www/tmp') && is_writable('/home/bimchi/www/tmp')) @session_save_path('/home/bimchi/www/tmp');
session_cache_limiter('nocache, must_revalidate');
session_cache_expire('180');

  session_start(); 

   include "lib/func.php";
   $connect = dbconn();

// 관리자로 로그인시에만 삭제할 수 있게 하는 페이지
 if ($member_id == "{$_SESSION['member_id']}") { 

  $query = "delete from Go_msg where no='$no' "; 
  mysql_query($query, $connect); 

    mysql_close($connect);
  } else {
?>
<script> 
  alert (" 삭제권한이 없습니다.");
  location.href='javascript:history.go(-1);'
</script>
<?php
    }
?>


<?php if($del == 'sbox') { ?>
<script> 
    location.replace("msg_sent.php"); 
</script>
<?php } ?>
<?php if($del == 'rbox') { ?>
<script> 
    location.replace("msg_list.php"); 
</script>
<?php } else { ?>
<script> 
    location.replace("msg_sent.php"); 
</script>
<?php } ?>