<?php 
    require_once __DIR__ . '/../lib/compat.php';

    $id = "bimchi"; 
    $pw = "ut7478kjh"; 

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
      if($id != $PHP_AUTH_USER or $pw != $PHP_AUTH_PW) auth(); 
   } 



  function dbconn(){ 
        $connect = mysql_connect(GOPRINT_DB_HOST, GOPRINT_DB_USER, GOPRINT_DB_PASS); 
        mysql_select_db(GOPRINT_DB_NAME, $connect); 
        return $connect; 
    } 

?> 