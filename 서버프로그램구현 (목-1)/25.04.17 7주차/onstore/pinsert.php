<html>
<head>
	<title>상품 등록</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
     <form action="pcheck.php" method="post">
     	<h2>상품 등록</h2>
     	<?php if (isset($_GET['error'])) { 
		// isset() : 설정된 변수인지 확인하는 함수
		?>
     		<p class="error"><?php echo $_GET['error']; ?></p>
     	<?php } ?>

          <?php if (isset($_GET['success'])) { ?>
               <p class="success"><?php echo $_GET['success']; ?></p>
          <?php } ?>

          <label>상품코드</label>
          <?php if (isset($_GET['pcode'])) { ?>
               <input type="text" 
                      name="pcode" 
                      placeholder="상품코드"
                      value="<?php echo $_GET['pcode']; ?>"><br>
          <?php }else{ ?>
               <input type="text" 
                      name="pcode" 
                      placeholder="상품코드"><br>
          <?php }?>

          <label>상품명</label>
          <?php if (isset($_GET['pname'])) { ?>
               <input type="text" 
                      name="pname" 
                      placeholder="상품명 입력"
                      value="<?php echo $_GET['pname']; ?>"><br>
          <?php }else{ ?>
               <input type="text" 
                      name="pname" 
                      placeholder="상품명 입력"><br>
          <?php }?>


     	<label>제조회사</label>
     	<input type="text" 
               name="maker" 
               placeholder="제조회사"><br>

        <label>가격</label>
        <input type="text" 
               name="price" 
               placeholder="상품 가격"><br>
			   
		<label>재고</label>
		<input type="text" 
               name="stock" 
               placeholder="상품 재고"><br>
				 
		

     	<button type="submit">상품 등록</button>
          <a href="adminhome.php" class="ca">관리자페이지로 돌아가시겠습니까?</a>
     </form>
</body>
</html>