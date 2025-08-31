<html>
<head>
	<title>Member List</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<?php
include "db_conn.php";
$sql = "select id,name,hp,address,points from users";
//select 불러올 필드이름 from 테이블이름 
//변수 $sql은 SQL문을 저장
$result= mysqli_query($conn, $sql);
echo "<h1>회원 조회 결과 </h1>";
echo "<table border=1>";
echo "<tr><td>아이디</td><td>이 름</td><td>휴대폰</td>
      <td>주 소</td><td>포인트</td> </tr>";
while($row=mysqli_fetch_array($result)){
	//불러온 결과셋이 여러개이기 때문에 while문을 사용해야 한다. 
echo "<tr>";	
echo"<td>".$row['id']."</td>";	
echo"<td>".$row['name']."</td>";
echo"<td>".$row['hp']."</td>"; 
echo"<td>".$row['address']."</td>";
echo"<td>".$row['points']."</td></tr>";
}
mysqli_close($conn);
//데이터가 저장된 후 DB연결 종료
echo"</table>";
?>
<a href="adminhome.php">관리자 홈으로 </a>
</body>
</html>