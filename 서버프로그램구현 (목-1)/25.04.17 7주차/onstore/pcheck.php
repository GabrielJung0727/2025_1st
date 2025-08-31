<?php 
session_start(); 
include "db_conn.php";
//데이터베이스 연결 파일을 생성하고 그 파일을 include 한다.

if (isset($_POST['pcode']) && isset($_POST['pname'])
    && isset($_POST['maker']) && isset($_POST['price'])
	&& isset($_POST['stock'])	) {

	function validate($data){
		//매개변수가 있는 함수를 생성
       $data = trim($data);
	   //trim : 
	   $data = stripslashes($data);
	   //stripslashes : 백슬래시를 제거해주는 함수
	   $data = htmlspecialchars($data);
	   //htmlspecialchars : 특수문자를 html 엔티티로 변환
	   //예시 : &(엠퍼센트) -> &amp;
	   return $data;
	}

	$pcode = validate($_POST['pcode']);
	$pname = validate($_POST['pname']);
	$maker = validate($_POST['maker']);
	$price = validate($_POST['price']);
	$stock = validate($_POST['stock']);

	$p_data = 'pcode='. $pcode. '&pname='. $pname;


	if (empty($pcode)) {
		header("Location: pinsert.php?error=상품코드 입력이 필요합니다.&$p_data");
		//header("Location: 이동할 페이지 이름") : 해당 페이지로 이동하라는 함수
	    exit();
	}else if(empty($pname)){
        header("Location: pinsert.php?error=상품명 입력이 필요합니다.&$p_data");
	    exit();
	}
	else if(empty($maker)){
        header("Location: pinsert.php?error=제조회사 입력이 필요합니다.&$p_data");
	    exit();
	}

	else if(empty($price)){
        header("Location: pinsert.php?error=상품 가격 입력이 필요합니다.&$p_data");
	    exit();
	}

	else if(empty($stock)){
        header("Location: pinsert.php?error=재고 입력이 필요합니다.&$p_data");
	    exit();
	}

	else{
		
	    $sql = "SELECT * FROM prods WHERE pcode='$pcode' ";
		$result = mysqli_query($conn, $sql);
		//mysqli_query(데이터베이스 연결변수, sql문 저장변수) : SQL문을 실행
		
		$sql3 = "SELECT * FROM prods WHERE pname='$pname' ";
		$result3 = mysqli_query($conn, $sql3);
		//mysqli_query(데이터베이스 연결변수, sql문 저장변수) : SQL문을 실행


		if (mysqli_num_rows($result) > 0) {
			//mysqli_num_rows(결과셋) : 결과셋의 총 레코드수를 반환
			//기존의 pcode가 존재하는 경우
			header("Location: pinsert.php?error=이미 존재하는 상품코드 입니다.&$p_data");
	        exit();
		}
		
		else if (mysqli_num_rows($result3) > 0) {
			//mysqli_num_rows(결과셋) : 결과셋의 총 레코드수를 반환
			//기존의 상품명이 존재하는 경우
			header("Location: pinsert.php?error=이미 존재하는 상품명 입니다.&$p_data");
	        exit();
		}
		
		else {
           $sql2 = "INSERT INTO prods(pcode, pname, maker, price, stock) VALUES('$pcode', '$pname', '$maker', $price, $stock)";
           $result2 = mysqli_query($conn, $sql2);
           if ($result2) {
           	 header("Location: pinsert.php?success=상품등록이 성공했습니다.");
	         exit();
           }else {
	           	header("Location: pinsert.php?error=알수없는 오류가 발생했습니다.&$user_data");
		        exit();
           }
		}
	}
	
}else{
	header("Location: pinsert.php");
	exit();
}
?>