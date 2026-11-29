<?php
session_start();

// CSRF 토큰을 생성하고 세션에 저장합니다.
$csrf_token = bin2hex(random_bytes(32));
$_SESSION['csrf_token'] = $csrf_token;

$email = $_SESSION['user_email'];
$user_file = "users/{$email}.json";
$user = json_decode(file_get_contents($user_file), true);
$nickname = $user['nickname'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>메인 페이지</title>
</head>
<body>
<h1>환영합니다, <?php echo $nickname; ?>님!</h1>
    <form action="./upload_from.php" method="post">
        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
        <button type="submit">책 정보 업로드</button>
    </form>
    <form action="./view_book_from.php" method="post">
        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
        <button type="submit">책 정보 열람</button>
    </form>
</body>
</html>
