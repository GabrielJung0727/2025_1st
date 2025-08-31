

<html>
<head>
	<title>HOME</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
     <h1>관리자님 환영합니다.</h1>
	 <form method="post">
     	<button type="submit" formaction="mlist.php">회원목록조회</button>
		<!-- 각 버튼을 누를때마다 다른 페이지로 이동하게 한다. -->
		<button type="submit" formaction="pinsert.php">상품등록</button>
		<button type="submit" formaction="pupdate.php">상품수정</button>
		<button type="submit" formaction="plist.php">상품목록조회</button>
		<button type="submit" formaction="slist.php">판매현황조회</button>
     </form>
     <a href="logout.php">Logout</a>
</body>
</html>

