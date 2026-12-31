
 <link rel='stylesheet' type='text/css' href='css.css'>

<?php
// bgcolor
 $b1 = "#888877";
 $b2 = "white";

// 가격
 $many = "500";
 $quick = "0";
 $taekbae = "0";
 $pyoji = "60000";
 $sokji = "77000";
 $joongchul = "100";
 $moosun = "80";
 $p16_32_500 = ($quick + $taekbae + $pyoji + $sokji + ($moosun * $many)) / $many ;
?>

<TABLE border=1 bordercolor="black" cellpadding=0 cellspacing=0 align="center" width="500" style="margin:0 0 0 0" >
 <TR bgcolor="<?=$b1?>" height=32><TD align=center colspan=10><b><font color=white>16절 노트 가격표 (표지 180아트 단면인쇄 무코팅)</font></b>
 <TR bgcolor="<?=$b2?>" height=32>
    <TD align=center>수량
    <TD align=center>속지32페이지
    <TD align=center>속지40페이지
    <TD align=center>속지48페이지
 <TR bgcolor="<?=$b2?>" height=32>
    <TD align=center>500 권
    <TD align=center><?=number_format((float)$p16_32_500)?>
    <TD align=center>
    <TD align=center>
 <TR bgcolor="<?=$b2?>" height=32>
    <TD align=center>1000 권
    <TD align=center><?=number_format((float)$p16_32_1000)?>
    <TD align=center>
    <TD align=center>
 <TR bgcolor="<?=$b2?>" height=32>
    <TD align=center>2000 권
    <TD align=center><?=number_format((float)$p16_32_1000)?>
    <TD align=center>
    <TD align=center>
 <TR bgcolor="<?=$b2?>" height=32>
    <TD align=center>3000 권
    <TD align=center><?=number_format((float)$p16_32_3000)?>
    <TD align=center>
    <TD align=center>
 <TR bgcolor="<?=$b2?>" height=32>
    <TD align=center>4000 권
    <TD align=center><?=number_format((float)$p16_32_4000)?>
    <TD align=center>
    <TD align=center>
 <TR bgcolor="<?=$b2?>" height=32>
    <TD align=center>5000 권
    <TD align=center><?=number_format((float)$p16_32_5000)?>
    <TD align=center>
    <TD align=center>
</TABLE>