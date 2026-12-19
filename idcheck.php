<?
   include "lib/func.php";
   $connect = dbconn();
?>

<html>
<head>
<title>아이디중복검사</title>
<link rel='stylesheet' href='css.css' type='text/css'>

<script type="text/JavaScript">
function validation() {
 if (!document.idCheck.member_id.value) {
  alert("아이디를 입력해 주세요.");
  document.idCheck.member_id.focus();
  return false;
 } else if (document.idCheck.member_id.value.length < 4 || document.idCheck.member_id.value.length > 9) {
  alert ("아이디는 영문으로 4~8자만 입력하세요.");
  document.idCheck.member_id.focus();
  return false;
 } else {
  document.idCheck.submit();
 }
}

function UpdateId() {
 opener.document.memberForm.member_id.value = document.idCheck.member_id.value;
 opener.document.memberForm.pw1.focus();
 self.close();
}
</script>
</head>
<body>
<form name="idCheck" method="post" action="" onsubmit="return false;">

<?
if (isset($_POST['member_id'])) {
 $member_id = $_POST['member_id'];
} else {
 $member_id = $_GET['member_id'];
}

$record = mysql_fetch_row(mysql_query("select count(no) from Go_member where member_id='$member_id'"));

if (!$record[0]) {
?>
<p align=center><img src="img/idcheck1_2.gif"></p>
<center><font size="2">입력하신 아이디 (<b><?=$member_id?></b>) 는<br><br>사용하실 수 있는 아이디 입니다.</font><br><br>
<input type="hidden" name="member_id" value="<?=$member_id?>">
<input type="button" value="사용하기" onclick="UpdateId();">&nbsp;&nbsp;&nbsp;<input type="button" value="뒤로가기" onclick="history.go(-1);"></center>
<?
} else {
?>
<p align=center><img src="img/idcheck1_2.gif"></p>
<center><font size="2">입력하신 아이디 (<b><?=$member_id?></b>) 는 이미 존재하는 아이디 입니다.<br><br>다른 아이디를 입력해 주세요.</font><center><br>
 <center><input type="text" name="member_id" size="12" style="ime-mode:disabled">&nbsp;<input type="button" value="찾기" onclick="validation();">
 </center><br>
<script type="text/JavaScript">
document.idCheck.member_id.focus();
</script>
<?
}
?>

</form>
</body>
</html>

<?
   mysql_close($connect);
?>

