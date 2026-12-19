<? 
session_save_path('/home/bimchi/www/tmp');
session_cache_limiter('nocache, must_revalidate');
session_cache_expire('180');

   session_start();
   include "lib/func.php";
   $connect = dbconn();


   $query = "select * from Go_member where member_id = '$member_id' "; 
   $result = mysql_query($query, $connect); 
   $data = mysql_fetch_array($result);

   if($data['member_id']!=$member_id){ 
      echo " 
      <script> 
         window.alert('입력하신 정보가 올바르지 않거나 미승인된 상태입니다. '); 
         history.back(1); 
      </script>   "; 
      exit; 
   } 
 
   $pw = md5($pw1);
   if(md5($data['pw1']) != $pw){ 
      echo " 
      <script> 
         window.alert('비밀번호가 틀렸습니다.'); 
         history.back(1); 
      </script>   "; 
      exit; 
   } 

//   $pw1 = md5($pw1);

   session_register("member_id");
   session_register("pw");

   $last_login = date("Y-m-d H:i:s");
   $query = "update Go_member set 
             last_login = '$last_login',
             ip = '$REMOTE_ADDR'
             where member_id = '$member_id' "; 
   mysql_query($query, $connect); 

   mysql_close($connect); 
?> 
<script> 
//    location.replace("javascript:history.back(-1)"); 
  location.href='main.htm';   
</script>

