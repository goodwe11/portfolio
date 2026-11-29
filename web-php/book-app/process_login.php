<?php
session_start();

// CSRF 토큰 검증
if($_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die('올바르지 않은 요청입니다.');
}

// 사용자가 입력한 이메일과 비밀번호를 가져옵니다.
$email = $_POST['email'];
$password = $_POST['password'];

// 'users' 폴더에서 해당 이메일의 파일을 찾습니다.
$user_file = "users/{$email}.json";

// 사용자 파일이 존재하지 않으면 에러 메시지를 출력합니다.
if (!file_exists($user_file)) {
    die('로그인에 실패하였습니다.');
}

// 사용자 파일을 읽고 JSON을 배열로 변환합니다.
$user = json_decode(file_get_contents($user_file), true);

// 비밀번호가 맞지 않으면 에러 메시지를 출력합니다.
if (!password_verify($password, $user['password'])) {
    die('로그인에 실패하였습니다.');
}

// 로그인이 성공하면 세션을 시작하고 사용자 이메일을 세션에 저장합니다.
$_SESSION['email'] = $email;

// 원하는 페이지로 리다이렉트합니다.
header('Location: Main.php');  // 원하는 페이지 경로로 수정
exit;
?>
