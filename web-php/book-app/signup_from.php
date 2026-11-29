<?php
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>회원가입</title>
</head>
<body>
    <h1>회원가입</h1>
    <form action="process_signup.php" method="POST">
        <label for="email">이메일:</label><br>
        <input type="email" id="email" name="email" required><br>
        <label for="password">비밀번호:</label><br>
        <input type="password" id="password" name="password" required><br>
        <label for="nickname">닉네임:</label><br>
        <input type="text" id="nickname" name="nickname" required><br>
        <label for="gender">성별:</label><br>
        <input type="radio" id="male" name="gender" value="male" required>
        <label for="male">남성</label><br>
        <input type="radio" id="female" name="gender" value="female" required>
        <label for="female">여성</label><br>
        <label for="age">나이:</label><br>
        <input type="number" id="age" name="age" required><br>
        <input type="submit" value="회원가입">
    </form>
</body>
</html>
