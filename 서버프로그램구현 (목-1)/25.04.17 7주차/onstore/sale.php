<html>
<head>
<title>상품판매</title>
<link rel="stylesheet" type="text/css" href="style.css">
</head>
<?php 
session_start();
include "db_conn.php";
if (isset($_SESSION['id']) ) {
$id = $_SESSION['id'];
$sql = "SELECT name FROM users WHERE id='$id' ";
		$result = mysqli_query($conn, $sql);
		$row=mysqli_fetch_array($result);
$name =	$row['name'];	
//$row['필드명'] : 해당 필드에 저장되어 있는 값을 불러와서 변수에 저장
$pcode =$_POST["pcode"];
//$_POST["컴포넌트(텍스트박스 등) 이름"]: 해당 컴포넌트에 입력값을 받아와서 변수에 저장 
$sql = "SELECT pname,price FROM prods WHERE pcode='$pcode' ";
		$result = mysqli_query($conn, $sql);
		$row=mysqli_fetch_array($result);
$pname =$row['pname'];
$price =$row['price'];			
$amount =$_POST["amount"];
$total = $price * $amount;
$sp = $total * 0.01;
	//발생포인트를 계산
$sql = "INSERT INTO sales(id,name,pcode, pname, price,
   amount,total,sp) VALUES('$id', '$name', '$pcode',
   '$pname', $price, $amount,$total,$sp)";
   mysqli_query($conn, $sql);
  $sql = "SELECT stock FROM prods WHERE pcode='$pcode' ";
		$result = mysqli_query($conn, $sql);
		$row=mysqli_fetch_array($result); 
	$stock =$row['stock'];	
	$stock= $stock -$amount;
	//해당 상품의 재고를 불러와서 판매수량만큼 빼준다.
$sql = "update prods set stock=".$stock." where pcode='".$pcode."'";
	mysqli_query($conn, $sql);
$sql = "SELECT points FROM users WHERE id='$id'";
		$result = mysqli_query($conn, $sql);
		$row=mysqli_fetch_array($result); 
	$points =$row['points'];
	$points = $points+$sp;
$sql = "update users set points=".$points." where id='".$id."'";
//해당 사람의 포인트를 수정 
	mysqli_query($conn, $sql);
	
	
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
<a href="plist_m.php" class="ca">상품조회페이지로 </a>
