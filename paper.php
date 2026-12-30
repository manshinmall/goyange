<html>
<head>
 <title>재질보기</title>
 <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
 <link rel='stylesheet' type='text/css' href='css.css'>

<script language="JavaScript">
<!--
function chImg(id,img_no) {
 eval(id+".src='/img/namecard_sample/"+img_no+".gif'")
}
// -->
</script>

<style>
.f1 { font-weight:bold; font-size:14px; color:mediumpurple; }
.f2 { font-size:12px; color:gray; }
p{font size=11pt;}
</style>

</head>
<body style="margin:0px;">


<p align=center>
<table width="680" border="0" cellspacing="0" cellpadding="0" align=center height=50 style="filter:progid:DXImageTransform.Microsoft.Gradient(endColorStr=#999999, startColorStr=black, gradientType=5);">
 <tr><td align=center><font size=5 color="white"><img src="myimg/paper_title_text.png"></font>
 <tr><td height=5 bgcolor="darkgray"></font>
</table>
</p>


		      <table width="650" border="0" cellspacing="0" cellpadding="0" align=center>
              <tr>
                <td width="320">


<?php
  $cnt = 16; // 샘플개수

  $imgcount[1] = "5";  // 작은이미지수
  $subject[1] = "코팅명함";
  $memo[1] = "스노우화이트지에 인쇄 후 무광택으로 코팅을 한 명함. 구김이 없고 찢어지지 않으며 때가 묻지 않아 일반적으로 많이 사용됩니다. 코팅이 되어 있어 물에 잘 젖지 않으며, 수성펜 또는 연필로 글씨가 잘 써지지 않고 도장이 잘 찍히지 않습니다.";
  $thickness[1] = "200스노우";
  $yongdo[1] = "홍보용명함 / 일반명함용";
  $link[1] = "{$g4['path']}/namecard_ilban.php";

  $imgcount[2] = "4";  // 작은이미지수
  $subject[2] = "비코팅명함";
  $memo[2] = "면이 곱고 고르며, 순백색의 광택이 없는 고급 스노우화이트지입니다. 글씨가 잘 써지며 도장도 찍힙니다.";
  $thickness[2] = "250스노우";
  $yongdo[2] = "홍보용명함 / 일반명함용";
  $link[2] = "{$g4['path']}/namecard_ilban.php";

  $imgcount[3] = "1";  // 작은이미지수
  $subject[3] = "휘라레명함";
  $memo[3] = "표면에 미세한 격자무늬가로 촘촘하게 엠보처리가 되어 있어 견고하며 고급스럽고 깔끔함.";
  $thickness[3] = "216g";
  $yongdo[3] = "개인명함용 / 회사명함용";
  $link[3] = "{$g4['path']}/namecard_huilale.php";

  $imgcount[4] = "2";  // 작은이미지수
  $subject[4] = "반누보지명함";
  $memo[4] = "아주 밝은 아이보리색이 드러나지 않게 살짝 깔려 있어 산뜻하면서도 중후하여 자꾸 볼수록 더 고급스러움.
              고급명함의 대명사로 통함.
              무난하면서 고급스러운 명함을 원할때 적합
              표면 광택이 없는 부드럽고 고급스러운 수입지";
  $thickness[4] = "186g";
  $yongdo[4] = "개인명함용 / 회사명함용";
  $link[4] = "{$g4['path']}/namecard_nubo.php";

  $imgcount[5] = "1";  // 작은이미지수
  $subject[5] = "스타드림화이트명함";
  $memo[5] = "표면전체를 백색펄로 특수처리해 반짝반짝 윤이 나는 고품격 수입지입니다.";
  $thickness[5] = "240g";
  $yongdo[5] = "개인명함용 / 회사명함용";
  $link[5] = "{$g4['path']}/namecard_stardream.php";

  $imgcount[6] = "1";  // 작은이미지수
  $subject[6] = "스타드림실버명함";
  $memo[6] = "표면전체를 은색펄로 특수처리해 반짝반짝 윤이 나는 고품격 수입지입니다.";
  $thickness[6] = "240g";
  $yongdo[6] = "개인명함용 / 회사명함용";
  $link[6] = "{$g4['path']}/namecard_stardream.php";

  $imgcount[7] = "1";  // 작은이미지수
  $subject[7] = "스타드림골드명함";
  $memo[7] = "표면전체를 금색펄로 특수처리해 반짝반짝 윤이 나는 고품격 수입지입니다.";
  $thickness[7] = "240g";
  $yongdo[7] = "개인명함용 / 회사명함용";
  $link[7] = "{$g4['path']}/namecard_stardream.php";

  $imgcount[8] = "3";  // 작은이미지수
  $subject[8] = "팝셋화이트펄명함";
  $memo[8] = "순백색 표면에 펄이 있어 빛에 비추면 반짝이는 금속펄 처리된 새롭고 현대적인 용지입니다. 보는 각도에 따라 색상이 다르게 보이는 사이버칼라 명함지로서
              개성있고 사이버틱한 명함입니다. ";
  $thickness[8] = "240g";
  $yongdo[8] = "개인명함용 / 회사명함용";
  $link[8] = "{$g4['path']}/namecard_popset.php";

  $imgcount[9] = "2";  // 작은이미지수
  $subject[9] = "유포지명함";
  $memo[9] = "순백색의 표면과 매끄러움을 유지하면서 내구성과 내수성이 강해서 찢어지지 않는  얇은 느낌의 명함입니다.";
  $thickness[9] = "200g";
  $yongdo[9] = "개인명함용 / 회사명함용";
  $link[9] = "{$g4['path']}/namecard_yupo.php";

  $imgcount[10] = "2";  // 작은이미지수
  $subject[10] = "그레이스명함";
  $memo[10] = "우아함과 고상함이 자연스럽게 풍기는 재질로 연미색의 표면처리로 고급스런 인쇄물에 주로 사용됩니다.
               표면에 무늬가 없고 가장 매끄러워 선명도가 뛰어납니다.";
  $thickness[10] = "209g";
  $yongdo[10] = "개인명함용 / 회사명함용";
  $link[10] = "{$g4['path']}/namecard_grace.php";

  $imgcount[11] = "2";  // 작은이미지수
  $subject[11] = "키칼라메탈릭명함";
  $memo[11] = "독특한 펄이 조화를 이루어 새로움을 추구하듯 은은한 금색을 띄우는 재질로서 입체감이 납니다.";
  $thickness[11] = "240g";
  $yongdo[11] = "개인명함용 / 회사명함용";
  $link[11] = "{$g4['path']}/namecard_metalic.php";

  $imgcount[12] = "1";  // 작은이미지수
  $subject[12] = "메탈릭실버명함";
  $memo[12] = "튀지않고 은은한 실버칼라의 부드러움과 고급스러움을 동시에 표출하는 명함입니다. 자연스러운 멋과 품위를 표현하고 싶은 고객들이 주로 사용합니다.";
  $thickness[12] = "";
  $yongdo[12] = "개인명함용 / 회사명함용";
  $link[12] = "{$g4['path']}/namecard_metalic.php";

  $imgcount[13] = "1";  // 작은이미지수
  $subject[13] = "메탈릭골드명함";
  $memo[13] = "명함 자체에서 고급스러움이 묻어나와 품격과 명예를 한층 더 돋보이게 하는 명합니다.";
  $thickness[13] = "";
  $yongdo[13] = "개인명함용 / 회사명함용";
  $link[13] = "{$g4['path']}/namecard_metalic.php";

  $imgcount[14] = "3";  // 작은이미지수
  $subject[14] = "PP화이트명함";
  $memo[14] = "현재 가장 많이 사용하는 카드명함 재질로, 흰색 원단에 다양한 인쇄가 가능합니다.";
  $thickness[14] = "카드재질";
  $yongdo[14] = "개인명함용 / 회사명함용";
  $link[14] = "{$g4['path']}/namecard_card.php";

  $imgcount[15] = "3";  // 작은이미지수
  $subject[15] = "PP실버명함";
  $memo[15] = "PP재질로 은빛바탕이 은은한 고품격 명함";
  $thickness[15] = "카드재질";
  $yongdo[15] = "개인명함용 / 회사명함용";
  $link[15] = "{$g4['path']}/namecard_card.php";

  $imgcount[16] = "2";  // 작은이미지수
  $subject[16] = "PP골드명함";
  $memo[16] = "PP재질로 금빛바탕이 은은한 고품격 명함";
  $thickness[16] = "카드재질";
  $yongdo[16] = "개인명함용 / 회사명함용";
  $link[16] = "{$g4['path']}/namecard_card.php";
