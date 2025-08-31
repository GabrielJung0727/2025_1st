<?php 
session_start();
if (isset($_SESSION['id']) && isset($_SESSION['name'])) {
 ?>
<html>
<head>
	<title>HOME</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
     <h1><?php echo $_SESSION['name']; ?>님 환영합니다.</h1>
	 <form method="post">
     	<button type="submit" formaction="mupdate.php">정보수정</button>
		<button type="submit" formaction="plist_m.php">상품조회</button>
		<button type="submit" formaction="mylist.php">구매내역</button>
		</form>
     <a href="logout.php">Logout</a>
</body>
</html>
<?php 
}else{
     header("Location: index.php");
     exit();
}
 ?>