<html>
<head>
	<title>LOGIN</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
     <form method="post">
     	<h2>로그인</h2>
     	<?php if (isset($_GET['error'])) { ?>
     		<p class="error"><?php echo $_GET['error']; ?></p>
     	<?php } ?>
		<label>아이디</label>
     	<input type="text" name="id" placeholder="아이디"><br>
     	<label>비밀번호</label>
     	<input type="password" name="pw" placeholder="비밀번호"><br>
     	<button type="submit" formaction="login.php">로그인</button>
		<button type="submit" formaction="admin.php">관리자</button>
          <a href="signup.php" class="ca">회원가입 페이지로</a>
     </form>
</body>
</html>
