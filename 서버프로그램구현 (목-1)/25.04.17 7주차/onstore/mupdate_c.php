<html>
<head>
	<title>UPDATE</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<?php
include "db_conn.php";
  $id = $_POST["id"];
  //id라는 이름의 텍스트박스에 입력값을 변수에 저장 
  $name = $_POST["name"];
  $hp = $_POST["hp"];
  $addr = $_POST["addr"];
  $points = $_POST["points"];
  $sql = "update users set name='".$name."',hp='".$hp."',addr='".$addr."',points=".$points.
  " where id='".$id."'";
  //update 테이블이름 set 필드이름=값,필드이름=값,... where 기본키필드값 = 값
mysqli_query($conn, $sql);
?>
<h1>정보수정 확인 </h1>
<?php 
 echo "id : ".$id."<br>";
 echo "이름 : ".$name."<br>";
 echo "휴대폰:".$hp."<br>";
 echo "주소 : ".$addr."<br>";
 echo "포인트:".$points."<br>";
mysqli_close($conn);
?>
 <a href="home.php" class="ca">home으로 </a>
</body>
</html>