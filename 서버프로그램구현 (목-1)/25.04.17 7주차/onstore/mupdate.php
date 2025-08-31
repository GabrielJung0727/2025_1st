<?php 
include "db_conn.php";
session_start();

if (isset($_SESSION['id'])) {
	$id = $_SESSION['id'];
 $sql = "SELECT id,name,hp,address,points FROM users WHERE id='$id'";
		$result = mysqli_query($conn, $sql);
		$row=mysqli_fetch_array($result);
		$id = $row['id'];
        $name = $row['name'];
		$hp = $row['hp'];
		$address = $row['address'];
		$points = $row['points'];
		
?>
<html>
<head>
	<title>UPDATE</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<h1>회원정보수정</h1>
<form name="mupdate" method="post">
<label>i&nbsp;&nbsp;&nbsp;&nbsp;d</label>
<input type="text" name="id" value=<?php echo $id ?> readonly><br>
<label>이&nbsp;&nbsp;름</label><input type="text" name="name" value=<?php echo $name ?>><br>
<label>휴대폰</label><input type="text" name="hp" value=<?php echo $hp ?>><br>
<label>주 소</label><input type="text" name="address" value=<?php echo $address ?>><br>
<label>포인트</label><input type="text" name="points" value=<?php echo $points ?> readonly><br>
<button type="submit" formaction="mupdate_c.php">정보수정</button>
</body>
</form>
<?php }
 ?>
 