?>

<?php	
  for($i=1;$i<=$cnt; $i++){
?>

                 <table width="650" border="0" cellspacing="0" cellpadding="0">
                  <tr><td height=10>
                  <tr>
                    <!-- 큰이미지 -->
                    <td width="321" height="230"><img src="/img/namecard_sample/n_<?=$i?>00_b.gif" name="kim_<?=$i?>"></td>
                    <td width="6"></td>
                  <td width=10></td>
          					<!-- 작은이미지 -->
                    <td width="30">
                    <table width="30" height="230" border="0" cellspacing="0" cellpadding="0">
                      <tr>
                        <td height="8"></td>
                      </tr>
<?php	
  $ea = $imgcount[$i];
  for($j=0;$j<$ea; $j++){
?>
                      <tr>
                        <td><span style="cursor:hand" onMouseover="chImg('kim_<?=$i?>','n_<?=$i?>0<?=$j?>_b')"><img onmouseover="this.style.filter='Alpha(Opacity=50)'"  onmouseout="this.style.filter=''" src="/img/namecard_sample/n_<?=$i?>0<?=$j?>_b.gif" width="30" height="24"></span></td>
                      </tr>
<?php }?>
                      <tr>
                        <td height="4"></td>
                      </tr>

                    </table></td>
        				  <!-- 작은이미지 끝 -->
                  <td width=10></td>
                  <td width=300 valign=top>

        				  <!-- 설명글 시작 -->
                 <table width="280" border="0" cellspacing="0" cellpadding="5" align=center>
                    <tr>
                       <td height=50 valign=top class=f1>| <?=$subject[$i]?> |
                    <tr>
                       <td valign=top class=f2><?=$memo[$i]?>
                    <tr>
                       <td valign=top class=f2>- 두께 : <?=$thickness[$i]?>
                    <tr>
                       <td valign=top class=f2>- 용도 : <?=$yongdo[$i]?>
                         
                 </table>
        				  <!-- 설명글 끝 -->

                  </td>
                  </tr>
                  <tr><td height=10></td></tr>
                </table>

<hr width=651 color=lightgrey size=1>

<?php } ?>

               </td>
             </tr>
          </table>




</body>
</html>