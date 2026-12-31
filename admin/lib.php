<?php 
    require_once __DIR__ . '/../lib/compat.php';

    // 관리자 계정은 서버에만 있는 admin/auth_config.php 에서 읽는다.
    // (git에 비밀번호를 남기지 않기 위함. 이 파일은 deploy.py 가 secrets 파일로 만든다.)
    $admin_id = ''; $admin_salt = ''; $admin_hash = '';
    $cfg = __DIR__ . '/auth_config.php';
    if (is_file($cfg)) {
        include $cfg;
        $admin_id = defined('ADMIN_ID') ? ADMIN_ID : '';
        $admin_salt = defined('ADMIN_PASS_SALT') ? ADMIN_PASS_SALT : '';
        $admin_hash = defined('ADMIN_PASS_HASH') ? ADMIN_PASS_HASH : '';
    }

   header("Content-Type: text/html; charset=utf-8");

    function auth(){ 
       header("WWW-authenticate:basic realm=\"Admin Page\""); 
       header("HTTP/1.0 401 unauthorized"); 
       echo " 
           <script> 
                alert('Only Administrator Allowed'); 
                history.back(1); 
           </script> 
       "; 
       exit; 
    } 

   if(!$PHP_AUTH_USER or !$PHP_AUTH_PW){ 
       auth(); 
   }else{ 
      if($admin_id === '' || $admin_hash === '' || $PHP_AUTH_USER !== $admin_id || !hash_equals($admin_hash, hash('sha256', $admin_salt . $PHP_AUTH_PW))) auth(); 
   } 



  function dbconn(){ 
        $connect = mysql_connect(GOPRINT_DB_HOST, GOPRINT_DB_USER, GOPRINT_DB_PASS); 
        mysql_select_db(GOPRINT_DB_NAME, $connect); 
        return $connect; 
    } 

?> 