<?php
// 데이터베이스 접속 정보
//
// [로컬 테스트용 기본값]
//   호스트 127.0.0.1 / 사용자 bimchi / 비밀번호 ut7478 / DB bimchi
//
// [카페24 호스팅에 올릴 때]
//   아래 값을 카페24에서 만든 DB 정보로 바꾸세요.
//   보통 호스트는 'localhost' 입니다.
if (!defined('GOPRINT_DB_HOST')) define('GOPRINT_DB_HOST', '127.0.0.1');
if (!defined('GOPRINT_DB_USER')) define('GOPRINT_DB_USER', 'bimchi');
if (!defined('GOPRINT_DB_PASS')) define('GOPRINT_DB_PASS', 'ut7478');
if (!defined('GOPRINT_DB_NAME')) define('GOPRINT_DB_NAME', 'bimchi');
if (!defined('GOPRINT_DB_PORT')) define('GOPRINT_DB_PORT', 3306);
