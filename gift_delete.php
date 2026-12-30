<?php 
  session_start(); 

   include "lib/func.php";
   $connect = dbconn();

// 관리자로 로그인시에만 삭제할 수 있게 하는 페이지
 if ($member_id == 'bimchi') { 

  $query = "delete from Go_gift where no='$no' "; 
  mysql_query($query, $connect); 
     @unlink("upfile_gift/$upfile");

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

<?php if($cata == "lighter") { ?>
  <script> 
      	location.href='hyunsoo.php?cata=lighter'; 
  </script>
<?php } else if($cata == "ballpen"){ ?>
  <script> 
      	location.href='gift.php?cata=ballpen'; 
  </script>
<?php } else { ?>
  <script> 
      	location.href='gift.php?cata=opener'; 
  </script>
<?php } ?>

