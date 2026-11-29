<?php
// 사용자가 입력한 정보를 가져옵니다.
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT); // 비밀번호를 암호화합니다.
$nickname = $_POST['nickname'];
$gender = $_POST['gender'];
$age = $_POST['age'];

// 사용자 정보를 배열로 만듭니다.
$user = [
    'email' => $email,
    'password' => $password,
    'nickname' => $nickname,
    'gender' => $gender,
    'age' => $age
];

// 배열을 JSON으로 변환합니다.
$json = json_encode($user);

// JSON을 파일에 저장합니다.
// 여기서는 이메일을 파일 이름으로 사용하였습니다.
file_put_contents("users/{$email}.json", $json);

// 로그인 페이지로 리다이렉트합니다.
header('Location: process_login');
exit;
?>
