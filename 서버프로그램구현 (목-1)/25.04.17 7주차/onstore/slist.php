<html>
<head>
	<title>판매조회</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>

<?php
include "db_conn.php";
$sql = "SELECT * FROM sales";
//변수 $sql은 SQL문을 저장
$result = mysqli_query($conn, $sql);
echo "<h1>판매 조회 결과 </h1>";
echo "<table border=1>";
echo "<tr><td>판매번호</td><td>구매자id</td><td>구매자이름</td><td>상품코드</td><td>상품이름</td><td>상품가격</td><td>구매량</td><td>지불금액</td>
<td>발생포인트</td></tr>";
while($row = mysqli_fetch_array($result)){
	echo "<tr>";
	echo "<td>", $row['saleno'], "</td>";
	echo "<td>", $row['id'], "</td>";
	echo "<td>", $row['name'], "</td>";
	echo "<td>", $row['pcode'], "</td>";
	echo "<td>", $row['pname'], "</td>";
	echo "<td>", $row['price'], "</td>";
	echo "<td>", $row['amount'], "</td>";
	echo "<td>", $row['total'], "</td>";
	echo "<td>", $row['sp'], "</td></tr>";
}

echo "</table>";
?>

<a href="adminhome.php">관리자 홈으로</a>