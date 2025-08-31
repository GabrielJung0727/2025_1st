<?php 
session_start(); 
include "db_conn.php";

if (isset($_POST['id']) && isset($_POST['pw'])) {
	//$_POST['해당 컴포넌트(텍스트상자, 라디오버튼 등)의 name'] : 컴포넌트 입력값을 받아옴.

	function validate($data){
       $data = trim($data);
	   $data = stripslashes($data);
	   $data = htmlspecialchars($data);
	   return $data;
	}

	$id = validate($_POST['id']);
	$pw = validate($_POST['pw']);
	//아이디와 패스워드 입력값을 변수에 저장

	if (empty($id)) {
		header("Location: index.php?error=아이디 입력이 필요합니다.");
	    exit();
	}else if(empty($pw)){
        header("Location: index.php?error=패스워드 입력이 필요합니다.");
	    exit();
	}else{
		
		if ($id == 'admin' && $pw == '1234') {
			header("Location: adminhome.php");
			exit();
		} else { //id, password가 일치하지 않는 경우
			header("Location: index.php?error=아이디와 패스워드가 일치하지 않습니다.");
			exit();
		}
	}
}

else {
	header("Location: index.php");
	exit();
}
		
?>