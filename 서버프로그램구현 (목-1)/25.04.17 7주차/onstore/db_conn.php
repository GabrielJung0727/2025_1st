<?php

$sname= "localhost";
$uname= "root";
$password = "";
$db_name = "onstore";

$conn = mysqli_connect($sname, $uname, $password, $db_name);
//연결성공시 변수에 true값이 저장 
if (!$conn) {
	echo "연결이 실패하였습니다!";
}