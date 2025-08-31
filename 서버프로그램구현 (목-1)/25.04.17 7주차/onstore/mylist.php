<html>
<head>
	<title>UPDATE</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>

<?php 
include "db_conn.php";
session_start();

if (isset($_SESSION['id'])) {
	$id = $_SESSION['id'];
 $sql = "select * from sales where id='".$id."'";
//변수 $sql은 SQL문을 저장
$result= mysqli_query($conn, $sql);
echo "<h1>상품 구매 결과 </h1>";
echo "<table border=1>";
echo "<tr><td>상품코드</td><td>상품명</td><td>가격</td>
<td>수량</td><td>구매액</td><td>발생포인트</td></tr>";
while($row=mysqli_fetch_array($result)){
echo "<tr>";	
echo"<td>".$row['pcode']."</td>";	
echo"<td>".$row['pname']."</td>";
echo"<td>".$row['price']."</td>";
echo"<td>".$row['amount']."</td>";
echo"<td>".$row['total']."</td>";
echo"<td>".$row['sp']."</td></tr>";
}
echo"</table>";
mysqli_close($conn);
}
		
?>
<body>
 <a href="home.php">홈으로</a>
</body>
</html>