<?if($cata == "namecard" || $cata == "jundan"){?>

<? if($_SESSION['chu1000'] == "printmong"){?>
    <img src="img/proa_estimate_ask_img2_printmong.gif">
<?} else if($_SESSION['chu1000'] == "hunminprint"){ ?>
    <img src="img/proa_estimate_ask_img2_hunminprint.gif">
<?}else{?>
    <img src="img/proa_estimate_ask_img2.gif">
<?}?>

<?}else{?>

<? if($_SESSION['chu1000'] == "printmong"){?>
    <img src="img/proa_estimate_ask_img_printmong.gif">
<?} else if($_SESSION['chu1000'] == "hunminprint"){ ?>
    <img src="img/proa_estimate_ask_img_hunminprint.gif">
<?}else{?>
    <img src="img/proa_estimate_ask_img.gif">
<?}?>

<?}?>
