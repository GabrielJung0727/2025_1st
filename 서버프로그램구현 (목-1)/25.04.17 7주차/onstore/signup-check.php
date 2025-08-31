<html>
<head>
	<title>회원 가입</title>
	<link rel="stylesheet" type="text/css" href="style.css">
	<!-- 기존에 작성된 css파일을 이문서에 적용시킨다. -->
	<meta charset="utf-8">
</head>
</html>
<?php 
session_start(); 
include "db_conn.php";
//데이터베이스 연결 파일을 생성하고 그 파일을 include 한다. 
if (isset($_POST['id']) && isset($_POST['pw'])
    && isset($_POST['name']) && isset($_POST['re_pw'])
       && isset($_POST['hp'])&& isset($_POST['address'])
       && isset($_POST['points'])) {

	function validate($data){
		//매개변수가 있는 함수를 생성 
       $data = trim($data);
	   //trim : 공백을 제거해주는 함수 
	   $data = stripslashes($data);
	   //stripslashes : 백슬래시를 제거해주는 함수 
	   $data = htmlspecialchars($data);
	   // htmlspecialchars : 특수문자를 html 엔티티로 변환 
	   // &(엠퍼센트) -> &amp;
	   return $data;
	}
	$id = validate($_POST['id']);
	//회원가입 폼에서 넘어온 데이터를 변수에 저장
	$pw = validate($_POST['pw']);
	$re_pw = validate($_POST['re_pw']);
	$name = validate($_POST['name']);
	$hp = validate($_POST['hp']);
	$address = validate($_POST['address']);
	$points = validate($_POST['points']);
	$user_data = "아이디=".$id."& 이름=".$name;
	if (empty($id)) {
		header("Location: signup.php?error=아이디 입력이 필요합니다.&$user_data");
		//header("Location: 이동할 페이지 이름") : 해당 페이지로 이동하라는 함수
	    exit();
	}else if(empty($pw)){
      header("Location: signup.php?error=패스워드 입력이 필요합니다.&$user_data");
	    exit();
	}
	else if(empty($re_pw)){
      header("Location: signup.php?error=패스워드 확인이 필요합니다.&$user_data");
	    exit();
	}

	else if(empty($name)){
      header("Location: signup.php?error=이름 입력이 필요합니다.&$user_data");
	    exit();
	}
	else if($pw !== $re_pw){
		//패스워드와 패스워드 확인 상자의 입력값이 다른 경우 
    header("Location: signup.php?error=패스워드가 일치하지 않습니다.&$user_data");
	    exit();
	}
    else if(empty($hp)){
		//휴대폰 번호를 입력하지 않은 경우 
 header("Location: signup.php?error=휴대폰 번호를 입력하지 않았습니다.&$user_data");
	    exit();
	}
	else if(empty($address)){
		//휴대폰 번호를 입력하지 않은 경우 
 header("Location: signup.php?error=주소를 입력하지 않았습니다.&$user_data");
	    exit();
	}
	else if(empty($points)){
		//휴대폰 번호를 입력하지 않은 경우 
 header("Location: signup.php?error=포인트를 입력하지 않았습니다.&$user_data");
	    exit();
	}
	else{ //입력값이 제대로 처리된 경우
		// hashing the password
        $pw = md5($pw);
		//md5 : 암호화 해시 함수 
	    $sql = "SELECT * FROM users WHERE id='$id' ";
		//users 테이블에 있는 id가 현재 입력한 id와 일치한 값이 있는지 확인하는 SQL문
		$result = mysqli_query($conn, $sql);
		//mysqli_query(데이터베이스 연결변수,sql문 저장변수) :SQL문을 실행 
        $sql3 = "SELECT * FROM users WHERE hp='$hp'";
		//users 테이블에 있는 hp가 현재 입력한 hp와 일치한 값이 있는지 확인하는 SQL문
		$result3 = mysqli_query($conn, $sql3);
		//mysqli_query(데이터베이스 연결변수,sql문 저장변수) :SQL문을 실행 
		if (mysqli_num_rows($result) > 0) {
			//mysqli_num_rows(결과셋의 총 레코드수를 반환)
			//기존의 id가 존재하는 경우 
	header("Location: signup.php?error=사용중인 아이디입니다.&$user_data");
	       exit();
			}
	elseif (mysqli_num_rows($result3) > 0) {
			//mysqli_num_rows(결과셋의 총 레코드수를 반환)
			//기존의 휴대폰번호가 존재하는 경우 
	header("Location: signup.php?error=사용중인 휴대폰번호입니다.&$user_data");
	        exit();
				}	
	else { //위의 체크사항을 모두 통과한 경우 
     $sql2 = "INSERT INTO users(id, pw, name,hp,address,points) 
	 VALUES('$id', '$pw', '$name','$hp','$address',$points)";
	 //입력한 데이터를 users 테이블에 저장하는 SQL문,입력값이 int면 ''가 필요없다.
           $result2 = mysqli_query($conn, $sql2);
           if ($result2) { //데이터 저장 성공 
           	 header("Location: signup.php?success=회원가입이 성공했습니다.");
	         exit();
           }else { //데이터 저장 실패 
  	header("Location: signup.php?error=알수없는 오류가 발생했습니다.&$user_data");
		        exit();
           }
		}
	}
	
	}else{
	header("Location: signup.php");
	exit();
}
	
	
	
	
	
	
	
	