<?php 
if (is_dir('/home/bimchi/www/tmp') && is_writable('/home/bimchi/www/tmp')) @session_save_path('/home/bimchi/www/tmp');
session_cache_limiter('nocache, must_revalidate');
session_cache_expire('180');

   session_start();   // 제일 먼저 들어와야 함
   $session_id = session_id(); 

   include "lib/func.php";
   $connect = dbconn();

  $query = "select * from Go_member where member_id = '$to_id' " ; 
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);
?>

<?php
//  if(!$subject) Error('제목을 입력하세요.');
//  if(!$memo) Error('내용을 입력하세요.');
?>


<?php if(!$data[0]) { ?>
    <script> 
        alert ("입력하신 아이디는 없습니다.");
        location.replace("javascript:history.back(-1)");
    </script>
<?php exit; } ?>

<?php
//  move_uploaded_file($upfile,"./upfile/".$upfile_name);
//  $upfile = $upfile_name;

    $regdate = date("Y-m-d H:i:s");
    $q = "insert into Go_msg(to_id,from_id,subject,memo,regdate) 
          values('$to_id','{$_SESSION['member_id']},'$subject','$memo','$regdate') ";
    $r = mysql_query($q, $connect);

    mysql_close($connect); 	
?> 

<script> 
    alert ("쪽지가 성공적으로 발송되었습니다.");
    location.replace("msg_list.php"); 
//    location.href='msg_list.php'; 
</script> 

