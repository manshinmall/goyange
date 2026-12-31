<?php 
if (is_dir('/home/bimchi/www/tmp') && is_writable('/home/bimchi/www/tmp')) @session_save_path('/home/bimchi/www/tmp');
session_cache_limiter('nocache, must_revalidate');
session_cache_expire('180');

   session_start();
   include "lib/func.php";
   $connect = dbconn();
   mysql_select_db("bimchi", $connect);

   $member_id_e = mysql_real_escape_string($member_id);
   $query = "select * from Go_member where member_id = '$member_id_e' "; 
   $result = mysql_query($query, $connect); 
   $data = mysql_fetch_array($result);

   if(!$data || $data['member_id'] != $member_id){ 
      echo " 
      <script> 
         window.alert('입력하신 정보가 올바르지 않거나 미승인된 상태입니다. '); 
         history.back(1); 
      </script>   "; 
      exit; 
   } 

   $stored = $data['pw1'];
   $ok = false;
   if (strpos($stored, '$2y$') === 0 || strpos($stored, '$2a$') === 0 || strpos($stored, '$argon2') === 0) {
     $ok = password_verify($pw1, $stored);
   } else {
     // legacy: stored plaintext (compare md5 of both, as before)
     if (md5($stored) === md5($pw1)) { $ok = true; }
   }

   if(!$ok){ 
      echo " 
      <script> 
         window.alert('비밀번호가 틀렸습니다.'); 
         history.back(1); 
      </script>   "; 
      exit; 
   } 

   // upgrade legacy plaintext password to hash
   if (strpos($stored, '$2y$') !== 0 && strpos($stored, '$2a$') !== 0 && strpos($stored, '$argon2') !== 0) {
     $newhash = password_hash($pw1, PASSWORD_DEFAULT);
     $nh = mysql_real_escape_string($newhash);
     mysql_query("update Go_member set pw1='$nh', pw2='' where member_id='$member_id_e'", $connect);
   }

   session_register("member_id");
   session_register("pw");

   $last_login = date("Y-m-d H:i:s");
   $ip = mysql_real_escape_string($REMOTE_ADDR);
   $query = "update Go_member set 
             last_login = '$last_login',
             ip = '$ip',
             login_count = login_count + 1
             where member_id = '$member_id_e' "; 
   mysql_query($query, $connect); 

   mysql_close($connect); 
?> 
<script> 
  location.href='main.htm';   
</script>
