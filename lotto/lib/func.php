<?php
  require_once __DIR__ . '/../../lib/compat.php';

  function dbconn(){
  	  $connect = mysql_connect(GOPRINT_DB_HOST, GOPRINT_DB_USER, GOPRINT_DB_PASS) or die(mysql_error());
  	  mysql_select_db(GOPRINT_DB_NAME, $connect) or die("DB를 선택할 수 없습니다.");
   	  return $connect;
  }


  // 에러메세지 출력함수 
  function Error($msg){ 
    echo " 
    <script> 
       window.alert('$msg'); 
       history.back(1); 
    </script> 
    "; 
    exit; 
    } 

  function movepage($url){ 
     echo " 
     <script> 
        location.href='$url'; 
     </script>  
     ";   
  } 



	// 메일 보내는 함수
	function zb_sendmail($type, $to, $to_name, $from, $from_name, $subject, $comment, $cc="", $bcc="") {
		$recipient = "$to_name <$to>";

		if($type==1) $comment = nl2br($comment);

		$headers = "From: $from_name <$from>\n";
		$headers .= "X-Sender: <$from>\n";
		$headers .= "X-Mailer: PHP ".phpversion()."\n";
		$headers .= "X-Priority: 1\n";
		$headers .= "Return-Path: <$from>\n";

		if(!$type) $headers .= "Content-Type: text/plain; ";
		else $headers .= "Content-Type: text/html; ";
		$headers .= "charset=euc-kr\n";

		if($cc)  $headers .= "cc: $cc\n";
		if($bcc)  $headers .= "bcc: $bcc";

		$comment = stripslashes($comment);
		$comment = str_replace("\n\r","\n", $comment);

		return mail($recipient , $subject , $comment , $headers);

	}  
?>