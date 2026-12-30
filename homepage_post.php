<?php 
   session_start();   // 제일 먼저 들어와야 함
   $session_id = session_id(); 

   include "lib/func.php";
   $connect = dbconn();

//  $query = "select * from Go_member where member_id = '$to_id' " ; 
//  $result = mysql_query($query, $connect); 
//  $data = mysql_fetch_array($result);
?>

<?php
//  if(!$subject) Error('제목을 입력하세요.');
//  if(!$memo) Error('내용을 입력하세요.');
?>

<?php
  move_uploaded_file($upfile,"./attach/".$upfile_name);
  $upfile = $upfile_name;


    $regdate = date("Y-m-d H:i:s");
    $q = "insert into Go_homepage(company,name,tel,hp,email,homepy,homepyref1,homepyref2,memo,upfile,regdate) 
          values('$company','$name','$tel','$hp','$email','$homepy','$homepyref1','$homepyref2','$memo','$upfile','$regdate') ";
    $r = mysql_query($q, $connect);


  if (!$_SESSION['member_id']){ 
    $from_id = "비회원";
    } else {
    $from_id = $_SESSION['member_id'];
    }

    $regdate = date("Y-m-d H:i:s");
    $to_id = "bimchi" ;
    $subject = "홈페이지 견적의뢰" ;
    $memo = "$memo + $tel + $hp + $email + $homepy + $homepyref1 + $homepyref2 + $upfile";
    $q = "insert into Go_msg(to_id,from_id,subject,memo,regdate) 
          values('$to_id','$from_id','$subject','$memo','$regdate') ";
    $r = mysql_query($q, $connect);

    mysql_close($connect); 	
?> 

<script> 
    alert ("견적문의가 접수되었습니다. 감사합니다.");
    alert ("메인화면으로 이동합니다.");
    location.replace("main.htm"); 
</script> 

