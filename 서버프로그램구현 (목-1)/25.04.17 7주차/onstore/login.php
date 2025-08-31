<?php 
session_start(); 
//로그인 한 회원의 정보값을 세션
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
	}else{ //id,pw를 입력한 경우
		// hashing the password
        $pw = md5($pw);
        
		$sql = "SELECT * FROM users WHERE id='$id'";
		//변수에 저장된 값이 해당 테이블의 데이터와 일치하는 값을 찾는 SQL문 
		$result = mysqli_query($conn, $sql);
		//위의 SQL문을 실행한 결과를 결과셋 변수에 저장 
		if (mysqli_num_rows($result) == 1) {
			//입력한 id와 패스워드가 존재하는 경우
			//mysqli_num_rows : 결과셋(리절트셋)의 총 레코드 수
			$row = mysqli_fetch_assoc($result);
			//mysqli_fetch_assoc : 리절트셋에서 레코드 값을 1개씩 리턴해 주는 함수 
			//(유사 -> mysqli_fetch_row)
            if ($row['id'] == $id && $row['pw'] == $pw) {
				//$row['필드명'] : 해당 필드에 저장된 값
            	$_SESSION['id'] = $row['id'];
            	$_SESSION['name'] = $row['name'];
            	$_SESSION['hp'] = $row['hp'];
            	header("Location: home.php");
		        exit();
		}else{ //입력한 id,pw와 데이터베이스에 저장된 id,pw가 일치하지 않는 경우
	header("Location: index.php?error=아이디 혹은 패스워드가 일치하지 않습니다.");
		   exit();
			}
		}else{ //결과셋이 존재하지 않는 경우 
	header("Location: index.php?error=아이디가 존재하지 않습니다.");
        exit();
		}
	}
	}else{ //세션값이 존재하지 않는 경우
	header("Location: index.php");
	exit();
}
?>
		
		
		
		
		
		