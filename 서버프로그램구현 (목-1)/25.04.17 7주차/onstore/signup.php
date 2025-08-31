<html>
<head>
	<title>회원 가입</title>
	<link rel="stylesheet" type="text/css" href="style.css">
	<!-- 기존에 작성된 css파일을 이문서에 적용시킨다. -->
</head>
<body>
     <form action="signup-check.php" method="post">
     	<h2>회원 가입</h2>
		<?php if (isset($_GET['error'])) {
             //	isset : 설정된 변수인지 확인하는 함수 ?>
     		<p class="error">
			<!-- <p>는 문단나누기 태그,class값으로 css파일에 적용을 받는다. -->
			<?php echo $_GET['error']; 
			       // error 종류에 따른 메시지를 출력해준다. ?></p>
     	<?php } 
		  if (isset($_GET['success'])) { ?>
               <p class="success"><?php echo $_GET['success']; ?></p>
          <?php } // 회원가입성공 메시지를 받았을때 성공메시지를 출력해준다.?>
		   <label>아이디</label>
          <?php if (isset($_GET['id'])) { ?>
               <input type="text" 
                      name="id" 
                      placeholder="아이디"
                      value="<?php echo $_GET['id']; ?>"><br>
					  <?php }else{ ?>
               <input type="text" 
                      name="id" 
                      placeholder="아이디"><br>
          <?php }
		  //기존에 id값이 존재하면 해당 id를 출력하고, 그렇지 않으면 빈(null) 값이 출력 
		  ?>
		  <label>이 름</label>
          <?php if (isset($_GET['name'])) { ?>
               <input type="text" 
                      name="name" 
                      placeholder="이름 입력"
                      value="<?php echo $_GET['name']; ?>"><br>
          <?php }else{ ?>
               <input type="text" 
                      name="name" 
                      placeholder="이름 입력"><br>
          <?php }?>
		  <label>패스워드</label>
     	<input type="password" 
                 name="pw" 
                 placeholder="패스워드"><br>

          <label>패스워드 확인</label>
          <input type="password" 
                 name="re_pw" 
                 placeholder="패스워드 확인"><br>
		  
		  <label>휴대폰번호</label>
          <?php if (isset($_GET['hp'])) { ?>
               <input type="text" 
                      name="hp" 
                      placeholder="휴대폰번호 입력"
                      value="<?php echo $_GET['hp']; ?>"><br>
          <?php }else{ ?>
               <input type="text" 
                      name="hp" 
                      placeholder="휴대폰번호 입력"><br>
          <?php }?>
		  <label>주 소</label>
          <?php if (isset($_GET['address'])) { ?>
               <input type="text" 
                      name="address" 
                      placeholder="주소 입력"
                      value="<?php echo $_GET['address']; ?>"><br>
          <?php }else{ ?>
               <input type="text" 
                      name="address" 
                      placeholder="주소 입력"><br>
          <?php }?>
		  <label>포인트</label>
          <?php if (isset($_GET['points'])) { ?>
               <input type="text" 
                      name="points" 
                      placeholder="포인트 입력"
                      value="<?php echo $_GET['points']; ?>"><br>
          <?php }else{ ?>
               <input type="text" 
                      name="points" 
                      placeholder="포인트 입력" value=100 readonly><br>
          <?php }?>
		  
		  <button type="submit">회원 가입</button>
          <a href="index.php" class="ca">이미 회원가입을 하셨나요?</a>
     </form>
</body>
</html>