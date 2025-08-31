<html>
<head>
<title>상품정보수정</title>
<link rel="stylesheet" type="text/css" href="style.css">
</head>


















<body>
<?php
include "db_conn.php";
$pcode = $_POST['pcode'];
$pname = $_POST['pname'];
$maker = $_POST['maker'];
$price = $_POST['price'];
$stock = $_POST['stock'];
$sql = "update prods set pname='".$pname."',maker='".$maker."'
,price='".$price."',stock='".$stock."' where pcode='".$pcode."'";
mysqli_query($conn, $sql);
?>
<h1>정보수정확인</h1>
<?php
echo "제품코드 : ".$pcode."<br>";
echo "제품명 : ".$pname."<br>";
echo "제조회사 : ".$maker."<br>";
echo "가격 : ".$price."<br>";
echo "재고 : ".$stock."<br>";
mysqli_close($conn);
?>
<a href="adminhome.php" class="sa">관리자페이지로</a>
</body>
</html>
