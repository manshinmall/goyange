<?php
// Usage: php import_road_addresses.php <path-to-txt-file>
// The input file must be the "도로명주소 한글" DB (pipe- or tab-delimited) from business.juso.go.kr.
if ($argc < 2) { fwrite(STDERR, "Usage: php import_road_addresses.php <file>\n"); exit(1); }
$file = $argv[1];
if (!is_readable($file)) { fwrite(STDERR, "Cannot read $file\n"); exit(1); }

include "lib/func.php";
$connect = dbconn();
mysql_select_db("bimchi", $connect);
mysql_query("SET NAMES utf8", $connect);

$fh = fopen($file, "r");
if (!$fh) { fwrite(STDERR, "open failed\n"); exit(1); }

// detect delimiter from first non-empty line
$first = '';
while (($line = fgets($fh)) !== false) {
    $line = trim($line);
    if ($line !== '') { $first = $line; break; }
}
rewind($fh);
$delim = (strpos($first, '|') !== false) ? '|' : "\t";

$count = 0; $batch = 0; $sql = '';
while (($line = fgets($fh)) !== false) {
    $line = rtrim($line, "\r\n");
    if (trim($line) === '') continue;
    $cols = explode($delim, $line);
    if (count($cols) < 17) continue;
    // skip header line
    if (preg_match('/도로명주소관리번호|시도명/', $cols[0])) continue;

    $sido = mysql_real_escape_string(trim($cols[2]));
    $sigungu = mysql_real_escape_string(trim($cols[3]));
    $eup = mysql_real_escape_string(trim($cols[4]));
    $ri = mysql_real_escape_string(trim($cols[5]));
    $roadname = mysql_real_escape_string(trim($cols[10]));
    $bmain = (int)$cols[12];
    $bsub = (int)$cols[13];
    $zip = mysql_real_escape_string(trim($cols[16]));
    $bname = mysql_real_escape_string(trim($cols[21]));
    if ($bname === '' && isset($cols[22])) $bname = mysql_real_escape_string(trim($cols[22]));

    $jibun = trim($cols[7]) . (trim($cols[8]) !== '' && (int)$cols[8] > 0 ? '-' . trim($cols[8]) : '');
    if (trim($cols[6]) === '1') $jibun = '산 ' . $jibun;
    $full_road = $sido . ' ' . $sigungu . ' ' . ($eup !== '' ? $eup . ' ' : '') . $roadname . ' ' . $bmain . ($bsub > 0 ? '-' . $bsub : '');
    $full_jibun = $sido . ' ' . $sigungu . ' ' . $eup . ($ri !== '' ? ' ' . $ri : '') . ' ' . $jibun;
    $full_road_e = mysql_real_escape_string($full_road);
    $full_jibun_e = mysql_real_escape_string($full_jibun);

    $sql .= "INSERT INTO road_addresses (zipcode,sido,sigungu,eupmyeondong,ri,roadname,building_main,building_sub,building_name,full_road,full_jibun) VALUES ('$zip','$sido','$sigungu','$eup','$ri','$roadname',$bmain,$bsub,'$bname','$full_road_e','$full_jibun_e');\n";
    $count++;
    if ($count % 500 == 0) {
        mysql_query("START TRANSACTION", $connect);
        $res = mysql_query($sql, $connect);
        if (!$res) { fwrite(STDERR, "ERR: " . mysql_error($connect) . "\n"); }
        mysql_query("COMMIT", $connect);
        $sql = '';
        fwrite(STDERR, "imported $count\n");
    }
}
if ($sql !== '') {
    mysql_query("START TRANSACTION", $connect);
    mysql_query($sql, $connect);
    mysql_query("COMMIT", $connect);
}
fclose($fh);
mysql_close($connect);
fwrite(STDERR, "Done. Total rows: $count\n");
?>