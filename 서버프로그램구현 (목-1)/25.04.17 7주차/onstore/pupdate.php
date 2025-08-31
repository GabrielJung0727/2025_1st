<?php
include "db_conn.php";
if($_SERVER["REQUEST_METHOD"] === "POST") {
	if(isset($_POST['pcode'])){
		$pcode = $_POST["pcode"];
		$sql = "SELECT * FROM prods WHERE pcode='$pcode'";
		$result = mysqli_query($conn, $sql);
		$row=mysqli_fetch_array($result);
	if($row != null){
		$pcode = $row['pcode'];
		$pname = $row['pname'];
		$maker = $row['maker'];
		$price = $row['price'];
		$stock = $row['stock'];
	} else {
		echo "조회 실패";
	}
	}
}
?>
<head>
<title>상품정보수정</title>
<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<h1>상품정보조회</h1>
<form name="pupdate" method="post">
상품코드: <select name="pcode">
<?php 
$sql2 = "select pcode from prods";
//변수 $sql은 SQL문을 저장
$result= mysqli_query($conn, $sql2);
while($row=mysqli_fetch_array($result)){
	?>
<option value="<?php echo $row['pcode']; ?>" >
<?php echo $row['pcode']; ?>
</option>
<?php }	?>
</select>
<button type="submit" formaction="pupdate.php">검색</button>
</form>
<?php if (isset($_POST['pcode'])): ?>
<h1>상품정보수정</h1>
<form name="pupdate" method="post">
<label>상품코드</label>
<input type="text" name="pcode" value=<?php echo $pcode ?> readonly><br>
<label>상품명</label><input type="text" name="pname" value=
<?php echo $pname ?>><br>
<label>제조회사</label><input type="text" name="maker" value=
<?php echo $maker ?>><br>
<label>가&nbsp;&nbsp;격</label>
<input type="text" name="price" value=<?php echo $price ?>><br>
<label>재&nbsp;&nbsp;고</label>
<input type="text" name="stock" value=<?php echo $stock ?>><br>
<button type="submit" formaction="pupdate_c.php">정보수정</button>
<?php endif; ?>
</body>
</form>
