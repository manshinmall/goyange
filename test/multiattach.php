<?php
if ($mode == "mailsend") {

 #### 첨부파일 제한 용량 (단위:MB) ####
 $limit = 5;

 #### 에러 발생시 back("에러문",이동할 페이지수) 함수를 사용하여 에러출력 후 지정한 페이지 수만큼 뒤로 이동 ####
 function back($str,$no=-1) {
  echo "<script>
  window.alert(\"".$str."\")
  history.go(".$no.")
  </script>
  ";
 }

 #### 받는사람 이메일 체크 ####
 if (!ereg("([^[:space:]]+)",$to)) {
  back("메일을 받는사람의 메일주소가 필요합니다.");
  exit;
 }

 if (!ereg("([a-zA-Z0-9,_]{2,15})@([a-zA-Z0-9]{2,15}).([a-zA-Z0-9]{2,15})", $to, $regs)) {
  back("받는사람의 Email 주소 형식이 틀립니다. [예] yourmail@server.domain");
  exit;
 }

 #### 메일제목 체크 ####
 if (!ereg("([^[:space:]]+)",$subject)) {
  back("메일 제목이 없습니다. 메일 제목을 입력해 주십시오.");
  exit;
 }

 #### 시작부분 --$boundary , 마침부분 --$boundary-- : 반드시 추가할 것 ####
 #### 이메일 내용 구분자 설정 ####
 $boundary = "----".uniqid("part");

 #### 헤더생성 ####
 $header .= "Return-Path: $from\r\n";                      // 반송 이메일 주소
 $header .= "From: $from\r\n";                         // 보내는 사람 이메일 주소
 $header .= "MIME-Version: 1.0\r\n";                      // MIME 버전 표시
 $header .= "Content-Type: Multipart/mixed; boundary=\"$boundary\"";        // 구분자 설정

 #### 여기부터는 이메일 본문 생성 ####
 $mailbody .= "This is a multi-part message in MIME format.\r\n\r\n";
 $mailbody .= "--$boundary\r\n";                        // 내용 구분자 시작

 // 내용 : 텍스트, html, 한글
 $mailbody .= "Content-Type: text/html; charset=\"ks_c_5601-1987\"\r\n";
 // 암호화 방식
 $mailbody .= "Content-Transfer-Encoding: base64\r\n\r\n";
 // 내용을 암호화
 $mailbody .= base64_encode(nl2br($body))."\r\n\r\n";

 #### 첨부 파일 개수만큼 루프를 돌면서 본문에 추가함 ####
 for ($i=0; $i<count($userfile); $i++) {

  if ($userfile[$i]) {

   if ($userfile_size[$i] > ($limit * 1024 * 1024)) {
    back(($i+1)."번째 첨부파일이 제한용량(".$limit."MB)을 초과하였습니다.");
    exit;
   }

   $filename = basename($userfile_name[$i]);                 // 파일명 추출
   $fp = fopen($userfile[$i], "r");                       // 파일 open
   $file = fread($fp, $userfile_size[$i]);                    // 파일 read
   fclose($fp);                              // 파일 close

   ## 파일첨부 ##
   $mailbody .= "--$boundary\r\n";                      // 내용 구분자 시작 [ 첨부파일 ]
   $mailbody.= "Content-Type: ".$userfile_type[$i]."; name=\"".$filename."\"\r\n";   // 내용
   $mailbody .= "Content-Transfer-Encoding: base64\r\n";             // 암호화 방식
   $mailbody .= "Content-Disposition: attachment; filename=\"".$filename."\"\r\n\r\n"; // 첨부파일임을 알림
   //$mailbody .= ereg_replace("(.{80})","\\1\r\n",base64_encode($file));      // 파일내용 암호화 : 느린함수
   $mailbody .= chunk_split(base64_encode($file), 76, "\r\n");           // 파일내용 암호화
  }
 }
 
 $mailbody .= "--$boundary--";                         // 내용 구분자 마침


 #### 메일 전송 시작 ####
 if (!mail($to,addslashes($subject),$mailbody,$header)) back("이메일 발송해 실패 하였습니다.");
 else echo "<script>alert('메일을 발송하였습니다.');location.replace('?');</script>";

} else {
?>
<html>
 <head>
 </head>
 <body text="white" link="#CDEFFF" vlink="#DCD8FF" alink="#FFD2CD">
  <form method="post" name="form" enctype="multipart/form-data" action="">
  <table border="0" width="600">  
  <input type="hidden" name="mode" value="mailsend">
   <tr>
    <td width="200" bgcolor="#5584AA"><p align="center">받는사람  Email</td>
    <td><p><input type="text" name="to" size="30"></td>
   </tr>
   <tr>
    <td width="200" bgcolor="#5584AA"><p align="center">보내는사람 Email</td>
    <td><p><input type="text" name="from" size="30"></td>
   </tr>
   <tr>
    <td width="200" bgcolor="#5584AA"><p align="center">제 목</td>
    <td><p><input type="text" name="subject" size="50"></td>
   </tr>
   <tr>
    <td width="200" bgcolor="#5584AA"><p align="center">내 용</td>
    <td><p><textarea name="body" rows="10" cols="55"></textarea>
   </tr>
   <tr>
    <td width="200" bgcolor="#5584AA"><p align="center">첨 부</td>
    <td>
     <input type="file" name="userfile[]" size="30"><br>
     <input type="file" name="userfile[]" size="30"><br>
     <input type="file" name="userfile[]" size="30"><br>
     <input type="file" name="userfile[]" size="30"><br>
     <input type="file" name="userfile[]" size="30">
    </td>
   </tr>
   <tr>
    <td colspan="2" align="center"><br>
     <input type="submit" name="send" value="편지보내기">
     <input type="reset" name="cancel" value="내용지우기">
    </td>
   </tr>
  </table>
  </form>
 </body>
</html>
<?php } ?>

 