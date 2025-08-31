<head>
	<title>상품 조회</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<?php
include "db_conn.php";
$sql = "select * from prods";
//변수 $sql은 SQL문을 저장
$result= mysqli_query($conn, $sql);
echo "<h1>상품 조회 결과 </h1>";
echo "<table border=1>";
echo "<tr><td>상품코드</td><td>상품명</td><td>제조회사</td>
<td>가격</td><td>재고</td></tr>";
while($row=mysqli_fetch_array($result)){
echo "<tr>";	
echo"<td>".$row['pcode']."</td>";	
echo"<td>".$row['pname']."</td>";
echo"<td>".$row['maker']."</td>";
echo"<td>".$row['price']."</td>";
echo"<td>".$row['stock']."</td></tr>";
}
echo"</table>";

?>
<?php
mysqli_close($conn);
?>
<a href="adminhome.php" >관리자 홈으로 </a>